package pgstore

import (
	"context"
	"time"

	"github.com/jackc/pgx/v5/pgxpool"

	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore"
	"github.com/flowcatalyst/flowcatalyst-go/internal/platform/dispatchjob"
)

// DispatchStore implements msgstore.DispatchStore over PostgreSQL
// msg_dispatch_jobs by delegating exclusively to dispatchjob.Repository and
// dispatchjob.Lifecycle.
type DispatchStore struct {
	pool *pgxpool.Pool
	repo *dispatchjob.Repository
}

var _ msgstore.DispatchStore = (*DispatchStore)(nil)

// NewDispatchStore wraps an existing *dispatchjob.Repository.
func NewDispatchStore(pool *pgxpool.Pool, repo *dispatchjob.Repository) *DispatchStore {
	if repo == nil {
		repo = dispatchjob.NewRepository(pool)
	}
	return &DispatchStore{pool: pool, repo: repo}
}

func (s *DispatchStore) lifecycleFor(jobID string, attempt *dispatchjob.Attempt) *dispatchjob.Lifecycle {
	if attempt != nil {
		return s.repo.RecordingAttempt(jobID, attempt).Lifecycle()
	}
	return s.repo.Lifecycle()
}

func (s *DispatchStore) CreateBatch(ctx context.Context, jobs []dispatchjob.DispatchJob) ([]dispatchjob.JobRow, error) {
	return s.repo.Lifecycle().CreateBatch(ctx, jobs)
}

func (s *DispatchStore) CreateFanOut(ctx context.Context, jobs []dispatchjob.FanOutJob) ([]dispatchjob.JobRow, error) {
	return s.repo.Lifecycle().CreateFanOut(ctx, jobs)
}

func (s *DispatchStore) FindByID(ctx context.Context, id string) (*dispatchjob.DispatchJob, error) {
	return s.repo.FindByID(ctx, id)
}

func (s *DispatchStore) FindByIDs(ctx context.Context, ids []string) ([]dispatchjob.DispatchJob, error) {
	return s.repo.FindByIDs(ctx, ids)
}

func (s *DispatchStore) AttemptsByJob(ctx context.Context, jobID string) ([]dispatchjob.Attempt, error) {
	return s.repo.AttemptsByJob(ctx, jobID)
}

func (s *DispatchStore) ClaimPending(ctx context.Context, req msgstore.ClaimRequest) ([]dispatchjob.ClaimedJob, error) {
	return s.repo.Lifecycle().ClaimPending(ctx, req.Limit, req.HeldSubs, req.HeldGroups, req.InFlight, req.HeldConns, req.HeldPools)
}

func (s *DispatchStore) GroupHolders(ctx context.Context, lastByGroup map[string]msgstore.JobPosition) (map[string]msgstore.JobPosition, error) {
	holders := make(map[string]msgstore.JobPosition)
	if len(lastByGroup) == 0 {
		return holders, nil
	}
	groups := make([]string, 0, len(lastByGroup))
	seqs := make([]int32, 0, len(lastByGroup))
	created := make([]time.Time, 0, len(lastByGroup))
	ids := make([]string, 0, len(lastByGroup))
	for g, pos := range lastByGroup {
		groups = append(groups, g)
		seqs = append(seqs, pos.Sequence)
		created = append(created, pos.CreatedAt)
		ids = append(ids, pos.ID)
	}
	rows, err := s.pool.Query(ctx, dispatchjob.GroupHoldersSQL, dispatchjob.GroupHoldingStatuses, groups, seqs, created, ids)
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	for rows.Next() {
		var g string
		var pos msgstore.JobPosition
		if err := rows.Scan(&g, &pos.Sequence, &pos.CreatedAt, &pos.ID); err != nil {
			return nil, err
		}
		holders[g] = pos
	}
	if err := rows.Err(); err != nil {
		return nil, err
	}
	return holders, nil
}

func (s *DispatchStore) GroupHeldBefore(ctx context.Context, group string, pos msgstore.JobPosition) (bool, error) {
	return s.repo.GroupHeldBefore(ctx, group, pos.Sequence, pos.CreatedAt, pos.ID)
}

func (s *DispatchStore) PendingBacklog(ctx context.Context) (int64, time.Duration, error) {
	return s.repo.Lifecycle().PendingBacklog(ctx)
}

func (s *DispatchStore) MarkQueued(ctx context.Context, claims []msgstore.ClaimVersion) (int64, error) {
	if len(claims) == 0 {
		return 0, nil
	}
	ids := make([]string, len(claims))
	createdAts := make([]time.Time, len(claims))
	updatedAts := make([]time.Time, len(claims))
	for i, c := range claims {
		ids[i] = c.ID
		createdAts[i] = c.CreatedAt
		updatedAts[i] = c.UpdatedAt
	}
	return s.repo.Lifecycle().MarkQueued(ctx, ids, createdAts, updatedAts)
}

func (s *DispatchStore) ClaimForDelivery(ctx context.Context, id string, createdAt time.Time) (bool, error) {
	return s.repo.Lifecycle().ClaimForDelivery(ctx, id, createdAt)
}

func (s *DispatchStore) ReclaimStaleDelivery(ctx context.Context, id string, createdAt, claimedBefore time.Time) (bool, error) {
	return s.repo.Lifecycle().ReclaimStaleDelivery(ctx, id, createdAt, claimedBefore)
}

func (s *DispatchStore) Complete(ctx context.Context, id string, createdAt time.Time, durationMillis int64, attempt *dispatchjob.Attempt) (bool, error) {
	return s.lifecycleFor(id, attempt).Complete(ctx, id, createdAt, durationMillis)
}

func (s *DispatchStore) Fail(ctx context.Context, id string, createdAt time.Time, lastError *string, durationMillis int64, attempt *dispatchjob.Attempt) (bool, error) {
	return s.lifecycleFor(id, attempt).Fail(ctx, id, createdAt, lastError, durationMillis)
}

func (s *DispatchStore) FailUndelivered(ctx context.Context, id string, createdAt time.Time, reason string) (bool, error) {
	return s.repo.Lifecycle().FailUndelivered(ctx, id, createdAt, reason)
}

func (s *DispatchStore) Expire(ctx context.Context, id string, createdAt time.Time, reason string) (bool, error) {
	return s.repo.Lifecycle().Expire(ctx, id, createdAt, reason)
}

func (s *DispatchStore) AwaitNotBefore(ctx context.Context, id string, createdAt time.Time) (bool, error) {
	return s.repo.Lifecycle().AwaitNotBefore(ctx, id, createdAt)
}

func (s *DispatchStore) Retry(ctx context.Context, id string, createdAt, scheduledFor time.Time, lastError *string, attempt *dispatchjob.Attempt) (bool, error) {
	return s.lifecycleFor(id, attempt).Retry(ctx, id, createdAt, scheduledFor, lastError)
}

func (s *DispatchStore) Defer(ctx context.Context, id string, createdAt, scheduledFor time.Time, attempt *dispatchjob.Attempt) (bool, error) {
	return s.lifecycleFor(id, attempt).Defer(ctx, id, createdAt, scheduledFor)
}

func (s *DispatchStore) Hold(ctx context.Context, id string, createdAt, scheduledFor time.Time) (bool, error) {
	return s.repo.Lifecycle().Hold(ctx, id, createdAt, scheduledFor)
}

func (s *DispatchStore) RecoverStaleQueued(ctx context.Context, cutoff time.Time) (int64, error) {
	return s.repo.Lifecycle().RecoverStaleQueued(ctx, cutoff)
}

func (s *DispatchStore) RecoverStaleProcessing(ctx context.Context, cutoff time.Time) (int64, error) {
	return s.repo.Lifecycle().RecoverStaleProcessing(ctx, cutoff)
}

func (s *DispatchStore) SettleAcked(ctx context.Context, ids []string, reason string) ([]string, error) {
	return s.repo.Lifecycle().SettleAcked(ctx, ids, reason)
}

func (s *DispatchStore) SweepStranded(ctx context.Context, liveBefore time.Time, reason string) ([]string, error) {
	return s.repo.Lifecycle().SweepStranded(ctx, liveBefore, reason)
}

func (s *DispatchStore) Requeue(ctx context.Context, id string, createdAt time.Time, _ *msgstore.OperatorAuditIntent) (bool, error) {
	return s.repo.Lifecycle().Requeue(ctx, id, createdAt)
}

func (s *DispatchStore) RequeueInFlight(ctx context.Context, id string, createdAt time.Time, _ *msgstore.OperatorAuditIntent) (bool, error) {
	return s.repo.Lifecycle().RequeueInFlight(ctx, id, createdAt)
}

func (s *DispatchStore) Redrive(ctx context.Context, job dispatchjob.DispatchJob, _ *msgstore.OperatorAuditIntent) (bool, error) {
	return s.repo.Lifecycle().Redrive(ctx, job.ID, job.CreatedAt)
}

func (s *DispatchStore) OperatorCancel(ctx context.Context, id string, createdAt time.Time, _ *msgstore.OperatorAuditIntent) (bool, error) {
	return s.repo.Lifecycle().OperatorCancel(ctx, id, createdAt)
}

func (s *DispatchStore) OperatorComplete(ctx context.Context, id string, createdAt time.Time, _ *msgstore.OperatorAuditIntent) (bool, error) {
	return s.repo.Lifecycle().OperatorComplete(ctx, id, createdAt)
}

func (s *DispatchStore) EditPayload(ctx context.Context, id string, createdAt time.Time, edit msgstore.PayloadEdit, _ *msgstore.OperatorAuditIntent) (bool, error) {
	if edit.Row != nil {
		return s.repo.Lifecycle().EditPayloadRow(ctx, id, createdAt, *edit.Row, edit.ContentType)
	}
	return s.repo.Lifecycle().EditPayload(ctx, id, createdAt, edit.Inline, edit.ContentType)
}

func (s *DispatchStore) Health(ctx context.Context) msgstore.StoreHealth {
	return pingHealth(ctx, s.pool)
}

// Close is a no-op because pgstore does not own the shared pgxpool.Pool.
func (s *DispatchStore) Close() error { return nil }
