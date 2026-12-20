package server

import (
	"context"
	"encoding/json"
	"time"

	"github.com/jackc/pgx/v5"

	"github.com/logres-io/logres/internal/msgstore"
	"github.com/logres-io/logres/internal/msgstore/outboxrelay"
	"github.com/logres-io/logres/internal/platform/dispatchjob"
	"github.com/logres-io/logres/internal/platform/event"
	"github.com/logres-io/logres/internal/platform/scheduler"
	"github.com/logres-io/logres/internal/platform/shared/payloadstore"
	"github.com/logres-io/logres/internal/platform/shared/platformsink"
)

// dispatchWriteStoreAdapter adapts msgstore.DispatchStore onto
// dispatchjob.WriteStore without creating a package import cycle.
type dispatchWriteStoreAdapter struct {
	st msgstore.DispatchStore
}

var _ dispatchjob.WriteStore = dispatchWriteStoreAdapter{}

func (a dispatchWriteStoreAdapter) CreateBatch(ctx context.Context, jobs []dispatchjob.DispatchJob) ([]dispatchjob.JobRow, error) {
	return a.st.CreateBatch(ctx, jobs)
}

func (a dispatchWriteStoreAdapter) FindByID(ctx context.Context, id string) (*dispatchjob.DispatchJob, error) {
	return a.st.FindByID(ctx, id)
}

func (a dispatchWriteStoreAdapter) FindByIDs(ctx context.Context, ids []string) ([]dispatchjob.DispatchJob, error) {
	return a.st.FindByIDs(ctx, ids)
}

func (a dispatchWriteStoreAdapter) AttemptsByJob(ctx context.Context, jobID string) ([]dispatchjob.Attempt, error) {
	return a.st.AttemptsByJob(ctx, jobID)
}

func (a dispatchWriteStoreAdapter) GroupHeldBefore(ctx context.Context, group string, sequence int32, createdAt time.Time, id string) (bool, error) {
	return a.st.GroupHeldBefore(ctx, group, msgstore.JobPosition{
		Sequence:  sequence,
		CreatedAt: createdAt,
		ID:        id,
	})
}

func (a dispatchWriteStoreAdapter) ClaimForDelivery(ctx context.Context, id string, createdAt time.Time) (bool, error) {
	return a.st.ClaimForDelivery(ctx, id, createdAt)
}

func (a dispatchWriteStoreAdapter) ReclaimStaleDelivery(ctx context.Context, id string, createdAt, claimedBefore time.Time) (bool, error) {
	return a.st.ReclaimStaleDelivery(ctx, id, createdAt, claimedBefore)
}

func (a dispatchWriteStoreAdapter) Complete(ctx context.Context, id string, createdAt time.Time, durationMillis int64, attempt *dispatchjob.Attempt) (bool, error) {
	return a.st.Complete(ctx, id, createdAt, durationMillis, attempt)
}

func (a dispatchWriteStoreAdapter) Fail(ctx context.Context, id string, createdAt time.Time, lastError *string, durationMillis int64, attempt *dispatchjob.Attempt) (bool, error) {
	return a.st.Fail(ctx, id, createdAt, lastError, durationMillis, attempt)
}

func (a dispatchWriteStoreAdapter) FailUndelivered(ctx context.Context, id string, createdAt time.Time, reason string) (bool, error) {
	return a.st.FailUndelivered(ctx, id, createdAt, reason)
}

func (a dispatchWriteStoreAdapter) Expire(ctx context.Context, id string, createdAt time.Time, reason string) (bool, error) {
	return a.st.Expire(ctx, id, createdAt, reason)
}

func (a dispatchWriteStoreAdapter) AwaitNotBefore(ctx context.Context, id string, createdAt time.Time) (bool, error) {
	return a.st.AwaitNotBefore(ctx, id, createdAt)
}

func (a dispatchWriteStoreAdapter) Retry(ctx context.Context, id string, createdAt time.Time, scheduledFor time.Time, lastError *string, attempt *dispatchjob.Attempt) (bool, error) {
	return a.st.Retry(ctx, id, createdAt, scheduledFor, lastError, attempt)
}

func (a dispatchWriteStoreAdapter) Defer(ctx context.Context, id string, createdAt time.Time, scheduledFor time.Time, attempt *dispatchjob.Attempt) (bool, error) {
	return a.st.Defer(ctx, id, createdAt, scheduledFor, attempt)
}

func (a dispatchWriteStoreAdapter) Hold(ctx context.Context, id string, createdAt time.Time, scheduledFor time.Time) (bool, error) {
	return a.st.Hold(ctx, id, createdAt, scheduledFor)
}

func (a dispatchWriteStoreAdapter) SettleAcked(ctx context.Context, ids []string, reason string) ([]string, error) {
	return a.st.SettleAcked(ctx, ids, reason)
}

func (a dispatchWriteStoreAdapter) SweepStranded(ctx context.Context, liveBefore time.Time, reason string) ([]string, error) {
	return a.st.SweepStranded(ctx, liveBefore, reason)
}

func toMsgStoreAuditIntent(meta *dispatchjob.OperatorAuditMeta, jobID string) *msgstore.OperatorAuditIntent {
	if meta == nil || meta.AuditID == "" {
		return nil
	}
	entityID := meta.EntityID
	if entityID == "" {
		entityID = jobID
	}
	return &msgstore.OperatorAuditIntent{
		AuditID:     meta.AuditID,
		EntityID:    entityID,
		JobID:       jobID,
		Operation:   meta.Operation,
		PrincipalID: meta.PrincipalID,
		ClientID:    meta.ClientID,
		OccurredAt:  meta.OccurredAt,
	}
}

func (a dispatchWriteStoreAdapter) Requeue(ctx context.Context, id string, createdAt time.Time, audit *dispatchjob.OperatorAuditMeta) (bool, error) {
	return a.st.Requeue(ctx, id, createdAt, toMsgStoreAuditIntent(audit, id))
}

func (a dispatchWriteStoreAdapter) RequeueInFlight(ctx context.Context, id string, createdAt time.Time, audit *dispatchjob.OperatorAuditMeta) (bool, error) {
	return a.st.RequeueInFlight(ctx, id, createdAt, toMsgStoreAuditIntent(audit, id))
}

func (a dispatchWriteStoreAdapter) Redrive(ctx context.Context, job *dispatchjob.DispatchJob, audit *dispatchjob.OperatorAuditMeta) (bool, error) {
	if job == nil {
		return false, nil
	}
	return a.st.Redrive(ctx, *job, toMsgStoreAuditIntent(audit, job.ID))
}

func (a dispatchWriteStoreAdapter) OperatorCancel(ctx context.Context, id string, createdAt time.Time, audit *dispatchjob.OperatorAuditMeta) (bool, error) {
	return a.st.OperatorCancel(ctx, id, createdAt, toMsgStoreAuditIntent(audit, id))
}

func (a dispatchWriteStoreAdapter) OperatorComplete(ctx context.Context, id string, createdAt time.Time, audit *dispatchjob.OperatorAuditMeta) (bool, error) {
	return a.st.OperatorComplete(ctx, id, createdAt, toMsgStoreAuditIntent(audit, id))
}

func (a dispatchWriteStoreAdapter) EditPayload(ctx context.Context, id string, createdAt time.Time, inline string, row *payloadstore.Row, contentType *string, audit *dispatchjob.OperatorAuditMeta) (bool, error) {
	return a.st.EditPayload(ctx, id, createdAt, msgstore.PayloadEdit{
		Row:         row,
		Inline:      inline,
		ContentType: contentType,
	}, toMsgStoreAuditIntent(audit, id))
}

// schedulerDispatchStoreAdapter adapts msgstore.DispatchStore onto
// scheduler.DispatchStore.
type schedulerDispatchStoreAdapter struct {
	st msgstore.DispatchStore
}

var _ scheduler.DispatchStore = schedulerDispatchStoreAdapter{}

func (a schedulerDispatchStoreAdapter) ClaimPending(ctx context.Context, limit int, heldSubs, heldGroups, inFlight, heldConns, heldPools []string) ([]dispatchjob.ClaimedJob, error) {
	return a.st.ClaimPending(ctx, msgstore.ClaimRequest{
		Limit:      limit,
		HeldSubs:   heldSubs,
		HeldGroups: heldGroups,
		InFlight:   inFlight,
		HeldConns:  heldConns,
		HeldPools:  heldPools,
	})
}

func (a schedulerDispatchStoreAdapter) GroupHolders(ctx context.Context, lastByGroup map[string]scheduler.JobPosition) (map[string]scheduler.JobPosition, error) {
	req := make(map[string]msgstore.JobPosition, len(lastByGroup))
	for g, p := range lastByGroup {
		req[g] = msgstore.JobPosition{Sequence: p.Sequence, CreatedAt: p.CreatedAt, ID: p.ID}
	}
	res, err := a.st.GroupHolders(ctx, req)
	if err != nil {
		return nil, err
	}
	out := make(map[string]scheduler.JobPosition, len(res))
	for g, p := range res {
		out[g] = scheduler.JobPosition{Sequence: p.Sequence, CreatedAt: p.CreatedAt, ID: p.ID}
	}
	return out, nil
}

func (a schedulerDispatchStoreAdapter) PendingBacklog(ctx context.Context) (int64, time.Duration, error) {
	return a.st.PendingBacklog(ctx)
}

func (a schedulerDispatchStoreAdapter) MarkQueued(ctx context.Context, claims []scheduler.ClaimVersion) (int64, error) {
	req := make([]msgstore.ClaimVersion, len(claims))
	for i, c := range claims {
		req[i] = msgstore.ClaimVersion{ID: c.ID, CreatedAt: c.CreatedAt, UpdatedAt: c.UpdatedAt}
	}
	return a.st.MarkQueued(ctx, req)
}

func (a schedulerDispatchStoreAdapter) RecoverStaleQueued(ctx context.Context, cutoff time.Time) (int64, error) {
	return a.st.RecoverStaleQueued(ctx, cutoff)
}

func (a schedulerDispatchStoreAdapter) RecoverStaleProcessing(ctx context.Context, cutoff time.Time) (int64, error) {
	return a.st.RecoverStaleProcessing(ctx, cutoff)
}

// platformOutboxWriter routes platformsink.Sink events into
// msg_platform_event_outbox inside the PostgreSQL UnitOfWork transaction so
// outboxrelay.Relay forwards them to the active EventStore.
func platformOutboxWriter(ctx context.Context, tx pgx.Tx, ev platformsink.OutboxEvent) error {
	var ctxEntries []event.ContextEntry
	if len(ev.ContextJSON) > 0 {
		_ = json.Unmarshal(ev.ContextJSON, &ctxEntries)
	}
	return outboxrelay.WriteTx(ctx, tx, event.Event{
		ID:              ev.ID,
		SpecVersion:     ev.SpecVersion,
		Type:            ev.Type,
		Source:          ev.Source,
		Subject:         ev.Subject,
		Time:            ev.Time,
		Data:            ev.Data,
		Context:         ctxEntries,
		DeduplicationID: ev.DeduplicationID,
		ClientID:        ev.ClientID,
		MessageGroup:    ev.MessageGroup,
		CorrelationID:   ev.CorrelationID,
		CausationID:     ev.CausationID,
		Audience:        ev.Audience,
		CreatedAt:       ev.CreatedAt,
	})
}
