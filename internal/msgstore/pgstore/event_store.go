package pgstore

import (
	"context"
	"encoding/json"
	"fmt"

	"github.com/jackc/pgx/v5/pgxpool"

	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore"
	"github.com/flowcatalyst/flowcatalyst-go/internal/platform/event"
	"github.com/flowcatalyst/flowcatalyst-go/internal/platform/shared/payloadstore"
	"github.com/flowcatalyst/flowcatalyst-go/internal/platform/shared/repocommon"
)

// EventStore implements msgstore.EventStore over PostgreSQL msg_events.
type EventStore struct {
	pool *pgxpool.Pool
	repo *event.Repository
}

var _ msgstore.EventStore = (*EventStore)(nil)

// NewEventStore wraps an existing *event.Repository.
func NewEventStore(pool *pgxpool.Pool, repo *event.Repository) *EventStore {
	if repo == nil {
		repo = event.NewRepository(pool)
	}
	return &EventStore{pool: pool, repo: repo}
}

func (s *EventStore) Ingest(ctx context.Context, events []event.Event) (event.IngestResult, error) {
	return s.repo.Ingest(ctx, events)
}

func (s *EventStore) FindRawByID(ctx context.Context, id string) (*event.Event, error) {
	return s.repo.FindRawByID(ctx, id)
}

func (s *EventStore) FindRawByIDScoped(ctx context.Context, id string, accessibleClientIDs *[]string) (*event.Event, error) {
	return s.repo.FindRawByIDScoped(ctx, id, accessibleClientIDs)
}

func (s *EventStore) FindByDeduplicationID(ctx context.Context, deduplicationID string) (*event.Event, error) {
	return s.repo.FindByDeduplicationID(ctx, deduplicationID)
}

func (s *EventStore) IDsByDeduplicationID(ctx context.Context, deduplicationIDs []string) (map[string]string, error) {
	return s.repo.IDsByDeduplicationID(ctx, deduplicationIDs)
}

// ScanRange streams write-side events in ascending (created_at, id) order
// matching filter. Offloaded payload data is left unresolved (StoredData
// carries the reference; callers needing bytes resolve via payloadstore).
func (s *EventStore) ScanRange(ctx context.Context, filter msgstore.ScanFilter, fn func(event.Event) error) error {
	var f repocommon.Filter
	if !filter.From.IsZero() {
		f.Clause("e.created_at >= $%d", filter.From.UTC())
	}
	if !filter.To.IsZero() {
		f.Clause("e.created_at <= $%d", filter.To.UTC())
	}
	if filter.ClientID != nil {
		f.Clause("e.client_id = $%d", *filter.ClientID)
	}
	if len(filter.EventTypes) > 0 {
		f.Clause("e.type = ANY($%d)", filter.EventTypes)
	}

	q := `SELECT e.id, e.spec_version, e.type, e.source, e.subject, e.time,
	             CASE WHEN e.payload_id IS NULL THEN e.data::text END,
	             e.deduplication_id, e.client_id, e.message_group,
	             e.correlation_id, e.causation_id, e.context_data, e.created_at,
	             e.payload_id, p.data, p.ref, p.size
	        FROM msg_events e
	        LEFT JOIN LATERAL (
	            SELECT mp.data, mp.ref, mp.size
	              FROM msg_payloads mp
	             WHERE e.payload_id IS NOT NULL
	               AND mp.id = e.payload_id
	               AND mp.created_at = e.created_at
	        ) p ON TRUE` + f.Where() + ` ORDER BY e.created_at ASC, e.id ASC`

	rows, err := s.pool.Query(ctx, q, f.Args()...)
	if err != nil {
		return fmt.Errorf("pgstore: scan range: %w", err)
	}
	defer rows.Close()

	for rows.Next() {
		var (
			ev                           event.Event
			legacyData, subject, dedupID *string
			ctxBytes                     []byte
			payloadID, pData, pRef       *string
			pSize                        *int32
		)
		if err := rows.Scan(
			&ev.ID, &ev.SpecVersion, &ev.Type, &ev.Source, &subject, &ev.Time,
			&legacyData, &dedupID, &ev.ClientID, &ev.MessageGroup,
			&ev.CorrelationID, &ev.CausationID, &ctxBytes, &ev.CreatedAt,
			&payloadID, &pData, &pRef, &pSize,
		); err != nil {
			return fmt.Errorf("pgstore: scan range row: %w", err)
		}
		if subject != nil {
			ev.Subject = *subject
		}
		if dedupID != nil {
			ev.DeduplicationID = *dedupID
		}
		if st := payloadstore.FromJoin(payloadID, pData, pRef, pSize); st != nil {
			ev.StoredData = st
			ev.DataSize = st.Size
			switch {
			case st.Data != nil:
				ev.Data = json.RawMessage(*st.Data)
			case st.Offloaded():
				ev.DataOffloaded = true
			}
		} else if legacyData != nil && len(*legacyData) > 0 {
			ev.Data = json.RawMessage(*legacyData)
			ev.DataSize = len(*legacyData)
		}
		ev.Context = []event.ContextEntry{}
		if len(ctxBytes) > 0 {
			_ = json.Unmarshal(ctxBytes, &ev.Context)
			if ev.Context == nil {
				ev.Context = []event.ContextEntry{}
			}
		}
		if err := fn(ev); err != nil {
			return err
		}
	}
	return rows.Err()
}

func (s *EventStore) Health(ctx context.Context) msgstore.StoreHealth {
	return pingHealth(ctx, s.pool)
}

// Close is a no-op because pgstore does not own the shared pgxpool.Pool.
func (s *EventStore) Close() error { return nil }
