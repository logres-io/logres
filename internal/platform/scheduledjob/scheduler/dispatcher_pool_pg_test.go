//go:build integration

package scheduler

import (
	"context"
	"net/http"
	"net/http/httptest"
	"sync/atomic"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/scheduledjob"
	"github.com/logres-io/logres/internal/testpg"
	"github.com/logres-io/logres/internal/tsid"
)

// queueFor inserts a QUEUED instance of jobID for clientID, created age ago,
// and removes it when the test ends.
func queueFor(t *testing.T, instances *scheduledjob.InstanceRepository, jobID, clientID string, age time.Duration) string {
	t.Helper()
	inst := &scheduledjob.ScheduledJobInstance{
		ID:             tsid.Generate(tsid.ScheduledJobInstance),
		ScheduledJobID: jobID,
		ClientID:       &clientID,
		JobCode:        "sjpool",
		TriggerKind:    scheduledjob.TriggerManual,
		FiredAt:        time.Now().UTC(),
		Status:         scheduledjob.InstanceStatusQueued,
		CreatedAt:      time.Now().UTC().Add(-age),
	}
	require.NoError(t, instances.Insert(context.Background(), inst))
	t.Cleanup(func() {
		_, err := testpg.Pool(t).Exec(context.Background(), `DELETE FROM msg_scheduled_job_instances WHERE id = $1`, inst.ID)
		assert.NoError(t, err)
	})
	return inst.ID
}

func instanceStatus(t *testing.T, instances *scheduledjob.InstanceRepository, id string) scheduledjob.InstanceStatus {
	t.Helper()
	got, err := instances.FindByID(context.Background(), id)
	require.NoError(t, err)
	require.NotNil(t, got)
	return got.Status
}

// blockingServer holds every call until release is called.
func blockingServer(t *testing.T) (url string, calls *atomic.Int32, release func()) {
	t.Helper()
	calls = &atomic.Int32{}
	hold := make(chan struct{})
	var released atomic.Bool
	release = func() {
		if released.CompareAndSwap(false, true) {
			close(hold)
		}
	}
	srv := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		calls.Add(1)
		select {
		case <-hold:
		case <-r.Context().Done():
		}
		w.WriteHeader(http.StatusOK)
	}))
	t.Cleanup(func() { release(); srv.Close() })
	return srv.URL, calls, release
}

func poolDispatcher(t *testing.T, cfg Config) (*dispatcher, *scheduledjob.Repository, *scheduledjob.InstanceRepository) {
	t.Helper()
	pool := testpg.Pool(t)
	jobs := scheduledjob.NewRepository(pool)
	instances := scheduledjob.NewInstanceRepository(pool)
	return &dispatcher{
		cfg: cfg, jobs: jobs, instances: instances, http: &http.Client{},
		isLeader: func() bool { return true },
	}, jobs, instances
}

// A client whose target hangs holds at most its cap of workers, and its older
// backlog does not stop another client's firing being claimed.
func TestDispatcher_HangingClientDoesNotHoldUpOthers(t *testing.T) {
	cfg := DefaultConfig()
	cfg.DispatchWorkers, cfg.DispatchPerClient, cfg.DispatchBatchSize = 8, 2, 3
	d, jobs, instances := poolDispatcher(t, cfg)

	hangURL, _, release := blockingServer(t)
	ok := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, _ *http.Request) {}))
	defer ok.Close()
	okURL := ok.URL
	slowJob := newJob(t, jobs, "sjpool-slow", "0 0 0 1 1 *", &hangURL, new(int32(60)))
	defer deleteJob(t, jobs, slowJob)
	fastJob := newJob(t, jobs, "sjpool-fast", "0 0 0 1 1 *", &okURL, nil)
	defer deleteJob(t, jobs, fastJob)

	var slow []string // oldest first
	for i := range 10 {
		slow = append(slow, queueFor(t, instances, slowJob, "clt_sjpoolslow", time.Duration(100-i)*time.Second))
	}
	fast := queueFor(t, instances, fastJob, "clt_sjpoolfast", time.Second)

	ctx := context.Background()
	_, err := d.fill(ctx, ctx)
	require.NoError(t, err)
	defer func() { release(); d.deliveries.Wait() }()

	require.Eventually(t, func() bool {
		return instanceStatus(t, instances, fast) == scheduledjob.InstanceStatusDelivered
	}, 5*time.Second, 20*time.Millisecond, "another client's firing must be delivered while the slow target hangs")

	for i, id := range slow {
		want := scheduledjob.InstanceStatusQueued
		if i < 2 {
			want = scheduledjob.InstanceStatusInFlight // the cap, oldest first
		}
		assert.Equal(t, want, instanceStatus(t, instances, id), "slow client's instance %d", i)
	}
}

// A finished call frees its slot at once: a backlog larger than the pool does
// not wait for the next tick.
func TestDispatcher_RefillsWhenACallFinishes(t *testing.T) {
	cfg := DefaultConfig()
	cfg.DispatchInterval = time.Hour
	cfg.DispatchWorkers = 1
	d, jobs, instances := poolDispatcher(t, cfg)
	wake := make(chan struct{}, 1)
	d.wake = wake

	ok := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, _ *http.Request) {}))
	defer ok.Close()
	url := ok.URL
	jobID := newJob(t, jobs, "sjpool-refill", "0 0 0 1 1 *", &url, nil)
	defer deleteJob(t, jobs, jobID)
	var ids []string
	for i := range 4 {
		ids = append(ids, queueFor(t, instances, jobID, "clt_sjpoolrefill", time.Duration(10-i)*time.Second))
	}

	ctx, cancel := context.WithCancel(context.Background())
	stopped := make(chan struct{})
	go func() { defer close(stopped); d.run(ctx) }()
	defer func() { cancel(); <-stopped }()
	wake <- struct{}{}

	require.Eventually(t, func() bool {
		for _, id := range ids {
			if instanceStatus(t, instances, id) != scheduledjob.InstanceStatusDelivered {
				return false
			}
		}
		return true
	}, 10*time.Second, 50*time.Millisecond)
}

// A failed attempt is put off, not taken again by the next pass.
func TestDispatcher_FailedAttemptBacksOff(t *testing.T) {
	var hits atomic.Int32
	server := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, _ *http.Request) {
		hits.Add(1)
		w.WriteHeader(http.StatusInternalServerError)
	}))
	defer server.Close()
	id, d, instances := fireAgainst(t, "sjpool-backoff", server.URL)
	ctx := context.Background()

	before := time.Now()
	require.NoError(t, d.tick(ctx))
	require.NoError(t, d.tick(ctx))
	assert.EqualValues(t, 1, hits.Load())

	got, err := instances.FindByID(ctx, id)
	require.NoError(t, err)
	assert.Equal(t, scheduledjob.InstanceStatusQueued, got.Status)
	assert.EqualValues(t, 1, got.DeliveryAttempts)
	var notBefore time.Time
	require.NoError(t, testpg.Pool(t).QueryRow(ctx, `SELECT not_before FROM msg_scheduled_job_instances WHERE id = $1`, id).Scan(&notBefore))
	assert.WithinDuration(t, before.Add(retryBackoffBase), notBefore, 5*time.Second)
}

// startShutdownCase runs a dispatcher with one call in progress and returns
// what stops it.
func startShutdownCase(t *testing.T, code, url string, calls *atomic.Int32) (id string, instances *scheduledjob.InstanceRepository, stop context.CancelFunc, stopped <-chan struct{}) {
	t.Helper()
	d, jobs, instances := poolDispatcher(t, DefaultConfig())
	wake := make(chan struct{}, 1)
	d.wake = wake
	jobID := newJob(t, jobs, code, "0 0 0 1 1 *", &url, new(int32(60)))
	t.Cleanup(func() { deleteJob(t, jobs, jobID) })
	id = queueFor(t, instances, jobID, "clt_"+code, time.Minute)

	ctx, cancel := context.WithCancel(context.Background())
	done := make(chan struct{})
	go func() { defer close(done); d.run(ctx) }()
	wake <- struct{}{}
	require.Eventually(t, func() bool { return calls.Load() > 0 }, 5*time.Second, 10*time.Millisecond)
	return id, instances, cancel, done
}

// Shutdown lets a call in progress finish and records its outcome.
func TestDispatcher_ShutdownRecordsTheCallInProgress(t *testing.T) {
	url, calls, release := blockingServer(t)
	id, instances, stop, stopped := startShutdownCase(t, "sjpool-drain", url, calls)

	stop()
	select {
	case <-stopped:
		t.Fatal("dispatcher stopped without waiting for the call in progress")
	case <-time.After(200 * time.Millisecond):
	}
	release()
	select {
	case <-stopped:
	case <-time.After(5 * time.Second):
		t.Fatal("dispatcher did not stop")
	}
	assert.Equal(t, scheduledjob.InstanceStatusDelivered, instanceStatus(t, instances, id))
}

// A call that outlasts the grace is cut off, recorded as abandoned and never
// sent again.
func TestDispatcher_ShutdownGraceExpiry_AbandonsWithoutRefire(t *testing.T) {
	old := shutdownGrace
	shutdownGrace = 100 * time.Millisecond
	t.Cleanup(func() { shutdownGrace = old })

	url, calls, _ := blockingServer(t)
	id, instances, stop, stopped := startShutdownCase(t, "sjpool-cut", url, calls)
	stop()
	select {
	case <-stopped:
	case <-time.After(5 * time.Second):
		t.Fatal("dispatcher did not stop")
	}
	got, err := instances.FindByID(context.Background(), id)
	require.NoError(t, err)
	assert.Equal(t, scheduledjob.InstanceStatusDeliveryFailed, got.Status)
	require.NotNil(t, got.DeliveryError)
	assert.Contains(t, *got.DeliveryError, "NOT re-fired")
	logs, err := instances.ListLogs(context.Background(), id, 10)
	require.NoError(t, err)
	assert.Len(t, logs, 1)
}
