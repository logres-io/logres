package msgstore

import (
	"context"
	"encoding/json"
	"errors"
	"fmt"
	"time"

	"github.com/jackc/pgx/v5/pgconn"
	"github.com/jackc/pgx/v5/pgxpool"

	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/platform/dispatchjob"
	"github.com/logres-io/logres/internal/platform/shared/payloadstore"
	"github.com/logres-io/logres/internal/tsid"
)

// CutoverStats reports how many live and group-holding jobs were transferred
// between PostgreSQL and a pluggable DispatchStore (docs/message-store-design.md §9.3).
type CutoverStats struct {
	LiveImported   int
	FailedImported int
}

// ImportLiveFromPostgres copies all live (PENDING, QUEUED, PROCESSING,
// IN_PROGRESS) and group-holding (FAILED, ERROR) rows from PostgreSQL
// msg_dispatch_jobs (joining msg_payloads when payload_id is set) into dst so a
// deployment can cut over from Postgres to a local/object-store/Raft engine
// without losing in-flight work, offloaded payloads, or BLOCK_ON_ERROR holds.
// QUEUED and PROCESSING rows enter dst as PENDING so the scheduler cleanly
// re-dispatches them after cutover; FAILED/ERROR rows are marked FAILED
// (without bumping attempts) so BLOCK_ON_ERROR holds remain intact.
func ImportLiveFromPostgres(ctx context.Context, pool *pgxpool.Pool, dst DispatchStore) (CutoverStats, error) {
	var stats CutoverStats

	rows, err := pool.Query(ctx, `
		SELECT j.id, j.external_id, j.source, j.kind, j.code, j.subject, j.event_id, j.correlation_id,
		       j.metadata, j.target_url, j.protocol, j.payload, j.payload_content_type, j.data_only,
		       j.service_account_id, j.client_id, j.subscription_id, j.mode, j.dispatch_pool_id,
		       j.message_group, j.sequence, j.timeout_seconds, j.schema_id, j.status, j.max_retries,
		       j.retry_strategy, j.scheduled_for, j.expires_at, j.attempt_count, j.last_attempt_at,
		       j.completed_at, j.duration_millis, j.last_error, j.idempotency_key, j.queue,
		       j.descriptor, j.connection_id, j.not_before, j.created_at, j.updated_at,
		       j.payload_id, p.data AS payload_data, p.ref AS payload_ref, p.size AS payload_size
		  FROM msg_dispatch_jobs j
		  LEFT JOIN LATERAL (
		       SELECT p.data, p.ref, p.size
		         FROM msg_payloads p
		        WHERE j.payload_id IS NOT NULL
		          AND p.id = j.payload_id
		          AND p.created_at = j.created_at
		  ) p ON TRUE
		 WHERE j.status IN ('PENDING', 'QUEUED', 'PROCESSING', 'IN_PROGRESS', 'FAILED', 'ERROR')
		 ORDER BY j.created_at ASC, j.id ASC`)
	if err != nil {
		return stats, fmt.Errorf("msgstore: query live postgres jobs: %w", err)
	}
	defer rows.Close()

	type pendingFail struct {
		id        string
		createdAt time.Time
		reason    string
	}

	var batch []dispatchjob.DispatchJob
	var toFail []pendingFail

	flush := func() error {
		if len(batch) == 0 {
			return nil
		}
		if _, err := dst.CreateBatch(ctx, batch); err != nil {
			return fmt.Errorf("msgstore: import batch: %w", err)
		}
		for _, f := range toFail {
			if _, err := dst.FailUndelivered(ctx, f.id, f.createdAt, f.reason); err != nil {
				return fmt.Errorf("msgstore: restore failed hold for %s: %w", f.id, err)
			}
			stats.FailedImported++
		}
		stats.LiveImported += len(batch) - len(toFail)
		batch = batch[:0]
		toFail = toFail[:0]
		return nil
	}

	for rows.Next() {
		var (
			j                                  dispatchjob.DispatchJob
			kind, proto, mode                  string
			retryStrat, status                 string
			metaBytes                          []byte
			timeoutSec, maxRetries             int32
			payloadID, payloadData, payloadRef *string
			payloadSize                        *int32
		)
		if err := rows.Scan(
			&j.ID, &j.ExternalID, &j.Source, &kind, &j.Code, &j.Subject, &j.EventID, &j.CorrelationID,
			&metaBytes, &j.TargetURL, &proto, &j.Payload, &j.PayloadContentType, &j.DataOnly,
			&j.ServiceAccountID, &j.ClientID, &j.SubscriptionID, &mode, &j.DispatchPoolID,
			&j.MessageGroup, &j.Sequence, &timeoutSec, &j.SchemaID, &status, &maxRetries,
			&retryStrat, &j.ScheduledFor, &j.ExpiresAt, &j.AttemptCount, &j.LastAttemptAt,
			&j.CompletedAt, &j.DurationMillis, &j.LastError, &j.IdempotencyKey, &j.Queue,
			&j.Descriptor, &j.ConnectionID, &j.NotBefore, &j.CreatedAt, &j.UpdatedAt,
			&payloadID, &payloadData, &payloadRef, &payloadSize,
		); err != nil {
			return stats, fmt.Errorf("msgstore: scan live postgres job: %w", err)
		}
		j.Kind = dispatchjob.Kind(kind)
		j.Protocol = dispatchjob.Protocol(proto)
		j.Mode = common.DispatchMode(mode)
		j.RetryStrategy = dispatchjob.RetryStrategy(retryStrat)
		j.TimeoutSeconds = uint32(max(timeoutSec, 0))
		j.MaxRetries = uint32(max(maxRetries, 0))
		j.Status = common.DispatchPending
		if len(metaBytes) > 0 {
			_ = json.Unmarshal(metaBytes, &j.Metadata)
		}
		if payloadID != nil && *payloadID != "" {
			st := &payloadstore.Stored{
				ID:   *payloadID,
				Data: payloadData,
				Ref:  payloadRef,
			}
			if payloadSize != nil {
				st.Size = int(*payloadSize)
			}
			j.StoredPayload = st
			if payloadData != nil && j.Payload == nil {
				s := *payloadData
				j.Payload = &s
			}
		}
		batch = append(batch, j)
		if status == string(common.DispatchFailed) || status == "ERROR" {
			reason := "imported failed job"
			if j.LastError != nil && *j.LastError != "" {
				reason = *j.LastError
			}
			toFail = append(toFail, pendingFail{id: j.ID, createdAt: j.CreatedAt, reason: reason})
		}
		if len(batch) >= 500 {
			if err := flush(); err != nil {
				return stats, err
			}
		}
	}
	if err := rows.Err(); err != nil {
		return stats, fmt.Errorf("msgstore: iterate live postgres jobs: %w", err)
	}
	if err := flush(); err != nil {
		return stats, err
	}
	return stats, nil
}

// ExportLiveToPostgres writes all live (due and future-scheduled PENDING, plus
// QUEUED/PROCESSING reset to PENDING) and group-holding FAILED jobs from src
// back into PostgreSQL via dispatchjob.Lifecycle (preserving the single-writer
// invariant and reconstructing NewPayload from StoredPayload) for a clean
// rollback to FC_MSG_STORE=postgres.
func ExportLiveToPostgres(ctx context.Context, src DispatchStore, dst *dispatchjob.Repository) (int, error) {
	allJobs, err := collectJobsForExport(ctx, src)
	if err != nil {
		return 0, err
	}
	if len(allJobs) == 0 {
		return 0, nil
	}

	type pendingFail struct {
		id        string
		createdAt time.Time
		reason    string
	}

	var exported int
	for start := 0; start < len(allJobs); start += 500 {
		chunk := allJobs[start:min(start+500, len(allJobs))]
		var (
			createBatch []dispatchjob.DispatchJob
			fanOutPtrs  []dispatchjob.FanOutJob
			toFail      []pendingFail
			resetIDs    []string
		)

		for i := range chunk {
			j := chunk[i]
			switch j.Status {
			case common.DispatchFailed, "ERROR":
				reason := "exported failed job"
				if j.LastError != nil && *j.LastError != "" {
					reason = *j.LastError
				}
				toFail = append(toFail, pendingFail{id: j.ID, createdAt: j.CreatedAt, reason: reason})
			case common.DispatchQueued, common.DispatchProcessing, "IN_PROGRESS":
				resetIDs = append(resetIDs, j.ID)
			case common.DispatchPending, common.DispatchCompleted, common.DispatchCancelled, common.DispatchExpired:
			}
			j.Status = common.DispatchPending

			if j.StoredPayload != nil && j.StoredPayload.ID != "" {
				row, hasOwnRow, rerr := storedToPayloadRow(j.StoredPayload, j.CreatedAt)
				if rerr != nil {
					return exported, fmt.Errorf("msgstore: export payload for job %s: %w", j.ID, rerr)
				}
				if hasOwnRow {
					j.NewPayload = &row
				} else if fo, ok := toFanOutPointerJob(j); ok {
					fanOutPtrs = append(fanOutPtrs, fo)
					continue
				}
			}
			createBatch = append(createBatch, j)
		}

		insertedIDs := make(map[string]struct{}, len(chunk))
		if len(createBatch) > 0 {
			rows, cerr := createBatchResilient(ctx, dst, createBatch)
			if cerr != nil {
				return exported, fmt.Errorf("msgstore: export write to postgres: %w", cerr)
			}
			for _, r := range rows {
				insertedIDs[r.ID] = struct{}{}
			}
			exported += len(rows)
		}
		if len(fanOutPtrs) > 0 {
			rows, ferr := dst.Lifecycle().CreateFanOut(ctx, fanOutPtrs)
			if ferr != nil {
				return exported, fmt.Errorf("msgstore: export fanout jobs to postgres: %w", ferr)
			}
			for _, r := range rows {
				insertedIDs[r.ID] = struct{}{}
			}
			exported += len(rows)
		}

		// Restore FAILED holds in Postgres so BLOCK_ON_ERROR ordering survives rollback.
		for _, f := range toFail {
			if _, ferr := dst.Lifecycle().FailUndelivered(ctx, f.id, f.createdAt, f.reason); ferr != nil {
				return exported, fmt.Errorf("msgstore: export restore failed hold for %s: %w", f.id, ferr)
			}
		}

		// If any job that was QUEUED/PROCESSING in src already existed in Postgres
		// before rollback, ensure its Postgres status is reset to PENDING too.
		var preExistingInFlight []string
		for _, id := range resetIDs {
			if _, wasInserted := insertedIDs[id]; !wasInserted {
				preExistingInFlight = append(preExistingInFlight, id)
			}
		}
		if len(preExistingInFlight) > 0 {
			if _, serr := dst.Lifecycle().SettleAcked(ctx, preExistingInFlight, "cutover export: reset in-flight job to PENDING"); serr != nil {
				return exported, fmt.Errorf("msgstore: export reset in-flight jobs: %w", serr)
			}
		}
	}
	return exported, nil
}

func collectJobsForExport(ctx context.Context, src DispatchStore) ([]dispatchjob.DispatchJob, error) {
	if exp, ok := src.(LiveJobsExporter); ok {
		jobs, err := exp.LiveAndHoldingJobs(ctx)
		if err != nil {
			return nil, fmt.Errorf("msgstore: snapshot live jobs: %w", err)
		}
		return jobs, nil
	}

	// Fallback for generic DispatchStore implementations: reset in-flight
	// QUEUED/PROCESSING jobs back to PENDING and drain ClaimPending.
	farFuture := time.Now().UTC().Add(365 * 24 * time.Hour)
	if _, err := src.RecoverStaleQueued(ctx, farFuture); err != nil {
		return nil, fmt.Errorf("msgstore: export recover queued: %w", err)
	}
	if _, err := src.RecoverStaleProcessing(ctx, farFuture); err != nil {
		return nil, fmt.Errorf("msgstore: export recover processing: %w", err)
	}

	var all []dispatchjob.DispatchJob
	seen := make([]string, 0, 500)
	for {
		claims, err := src.ClaimPending(ctx, ClaimRequest{Limit: 500, InFlight: seen})
		if err != nil {
			return nil, fmt.Errorf("msgstore: export claim: %w", err)
		}
		if len(claims) == 0 {
			return all, nil
		}
		ids := make([]string, len(claims))
		for i, c := range claims {
			ids[i] = c.ID
			seen = append(seen, c.ID)
		}
		jobs, err := src.FindByIDs(ctx, ids)
		if err != nil {
			return nil, fmt.Errorf("msgstore: export load %d jobs: %w", len(ids), err)
		}
		if len(jobs) == 0 {
			return all, nil
		}
		all = append(all, jobs...)
	}
}

func storedToPayloadRow(st *payloadstore.Stored, createdAt time.Time) (payloadstore.Row, bool, error) {
	if st == nil || st.ID == "" {
		return payloadstore.Row{}, false, nil
	}
	if st.Ref != nil {
		ref, err := payloadstore.ParseRef(*st.Ref)
		if err != nil {
			return payloadstore.Row{}, false, err
		}
		return payloadstore.Row{
			ID:        st.ID,
			CreatedAt: createdAt,
			Ref:       &ref,
			Size:      st.Size,
		}, true, nil
	}
	if st.Data != nil {
		return payloadstore.Row{
			ID:        st.ID,
			CreatedAt: createdAt,
			Data:      []byte(*st.Data),
			Size:      st.Size,
		}, true, nil
	}
	return payloadstore.Row{}, false, nil
}

func toFanOutPointerJob(j dispatchjob.DispatchJob) (dispatchjob.FanOutJob, bool) {
	if j.SubscriptionID == nil || j.EventID == nil || j.StoredPayload == nil || j.StoredPayload.ID == "" {
		return dispatchjob.FanOutJob{}, false
	}
	var src string
	if j.Source != nil {
		src = *j.Source
	}
	var ik string
	if j.IdempotencyKey != nil {
		ik = *j.IdempotencyKey
	}
	var meta json.RawMessage
	if len(j.Metadata) > 0 {
		if raw, err := json.Marshal(j.Metadata); err == nil {
			meta = raw
		}
	}
	pid := j.StoredPayload.ID
	return dispatchjob.FanOutJob{
		ID:             j.ID,
		Code:           j.Code,
		Source:         src,
		Subject:        j.Subject,
		EventID:        *j.EventID,
		CorrelationID:  j.CorrelationID,
		TargetURL:      j.TargetURL,
		PayloadID:      &pid,
		DataOnly:       j.DataOnly,
		ServiceAcctID:  j.ServiceAccountID,
		ClientID:       j.ClientID,
		SubscriptionID: *j.SubscriptionID,
		Mode:           string(j.Mode),
		DispatchPoolID: j.DispatchPoolID,
		MessageGroup:   j.MessageGroup,
		Sequence:       j.Sequence,
		TimeoutSeconds: int32(j.TimeoutSeconds),
		MaxRetries:     int32(j.MaxRetries),
		IdempotencyKey: ik,
		CreatedAt:      j.CreatedAt,
		Descriptor:     j.Descriptor,
		Metadata:       meta,
		Queue:          j.Queue,
		NotBefore:      j.NotBefore,
		ExpiresAt:      j.ExpiresAt,
	}, true
}

// createBatchResilient writes jobs via Lifecycle.CreateBatch. If pgsink already
// projected a job's msg_payloads row into PostgreSQL (causing Lifecycle's
// unconditional msg_payloads insert to hit SQLSTATE 23505), it falls back per
// job so pre-projected payload rows never block cutover rollback.
func createBatchResilient(ctx context.Context, dst *dispatchjob.Repository, jobs []dispatchjob.DispatchJob) ([]dispatchjob.JobRow, error) {
	rows, err := dst.Lifecycle().CreateBatch(ctx, jobs)
	if err == nil {
		return rows, nil
	}
	if pgErr, ok := errors.AsType[*pgconn.PgError](err); !ok || pgErr.Code != "23505" {
		return nil, err
	}

	var out []dispatchjob.JobRow
	for i := range jobs {
		j := jobs[i]
		r, serr := dst.Lifecycle().CreateBatch(ctx, []dispatchjob.DispatchJob{j})
		if serr == nil {
			out = append(out, r...)
			continue
		}
		pgErr, isPG := errors.AsType[*pgconn.PgError](serr)
		if !isPG || pgErr.Code != "23505" || j.NewPayload == nil {
			return out, serr
		}
		if fo, ok := toFanOutPointerJob(j); ok {
			fr, ferr := dst.Lifecycle().CreateFanOut(ctx, []dispatchjob.FanOutJob{fo})
			if ferr != nil {
				return out, ferr
			}
			out = append(out, fr...)
			continue
		}
		rowCopy := *j.NewPayload
		rowCopy.ID = tsid.GenerateUntyped()
		j.NewPayload = &rowCopy
		r, serr = dst.Lifecycle().CreateBatch(ctx, []dispatchjob.DispatchJob{j})
		if serr != nil {
			return out, serr
		}
		out = append(out, r...)
	}
	return out, nil
}
