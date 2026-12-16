package usecasepgx

import (
	"context"
	"fmt"

	"github.com/jackc/pgx/v5"
	"github.com/logres-io/go-sdk/internal/sealed"
	"github.com/logres-io/go-sdk/usecase"
)

// TxScopedUnitOfWork is a UnitOfWork bound to an externally-orchestrated
// transaction opened by Run. Every commit performed against it joins
// that single transaction. The scoped UoW does NOT close the tx; the
// surrounding Run does (commits on Success, rolls back on Failure).
//
// Use TxScopedUnitOfWork.WithTx for ad-hoc writes that must be atomic
// with the events the scoped UoW produces (e.g. updating a non-aggregate
// row, raw SQL on a join table).
type TxScopedUnitOfWork struct {
	tx   pgx.Tx
	sink Sink
}

// WithTx invokes the callback with the underlying pgx.Tx so callers can
// run ad-hoc writes (raw SQL, repository methods) on the same tx as the
// outbox / audit rows. Throws propagate to trigger rollback of the
// entire Run block.
func (s *TxScopedUnitOfWork) WithTx(ctx context.Context, fn func(pgx.Tx) error) error {
	return fn(s.tx)
}

// Sink returns the configured sink. Useful when constructing other use
// cases that take a Sink directly.
func (s *TxScopedUnitOfWork) Sink() Sink { return s.sink }

// Run opens one transaction on the pool, builds a TxScopedUnitOfWork
// bound to it, and invokes fn. Commits on Success, rolls back on
// Failure or panic. Use this when a handler needs to compose multiple
// aggregate writes (or non-aggregate writes via WithTx) atomically.
//
// Run is a free function because Go does not allow type parameters on
// methods. Pass the UnitOfWork as the first argument:
//
//	result := usecasepgx.Run(ctx, uow, func(s *usecasepgx.TxScopedUnitOfWork) usecase.Result[OrderShipped] {
//	    if r := usecasepgx.CommitScoped(ctx, s, &order, orderRepo, shipEvent, shipCmd); !usecase.IsSuccess(r) {
//	        return r
//	    }
//	    return usecasepgx.CommitScoped(ctx, s, &ledger, ledgerRepo, debitEvent, debitCmd)
//	})
func Run[R any](
	ctx context.Context,
	uow *UnitOfWork,
	fn func(*TxScopedUnitOfWork) usecase.Result[R],
) usecase.Result[R] {
	tx, err := uow.pool.Begin(ctx)
	if err != nil {
		return usecase.Failure[R](usecase.Internal("TX_BEGIN", "could not open orchestration transaction", err))
	}
	defer func() {
		if r := recover(); r != nil {
			_ = tx.Rollback(ctx)
			panic(r)
		}
	}()

	scoped := &TxScopedUnitOfWork{tx: tx, sink: uow.sink}
	result := fn(scoped)

	if usecase.IsSuccess(result) {
		if err := tx.Commit(ctx); err != nil {
			return usecase.Failure[R](usecase.Internal("TX_COMMIT", "could not commit orchestration tx", err))
		}
		return result
	}
	_ = tx.Rollback(ctx)
	return result
}

// RunErr opens one transaction on the pool, builds a TxScopedUnitOfWork
// bound to it, invokes fn, and commits on a nil error / rolls back on a
// non-nil error or panic. It is the error-returning sibling of Run, for
// multi-aggregate orchestrations whose outcome is a custom value rather than
// a single sealed event (the caller captures that value in a closure). Every
// aggregate write inside fn must still go through the scoped Commit* helpers,
// so each change is accompanied by its event + audit in this same tx.
func RunErr(
	ctx context.Context,
	uow *UnitOfWork,
	fn func(*TxScopedUnitOfWork) error,
) error {
	tx, err := uow.pool.Begin(ctx)
	if err != nil {
		return usecase.Internal("TX_BEGIN", "could not open orchestration transaction", err)
	}
	defer func() {
		if r := recover(); r != nil {
			_ = tx.Rollback(ctx)
			panic(r)
		}
	}()

	scoped := &TxScopedUnitOfWork{tx: tx, sink: uow.sink}
	if err := fn(scoped); err != nil {
		_ = tx.Rollback(ctx)
		return err
	}
	if err := tx.Commit(ctx); err != nil {
		return usecase.Internal("TX_COMMIT", "could not commit orchestration tx", err)
	}
	return nil
}

// CommitScoped is the Commit equivalent for a TxScopedUnitOfWork. It
// appends the aggregate write + event + audit to the open transaction
// but does NOT commit; the surrounding Run does.
func CommitScoped[A usecase.HasID, E usecase.DomainEvent, C any](
	ctx context.Context,
	scoped *TxScopedUnitOfWork,
	aggregate *A,
	repo Persist[A],
	event E,
	command C,
	opts ...CommitOption,
) usecase.Result[E] {
	jobs, jerr := prepareJobs(scoped.sink, event, opts)
	if jerr != nil {
		return usecase.Failure[E](jerr)
	}
	dbTx := newDbTx(scoped.tx)
	if err := repo.Persist(ctx, aggregate, dbTx); err != nil {
		return usecase.Failure[E](storeFailure("PERSIST", "repository persist failed", err))
	}
	if ue := writeOutbox(ctx, scoped.sink, dbTx, event, jobs, command); ue != nil {
		return usecase.Failure[E](ue)
	}
	return usecase.Success[E](sealed.New(), event)
}

// CommitDeleteScoped is the CommitDelete equivalent for a TxScopedUnitOfWork.
func CommitDeleteScoped[A usecase.HasID, E usecase.DomainEvent, C any](
	ctx context.Context,
	scoped *TxScopedUnitOfWork,
	aggregate *A,
	repo Persist[A],
	event E,
	command C,
	opts ...CommitOption,
) usecase.Result[E] {
	jobs, jerr := prepareJobs(scoped.sink, event, opts)
	if jerr != nil {
		return usecase.Failure[E](jerr)
	}
	dbTx := newDbTx(scoped.tx)
	if err := repo.Delete(ctx, aggregate, dbTx); err != nil {
		return usecase.Failure[E](storeFailure("DELETE", "repository delete failed", err))
	}
	if ue := writeOutbox(ctx, scoped.sink, dbTx, event, jobs, command); ue != nil {
		return usecase.Failure[E](ue)
	}
	return usecase.Success[E](sealed.New(), event)
}

// CommitAllScoped is the CommitAll equivalent for a TxScopedUnitOfWork.
func CommitAllScoped[A usecase.HasID, E usecase.DomainEvent, C any](
	ctx context.Context,
	scoped *TxScopedUnitOfWork,
	aggregates []A,
	repo Persist[A],
	event E,
	command C,
	opts ...CommitOption,
) usecase.Result[E] {
	jobs, jerr := prepareJobs(scoped.sink, event, opts)
	if jerr != nil {
		return usecase.Failure[E](jerr)
	}
	dbTx := newDbTx(scoped.tx)
	for i := range aggregates {
		if err := repo.Persist(ctx, &aggregates[i], dbTx); err != nil {
			return usecase.Failure[E](storeFailure("PERSIST_BATCH", fmt.Sprintf("persist failed at index %d", i), err))
		}
	}
	if ue := writeOutbox(ctx, scoped.sink, dbTx, event, jobs, command); ue != nil {
		return usecase.Failure[E](ue)
	}
	return usecase.Success[E](sealed.New(), event)
}

// CommitSyncScoped is the CommitSync equivalent for a TxScopedUnitOfWork.
func CommitSyncScoped[A usecase.HasID, RE usecase.DomainEvent, C any](
	ctx context.Context,
	scoped *TxScopedUnitOfWork,
	repo Persist[A],
	saves []SyncSaveItem[A],
	deletes []SyncDeleteItem[A],
	rollup RE,
	command C,
	opts ...CommitOption,
) usecase.Result[RE] {
	jobs, jerr := prepareJobs(scoped.sink, rollup, opts)
	if jerr != nil {
		return usecase.Failure[RE](jerr)
	}
	dbTx := newDbTx(scoped.tx)
	for i := range saves {
		if err := repo.Persist(ctx, saves[i].Aggregate, dbTx); err != nil {
			return usecase.Failure[RE](storeFailure("PERSIST_BATCH", fmt.Sprintf("sync save failed at index %d", i), err))
		}
		if err := scoped.sink.WriteEvent(ctx, dbTx, saves[i].Event); err != nil {
			return usecase.Failure[RE](usecase.Internal("EVENT_WRITE", fmt.Sprintf("per-row save event write failed at index %d", i), err))
		}
		if err := scoped.sink.WriteAudit(ctx, dbTx, saves[i].Event, command); err != nil {
			return usecase.Failure[RE](usecase.Internal("AUDIT_WRITE", fmt.Sprintf("per-row save audit write failed at index %d", i), err))
		}
	}
	for i := range deletes {
		if err := repo.Delete(ctx, deletes[i].Aggregate, dbTx); err != nil {
			return usecase.Failure[RE](storeFailure("DELETE_BATCH", fmt.Sprintf("sync delete failed at index %d", i), err))
		}
		if err := scoped.sink.WriteEvent(ctx, dbTx, deletes[i].Event); err != nil {
			return usecase.Failure[RE](usecase.Internal("EVENT_WRITE", fmt.Sprintf("per-row delete event write failed at index %d", i), err))
		}
		if err := scoped.sink.WriteAudit(ctx, dbTx, deletes[i].Event, command); err != nil {
			return usecase.Failure[RE](usecase.Internal("AUDIT_WRITE", fmt.Sprintf("per-row delete audit write failed at index %d", i), err))
		}
	}
	if err := scoped.sink.WriteEvent(ctx, dbTx, rollup); err != nil {
		return usecase.Failure[RE](usecase.Internal("EVENT_WRITE", "rollup event write failed", err))
	}
	if ue := jobs.write(ctx, dbTx); ue != nil {
		return usecase.Failure[RE](ue)
	}
	if err := scoped.sink.WriteAudit(ctx, dbTx, rollup, command); err != nil {
		return usecase.Failure[RE](usecase.Internal("AUDIT_WRITE", "rollup audit write failed", err))
	}
	return usecase.Success[RE](sealed.New(), rollup)
}

// EmitEventScoped is the EmitEvent equivalent for a TxScopedUnitOfWork.
func EmitEventScoped[E usecase.DomainEvent, C any](
	ctx context.Context,
	scoped *TxScopedUnitOfWork,
	event E,
	command C,
	opts ...CommitOption,
) usecase.Result[E] {
	jobs, jerr := prepareJobs(scoped.sink, event, opts)
	if jerr != nil {
		return usecase.Failure[E](jerr)
	}
	dbTx := newDbTx(scoped.tx)
	if ue := writeOutbox(ctx, scoped.sink, dbTx, event, jobs, command); ue != nil {
		return usecase.Failure[E](ue)
	}
	return usecase.Success[E](sealed.New(), event)
}
