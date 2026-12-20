package usecaseop

import (
	"context"
	"testing"
	"time"

	"github.com/logres-io/go-sdk/outbox"
	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/go-sdk/usecasepgx"
)

type testEvent struct{}

func (testEvent) EventID() string             { return "0ABCDEFGHJKMN" }
func (testEvent) EventType() string           { return "shop:catalog:thing:saved" }
func (testEvent) SpecVersion() string         { return "1.0" }
func (testEvent) Source() string              { return "shop:catalog" }
func (testEvent) Subject() string             { return "catalog.thing.1" }
func (testEvent) Time() time.Time             { return time.Unix(0, 0) }
func (testEvent) PrincipalID() string         { return "" }
func (testEvent) CorrelationID() string       { return "" }
func (testEvent) CausationID() string         { return "" }
func (testEvent) ExecutionID() string         { return "" }
func (testEvent) MessageGroup() string        { return "" }
func (testEvent) ToDataJSON() ([]byte, error) { return []byte(`{}`), nil }

func jobIDs(p Plan[testEvent]) []string {
	var out []string
	for _, j := range p.(plan[testEvent]).allJobs() {
		out = append(out, j.ID)
	}
	return out
}

// Dispatch returns a new plan: the plan it is called on keeps its jobs, and
// two plans grown from one never share (or overwrite) each other's jobs.
func TestDispatchDoesNotChangeThePlanItIsCalledOn(t *testing.T) {
	job := func(id string) outbox.DispatchJob {
		return outbox.NewDispatchJob("shop:x", "https://a.example.com").WithID(id)
	}
	base := Emit(testEvent{})
	one := base.Dispatch(job("a"))
	left := one.Dispatch(job("b"))
	right := one.Dispatch(job("c"), job("d"))

	for name, c := range map[string]struct {
		got  []string
		want []string
	}{
		"base": {jobIDs(base), nil}, "one": {jobIDs(one), []string{"a"}},
		"left": {jobIDs(left), []string{"a", "b"}}, "right": {jobIDs(right), []string{"a", "c", "d"}},
	} {
		if len(c.got) != len(c.want) {
			t.Fatalf("%s: %v, want %v", name, c.got, c.want)
		}
		for i := range c.got {
			if c.got[i] != c.want[i] {
				t.Fatalf("%s: %v, want %v", name, c.got, c.want)
			}
		}
	}
}

type secondTestEvent struct{ id string }

func (e secondTestEvent) EventID() string           { return e.id }
func (secondTestEvent) EventType() string           { return "shop:catalog:second:saved" }
func (secondTestEvent) SpecVersion() string         { return "1.0" }
func (secondTestEvent) Source() string              { return "shop:catalog" }
func (secondTestEvent) Subject() string             { return "catalog.second.1" }
func (secondTestEvent) Time() time.Time             { return time.Unix(0, 0) }
func (secondTestEvent) PrincipalID() string         { return "" }
func (secondTestEvent) CorrelationID() string       { return "" }
func (secondTestEvent) CausationID() string         { return "" }
func (secondTestEvent) ExecutionID() string         { return "" }
func (secondTestEvent) MessageGroup() string        { return "" }
func (secondTestEvent) ToDataJSON() ([]byte, error) { return []byte(`{}`), nil }

func TestPlanMergeAndPlanOf(t *testing.T) {
	job := func(id string) outbox.DispatchJob {
		return outbox.NewDispatchJob("shop:x", "https://a.example.com").WithID(id)
	}
	p1 := Emit(testEvent{}).Dispatch(job("j1"))
	p2 := Emit(secondTestEvent{id: "ev2"}).Dispatch(job("j2"))
	merged := p1.Merge(p2, nil)

	if merged.Event().EventID() != "0ABCDEFGHJKMN" {
		t.Fatalf("merged.Event() = %q, want 0ABCDEFGHJKMN", merged.Event().EventID())
	}
	mp := merged.(plan[testEvent])
	if len(mp.steps) != 2 {
		t.Fatalf("merged steps = %d, want 2", len(mp.steps))
	}
	if len(mp.steps[0].jobs) != 1 || mp.steps[0].jobs[0].ID != "j1" {
		t.Fatalf("step 0 jobs = %v, want [j1]", mp.steps[0].jobs)
	}
	if len(mp.steps[1].jobs) != 1 || mp.steps[1].jobs[0].ID != "j2" {
		t.Fatalf("step 1 jobs = %v, want [j2]", mp.steps[1].jobs)
	}
	if got := jobIDs(merged); len(got) != 2 || got[0] != "j1" || got[1] != "j2" {
		t.Fatalf("merged jobs = %v, want [j1 j2]", got)
	}
	// Original plans are untouched, even after calling Dispatch on merged
	mergedPlus := merged.Dispatch(job("j3"))
	mpPlus := mergedPlus.(plan[testEvent])
	if len(mpPlus.steps[1].jobs) != 2 || mpPlus.steps[1].jobs[1].ID != "j3" {
		t.Fatalf("merged.Dispatch(j3) step 1 jobs = %v, want [j2 j3]", mpPlus.steps[1].jobs)
	}
	if len(mp.steps[1].jobs) != 1 {
		t.Fatalf("merged was mutated by Dispatch: %v", mp.steps[1].jobs)
	}
	if len(p1.(plan[testEvent]).steps) != 1 || len(jobIDs(p1)) != 1 {
		t.Fatalf("p1 was mutated: steps=%d jobs=%v", len(p1.(plan[testEvent]).steps), jobIDs(p1))
	}
	if len(p2.(plan[secondTestEvent]).steps[0].jobs) != 1 {
		t.Fatalf("p2 was mutated: jobs=%v", p2.(plan[secondTestEvent]).steps[0].jobs)
	}

	// PlanOf runs Validate + Execute (skips standalone Authorize for least-privilege composite ops)
	op := Operation[string, secondTestEvent]{
		Name: "sub-op",
		Validate: func(_ context.Context, cmd string) error {
			if cmd == "" {
				return usecase.Validation("EMPTY", "empty")
			}
			return nil
		},
		Authorize: func(_ context.Context, _ string) error {
			return usecase.Authorization("DENIED", "standalone denied")
		},
		Execute: func(_ context.Context, cmd string, _ usecase.ExecutionContext) (Plan[secondTestEvent], error) {
			return Emit(secondTestEvent{id: cmd}), nil
		},
	}

	planned, err := PlanOf(t.Context(), op, "ok-id", usecase.ExecutionContext{})
	if err != nil {
		t.Fatalf("PlanOf failed: %v", err)
	}
	if planned.Event().EventID() != "ok-id" {
		t.Fatalf("planned event = %q, want ok-id", planned.Event().EventID())
	}

	if _, err := PlanOf(t.Context(), op, "", usecase.ExecutionContext{}); err == nil {
		t.Fatalf("expected validation error from PlanOf")
	}

	// PlanAuthorizedOf enforces standalone Authorize
	if _, err := PlanAuthorizedOf(t.Context(), op, "ok-id", usecase.ExecutionContext{}); err == nil {
		t.Fatalf("expected authorization error from PlanAuthorizedOf")
	}

	// PlanOf fails closed when Authorize is nil (USECASE_MISCONFIGURED)
	misconfigured := Operation[string, secondTestEvent]{
		Name: "missing-authz",
		Execute: func(_ context.Context, cmd string, _ usecase.ExecutionContext) (Plan[secondTestEvent], error) {
			t.Fatal("Execute must not run when Authorize is nil in PlanOf")
			return Emit(secondTestEvent{id: cmd}), nil
		},
	}
	_, err = PlanOf(t.Context(), misconfigured, "ok-id", usecase.ExecutionContext{})
	if ue := usecase.AsError(err); ue == nil || ue.Code != "USECASE_MISCONFIGURED" {
		t.Fatalf("PlanOf with nil Authorize: got %v, want USECASE_MISCONFIGURED", err)
	}
}

type stubEventOnlySink struct{}

func (stubEventOnlySink) WriteEvent(context.Context, *usecasepgx.DbTx, usecase.DomainEvent) error {
	return nil
}

func (stubEventOnlySink) WriteAudit(context.Context, *usecasepgx.DbTx, usecase.DomainEvent, any) error {
	return nil
}

type stubDispatchSink struct{ stubEventOnlySink }

func (stubDispatchSink) WriteDispatchJobs(context.Context, *usecasepgx.DbTx, []outbox.DispatchJob) error {
	return nil
}

// TestPlanApplyPreValidatesJobsBeforeOpeningTransaction passes a UnitOfWork with
// a nil pgxpool.Pool: if apply attempted to open a DB transaction before
// validating jobs or sink support, uow.Pool().Begin would panic with a nil
// pointer dereference.
func TestPlanApplyPreValidatesJobsBeforeOpeningTransaction(t *testing.T) {
	goodJob := outbox.NewDispatchJob("shop:ok", "https://a.example.com")
	badJob := outbox.NewDispatchJob("Shop:bad", "https://a.example.com")

	// 1. Invalid job on merged second step fails before pool.Begin, reporting index=1.
	opInvalid := Operation[string, testEvent]{
		Name:      "invalid-job",
		Authorize: Public[string],
		Execute: func(context.Context, string, usecase.ExecutionContext) (Plan[testEvent], error) {
			p1 := Emit(testEvent{}).Dispatch(goodJob)
			p2 := Emit(secondTestEvent{id: "2"}).Dispatch(badJob)
			return p1.Merge(p2), nil
		},
	}
	_, err := Run(t.Context(), usecasepgx.New(nil, stubDispatchSink{}), opInvalid, "cmd", usecase.ExecutionContext{})
	ue := usecase.AsError(err)
	if ue == nil || ue.Code != "DISPATCH_JOB_INVALID" || ue.Details["index"] != 1 {
		t.Fatalf("got %v (details=%v), want DISPATCH_JOB_INVALID with index=1", err, ue)
	}

	// 2. Sink without DispatchJobSink fails before pool.Begin with DISPATCH_JOB_UNSUPPORTED.
	opUnsupported := Operation[string, testEvent]{
		Name:      "unsupported-sink",
		Authorize: Public[string],
		Execute: func(context.Context, string, usecase.ExecutionContext) (Plan[testEvent], error) {
			return Emit(testEvent{}).Dispatch(goodJob), nil
		},
	}
	_, err = Run(t.Context(), usecasepgx.New(nil, stubEventOnlySink{}), opUnsupported, "cmd", usecase.ExecutionContext{})
	ue = usecase.AsError(err)
	if ue == nil || ue.Code != "DISPATCH_JOB_UNSUPPORTED" {
		t.Fatalf("got %v, want DISPATCH_JOB_UNSUPPORTED", err)
	}
}
