package outbox

import (
	"context"
	"errors"
	"fmt"
	"net/http"
	"net/http/httptest"
	"slices"
	"sync"
	"sync/atomic"
	"testing"
	"time"

	"github.com/logres-io/logres/internal/common"
)

// leasedRepo is a memRepo that knows when each row was claimed, so RecoverStuck honours its
// threshold as the real backends do.
type leasedRepo struct {
	*memRepo
	leaseMu   sync.Mutex
	claimedAt map[string]time.Time
	recovers  atomic.Int64
	// before, when set, runs first in each RecoverStuck (n counts from 1); an error is its answer.
	before func(ctx context.Context, n int64) error
}

func newLeasedRepo(items ...Item) *leasedRepo {
	return &leasedRepo{memRepo: newMemRepo(items...), claimedAt: map[string]time.Time{}}
}

// claimedBy leaves it IN_PROGRESS, as a poller that claimed it at at and then died would.
func (r *leasedRepo) claimedBy(it Item, at time.Time) {
	r.put(it, common.OutboxInProgress, 0, "")
	r.leaseMu.Lock()
	defer r.leaseMu.Unlock()
	r.claimedAt[it.ID] = at
}

func (r *leasedRepo) ClaimPending(ctx context.Context, n int, skip ClaimFilter) ([]Item, error) {
	items, err := r.memRepo.ClaimPending(ctx, n, skip)
	r.leaseMu.Lock()
	defer r.leaseMu.Unlock()
	for _, it := range items {
		r.claimedAt[it.ID] = time.Now()
	}
	return items, err
}

func (r *leasedRepo) RecoverStuck(ctx context.Context, olderThan time.Duration) (int, error) {
	n := r.recovers.Add(1)
	if r.before != nil {
		if err := r.before(ctx, n); err != nil {
			return 0, err
		}
	}
	r.leaseMu.Lock()
	defer r.leaseMu.Unlock()
	r.mu.Lock()
	defer r.mu.Unlock()
	cutoff, count := time.Now().Add(-olderThan), 0
	for id, row := range r.rows {
		if row.status == common.OutboxInProgress && r.claimedAt[id].Before(cutoff) {
			row.status = common.OutboxPending
			count++
		}
	}
	return count, nil
}

// acceptAll is a platform that takes every row; the returned func lists the ids sent, in order.
func acceptAll(t *testing.T) (*httptest.Server, func() []string) {
	t.Helper()
	var mu sync.Mutex
	var sent []string
	srv := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		got := pushIDs(r)
		mu.Lock()
		sent = append(sent, got...)
		mu.Unlock()
		statuses := make([]string, len(got))
		for i := range statuses {
			statuses[i] = "SUCCESS"
		}
		writeResults(w, statuses...)
	}))
	t.Cleanup(srv.Close)
	return srv, func() []string {
		mu.Lock()
		defer mu.Unlock()
		return slices.Clone(sent)
	}
}

func recoveryConfig(url string) Config {
	cfg := DefaultConfig()
	cfg.PlatformURL = url
	cfg.PollInterval = 5 * time.Millisecond
	cfg.RecoveryInterval = 10 * time.Millisecond
	return cfg
}

// Rows a dead poller left IN_PROGRESS are sent once they are older than RecoveryThreshold (5
// minutes when it is not set). A fresh claim, which another poller may be sending right now, is
// left alone: returning it would send it twice.
func TestRecoveryReturnsADeadPollersRowsAndLeavesFreshOnes(t *testing.T) {
	for _, tc := range []struct {
		name         string
		threshold    time.Duration
		stuck, fresh time.Duration // how long ago each was claimed
	}{
		{"configured", 30 * time.Minute, 31 * time.Minute, 29 * time.Minute},
		{"unset is five minutes", 0, 6 * time.Minute, 4 * time.Minute},
	} {
		t.Run(tc.name, func(t *testing.T) {
			now := time.Now()
			repo := newLeasedRepo()
			repo.claimedBy(pushItem("stuck", "g-stuck"), now.Add(-tc.stuck))
			repo.claimedBy(pushItem("fresh", "g-fresh"), now.Add(-tc.fresh))
			srv, sent := acceptAll(t)
			cfg := recoveryConfig(srv.URL)
			cfg.RecoveryThreshold = tc.threshold

			runProcessor(t, NewProcessor(cfg, repo), func() bool {
				_, waiting := repo.row("stuck")
				return !waiting && repo.recovers.Load() >= 5
			}, "the dead poller's row to be delivered")

			if got := sent(); !slices.Equal(got, []string{"stuck"}) {
				t.Fatalf("sent %v, want only the stuck row, once", got)
			}
			if r, ok := repo.row("fresh"); !ok || r.status != common.OutboxInProgress {
				t.Fatalf("the fresh claim was touched: present %v, %+v", ok, r)
			}
		})
	}
}

// A recovery that fails, or hangs until DBTimeout, does not stop the loop: new rows are still
// sent, and a later recovery returns the stuck row.
func TestAFailedRecoveryDoesNotStopTheLoop(t *testing.T) {
	for name, fail := range map[string]func(context.Context) error{
		"error": func(context.Context) error { return errors.New("db down") },
		"hang": func(ctx context.Context) error {
			<-ctx.Done()
			return ctx.Err()
		},
	} {
		t.Run(name, func(t *testing.T) {
			var healed atomic.Bool
			var failed atomic.Int64
			repo := newLeasedRepo()
			repo.before = func(ctx context.Context, _ int64) error {
				if healed.Load() {
					return nil
				}
				err := fail(ctx)
				failed.Add(1)
				return err
			}
			repo.claimedBy(pushItem("stuck", "g-stuck"), time.Now().Add(-time.Hour))
			srv, sent := acceptAll(t)
			cfg := recoveryConfig(srv.URL)
			cfg.DBTimeout = 50 * time.Millisecond
			p := NewProcessor(cfg, repo)

			ctx, cancel := context.WithCancel(context.Background())
			done := make(chan struct{})
			go func() { p.Run(ctx); close(done) }()
			defer func() { cancel(); <-done }()

			waitFor(t, 5*time.Second, "two failed recoveries", func() bool { return failed.Load() >= 2 })
			repo.put(pushItem("new", "g-new"), common.OutboxPending, 0, "")
			waitFor(t, 5*time.Second, "a row written after the failures to be sent", func() bool {
				return slices.Contains(sent(), "new")
			})
			if slices.Contains(sent(), "stuck") {
				t.Fatal("the stuck row was sent while every recovery failed")
			}
			healed.Store(true)
			waitFor(t, 5*time.Second, "the stuck row to be sent once recovery works", func() bool {
				return slices.Contains(sent(), "stuck")
			})
		})
	}
}

// endlessRepo always has a full claim of ungrouped rows: a backlog that never ends.
type endlessRepo struct {
	*leasedRepo
	next atomic.Int64
}

func (r *endlessRepo) ClaimPending(ctx context.Context, n int, skip ClaimFilter) ([]Item, error) {
	time.Sleep(time.Millisecond) // a round trip
	items, err := r.leasedRepo.ClaimPending(ctx, n, skip)
	for len(items) < n {
		items = append(items, pushItem(fmt.Sprintf("backlog-%d", r.next.Add(1)), ""))
	}
	return items, err
}

// Recovery runs while a backlog stands, when the loop claims again and again without waiting: a
// busy outbox must not leave a dead poller's rows (and so their groups) stuck for as long as it is
// busy.
func TestRecoveryIsNotStarvedByABacklog(t *testing.T) {
	repo := &endlessRepo{leasedRepo: newLeasedRepo()}
	repo.claimedBy(pushItem("stuck", "g-stuck"), time.Now().Add(-time.Hour))
	srv, sent := acceptAll(t)
	cfg := recoveryConfig(srv.URL)
	cfg.BatchSize = 2
	cfg.MaxInFlight = 1 << 30 // never held back: the loop only ever claims again at once
	runProcessor(t, NewProcessor(cfg, repo), func() bool { return slices.Contains(sent(), "stuck") },
		"the stuck row to be sent during a backlog")
}

// A standby returns nothing to PENDING: only the leader recovers, and it does once it leads.
func TestOnlyTheLeaderRecovers(t *testing.T) {
	repo := newLeasedRepo()
	repo.claimedBy(pushItem("stuck", "g-stuck"), time.Now().Add(-time.Hour))
	srv, sent := acceptAll(t)
	var leads atomic.Bool
	p := NewProcessor(recoveryConfig(srv.URL), repo)
	p.IsLeader = leads.Load

	ctx, cancel := context.WithCancel(context.Background())
	done := make(chan struct{})
	go func() { p.Run(ctx); close(done) }()
	defer func() { cancel(); <-done }()

	time.Sleep(100 * time.Millisecond) // ten recovery ticks
	if n := repo.recovers.Load(); n != 0 {
		t.Fatalf("a standby ran recovery %d times", n)
	}
	leads.Store(true)
	waitFor(t, 5*time.Second, "the new leader to send the stuck row", func() bool {
		return slices.Contains(sent(), "stuck")
	})
}
