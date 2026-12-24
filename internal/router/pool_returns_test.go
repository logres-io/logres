package router

import (
	"context"
	"fmt"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/queue"
)

func polledMsg(id string, at time.Time) common.QueuedMessage {
	m := releaseMsg(id, "g", common.DispatchNextOnError)
	m.PolledAt = at
	return m
}

func (m *cascadeMediator) attempts() []string {
	m.mu.Lock()
	defer m.mu.Unlock()
	return append([]string(nil), m.seen...)
}

func (c *cascadeConsumer) nackCount() int {
	c.mu.Lock()
	defer c.mu.Unlock()
	return len(c.nacked)
}

// Many groups of one message each: every group's drainer waits for its slot
// with a message in hand, and those messages are in the pool like any other.
func TestPoolCapacityCountsMessagesWaitingForASlot(t *testing.T) {
	hold := make(chan struct{})
	cons := &cascadeConsumer{done: make(chan struct{})}
	pool := newCascadePool(&cascadeMediator{hold: hold}, func(string) queue.Consumer { return cons })
	capacity := int(pool.queueCapacity())

	const extra = 50
	total := capacity + 1 + extra // one is being delivered
	for i := range total {
		group := fmt.Sprintf("g%d", i)
		pool.submitRun(t.Context(), group, []common.QueuedMessage{releaseMsg(fmt.Sprintf("m%d", i), group, common.DispatchNextOnError)})
		if i == 0 {
			require.Eventually(t, func() bool { return pool.ActiveWorkers() == 1 }, 3*time.Second, time.Millisecond)
		}
	}
	assert.Equal(t, uint32(capacity), pool.QueueSize())
	cons.mu.Lock()
	assert.Len(t, cons.deferred, extra)
	cons.mu.Unlock()

	close(hold)
	require.Eventually(t, func() bool {
		cons.mu.Lock()
		defer cons.mu.Unlock()
		return len(cons.acked) == capacity+1
	}, 5*time.Second, time.Millisecond)
	assert.Equal(t, uint32(0), pool.QueueSize())
}

// A drainer cancelled while it waits for a slot puts its message back; the
// count must not change by it.
func TestPoolCountsAMessagePutBackOnCancellationOnce(t *testing.T) {
	hold := make(chan struct{})
	defer close(hold)
	pool := newCascadePool(&cascadeMediator{hold: hold}, func(string) queue.Consumer { return &cascadeConsumer{done: make(chan struct{})} })
	pool.submitRun(t.Context(), "a", []common.QueuedMessage{releaseMsg("a1", "a", common.DispatchNextOnError)})
	require.Eventually(t, func() bool { return pool.ActiveWorkers() == 1 }, 3*time.Second, time.Millisecond)

	ctx, cancel := context.WithCancel(t.Context())
	pool.submitRun(ctx, "b", []common.QueuedMessage{
		releaseMsg("b1", "b", common.DispatchNextOnError), releaseMsg("b2", "b", common.DispatchNextOnError),
	})
	require.Equal(t, uint32(2), pool.QueueSize())
	cancel()
	require.Eventually(t, func() bool {
		pool.mu.Lock()
		defer pool.mu.Unlock()
		gq := pool.groupQs["b"]
		return gq != nil && !gq.working && len(gq.msgs) == 2
	}, 3*time.Second, time.Millisecond)
	assert.Equal(t, uint32(2), pool.QueueSize())
}

// A poll that began before the head's nack was written may hand out a later
// member of the group: it must go back behind the head, not be delivered.
func TestPoolReturnsAMemberPolledWhileItsGroupWasHandedBack(t *testing.T) {
	cons := &cascadeConsumer{done: make(chan struct{})}
	down := common.ErrorProcess(30, "HTTP 503")
	med := &cascadeMediator{failID: "m1", failTimes: 1, failWith: &down}
	pool := newCascadePool(med, func(string) queue.Consumer { return cons })

	before := time.Now()
	pool.submitRun(t.Context(), "g", []common.QueuedMessage{polledMsg("m1", before)})
	require.Eventually(t, func() bool {
		pool.mu.Lock()
		defer pool.mu.Unlock()
		g := pool.returns.groups["g"]
		return g != nil && g.running == 0
	}, 3*time.Second, time.Millisecond)
	require.Equal(t, 1, cons.nackCount())

	pool.submitRun(t.Context(), "g", []common.QueuedMessage{polledMsg("m2", before)})
	pool.submit(t.Context(), polledMsg("m3", before))
	require.Equal(t, 3, cons.nackCount())
	assert.Equal(t, []string{"m1"}, med.attempts())
	cons.mu.Lock()
	for _, id := range []string{"m2", "m3"} {
		assert.GreaterOrEqual(t, *cons.nackDelays[id], uint32(29), "%s must not come back before the head", id)
	}
	cons.mu.Unlock()
	assert.Equal(t, uint32(0), pool.QueueSize())

	// A poll that began afterwards saw the nacks, so what it hands out is next.
	pool.submitRun(t.Context(), "g", []common.QueuedMessage{polledMsg("m1", time.Now())})
	pool.submitRun(t.Context(), "g", []common.QueuedMessage{polledMsg("m2", time.Now())})
	require.Eventually(t, func() bool { return len(med.attempts()) == 3 }, 3*time.Second, time.Millisecond)
	assert.Equal(t, []string{"m1", "m1", "m2"}, med.attempts())
}

func TestPoolForgetsAFinishedReturn(t *testing.T) {
	clock := &fakeClock{t: time.Now()}
	pool := newCascadePool(&cascadeMediator{}, func(string) queue.Consumer { return nil })
	pool.now = clock.Now
	done := pool.beginReturn("g", nil)
	clock.advanceTo(clock.Now().Add(2 * groupReturnKeep))
	pool.ReleaseParkedGroups(t.Context(), time.Minute)
	assert.Len(t, pool.returns.groups, 1, "a hand-back still running is kept")
	done()
	clock.advanceTo(clock.Now().Add(2 * groupReturnKeep))
	pool.ReleaseParkedGroups(t.Context(), time.Minute)
	assert.Empty(t, pool.returns.groups)
}
