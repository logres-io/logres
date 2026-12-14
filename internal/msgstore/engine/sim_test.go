package engine_test

import (
	"context"
	"fmt"
	"math/rand/v2"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/flowcatalyst/flowcatalyst-go/internal/common"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore/engine"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore/wal/local"
	"github.com/flowcatalyst/flowcatalyst-go/internal/platform/dispatchjob"
)

// TestEngineDeterministicSimulationAndCrashEquivalence drives randomised
// interleavings of job creation, scheduling, BLOCK_ON_ERROR holds, retries,
// operator actions, periodic snapshots, and simulated restarts from a fixed
// seed, asserting core safety invariants and exact state equivalence across
// every restart.
func TestEngineDeterministicSimulationAndCrashEquivalence(t *testing.T) {
	t.Parallel()
	ctx := context.Background()
	dir := t.TempDir()

	// Simulated monotonic clock.
	simNow := time.Date(2026, 12, 13, 12, 0, 0, 0, time.UTC)
	clock := func() time.Time { return simNow }

	open := func() *engine.Engine {
		t.Helper()
		w, err := local.Open(dir, local.Options{MaxSegmentBytes: 16 << 10, NoSync: true})
		require.NoError(t, err)
		cfg := msgstore.DefaultConfig()
		cfg.Store = "file://" + dir
		cfg.SyncInterval = 0
		eng, err := engine.Open(ctx, cfg, w, engine.WithClock(clock))
		require.NoError(t, err)
		return eng
	}

	eng := open()
	defer func() { _ = eng.Close() }()
	st := eng.Store()

	rng := rand.New(rand.NewPCG(20261213, 42))
	groups := []string{"sub1:ord-1", "sub1:ord-2", "sub2:ord-1", "sub2:ord-3"}
	modes := []common.DispatchMode{common.DispatchBlockOnError, common.DispatchNextOnError, common.DispatchImmediate}

	var allIDs []string
	var nextSeq int32 = 1

	for step := range 400 {
		simNow = simNow.Add(time.Duration(rng.IntN(3000)) * time.Millisecond)

		op := rng.IntN(100)
		switch {
		case op < 30 || len(allIDs) == 0:
			// Create a new job.
			id := fmt.Sprintf("sim%010d", len(allIDs)+1)
			mode := modes[rng.IntN(len(modes))]
			var grpPtr *string
			if mode != common.DispatchImmediate || rng.IntN(2) == 0 {
				g := groups[rng.IntN(len(groups))]
				grpPtr = &g
			}
			j := dispatchjob.DispatchJob{
				ID:            id,
				Kind:          dispatchjob.KindEvent,
				Code:          "sim:order:updated",
				TargetURL:     "https://example.invalid/sim",
				Protocol:      dispatchjob.ProtocolHTTPWebhook,
				Mode:          mode,
				MessageGroup:  grpPtr,
				Sequence:      nextSeq,
				MaxRetries:    3,
				RetryStrategy: dispatchjob.RetryExponentialBackoff,
				CreatedAt:     simNow,
			}
			nextSeq++
			rows, err := st.Jobs.CreateBatch(ctx, []dispatchjob.DispatchJob{j})
			require.NoError(t, err)
			require.Len(t, rows, 1)
			allIDs = append(allIDs, id)

		case op < 50:
			// Scheduler claim + GroupHolders check + MarkQueued.
			claimed, err := st.Jobs.ClaimPending(ctx, msgstore.ClaimRequest{Limit: 10})
			require.NoError(t, err)
			if len(claimed) == 0 {
				continue
			}
			lastByGroup := make(map[string]msgstore.JobPosition)
			for _, c := range claimed {
				if c.MessageGroup != nil && *c.MessageGroup != "" {
					pos := msgstore.JobPosition{Sequence: c.Sequence, CreatedAt: c.CreatedAt, ID: c.ID}
					if prev, ok := lastByGroup[*c.MessageGroup]; !ok || prev.Before(pos) {
						lastByGroup[*c.MessageGroup] = pos
					}
				}
			}
			holders, err := st.Jobs.GroupHolders(ctx, lastByGroup)
			require.NoError(t, err)

			var toQueue []msgstore.ClaimVersion
			for _, c := range claimed {
				if common.ParseDispatchMode(c.Mode) == common.DispatchBlockOnError && c.MessageGroup != nil && *c.MessageGroup != "" {
					if h, ok := holders[*c.MessageGroup]; ok && h.Before(msgstore.JobPosition{Sequence: c.Sequence, CreatedAt: c.CreatedAt, ID: c.ID}) {
						// Verify delivery-time check agrees 100% with claim-time check!
						held, herr := st.Jobs.GroupHeldBefore(ctx, *c.MessageGroup, msgstore.JobPosition{Sequence: c.Sequence, CreatedAt: c.CreatedAt, ID: c.ID})
						require.NoError(t, herr)
						assert.True(t, held, "step %d: GroupHeldBefore must agree with GroupHolders for %s", step, c.ID)
						continue
					}
				}
				toQueue = append(toQueue, msgstore.ClaimVersion{ID: c.ID, CreatedAt: c.CreatedAt, UpdatedAt: c.UpdatedAt})
			}
			_, err = st.Jobs.MarkQueued(ctx, toQueue)
			require.NoError(t, err)

		case op < 75:
			// Delivery callback lifecycle on a random job.
			id := allIDs[rng.IntN(len(allIDs))]
			j, err := st.Jobs.FindByID(ctx, id)
			require.NoError(t, err)
			require.NotNil(t, j)

			// Delivery-time BLOCK_ON_ERROR check.
			if j.Mode == common.DispatchBlockOnError && j.MessageGroup != nil && *j.MessageGroup != "" &&
				(j.Status == common.DispatchPending || j.Status == common.DispatchQueued) {
				held, err := st.Jobs.GroupHeldBefore(ctx, *j.MessageGroup, msgstore.JobPosition{
					Sequence: j.Sequence, CreatedAt: j.CreatedAt, ID: j.ID,
				})
				require.NoError(t, err)
				if held {
					_, err = st.Jobs.Hold(ctx, j.ID, j.CreatedAt, simNow)
					require.NoError(t, err)
					continue
				}
			}

			won, err := st.Jobs.ClaimForDelivery(ctx, j.ID, j.CreatedAt)
			require.NoError(t, err)
			if !won {
				continue
			}

			// Assert invariant: we never claimed a BLOCK_ON_ERROR job behind an earlier holder.
			if j.Mode == common.DispatchBlockOnError && j.MessageGroup != nil && *j.MessageGroup != "" {
				held, err := st.Jobs.GroupHeldBefore(ctx, *j.MessageGroup, msgstore.JobPosition{
					Sequence: j.Sequence, CreatedAt: j.CreatedAt, ID: j.ID,
				})
				require.NoError(t, err)
				assert.False(t, held, "step %d: claimed BLOCK_ON_ERROR job %s while earlier sibling held group %s", step, j.ID, *j.MessageGroup)
			}

			att := dispatchjob.NewAttempt(j.AttemptCount + 1)
			outcome := rng.IntN(4)
			switch outcome {
			case 0:
				att.CompleteSuccess(200, nil)
				_, err = st.Jobs.Complete(ctx, j.ID, j.CreatedAt, 5, att)
			case 1:
				errMsg := "retryable"
				att.CompleteFailure(errMsg, dispatchjob.ErrorTimeout, nil, nil)
				_, err = st.Jobs.Retry(ctx, j.ID, j.CreatedAt, simNow.Add(10*time.Second), &errMsg, att)
			case 2:
				errMsg := "terminal"
				att.CompleteFailure(errMsg, dispatchjob.ErrorHTTPError, nil, nil)
				_, err = st.Jobs.Fail(ctx, j.ID, j.CreatedAt, &errMsg, 10, att)
			case 3:
				att.CompleteFailure("defer", "", nil, nil)
				_, err = st.Jobs.Defer(ctx, j.ID, j.CreatedAt, simNow.Add(5*time.Second), att)
			}
			require.NoError(t, err)

		case op < 85:
			// Sweeps.
			_, err := st.Jobs.SweepStranded(ctx, simNow.Add(-5*time.Second), "reaper")
			require.NoError(t, err)

		case op < 95:
			// Operator action on a random job.
			id := allIDs[rng.IntN(len(allIDs))]
			j, err := st.Jobs.FindByID(ctx, id)
			require.NoError(t, err)
			switch rng.IntN(4) {
			case 0:
				_, err = st.Jobs.Requeue(ctx, j.ID, j.CreatedAt, nil)
			case 1:
				_, err = st.Jobs.OperatorCancel(ctx, j.ID, j.CreatedAt, nil)
			case 2:
				_, err = st.Jobs.OperatorComplete(ctx, j.ID, j.CreatedAt, nil)
			case 3:
				_, err = st.Jobs.Redrive(ctx, *j, nil)
			}
			require.NoError(t, err)

		default:
			// Snapshot (half the time) + simulated restart and full state comparison!
			if rng.IntN(2) == 0 {
				require.NoError(t, eng.SnapshotNow(ctx))
			}

			// Capture pre-crash state of every job and attempt.
			preLSN := eng.LSN()
			preJobs, err := st.Jobs.FindByIDs(ctx, allIDs)
			require.NoError(t, err)
			prePending, _, err := st.Jobs.PendingBacklog(ctx)
			require.NoError(t, err)
			preAttempts := make(map[string]int, len(allIDs))
			for _, id := range allIDs {
				atts, err := st.Jobs.AttemptsByJob(ctx, id)
				require.NoError(t, err)
				preAttempts[id] = len(atts)
			}

			require.NoError(t, eng.Close())

			// Reopen and assert byte-for-byte logical equivalence.
			eng = open()
			st = eng.Store()

			assert.Equal(t, preLSN, eng.LSN(), "step %d: LSN mismatch after restart", step)
			postJobs, err := st.Jobs.FindByIDs(ctx, allIDs)
			require.NoError(t, err)
			require.Len(t, postJobs, len(preJobs))
			for i := range preJobs {
				assert.Equal(t, preJobs[i].ID, postJobs[i].ID)
				assert.Equal(t, preJobs[i].Status, postJobs[i].Status, "step %d job %s status mismatch", step, preJobs[i].ID)
				assert.Equal(t, preJobs[i].AttemptCount, postJobs[i].AttemptCount, "step %d job %s attempt_count mismatch", step, preJobs[i].ID)
				assert.True(t, preJobs[i].UpdatedAt.Equal(postJobs[i].UpdatedAt), "step %d job %s updated_at mismatch", step, preJobs[i].ID)
				atts, err := st.Jobs.AttemptsByJob(ctx, postJobs[i].ID)
				require.NoError(t, err)
				assert.Equal(t, preAttempts[postJobs[i].ID], len(atts), "step %d job %s attempts mismatch", step, postJobs[i].ID)
			}
			postPending, _, err := st.Jobs.PendingBacklog(ctx)
			require.NoError(t, err)
			assert.Equal(t, prePending, postPending, "step %d: pending backlog count mismatch after restart", step)
		}
	}
}
