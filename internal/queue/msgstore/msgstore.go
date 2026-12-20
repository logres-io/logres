// Package msgstore implements an opt-in, in-process, per-message-group FIFO
// queue backend (scheme "msgstore://") for co-tenanted FlowCatalyst platform +
// router deployments (docs/message-store-design.md Slice 6c).
//
// Strictly opt-in via FC_DISPATCH_QUEUE_TYPE=MSGSTORE — existing PostgreSQL,
// SQS FIFO, and NATS queue backends remain the untouched defaults.
//
// Semantics:
//   - Per-message-group FIFO: only the earliest message of each group
//     (MessageGroupID, or the message's own ID when ungrouped) is claimable at
//     any time. Successors wait while the head is in-flight or delayed.
//   - Stable BrokerMessageID across redeliveries (required by router dedup).
//   - HonoursDelayedReturn() == true: Nack/Defer holds the head invisible for
//     delaySeconds while blocking successors in the same group.
//   - Zero SQL / zero broker hop: microsecond wakeup on Publish via channel.
package msgstore

import (
	"context"
	"errors"
	"fmt"
	neturl "net/url"
	"strings"
	"sync"
	"sync/atomic"
	"time"

	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/queue"
	"github.com/logres-io/logres/internal/tsid"
)

const (
	// DefaultBrokerURI is the default in-process broker URI advertised by
	// dispatch.Settings when FC_DISPATCH_QUEUE_TYPE=MSGSTORE.
	DefaultBrokerURI         = "msgstore://local"
	defaultVisibilityTimeout = 30 * time.Second
	defaultWaitPollInterval  = 25 * time.Millisecond
)

func init() {
	queue.RegisterConsumer("msgstore", consumerFactory)
	queue.RegisterPublisher("msgstore", publisherFactory)
}

var (
	brokersMu sync.Mutex
	brokers   = map[string]*Broker{}
)

// DefaultBroker returns the shared process-local Broker backing "msgstore://local".
func DefaultBroker() *Broker {
	return BrokerFor("local")
}

// BrokerFor returns (or lazily creates) the named in-process Broker.
func BrokerFor(name string) *Broker {
	if name == "" {
		name = "local"
	}
	brokersMu.Lock()
	defer brokersMu.Unlock()
	if b, ok := brokers[name]; ok {
		return b
	}
	b := NewBroker()
	brokers[name] = b
	return b
}

func brokerNameFromURI(raw string) string {
	u, err := neturl.Parse(raw)
	if err != nil || strings.TrimSpace(u.Host) == "" {
		return "local"
	}
	return strings.TrimSpace(u.Host)
}

func consumerFactory(_ context.Context, cfg common.QueueConfig) (queue.Consumer, error) {
	b := BrokerFor(brokerNameFromURI(cfg.URI))
	return NewConsumer(b, cfg), nil
}

func publisherFactory(_ context.Context, cfg common.QueueConfig) (queue.Publisher, error) {
	b := BrokerFor(brokerNameFromURI(cfg.URI))
	return NewPublisher(b, cfg.Name), nil
}

// Broker holds named in-memory FIFO queues shared between the platform
// scheduler publisher and the in-process router consumers.
type Broker struct {
	mu     sync.Mutex
	queues map[string]*fifoQueue
	now    func() time.Time
}

// NewBroker constructs an isolated in-memory Broker (useful in tests).
func NewBroker() *Broker {
	return &Broker{
		queues: make(map[string]*fifoQueue),
		now:    func() time.Time { return time.Now().UTC() },
	}
}

func (b *Broker) queue(name string) *fifoQueue {
	b.mu.Lock()
	defer b.mu.Unlock()
	if q, ok := b.queues[name]; ok {
		return q
	}
	q := newFIFOQueue(name)
	b.queues[name] = q
	return q
}

// Enqueue publishes one message into queueName and returns its stable
// BrokerMessageID.
func (b *Broker) Enqueue(queueName string, msg common.Message) (string, error) {
	q := b.queue(queueName)
	now := b.now()
	brokerID := msg.ID
	if brokerID == "" {
		brokerID = tsid.GenerateUntyped()
	}
	group := brokerID
	if msg.MessageGroupID != nil && *msg.MessageGroupID != "" {
		group = *msg.MessageGroupID
	}
	q.enqueue(&entry{
		brokerID:  brokerID,
		msg:       msg,
		group:     group,
		visibleAt: now,
		createdAt: now,
	})
	return brokerID, nil
}

// EnqueueBatch publishes messages into queueName in order.
func (b *Broker) EnqueueBatch(queueName string, msgs []common.Message) ([]string, error) {
	if len(msgs) == 0 {
		return nil, nil
	}
	entries := make([]*entry, len(msgs))
	ids := make([]string, len(msgs))
	now := b.now()
	for i, m := range msgs {
		brokerID := m.ID
		if brokerID == "" {
			brokerID = tsid.GenerateUntyped()
		}
		group := brokerID
		if m.MessageGroupID != nil && *m.MessageGroupID != "" {
			group = *m.MessageGroupID
		}
		entries[i] = &entry{
			brokerID:  brokerID,
			msg:       m,
			group:     group,
			visibleAt: now,
			createdAt: now,
		}
		ids[i] = brokerID
	}
	b.queue(queueName).enqueueBatch(entries)
	return ids, nil
}

type entry struct {
	brokerID     string
	msg          common.Message
	group        string
	visibleAt    time.Time
	createdAt    time.Time
	receipt      string
	inFlight     bool
	receiveCount int
}

type groupSlot struct {
	group string
	gen   uint64
}

type fifoQueue struct {
	name        string
	mu          sync.Mutex
	groups      map[string][]*entry
	groupOrder  []groupSlot
	inOrder     map[string]uint64
	orderSeq    uint64
	byReceipt   map[string]*entry
	byBrokerID  map[string]*entry
	receiptSeq  uint64
	notifyCh    chan struct{}
	totalCount  int
	inFlightCnt int
}

func newFIFOQueue(name string) *fifoQueue {
	return &fifoQueue{
		name:       name,
		groups:     make(map[string][]*entry),
		inOrder:    make(map[string]uint64),
		byReceipt:  make(map[string]*entry),
		byBrokerID: make(map[string]*entry),
		notifyCh:   make(chan struct{}, 1),
	}
}

func (q *fifoQueue) wake() {
	select {
	case q.notifyCh <- struct{}{}:
	default:
	}
}

func (q *fifoQueue) enqueue(e *entry) {
	q.mu.Lock()
	q.enqueueLocked(e)
	q.mu.Unlock()
	q.wake()
}

func (q *fifoQueue) enqueueBatch(entries []*entry) {
	q.mu.Lock()
	for _, e := range entries {
		q.enqueueLocked(e)
	}
	q.mu.Unlock()
	q.wake()
}

func (q *fifoQueue) enqueueLocked(e *entry) {
	if _, dup := q.byBrokerID[e.brokerID]; dup {
		return
	}
	q.byBrokerID[e.brokerID] = e
	if _, ok := q.inOrder[e.group]; !ok {
		q.orderSeq++
		q.inOrder[e.group] = q.orderSeq
		q.groupOrder = append(q.groupOrder, groupSlot{group: e.group, gen: q.orderSeq})
	}
	q.groups[e.group] = append(q.groups[e.group], e)
	q.totalCount++
}

func (q *fifoQueue) compactGroupOrderLocked() {
	kept := q.groupOrder[:0]
	for _, s := range q.groupOrder {
		if gen, ok := q.inOrder[s.group]; ok && gen == s.gen {
			kept = append(kept, s)
		}
	}
	clear(q.groupOrder[len(kept):])
	q.groupOrder = kept
}

func (q *fifoQueue) claim(now time.Time, visTimeout time.Duration, maxMessages uint32) []common.QueuedMessage {
	q.mu.Lock()
	defer q.mu.Unlock()
	if maxMessages == 0 || q.totalCount == 0 {
		return nil
	}
	var out []common.QueuedMessage
	nextOrder := make([]groupSlot, 0, len(q.groupOrder))
	var claimedGroups []groupSlot
	for i, slot := range q.groupOrder {
		if uint32(len(out)) >= maxMessages {
			// Preserve remaining unvisited groups at the front for fair round-robin
			// without prematurely expiring their visibility leases.
			nextOrder = append(nextOrder, q.groupOrder[i:]...)
			break
		}
		g := slot.group
		if gen, ok := q.inOrder[g]; !ok || gen != slot.gen {
			continue
		}
		items := q.groups[g]
		if len(items) == 0 {
			delete(q.groups, g)
			delete(q.inOrder, g)
			continue
		}
		head := items[0]
		// Check if an expired in-flight lease became visible again.
		if head.inFlight && !head.visibleAt.After(now) {
			delete(q.byReceipt, head.receipt)
			head.inFlight = false
			head.receipt = ""
			q.inFlightCnt--
		}
		if !head.inFlight && !head.visibleAt.After(now) {
			q.receiptSeq++
			rcpt := fmt.Sprintf("ms-%d-%s", q.receiptSeq, head.brokerID)
			head.inFlight = true
			head.receipt = rcpt
			head.visibleAt = now.Add(visTimeout)
			head.receiveCount++
			q.byReceipt[rcpt] = head
			q.inFlightCnt++
			out = append(out, common.QueuedMessage{
				Message:         head.msg,
				ReceiptHandle:   rcpt,
				BrokerMessageID: head.brokerID,
				QueueIdentifier: q.name,
			})
			// Rotate claimed groups to the back for round-robin fairness.
			claimedGroups = append(claimedGroups, slot)
			continue
		}
		nextOrder = append(nextOrder, slot)
	}
	nextOrder = append(nextOrder, claimedGroups...)
	q.groupOrder = nextOrder
	if len(q.groupOrder) > max(64, 2*len(q.inOrder)) {
		q.compactGroupOrderLocked()
	}
	return out
}

func (q *fifoQueue) ack(receipt, brokerID string) bool {
	q.mu.Lock()
	var e *entry
	if receipt != "" {
		// Never fall back to brokerID when a non-empty receipt was supplied:
		// an expired receipt must not delete a redelivered or newly redriven entry.
		e = q.byReceipt[receipt]
	} else if brokerID != "" {
		e = q.byBrokerID[brokerID]
	}
	if e == nil {
		q.mu.Unlock()
		return false
	}
	if e.inFlight {
		delete(q.byReceipt, e.receipt)
		e.inFlight = false
		e.receipt = ""
		q.inFlightCnt--
	}
	delete(q.byBrokerID, e.brokerID)
	items := q.groups[e.group]
	for i, cand := range items {
		if cand == e {
			items = append(items[:i], items[i+1:]...)
			break
		}
	}
	if len(items) == 0 {
		delete(q.groups, e.group)
		delete(q.inOrder, e.group)
	} else {
		q.groups[e.group] = items
	}
	q.totalCount--
	if q.totalCount == 0 {
		clear(q.inOrder)
		q.groupOrder = nil
	} else if len(q.groupOrder) > max(64, 2*len(q.inOrder)) {
		q.compactGroupOrderLocked()
	}
	hasMore := len(items) > 0
	q.mu.Unlock()
	if hasMore {
		q.wake()
	}
	return true
}

func (q *fifoQueue) nack(now time.Time, receipt string, delaySeconds *uint32) bool {
	q.mu.Lock()
	e := q.byReceipt[receipt]
	if e == nil {
		q.mu.Unlock()
		return false
	}
	delete(q.byReceipt, receipt)
	if e.inFlight {
		e.inFlight = false
		e.receipt = ""
		q.inFlightCnt--
	}
	var delay time.Duration
	if delaySeconds != nil && *delaySeconds > 0 {
		delay = time.Duration(*delaySeconds) * time.Second
	}
	e.visibleAt = now.Add(delay)
	immediate := delay == 0
	q.mu.Unlock()
	if immediate {
		q.wake()
	}
	return true
}

func (q *fifoQueue) stats() (pending, inFlight uint64) {
	q.mu.Lock()
	defer q.mu.Unlock()
	inf := max(q.inFlightCnt, 0)
	pend := max(q.totalCount-inf, 0)
	return uint64(pend), uint64(inf)
}

// ── queue.Consumer ────────────────────────────────────────────────────────

// Consumer pulls messages directly from an in-process Broker queue.
type Consumer struct {
	broker     *Broker
	cfg        common.QueueConfig
	visTimeout time.Duration
	stopped    atomic.Bool

	polled   atomic.Uint64
	acked    atomic.Uint64
	nacked   atomic.Uint64
	deferred atomic.Uint64
}

var (
	_ queue.Consumer         = (*Consumer)(nil)
	_ queue.ConcurrentPoller = (*Consumer)(nil)
)

// NewConsumer binds a queue.Consumer to broker for cfg.Name.
func NewConsumer(broker *Broker, cfg common.QueueConfig) *Consumer {
	vt := defaultVisibilityTimeout
	if cfg.VisibilityTimeout > 0 {
		vt = time.Duration(cfg.VisibilityTimeout) * time.Second
	}
	return &Consumer{
		broker:     broker,
		cfg:        cfg,
		visTimeout: vt,
	}
}

func (c *Consumer) Identifier() string { return c.cfg.Name }

func (c *Consumer) HonoursDelayedReturn() bool { return true }

func (c *Consumer) Healthy() bool { return !c.stopped.Load() }

func (c *Consumer) SupportsConcurrentPolls() bool { return true }

func (c *Consumer) Stop() {
	c.stopped.Store(true)
	c.broker.queue(c.cfg.Name).wake()
}

func (c *Consumer) Poll(ctx context.Context, maxMessages uint32) ([]common.QueuedMessage, error) {
	if c.stopped.Load() {
		return nil, queue.ErrStopped
	}
	q := c.broker.queue(c.cfg.Name)
	if msgs := q.claim(c.broker.now(), c.visTimeout, maxMessages); len(msgs) > 0 {
		c.polled.Add(uint64(len(msgs)))
		return msgs, nil
	}
	// Short event-driven wait so Poll wakes immediately on Enqueue/Ack without
	// busy-spinning when idle, while still waking promptly for delayed visibility.
	timer := time.NewTimer(defaultWaitPollInterval)
	defer timer.Stop()
	select {
	case <-ctx.Done():
		return nil, ctx.Err()
	case <-q.notifyCh:
		if c.stopped.Load() {
			return nil, queue.ErrStopped
		}
		msgs := q.claim(c.broker.now(), c.visTimeout, maxMessages)
		if len(msgs) > 0 {
			c.polled.Add(uint64(len(msgs)))
		}
		return msgs, nil
	case <-timer.C:
		if c.stopped.Load() {
			return nil, queue.ErrStopped
		}
		msgs := q.claim(c.broker.now(), c.visTimeout, maxMessages)
		if len(msgs) > 0 {
			c.polled.Add(uint64(len(msgs)))
		}
		return msgs, nil
	}
}

func (c *Consumer) Ack(_ context.Context, receipt string, brokerMessageID string) error {
	if c.broker.queue(c.cfg.Name).ack(receipt, brokerMessageID) {
		c.acked.Add(1)
	}
	return nil
}

func (c *Consumer) Nack(_ context.Context, receipt string, delaySeconds *uint32) error {
	if c.broker.queue(c.cfg.Name).nack(c.broker.now(), receipt, delaySeconds) {
		c.nacked.Add(1)
	}
	return nil
}

func (c *Consumer) Defer(_ context.Context, receipt string, delaySeconds *uint32) error {
	if c.broker.queue(c.cfg.Name).nack(c.broker.now(), receipt, delaySeconds) {
		c.deferred.Add(1)
	}
	return nil
}

func (c *Consumer) Metrics(_ context.Context) (*queue.Metrics, error) {
	pending, inFlight := c.broker.queue(c.cfg.Name).stats()
	return &queue.Metrics{
		QueueIdentifier:  c.cfg.Name,
		PendingMessages:  pending,
		InFlightMessages: inFlight,
		TotalPolled:      c.polled.Load(),
		TotalAcked:       c.acked.Load(),
		TotalNacked:      c.nacked.Load(),
		TotalDeferred:    c.deferred.Load(),
	}, nil
}

func (c *Consumer) Counters() *queue.Metrics {
	m, _ := c.Metrics(context.Background())
	return m
}

// ── queue.Publisher ───────────────────────────────────────────────────────

// Publisher writes messages directly into an in-process Broker queue.
type Publisher struct {
	broker    *Broker
	queueName string
}

var _ queue.Publisher = (*Publisher)(nil)

// NewPublisher binds a queue.Publisher to broker for queueName.
func NewPublisher(broker *Broker, queueName string) *Publisher {
	return &Publisher{broker: broker, queueName: queueName}
}

func (p *Publisher) Identifier() string { return p.queueName }

func (p *Publisher) Publish(_ context.Context, m common.Message) (string, error) {
	if p.broker == nil {
		return "", errors.New("msgstore queue: nil broker")
	}
	return p.broker.Enqueue(p.queueName, m)
}

func (p *Publisher) PublishBatch(_ context.Context, msgs []common.Message) ([]string, error) {
	if p.broker == nil {
		return nil, errors.New("msgstore queue: nil broker")
	}
	return p.broker.EnqueueBatch(p.queueName, msgs)
}
