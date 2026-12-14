package msgstore

import (
	"context"
	"encoding/json"
	"fmt"
	"time"

	"github.com/jackc/pgx/v5/pgxpool"

	"github.com/flowcatalyst/flowcatalyst-go/internal/common"
	"github.com/flowcatalyst/flowcatalyst-go/internal/platform/dispatchjob"
)

// CutoverStats reports how many live and group-holding jobs were transferred
// between PostgreSQL and a pluggable DispatchStore (docs/message-store-design.md §9.3).
type CutoverStats struct {
	LiveImported   int
	FailedImported int
}

// ImportLiveFromPostgres copies all live (PENDING, QUEUED, PROCESSING,
// IN_PROGRESS) and group-holding (FAILED, ERROR) rows from PostgreSQL
// msg_dispatch_jobs into dst so a deployment can cut over from Postgres to a
// local/object-store engine without losing in-flight work or BLOCK_ON_ERROR
// holds. QUEUED and PROCESSING rows enter dst as PENDING so the scheduler
// cleanly re-dispatches them after cutover; FAILED/ERROR rows are marked
// FAILED (without bumping attempts) so BLOCK_ON_ERROR holds remain intact.
func ImportLiveFromPostgres(ctx context.Context, pool *pgxpool.Pool, dst DispatchStore) (CutoverStats, error) {
	var stats CutoverStats

	rows, err := pool.Query(ctx, `
		SELECT id, external_id, source, kind, code, subject, event_id, correlation_id,
		       metadata, target_url, protocol, payload, payload_content_type, data_only,
		       service_account_id, client_id, subscription_id, mode, dispatch_pool_id,
		       message_group, sequence, timeout_seconds, schema_id, status, max_retries,
		       retry_strategy, scheduled_for, expires_at, attempt_count, last_attempt_at,
		       completed_at, duration_millis, last_error, idempotency_key, queue,
		       descriptor, connection_id, not_before, created_at, updated_at
		  FROM msg_dispatch_jobs
		 WHERE status IN ('PENDING', 'QUEUED', 'PROCESSING', 'IN_PROGRESS', 'FAILED', 'ERROR')
		 ORDER BY created_at ASC, id ASC`)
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
			j                      dispatchjob.DispatchJob
			kind, proto, mode      string
			retryStrat, status     string
			metaBytes              []byte
			timeoutSec, maxRetries int32
		)
		if err := rows.Scan(
			&j.ID, &j.ExternalID, &j.Source, &kind, &j.Code, &j.Subject, &j.EventID, &j.CorrelationID,
			&metaBytes, &j.TargetURL, &proto, &j.Payload, &j.PayloadContentType, &j.DataOnly,
			&j.ServiceAccountID, &j.ClientID, &j.SubscriptionID, &mode, &j.DispatchPoolID,
			&j.MessageGroup, &j.Sequence, &timeoutSec, &j.SchemaID, &status, &maxRetries,
			&retryStrat, &j.ScheduledFor, &j.ExpiresAt, &j.AttemptCount, &j.LastAttemptAt,
			&j.CompletedAt, &j.DurationMillis, &j.LastError, &j.IdempotencyKey, &j.Queue,
			&j.Descriptor, &j.ConnectionID, &j.NotBefore, &j.CreatedAt, &j.UpdatedAt,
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

// ExportLiveToPostgres writes all due/pending jobs claimed from src back into
// PostgreSQL via dispatchjob.Lifecycle (preserving the single-writer invariant)
// for a clean rollback to FC_MSG_STORE=postgres.
func ExportLiveToPostgres(ctx context.Context, src DispatchStore, dst *dispatchjob.Repository) (int, error) {
	var exported int
	seen := make([]string, 0, 500)
	for {
		claims, err := src.ClaimPending(ctx, ClaimRequest{Limit: 500, InFlight: seen})
		if err != nil {
			return exported, fmt.Errorf("msgstore: export claim: %w", err)
		}
		if len(claims) == 0 {
			return exported, nil
		}
		ids := make([]string, len(claims))
		for i, c := range claims {
			ids[i] = c.ID
			seen = append(seen, c.ID)
		}
		jobs, err := src.FindByIDs(ctx, ids)
		if err != nil {
			return exported, fmt.Errorf("msgstore: export load %d jobs: %w", len(ids), err)
		}
		if len(jobs) == 0 {
			return exported, nil
		}
		rows, err := dst.Lifecycle().CreateBatch(ctx, jobs)
		if err != nil {
			return exported, fmt.Errorf("msgstore: export write to postgres: %w", err)
		}
		exported += len(rows)
	}
}
