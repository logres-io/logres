package scheduler

import (
	"context"
	"log/slog"
	"time"

	"github.com/jackc/pgx/v5/pgxpool"

	"github.com/logres-io/logres/internal/platform/dispatchjob"
)

const (
	// releaseInterval is how often the leader looks for parked jobs whose pause is
	// over: with HoldCacheTTL, how long a resume takes to deliver again.
	releaseInterval = 5 * time.Second
	// parkInterval is how often it looks for held jobs to park, which reads the
	// PENDING jobs in front of them.
	parkInterval = 30 * time.Second
	// releaseBatch is the most jobs one transaction releases.
	releaseBatch = 5_000
	// parkStepTimeout is the most time one step may take. The slowest of a
	// 10 million job release took 36 s. A step cut short starts over from the first
	// job, and could be cut short every time.
	parkStepTimeout = 5 * time.Minute
)

// parker, leader only, parks the jobs waiting behind a pause once there are many, and
// releases them when it ends (dispatchjob.Parker). A paused backlog then costs the
// claims of everything else nothing, however large it grows. It decides nothing about
// delivery: the claim filters held jobs with or without it.
type parker struct {
	jobs  *dispatchjob.Parker
	above int
	// IsLeader gates every step: nil = always run. Set by Scheduler.Run.
	IsLeader func() bool
	// lastPark is when it last looked for jobs to park.
	lastPark time.Time
}

func newParker(pool *pgxpool.Pool, above int) *parker {
	return &parker{jobs: dispatchjob.NewParker(pool), above: above}
}

// Run drives the parker until ctx is cancelled.
func (p *parker) Run(ctx context.Context) {
	tick := time.NewTicker(releaseInterval)
	defer tick.Stop()
	for {
		select {
		case <-ctx.Done():
			return
		case <-tick.C:
		}
		p.tick(ctx)
	}
}

func (p *parker) tick(ctx context.Context) {
	if p.IsLeader != nil && !p.IsLeader() {
		return
	}
	p.release(ctx)
	if time.Since(p.lastPark) >= parkInterval {
		p.repeat(ctx, "parked", func(stepCtx context.Context) (int, error) {
			p.release(ctx) // a large backlog takes minutes to park: a resume need not wait for it
			return p.jobs.Park(stepCtx, p.above, p.above)
		})
		p.lastPark = time.Now()
	}
	p.gauge(ctx)
}

func (p *parker) release(ctx context.Context) {
	p.repeat(ctx, "released", func(ctx context.Context) (int, error) { return p.jobs.Release(ctx, releaseBatch) })
}

// repeat runs step until it moves no job. Between two steps it checks that this is
// still the leader.
func (p *parker) repeat(ctx context.Context, what string, step func(context.Context) (int, error)) {
	total := 0
	for ctx.Err() == nil && (p.IsLeader == nil || p.IsLeader()) {
		stepCtx, cancel := context.WithTimeout(ctx, parkStepTimeout)
		n, err := step(stepCtx)
		cancel()
		if err != nil {
			if ctx.Err() == nil {
				slog.Warn("dispatch scheduler: held jobs not "+what, "err", err)
			}
			break
		}
		if n == 0 {
			break
		}
		total += n
	}
	if total > 0 {
		slog.Info("dispatch scheduler: held jobs "+what, "jobs", total)
	}
}

func (p *parker) gauge(ctx context.Context) {
	ctx, cancel := context.WithTimeout(ctx, claimTimeout)
	defer cancel()
	if n, err := p.jobs.Parked(ctx); err == nil {
		schedMetrics.parkedJobs.Set(float64(n))
	}
}
