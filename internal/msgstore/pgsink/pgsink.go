// Package pgsink implements msgstore.ProjectionSink against FlowCatalyst's
// PostgreSQL CQRS read tables (msg_events_read, msg_dispatch_jobs_read,
// msg_dispatch_job_attempts, msg_event_types_seen, msg_dispatch_job_values_seen)
// plus idempotent D3 OperatorAuditIntent recovery into aud_logs and atomic
// cursor persistence in msg_store_cursors (docs/message-store-design.md §7.3).
package pgsink

import (
	"cmp"
	"context"
	"encoding/json"
	"errors"
	"fmt"
	"strings"
	"time"

	"github.com/jackc/pgx/v5"
	"github.com/jackc/pgx/v5/pgxpool"

	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/msgstore"
	"github.com/logres-io/logres/internal/platform/dispatchjob"
	"github.com/logres-io/logres/internal/platform/event"
	"github.com/logres-io/logres/internal/platform/shared/payloadstore"
	"github.com/logres-io/logres/internal/tsid"
)

const defaultCursorName = "default"

// Options configures a Postgres ProjectionSink.
type Options struct {
	// CursorName identifies this store's row in msg_store_cursors (default "default").
	CursorName string
	// RecordSuccessAttempts controls whether successful delivery attempts are
	// persisted into msg_dispatch_job_attempts (D4, default true).
	RecordSuccessAttempts bool
	// UseCopy enables opt-in PostgreSQL binary COPY into temp staging tables
	// followed by set-based INSERT ... ON CONFLICT merges for batches >= 16
	// rows (FC_MSG_STORE_PROJECTION_MODE=copy). Default false keeps pipelined
	// pgx.Batch inserts unchanged.
	UseCopy bool
}

// Sink persists coalesced WAL batches into PostgreSQL read tables atomically
// with msg_store_cursors.projected_lsn.
type Sink struct {
	pool                  *pgxpool.Pool
	cursorName            string
	recordSuccessAttempts bool
	useCopy               bool
}

var _ msgstore.ProjectionSink = (*Sink)(nil)

// New creates a Postgres ProjectionSink.
func New(pool *pgxpool.Pool, opts Options) *Sink {
	name := strings.TrimSpace(opts.CursorName)
	if name == "" {
		name = defaultCursorName
	}
	return &Sink{
		pool:                  pool,
		cursorName:            name,
		recordSuccessAttempts: opts.RecordSuccessAttempts,
		useCopy:               opts.UseCopy,
	}
}

// LastProjectedLSN returns the highest WAL LSN durably projected into Postgres.
func (s *Sink) LastProjectedLSN(ctx context.Context) (uint64, error) {
	var lsn int64
	err := s.pool.QueryRow(ctx,
		`SELECT projected_lsn FROM msg_store_cursors WHERE name = $1`, s.cursorName).Scan(&lsn)
	if errors.Is(err, pgx.ErrNoRows) {
		return 0, nil
	}
	if err != nil {
		return 0, fmt.Errorf("pgsink: read cursor %q: %w", s.cursorName, err)
	}
	if lsn < 0 {
		return 0, nil
	}
	return uint64(lsn), nil
}

// Apply writes one coalesced ProjectionBatch into PostgreSQL in a single
// transaction alongside advancing msg_store_cursors.projected_lsn.
func (s *Sink) Apply(ctx context.Context, batch msgstore.ProjectionBatch) error {
	if len(batch.Events) == 0 && len(batch.Jobs) == 0 && len(batch.Attempts) == 0 && len(batch.AuditIntents) == 0 && batch.LSN == 0 {
		return nil
	}

	tx, err := s.pool.Begin(ctx)
	if err != nil {
		return fmt.Errorf("pgsink: begin: %w", err)
	}
	defer func() { _ = tx.Rollback(ctx) }()

	now := time.Now().UTC()

	if len(batch.Events) > 0 {
		var perr error
		if s.useCopy {
			perr = projectEventsCopy(ctx, tx, batch.Events, now)
		} else {
			perr = projectEvents(ctx, tx, batch.Events, now)
		}
		if perr != nil {
			return perr
		}
	}
	if len(batch.Jobs) > 0 {
		coalesced := coalesceJobs(batch.Jobs)
		var perr error
		if s.useCopy {
			perr = projectJobsCopy(ctx, tx, coalesced, now)
		} else {
			perr = projectJobs(ctx, tx, coalesced, now)
		}
		if perr != nil {
			return perr
		}
	}
	if len(batch.Attempts) > 0 {
		var perr error
		if s.useCopy {
			perr = projectAttemptsCopy(ctx, tx, batch.Attempts, s.recordSuccessAttempts)
		} else {
			perr = projectAttempts(ctx, tx, batch.Attempts, s.recordSuccessAttempts)
		}
		if perr != nil {
			return perr
		}
	}
	if len(batch.AuditIntents) > 0 {
		if err := projectAuditIntents(ctx, tx, batch.AuditIntents); err != nil {
			return err
		}
	}

	if batch.LSN > 0 {
		if _, err := tx.Exec(ctx,
			`INSERT INTO msg_store_cursors (name, projected_lsn, updated_at)
			 VALUES ($1, $2, $3)
			 ON CONFLICT (name) DO UPDATE
			    SET projected_lsn = GREATEST(msg_store_cursors.projected_lsn, EXCLUDED.projected_lsn),
			        updated_at    = EXCLUDED.updated_at`,
			s.cursorName, int64(batch.LSN), now,
		); err != nil {
			return fmt.Errorf("pgsink: advance cursor to %d: %w", batch.LSN, err)
		}
	}

	if err := tx.Commit(ctx); err != nil {
		return fmt.Errorf("pgsink: commit lsn %d: %w", batch.LSN, err)
	}
	return nil
}

// coalesceJobs collapses multiple intermediate state transitions of the same
// dispatch job inside a batch into its latest state (preserving order of last
// appearance).
func coalesceJobs(jobs []dispatchjob.DispatchJob) []dispatchjob.DispatchJob {
	if len(jobs) <= 1 {
		return jobs
	}
	latest := make(map[string]int, len(jobs))
	out := make([]dispatchjob.DispatchJob, 0, len(jobs))
	for i := range jobs {
		j := jobs[i]
		if idx, seen := latest[j.ID]; seen {
			// Keep whichever version has the newer (or equal, later-in-batch) UpdatedAt.
			if !j.UpdatedAt.Before(out[idx].UpdatedAt) {
				out[idx] = j
			}
			continue
		}
		latest[j.ID] = len(out)
		out = append(out, j)
	}
	return out
}

func splitCodeParts(code string) (app string, subdomain, aggregate *string) {
	parts := strings.SplitN(code, ":", 4)
	if len(parts) > 0 {
		app = parts[0]
	}
	if len(parts) > 1 && parts[1] != "" {
		s := parts[1]
		subdomain = &s
	}
	if len(parts) > 2 && parts[2] != "" {
		s := parts[2]
		aggregate = &s
	}
	return app, subdomain, aggregate
}

func hasStoredPayloadRow(st *payloadstore.Stored) bool {
	return st != nil && st.ID != "" && ((st.Data != nil) != (st.Ref != nil))
}

func queuePayloadUpsert(b *pgx.Batch, st *payloadstore.Stored, createdAt time.Time) {
	b.Queue(
		`INSERT INTO msg_payloads (id, created_at, data, ref, size)
		 VALUES ($1, $2, $3, $4, $5)
		 ON CONFLICT (id, created_at) DO NOTHING`,
		st.ID, createdAt, st.Data, st.Ref, int32(st.Size),
	)
}

func projectEvents(ctx context.Context, tx pgx.Tx, events []event.Event, projectedAt time.Time) error {
	b := &pgx.Batch{}
	type seenKey struct {
		typ      string
		clientID string
	}
	seen := make(map[seenKey]time.Time)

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
			queuePayloadUpsert(b, e.StoredData, ca)
		}
		evTime := e.Time.UTC()
		if evTime.IsZero() {
			evTime = ca
		}
		spec := e.SpecVersion
		if spec == "" {
			spec = "1.0"
		}
		b.Queue(
			`INSERT INTO msg_events_read
			     (id, spec_version, type, source, subject, time, data,
			      correlation_id, causation_id, deduplication_id, message_group,
			      client_id, application, subdomain, aggregate, created_at, projected_at,
			      payload_id)
			 VALUES ($1, $2, $3, $4, $5, $6, $7, $8, $9, $10, $11, $12, $13, $14, $15, $16, $17, $18)
			 ON CONFLICT (id, created_at) DO NOTHING`,
			e.ID, spec, e.Type, e.Source, e.Subject, evTime, data,
			e.CorrelationID, e.CausationID, e.DeduplicationID, e.MessageGroup,
			e.ClientID, app, sub, agg, ca, projectedAt, payloadID,
		)

		cid := ""
		if e.ClientID != nil {
			cid = *e.ClientID
		}
		k := seenKey{typ: e.Type, clientID: cid}
		day := time.Date(ca.Year(), ca.Month(), ca.Day(), 0, 0, 0, 0, time.UTC)
		if prev, ok := seen[k]; !ok || day.After(prev) {
			seen[k] = day
		}
	}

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

	br := tx.SendBatch(ctx, b)
	for range b.Len() {
		if _, err := br.Exec(); err != nil {
			_ = br.Close()
			return fmt.Errorf("pgsink: project events: %w", err)
		}
	}
	if err := br.Close(); err != nil {
		return fmt.Errorf("pgsink: close events batch: %w", err)
	}
	return nil
}

func projectJobs(ctx context.Context, tx pgx.Tx, jobs []dispatchjob.DispatchJob, projectedAt time.Time) error {
	b := &pgx.Batch{}
	type valKey struct {
		code, clientID, subID, poolID, kind string
	}
	seen := make(map[valKey]time.Time)

	for i := range jobs {
		j := &jobs[i]
		app, sub, agg := splitCodeParts(j.Code)
		isCompleted := j.Status == common.DispatchCompleted
		isTerminal := j.Status == common.DispatchCompleted ||
			j.Status == common.DispatchFailed ||
			j.Status == common.DispatchCancelled ||
			j.Status == common.DispatchExpired

		metaJSON := []byte("[]")
		if len(j.Metadata) > 0 {
			if raw, err := json.Marshal(j.Metadata); err == nil {
				metaJSON = raw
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
			queuePayloadUpsert(b, j.StoredPayload, ca)
		}

		b.Queue(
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
			 VALUES (
			     $1, $2, $3, $4, $5, $6, $7, $8,
			     $9, $10, $11, $12, $13,
			     $14, $15, $16, $17, $18,
			     $19, $20, $21, $22, $23,
			     $24, $25, $26, $27, $28,
			     $29, $30, $31,
			     $32, $33, $34,
			     $35, $36::jsonb, $37,
			     $38, $39, $40)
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
			j.ID, j.ExternalID, j.Source, string(j.Kind), j.Code, j.Subject, j.EventID, j.CorrelationID,
			j.TargetURL, string(j.Protocol), j.ServiceAccountID, j.ClientID, j.SubscriptionID,
			string(j.Mode), j.DispatchPoolID, j.MessageGroup, j.Sequence, int32(j.TimeoutSeconds),
			string(j.Status), int32(j.MaxRetries), cmp.Or(string(j.RetryStrategy), string(dispatchjob.RetryExponentialBackoff)), j.ScheduledFor, j.ExpiresAt,
			j.AttemptCount, j.LastAttemptAt, j.CompletedAt, j.DurationMillis, j.LastError,
			j.IdempotencyKey, isCompleted, isTerminal,
			app, sub, agg,
			j.Descriptor, metaJSON, j.ConnectionID,
			ca, ua, projectedAt,
		)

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

	br := tx.SendBatch(ctx, b)
	for range b.Len() {
		if _, err := br.Exec(); err != nil {
			_ = br.Close()
			return fmt.Errorf("pgsink: project jobs: %w", err)
		}
	}
	if err := br.Close(); err != nil {
		return fmt.Errorf("pgsink: close jobs batch: %w", err)
	}
	return nil
}

func projectAttempts(ctx context.Context, tx pgx.Tx, attempts []msgstore.JobAttempt, recordSuccess bool) error {
	b := &pgx.Batch{}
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
		var reqInfo []byte
		if a.Request != nil {
			reqInfo, _ = json.Marshal(a.Request)
		}
		createdAt := a.AttemptedAt.UTC()
		if createdAt.IsZero() {
			createdAt = time.Now().UTC()
		}
		b.Queue(
			`INSERT INTO msg_dispatch_job_attempts
			     (id, dispatch_job_id, attempt_number, status, response_code, response_body,
			      error_message, error_type, duration_millis, attempted_at, completed_at,
			      created_at, request_info)
			 VALUES ($1, $2, $3, $4, $5, $6, $7, $8, $9, $10, $11, $12, $13)
			 ON CONFLICT (dispatch_job_id, attempt_number, created_at) DO NOTHING`,
			tsid.GenerateUntyped(), attempts[i].JobID, a.AttemptNumber, status, respCode, a.ResponseBody,
			a.ErrorMessage, errType, a.DurationMillis, createdAt, a.CompletedAt,
			createdAt, reqInfo,
		)
	}
	if b.Len() == 0 {
		return nil
	}
	br := tx.SendBatch(ctx, b)
	for range b.Len() {
		if _, err := br.Exec(); err != nil {
			_ = br.Close()
			return fmt.Errorf("pgsink: project attempts: %w", err)
		}
	}
	if err := br.Close(); err != nil {
		return fmt.Errorf("pgsink: close attempts batch: %w", err)
	}
	return nil
}

func projectAuditIntents(ctx context.Context, tx pgx.Tx, intents []msgstore.OperatorAuditIntent) error {
	b := &pgx.Batch{}
	for i := range intents {
		in := &intents[i]
		if in.AuditID == "" {
			continue
		}
		opJSON := in.PayloadJSON
		if len(opJSON) == 0 {
			opJSON = []byte("{}")
		}
		performedAt := in.OccurredAt.UTC()
		if performedAt.IsZero() {
			performedAt = time.Now().UTC()
		}
		entityID := cmp.Or(in.EntityID, in.JobID, in.EventID)
		b.Queue(
			`INSERT INTO aud_logs
			     (id, entity_type, entity_id, operation, operation_json, principal_id, client_id, performed_at)
			 SELECT $1::varchar, $2::varchar, $3::varchar, $4::varchar, $5::jsonb, $6::varchar, $7::varchar, $8::timestamptz
			 WHERE NOT EXISTS (
			     SELECT 1 FROM aud_logs x
			     WHERE x.id = $1::varchar
			       AND x.performed_at >= $8::timestamptz - INTERVAL '24 hours'
			       AND x.performed_at <= $8::timestamptz + INTERVAL '24 hours'
			 )
			 ON CONFLICT (id, performed_at) DO NOTHING`,
			in.AuditID, "DispatchJob", entityID, in.Operation, opJSON, in.PrincipalID, in.ClientID, performedAt,
		)
	}
	if b.Len() == 0 {
		return nil
	}
	br := tx.SendBatch(ctx, b)
	for range b.Len() {
		if _, err := br.Exec(); err != nil {
			_ = br.Close()
			return fmt.Errorf("pgsink: project audit intents: %w", err)
		}
	}
	if err := br.Close(); err != nil {
		return fmt.Errorf("pgsink: close audit batch: %w", err)
	}
	return nil
}

func derefStr(p *string) string {
	if p == nil {
		return ""
	}
	return *p
}
