package pgsink

import (
	"cmp"
	"context"
	"encoding/json"
	"fmt"
	"time"

	"github.com/jackc/pgx/v5"

	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/msgstore"
	"github.com/logres-io/logres/internal/platform/dispatchjob"
	"github.com/logres-io/logres/internal/platform/event"
	"github.com/logres-io/logres/internal/tsid"
)

// copyThreshold avoids temp-table DDL overhead on tiny batches where pipelined
// INSERTs are already faster than creating a temp staging table.
const copyThreshold = 16

var eventCopyCols = []string{
	"id", "spec_version", "type", "source", "subject", "time", "data",
	"correlation_id", "causation_id", "deduplication_id", "message_group",
	"client_id", "application", "subdomain", "aggregate", "created_at", "projected_at",
	"payload_id",
}

var jobCopyCols = []string{
	"id", "external_id", "source", "kind", "code", "subject", "event_id", "correlation_id",
	"target_url", "protocol", "service_account_id", "client_id", "subscription_id",
	"mode", "dispatch_pool_id", "message_group", "sequence", "timeout_seconds",
	"status", "max_retries", "retry_strategy", "scheduled_for", "expires_at",
	"attempt_count", "last_attempt_at", "completed_at", "duration_millis", "last_error",
	"idempotency_key", "is_completed", "is_terminal",
	"application", "subdomain", "aggregate",
	"descriptor", "metadata", "connection_id",
	"created_at", "updated_at", "projected_at",
}

var attemptCopyCols = []string{
	"id", "dispatch_job_id", "attempt_number", "status", "response_code", "response_body",
	"error_message", "error_type", "duration_millis", "attempted_at", "completed_at",
	"created_at", "request_info",
}

func projectEventsCopy(ctx context.Context, tx pgx.Tx, events []event.Event, projectedAt time.Time) error {
	if len(events) < copyThreshold {
		return projectEvents(ctx, tx, events, projectedAt)
	}
	if _, err := tx.Exec(ctx,
		`CREATE TEMP TABLE _fc_stage_events (LIKE msg_events_read) ON COMMIT DROP`,
	); err != nil {
		return fmt.Errorf("pgsink copy: create stage events: %w", err)
	}

	type seenKey struct {
		typ      string
		clientID string
	}
	seen := make(map[seenKey]time.Time)
	rows := make([][]any, 0, len(events))
	payloadBatch := &pgx.Batch{}

	for i := range events {
		e := &events[i]
		app, sub, agg := splitCodeParts(e.Type)
		var data *string
		var payloadID *string
		if e.StoredData != nil && e.StoredData.ID != "" {
			id := e.StoredData.ID
			payloadID = &id
		} else if len(e.Data) > 0 {
			s := string(e.Data)
			data = &s
		}
		ca := e.CreatedAt.UTC()
		if ca.IsZero() {
			ca = projectedAt
		}
		if hasStoredPayloadRow(e.StoredData) {
			queuePayloadUpsert(payloadBatch, e.StoredData, ca)
		}
		evTime := e.Time.UTC()
		if evTime.IsZero() {
			evTime = ca
		}
		spec := e.SpecVersion
		if spec == "" {
			spec = "1.0"
		}
		rows = append(rows, []any{
			e.ID, spec, e.Type, e.Source, e.Subject, evTime, data,
			e.CorrelationID, e.CausationID, e.DeduplicationID, e.MessageGroup,
			e.ClientID, app, sub, agg, ca, projectedAt, payloadID,
		})

		cid := derefStr(e.ClientID)
		k := seenKey{typ: e.Type, clientID: cid}
		day := time.Date(ca.Year(), ca.Month(), ca.Day(), 0, 0, 0, 0, time.UTC)
		if prev, ok := seen[k]; !ok || day.After(prev) {
			seen[k] = day
		}
	}

	if payloadBatch.Len() > 0 {
		br := tx.SendBatch(ctx, payloadBatch)
		for range payloadBatch.Len() {
			if _, err := br.Exec(); err != nil {
				_ = br.Close()
				return fmt.Errorf("pgsink copy: event payloads: %w", err)
			}
		}
		if err := br.Close(); err != nil {
			return fmt.Errorf("pgsink copy: close event payloads: %w", err)
		}
	}
	if _, err := tx.CopyFrom(ctx, pgx.Identifier{"_fc_stage_events"}, eventCopyCols, pgx.CopyFromRows(rows)); err != nil {
		return fmt.Errorf("pgsink copy: stream events: %w", err)
	}
	if _, err := tx.Exec(ctx,
		`INSERT INTO msg_events_read
		     (id, spec_version, type, source, subject, time, data,
		      correlation_id, causation_id, deduplication_id, message_group,
		      client_id, application, subdomain, aggregate, created_at, projected_at,
		      payload_id)
		 SELECT id, spec_version, type, source, subject, time, data,
		        correlation_id, causation_id, deduplication_id, message_group,
		        client_id, application, subdomain, aggregate, created_at, projected_at,
		        payload_id
		   FROM _fc_stage_events
		 ON CONFLICT (id, created_at) DO NOTHING`,
	); err != nil {
		return fmt.Errorf("pgsink copy: merge events: %w", err)
	}

	b := &pgx.Batch{}
	for k, day := range seen {
		b.Queue(
			`INSERT INTO msg_event_types_seen (type, client_id, last_seen_on)
			 SELECT $1::text, $2::text, $3::date
			  WHERE NOT EXISTS (
			      SELECT 1 FROM msg_event_types_seen s
			       WHERE s.type = $1::text AND s.client_id = $2::text AND s.last_seen_on >= $3::date
			  )
			 ON CONFLICT (type, client_id) DO UPDATE
			    SET last_seen_on = GREATEST(msg_event_types_seen.last_seen_on, EXCLUDED.last_seen_on)`,
			k.typ, k.clientID, day,
		)
	}
	if b.Len() > 0 {
		br := tx.SendBatch(ctx, b)
		for range b.Len() {
			if _, err := br.Exec(); err != nil {
				_ = br.Close()
				return fmt.Errorf("pgsink copy: event facets: %w", err)
			}
		}
		if err := br.Close(); err != nil {
			return fmt.Errorf("pgsink copy: close event facets: %w", err)
		}
	}
	return nil
}

func projectJobsCopy(ctx context.Context, tx pgx.Tx, jobs []dispatchjob.DispatchJob, projectedAt time.Time) error {
	if len(jobs) < copyThreshold {
		return projectJobs(ctx, tx, jobs, projectedAt)
	}
	if _, err := tx.Exec(ctx,
		`CREATE TEMP TABLE _fc_stage_jobs (LIKE msg_dispatch_jobs_read) ON COMMIT DROP`,
	); err != nil {
		return fmt.Errorf("pgsink copy: create stage jobs: %w", err)
	}

	type valKey struct {
		code, clientID, subID, poolID, kind string
	}
	seen := make(map[valKey]time.Time)
	rows := make([][]any, 0, len(jobs))
	payloadBatch := &pgx.Batch{}

	for i := range jobs {
		j := &jobs[i]
		app, sub, agg := splitCodeParts(j.Code)
		isCompleted := j.Status == common.DispatchCompleted
		isTerminal := j.Status == common.DispatchCompleted ||
			j.Status == common.DispatchFailed ||
			j.Status == common.DispatchCancelled ||
			j.Status == common.DispatchExpired

		metaJSON := "[]"
		if len(j.Metadata) > 0 {
			if raw, err := json.Marshal(j.Metadata); err == nil {
				metaJSON = string(raw)
			}
		}
		ca := j.CreatedAt.UTC()
		if ca.IsZero() {
			ca = projectedAt
		}
		ua := j.UpdatedAt.UTC()
		if ua.IsZero() {
			ua = projectedAt
		}
		if hasStoredPayloadRow(j.StoredPayload) {
			queuePayloadUpsert(payloadBatch, j.StoredPayload, ca)
		}

		rows = append(rows, []any{
			j.ID, j.ExternalID, j.Source, string(j.Kind), j.Code, j.Subject, j.EventID, j.CorrelationID,
			j.TargetURL, string(j.Protocol), j.ServiceAccountID, j.ClientID, j.SubscriptionID,
			string(j.Mode), j.DispatchPoolID, j.MessageGroup, j.Sequence, int32(j.TimeoutSeconds),
			string(j.Status), int32(j.MaxRetries), cmp.Or(string(j.RetryStrategy), string(dispatchjob.RetryExponentialBackoff)), j.ScheduledFor, j.ExpiresAt,
			j.AttemptCount, j.LastAttemptAt, j.CompletedAt, j.DurationMillis, j.LastError,
			j.IdempotencyKey, isCompleted, isTerminal,
			app, sub, agg,
			j.Descriptor, metaJSON, j.ConnectionID,
			ca, ua, projectedAt,
		})

		k := valKey{
			code:     j.Code,
			clientID: derefStr(j.ClientID),
			subID:    derefStr(j.SubscriptionID),
			poolID:   derefStr(j.DispatchPoolID),
			kind:     string(j.Kind),
		}
		day := time.Date(ca.Year(), ca.Month(), ca.Day(), 0, 0, 0, 0, time.UTC)
		if prev, ok := seen[k]; !ok || day.After(prev) {
			seen[k] = day
		}
	}

	if payloadBatch.Len() > 0 {
		br := tx.SendBatch(ctx, payloadBatch)
		for range payloadBatch.Len() {
			if _, err := br.Exec(); err != nil {
				_ = br.Close()
				return fmt.Errorf("pgsink copy: job payloads: %w", err)
			}
		}
		if err := br.Close(); err != nil {
			return fmt.Errorf("pgsink copy: close job payloads: %w", err)
		}
	}
	if _, err := tx.CopyFrom(ctx, pgx.Identifier{"_fc_stage_jobs"}, jobCopyCols, pgx.CopyFromRows(rows)); err != nil {
		return fmt.Errorf("pgsink copy: stream jobs: %w", err)
	}
	if _, err := tx.Exec(ctx,
		`INSERT INTO msg_dispatch_jobs_read (
		     id, external_id, source, kind, code, subject, event_id, correlation_id,
		     target_url, protocol, service_account_id, client_id, subscription_id,
		     mode, dispatch_pool_id, message_group, sequence, timeout_seconds,
		     status, max_retries, retry_strategy, scheduled_for, expires_at,
		     attempt_count, last_attempt_at, completed_at, duration_millis, last_error,
		     idempotency_key, is_completed, is_terminal,
		     application, subdomain, aggregate,
		     descriptor, metadata, connection_id,
		     created_at, updated_at, projected_at)
		 SELECT
		     id, external_id, source, kind, code, subject, event_id, correlation_id,
		     target_url, protocol, service_account_id, client_id, subscription_id,
		     mode, dispatch_pool_id, message_group, sequence, timeout_seconds,
		     status, max_retries, retry_strategy, scheduled_for, expires_at,
		     attempt_count, last_attempt_at, completed_at, duration_millis, last_error,
		     idempotency_key, is_completed, is_terminal,
		     application, subdomain, aggregate,
		     descriptor, metadata, connection_id,
		     created_at, updated_at, projected_at
		   FROM _fc_stage_jobs
		 ON CONFLICT (id, created_at) DO UPDATE SET
		     status          = EXCLUDED.status,
		     scheduled_for   = EXCLUDED.scheduled_for,
		     expires_at      = EXCLUDED.expires_at,
		     attempt_count   = EXCLUDED.attempt_count,
		     last_attempt_at = EXCLUDED.last_attempt_at,
		     completed_at    = EXCLUDED.completed_at,
		     duration_millis = EXCLUDED.duration_millis,
		     last_error      = EXCLUDED.last_error,
		     is_completed    = EXCLUDED.is_completed,
		     is_terminal     = EXCLUDED.is_terminal,
		     connection_id   = EXCLUDED.connection_id,
		     updated_at      = EXCLUDED.updated_at,
		     projected_at    = EXCLUDED.projected_at`,
	); err != nil {
		return fmt.Errorf("pgsink copy: merge jobs: %w", err)
	}

	b := &pgx.Batch{}
	for k, day := range seen {
		b.Queue(
			`INSERT INTO msg_dispatch_job_values_seen (code, client_id, subscription_id, dispatch_pool_id, kind, last_seen_on)
			 SELECT $1::text, $2::text, $3::text, $4::text, $5::text, $6::date
			  WHERE NOT EXISTS (
			      SELECT 1 FROM msg_dispatch_job_values_seen s
			       WHERE s.code = $1::text AND s.client_id = $2::text
			         AND s.subscription_id = $3::text AND s.dispatch_pool_id = $4::text
			         AND s.kind = $5::text AND s.last_seen_on >= $6::date
			  )
			 ON CONFLICT (code, client_id, subscription_id, dispatch_pool_id, kind) DO UPDATE
			    SET last_seen_on = GREATEST(msg_dispatch_job_values_seen.last_seen_on, EXCLUDED.last_seen_on)`,
			k.code, k.clientID, k.subID, k.poolID, k.kind, day,
		)
	}
	if b.Len() > 0 {
		br := tx.SendBatch(ctx, b)
		for range b.Len() {
			if _, err := br.Exec(); err != nil {
				_ = br.Close()
				return fmt.Errorf("pgsink copy: job facets: %w", err)
			}
		}
		if err := br.Close(); err != nil {
			return fmt.Errorf("pgsink copy: close job facets: %w", err)
		}
	}
	return nil
}

func projectAttemptsCopy(ctx context.Context, tx pgx.Tx, attempts []msgstore.JobAttempt, recordSuccess bool) error {
	rows := make([][]any, 0, len(attempts))
	for i := range attempts {
		a := &attempts[i].Attempt
		if a.Success && !recordSuccess {
			continue
		}
		status := "FAILURE"
		if a.Success {
			status = "SUCCESS"
		}
		var respCode *int32
		if a.ResponseCode != nil {
			v := int32(*a.ResponseCode)
			respCode = &v
		}
		var errType *string
		if a.ErrorType != nil {
			v := string(*a.ErrorType)
			errType = &v
		}
		var reqInfo *string
		if a.Request != nil {
			if b, err := json.Marshal(a.Request); err == nil {
				s := string(b)
				reqInfo = &s
			}
		}
		createdAt := a.AttemptedAt.UTC()
		if createdAt.IsZero() {
			createdAt = time.Now().UTC()
		}
		rows = append(rows, []any{
			tsid.GenerateUntyped(), attempts[i].JobID, a.AttemptNumber, status, respCode, a.ResponseBody,
			a.ErrorMessage, errType, a.DurationMillis, createdAt, a.CompletedAt,
			createdAt, reqInfo,
		})
	}
	if len(rows) == 0 {
		return nil
	}
	if len(rows) < copyThreshold {
		return projectAttempts(ctx, tx, attempts, recordSuccess)
	}
	if _, err := tx.Exec(ctx,
		`CREATE TEMP TABLE _fc_stage_attempts (LIKE msg_dispatch_job_attempts) ON COMMIT DROP`,
	); err != nil {
		return fmt.Errorf("pgsink copy: create stage attempts: %w", err)
	}
	if _, err := tx.CopyFrom(ctx, pgx.Identifier{"_fc_stage_attempts"}, attemptCopyCols, pgx.CopyFromRows(rows)); err != nil {
		return fmt.Errorf("pgsink copy: stream attempts: %w", err)
	}
	if _, err := tx.Exec(ctx,
		`INSERT INTO msg_dispatch_job_attempts
		     (id, dispatch_job_id, attempt_number, status, response_code, response_body,
		      error_message, error_type, duration_millis, attempted_at, completed_at,
		      created_at, request_info)
		 SELECT id, dispatch_job_id, attempt_number, status, response_code, response_body,
		        error_message, error_type, duration_millis, attempted_at, completed_at,
		        created_at, request_info
		   FROM _fc_stage_attempts
		 ON CONFLICT (dispatch_job_id, attempt_number, created_at) DO NOTHING`,
	); err != nil {
		return fmt.Errorf("pgsink copy: merge attempts: %w", err)
	}
	return nil
}
