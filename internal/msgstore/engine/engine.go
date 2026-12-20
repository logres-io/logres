package engine

import (
	"bytes"
	"context"
	"errors"
	"fmt"
	"log/slog"
	"sync"
	"sync/atomic"
	"time"

	"github.com/logres-io/logres/internal/msgstore"
	"github.com/logres-io/logres/internal/platform/dispatchjob"
	"github.com/logres-io/logres/internal/platform/event"
)

const (
	defaultMaxBatchOps = 512
	submitQueueDepth   = 4096
)

// CommitObserver is notified after each durable WAL batch commits (used by
// Slice 3's in-process fan-out and coalesced projection feeder).
type CommitObserver func(batch msgstore.ProjectionBatch)

// Option configures an Engine at Open time.
type Option func(*Engine)

// WithClock overrides the engine's wall clock (for deterministic tests).
func WithClock(fn func() time.Time) Option {
	return func(e *Engine) { e.nowFn = fn }
}

// WithKind overrides the Health().Kind reported by the engine (default KindFile).
func WithKind(k msgstore.Kind) Option {
	return func(e *Engine) { e.kind = k }
}

// WithCommitObserver attaches a non-blocking observer notified on every durable
// WAL commit.
func WithCommitObserver(fn CommitObserver) Option {
	return func(e *Engine) { e.onCommit = fn }
}

// Engine is the pure-Go deterministic storage engine for FlowCatalyst's
// event log and dispatch-job state machine.
type Engine struct {
	cfg             msgstore.Config
	kind            msgstore.Kind
	wal             msgstore.WALBackend
	replicatedWAL   msgstore.ReplicatedWAL
	nowFn           func() time.Time
	onCommit        CommitObserver
	projectedLSN    func() uint64
	retentionFloors []func() uint64

	mu     sync.RWMutex
	events *eventState
	jobs   *jobState
	lsn    uint64

	committedLSN atomic.Uint64

	// Owned by Engine; closed never (drained on stopCh).
	submitCh chan *writeReq
	// Closed by Close(); receivers must not close.
	stopCh chan struct{}
	// Closed by runLoop on exit; receivers must not close.
	doneCh    chan struct{}
	runCtx    context.Context
	cancelRun context.CancelFunc

	closeOnce sync.Once
	closed    atomic.Bool
	healthy   atomic.Bool
	lastErr   atomic.Pointer[string]
}

var _ msgstore.ReplicationApplier = (*Engine)(nil)

type writeReq struct {
	ctx context.Context
	// conflictAll forces any earlier uncommitted frames in the current
	// group-commit batch to flush before this request prepares (used by broad
	// sweeps like RecoverStale* / SweepStranded).
	conflictAll bool
	// jobIDs and dedupIDs identify the keys this request reads/writes so two
	// concurrent operations touching the same job or deduplication_id in the
	// same sync window never race: the second triggers a flush first,
	// preserving strict linearizability while keeping full group commit for
	// independent keys.
	jobIDs   []string
	dedupIDs []string
	// prepare runs on the single writer goroutine before AppendBatch. It
	// validates against current committed state, returns the frames to persist
	// (nil/empty = no-op, skip WAL) and a commit callback that applies the
	// deterministic delta to RAM after AppendBatch succeeds.
	prepare func(now time.Time) (frames []msgstore.Frame, commit func(lsn uint64, pb *msgstore.ProjectionBatch) any, err error)
	done    chan writeResp
}

type writeResp struct {
	val any
	err error
}

// Open recovers state from wal (LatestSnapshot + Replay), starts the
// single-writer group-commit loop and periodic snapshotter, and returns the
// running Engine.
func Open(ctx context.Context, cfg msgstore.Config, wal msgstore.WALBackend, opts ...Option) (*Engine, error) {
	if wal == nil {
		return nil, errors.New("engine: WALBackend must not be nil")
	}
	cfg = cfg.WithDefaults()
	if err := cfg.Validate(); err != nil {
		return nil, err
	}
	kind, _, _ := cfg.KindOf()
	if kind == msgstore.KindPostgres {
		kind = msgstore.KindFile
	}

	runCtx, cancelRun := context.WithCancel(context.WithoutCancel(ctx))
	e := &Engine{
		cfg:       cfg,
		kind:      kind,
		wal:       wal,
		nowFn:     func() time.Time { return time.Now().UTC() },
		events:    newEventState(cfg.DedupWindow),
		jobs:      newJobState(cfg.MaxLiveJobs),
		submitCh:  make(chan *writeReq, submitQueueDepth),
		stopCh:    make(chan struct{}),
		doneCh:    make(chan struct{}),
		runCtx:    runCtx,
		cancelRun: cancelRun,
	}
	for _, opt := range opts {
		if opt != nil {
			opt(e)
		}
	}

	if err := e.recover(ctx); err != nil {
		cancelRun()
		return nil, err
	}
	e.committedLSN.Store(e.lsn)
	e.healthy.Store(true)
	if rw, ok := wal.(msgstore.ReplicatedWAL); ok {
		e.replicatedWAL = rw
		rw.SetReplicationApplier(e.lsn, e)
	}
	go e.runLoop()
	return e, nil
}

func (e *Engine) now() time.Time {
	return normTime(e.nowFn())
}

func (e *Engine) recover(ctx context.Context) error {
	snapLSN, rc, err := e.wal.LatestSnapshot(ctx)
	if err != nil {
		return fmt.Errorf("engine: load latest snapshot: %w", err)
	}
	if rc != nil {
		err := decodeSnapshot(rc, snapLSN, e.events, e.jobs)
		closeErr := rc.Close()
		if err != nil {
			return fmt.Errorf("engine: decode snapshot at lsn %d: %w", snapLSN, err)
		}
		if closeErr != nil {
			return fmt.Errorf("engine: close snapshot: %w", closeErr)
		}
		e.lsn = snapLSN
	}

	var replayed int
	err = e.wal.Replay(ctx, snapLSN, func(lsn uint64, f msgstore.Frame) error {
		if err := e.replayFrame(lsn, f); err != nil {
			return fmt.Errorf("engine: replay lsn %d (type %d): %w", lsn, f.Type, err)
		}
		e.lsn = lsn
		replayed++
		return nil
	})
	if err != nil {
		return err
	}
	slog.Info("msgstore engine recovered",
		"kind", e.kind, "snapshot_lsn", snapLSN, "replayed_frames", replayed,
		"lsn", e.lsn, "events", len(e.events.byID), "jobs", len(e.jobs.jobs))
	return nil
}

func (e *Engine) replayFrame(lsn uint64, f msgstore.Frame) error {
	switch f.Type {
	case msgstore.FrameEventBatch:
		evts, err := decodeEventBatchWithFlags(f.Body, f.Flags)
		if err != nil {
			return err
		}
		e.events.applyBatch(evts, lsn)
	case msgstore.FrameJobCreate:
		jobs, err := decodeJobCreateBatch(f.Body)
		if err != nil {
			return err
		}
		e.jobs.applyCreateBatch(jobs, lsn)
	case msgstore.FrameJobTransition:
		rec, err := decodeTransitionRecord(f.Body)
		if err != nil {
			return err
		}
		e.jobs.applyTransition(&rec, lsn)
	case msgstore.FrameJobEdit:
		rec, err := decodeEditPayloadRecord(f.Body)
		if err != nil {
			return err
		}
		e.jobs.applyEditPayload(&rec, lsn)
	case msgstore.FrameAttempt, msgstore.FrameCursorMark:
		// Reserved for standalone attempt / cursor frames.
	default:
		return fmt.Errorf("unknown WAL frame type %d", f.Type)
	}
	return nil
}

// ApplyReplicatedFrames applies committed WAL frames replicated from a consensus
// leader onto this follower (or newly elected leader catching up prior-term
// entries) in strict LSN order.
func (e *Engine) ApplyReplicatedFrames(firstLSN uint64, frames []msgstore.Frame) error {
	if len(frames) == 0 {
		return nil
	}
	e.mu.Lock()
	lsn := firstLSN
	appliedAny := false
	for _, f := range frames {
		if lsn > e.lsn {
			if err := e.replayFrame(lsn, f); err != nil {
				e.mu.Unlock()
				return fmt.Errorf("engine: apply replicated lsn %d (type %d): %w", lsn, f.Type, err)
			}
			e.lsn = lsn
			appliedAny = true
		}
		lsn++
	}
	curLSN := e.lsn
	e.mu.Unlock()
	advanceAtomicMax(&e.committedLSN, curLSN)
	if appliedAny {
		e.healthy.Store(true)
		e.lastErr.Store(nil)
	}
	return nil
}

// ApplyReplicatedSnapshot installs a zstd-compressed engine snapshot replicated
// from a consensus leader onto a lagging follower.
func (e *Engine) ApplyReplicatedSnapshot(snapLSN uint64, snap []byte) error {
	e.mu.Lock()
	if snapLSN <= e.lsn {
		e.mu.Unlock()
		return nil
	}
	ev := newEventState(e.cfg.DedupWindow)
	jb := newJobState(e.cfg.MaxLiveJobs)
	if err := decodeSnapshot(bytes.NewReader(snap), snapLSN, ev, jb); err != nil {
		e.mu.Unlock()
		return fmt.Errorf("engine: apply replicated snapshot at lsn %d: %w", snapLSN, err)
	}
	e.events = ev
	e.jobs = jb
	e.lsn = snapLSN
	e.mu.Unlock()
	advanceAtomicMax(&e.committedLSN, snapLSN)
	e.healthy.Store(true)
	e.lastErr.Store(nil)
	return nil
}

// SetCommitObserver attaches or replaces the commit observer before writes
// begin (typically used when wiring a Projector after Open).
func (e *Engine) SetCommitObserver(fn CommitObserver) {
	e.mu.Lock()
	e.onCommit = fn
	e.mu.Unlock()
}

// SetProjectedLSNSource attaches a getter reported in Health().ProjectedLSN.
func (e *Engine) SetProjectedLSNSource(fn func() uint64) {
	e.mu.Lock()
	e.projectedLSN = fn
	e.mu.Unlock()
}

// RegisterRetentionFloor registers a downstream durable cursor watermark (such
// as Projector.ProjectedLSN or FanOut.FannedLSN). SnapshotNow prunes WAL
// segments strictly below min(snapLSN, floors...), and bounded RAM eviction
// evicts settled terminal jobs and expired events only once their LSN <= floor.
func (e *Engine) RegisterRetentionFloor(fn func() uint64) {
	if fn == nil {
		return
	}
	e.mu.Lock()
	e.retentionFloors = append(e.retentionFloors, fn)
	e.mu.Unlock()
}

func (e *Engine) minRetentionFloor() (uint64, bool) {
	e.mu.RLock()
	if len(e.retentionFloors) == 0 {
		e.mu.RUnlock()
		return 0, false
	}
	fns := append([]func() uint64(nil), e.retentionFloors...)
	e.mu.RUnlock()

	var floor uint64
	for i, fn := range fns {
		v := fn()
		if i == 0 || v < floor {
			floor = v
		}
	}
	return floor, true
}

// Healthy reports whether the engine is open and its last WAL commit succeeded.
func (e *Engine) Healthy() bool {
	return !e.closed.Load() && e.healthy.Load()
}

// CommittedLSN returns the latest WAL LSN committed by this engine (lock-free).
func (e *Engine) CommittedLSN() uint64 {
	return e.committedLSN.Load()
}

// EvictNow evicts expired dedup entries, terminal non-holding jobs (COMPLETED,
// CANCELLED, EXPIRED) and their attempts, and EventLog entries older than
// cfg.RetentionDays whose LSNs are <= all registered retention floors.
func (e *Engine) EvictNow() (evictedJobs, evictedEvents int) {
	floor, hasFloors := e.minRetentionFloor()
	e.mu.Lock()
	defer e.mu.Unlock()
	now := e.now()
	e.events.pruneExpiredDedup(now)
	if hasFloors {
		if floor > 0 {
			evictedJobs = e.jobs.evictTerminal(floor)
			evictedEvents = e.events.evictExpired(now, e.cfg.RetentionDays, floor)
		}
		return evictedJobs, evictedEvents
	}
	if e.lsn > 0 {
		evictedEvents = e.events.evictExpired(now, e.cfg.RetentionDays, e.lsn)
	}
	return 0, evictedEvents
}

// Store returns a *msgstore.Store handle exposing EventStore and DispatchStore.
func (e *Engine) Store() *msgstore.Store {
	return &msgstore.Store{
		Kind:   e.kind,
		Events: &eventStoreAdapter{e: e},
		Jobs:   &dispatchStoreAdapter{e: e},
	}
}

// LSN returns the latest durably committed WAL LSN.
func (e *Engine) LSN() uint64 {
	e.mu.RLock()
	defer e.mu.RUnlock()
	return e.lsn
}

// Health returns the engine's live health snapshot.
func (e *Engine) Health(_ context.Context) msgstore.StoreHealth {
	e.mu.RLock()
	lsn := e.lsn
	live := int64(e.jobs.liveCount())
	held := int64(len(e.jobs.failedGroups))
	projFn := e.projectedLSN
	e.mu.RUnlock()

	var projLSN uint64
	if projFn != nil {
		projLSN = projFn()
	}

	h := msgstore.StoreHealth{
		Status:       msgstore.HealthUp,
		Kind:         e.kind,
		LSN:          lsn,
		LiveJobs:     live,
		HeldGroups:   held,
		ProjectedLSN: projLSN,
	}
	if e.closed.Load() || !e.healthy.Load() {
		h.Status = msgstore.HealthDown
		if p := e.lastErr.Load(); p != nil {
			h.Error = *p
		}
	}
	return h
}

// SnapshotNow evicts eligible settled state, writes an atomic checkpoint of the
// current state, and prunes closed WAL segments strictly below
// min(snapLSN, retentionFloors...). Skips when the engine is unhealthy/fenced.
func (e *Engine) SnapshotNow(ctx context.Context) error {
	if !e.Healthy() {
		return nil
	}
	e.EvictNow()

	floor, hasFloors := e.minRetentionFloor()

	e.mu.RLock()
	snapLSN := e.lsn
	if snapLSN == 0 {
		e.mu.RUnlock()
		return nil
	}
	data, err := encodeSnapshot(e.events, e.jobs)
	e.mu.RUnlock()
	if err != nil {
		return err
	}
	if !e.Healthy() {
		return nil
	}
	if err := e.wal.WriteSnapshot(ctx, snapLSN, bytes.NewReader(data)); err != nil {
		return err
	}
	pruneLSN := snapLSN
	if hasFloors {
		pruneLSN = min(pruneLSN, floor)
	}
	if pruneLSN == 0 {
		return nil
	}
	return e.wal.PruneBefore(ctx, pruneLSN)
}

// Close stops the group-commit loop cleanly and closes the underlying WALBackend.
func (e *Engine) Close() error {
	var err error
	e.closeOnce.Do(func() {
		e.closed.Store(true)
		close(e.stopCh)
		<-e.doneCh
		e.cancelRun()
		err = e.wal.Close()
	})
	return err
}

// ── Group-commit single-writer loop ──────────────────────────────────────

func (e *Engine) runLoop() {
	defer close(e.doneCh)

	syncWindow := e.cfg.EffectiveSyncInterval()
	snapTicker := time.NewTicker(e.cfg.SnapshotInterval)
	defer snapTicker.Stop()

	batch := make([]*writeReq, 0, defaultMaxBatchOps)

	for {
		select {
		case <-e.stopCh:
			e.drainOnStop()
			return
		case <-snapTicker.C: // periodic snapshot & bounded RAM eviction
			e.EvictNow()
			if !e.Healthy() {
				continue
			}
			if err := e.SnapshotNow(e.runCtx); err != nil {
				slog.Warn("msgstore: periodic snapshot failed", "err", err)
			}
		case first := <-e.submitCh:
			batch = batch[:0]
			batch = append(batch, first)

			// Coalesce concurrent requests arriving within syncWindow (up to defaultMaxBatchOps).
			if syncWindow > 0 && len(e.submitCh) == 0 {
				timer := time.NewTimer(syncWindow)
			coalesce:
				for len(batch) < defaultMaxBatchOps {
					select {
					case req := <-e.submitCh:
						batch = append(batch, req)
					case <-timer.C:
						break coalesce
					case <-e.stopCh:
						timer.Stop()
						break coalesce
					}
				}
				timer.Stop()
			} else {
				for len(batch) < defaultMaxBatchOps {
					select {
					case req := <-e.submitCh:
						batch = append(batch, req)
					default:
						goto flush
					}
				}
			}

		flush:
			e.processBatch(batch)
		}
	}
}

func (e *Engine) drainOnStop() {
	for {
		select {
		case req := <-e.submitCh:
			req.done <- writeResp{err: msgstore.ErrStoreUnavailable}
		default:
			return
		}
	}
}

// processBatch commits a coalesced batch of requests.
//
// When a batch contains multiple requests that may touch the same job or event
// (e.g. CreateBatch followed by ClaimForDelivery in the same millisecond),
// sequential requests validate against the exact post-commit state of earlier
// requests in the same batch: we encode & commit any consecutive independent
// frames in one WAL AppendBatch. To keep rollback trivial and 100% exact on
// WAL failure, we validate each request sequentially; if a request depends on
// an earlier uncommitted mutation in the same batch we flush the WAL first,
// otherwise all frames land in a single WAL AppendBatch!
func (e *Engine) processBatch(batch []*writeReq) {
	if len(batch) == 0 {
		return
	}
	if e.replicatedWAL != nil {
		if err := e.replicatedWAL.SyncCommitted(e.runCtx); err != nil {
			e.healthy.Store(false)
			msg := err.Error()
			e.lastErr.Store(&msg)
			for _, req := range batch {
				req.done <- writeResp{err: err}
			}
			return
		}
	}
	now := e.now()

	type prepared struct {
		req    *writeReq
		commit func(lsn uint64, pb *msgstore.ProjectionBatch) any
		val    any
		err    error
		hasWAL bool
	}

	// Single-item fast path and multi-item batch path share the exact same
	// commit discipline:
	//   1. Hold write lock briefly to prepare frames against live state.
	//   2. Append all frames in ONE WALBackend.AppendBatch (outside or while
	//      serializing writers — readers continue serving committed state under
	//      RLock during fsync!).
	//   3. Acquire write lock, apply pre-validated deltas atomically, update LSN.
	//
	// Because only this single goroutine ever mutates e.events / e.jobs, no
	// other writer can race between step 1 and step 3! And for batches with
	// >1 request, if request K fails to see a mutation from request K-1 (for
	// example Create then Claim on the same ID within 1 ms), we flush K-1
	// first only when needed — or simply prepare under lock in sub-batches
	// whenever we hit a no-op/guard check after a pending mutation.
	var (
		frames       []msgstore.Frame
		items        = make([]prepared, 0, len(batch))
		touchedJobs  = make(map[string]struct{})
		touchedDedup = make(map[string]struct{})
	)

	hasConflict := func(req *writeReq) bool {
		if len(frames) == 0 {
			return false
		}
		if req.conflictAll {
			return true
		}
		for _, id := range req.jobIDs {
			if _, ok := touchedJobs[id]; ok {
				return true
			}
		}
		for _, d := range req.dedupIDs {
			if _, ok := touchedDedup[d]; ok {
				return true
			}
		}
		return false
	}

	flushPending := func() {
		if len(items) == 0 {
			return
		}
		var committedLSN uint64
		var walErr error
		if len(frames) > 0 {
			committedLSN, walErr = e.wal.AppendBatch(e.runCtx, frames)
			if walErr != nil {
				e.healthy.Store(false)
				msg := walErr.Error()
				e.lastErr.Store(&msg)
			} else {
				e.healthy.Store(true)
				e.lastErr.Store(nil)
			}
		}

		var pb msgstore.ProjectionBatch
		if walErr == nil && len(frames) > 0 {
			e.mu.Lock()
			e.lsn = committedLSN
			pb.LSN = committedLSN
			for i := range items {
				if items[i].hasWAL && items[i].commit != nil {
					items[i].val = items[i].commit(committedLSN, &pb)
				}
			}
			e.mu.Unlock()
			advanceAtomicMax(&e.committedLSN, committedLSN)
		}

		for i := range items {
			if items[i].err != nil {
				items[i].req.done <- writeResp{err: items[i].err}
				continue
			}
			if items[i].hasWAL && walErr != nil {
				items[i].req.done <- writeResp{err: walErr}
				continue
			}
			items[i].req.done <- writeResp{val: items[i].val}
		}

		e.mu.RLock()
		obs := e.onCommit
		e.mu.RUnlock()
		if walErr == nil && len(frames) > 0 && obs != nil {
			obs(pb)
		}

		frames = frames[:0]
		items = items[:0]
		clear(touchedJobs)
		clear(touchedDedup)
	}

	for _, req := range batch {
		if req.ctx.Err() != nil {
			req.done <- writeResp{err: req.ctx.Err()}
			continue
		}
		if hasConflict(req) {
			flushPending()
		}

		e.mu.RLock()
		fs, commitFn, err := req.prepare(now)
		e.mu.RUnlock()

		if err != nil {
			items = append(items, prepared{req: req, err: err})
			continue
		}
		if len(fs) == 0 {
			var val any
			if commitFn != nil {
				val = commitFn(e.lsn, nil)
			}
			items = append(items, prepared{req: req, val: val})
			continue
		}

		frames = append(frames, fs...)
		items = append(items, prepared{req: req, commit: commitFn, hasWAL: true})
		for _, id := range req.jobIDs {
			touchedJobs[id] = struct{}{}
		}
		for _, d := range req.dedupIDs {
			touchedDedup[d] = struct{}{}
		}
		if req.conflictAll {
			flushPending()
		}
	}
	flushPending()
}

type submitKeys struct {
	conflictAll bool
	jobIDs      []string
	dedupIDs    []string
}

func (e *Engine) submit(ctx context.Context, keys submitKeys, prepare func(now time.Time) ([]msgstore.Frame, func(lsn uint64, pb *msgstore.ProjectionBatch) any, error)) (any, error) {
	if e.closed.Load() {
		return nil, msgstore.ErrStoreUnavailable
	}
	req := &writeReq{
		ctx:         ctx,
		conflictAll: keys.conflictAll,
		jobIDs:      keys.jobIDs,
		dedupIDs:    keys.dedupIDs,
		prepare:     prepare,
		done:        make(chan writeResp, 1),
	}
	select {
	case e.submitCh <- req:
	case <-e.stopCh:
		return nil, msgstore.ErrStoreUnavailable
	case <-ctx.Done():
		return nil, ctx.Err()
	}
	select {
	case resp := <-req.done:
		return resp.val, resp.err
	case <-ctx.Done():
		return nil, ctx.Err()
	}
}

// ── EventStore adapter ───────────────────────────────────────────────────

type eventStoreAdapter struct{ e *Engine }

var _ msgstore.EventStore = (*eventStoreAdapter)(nil)

func (a *eventStoreAdapter) Ingest(ctx context.Context, events []event.Event) (event.IngestResult, error) {
	res := event.IngestResult{Refused: make([]error, len(events))}
	if len(events) == 0 {
		return res, nil
	}
	dedups := make([]string, 0, len(events))
	for i := range events {
		if key, checked := events[i].DeduplicationKey(); checked {
			dedups = append(dedups, key.String())
		}
	}
	val, err := a.e.submit(ctx, submitKeys{dedupIDs: dedups}, func(now time.Time) ([]msgstore.Frame, func(uint64, *msgstore.ProjectionBatch) any, error) {
		kept := a.e.events.filterNew(events, now)
		if len(kept) == 0 {
			return nil, func(uint64, *msgstore.ProjectionBatch) any { return 0 }, nil
		}
		frame := msgstore.Frame{
			Type:  msgstore.FrameEventBatch,
			Flags: msgstore.FlagEventBatchV2,
			Body:  encodeEventBatch(kept),
		}
		return []msgstore.Frame{frame}, func(lsn uint64, pb *msgstore.ProjectionBatch) any {
			a.e.events.applyBatch(kept, lsn)
			if pb != nil {
				pb.Events = append(pb.Events, kept...)
			}
			return len(kept)
		}, nil
	})
	if err != nil {
		return res, err
	}
	if n, ok := val.(int); ok {
		res.Inserted = n
	}
	return res, nil
}

func (a *eventStoreAdapter) FindRawByID(_ context.Context, id string) (*event.Event, error) {
	return a.FindRawByIDScoped(context.Background(), id, nil)
}

func (a *eventStoreAdapter) FindRawByIDScoped(_ context.Context, id string, accessibleClientIDs *[]string) (*event.Event, error) {
	a.e.mu.RLock()
	defer a.e.mu.RUnlock()
	return a.e.events.findByIDScoped(id, accessibleClientIDs), nil
}

func (a *eventStoreAdapter) FindByDeduplicationID(_ context.Context, key event.DeduplicationKey) (*event.Event, error) {
	a.e.mu.RLock()
	defer a.e.mu.RUnlock()
	return a.e.events.findByDedup(key, a.e.now()), nil
}

func (a *eventStoreAdapter) IDsByDeduplicationID(_ context.Context, keys []event.DeduplicationKey) (map[event.DeduplicationKey]string, error) {
	a.e.mu.RLock()
	defer a.e.mu.RUnlock()
	return a.e.events.idsByDedup(keys, a.e.now()), nil
}

func (a *eventStoreAdapter) ScanRange(ctx context.Context, filter msgstore.ScanFilter, fn func(event.Event) error) error {
	a.e.mu.RLock()
	matched := a.e.events.scanRangeSnapshot(filter)
	a.e.mu.RUnlock()

	for i := range matched {
		if err := ctx.Err(); err != nil {
			return err
		}
		if err := fn(matched[i]); err != nil {
			return err
		}
	}
	return nil
}

func (a *eventStoreAdapter) Health(ctx context.Context) msgstore.StoreHealth { return a.e.Health(ctx) }
func (a *eventStoreAdapter) Close() error                                    { return a.e.Close() }

// ── DispatchStore adapter ────────────────────────────────────────────────

type dispatchStoreAdapter struct{ e *Engine }

var _ msgstore.DispatchStore = (*dispatchStoreAdapter)(nil)

func (a *dispatchStoreAdapter) CreateBatch(ctx context.Context, jobs []dispatchjob.DispatchJob) ([]dispatchjob.JobRow, error) {
	if len(jobs) == 0 {
		return nil, nil
	}
	ids := make([]string, len(jobs))
	for i := range jobs {
		ids[i] = jobs[i].ID
	}
	val, err := a.e.submit(ctx, submitKeys{jobIDs: ids}, func(now time.Time) ([]msgstore.Frame, func(uint64, *msgstore.ProjectionBatch) any, error) {
		norm, err := a.e.jobs.normalizeCreateBatch(jobs, now)
		if err != nil {
			return nil, nil, err
		}
		if len(norm) == 0 {
			return nil, func(uint64, *msgstore.ProjectionBatch) any { return []dispatchjob.JobRow(nil) }, nil
		}
		frame := msgstore.Frame{
			Type: msgstore.FrameJobCreate,
			Body: encodeJobCreateBatch(norm),
		}
		return []msgstore.Frame{frame}, func(lsn uint64, pb *msgstore.ProjectionBatch) any {
			rows := a.e.jobs.applyCreateBatch(norm, lsn)
			if pb != nil {
				pb.Jobs = append(pb.Jobs, norm...)
			}
			return rows
		}, nil
	})
	if err != nil {
		return nil, err
	}
	rows, _ := val.([]dispatchjob.JobRow)
	return rows, nil
}

func (a *dispatchStoreAdapter) CreateFanOut(ctx context.Context, jobs []dispatchjob.FanOutJob) ([]dispatchjob.JobRow, error) {
	if len(jobs) == 0 {
		return nil, nil
	}
	ids := make([]string, len(jobs))
	for i := range jobs {
		ids[i] = jobs[i].ID
	}
	val, err := a.e.submit(ctx, submitKeys{jobIDs: ids}, func(now time.Time) ([]msgstore.Frame, func(uint64, *msgstore.ProjectionBatch) any, error) {
		norm, err := a.e.jobs.normalizeFanOut(jobs, now)
		if err != nil {
			return nil, nil, err
		}
		if len(norm) == 0 {
			return nil, func(uint64, *msgstore.ProjectionBatch) any { return []dispatchjob.JobRow(nil) }, nil
		}
		frame := msgstore.Frame{
			Type: msgstore.FrameJobCreate,
			Body: encodeJobCreateBatch(norm),
		}
		return []msgstore.Frame{frame}, func(lsn uint64, pb *msgstore.ProjectionBatch) any {
			rows := a.e.jobs.applyCreateBatch(norm, lsn)
			if pb != nil {
				pb.Jobs = append(pb.Jobs, norm...)
			}
			return rows
		}, nil
	})
	if err != nil {
		return nil, err
	}
	rows, _ := val.([]dispatchjob.JobRow)
	return rows, nil
}

func (a *dispatchStoreAdapter) FindByID(_ context.Context, id string) (*dispatchjob.DispatchJob, error) {
	a.e.mu.RLock()
	defer a.e.mu.RUnlock()
	return a.e.jobs.findByID(id), nil
}

func (a *dispatchStoreAdapter) FindByIDs(_ context.Context, ids []string) ([]dispatchjob.DispatchJob, error) {
	a.e.mu.RLock()
	defer a.e.mu.RUnlock()
	return a.e.jobs.findByIDs(ids), nil
}

func (a *dispatchStoreAdapter) AttemptsByJob(_ context.Context, jobID string) ([]dispatchjob.Attempt, error) {
	a.e.mu.RLock()
	defer a.e.mu.RUnlock()
	return a.e.jobs.attemptsByJob(jobID), nil
}

func (a *dispatchStoreAdapter) ClaimPending(_ context.Context, req msgstore.ClaimRequest) ([]dispatchjob.ClaimedJob, error) {
	a.e.mu.RLock()
	defer a.e.mu.RUnlock()
	return a.e.jobs.claimPending(req, a.e.now()), nil
}

func (a *dispatchStoreAdapter) GroupHolders(_ context.Context, lastByGroup map[string]msgstore.JobPosition) (map[string]msgstore.JobPosition, error) {
	a.e.mu.RLock()
	defer a.e.mu.RUnlock()
	return a.e.jobs.groupHolders(lastByGroup, a.e.now()), nil
}

func (a *dispatchStoreAdapter) GroupHeldBefore(_ context.Context, group string, pos msgstore.JobPosition) (bool, error) {
	a.e.mu.RLock()
	defer a.e.mu.RUnlock()
	return a.e.jobs.groupHeldBefore(group, pos, a.e.now()), nil
}

func (a *dispatchStoreAdapter) PendingBacklog(_ context.Context) (int64, time.Duration, error) {
	a.e.mu.RLock()
	defer a.e.mu.RUnlock()
	c, age := a.e.jobs.pendingBacklog(a.e.now())
	return c, age, nil
}

// LiveAndHoldingJobs implements msgstore.LiveJobsExporter for cutover export.
func (a *dispatchStoreAdapter) LiveAndHoldingJobs(_ context.Context) ([]dispatchjob.DispatchJob, error) {
	a.e.mu.RLock()
	defer a.e.mu.RUnlock()
	return a.e.jobs.liveAndHoldingJobs(), nil
}

func (a *dispatchStoreAdapter) runTransition(
	ctx context.Context,
	keys submitKeys,
	build func(now time.Time) *transitionRecord,
) ([]string, error) {
	val, err := a.e.submit(ctx, keys, func(now time.Time) ([]msgstore.Frame, func(uint64, *msgstore.ProjectionBatch) any, error) {
		rec := build(now)
		if rec == nil || len(rec.IDs) == 0 {
			return nil, func(uint64, *msgstore.ProjectionBatch) any { return []string(nil) }, nil
		}
		frame := msgstore.Frame{
			Type: msgstore.FrameJobTransition,
			Body: encodeTransitionRecord(rec),
		}
		return []msgstore.Frame{frame}, func(lsn uint64, pb *msgstore.ProjectionBatch) any {
			moved := a.e.jobs.applyTransition(rec, lsn)
			if pb != nil {
				for _, id := range moved {
					if j := a.e.jobs.findByID(id); j != nil {
						pb.Jobs = append(pb.Jobs, *j)
					}
					if rec.Attempt != nil {
						pb.Attempts = append(pb.Attempts, msgstore.JobAttempt{JobID: id, Attempt: cloneAttempt(*rec.Attempt)})
					}
				}
				if rec.Intent != nil && len(moved) > 0 {
					pb.AuditIntents = append(pb.AuditIntents, *rec.Intent)
				}
			}
			return moved
		}, nil
	})
	if err != nil {
		return nil, err
	}
	ids, _ := val.([]string)
	return ids, nil
}

func (a *dispatchStoreAdapter) runSingleTransition(
	ctx context.Context,
	op transitionOp,
	id string,
	createdAt time.Time,
	claimedBefore time.Time,
	fill func(rec *transitionRecord),
) (bool, error) {
	ids, err := a.runTransition(ctx, submitKeys{jobIDs: []string{id}}, func(now time.Time) *transitionRecord {
		if !a.e.jobs.matchSingleGuard(op, id, createdAt, claimedBefore) {
			return nil
		}
		rec := &transitionRecord{
			Op:  op,
			At:  now,
			IDs: []string{id},
		}
		if fill != nil {
			fill(rec)
		}
		return rec
	})
	if err != nil {
		return false, err
	}
	return len(ids) == 1, nil
}

func (a *dispatchStoreAdapter) MarkQueued(ctx context.Context, claims []msgstore.ClaimVersion) (int64, error) {
	if len(claims) == 0 {
		return 0, nil
	}
	claimIDs := make([]string, len(claims))
	for i := range claims {
		claimIDs[i] = claims[i].ID
	}
	ids, err := a.runTransition(ctx, submitKeys{jobIDs: claimIDs}, func(now time.Time) *transitionRecord {
		matched := a.e.jobs.filterMarkQueued(claims)
		if len(matched) == 0 {
			return nil
		}
		return &transitionRecord{Op: opMarkQueued, At: now, IDs: matched}
	})
	return int64(len(ids)), err
}

func (a *dispatchStoreAdapter) ClaimForDelivery(ctx context.Context, id string, createdAt time.Time) (bool, error) {
	return a.runSingleTransition(ctx, opClaimForDelivery, id, createdAt, time.Time{}, nil)
}

func (a *dispatchStoreAdapter) ReclaimStaleDelivery(ctx context.Context, id string, createdAt, claimedBefore time.Time) (bool, error) {
	return a.runSingleTransition(ctx, opReclaimStale, id, createdAt, claimedBefore, nil)
}

func (a *dispatchStoreAdapter) Complete(ctx context.Context, id string, createdAt time.Time, durationMillis int64, attempt *dispatchjob.Attempt) (bool, error) {
	return a.runSingleTransition(ctx, opComplete, id, createdAt, time.Time{}, func(rec *transitionRecord) {
		rec.DurationMillis = durationMillis
		rec.Attempt = attempt
	})
}

func (a *dispatchStoreAdapter) Fail(ctx context.Context, id string, createdAt time.Time, lastError *string, durationMillis int64, attempt *dispatchjob.Attempt) (bool, error) {
	return a.runSingleTransition(ctx, opFail, id, createdAt, time.Time{}, func(rec *transitionRecord) {
		rec.LastError = cloneStrPtr(lastError)
		rec.DurationMillis = durationMillis
		rec.Attempt = attempt
	})
}

func (a *dispatchStoreAdapter) FailUndelivered(ctx context.Context, id string, createdAt time.Time, reason string) (bool, error) {
	return a.runSingleTransition(ctx, opFailUndelivered, id, createdAt, time.Time{}, func(rec *transitionRecord) {
		r := reason
		rec.LastError = &r
	})
}

func (a *dispatchStoreAdapter) Expire(ctx context.Context, id string, createdAt time.Time, reason string) (bool, error) {
	return a.runSingleTransition(ctx, opExpire, id, createdAt, time.Time{}, func(rec *transitionRecord) {
		r := reason
		rec.LastError = &r
	})
}

func (a *dispatchStoreAdapter) AwaitNotBefore(ctx context.Context, id string, createdAt time.Time) (bool, error) {
	return a.runSingleTransition(ctx, opAwaitNotBefore, id, createdAt, time.Time{}, nil)
}

func (a *dispatchStoreAdapter) Retry(ctx context.Context, id string, createdAt, scheduledFor time.Time, lastError *string, attempt *dispatchjob.Attempt) (bool, error) {
	return a.runSingleTransition(ctx, opRetry, id, createdAt, time.Time{}, func(rec *transitionRecord) {
		sf := normTime(scheduledFor)
		rec.ScheduledFor = &sf
		rec.LastError = cloneStrPtr(lastError)
		rec.Attempt = attempt
	})
}

func (a *dispatchStoreAdapter) Defer(ctx context.Context, id string, createdAt, scheduledFor time.Time, attempt *dispatchjob.Attempt) (bool, error) {
	return a.runSingleTransition(ctx, opDefer, id, createdAt, time.Time{}, func(rec *transitionRecord) {
		sf := normTime(scheduledFor)
		rec.ScheduledFor = &sf
		rec.Attempt = attempt
	})
}

func (a *dispatchStoreAdapter) Hold(ctx context.Context, id string, createdAt, scheduledFor time.Time) (bool, error) {
	return a.runSingleTransition(ctx, opHold, id, createdAt, time.Time{}, func(rec *transitionRecord) {
		sf := normTime(scheduledFor)
		rec.ScheduledFor = &sf
	})
}

func (a *dispatchStoreAdapter) RecoverStaleQueued(ctx context.Context, cutoff time.Time) (int64, error) {
	ids, err := a.runTransition(ctx, submitKeys{conflictAll: true}, func(now time.Time) *transitionRecord {
		matched := a.e.jobs.filterStaleQueued(cutoff)
		if len(matched) == 0 {
			return nil
		}
		return &transitionRecord{Op: opRecoverStaleQueued, At: now, IDs: matched}
	})
	return int64(len(ids)), err
}

func (a *dispatchStoreAdapter) RecoverStaleProcessing(ctx context.Context, cutoff time.Time) (int64, error) {
	reason := dispatchjob.StaleProcessingReason
	ids, err := a.runTransition(ctx, submitKeys{conflictAll: true}, func(now time.Time) *transitionRecord {
		matched := a.e.jobs.filterStaleProcessing(cutoff)
		if len(matched) == 0 {
			return nil
		}
		return &transitionRecord{Op: opRecoverStaleProcessing, At: now, IDs: matched, LastError: &reason}
	})
	return int64(len(ids)), err
}

func (a *dispatchStoreAdapter) SettleAcked(ctx context.Context, ids []string, reason string) ([]string, error) {
	if len(ids) == 0 {
		return nil, nil
	}
	r := reason
	return a.runTransition(ctx, submitKeys{jobIDs: ids}, func(now time.Time) *transitionRecord {
		matched := a.e.jobs.filterSettleAcked(ids)
		if len(matched) == 0 {
			return nil
		}
		return &transitionRecord{Op: opSettleAcked, At: now, IDs: matched, LastError: &r}
	})
}

func (a *dispatchStoreAdapter) SweepStranded(ctx context.Context, liveBefore time.Time, reason string) ([]string, error) {
	r := reason
	return a.runTransition(ctx, submitKeys{conflictAll: true}, func(now time.Time) *transitionRecord {
		matched := a.e.jobs.filterStranded(liveBefore)
		if len(matched) == 0 {
			return nil
		}
		return &transitionRecord{Op: opSweepStranded, At: now, IDs: matched, LastError: &r}
	})
}

func withJobEntityID(in *msgstore.OperatorAuditIntent, jobID string) *msgstore.OperatorAuditIntent {
	if in == nil || in.EntityID != "" || in.JobID != "" {
		return in
	}
	cp := *in
	cp.EntityID = jobID
	return &cp
}

func advanceAtomicMax(dst *atomic.Uint64, v uint64) {
	for {
		cur := dst.Load()
		if v <= cur || dst.CompareAndSwap(cur, v) {
			return
		}
	}
}

func (a *dispatchStoreAdapter) Requeue(ctx context.Context, id string, createdAt time.Time, intent *msgstore.OperatorAuditIntent) (bool, error) {
	intent = withJobEntityID(intent, id)
	return a.runSingleTransition(ctx, opRequeue, id, createdAt, time.Time{}, func(rec *transitionRecord) {
		rec.Intent = intent
	})
}

func (a *dispatchStoreAdapter) RequeueInFlight(ctx context.Context, id string, createdAt time.Time, intent *msgstore.OperatorAuditIntent) (bool, error) {
	intent = withJobEntityID(intent, id)
	return a.runSingleTransition(ctx, opRequeueInFlight, id, createdAt, time.Time{}, func(rec *transitionRecord) {
		rec.Intent = intent
	})
}

func (a *dispatchStoreAdapter) Redrive(ctx context.Context, job dispatchjob.DispatchJob, intent *msgstore.OperatorAuditIntent) (bool, error) {
	intent = withJobEntityID(intent, job.ID)
	ids, err := a.runTransition(ctx, submitKeys{jobIDs: []string{job.ID}}, func(now time.Time) *transitionRecord {
		existing := a.e.jobs.matchKey(job.ID, job.CreatedAt)
		if existing != nil {
			if existing.Status != "COMPLETED" {
				return nil
			}
			return &transitionRecord{Op: opRedrive, At: now, IDs: []string{job.ID}, Intent: intent}
		}
		// Re-hydrate an evicted COMPLETED job back into the live state machine.
		if job.Status != "COMPLETED" {
			return nil
		}
		cp := cloneJob(&job)
		cp.CreatedAt = normTime(cp.CreatedAt)
		cp.UpdatedAt = normTime(cp.UpdatedAt)
		return &transitionRecord{Op: opRedrive, At: now, IDs: []string{job.ID}, Intent: intent, RehydrateJob: &cp}
	})
	if err != nil {
		return false, err
	}
	return len(ids) == 1, nil
}

func (a *dispatchStoreAdapter) OperatorCancel(ctx context.Context, id string, createdAt time.Time, intent *msgstore.OperatorAuditIntent) (bool, error) {
	intent = withJobEntityID(intent, id)
	return a.runSingleTransition(ctx, opOperatorCancel, id, createdAt, time.Time{}, func(rec *transitionRecord) {
		rec.Intent = intent
	})
}

func (a *dispatchStoreAdapter) OperatorComplete(ctx context.Context, id string, createdAt time.Time, intent *msgstore.OperatorAuditIntent) (bool, error) {
	intent = withJobEntityID(intent, id)
	return a.runSingleTransition(ctx, opOperatorComplete, id, createdAt, time.Time{}, func(rec *transitionRecord) {
		rec.Intent = intent
	})
}

func (a *dispatchStoreAdapter) EditPayload(ctx context.Context, id string, createdAt time.Time, edit msgstore.PayloadEdit, intent *msgstore.OperatorAuditIntent) (bool, error) {
	intent = withJobEntityID(intent, id)
	val, err := a.e.submit(ctx, submitKeys{jobIDs: []string{id}}, func(now time.Time) ([]msgstore.Frame, func(uint64, *msgstore.ProjectionBatch) any, error) {
		j := a.e.jobs.matchKey(id, createdAt)
		if j == nil || !isEditableStatus(j.Status) {
			return nil, func(uint64, *msgstore.ProjectionBatch) any { return false }, nil
		}
		rec := &editPayloadRecord{
			ID:     id,
			At:     now,
			Edit:   edit,
			Intent: intent,
		}
		frame := msgstore.Frame{
			Type: msgstore.FrameJobEdit,
			Body: encodeEditPayloadRecord(rec),
		}
		return []msgstore.Frame{frame}, func(lsn uint64, pb *msgstore.ProjectionBatch) any {
			ok := a.e.jobs.applyEditPayload(rec, lsn)
			if ok && pb != nil {
				if updated := a.e.jobs.findByID(id); updated != nil {
					pb.Jobs = append(pb.Jobs, *updated)
				}
				if intent != nil {
					pb.AuditIntents = append(pb.AuditIntents, *intent)
				}
			}
			return ok
		}, nil
	})
	if err != nil {
		return false, err
	}
	ok, _ := val.(bool)
	return ok, nil
}

func (a *dispatchStoreAdapter) Health(ctx context.Context) msgstore.StoreHealth {
	return a.e.Health(ctx)
}
func (a *dispatchStoreAdapter) Close() error { return a.e.Close() }
