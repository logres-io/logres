package engine

import (
	"context"
	"log/slog"
	"sync"
	"sync/atomic"
	"time"

	"github.com/logres-io/logres/internal/msgstore"
	"github.com/logres-io/logres/internal/platform/dispatchjob"
)

const (
	defaultProjectorMaxItems  = 1000
	projectorMaxBufferedItems = 65536
)

// Projector buffers committed WAL batches from an Engine over cfg.ProjectionFlush
// (coalescing intermediate job state transitions) and flushes them in bulk to
// a msgstore.ProjectionSink. On Start, it replays any unprojected WAL frames
// strictly after sink.LastProjectedLSN so crashes never drop read-model rows
// or D3 OperatorAuditIntents.
type Projector struct {
	engine      *Engine
	sink        msgstore.ProjectionSink
	flushWindow time.Duration
	maxItems    int
	// Signalled non-blockingly by Observer; never closed.
	wakeCh       chan struct{}
	committedLSN atomic.Uint64
	projectedLSN atomic.Uint64

	mu         sync.Mutex
	buf        msgstore.ProjectionBatch
	bufJobs    map[string]int
	overflowed bool
}

// NewProjector wires a coalescing projector from eng to sink.
func NewProjector(eng *Engine, sink msgstore.ProjectionSink, flushWindow time.Duration) *Projector {
	if flushWindow <= 0 {
		flushWindow = msgstore.DefaultProjectionFlushWindow
	}
	p := &Projector{
		engine:      eng,
		sink:        sink,
		flushWindow: flushWindow,
		maxItems:    defaultProjectorMaxItems,
		wakeCh:      make(chan struct{}, 1),
		bufJobs:     make(map[string]int),
	}
	if eng != nil {
		eng.RegisterRetentionFloor(p.ProjectedLSN)
	}
	return p
}

// Observer returns a non-blocking CommitObserver suitable for passing to
// engine.WithCommitObserver. It never blocks Engine.runLoop; if the sink falls
// far behind and the in-memory coalescing buffer hits projectorMaxBufferedItems,
// Projector switches seamlessly to WAL replay from ProjectedLSN (pinned by its
// retention floor).
func (p *Projector) Observer() CommitObserver {
	return func(batch msgstore.ProjectionBatch) {
		advanceAtomicMax(&p.committedLSN, batch.LSN)
		n, wake := p.recordLiveBatch(batch)
		if wake || n >= p.maxItems {
			p.signalWake()
		}
	}
}

func (p *Projector) signalWake() {
	select {
	case p.wakeCh <- struct{}{}:
	default:
	}
}

// ProjectedLSN returns the latest WAL LSN durably acknowledged by the sink.
func (p *Projector) ProjectedLSN() uint64 {
	return p.projectedLSN.Load()
}

// CatchUp replays any durable WAL frames with LSN > sink.LastProjectedLSN and
// applies them to sink before live tailing begins.
func (p *Projector) CatchUp(ctx context.Context) error {
	lastLSN, err := p.sink.LastProjectedLSN(ctx)
	if err != nil {
		return err
	}
	advanceAtomicMax(&p.projectedLSN, lastLSN)
	return p.replayFrom(ctx, p.projectedLSN.Load())
}

func (p *Projector) replayFrom(ctx context.Context, afterLSN uint64) error {
	var batch msgstore.ProjectionBatch
	jobIdx := make(map[string]int)

	flush := func() error {
		if batch.LSN == 0 {
			return nil
		}
		if err := p.sink.Apply(ctx, batch); err != nil {
			return err
		}
		advanceAtomicMax(&p.projectedLSN, batch.LSN)
		batch = msgstore.ProjectionBatch{}
		clear(jobIdx)
		return nil
	}

	err := p.engine.wal.Replay(ctx, afterLSN, func(lsn uint64, f msgstore.Frame) error {
		if err := p.accumulateFrame(lsn, f, &batch, jobIdx); err != nil {
			return err
		}
		if len(batch.Events)+len(batch.Jobs)+len(batch.Attempts) >= p.maxItems {
			return flush()
		}
		return nil
	})
	if err != nil {
		return err
	}
	if err := flush(); err != nil {
		return err
	}

	p.mu.Lock()
	projected := p.projectedLSN.Load()
	if p.buf.LSN <= projected {
		p.buf = msgstore.ProjectionBatch{}
		clear(p.bufJobs)
	}
	needMore := false
	if p.overflowed {
		if p.committedLSN.Load() <= projected {
			p.overflowed = false
		} else {
			needMore = true
		}
	}
	p.mu.Unlock()

	if needMore {
		p.signalWake()
	}
	return nil
}

func (p *Projector) accumulateFrame(lsn uint64, f msgstore.Frame, dst *msgstore.ProjectionBatch, jobIdx map[string]int) error {
	if lsn > dst.LSN {
		dst.LSN = lsn
	}
	switch f.Type {
	case msgstore.FrameEventBatch:
		evts, err := decodeEventBatchWithFlags(f.Body, f.Flags)
		if err != nil {
			return err
		}
		dst.Events = append(dst.Events, evts...)
	case msgstore.FrameJobCreate:
		jobs, err := decodeJobCreateBatch(f.Body)
		if err != nil {
			return err
		}
		for i := range jobs {
			upsertBufferedJob(dst, jobIdx, jobs[i])
		}
	case msgstore.FrameJobTransition:
		rec, err := decodeTransitionRecord(f.Body)
		if err != nil {
			return err
		}
		p.engine.mu.RLock()
		for _, id := range rec.IDs {
			if j := p.engine.jobs.findByID(id); j != nil {
				upsertBufferedJob(dst, jobIdx, *j)
			}
			if rec.Attempt != nil {
				dst.Attempts = append(dst.Attempts, msgstore.JobAttempt{JobID: id, Attempt: cloneAttempt(*rec.Attempt)})
			}
		}
		p.engine.mu.RUnlock()
		if rec.Intent != nil {
			dst.AuditIntents = append(dst.AuditIntents, *rec.Intent)
		}
	case msgstore.FrameJobEdit:
		rec, err := decodeEditPayloadRecord(f.Body)
		if err != nil {
			return err
		}
		p.engine.mu.RLock()
		if j := p.engine.jobs.findByID(rec.ID); j != nil {
			upsertBufferedJob(dst, jobIdx, *j)
		}
		p.engine.mu.RUnlock()
		if rec.Intent != nil {
			dst.AuditIntents = append(dst.AuditIntents, *rec.Intent)
		}
	case msgstore.FrameAttempt, msgstore.FrameCursorMark:
		// No-op.
	}
	return nil
}

func upsertBufferedJob(dst *msgstore.ProjectionBatch, jobIdx map[string]int, j dispatchjob.DispatchJob) {
	if idx, ok := jobIdx[j.ID]; ok {
		if !j.UpdatedAt.Before(dst.Jobs[idx].UpdatedAt) {
			dst.Jobs[idx] = j
		}
		return
	}
	jobIdx[j.ID] = len(dst.Jobs)
	dst.Jobs = append(dst.Jobs, j)
}

func (p *Projector) bufCountLocked() int {
	return len(p.buf.Events) + len(p.buf.Jobs) + len(p.buf.Attempts) + len(p.buf.AuditIntents)
}

func (p *Projector) recordLiveBatch(in msgstore.ProjectionBatch) (count int, overflowed bool) {
	p.mu.Lock()
	defer p.mu.Unlock()
	if in.LSN <= p.projectedLSN.Load() {
		return p.bufCountLocked(), p.overflowed
	}
	if p.overflowed {
		return 0, true
	}
	incoming := len(in.Events) + len(in.Jobs) + len(in.Attempts) + len(in.AuditIntents)
	if p.bufCountLocked()+incoming > projectorMaxBufferedItems {
		p.overflowed = true
		p.buf = msgstore.ProjectionBatch{}
		clear(p.bufJobs)
		return 0, true
	}
	p.mergeBatchLocked(in)
	return p.bufCountLocked(), false
}

func (p *Projector) mergeBatchLocked(in msgstore.ProjectionBatch) {
	if in.LSN > p.buf.LSN {
		p.buf.LSN = in.LSN
	}
	p.buf.Events = append(p.buf.Events, in.Events...)
	for i := range in.Jobs {
		upsertBufferedJob(&p.buf, p.bufJobs, in.Jobs[i])
	}
	p.buf.Attempts = append(p.buf.Attempts, in.Attempts...)
	p.buf.AuditIntents = append(p.buf.AuditIntents, in.AuditIntents...)
}

func (p *Projector) requeueFailedBatch(failed msgstore.ProjectionBatch) {
	p.mu.Lock()
	defer p.mu.Unlock()
	if p.overflowed || failed.LSN <= p.projectedLSN.Load() {
		return
	}
	failedCount := len(failed.Events) + len(failed.Jobs) + len(failed.Attempts) + len(failed.AuditIntents)
	if p.bufCountLocked()+failedCount > projectorMaxBufferedItems {
		p.overflowed = true
		p.buf = msgstore.ProjectionBatch{}
		clear(p.bufJobs)
		return
	}
	// Preserve order: merge any newer items accumulated during the failed Apply
	// AFTER failed so job UpdatedAt ordering and Event order stay monotonic.
	newer := p.buf
	p.buf = msgstore.ProjectionBatch{}
	clear(p.bufJobs)
	p.mergeBatchLocked(failed)
	if newer.LSN > 0 || len(newer.Events)+len(newer.Jobs)+len(newer.Attempts)+len(newer.AuditIntents) > 0 {
		p.mergeBatchLocked(newer)
	}
}

// FlushNow forces any buffered coalesced updates out to sink synchronously.
func (p *Projector) FlushNow(ctx context.Context) error {
	p.mu.Lock()
	if p.overflowed {
		p.mu.Unlock()
		return p.replayFrom(ctx, p.projectedLSN.Load())
	}
	if p.buf.LSN == 0 && p.bufCountLocked() == 0 {
		p.mu.Unlock()
		return nil
	}
	batch := p.buf
	p.buf = msgstore.ProjectionBatch{}
	clear(p.bufJobs)
	p.mu.Unlock()

	if err := p.sink.Apply(ctx, batch); err != nil {
		// Re-queue on failure so nothing is dropped; next tick retries.
		p.requeueFailedBatch(batch)
		return err
	}
	advanceAtomicMax(&p.projectedLSN, batch.LSN)
	return nil
}

// Run catches up unprojected WAL frames (retrying with backoff until success
// before advancing live cursors), then coalesces and flushes live commits until
// ctx is cancelled, performing one final best-effort flush on shutdown.
func (p *Projector) Run(ctx context.Context) {
	backoff := 250 * time.Millisecond
	for ctx.Err() == nil {
		if err := p.CatchUp(ctx); err != nil {
			if ctx.Err() != nil {
				return
			}
			slog.Warn("msgstore projector: initial catch-up failed; retrying", "err", err, "backoff", backoff)
			timer := time.NewTimer(backoff)
			select {
			case <-ctx.Done(): // shutdown before initial catch-up completed
				timer.Stop()
				return
			case <-timer.C: // retry backoff elapsed
			}
			backoff = min(backoff*2, 5*time.Second)
			continue
		}
		break
	}

	ticker := time.NewTicker(p.flushWindow)
	defer ticker.Stop()

	for {
		select {
		case <-ctx.Done(): // shutdown
			drainCtx, cancel := context.WithTimeout(context.WithoutCancel(ctx), 5*time.Second)
			if err := p.FlushNow(drainCtx); err != nil {
				slog.Warn("msgstore projector: shutdown flush failed", "err", err)
			}
			cancel()
			return
		case <-p.wakeCh: // threshold reached or overflow pending
			if err := p.FlushNow(ctx); err != nil && ctx.Err() == nil {
				slog.Warn("msgstore projector: batch flush failed", "err", err)
			}
		case <-ticker.C: // periodic coalescing flush
			if err := p.FlushNow(ctx); err != nil && ctx.Err() == nil {
				slog.Warn("msgstore projector: periodic flush failed", "err", err)
			}
		}
	}
}
