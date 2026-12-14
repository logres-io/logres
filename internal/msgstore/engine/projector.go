package engine

import (
	"context"
	"log/slog"
	"sync"
	"sync/atomic"
	"time"

	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore"
	"github.com/flowcatalyst/flowcatalyst-go/internal/platform/dispatchjob"
)

const (
	defaultProjectorMaxItems = 1000
	projectorQueueCapacity   = 1024
)

// Projector buffers committed WAL batches from an Engine over cfg.ProjectionFlush
// (coalescing intermediate job state transitions) and flushes them in bulk to
// a msgstore.ProjectionSink. On Start, it replays any unprojected WAL frames
// strictly after sink.LastProjectedLSN so crashes never drop read-model rows
// or D3 OperatorAuditIntents.
type Projector struct {
	engine       *Engine
	sink         msgstore.ProjectionSink
	flushWindow  time.Duration
	maxItems     int
	inCh         chan msgstore.ProjectionBatch
	projectedLSN atomic.Uint64
	mu           sync.Mutex
	buf          msgstore.ProjectionBatch
	bufJobs      map[string]int
}

// NewProjector wires a coalescing projector from eng to sink.
func NewProjector(eng *Engine, sink msgstore.ProjectionSink, flushWindow time.Duration) *Projector {
	if flushWindow <= 0 {
		flushWindow = msgstore.DefaultProjectionFlushWindow
	}
	return &Projector{
		engine:      eng,
		sink:        sink,
		flushWindow: flushWindow,
		maxItems:    defaultProjectorMaxItems,
		inCh:        make(chan msgstore.ProjectionBatch, projectorQueueCapacity),
		bufJobs:     make(map[string]int),
	}
}

// Observer returns a CommitObserver suitable for passing to engine.WithCommitObserver.
func (p *Projector) Observer() CommitObserver {
	return func(batch msgstore.ProjectionBatch) {
		select {
		case p.inCh <- batch:
		default:
			// Backpressure: if channel is full, block briefly rather than drop
			// (catches up on next flush).
			p.inCh <- batch
		}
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
	p.projectedLSN.Store(lastLSN)

	var batch msgstore.ProjectionBatch
	jobIdx := make(map[string]int)

	flush := func() error {
		if batch.LSN == 0 {
			return nil
		}
		if err := p.sink.Apply(ctx, batch); err != nil {
			return err
		}
		p.projectedLSN.Store(batch.LSN)
		batch = msgstore.ProjectionBatch{}
		clear(jobIdx)
		return nil
	}

	err = p.engine.wal.Replay(ctx, lastLSN, func(lsn uint64, f msgstore.Frame) error {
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
	return flush()
}

func (p *Projector) accumulateFrame(lsn uint64, f msgstore.Frame, dst *msgstore.ProjectionBatch, jobIdx map[string]int) error {
	if lsn > dst.LSN {
		dst.LSN = lsn
	}
	switch f.Type {
	case msgstore.FrameEventBatch:
		evts, err := decodeEventBatch(f.Body)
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

func (p *Projector) appendLiveBatch(in msgstore.ProjectionBatch) int {
	p.mu.Lock()
	defer p.mu.Unlock()
	if in.LSN <= p.projectedLSN.Load() {
		return len(p.buf.Events) + len(p.buf.Jobs) + len(p.buf.Attempts) + len(p.buf.AuditIntents)
	}
	if in.LSN > p.buf.LSN {
		p.buf.LSN = in.LSN
	}
	p.buf.Events = append(p.buf.Events, in.Events...)
	for i := range in.Jobs {
		upsertBufferedJob(&p.buf, p.bufJobs, in.Jobs[i])
	}
	p.buf.Attempts = append(p.buf.Attempts, in.Attempts...)
	p.buf.AuditIntents = append(p.buf.AuditIntents, in.AuditIntents...)
	return len(p.buf.Events) + len(p.buf.Jobs) + len(p.buf.Attempts) + len(p.buf.AuditIntents)
}

// FlushNow forces any buffered coalesced updates out to sink synchronously.
func (p *Projector) FlushNow(ctx context.Context) error {
	// Drain any already-queued live batches first.
	for {
		select {
		case b := <-p.inCh:
			p.appendLiveBatch(b)
		default:
			goto flush
		}
	}
flush:
	p.mu.Lock()
	if p.buf.LSN == 0 && len(p.buf.Events) == 0 && len(p.buf.Jobs) == 0 && len(p.buf.Attempts) == 0 && len(p.buf.AuditIntents) == 0 {
		p.mu.Unlock()
		return nil
	}
	batch := p.buf
	p.buf = msgstore.ProjectionBatch{}
	clear(p.bufJobs)
	p.mu.Unlock()

	if err := p.sink.Apply(ctx, batch); err != nil {
		// Re-queue on failure so nothing is dropped; next tick retries.
		p.appendLiveBatch(batch)
		return err
	}
	if batch.LSN > p.projectedLSN.Load() {
		p.projectedLSN.Store(batch.LSN)
	}
	return nil
}

// Run catches up unprojected WAL frames, then coalesces and flushes live
// commits until ctx is cancelled, performing one final best-effort flush on
// shutdown.
func (p *Projector) Run(ctx context.Context) {
	if err := p.CatchUp(ctx); err != nil {
		if ctx.Err() == nil {
			slog.Warn("msgstore projector: initial catch-up failed", "err", err)
		}
	}

	ticker := time.NewTicker(p.flushWindow)
	defer ticker.Stop()

	for {
		select {
		case <-ctx.Done():
			drainCtx, cancel := context.WithTimeout(context.WithoutCancel(ctx), 5*time.Second)
			if err := p.FlushNow(drainCtx); err != nil {
				slog.Warn("msgstore projector: shutdown flush failed", "err", err)
			}
			cancel()
			return
		case b := <-p.inCh:
			if n := p.appendLiveBatch(b); n >= p.maxItems {
				if err := p.FlushNow(ctx); err != nil && ctx.Err() == nil {
					slog.Warn("msgstore projector: batch flush failed", "err", err)
				}
			}
		case <-ticker.C:
			if err := p.FlushNow(ctx); err != nil && ctx.Err() == nil {
				slog.Warn("msgstore projector: periodic flush failed", "err", err)
			}
		}
	}
}
