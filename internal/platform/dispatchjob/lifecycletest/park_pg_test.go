//go:build integration

package lifecycletest

import (
	"context"
	"math/rand/v2"
	"slices"
	"testing"
	"time"

	"github.com/jackc/pgx/v5"
	"github.com/jackc/pgx/v5/pgxpool"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/go-sdk/usecasepgx"
	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/platform/connection"
	"github.com/logres-io/logres/internal/platform/dispatchjob"
	"github.com/logres-io/logres/internal/platform/dispatchpool"
	"github.com/logres-io/logres/internal/platform/subscription"
	"github.com/logres-io/logres/internal/testpg"
)

// parkWorld is a database with a subscription of its own, one on a connection, a
// connection and a pool, all ACTIVE until held.
type parkWorld struct {
	t                          *testing.T
	pool                       *pgxpool.Pool
	lc                         *dispatchjob.Lifecycle
	parker                     *dispatchjob.Parker
	sub, connSub               *subscription.Subscription
	conn                       *connection.Connection
	dp                         *dispatchpool.DispatchPool
	base                       time.Time
	heldSubs, heldConns, heldP []string
}

func newParkWorld(t *testing.T) *parkWorld {
	p := testpg.Pool(t)
	w := &parkWorld{
		t: t, pool: p, lc: dispatchjob.NewLifecycle(p), parker: dispatchjob.NewParker(p),
		sub: subscription.New("park:a:b:c", "Park", "https://acme.test/a"), connSub: subscription.New("park:a:b:d", "Park", "https://acme.test/b"),
		conn: connection.New("park-conn", "Park", ""), dp: dispatchpool.New("park-pool", "Park"),
		base: time.Now().Add(-time.Hour).UTC().Truncate(time.Microsecond),
	}
	w.connSub.ConnectionID = &w.conn.ID
	for _, q := range []string{`DELETE FROM msg_dispatch_jobs`, `DELETE FROM msg_parked_targets`, `DELETE FROM msg_subscriptions`, `DELETE FROM msg_connections`, `DELETE FROM msg_dispatch_pools`} {
		_, err := p.Exec(context.Background(), q)
		require.NoError(t, err)
	}
	w.save()
	return w
}

func (w *parkWorld) save() {
	w.t.Helper()
	ctx := context.Background()
	require.NoError(w.t, pgx.BeginFunc(ctx, w.pool, func(tx pgx.Tx) error {
		db := usecasepgx.WrapTxForBootstrap(tx)
		if err := connection.NewRepository(w.pool).Persist(ctx, w.conn, db); err != nil {
			return err
		}
		if err := dispatchpool.NewRepository(w.pool).Persist(ctx, w.dp, db); err != nil {
			return err
		}
		subs := subscription.NewRepository(w.pool)
		if err := subs.Persist(ctx, w.sub, db); err != nil {
			return err
		}
		return subs.Persist(ctx, w.connSub, db)
	}))
	w.heldSubs, w.heldConns, w.heldP = nil, nil, nil
	if w.sub.Status != subscription.StatusActive {
		w.heldSubs = append(w.heldSubs, w.sub.ID)
	}
	if w.conn.Status != connection.StatusActive {
		w.heldSubs, w.heldConns = append(w.heldSubs, w.connSub.ID), append(w.heldConns, w.conn.ID)
	}
	if w.dp.Status != dispatchpool.StatusActive {
		w.heldP = append(w.heldP, w.dp.ID)
	}
}

// job makes a job of group at n seconds.
func (w *parkWorld) job(group string, n int, set func(*dispatchjob.DispatchJob)) string {
	w.t.Helper()
	j := newJob(group, common.DispatchImmediate, 0)
	j.CreatedAt = w.base.Add(time.Duration(n) * time.Second)
	if group == "" {
		j.MessageGroup = nil
	}
	if set != nil {
		set(&j)
	}
	_, err := w.lc.CreateBatch(context.Background(), []dispatchjob.DispatchJob{j})
	require.NoError(w.t, err)
	return j.ID
}

func (w *parkWorld) onSub(j *dispatchjob.DispatchJob)  { j.SubscriptionID = &w.sub.ID }
func (w *parkWorld) onPool(j *dispatchjob.DispatchJob) { j.DispatchPoolID = &w.dp.ID }

func (w *parkWorld) claim(limit int) []string {
	w.t.Helper()
	got, err := w.lc.ClaimPending(context.Background(), limit, w.heldSubs, nil, nil, w.heldConns, w.heldP)
	require.NoError(w.t, err)
	return ids(got)
}

func (w *parkWorld) park(atLeast, limit int) int {
	w.t.Helper()
	n, err := w.parker.Park(context.Background(), atLeast, limit)
	require.NoError(w.t, err)
	return n
}

func (w *parkWorld) release(limit int) int {
	w.t.Helper()
	n, err := w.parker.Release(context.Background(), limit)
	require.NoError(w.t, err)
	return n
}

func (w *parkWorld) ids(sql string) []string {
	w.t.Helper()
	rows, err := w.pool.Query(context.Background(), sql)
	require.NoError(w.t, err)
	out, err := pgx.CollectRows(rows, pgx.RowTo[string])
	require.NoError(w.t, err)
	return out
}

func (w *parkWorld) parked() []string {
	return w.ids(`SELECT id FROM msg_dispatch_jobs WHERE parked ORDER BY id`)
}

// Whatever holds a job, it is parked, and a job nothing holds is not. It stays PENDING
// at its own version, and is released when the pause ends.
func TestPark_WhatIsHeldAndNothingElse(t *testing.T) {
	for name, c := range map[string]struct {
		hold, resume func(*parkWorld)
		target       func(*parkWorld, *dispatchjob.DispatchJob)
	}{
		"a paused subscription": {
			func(w *parkWorld) { w.sub.Status = subscription.StatusPaused }, func(w *parkWorld) { w.sub.Status = subscription.StatusActive },
			(*parkWorld).onSub,
		},
		"a subscription on a paused connection": {
			func(w *parkWorld) { w.conn.Status = connection.StatusPaused }, func(w *parkWorld) { w.conn.Status = connection.StatusActive },
			func(w *parkWorld, j *dispatchjob.DispatchJob) { j.SubscriptionID = &w.connSub.ID },
		},
		"a paused connection of the job's own": {
			func(w *parkWorld) { w.conn.Status = connection.StatusPaused }, func(w *parkWorld) { w.conn.Status = connection.StatusActive },
			func(w *parkWorld, j *dispatchjob.DispatchJob) { j.ConnectionID = &w.conn.ID },
		},
		"a suspended pool": {
			func(w *parkWorld) { w.dp.Status = dispatchpool.StatusSuspended }, func(w *parkWorld) { w.dp.Status = dispatchpool.StatusActive },
			(*parkWorld).onPool,
		},
	} {
		t.Run(name, func(t *testing.T) {
			w := newParkWorld(t)
			var held []string
			for i, group := range []string{"g", "g", ""} {
				held = append(held, w.job(group, i, func(j *dispatchjob.DispatchJob) { c.target(w, j) }))
			}
			free := w.job("other", 0, nil)
			assert.Zero(t, w.park(0, 10), "nothing is held yet")

			c.hold(w)
			w.save()
			version := `SELECT id || status || updated_at::text FROM msg_dispatch_jobs ORDER BY id`
			before := w.ids(version)
			assert.Zero(t, w.park(4, 10), "three wait: too few to park")
			assert.Equal(t, 3, w.park(3, 10))
			assert.ElementsMatch(t, held, w.parked())
			assert.Equal(t, before, w.ids(version), "parking changes neither the status nor the version")
			assert.Zero(t, w.park(0, 10), "parked once")
			assert.Zero(t, w.release(10), "still held")
			assert.Equal(t, []string{free}, w.claim(10))

			c.resume(w)
			w.save()
			assert.Equal(t, 3, w.release(10))
			assert.Zero(t, w.release(10))
			assert.Empty(t, w.parked())
			assert.Empty(t, w.ids(`SELECT subscription_id FROM msg_parked_targets`), "the target is forgotten")
			assert.Equal(t, append(slices.Clone(held[:2]), free, held[2]), w.claim(10))
		})
	}
}

// Releasing one target leaves the jobs of another that is still held.
func TestRelease_LeavesWhatIsStillHeld(t *testing.T) {
	w := newParkWorld(t)
	a, b := w.job("a", 0, w.onSub), w.job("b", 0, w.onPool)
	w.sub.Status, w.dp.Status = subscription.StatusPaused, dispatchpool.StatusSuspended
	w.save()
	require.Equal(t, 2, w.park(0, 10))
	w.sub.Status = subscription.StatusActive
	w.save()
	assert.Equal(t, 1, w.release(10))
	assert.Zero(t, w.release(10))
	assert.Equal(t, []string{b}, w.parked())
	assert.Equal(t, []string{a}, w.claim(10))
	w.dp.Status = dispatchpool.StatusActive
	w.save()
	assert.Equal(t, 1, w.release(10))
	assert.Equal(t, []string{a, b}, w.claim(10))
}

// A job waits for an earlier parked one of its group once their pause is over, but not
// for one that is held still: it would not have waited had that one not been parked.
func TestClaim_BehindParkedJobs(t *testing.T) {
	w := newParkWorld(t)
	first := w.job("g", 0, w.onPool)
	w.dp.Status = dispatchpool.StatusSuspended
	w.save()
	require.Equal(t, 1, w.park(0, 10))
	second := w.job("g", 1, nil) // of the same group, not on the pool
	assert.Equal(t, []string{second}, w.claim(10), "the first is held, the second is not")

	w.dp.Status = dispatchpool.StatusActive
	w.save()
	other, earlier := w.job("h", 9, nil), w.job("g", -1, nil)
	assert.Equal(t, []string{earlier, other}, w.claim(10), "the second waits for the first to be released")
	require.Equal(t, 1, w.release(10))
	assert.Equal(t, []string{earlier, first, second, other}, w.claim(10))
}

// Any interleaving of new jobs, pauses, parking, releasing and claiming in small
// batches delivers each group in order and loses nothing.
func TestPark_KeepsEveryGroupInOrder(t *testing.T) {
	for seed := range uint64(12) {
		r := rand.New(rand.NewPCG(seed, 0))
		w := newParkWorld(t)
		groups := []string{"a", "b", "c"}
		made, got, group := map[string][]string{}, map[string][]string{}, map[string]string{}
		send := func(limit int) {
			for _, id := range w.claim(limit) {
				got[group[id]] = append(got[group[id]], id)
				ok, err := w.lc.ClaimForDelivery(context.Background(), id, w.created(id))
				require.NoError(t, err)
				require.True(t, ok)
			}
		}
		for n := range 120 {
			switch r.IntN(6) {
			case 0, 1:
				g := groups[r.IntN(len(groups))]
				id := w.job(g, n, w.onSub)
				made[g], group[id] = append(made[g], id), g
			case 2:
				if w.sub.Status = subscription.StatusPaused; r.IntN(2) == 0 {
					w.sub.Status = subscription.StatusActive
				}
				w.save()
			case 3:
				w.park(0, 1+r.IntN(5))
			case 4:
				w.release(1 + r.IntN(3))
			case 5:
				send(1 + r.IntN(3))
			}
		}
		w.sub.Status = subscription.StatusActive
		w.save()
		for w.release(2) > 0 {
			send(1)
		}
		send(1000)
		assert.Equal(t, made, got, "seed %d", seed)
	}
}

func (w *parkWorld) created(id string) (at time.Time) {
	w.t.Helper()
	require.NoError(w.t, w.pool.QueryRow(context.Background(), `SELECT created_at FROM msg_dispatch_jobs WHERE id = $1`, id).Scan(&at))
	return at
}

// A parked job that leaves PENDING is no longer parked, so nothing is parked but what
// waits, and one that is queued again is found by the claim.
func TestTransitionsUnparkAJob(t *testing.T) {
	w := newParkWorld(t)
	id := w.job("g", 0, w.onSub)
	w.sub.Status = subscription.StatusPaused
	w.save()
	require.Equal(t, 1, w.park(0, 10))
	ok, err := w.lc.Fail(context.Background(), id, w.created(id), nil, 1)
	require.NoError(t, err)
	require.True(t, ok)
	assert.Empty(t, w.parked())
}

// A backed-off job holds its group at delivery whether it is parked or not.
func TestGroupHeldBefore_ByAParkedJob(t *testing.T) {
	w := newParkWorld(t)
	soon := time.Now().Add(time.Hour)
	w.job("g", 0, func(j *dispatchjob.DispatchJob) { w.onSub(j); j.ScheduledFor = &soon })
	w.sub.Status = subscription.StatusPaused
	w.save()
	held := func() (b bool) {
		require.NoError(t, w.pool.QueryRow(context.Background(), dispatchjob.GroupHeldBeforeSQL,
			dispatchjob.GroupHoldingStatuses, "g", 0, w.base.Add(time.Minute), "x").Scan(&b))
		return b
	}
	assert.True(t, held())
	require.Equal(t, 1, w.park(0, 10))
	assert.True(t, held())
}

// A parked job with no target, left by an older server during a deploy, is released.
func TestRelease_AJobWithoutATarget(t *testing.T) {
	w := newParkWorld(t)
	id := w.job("g", 0, nil)
	_, err := w.pool.Exec(context.Background(), `UPDATE msg_dispatch_jobs SET parked = TRUE`)
	require.NoError(t, err)
	assert.Empty(t, w.claim(10))
	assert.Equal(t, 1, w.release(10))
	assert.Equal(t, []string{id}, w.claim(10))
}

// A release that has worked through one subscription's jobs goes back for another's
// that sort before them, and holds back a later job of their group until they are out.
func TestRelease_GoesBackForEarlierGroups(t *testing.T) {
	w := newParkWorld(t)
	onConn := func(j *dispatchjob.DispatchJob) { j.SubscriptionID = &w.connSub.ID }
	a := []string{w.job("a", 1, w.onSub), w.job("a", 2, w.onSub)}
	b := w.job("b", 1, onConn)
	w.sub.Status, w.conn.Status = subscription.StatusPaused, connection.StatusPaused
	w.save()
	require.Equal(t, 3, w.park(1, 10))
	later := w.job("a", 3, w.onSub)

	w.conn.Status = connection.StatusActive
	w.save()
	require.Equal(t, 1, w.release(1))
	assert.Equal(t, []string{b}, w.claim(10))

	w.sub.Status = subscription.StatusActive
	w.save()
	require.Equal(t, 1, w.release(1))
	assert.Equal(t, []string{a[0], b}, w.claim(10), "the later job waits for the one still parked")
	require.Equal(t, 1, w.release(1))
	assert.Equal(t, []string{a[0], a[1], later, b}, w.claim(10))
	require.Zero(t, w.release(1))
}
