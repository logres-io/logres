package msgstore

import (
	"context"
	"fmt"
	"sync"
	"sync/atomic"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/queue"
)

func TestFIFOPerMessageGroupAndDelayedReturn(t *testing.T) {
	ctx := context.Background()
	broker := NewBroker()
	curTime := time.Date(2026, 12, 14, 6, 0, 0, 0, time.UTC)
	var timeMu sync.Mutex
	broker.now = func() time.Time {
		timeMu.Lock()
		defer timeMu.Unlock()
		return curTime
	}
	advance := func(d time.Duration) {
		timeMu.Lock()
		curTime = curTime.Add(d)
		timeMu.Unlock()
	}

	pub := NewPublisher(broker, "orders-DEFAULT")
	cons := NewConsumer(broker, common.QueueConfig{
		Name:              "orders-DEFAULT",
		URI:               DefaultBrokerURI,
		VisibilityTimeout: 30,
	})
	assert.True(t, cons.HonoursDelayedReturn())
	assert.True(t, cons.Healthy())

	// Enqueue 2 messages in group G1 and 1 in group G2.
	_, err := pub.PublishBatch(ctx, []common.Message{
		{ID: "m1", MessageGroupID: new("G1")},
		{ID: "m2", MessageGroupID: new("G1")},
		{ID: "m3", MessageGroupID: new("G2")},
	})
	require.NoError(t, err)

	// Poll returns only heads: m1 (G1) and m3 (G2); m2 stays behind m1.
	got, err := cons.Poll(ctx, 10)
	require.NoError(t, err)
	require.Len(t, got, 2)
	ids := []string{got[0].Message.ID, got[1].Message.ID}
	assert.ElementsMatch(t, []string{"m1", "m3"}, ids)

	var m1 common.QueuedMessage
	for _, gm := range got {
		if gm.Message.ID == "m1" {
			m1 = gm
		}
	}
	require.Equal(t, "m1", m1.BrokerMessageID)

	// Nack m1 with 10s delay: m2 MUST remain blocked behind m1 until m1 is acked!
	delay := uint32(10)
	require.NoError(t, cons.Nack(ctx, m1.ReceiptHandle, &delay))

	pollCtx, cancel := context.WithTimeout(ctx, 40*time.Millisecond)
	defer cancel()
	empty, _ := cons.Poll(pollCtx, 10)
	assert.Empty(t, empty, "m2 must wait while delayed head m1 holds group G1")

	// Advance 10s: m1 becomes visible again with the SAME stable BrokerMessageID.
	advance(10 * time.Second)
	got2, err := cons.Poll(ctx, 10)
	require.NoError(t, err)
	require.Len(t, got2, 1)
	assert.Equal(t, "m1", got2[0].Message.ID)
	assert.Equal(t, m1.BrokerMessageID, got2[0].BrokerMessageID)
	assert.NotEqual(t, m1.ReceiptHandle, got2[0].ReceiptHandle)

	// Ack m1: now m2 unlocks immediately!
	require.NoError(t, cons.Ack(ctx, got2[0].ReceiptHandle, got2[0].BrokerMessageID))
	got3, err := cons.Poll(ctx, 10)
	require.NoError(t, err)
	require.Len(t, got3, 1)
	assert.Equal(t, "m2", got3[0].Message.ID)
}

func TestVisibilityExpiryRedeliversWithStableBrokerID(t *testing.T) {
	ctx := context.Background()
	broker := NewBroker()
	now := time.Date(2026, 12, 14, 6, 0, 0, 0, time.UTC)
	broker.now = func() time.Time { return now }

	pub := NewPublisher(broker, "q-vis")
	cons := NewConsumer(broker, common.QueueConfig{Name: "q-vis", VisibilityTimeout: 5})

	_, err := pub.Publish(ctx, common.Message{ID: "msg-1"})
	require.NoError(t, err)

	first, err := cons.Poll(ctx, 1)
	require.NoError(t, err)
	require.Len(t, first, 1)

	// Visibility lapses without Ack -> redelivers with identical BrokerMessageID.
	now = now.Add(6 * time.Second)
	second, err := cons.Poll(ctx, 1)
	require.NoError(t, err)
	require.Len(t, second, 1)
	assert.Equal(t, first[0].BrokerMessageID, second[0].BrokerMessageID)
	assert.NotEqual(t, first[0].ReceiptHandle, second[0].ReceiptHandle)
}

func TestQueueRegistrySchemeAndStop(t *testing.T) {
	ctx := context.Background()
	cfg := common.QueueConfig{Name: "reg-test", URI: "msgstore://reg-isolated"}
	pub, err := queue.NewPublisher(ctx, cfg)
	require.NoError(t, err)
	cons, err := queue.NewConsumer(ctx, cfg)
	require.NoError(t, err)

	_, err = pub.Publish(ctx, common.Message{ID: "hello"})
	require.NoError(t, err)
	msgs, err := cons.Poll(ctx, 10)
	require.NoError(t, err)
	require.Len(t, msgs, 1)
	assert.Equal(t, "hello", msgs[0].Message.ID)
	require.NoError(t, cons.Ack(ctx, msgs[0].ReceiptHandle, msgs[0].BrokerMessageID))

	cons.Stop()
	assert.False(t, cons.Healthy())
	_, err = cons.Poll(ctx, 1)
	require.ErrorIs(t, err, queue.ErrStopped)
}

func TestConcurrentPublishPollAckThroughput(t *testing.T) {
	ctx, cancel := context.WithCancel(context.Background())
	defer cancel()

	broker := NewBroker()
	pub := NewPublisher(broker, "bench-q")
	cons := NewConsumer(broker, common.QueueConfig{Name: "bench-q", VisibilityTimeout: 30})

	const total = 10_000
	var acked atomic.Int64
	start := time.Now()

	// 4 concurrent poll/ack consumers.
	var cwg sync.WaitGroup
	for range 4 {
		cwg.Go(func() {
			for {
				msgs, err := cons.Poll(ctx, 100)
				if err != nil {
					return
				}
				for _, m := range msgs {
					_ = cons.Ack(ctx, m.ReceiptHandle, m.BrokerMessageID)
					if acked.Add(1) == total {
						cancel()
						return
					}
				}
			}
		})
	}

	// Publish 100 batches of 100 across 100 message groups.
	for b := range 100 {
		batch := make([]common.Message, 100)
		for i := range 100 {
			g := fmt.Sprintf("grp-%03d", i)
			batch[i] = common.Message{
				ID:             fmt.Sprintf("m-%03d-%03d", b, i),
				MessageGroupID: &g,
			}
		}
		_, err := pub.PublishBatch(context.Background(), batch)
		require.NoError(t, err)
	}

	cwg.Wait()
	elapsed := time.Since(start)
	assert.Equal(t, int64(total), acked.Load())
	t.Logf("msgstore direct queue: %d msgs published+polled+acked across 100 FIFO groups in %v (%.0f msg/s)",
		total, elapsed.Round(time.Microsecond), float64(total)/elapsed.Seconds())
}

func TestExpiredReceiptAckDoesNotDeleteRedeliveredOrRedrivenMessage(t *testing.T) {
	ctx := context.Background()
	broker := NewBroker()
	now := time.Date(2026, 12, 20, 10, 0, 0, 0, time.UTC)
	broker.now = func() time.Time { return now }

	pub := NewPublisher(broker, "q-stale-ack")
	cons := NewConsumer(broker, common.QueueConfig{Name: "q-stale-ack", VisibilityTimeout: 5})

	_, err := pub.Publish(ctx, common.Message{ID: "job-1", MessageGroupID: new("G1")})
	require.NoError(t, err)

	first, err := cons.Poll(ctx, 1)
	require.NoError(t, err)
	require.Len(t, first, 1)
	rcpt1 := first[0].ReceiptHandle

	// Let visibility expire so a second poll claims job-1 under rcpt2.
	now = now.Add(6 * time.Second)
	second, err := cons.Poll(ctx, 1)
	require.NoError(t, err)
	require.Len(t, second, 1)
	rcpt2 := second[0].ReceiptHandle
	require.NotEqual(t, rcpt1, rcpt2)

	// Stale worker attempts Ack with expired rcpt1 + valid BrokerMessageID:
	// MUST NOT delete the live delivery owned by rcpt2!
	require.NoError(t, cons.Ack(ctx, rcpt1, "job-1"))
	m, err := cons.Metrics(ctx)
	require.NoError(t, err)
	assert.Equal(t, uint64(0), m.TotalAcked)
	assert.Equal(t, uint64(1), m.InFlightMessages)

	// Live worker Acks with rcpt2 -> succeeds.
	require.NoError(t, cons.Ack(ctx, rcpt2, "job-1"))
	m, err = cons.Metrics(ctx)
	require.NoError(t, err)
	assert.Equal(t, uint64(1), m.TotalAcked)
	assert.Equal(t, uint64(0), m.InFlightMessages)

	// Operator redrives job-1 back onto the queue. A late duplicate Ack carrying
	// old rcpt2 MUST NOT delete the newly redriven message!
	_, err = pub.Publish(ctx, common.Message{ID: "job-1", MessageGroupID: new("G1")})
	require.NoError(t, err)
	require.NoError(t, cons.Ack(ctx, rcpt2, "job-1"))

	redriven, err := cons.Poll(ctx, 1)
	require.NoError(t, err)
	require.Len(t, redriven, 1)
	assert.Equal(t, "job-1", redriven[0].Message.ID)

	// Administrative force-ack with empty receipt still works via brokerID.
	require.NoError(t, cons.Ack(ctx, "", "job-1"))
	m, err = cons.Metrics(ctx)
	require.NoError(t, err)
	assert.Equal(t, uint64(2), m.TotalAcked)
	assert.Equal(t, uint64(0), m.PendingMessages)
	assert.Equal(t, uint64(0), m.InFlightMessages)
}

func TestEarlyClaimBreakPreservesGroupOrderAndAckCleansEmptyMaps(t *testing.T) {
	ctx := context.Background()
	broker := NewBroker()
	pub := NewPublisher(broker, "q-rr")
	cons := NewConsumer(broker, common.QueueConfig{Name: "q-rr", VisibilityTimeout: 30})

	for i := 1; i <= 5; i++ {
		g := fmt.Sprintf("G%d", i)
		_, err := pub.Publish(ctx, common.Message{ID: fmt.Sprintf("m%d", i), MessageGroupID: &g})
		require.NoError(t, err)
	}

	// Poll maxMessages=2: claims G1, G2 and leaves G3, G4, G5 at the front.
	b1, err := cons.Poll(ctx, 2)
	require.NoError(t, err)
	require.Len(t, b1, 2)
	assert.Equal(t, []string{"m1", "m2"}, []string{b1[0].Message.ID, b1[1].Message.ID})

	// Next Poll maxMessages=2: must claim G3, G4 in order!
	b2, err := cons.Poll(ctx, 2)
	require.NoError(t, err)
	require.Len(t, b2, 2)
	assert.Equal(t, []string{"m3", "m4"}, []string{b2[0].Message.ID, b2[1].Message.ID})

	// Next Poll maxMessages=2: claims G5.
	b3, err := cons.Poll(ctx, 2)
	require.NoError(t, err)
	require.Len(t, b3, 1)
	assert.Equal(t, "m5", b3[0].Message.ID)

	// Ack all 5 and verify internal maps/slices have zero empty remnants.
	for _, m := range append(append(b1, b2...), b3...) {
		require.NoError(t, cons.Ack(ctx, m.ReceiptHandle, m.BrokerMessageID))
	}
	fq := broker.queue("q-rr")
	fq.mu.Lock()
	assert.Empty(t, fq.groups)
	assert.Empty(t, fq.inOrder)
	assert.Empty(t, fq.groupOrder)
	assert.Empty(t, fq.byReceipt)
	assert.Empty(t, fq.byBrokerID)
	fq.mu.Unlock()
}
