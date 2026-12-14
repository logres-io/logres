package engine_test

import (
	"context"
	"encoding/json"
	"errors"
	"io"
	"os"
	"path/filepath"
	"sync"
	"sync/atomic"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/flowcatalyst/flowcatalyst-go/internal/common"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore/conformance"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore/engine"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore/wal/local"
	"github.com/flowcatalyst/flowcatalyst-go/internal/platform/dispatchjob"
	"github.com/flowcatalyst/flowcatalyst-go/internal/platform/event"
	"github.com/flowcatalyst/flowcatalyst-go/internal/tsid"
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

	mu.Lock()
	require.Len(t, observedIntents, 1)
	assert.Equal(t, intent.AuditID, observedIntents[0].AuditID)
	assert.Equal(t, intent.EventID, observedIntents[0].EventID)
	mu.Unlock()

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
