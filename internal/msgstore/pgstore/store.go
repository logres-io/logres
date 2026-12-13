// Package pgstore implements msgstore.EventStore and msgstore.DispatchStore
// backed by the existing PostgreSQL msg_events and msg_dispatch_jobs tables.
//
// All msg_dispatch_jobs writes delegate strictly to dispatchjob.Lifecycle and
// dispatchjob.Repository so the single-writer invariant enforced by
// TestOnlyTheLifecycleWritesDispatchJobs is preserved.
package pgstore

import (
	"context"
	"time"

	"github.com/jackc/pgx/v5/pgxpool"

	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore"
	"github.com/flowcatalyst/flowcatalyst-go/internal/platform/dispatchjob"
	"github.com/flowcatalyst/flowcatalyst-go/internal/platform/event"
)

// New constructs a Postgres-backed msgstore.Store wrapping the existing
// event and dispatch-job repositories.
func New(pool *pgxpool.Pool, events *event.Repository, jobs *dispatchjob.Repository) *msgstore.Store {
	if events == nil {
		events = event.NewRepository(pool)
	}
	if jobs == nil {
		jobs = dispatchjob.NewRepository(pool)
	}
	return &msgstore.Store{
		Kind:   msgstore.KindPostgres,
		Events: NewEventStore(pool, events),
		Jobs:   NewDispatchStore(pool, jobs),
	}
}

func pingHealth(ctx context.Context, pool *pgxpool.Pool) msgstore.StoreHealth {
	if pool == nil {
		return msgstore.StoreHealth{
			Status: msgstore.HealthDown,
			Kind:   msgstore.KindPostgres,
			Error:  "postgres pool is nil",
		}
	}
	pctx, cancel := context.WithTimeout(ctx, 2*time.Second)
	defer cancel()
	if err := pool.Ping(pctx); err != nil {
		return msgstore.StoreHealth{
			Status: msgstore.HealthDown,
			Kind:   msgstore.KindPostgres,
			Error:  err.Error(),
		}
	}
	return msgstore.StoreHealth{
		Status: msgstore.HealthUp,
		Kind:   msgstore.KindPostgres,
	}
}
