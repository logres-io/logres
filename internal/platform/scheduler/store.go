package scheduler

import (
	"context"
	"time"

	"github.com/logres-io/logres/internal/platform/dispatchjob"
)

// JobPosition identifies a job's total order within its message group:
// (sequence, created_at, id).
type JobPosition struct {
	Sequence  int32
	CreatedAt time.Time
	ID        string
}

// ClaimVersion carries the optimistic version tuple read at claim time for
// MarkQueued.
type ClaimVersion struct {
	ID        string
	CreatedAt time.Time
	UpdatedAt time.Time
}

// DispatchStore is the optional pluggable write-side dispatch-job backend
// wired into Scheduler when FC_MSG_STORE != postgres. When nil, Scheduler uses
// PostgreSQL directly via dispatchjob.Lifecycle.
type DispatchStore interface {
	ClaimPending(ctx context.Context, limit int, heldSubs, heldGroups, inFlight, heldConns, heldPools []string) ([]dispatchjob.ClaimedJob, error)
	GroupHolders(ctx context.Context, lastByGroup map[string]JobPosition) (map[string]JobPosition, error)
	PendingBacklog(ctx context.Context) (count int64, oldest time.Duration, err error)
	MarkQueued(ctx context.Context, claims []ClaimVersion) (int64, error)
	RecoverStaleQueued(ctx context.Context, cutoff time.Time) (int64, error)
	RecoverStaleProcessing(ctx context.Context, cutoff time.Time) (int64, error)
}

// UseDispatchStore wires a pluggable DispatchStore into the poller, stale
// recovery loop, and backlog sampler. Called once before Run; nil leaves the
// default PostgreSQL backend untouched.
func (s *Scheduler) UseDispatchStore(st DispatchStore) {
	if st == nil {
		return
	}
	s.poller.claimRows = func(ctx context.Context, limit int, heldSubs, heldGroups, inFlight, heldConns, heldPools []string) ([]dispatchClaim, error) {
		rows, err := st.ClaimPending(ctx, limit, heldSubs, heldGroups, inFlight, heldConns, heldPools)
		if err != nil {
			return nil, err
		}
		claims := make([]dispatchClaim, len(rows))
		for i, r := range rows {
			c := dispatchClaim{
				id: r.ID, mode: r.Mode, sequence: r.Sequence,
				createdAt: r.CreatedAt, updatedAt: r.UpdatedAt,
			}
			if r.SubscriptionID != nil {
				c.subID = *r.SubscriptionID
			}
			if r.MessageGroup != nil {
				c.group = *r.MessageGroup
			}
			if r.DispatchPoolID != nil {
				c.poolID = *r.DispatchPoolID
			}
			if r.ClientID != nil {
				c.clientID = *r.ClientID
			}
			if r.Queue != nil {
				c.queue = *r.Queue
			}
			claims[i] = c
		}
		return claims, nil
	}
	s.poller.holdBack = func(ctx context.Context, last map[string]jobKey) (map[string]jobKey, error) {
		if len(last) == 0 {
			return nil, nil
		}
		req := make(map[string]JobPosition, len(last))
		for g, k := range last {
			req[g] = JobPosition{Sequence: k.sequence, CreatedAt: k.createdAt, ID: k.id}
		}
		res, err := st.GroupHolders(ctx, req)
		if err != nil {
			return nil, err
		}
		out := make(map[string]jobKey, len(res))
		for g, p := range res {
			out[g] = jobKey{sequence: p.Sequence, createdAt: p.CreatedAt, id: p.ID}
		}
		return out, nil
	}
	s.poller.markQueued = func(ctx context.Context, ids []string, createdAts, updatedAts []time.Time) (int64, error) {
		claims := make([]ClaimVersion, len(ids))
		for i := range ids {
			claims[i] = ClaimVersion{ID: ids[i], CreatedAt: createdAts[i], UpdatedAt: updatedAts[i]}
		}
		return st.MarkQueued(ctx, claims)
	}
	s.stale.store = st
	s.backlog.store = st
	s.parker = nil
}
