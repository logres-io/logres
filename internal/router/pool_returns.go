package router

import (
	"context"
	"time"

	"github.com/logres-io/logres/internal/common"
)

// Keeping a group in order while it is handed back to Postgres.
//
// Postgres claims nothing of a group behind a member that was RETURNED with a
// delay, but a member that is still CLAIMED does not hold the group back. A
// poll that began before the pool's nacks were written therefore still sees
// the released members as claimed, and can claim a later member of the group.
// By the time that member reaches the pool the group's entry is gone, so it
// would start a new one and be delivered ahead of the members handed back.
//
// So the pool remembers when a hand-back of a group finished, and a member
// whose poll began before that goes back too, behind the rest: from then on
// all of them are returned rows, and the queue's own ordering holds. A member
// whose poll began later is admitted, because its claim saw the nacks.
//
// Only messages with a PolledAt take part. SQS FIFO hands out nothing of a
// group while a member is in flight, and NATS has the hand-back gate
// (pool_handback_gate.go).

// groupReturnKeep is how long after a hand-back finished its record is kept:
// longer than a poll that began before it can take to be routed.
const groupReturnKeep = 5 * time.Minute

// groupReturn is one group's hand-backs. Guarded by Pool.mu.
type groupReturn struct {
	running  int       // hand-backs whose nacks are not all sent
	finished time.Time // when the last one finished
	due      time.Time // when the members handed back are visible again
}

// groupReturns is a pool's record of them. Guarded by Pool.mu.
type groupReturns struct {
	groups    map[string]*groupReturn
	nextSweep time.Time
}

// overlaps reports whether a poll that began at polledAt may have missed a
// hand-back of the group.
func (r *groupReturns) overlaps(group string, polledAt time.Time) bool {
	g := r.groups[group]
	return g != nil && !polledAt.IsZero() && (g.running > 0 || !polledAt.After(g.finished))
}

func (r *groupReturns) sweep(now time.Time) {
	if len(r.groups) == 0 || now.Before(r.nextSweep) {
		return
	}
	for group, g := range r.groups {
		if g.running == 0 && now.Sub(g.finished) > groupReturnKeep {
			delete(r.groups, group)
		}
	}
	r.nextSweep = now.Add(time.Minute)
}

// beginReturn records that members of group are about to be handed back, the
// last of them with delay. It is called before the first nack; the returned
// function must be called, without p.mu held, after the last one.
func (p *Pool) beginReturn(group string, delay *uint32) func() {
	p.mu.Lock()
	defer p.mu.Unlock()
	return p.beginReturnLocked(group, delay)
}

// beginReturnLocked is beginReturn for a caller that holds p.mu.
func (p *Pool) beginReturnLocked(group string, delay *uint32) func() {
	now := p.clock()
	p.returns.sweep(now)
	if p.returns.groups == nil {
		p.returns.groups = make(map[string]*groupReturn)
	}
	g := p.returns.groups[group]
	if g == nil {
		g = &groupReturn{}
		p.returns.groups[group] = g
	}
	g.running++
	if delay != nil {
		if due := now.Add(time.Duration(*delay) * time.Second); due.After(g.due) {
			g.due = due
		}
	}
	return func() {
		p.mu.Lock()
		g.running--
		g.finished = p.clock()
		p.mu.Unlock()
	}
}

// returnBehindGroup hands back members that were polled while their group was
// being handed back. It is itself such a hand-back: a poll running now may
// claim what comes after them.
func (p *Pool) returnBehindGroup(ctx context.Context, group string, msgs []common.QueuedMessage) {
	now := p.clock()
	delay := siblingNackDelay(nil)
	p.mu.Lock()
	if g := p.returns.groups[group]; g != nil {
		if left := wholeSeconds(g.due.Sub(now)); left > 0 {
			delay = siblingNackDelay(new(uint32(left / time.Second))) //nolint:gosec // G115: a delay in seconds, far below 2^32
		}
	}
	done := p.beginReturnLocked(group, delay)
	p.mu.Unlock()
	defer done()

	p.events.reject(RejectReleased, len(msgs))
	for _, m := range msgs {
		p.nackMsg(ctx, m, delay, "its group was handed back while it was polled")
	}
}
