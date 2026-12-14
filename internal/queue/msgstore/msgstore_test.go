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

	"github.com/flowcatalyst/flowcatalyst-go/internal/common"
	"github.com/flowcatalyst/flowcatalyst-go/internal/queue"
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
