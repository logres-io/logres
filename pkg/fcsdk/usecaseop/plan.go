package usecaseop

import (
	"context"
	"slices"

	"github.com/logres-io/go-sdk/outbox"
	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/go-sdk/usecasepgx"
)

// AnyPlan is any [Plan] regardless of its result event type, so [Plan.Merge] can combine plans
// from multiple operations into one atomic transaction. Only this package implements it.
type AnyPlan interface {
	planSteps() []planStep
}

type scopedStep func(ctx context.Context, s *usecasepgx.TxScopedUnitOfWork, command any, opts ...usecasepgx.CommitOption) error

type planStep struct {
	run  scopedStep
	jobs []outbox.DispatchJob
}

// Plan describes pending changes and the domain events they produce, built
// during an operation's Execute phase but NOT yet committed. [Run] (or
// [ApplyScoped] inside a [TxOperation]) is the only thing that applies a Plan,
// and it does so inside one transaction — writing all aggregate changes, domain
// events, dispatch jobs and audit logs atomically.
//
// Plan is a sealed interface: its apply methods are unexported, so only this
// package can implement it. The only constructors are [Save], [Delete],
// [Emit], [SaveAll], and [Sync], and plans combine via [Plan.Merge]. An
// operation therefore cannot reach the database except by returning a Plan and
// letting Run apply it after Validate and Authorize have run — which is what
// makes "aggregate written ⇒ event + audit written, atomically" hold by
// construction.
type Plan[E usecase.DomainEvent] interface {
	AnyPlan

	// Event returns the plan's primary result event, so a composite command
	// can inspect one operation's planned event before planning the next.
	Event() E

	// Dispatch returns a copy of the plan that also writes these dispatch
	// jobs (framework write-path contract 7a): DISPATCH_JOB outbox rows in
	// the same transaction, after the plan's events and before its audit
	// row, in the order given (calls accumulate). The platform's outbox
	// processor delivers them to POST /api/dispatch-jobs/batch. The plan it
	// is called on is not changed.
	//
	// Run validates every job (outbox.DispatchJob.Validate: the 7a rules,
	// with their texts) before the transaction opens; an invalid job fails
	// the operation as INTERNAL DISPATCH_JOB_INVALID (Message = the rule's
	// text, Details["index"] = the job's position) and nothing is written.
	// Check values that come from the command in Validate, so the caller
	// gets a 400 instead. A job without a correlation id takes the plan's
	// event's (the returned event; a Sync plan's rollup). The job's client is
	// what it names (WithClientCode or WithPlatformClientID); a job naming
	// neither inherits the sink's ClientCode unless that is "_platform"
	// (outbox.DispatchJobRow). Its eventId is set only when the job sets it.
	// The UnitOfWork's sink must implement usecasepgx.DispatchJobSink (outboxpgx.Sink does); otherwise Run fails
	// with INTERNAL DISPATCH_JOB_UNSUPPORTED, again before any write.
	Dispatch(jobs ...outbox.DispatchJob) Plan[E]

	// Merge returns a copy of the plan with all steps and dispatch jobs from
	// others appended in order, so all commit atomically in one transaction
	// returning this plan's primary event. Neither this plan nor any other
	// plan is mutated. Nil entries in others are ignored.
	Merge(others ...AnyPlan) Plan[E]

	// apply performs the planned changes in a single transaction owned by uow
	// and returns the primary committed event. Unexported: this is the seal.
	apply(ctx context.Context, uow *usecasepgx.UnitOfWork, command any) (E, error)

	// applyScoped performs the planned changes on an already-open transaction
	// owned by the caller (e.g. inside a TxOperation). Unexported: this is the seal.
	applyScoped(ctx context.Context, s *usecasepgx.TxScopedUnitOfWork, command any) (E, error)
}

// plan is the only Plan implementation: primary event and ordered scoped steps,
// each carrying the dispatch jobs bound to that step's event.
type plan[E usecase.DomainEvent] struct {
	event E
	steps []planStep
}

func (p plan[E]) Event() E { return p.event }

func (p plan[E]) planSteps() []planStep { return p.steps }

func (p plan[E]) allJobs() []outbox.DispatchJob {
	var out []outbox.DispatchJob
	for _, st := range p.steps {
		out = append(out, st.jobs...)
	}
	return out
}

func (p plan[E]) Dispatch(jobs ...outbox.DispatchJob) Plan[E] {
	if len(jobs) == 0 || len(p.steps) == 0 {
		return p
	}
	steps := slices.Clone(p.steps)
	last := len(steps) - 1
	// Clip so that two Dispatch calls on one plan never share a backing array.
	steps[last].jobs = append(slices.Clip(steps[last].jobs), jobs...)
	p.steps = steps
	return p
}

func (p plan[E]) Merge(others ...AnyPlan) Plan[E] {
	steps := slices.Clip(p.steps)
	for _, o := range others {
		if o == nil {
			continue
		}
		steps = append(steps, o.planSteps()...)
	}
	return plan[E]{event: p.event, steps: steps}
}

func (p plan[E]) validateJobs(sink usecasepgx.Sink) error {
	idx := 0
	for _, st := range p.steps {
		for _, j := range st.jobs {
			if err := j.Validate(); err != nil {
				return usecase.Internal("DISPATCH_JOB_INVALID", err.Error(), nil).
					WithDetails(map[string]any{"index": idx})
			}
			idx++
		}
	}
	if idx > 0 {
		if _, ok := sink.(usecasepgx.DispatchJobSink); !ok {
			return usecase.Internal("DISPATCH_JOB_UNSUPPORTED",
				"the configured sink cannot write dispatch jobs (it does not implement usecasepgx.DispatchJobSink)", nil)
		}
	}
	return nil
}

func (p plan[E]) apply(ctx context.Context, uow *usecasepgx.UnitOfWork, command any) (E, error) {
	var zero E
	var sink usecasepgx.Sink
	if uow != nil {
		sink = uow.Sink()
	}
	if err := p.validateJobs(sink); err != nil {
		return zero, err
	}
	err := usecasepgx.RunErr(ctx, uow, func(s *usecasepgx.TxScopedUnitOfWork) error {
		_, err := p.applyScoped(ctx, s, command)
		return err
	})
	if err != nil {
		return zero, err
	}
	return p.event, nil
}

func (p plan[E]) applyScoped(ctx context.Context, s *usecasepgx.TxScopedUnitOfWork, command any) (E, error) {
	var zero E
	var sink usecasepgx.Sink
	if s != nil {
		sink = s.Sink()
	}
	if err := p.validateJobs(sink); err != nil {
		return zero, err
	}
	for _, step := range p.steps {
		var stepOpts []usecasepgx.CommitOption
		if len(step.jobs) > 0 {
			stepOpts = []usecasepgx.CommitOption{usecasepgx.WithDispatchJobs(step.jobs...)}
		}
		if err := step.run(ctx, s, command, stepOpts...); err != nil {
			return zero, err
		}
	}
	return p.event, nil
}

// Save plans an aggregate upsert with its domain event. Use for create and
// update operations.
func Save[A usecase.HasID, E usecase.DomainEvent](
	agg *A,
	repo usecasepgx.Persist[A],
	event E,
) Plan[E] {
	return plan[E]{
		event: event,
		steps: []planStep{{run: func(ctx context.Context, s *usecasepgx.TxScopedUnitOfWork, command any, opts ...usecasepgx.CommitOption) error {
			_, err := usecase.Into(usecasepgx.CommitScoped(ctx, s, agg, repo, event, command, opts...))
			return err
		}}},
	}
}

// Delete plans an aggregate deletion with its domain event.
func Delete[A usecase.HasID, E usecase.DomainEvent](
	agg *A,
	repo usecasepgx.Persist[A],
	event E,
) Plan[E] {
	return plan[E]{
		event: event,
		steps: []planStep{{run: func(ctx context.Context, s *usecasepgx.TxScopedUnitOfWork, command any, opts ...usecasepgx.CommitOption) error {
			_, err := usecase.Into(usecasepgx.CommitDeleteScoped(ctx, s, agg, repo, event, command, opts...))
			return err
		}}},
	}
}

// Emit plans a domain event with no aggregate change (e.g. UserLoggedIn).
func Emit[E usecase.DomainEvent](event E) Plan[E] {
	return plan[E]{
		event: event,
		steps: []planStep{{run: func(ctx context.Context, s *usecasepgx.TxScopedUnitOfWork, command any, opts ...usecasepgx.CommitOption) error {
			_, err := usecase.Into(usecasepgx.EmitEventScoped(ctx, s, event, command, opts...))
			return err
		}}},
	}
}

// SaveAll plans an upsert of many aggregates of one type with a single
// summary event. For one logical command that touches many rows.
func SaveAll[A usecase.HasID, E usecase.DomainEvent](
	aggs []A,
	repo usecasepgx.Persist[A],
	event E,
) Plan[E] {
	return plan[E]{
		event: event,
		steps: []planStep{{run: func(ctx context.Context, s *usecasepgx.TxScopedUnitOfWork, command any, opts ...usecasepgx.CommitOption) error {
			_, err := usecase.Into(usecasepgx.CommitAllScoped(ctx, s, aggs, repo, event, command, opts...))
			return err
		}}},
	}
}

// Sync plans a batch of per-row saves and deletes plus a rollup event, all
// in one transaction. For sync / bulk-upsert endpoints whose consumers
// project the per-row events. The rollup is the returned event. Dispatch
// jobs are written after the rollup event, before its audit row.
func Sync[A usecase.HasID, RE usecase.DomainEvent](
	repo usecasepgx.Persist[A],
	saves []usecasepgx.SyncSaveItem[A],
	deletes []usecasepgx.SyncDeleteItem[A],
	rollup RE,
) Plan[RE] {
	return plan[RE]{
		event: rollup,
		steps: []planStep{{run: func(ctx context.Context, s *usecasepgx.TxScopedUnitOfWork, command any, opts ...usecasepgx.CommitOption) error {
			_, err := usecase.Into(usecasepgx.CommitSyncScoped(ctx, s, repo, saves, deletes, rollup, command, opts...))
			return err
		}}},
	}
}
