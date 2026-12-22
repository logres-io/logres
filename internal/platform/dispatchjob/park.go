package dispatchjob

import (
	"context"
	"fmt"
	"time"

	"github.com/jackc/pgx/v5"
	"github.com/jackc/pgx/v5/pgxpool"

	"github.com/logres-io/logres/internal/common"
)

// park.go moves the PENDING jobs that wait behind a pause out of the claim's way,
// and back. The claim walks the PENDING jobs in index order and filters the held ones,
// so it reads a held backlog again every time; a parked job is in a range of the index
// the claim never enters.
//
// parked is a matter of speed only. What may be delivered is still decided by the
// claim's own filters, so a job parked late, or not at all, is held all the same, and
// ClaimPendingSQL keeps a group in order while its jobs are released. A parked job
// is PENDING to everything else, and every transition unparks it.

// parkLock serialises Park and Release over the processes, so that a target is never
// forgotten by one while the other parks a job for it.
const parkLock = `SELECT pg_try_advisory_xact_lock(0x6663504b, 0)`

// heldJob is true for a job (alias j) that a status holds now. A live replay holds
// its subscription for the claim but is over soon, and parks nothing.
const heldJob = `(j.subscription_id = ANY(ARRAY(
           SELECT s.id::text FROM msg_subscriptions s LEFT JOIN msg_connections c ON c.id = s.connection_id
            WHERE s.status <> 'ACTIVE' OR c.status <> 'ACTIVE'))
       OR j.connection_id = ANY(ARRAY(SELECT id::text FROM msg_connections WHERE status <> 'ACTIVE'))
       OR j.dispatch_pool_id = ANY(ARRAY(SELECT id::text FROM msg_dispatch_pools WHERE status <> 'ACTIVE')))`

const (
	anythingHeldSQL = `SELECT EXISTS (SELECT 1 FROM msg_subscriptions WHERE status <> 'ACTIVE')
    OR EXISTS (SELECT 1 FROM msg_connections WHERE status <> 'ACTIVE')
    OR EXISTS (SELECT 1 FROM msg_dispatch_pools WHERE status <> 'ACTIVE')`

	parkableSQL = `SELECT j.message_group, j.sequence, j.created_at, j.id FROM msg_dispatch_jobs j
 WHERE j.status = 'PENDING' AND j.parked = FALSE AND ` + heldJob

	// The first of a group goes first: until the rest are released the claim holds back
	// what comes after them.
	releasableSQL = `SELECT j.message_group, j.sequence, j.created_at, j.id FROM msg_dispatch_jobs j
 WHERE j.status = 'PENDING' AND j.parked = TRUE AND NOT COALESCE(` + heldJob + `, FALSE)`

	inDeliveryOrder = ` ORDER BY j.message_group NULLS LAST, j.sequence, j.created_at, j.id LIMIT $1`

	// The status is compared as in byKey: the ids are found by primary key. updated_at
	// stays, for it is the version a claim marks the job QUEUED by, and nothing the
	// projection copies has changed.
	setParkedSQL = `UPDATE msg_dispatch_jobs j SET parked = $4
 WHERE j.id = ANY($1::text[]) AND j.created_at >= $2 AND j.created_at <= $3
   AND j.status || '' = 'PENDING'`

	recordTargetsSQL = `INSERT INTO msg_parked_targets (subscription_id, connection_id, dispatch_pool_id)
SELECT DISTINCT COALESCE(j.subscription_id, ''), COALESCE(j.connection_id, ''), COALESCE(j.dispatch_pool_id, '')
  FROM msg_dispatch_jobs j
 WHERE j.id = ANY($1::text[]) AND j.created_at >= $2 AND j.created_at <= $3
ON CONFLICT DO NOTHING`

	// A parked job with no target at all can only be one that a server of a release
	// before migration 206 requeued during a deploy.
	releasedTargetSQL = `SELECT EXISTS (SELECT 1 FROM msg_parked_targets j WHERE NOT ` + heldJob + `)
    OR (NOT EXISTS (SELECT 1 FROM msg_parked_targets)
        AND EXISTS (SELECT 1 FROM msg_dispatch_jobs WHERE status = 'PENDING' AND parked = TRUE))`
	forgetReleasedSQL  = `DELETE FROM msg_parked_targets j WHERE NOT ` + heldJob
	parkedJobsCountSQL = `SELECT count(*) FROM (SELECT 1 FROM msg_dispatch_jobs WHERE status = 'PENDING' AND parked = TRUE LIMIT 100001) s`
)

// Parker parks held jobs and releases them. It is used by one goroutine.
type Parker struct {
	pool *pgxpool.Pool
	// Where the next call goes on from, so that moving a backlog does not read again
	// what it has moved: nil = from the start.
	parkedTo, releasedTo *position
}

// position is a job's place in delivery order.
type position struct {
	group     *string
	sequence  int32
	createdAt time.Time
	id        string
}

// from is the condition for the jobs from p on, its parameters after $1. The ungrouped
// jobs come last, and a comparison with their NULL group finds none, so they are a
// walk of their own: the one from the start that follows the last group.
func (p *position) from() (string, []any) {
	switch {
	case p == nil:
		return "", nil
	case p.group == nil:
		return ` AND j.message_group IS NULL AND (j.sequence, j.created_at, j.id) >= ($2, $3, $4)`,
			[]any{p.sequence, p.createdAt, p.id}
	default:
		return ` AND (j.message_group, j.sequence, j.created_at, j.id) >= ($2, $3, $4, $5)`,
			[]any{*p.group, p.sequence, p.createdAt, p.id}
	}
}

// NewParker wires a Parker.
func NewParker(pool *pgxpool.Pool) *Parker { return &Parker{pool: pool} }

// Park parks up to limit held jobs, and none when fewer than atLeast (at most limit)
// are waiting: a short pause then costs no writes. It returns how many it parked.
func (p *Parker) Park(ctx context.Context, atLeast, limit int) (int, error) {
	var held bool
	if err := p.pool.QueryRow(ctx, anythingHeldSQL).Scan(&held); err != nil || !held {
		return 0, err
	}
	return p.move(ctx, parkableSQL, &p.parkedTo, atLeast, limit, true)
}

// Release unparks up to limit jobs that nothing holds any more, in delivery order. It
// returns how many; 0 when there is none.
func (p *Parker) Release(ctx context.Context, limit int) (int, error) {
	var any bool
	if err := p.pool.QueryRow(ctx, releasedTargetSQL).Scan(&any); err != nil || !any {
		return 0, err
	}
	return p.move(ctx, releasableSQL, &p.releasedTo, 0, limit, false)
}

// Parked returns the number of parked jobs, saturating at PendingBacklogCap+1.
func (p *Parker) Parked(ctx context.Context) (n int64, err error) {
	err = p.pool.QueryRow(ctx, parkedJobsCountSQL).Scan(&n)
	return n, err
}

// move parks or releases the jobs sql finds from *at on, and leaves *at at the last. When
// too few are left there it looks once more from the start: a job may have come in
// behind, and the ungrouped ones may be left.
func (p *Parker) move(ctx context.Context, sql string, at **position, atLeast, limit int, park bool) (int, error) {
	moved, last, err := p.moveFrom(ctx, sql, *at, atLeast, limit, park)
	if err == nil && moved == 0 && *at != nil {
		moved, last, err = p.moveFrom(ctx, sql, nil, atLeast, limit, park)
	}
	*at = last
	return moved, err
}

func (p *Parker) moveFrom(ctx context.Context, sql string, at *position, atLeast, limit int, park bool) (moved int, end *position, err error) {
	err = pgx.BeginFunc(ctx, p.pool, func(tx pgx.Tx) error {
		var ours bool
		if err := tx.QueryRow(ctx, parkLock).Scan(&ours); err != nil || !ours {
			return err
		}
		cond, args := at.from()
		rows, err := tx.Query(ctx, sql+cond+inDeliveryOrder, append([]any{limit}, args...)...)
		if err != nil {
			return err
		}
		var (
			ids         []string
			pos         position
			first, last time.Time
		)
		if _, err := pgx.ForEachRow(rows, []any{&pos.group, &pos.sequence, &pos.createdAt, &pos.id}, func() error {
			if len(ids) == 0 || pos.createdAt.Before(first) {
				first = pos.createdAt
			}
			if pos.createdAt.After(last) {
				last = pos.createdAt
			}
			ids = append(ids, pos.id)
			return nil
		}); err != nil {
			return err
		}
		if len(ids) < atLeast {
			return nil
		}
		if len(ids) == 0 {
			if !park && at == nil {
				_, err = tx.Exec(ctx, forgetReleasedSQL)
			}
			return err
		}
		if park {
			if _, err := tx.Exec(ctx, recordTargetsSQL, ids, first, last); err != nil {
				return err
			}
		}
		tag, err := tx.Exec(ctx, setParkedSQL, ids, first, last, park)
		moved, end = int(tag.RowsAffected()), &pos
		return err
	})
	if err != nil {
		return 0, nil, fmt.Errorf("move jobs (parked=%t): %w", park, err)
	}
	return moved, end, nil
}

// HeldAmong returns the ids of the jobs in jobs that wait behind a pause: PENDING, with
// their subscription, connection or pool held now. Parked or not makes no difference.
func (r *Repository) HeldAmong(ctx context.Context, jobs []DispatchJob) (map[string]bool, error) {
	var ids []string
	var subs, conns, pools []*string
	for i := range jobs {
		if j := &jobs[i]; j.Status == common.DispatchPending {
			ids, subs = append(ids, j.ID), append(subs, j.SubscriptionID)
			conns, pools = append(conns, j.ConnectionID), append(pools, j.DispatchPoolID)
		}
	}
	held := map[string]bool{}
	if len(ids) == 0 {
		return held, nil
	}
	rows, err := r.pool.Query(ctx, `SELECT j.id FROM unnest($1::text[], $2::text[], $3::text[], $4::text[])
    AS j(id, subscription_id, connection_id, dispatch_pool_id) WHERE `+heldJob, ids, subs, conns, pools)
	if err != nil {
		return nil, err
	}
	var id string
	_, err = pgx.ForEachRow(rows, []any{&id}, func() error { held[id] = true; return nil })
	return held, err
}
