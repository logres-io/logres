// Package outboxrelay drains control-plane domain events written inside
// PostgreSQL UnitOfWork transactions (msg_platform_event_outbox) into a
// pluggable msgstore.EventStore when FC_MSG_STORE != postgres
// (docs/message-store-design.md §8).
package outboxrelay

import (
	"context"
	"encoding/json"
	"fmt"
	"log/slog"
	"time"

	"github.com/jackc/pgx/v5"
	"github.com/jackc/pgx/v5/pgxpool"

	"github.com/logres-io/logres/internal/msgstore"
	"github.com/logres-io/logres/internal/platform/event"
)

const (
	defaultBatchSize    = 200
	defaultPollInterval = 100 * time.Millisecond
)

// WriteTx inserts one domain event into msg_platform_event_outbox inside the
// caller's PostgreSQL UnitOfWork transaction so control-plane mutations,
// aud_logs, and domain events stay strictly atomic without 2PC.
func WriteTx(ctx context.Context, tx pgx.Tx, ev event.Event) error {
	data := string(ev.Data)
	if data == "" {
		data = "{}"
	}
	var ctxJSON []byte
	if len(ev.Context) > 0 {
		var err error
		ctxJSON, err = json.Marshal(ev.Context)
		if err != nil {
			return fmt.Errorf("outboxrelay: marshal context: %w", err)
		}
	}
	t := ev.Time
	if t.IsZero() {
		t = ev.CreatedAt
	}
	if t.IsZero() {
		t = time.Now().UTC()
	}
	ca := ev.CreatedAt
	if ca.IsZero() {
		ca = t
	}
	spec := ev.SpecVersion
	if spec == "" {
		spec = "1.0"
	}
	dedup := ev.DeduplicationID
	if dedup == "" {
		dedup = ev.ID
	}
	var aud *string
	if ev.Audience != nil && *ev.Audience != "" {
		aud = ev.Audience
	}
	_, err := tx.Exec(ctx,
		`INSERT INTO msg_platform_event_outbox
		     (id, spec_version, type, source, subject, time, data, context_data,
		      deduplication_id, client_id, message_group, correlation_id, causation_id,
		      audience_application_code, created_at)
		 VALUES ($1, $2, $3, $4, $5, $6, $7, $8::jsonb, $9, $10, $11, $12, $13, $14, $15)
		 ON CONFLICT (id) DO NOTHING`,
		ev.ID, spec, ev.Type, ev.Source, ev.Subject, t.UTC(), data, ctxJSON,
		dedup, ev.ClientID, ev.MessageGroup, ev.CorrelationID, ev.CausationID, aud, ca.UTC(),
	)
	if err != nil {
		return fmt.Errorf("outboxrelay: insert outbox event %s: %w", ev.ID, err)
	}
	return nil
}

// Relay drains rows from msg_platform_event_outbox into EventStore.Ingest.
type Relay struct {
	pool         *pgxpool.Pool
	events       msgstore.EventStore
	batchSize    int
	pollInterval time.Duration
}

// New constructs a Relay draining pool's msg_platform_event_outbox into events.
func New(pool *pgxpool.Pool, events msgstore.EventStore) *Relay {
	return &Relay{
		pool:         pool,
		events:       events,
		batchSize:    defaultBatchSize,
		pollInterval: defaultPollInterval,
	}
}

// Step claims one batch of pending outbox rows, ingests them into EventStore
// (idempotent via deduplication_id), and deletes the committed rows.
// Returns the number of outbox rows drained.
func (r *Relay) Step(ctx context.Context) (int, error) {
	tx, err := r.pool.Begin(ctx)
	if err != nil {
		return 0, fmt.Errorf("outboxrelay: begin: %w", err)
	}
	defer func() { _ = tx.Rollback(ctx) }()

	rows, err := tx.Query(ctx,
		`SELECT id, spec_version, type, source, subject, time, data, context_data,
		        deduplication_id, client_id, message_group, correlation_id, causation_id,
		        audience_application_code, created_at
		   FROM msg_platform_event_outbox
		  ORDER BY created_at ASC, id ASC
		  LIMIT $1
		  FOR UPDATE SKIP LOCKED`, r.batchSize)
	if err != nil {
		return 0, fmt.Errorf("outboxrelay: claim: %w", err)
	}

	var batch []event.Event
	var ids []string
	for rows.Next() {
		var (
			ev       event.Event
			subject  *string
			data     string
			ctxBytes []byte
		)
		if err := rows.Scan(
			&ev.ID, &ev.SpecVersion, &ev.Type, &ev.Source, &subject, &ev.Time,
			&data, &ctxBytes, &ev.DeduplicationID, &ev.ClientID, &ev.MessageGroup,
			&ev.CorrelationID, &ev.CausationID, &ev.Audience, &ev.CreatedAt,
		); err != nil {
			rows.Close()
			return 0, fmt.Errorf("outboxrelay: scan: %w", err)
		}
		if subject != nil {
			ev.Subject = *subject
		}
		ev.Data = json.RawMessage(data)
		ev.DataSize = len(data)
		ev.Context = []event.ContextEntry{}
		if len(ctxBytes) > 0 {
			_ = json.Unmarshal(ctxBytes, &ev.Context)
		}
		batch = append(batch, ev)
		ids = append(ids, ev.ID)
	}
	rows.Close()
	if err := rows.Err(); err != nil {
		return 0, fmt.Errorf("outboxrelay: rows: %w", err)
	}
	if len(batch) == 0 {
		return 0, nil
	}

	if _, err := r.events.Ingest(ctx, batch); err != nil {
		return 0, fmt.Errorf("outboxrelay: ingest %d events: %w", len(batch), err)
	}

	if _, err := tx.Exec(ctx, `DELETE FROM msg_platform_event_outbox WHERE id = ANY($1)`, ids); err != nil {
		return 0, fmt.Errorf("outboxrelay: delete drained rows: %w", err)
	}
	if err := tx.Commit(ctx); err != nil {
		return 0, fmt.Errorf("outboxrelay: commit: %w", err)
	}
	return len(batch), nil
}

// Run loops draining msg_platform_event_outbox until ctx is cancelled.
func (r *Relay) Run(ctx context.Context) {
	slog.Info("msgstore platform event outbox relay started")
	defer slog.Info("msgstore platform event outbox relay stopped")

	for ctx.Err() == nil {
		n, err := r.Step(ctx)
		if err != nil {
			if ctx.Err() != nil {
				return
			}
			slog.Warn("outboxrelay: step failed", "err", err)
		}
		if n < r.batchSize {
			t := time.NewTimer(r.pollInterval)
			select {
			case <-ctx.Done():
				t.Stop()
				return
			case <-t.C:
			}
		}
	}
}
