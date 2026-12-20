package dispatchjob

import (
	"context"
	"errors"
	"time"

	"github.com/logres-io/go-sdk/usecasepgx"
	"github.com/logres-io/logres/internal/platform/shared/auth"
	"github.com/logres-io/logres/internal/platform/shared/platformsink"
)

// ErrTransitionRefused is returned by an operator action's persister when its
// guarded transition matched no row (the job is not in a status the action may
// move from): the use-case transaction rolls back, so the event and audit rows
// are not written for a change that did not happen.
var ErrTransitionRefused = errors.New("dispatch job transition refused: job not in an allowed status")

// operatorPersist adapts one lifecycle operation to usecasepgx.Persist, so the
// operator use cases (cancel / complete / resend) keep committing the change,
// event and audit atomically in the unit of work's transaction while the status
// write itself is the lifecycle's. There is deliberately no generic "save the
// job" persister: none of these writes a status the lifecycle did not name.
type operatorPersist struct {
	opName string
	lc     *Lifecycle
	store  WriteStore
	do     func(ctx context.Context, lc *Lifecycle, j *DispatchJob) (bool, error)
	doSt   func(ctx context.Context, st WriteStore, j *DispatchJob, audit *OperatorAuditMeta) (bool, error)
	// strict makes a refused transition an error (cancel/complete); a requeue
	// of an unknown id stays the silent no-op it has always been.
	strict bool
}

func buildOperatorAuditMeta(ctx context.Context, tx *usecasepgx.DbTx, opName string, j *DispatchJob) *OperatorAuditMeta {
	auditID := platformsink.ClaimTxAuditID(tx)
	if auditID == "" {
		return nil
	}
	var principalID string
	if ac := auth.FromContext(ctx); ac != nil {
		principalID = ac.PrincipalID
	}
	return &OperatorAuditMeta{
		AuditID:     auditID,
		EntityID:    j.ID,
		Operation:   opName,
		PrincipalID: principalID,
		ClientID:    j.ClientID,
		OccurredAt:  time.Now().UTC(),
	}
}

func (p operatorPersist) Persist(ctx context.Context, j *DispatchJob, tx *usecasepgx.DbTx) error {
	var (
		ok  bool
		err error
	)
	if p.store != nil && p.doSt != nil {
		audit := buildOperatorAuditMeta(ctx, tx, p.opName, j)
		ok, err = p.doSt(ctx, p.store, j, audit)
	} else {
		ok, err = p.do(ctx, p.lc.In(tx.Inner()), j)
	}
	if err != nil {
		return err
	}
	if !ok && p.strict {
		return ErrTransitionRefused
	}
	return nil
}

func (operatorPersist) Delete(context.Context, *DispatchJob, *usecasepgx.DbTx) error {
	return errors.New("dispatch jobs are never deleted through the use-case envelope")
}

// CancelPersister commits an operator cancel: CancellableStatuses -> CANCELLED, checked in SQL.
func (r *Repository) CancelPersister() usecasepgx.Persist[DispatchJob] {
	return operatorPersist{
		opName: "CancelCommand",
		lc:     r.lc, store: r.store, strict: true,
		do: func(ctx context.Context, lc *Lifecycle, j *DispatchJob) (bool, error) {
			return lc.OperatorCancel(ctx, j.ID, j.CreatedAt)
		},
		doSt: func(ctx context.Context, st WriteStore, j *DispatchJob, audit *OperatorAuditMeta) (bool, error) {
			return st.OperatorCancel(ctx, j.ID, j.CreatedAt, audit)
		},
	}
}

// BulkCancelPersister commits one job of an operator bulk cancel: as
// CancelPersister, except that a job which left the cancellable statuses after
// it was read (a PENDING job the scheduler queued meanwhile) is left alone
// rather than failing the batch.
func (r *Repository) BulkCancelPersister() usecasepgx.Persist[DispatchJob] {
	return operatorPersist{
		opName: "CancelManyCommand",
		lc:     r.lc, store: r.store,
		do: func(ctx context.Context, lc *Lifecycle, j *DispatchJob) (bool, error) {
			return lc.OperatorCancel(ctx, j.ID, j.CreatedAt)
		},
		doSt: func(ctx context.Context, st WriteStore, j *DispatchJob, audit *OperatorAuditMeta) (bool, error) {
			return st.OperatorCancel(ctx, j.ID, j.CreatedAt, audit)
		},
	}
}

// CompletePersister commits an operator complete: FAILED -> COMPLETED, checked in SQL.
func (r *Repository) CompletePersister() usecasepgx.Persist[DispatchJob] {
	return operatorPersist{
		opName: "CompleteCommand",
		lc:     r.lc, store: r.store, strict: true,
		do: func(ctx context.Context, lc *Lifecycle, j *DispatchJob) (bool, error) {
			return lc.OperatorComplete(ctx, j.ID, j.CreatedAt)
		},
		doSt: func(ctx context.Context, st WriteStore, j *DispatchJob, audit *OperatorAuditMeta) (bool, error) {
			return st.OperatorComplete(ctx, j.ID, j.CreatedAt, audit)
		},
	}
}

// RequeuePersister commits an operator requeue: PENDING, FAILED, CANCELLED or
// EXPIRED (the status guard is in SQL) -> PENDING. A job whose id is in
// redrive is COMPLETED and is re-delivered through the lifecycle's separate
// Redrive transition instead, and one whose id is in inFlight is QUEUED or
// PROCESSING and is reset through RequeueInFlight; every other COMPLETED or
// in-flight job is refused by SQL.
func (r *Repository) RequeuePersister(redrive, inFlight map[string]bool) usecasepgx.Persist[DispatchJob] {
	return operatorPersist{
		opName: "ResendCommand",
		lc:     r.lc, store: r.store,
		do: func(ctx context.Context, lc *Lifecycle, j *DispatchJob) (bool, error) {
			if redrive[j.ID] {
				return lc.Redrive(ctx, j.ID, j.CreatedAt)
			}
			if inFlight[j.ID] {
				return lc.RequeueInFlight(ctx, j.ID, j.CreatedAt)
			}
			return lc.Requeue(ctx, j.ID, j.CreatedAt)
		},
		doSt: func(ctx context.Context, st WriteStore, j *DispatchJob, audit *OperatorAuditMeta) (bool, error) {
			if redrive[j.ID] {
				return st.Redrive(ctx, j, audit)
			}
			if inFlight[j.ID] {
				return st.RequeueInFlight(ctx, j.ID, j.CreatedAt, audit)
			}
			return st.Requeue(ctx, j.ID, j.CreatedAt, audit)
		},
	}
}

// EditPayloadPersister commits an operator payload edit: the job's Payload and
// PayloadContentType (set on the loaded entity by the operation) are written
// with the status guard in SQL; status and attempts are untouched. A job whose
// NewPayload the operation prepared (the payload table is written) is
// re-pointed at that new payload row (Lifecycle.EditPayloadRow); otherwise
// the payload column is written (Lifecycle.EditPayload).
func (r *Repository) EditPayloadPersister() usecasepgx.Persist[DispatchJob] {
	return operatorPersist{
		opName: "EditPayloadCommand",
		lc:     r.lc, store: r.store, strict: true,
		do: func(ctx context.Context, lc *Lifecycle, j *DispatchJob) (bool, error) {
			if j.NewPayload != nil {
				return lc.EditPayloadRow(ctx, j.ID, j.CreatedAt, *j.NewPayload, &j.PayloadContentType)
			}
			payload := ""
			if j.Payload != nil {
				payload = *j.Payload
			}
			return lc.EditPayload(ctx, j.ID, j.CreatedAt, payload, &j.PayloadContentType)
		},
		doSt: func(ctx context.Context, st WriteStore, j *DispatchJob, audit *OperatorAuditMeta) (bool, error) {
			payload := ""
			if j.Payload != nil {
				payload = *j.Payload
			}
			return st.EditPayload(ctx, j.ID, j.CreatedAt, payload, j.NewPayload, &j.PayloadContentType, audit)
		},
	}
}
