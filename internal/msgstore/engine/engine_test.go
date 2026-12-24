package engine_test

import (
	"context"
	"encoding/json"
	"errors"
	"io"
	"os"
	"path/filepath"
	"slices"
	"sync"
	"sync/atomic"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/msgstore"
	"github.com/logres-io/logres/internal/msgstore/conformance"
	"github.com/logres-io/logres/internal/msgstore/engine"
	"github.com/logres-io/logres/internal/msgstore/wal/local"
	"github.com/logres-io/logres/internal/platform/dispatchjob"
	"github.com/logres-io/logres/internal/platform/event"
	"github.com/logres-io/logres/internal/tsid"
)

func openLocalEngine(t *testing.T, dir string, opts ...engine.Option) *engine.Engine {
	t.Helper()
	w, err := local.Open(dir, local.Options{})
	require.NoError(t, err)
	cfg := msgstore.DefaultConfig()
	cfg.Store = "file://" + dir
	cfg.SyncInterval = 0 // immediate flush in unit tests for snappy execution
	eng, err := engine.Open(context.Background(), cfg, w, opts...)
	require.NoError(t, err)
	t.Cleanup(func() { _ = eng.Close() })
	return eng
}

func TestEngineConformanceLocalWAL(t *testing.T) {
	t.Parallel()
	conformance.RunAll(t, func(t *testing.T) *msgstore.Store {
		t.Helper()
		return openLocalEngine(t, t.TempDir()).Store()
	})
}

func TestEngineSnapshotReplayAndTornTailRecovery(t *testing.T) {
	t.Parallel()
	ctx := context.Background()
	dir := t.TempDir()

	eng := openLocalEngine(t, dir)
	st := eng.Store()

	now := time.Now().UTC().Truncate(time.Millisecond)
	grp := "grp-snap-" + tsid.GenerateUntyped()

	// Phase 1: write event + 2 jobs, advance one job, then snapshot.
	ev1 := event.Event{
		ID:              tsid.GenerateUntyped(),
		SpecVersion:     "1.0",
		Type:            "orders:core:order:created",
		Source:          "test",
		Subject:         "s1",
		Time:            now,
		Data:            json.RawMessage(`{"step":1}`),
		DeduplicationID: "dedup-snap-1",
		CreatedAt:       now,
	}
	res, err := st.Events.Ingest(ctx, []event.Event{ev1})
	require.NoError(t, err)
	require.Equal(t, 1, res.Inserted)

	payload1 := `{"step":1}`
	j1 := dispatchjob.DispatchJob{
		ID:                 tsid.GenerateUntyped(),
		Kind:               dispatchjob.KindEvent,
		Code:               "orders:core:order:created",
		TargetURL:          "https://example.invalid/hook",
		Protocol:           dispatchjob.ProtocolHTTPWebhook,
		Payload:            &payload1,
		PayloadContentType: "application/json",
		Mode:               common.DispatchBlockOnError,
		MessageGroup:       &grp,
		Sequence:           10,
		MaxRetries:         3,
		RetryStrategy:      dispatchjob.RetryExponentialBackoff,
		CreatedAt:          now,
	}
	j2 := j1
	j2.ID = tsid.GenerateUntyped()
	j2.Sequence = 20
	rows, err := st.Jobs.CreateBatch(ctx, []dispatchjob.DispatchJob{j1, j2})
	require.NoError(t, err)
	require.Len(t, rows, 2)

	att := dispatchjob.NewAttempt(1)
	code500 := 500
	att.CompleteFailure("boom", dispatchjob.ErrorHTTPError, &code500, nil)
	errMsg := "boom"
	ok, err := st.Jobs.Fail(ctx, j1.ID, rows[0].CreatedAt, &errMsg, 15, att)
	require.NoError(t, err)
	require.True(t, ok)

	// Take atomic checkpoint snapshot.
	require.NoError(t, eng.SnapshotNow(ctx))

	// Phase 2: write post-snapshot event + transition (will live only in WAL tail).
	ev2 := ev1
	ev2.ID = tsid.GenerateUntyped()
	ev2.DeduplicationID = "dedup-snap-2"
	ev2.CreatedAt = now.Add(time.Second)
	res2, err := st.Events.Ingest(ctx, []event.Event{ev2})
	require.NoError(t, err)
	require.Equal(t, 1, res2.Inserted)

	ct := "application/json"
	ok, err = st.Jobs.EditPayload(ctx, j2.ID, rows[1].CreatedAt, msgstore.PayloadEdit{
		Inline:      `{"editedAfterSnap":true}`,
		ContentType: &ct,
	}, nil)
	require.NoError(t, err)
	require.True(t, ok)

	wantLSN := eng.LSN()
	require.NoError(t, eng.Close())

	// Simulate power cut: append garbage torn bytes to the active WAL segment.
	walFiles, err := filepath.Glob(filepath.Join(dir, "wal", "wal-*.log"))
	require.NoError(t, err)
	require.NotEmpty(t, walFiles)
	lastWAL := walFiles[len(walFiles)-1]
	f, err := os.OpenFile(lastWAL, os.O_WRONLY|os.O_APPEND, 0o600)
	require.NoError(t, err)
	_, err = f.Write([]byte("FCW1\x01\x03torn-crash-tail"))
	require.NoError(t, err)
	require.NoError(t, f.Close())

	// Reopen from snapshot + WAL replay and assert exact state parity.
	eng2 := openLocalEngine(t, dir)
	st2 := eng2.Store()
	assert.Equal(t, wantLSN, eng2.LSN())

	gotEv1, err := st2.Events.FindRawByID(ctx, ev1.ID)
	require.NoError(t, err)
	require.NotNil(t, gotEv1)
	assert.JSONEq(t, `{"step":1}`, string(gotEv1.Data))

	gotEv2, err := st2.Events.FindRawByID(ctx, ev2.ID)
	require.NoError(t, err)
	require.NotNil(t, gotEv2)

	// Dedup survived snapshot + restart.
	dupRetry := ev1
	dupRetry.ID = tsid.GenerateUntyped()
	resDup, err := st2.Events.Ingest(ctx, []event.Event{dupRetry})
	require.NoError(t, err)
	assert.Equal(t, 0, resDup.Inserted)

	// j1 FAILED still holds j2 in BLOCK_ON_ERROR group after recovery.
	held, err := st2.Jobs.GroupHeldBefore(ctx, grp, msgstore.JobPosition{
		Sequence: 20, CreatedAt: rows[1].CreatedAt, ID: j2.ID,
	})
	require.NoError(t, err)
	assert.True(t, held)

	atts, err := st2.Jobs.AttemptsByJob(ctx, j1.ID)
	require.NoError(t, err)
	require.Len(t, atts, 1)
	assert.Equal(t, int32(1), atts[0].AttemptNumber)

	gotJ2, err := st2.Jobs.FindByID(ctx, j2.ID)
	require.NoError(t, err)
	require.NotNil(t, gotJ2)
	require.NotNil(t, gotJ2.Payload)
	assert.Equal(t, `{"editedAfterSnap":true}`, *gotJ2.Payload)
}

func TestEngineConcurrentGroupCommitLinearizability(t *testing.T) {
	t.Parallel()
	ctx := context.Background()
	dir := t.TempDir()

	w, err := local.Open(dir, local.Options{})
	require.NoError(t, err)
	cfg := msgstore.DefaultConfig()
	cfg.Store = "file://" + dir
	cfg.SyncInterval = 2 * time.Millisecond // active group-commit coalescing window
	eng, err := engine.Open(ctx, cfg, w)
	require.NoError(t, err)
	defer func() { _ = eng.Close() }()
	st := eng.Store()

	// 1) 32 goroutines racing ClaimForDelivery on the SAME job inside one
	//    group-commit window: strictly 1 must win.
	now := time.Now().UTC().Truncate(time.Millisecond)
	j := dispatchjob.DispatchJob{
		ID:            tsid.GenerateUntyped(),
		Kind:          dispatchjob.KindEvent,
		Code:          "race:claim",
		TargetURL:     "https://example.invalid",
		Protocol:      dispatchjob.ProtocolHTTPWebhook,
		Mode:          common.DispatchImmediate,
		MaxRetries:    3,
		RetryStrategy: dispatchjob.RetryExponentialBackoff,
		CreatedAt:     now,
	}
	rows, err := st.Jobs.CreateBatch(ctx, []dispatchjob.DispatchJob{j})
	require.NoError(t, err)

	var claimWins atomic.Int32
	var wg sync.WaitGroup
	for range 32 {
		wg.Go(func() {
			won, cerr := st.Jobs.ClaimForDelivery(ctx, j.ID, rows[0].CreatedAt)
			if cerr == nil && won {
				claimWins.Add(1)
			}
		})
	}
	wg.Wait()
	assert.Equal(t, int32(1), claimWins.Load(), "strictly one concurrent caller may win ClaimForDelivery")

	// 2) 32 goroutines racing Ingest with the SAME deduplication_id inside one
	//    group-commit window: strictly 1 must insert.
	var dedupInserted atomic.Int32
	sharedDedup := "race-dedup-" + tsid.GenerateUntyped()
	for range 32 {
		wg.Go(func() {
			res, ierr := st.Events.Ingest(ctx, []event.Event{{
				ID:              tsid.GenerateUntyped(),
				SpecVersion:     "1.0",
				Type:            "race:dedup:event",
				Source:          "test",
				Time:            now,
				Data:            json.RawMessage(`{}`),
				DeduplicationID: sharedDedup,
				CreatedAt:       now,
			}})
			if ierr == nil {
				dedupInserted.Add(int32(res.Inserted))
			}
		})
	}
	wg.Wait()
	assert.Equal(t, int32(1), dedupInserted.Load(), "strictly one concurrent caller may insert a shared deduplication_id")
}

func TestEngineOperatorAuditIntentAndCapacityCap(t *testing.T) {
	t.Parallel()
	ctx := context.Background()
	dir := t.TempDir()

	var mu sync.Mutex
	var observedIntents []msgstore.OperatorAuditIntent

	w, err := local.Open(dir, local.Options{})
	require.NoError(t, err)
	cfg := msgstore.DefaultConfig()
	cfg.Store = "file://" + dir
	cfg.MaxLiveJobs = 2
	cfg.SyncInterval = 0
	eng, err := engine.Open(ctx, cfg, w, engine.WithCommitObserver(func(pb msgstore.ProjectionBatch) {
		mu.Lock()
		observedIntents = append(observedIntents, pb.AuditIntents...)
		mu.Unlock()
	}))
	require.NoError(t, err)
	defer func() { _ = eng.Close() }()
	st := eng.Store()

	now := time.Now().UTC().Truncate(time.Millisecond)
	makeJob := func() dispatchjob.DispatchJob {
		return dispatchjob.DispatchJob{
			ID:        tsid.GenerateUntyped(),
			Code:      "cap:test",
			TargetURL: "https://example.invalid",
			Mode:      common.DispatchImmediate,
			CreatedAt: now,
		}
	}

	j1, j2, j3 := makeJob(), makeJob(), makeJob()
	rows, err := st.Jobs.CreateBatch(ctx, []dispatchjob.DispatchJob{j1, j2})
	require.NoError(t, err)
	require.Len(t, rows, 2)

	// 3rd live job exceeds MaxLiveJobs=2 → fail closed with ErrCapacityExceeded.
	_, err = st.Jobs.CreateBatch(ctx, []dispatchjob.DispatchJob{j3})
	assert.ErrorIs(t, err, msgstore.ErrCapacityExceeded)

	// Cancelling j1 with an OperatorAuditIntent frees capacity and emits the intent atomically.
	intent := &msgstore.OperatorAuditIntent{
		AuditID:     "aud_" + tsid.GenerateUntyped(),
		EventID:     tsid.GenerateUntyped(),
		EventType:   "platform:dispatch-job:cancelled",
		Operation:   "CancelDispatchJob",
		PrincipalID: "prn_admin",
		OccurredAt:  now,
	}
	ok, err := st.Jobs.OperatorCancel(ctx, j1.ID, rows[0].CreatedAt, intent)
	require.NoError(t, err)
	require.True(t, ok)

	// The engine answers the caller before it notifies the observer, so the intent can arrive a
	// little later. Assert on a copy: a failed require while holding mu would leave the observer
	// blocked, and the deferred Close waiting for it.
	intents := func() []msgstore.OperatorAuditIntent {
		mu.Lock()
		defer mu.Unlock()
		return slices.Clone(observedIntents)
	}
	require.Eventually(t, func() bool { return len(intents()) > 0 }, 10*time.Second, time.Millisecond)
	got := intents()
	require.Len(t, got, 1)
	assert.Equal(t, intent.AuditID, got[0].AuditID)
	assert.Equal(t, intent.EventID, got[0].EventID)

	// Capacity is now 1/2, so j3 succeeds.
	rows3, err := st.Jobs.CreateBatch(ctx, []dispatchjob.DispatchJob{j3})
	require.NoError(t, err)
	require.Len(t, rows3, 1)
}

type failingWAL struct {
	fail atomic.Bool
	lsn  uint64
}

func (f *failingWAL) AppendBatch(_ context.Context, frames []msgstore.Frame) (uint64, error) {
	if f.fail.Load() {
		return 0, errors.New("simulated disk I/O error")
	}
	f.lsn += uint64(len(frames))
	return f.lsn, nil
}

func (f *failingWAL) Replay(context.Context, uint64, func(uint64, msgstore.Frame) error) error {
	return nil
}
func (f *failingWAL) WriteSnapshot(context.Context, uint64, io.Reader) error { return nil }
func (f *failingWAL) LatestSnapshot(context.Context) (uint64, io.ReadCloser, error) {
	return 0, nil, nil
}
func (f *failingWAL) PruneBefore(context.Context, uint64) error { return nil }
func (f *failingWAL) Close() error                              { return nil }

func TestEngineFailsClosedOnWALErrorWithoutMutatingRAM(t *testing.T) {
	t.Parallel()
	ctx := context.Background()

	wal := &failingWAL{}
	cfg := msgstore.DefaultConfig()
	cfg.Store = "file:///tmp/unused"
	cfg.SyncInterval = 0
	eng, err := engine.Open(ctx, cfg, wal)
	require.NoError(t, err)
	defer func() { _ = eng.Close() }()
	st := eng.Store()

	wal.fail.Store(true)
	evID := tsid.GenerateUntyped()
	_, err = st.Events.Ingest(ctx, []event.Event{{
		ID:              evID,
		Type:            "fail:closed:test",
		Source:          "test",
		DeduplicationID: "fail-dedup",
		CreatedAt:       time.Now().UTC(),
	}})
	require.Error(t, err)
	assert.Equal(t, msgstore.HealthDown, st.Health(ctx).Status)

	// Uncommitted event must NOT be visible in RAM.
	got, err := st.Events.FindRawByID(ctx, evID)
	require.NoError(t, err)
	assert.Nil(t, got)

	// Once WAL recovers, subsequent write succeeds and health returns UP.
	wal.fail.Store(false)
	res, err := st.Events.Ingest(ctx, []event.Event{{
		ID:              evID,
		Type:            "fail:closed:test",
		Source:          "test",
		DeduplicationID: "fail-dedup",
		CreatedAt:       time.Now().UTC(),
	}})
	require.NoError(t, err)
	assert.Equal(t, 1, res.Inserted)
	assert.Equal(t, msgstore.HealthUp, st.Health(ctx).Status)
}

type flakyMemSink struct {
	mu           sync.Mutex
	failCatchUpN int
	blockApplyCh chan struct{}
	projectedLSN uint64
	eventsSeen   int
	jobsSeen     int
}

func (s *flakyMemSink) LastProjectedLSN(context.Context) (uint64, error) {
	s.mu.Lock()
	defer s.mu.Unlock()
	if s.failCatchUpN > 0 {
		s.failCatchUpN--
		return 0, errors.New("transient postgres connection error")
	}
	return s.projectedLSN, nil
}

func (s *flakyMemSink) Apply(ctx context.Context, batch msgstore.ProjectionBatch) error {
	s.mu.Lock()
	blk := s.blockApplyCh
	s.mu.Unlock()
	if blk != nil {
		select {
		case <-blk:
		case <-ctx.Done():
			return ctx.Err()
		}
	}
	s.mu.Lock()
	defer s.mu.Unlock()
	if batch.LSN > s.projectedLSN {
		s.projectedLSN = batch.LSN
	}
	s.eventsSeen += len(batch.Events)
	s.jobsSeen += len(batch.Jobs)
	return nil
}

func TestProjectorNonBlockingObserverCatchUpRetryAndSafeClose(t *testing.T) {
	t.Parallel()
	ctx := context.Background()
	dir := t.TempDir()

	w, err := local.Open(dir, local.Options{MaxSegmentBytes: 256})
	require.NoError(t, err)
	cfg := msgstore.DefaultConfig()
	cfg.Store = "file://" + dir
	cfg.SyncInterval = 0
	eng, err := engine.Open(ctx, cfg, w)
	require.NoError(t, err)
	st := eng.Store()

	// Pre-seed 5 events before Projector starts so initial CatchUp is required.
	now := time.Now().UTC().Truncate(time.Millisecond)
	for range 5 {
		id := tsid.GenerateUntyped()
		_, err := st.Events.Ingest(ctx, []event.Event{{
			ID: id, Type: "proj:catchup", Source: "test", Time: now,
			Data: json.RawMessage(`{"pre":true}`), DeduplicationID: "pre-" + id, CreatedAt: now,
		}})
		require.NoError(t, err)
	}
	preLSN := eng.LSN()
	require.GreaterOrEqual(t, preLSN, uint64(5))

	// Sink fails initial LastProjectedLSN twice, testing CatchUp backoff retry,
	// AND Projector isn't started yet while we blast > 1500 commits into Observer:
	// Engine.runLoop and SnapshotNow must NEVER block or prune below ProjectedLSN!
	sink := &flakyMemSink{failCatchUpN: 2}
	proj := engine.NewProjector(eng, sink, 20*time.Millisecond)
	eng.SetCommitObserver(proj.Observer())

	for range 1500 {
		id := tsid.GenerateUntyped()
		_, ierr := st.Events.Ingest(ctx, []event.Event{{
			ID: id, Type: "proj:live", Source: "test", Time: now,
			Data: json.RawMessage(`{"live":true}`), DeduplicationID: "live-" + id, CreatedAt: now,
		}})
		require.NoError(t, ierr)
	}

	// SnapshotNow before Projector catches up must NOT prune WAL segments below floor=0!
	require.NoError(t, eng.SnapshotNow(ctx))
	walFilesBefore, err := filepath.Glob(filepath.Join(dir, "wal", "wal-*.log"))
	require.NoError(t, err)
	assert.Greater(t, len(walFilesBefore), 1, "unprojected WAL segments must be retained below retention floor")

	projCtx, cancelProj := context.WithCancel(ctx)
	var projWG sync.WaitGroup
	projWG.Go(func() { proj.Run(projCtx) })

	require.Eventually(t, func() bool {
		return proj.ProjectedLSN() == eng.LSN()
	}, 5*time.Second, 20*time.Millisecond, "projector must retry CatchUp and flush all live commits")

	// Now SnapshotNow can safely prune older closed WAL segments!
	require.NoError(t, eng.SnapshotNow(ctx))
	walFilesAfter, err := filepath.Glob(filepath.Join(dir, "wal", "wal-*.log"))
	require.NoError(t, err)
	assert.Less(t, len(walFilesAfter), len(walFilesBefore), "WAL segments below projected floor must be pruned")

	// Block sink and verify Engine.Close() still completes promptly without deadlocking!
	sink.mu.Lock()
	sink.blockApplyCh = make(chan struct{})
	sink.mu.Unlock()

	for range 50 {
		id := tsid.GenerateUntyped()
		_, _ = st.Events.Ingest(ctx, []event.Event{{
			ID: id, Type: "proj:closing", Source: "test", Time: now,
			DeduplicationID: "closing-" + id, CreatedAt: now,
		}})
	}

	closeDone := make(chan error, 1)
	go func() { closeDone <- eng.Close() }()
	select {
	case cerr := <-closeDone:
		require.NoError(t, cerr)
	case <-time.After(2 * time.Second):
		t.Fatal("eng.Close() deadlocked against blocked Projector")
	}

	close(sink.blockApplyCh)
	cancelProj()
	projWG.Wait()
}

func TestBoundedRAMEvictionHonorsRetentionFloorsAndPreservesFailedHolds(t *testing.T) {
	t.Parallel()
	ctx := context.Background()
	dir := t.TempDir()

	simNow := time.Date(2026, 12, 20, 12, 0, 0, 0, time.UTC)
	w, err := local.Open(dir, local.Options{})
	require.NoError(t, err)
	cfg := msgstore.DefaultConfig()
	cfg.Store = "file://" + dir
	cfg.RetentionDays = 7
	cfg.SyncInterval = 0
	eng, err := engine.Open(ctx, cfg, w, engine.WithClock(func() time.Time { return simNow }))
	require.NoError(t, err)
	defer func() { _ = eng.Close() }()

	var floor atomic.Uint64
	eng.RegisterRetentionFloor(floor.Load)
	st := eng.Store()

	// 1. Old event (10 days old > RetentionDays=7) and recent event (1 hour old).
	oldTime := simNow.Add(-10 * 24 * time.Hour)
	recentTime := simNow.Add(-time.Hour)
	oldEvID := tsid.GenerateUntyped()
	recEvID := tsid.GenerateUntyped()
	_, err = st.Events.Ingest(ctx, []event.Event{
		{ID: oldEvID, Type: "ev:old", Source: "test", Time: oldTime, DeduplicationID: "old-" + oldEvID, CreatedAt: oldTime},
		{ID: recEvID, Type: "ev:recent", Source: "test", Time: recentTime, DeduplicationID: "rec-" + recEvID, CreatedAt: recentTime},
	})
	require.NoError(t, err)

	// 2. Jobs across COMPLETED, CANCELLED, EXPIRED, FAILED (holding group), and PENDING.
	grp := "evict-grp-" + tsid.GenerateUntyped()
	mkJob := func(seq int32) dispatchjob.DispatchJob {
		return dispatchjob.DispatchJob{
			ID: tsid.GenerateUntyped(), Kind: dispatchjob.KindEvent, Code: "evict:test",
			TargetURL: "https://example.invalid", Protocol: dispatchjob.ProtocolHTTPWebhook,
			Mode: common.DispatchBlockOnError, MessageGroup: &grp, Sequence: seq, CreatedAt: simNow,
		}
	}
	jComp, jCanc, jExp, jFail, jPend := mkJob(1), mkJob(2), mkJob(3), mkJob(10), mkJob(20)
	rows, err := st.Jobs.CreateBatch(ctx, []dispatchjob.DispatchJob{jComp, jCanc, jExp, jFail, jPend})
	require.NoError(t, err)

	att := dispatchjob.NewAttempt(1)
	att.CompleteSuccess(200, nil)
	_, err = st.Jobs.Complete(ctx, jComp.ID, rows[0].CreatedAt, 5, att)
	require.NoError(t, err)
	_, err = st.Jobs.OperatorCancel(ctx, jCanc.ID, rows[1].CreatedAt, nil)
	require.NoError(t, err)
	_, err = st.Jobs.Expire(ctx, jExp.ID, rows[2].CreatedAt, "expired")
	require.NoError(t, err)
	failReason := "boom"
	_, err = st.Jobs.Fail(ctx, jFail.ID, rows[3].CreatedAt, &failReason, 10, nil)
	require.NoError(t, err)

	completedJobSnap, err := st.Jobs.FindByID(ctx, jComp.ID)
	require.NoError(t, err)
	require.NotNil(t, completedJobSnap)

	// While retention floor == 0, EvictNow MUST NOT evict terminal jobs or old events!
	evJobs, evEvents := eng.EvictNow()
	assert.Equal(t, 0, evJobs)
	assert.Equal(t, 0, evEvents)
	gotOld, _ := st.Events.FindRawByID(ctx, oldEvID)
	assert.NotNil(t, gotOld)
	gotComp, _ := st.Jobs.FindByID(ctx, jComp.ID)
	assert.NotNil(t, gotComp)

	// Advance retention floor to eng.LSN() -> COMPLETED, CANCELLED, EXPIRED jobs
	// (+ their attempts) and >7d old event are evicted; FAILED, PENDING, and recent event remain!
	floor.Store(eng.LSN())
	evJobs, evEvents = eng.EvictNow()
	assert.Equal(t, 3, evJobs)
	assert.Equal(t, 1, evEvents)

	gotOld, _ = st.Events.FindRawByID(ctx, oldEvID)
	assert.Nil(t, gotOld, "expired event <= retention floor must be evicted")
	gotRec, _ := st.Events.FindRawByID(ctx, recEvID)
	assert.NotNil(t, gotRec, "recent event within RetentionDays must stay")

	for _, evictedID := range []string{jComp.ID, jCanc.ID, jExp.ID} {
		j, ferr := st.Jobs.FindByID(ctx, evictedID)
		require.NoError(t, ferr)
		assert.Nil(t, j, "terminal job %s must be evicted", evictedID)
		atts, aerr := st.Jobs.AttemptsByJob(ctx, evictedID)
		require.NoError(t, aerr)
		assert.Empty(t, atts, "attempts for evicted job %s must be evicted", evictedID)
	}

	gotFail, _ := st.Jobs.FindByID(ctx, jFail.ID)
	assert.NotNil(t, gotFail, "FAILED job holding BLOCK_ON_ERROR group must NOT be evicted")
	held, err := st.Jobs.GroupHeldBefore(ctx, grp, msgstore.JobPosition{
		Sequence: 20, CreatedAt: rows[4].CreatedAt, ID: jPend.ID,
	})
	require.NoError(t, err)
	assert.True(t, held)

	// Evicted COMPLETED job can still be redriven back into PENDING via RehydrateJob!
	redriven, err := st.Jobs.Redrive(ctx, *completedJobSnap, nil)
	require.NoError(t, err)
	assert.True(t, redriven)
	rehydrated, err := st.Jobs.FindByID(ctx, jComp.ID)
	require.NoError(t, err)
	require.NotNil(t, rehydrated)
	assert.Equal(t, common.DispatchPending, rehydrated.Status)
}
