//go:build integration

package msgstore_test

import (
	"context"
	"encoding/json"
	"fmt"
	"slices"
	"sync"
	"sync/atomic"
	"testing"
	"time"

	"github.com/jackc/pgx/v5/pgxpool"
	"github.com/stretchr/testify/require"

	"github.com/flowcatalyst/flowcatalyst-go/internal/common"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore/engine"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore/pgsink"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore/pgstore"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore/wal/local"
	"github.com/flowcatalyst/flowcatalyst-go/internal/platform/dispatchjob"
	"github.com/flowcatalyst/flowcatalyst-go/internal/platform/event"
	"github.com/flowcatalyst/flowcatalyst-go/internal/stream"
	"github.com/flowcatalyst/flowcatalyst-go/internal/testpg"
	"github.com/flowcatalyst/flowcatalyst-go/internal/tsid"
)

func TestMain(m *testing.M) { testpg.RunMain(m) }

type benchStats struct {
	name      string
	ops       int
	elapsed   time.Duration
	p50       time.Duration
	p95       time.Duration
	p99       time.Duration
	pgWALByte int64
}

func (s benchStats) opsPerSec() float64 {
	if s.elapsed <= 0 {
		return 0
	}
	return float64(s.ops) / s.elapsed.Seconds()
}

func percentile(sorted []time.Duration, p float64) time.Duration {
	if len(sorted) == 0 {
		return 0
	}
	idx := int(float64(len(sorted)-1) * p)
	return sorted[idx]
}

func pgWALBytes(ctx context.Context, pool *pgxpool.Pool) int64 {
	var b int64
	_ = pool.QueryRow(ctx, `SELECT pg_wal_lsn_diff(pg_current_wal_lsn(), '0/0')::bigint`).Scan(&b)
	return b
}

func openDurableFileEngine(t testing.TB, dir string, mode local.SyncMode, syncInterval time.Duration) *engine.Engine {
	t.Helper()
	w, err := local.Open(dir, local.Options{SyncMode: mode, NoSync: false})
	require.NoError(t, err)
	cfg := msgstore.DefaultConfig()
	cfg.Store = "file://" + dir
	cfg.SyncInterval = syncInterval
	eng, err := engine.Open(context.Background(), cfg, w)
	require.NoError(t, err)
	t.Cleanup(func() { _ = eng.Close() })
	return eng
}

// TestBenchmarkPostgresVsFileStore runs a comprehensive head-to-head comparison
// of FC_MSG_STORE=postgres (pgstore) vs FC_MSG_STORE=file:// (pure-Go engine +
// durable fsync local WAL) across 4 realistic workloads and prints a clean
// summary table (run with `go test -tags=integration -v -run TestBenchmarkPostgresVsFileStore ./internal/msgstore`).
func TestBenchmarkPostgresVsFileStore(t *testing.T) {
	if testing.Short() {
		t.Skip("skipping benchmark comparison in -short mode")
	}
	ctx := context.Background()
	pool := testpg.Pool(t)
	pgSt := pgstore.New(pool, nil, nil)

	var pgFsync, pgSyncMethod, pgSyncCommit string
	_ = pool.QueryRow(ctx, `SHOW fsync`).Scan(&pgFsync)
	_ = pool.QueryRow(ctx, `SHOW wal_sync_method`).Scan(&pgSyncMethod)
	_ = pool.QueryRow(ctx, `SHOW synchronous_commit`).Scan(&pgSyncCommit)
	t.Logf("PostgreSQL settings: fsync=%s wal_sync_method=%s synchronous_commit=%s", pgFsync, pgSyncMethod, pgSyncCommit)

	// ── W1: Batch event ingest (batch=100, 16 concurrent callers, 5,000 events) ──
	runBatchIngest := func(name string, st *msgstore.Store, totalBatches, batchSize, workers int) benchStats {
		var (
			mu        sync.Mutex
			latencies = make([]time.Duration, 0, totalBatches)
			nextBatch atomic.Int64
		)
		walBefore := pgWALBytes(ctx, pool)
		start := time.Now()
		var wg sync.WaitGroup
		for range workers {
			wg.Go(func() {
				for {
					bIdx := int(nextBatch.Add(1))
					if bIdx > totalBatches {
						return
					}
					now := time.Now().UTC()
					evts := make([]event.Event, batchSize)
					for j := range batchSize {
						id := tsid.GenerateUntyped()
						evts[j] = event.Event{
							ID:              id,
							SpecVersion:     "1.0",
							Type:            "bench:orders:order:created",
							Source:          "bench-svc",
							Subject:         fmt.Sprintf("ord-%d-%d", bIdx, j),
							Time:            now,
							Data:            json.RawMessage(`{"orderId":"ORD-12345","amount":199.50,"currency":"USD"}`),
							DeduplicationID: "bdedup-" + id,
							CreatedAt:       now,
						}
					}
					t0 := time.Now()
					res, err := st.Events.Ingest(ctx, evts)
					lat := time.Since(t0)
					require.NoError(t, err)
					require.Equal(t, batchSize, res.Inserted)
					mu.Lock()
					latencies = append(latencies, lat)
					mu.Unlock()
				}
			})
		}
		wg.Wait()
		elapsed := time.Since(start)
		walDelta := pgWALBytes(ctx, pool) - walBefore
		slices.Sort(latencies)
		return benchStats{
			name: name, ops: totalBatches * batchSize, elapsed: elapsed,
			p50: percentile(latencies, 0.50), p95: percentile(latencies, 0.95), p99: percentile(latencies, 0.99),
			pgWALByte: walDelta,
		}
	}

	engW1Fsync := openDurableFileEngine(t, t.TempDir(), local.SyncFsync, 0)
	engW1Full := openDurableFileEngine(t, t.TempDir(), local.SyncDefault, 0)
	w1PG := runBatchIngest("W1 Batch Ingest (100x50, 16w) [postgres]", pgSt, 50, 100, 16)
	w1File := runBatchIngest("W1 Batch Ingest (100x50, 16w) [file:// fsync]", engW1Fsync.Store(), 50, 100, 16)
	w1Full := runBatchIngest("W1 Batch Ingest (100x50, 16w) [file:// F_FULLFSYNC]", engW1Full.Store(), 50, 100, 16)

	// ── W2: Single-event ingest (batch=1, 32 concurrent callers, 2,000 events) ──
	engW2Fsync := openDurableFileEngine(t, t.TempDir(), local.SyncFsync, 0)
	engW2Full := openDurableFileEngine(t, t.TempDir(), local.SyncDefault, 0)
	w2PG := runBatchIngest("W2 Single Ingest (1x2000, 32w) [postgres]", pgSt, 2000, 1, 32)
	w2File := runBatchIngest("W2 Single Ingest (1x2000, 32w) [file:// fsync]", engW2Fsync.Store(), 2000, 1, 32)
	w2Full := runBatchIngest("W2 Single Ingest (1x2000, 32w) [file:// F_FULLFSYNC]", engW2Full.Store(), 2000, 1, 32)

	// ── W3: Full Dispatch Job Lifecycle (Create -> MarkQueued -> Claim -> Complete+Attempt) ──
	// Measures 2,000 full jobs (8,000 state transitions + 2,000 attempts) across 32 workers,
	// plus end-to-end projection into msg_dispatch_jobs_read.
	runJobLifecycle := func(name string, st *msgstore.Store, totalJobs, workers int, project func() error) benchStats {
		var (
			mu        sync.Mutex
			latencies = make([]time.Duration, 0, totalJobs)
			nextJob   atomic.Int64
		)
		walBefore := pgWALBytes(ctx, pool)
		start := time.Now()
		var wg sync.WaitGroup
		for range workers {
			wg.Go(func() {
				for {
					idx := int(nextJob.Add(1))
					if idx > totalJobs {
						return
					}
					t0 := time.Now()
					now := t0.UTC()
					id := tsid.GenerateUntyped()
					grp := fmt.Sprintf("sub1:grp-%03d", idx%200)
					payload := `{"orderId":"ORD-12345","amount":199.50}`
					rows, err := st.Jobs.CreateBatch(ctx, []dispatchjob.DispatchJob{{
						ID:                 id,
						Kind:               dispatchjob.KindEvent,
						Code:               "bench:orders:order:created",
						TargetURL:          "https://example.invalid/hook",
						Protocol:           dispatchjob.ProtocolHTTPWebhook,
						Payload:            &payload,
						PayloadContentType: "application/json",
						Mode:               common.DispatchBlockOnError,
						MessageGroup:       &grp,
						Sequence:           int32(idx),
						TimeoutSeconds:     30,
						MaxRetries:         3,
						RetryStrategy:      dispatchjob.RetryExponentialBackoff,
						CreatedAt:          now,
					}})
					require.NoError(t, err)
					require.Len(t, rows, 1)

					moved, err := st.Jobs.MarkQueued(ctx, []msgstore.ClaimVersion{{
						ID: id, CreatedAt: rows[0].CreatedAt, UpdatedAt: rows[0].UpdatedAt,
					}})
					require.NoError(t, err)
					require.Equal(t, int64(1), moved)

					won, err := st.Jobs.ClaimForDelivery(ctx, id, rows[0].CreatedAt)
					require.NoError(t, err)
					require.True(t, won)

					att := dispatchjob.NewAttempt(1)
					body := "ok"
					att.CompleteSuccess(200, &body)
					ok, err := st.Jobs.Complete(ctx, id, rows[0].CreatedAt, 4, att)
					require.NoError(t, err)
					require.True(t, ok)

					lat := time.Since(t0)
					mu.Lock()
					latencies = append(latencies, lat)
					mu.Unlock()
				}
			})
		}
		wg.Wait()
		if project != nil {
			require.NoError(t, project())
		}
		elapsed := time.Since(start)
		walDelta := pgWALBytes(ctx, pool) - walBefore
		slices.Sort(latencies)
		return benchStats{
			name: name, ops: totalJobs, elapsed: elapsed,
			p50: percentile(latencies, 0.50), p95: percentile(latencies, 0.95), p99: percentile(latencies, 0.99),
			pgWALByte: walDelta,
		}
	}

	// W3a: Postgres write tables + standard stream.DispatchJobProjection drain.
	pgJobProj := stream.NewDispatchJobProjection(pool).Projector(stream.ProjectorConfig{BatchSize: 500})
	w3PG := runJobLifecycle("W3 Full Job Lifecycle (2k jobs, 32w) [postgres + pg proj]", pgSt, 2000, 32, func() error {
		for {
			n, err := pgJobProj.Step(ctx, 500)
			if err != nil {
				return err
			}
			if n == 0 {
				return nil
			}
		}
	})

	// W3b: file:// durable fsync engine alone (write path, matching PG fsync).
	engW3 := openDurableFileEngine(t, t.TempDir(), local.SyncFsync, 0)
	w3FileOnly := runJobLifecycle("W3 Full Job Lifecycle (2k jobs, 32w) [file:// fsync only]", engW3.Store(), 2000, 32, nil)

	// W3c: file:// durable fsync engine + coalesced pgsink projection (with success attempts).
	engW3Proj := openDurableFileEngine(t, t.TempDir(), local.SyncFsync, 0)
	sink := pgsink.New(pool, pgsink.Options{
		CursorName:            "bench-" + tsid.GenerateUntyped(),
		RecordSuccessAttempts: true,
	})
	proj := engine.NewProjector(engW3Proj, sink, 200*time.Millisecond)
	engW3Proj.SetCommitObserver(proj.Observer())
	w3FileProj := runJobLifecycle("W3 Full Job Lifecycle (2k jobs, 32w) [file:// + pgsink, attempts=on]", engW3Proj.Store(), 2000, 32, func() error {
		return proj.FlushNow(ctx)
	})

	// W3d: file:// durable fsync engine + coalesced pgsink (RecordSuccessAttempts=false, D4).
	engW3NoAtt := openDurableFileEngine(t, t.TempDir(), local.SyncFsync, 0)
	sinkNoAtt := pgsink.New(pool, pgsink.Options{
		CursorName:            "bench-noatt-" + tsid.GenerateUntyped(),
		RecordSuccessAttempts: false,
	})
	projNoAtt := engine.NewProjector(engW3NoAtt, sinkNoAtt, 200*time.Millisecond)
	engW3NoAtt.SetCommitObserver(projNoAtt.Observer())
	w3FileNoAtt := runJobLifecycle("W3 Full Job Lifecycle (2k jobs, 32w) [file:// + pgsink, attempts=off]", engW3NoAtt.Store(), 2000, 32, func() error {
		return projNoAtt.FlushNow(ctx)
	})

	// W3d2: file:// durable fsync engine + coalesced pgsink COPY mode (attempts=on / attempts=off).
	engW3CopyOn := openDurableFileEngine(t, t.TempDir(), local.SyncFsync, 0)
	sinkCopyOn := pgsink.New(pool, pgsink.Options{
		CursorName:            "bench-copy-on-" + tsid.GenerateUntyped(),
		RecordSuccessAttempts: true,
		UseCopy:               true,
	})
	projCopyOn := engine.NewProjector(engW3CopyOn, sinkCopyOn, 200*time.Millisecond)
	engW3CopyOn.SetCommitObserver(projCopyOn.Observer())
	w3FileCopyOn := runJobLifecycle("W3 Full Job Lifecycle (2k jobs, 32w) [file:// + pgsink COPY, att=on]", engW3CopyOn.Store(), 2000, 32, func() error {
		return projCopyOn.FlushNow(ctx)
	})

	engW3CopyOff := openDurableFileEngine(t, t.TempDir(), local.SyncFsync, 0)
	sinkCopyOff := pgsink.New(pool, pgsink.Options{
		CursorName:            "bench-copy-off-" + tsid.GenerateUntyped(),
		RecordSuccessAttempts: false,
		UseCopy:               true,
	})
	projCopyOff := engine.NewProjector(engW3CopyOff, sinkCopyOff, 200*time.Millisecond)
	engW3CopyOff.SetCommitObserver(projCopyOff.Observer())
	w3FileCopyOff := runJobLifecycle("W3 Full Job Lifecycle (2k jobs, 32w) [file:// + pgsink COPY, att=off]", engW3CopyOff.Store(), 2000, 32, func() error {
		return projCopyOff.FlushNow(ctx)
	})

	// W3e: file:// strict F_FULLFSYNC engine alone (macOS physical NVMe barrier).
	engW3Full := openDurableFileEngine(t, t.TempDir(), local.SyncDefault, 0)
	w3FileFull := runJobLifecycle("W3 Full Job Lifecycle (2k jobs, 32w) [file:// F_FULLFSYNC]", engW3Full.Store(), 2000, 32, nil)

	// ── W4: BLOCK_ON_ERROR ClaimPending + GroupHolders + GroupHeldBefore hot path ──
	// Seed 2,000 jobs across 200 groups (40 groups have a FAILED head, 40 have a backed-off PENDING head).
	seedHoldWorkload := func(st *msgstore.Store) (map[string]msgstore.JobPosition, string, msgstore.JobPosition) {
		now := time.Now().UTC().Truncate(time.Millisecond)
		prefix := "hold-" + tsid.GenerateUntyped()
		batch := make([]dispatchjob.DispatchJob, 0, 2000)
		type failTarget struct {
			id string
			ca time.Time
		}
		var toFail []failTarget
		lastByGroup := make(map[string]msgstore.JobPosition, 200)
		var sampleGroup string
		var samplePos msgstore.JobPosition

		for g := range 200 {
			grp := fmt.Sprintf("%s-%03d", prefix, g)
			for s := range 10 {
				id := tsid.GenerateUntyped()
				ca := now.Add(time.Duration(s) * time.Millisecond)
				j := dispatchjob.DispatchJob{
					ID: id, Kind: dispatchjob.KindEvent, Code: "bench:hold:test",
					TargetURL: "https://example.invalid/hook", Protocol: dispatchjob.ProtocolHTTPWebhook,
					Mode: common.DispatchBlockOnError, MessageGroup: &grp, Sequence: int32(s + 1),
					MaxRetries: 3, RetryStrategy: dispatchjob.RetryExponentialBackoff, CreatedAt: ca,
				}
				if g >= 40 && g < 80 && s == 0 {
					sf := now.Add(5 * time.Minute)
					j.ScheduledFor = &sf
				}
				batch = append(batch, j)
				if g < 40 && s == 0 {
					toFail = append(toFail, failTarget{id: id, ca: ca})
				}
				if s == 9 {
					pos := msgstore.JobPosition{Sequence: int32(s + 1), CreatedAt: ca, ID: id}
					lastByGroup[grp] = pos
					if g == 0 {
						sampleGroup = grp
						samplePos = pos
					}
				}
			}
		}
		_, err := st.Jobs.CreateBatch(ctx, batch)
		require.NoError(t, err)
		errMsg := "failed head"
		for _, f := range toFail {
			_, err := st.Jobs.Fail(ctx, f.id, f.ca, &errMsg, 1, nil)
			require.NoError(t, err)
		}
		return lastByGroup, sampleGroup, samplePos
	}

	runHoldBench := func(name string, st *msgstore.Store, iters int) benchStats {
		lastByGroup, sampleGroup, samplePos := seedHoldWorkload(st)
		latencies := make([]time.Duration, 0, iters)
		start := time.Now()
		for range iters {
			t0 := time.Now()
			_, err := st.Jobs.ClaimPending(ctx, msgstore.ClaimRequest{Limit: 100})
			require.NoError(t, err)
			_, err = st.Jobs.GroupHolders(ctx, lastByGroup)
			require.NoError(t, err)
			held, err := st.Jobs.GroupHeldBefore(ctx, sampleGroup, samplePos)
			require.NoError(t, err)
			require.True(t, held)
			latencies = append(latencies, time.Since(t0))
		}
		elapsed := time.Since(start)
		slices.Sort(latencies)
		return benchStats{
			name: name, ops: iters, elapsed: elapsed,
			p50: percentile(latencies, 0.50), p95: percentile(latencies, 0.95), p99: percentile(latencies, 0.99),
		}
	}

	engW4 := openDurableFileEngine(t, t.TempDir(), local.SyncFsync, 0)
	w4PG := runHoldBench("W4 Claim+GroupHolders+HeldBefore (200 iters, 2k jobs) [postgres]", pgSt, 200)
	w4File := runHoldBench("W4 Claim+GroupHolders+HeldBefore (200 iters, 2k jobs) [file://]", engW4.Store(), 200)

	all := []benchStats{w1PG, w1File, w1Full, w2PG, w2File, w2Full, w3PG, w3FileOnly, w3FileProj, w3FileNoAtt, w3FileCopyOn, w3FileCopyOff, w3FileFull, w4PG, w4File}
	t.Logf("\n%-68s | %11s | %10s | %10s | %10s | %10s",
		"Workload", "Ops/sec", "p50", "p95", "p99", "PG WAL MB")
	t.Logf("%s", "---------------------------------------------------------------------------------------------------------------------------------------")
	for _, s := range all {
		t.Logf("%-68s | %11.1f | %10s | %10s | %10s | %10.2f",
			s.name, s.opsPerSec(), s.p50.Round(time.Microsecond), s.p95.Round(time.Microsecond), s.p99.Round(time.Microsecond),
			float64(s.pgWALByte)/(1024*1024))
	}
}
