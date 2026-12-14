package scheduler

import (
	"context"
	"fmt"
	"log/slog"

	"github.com/flowcatalyst/flowcatalyst-go/internal/common"
	queuemsgstore "github.com/flowcatalyst/flowcatalyst-go/internal/queue/msgstore"
)

// MsgStoreDispatchPublisher publishes claimed dispatch jobs straight into the
// opt-in in-process msgstore queue broker (FC_DISPATCH_QUEUE_TYPE=MSGSTORE),
// bypassing SQS and Postgres queue_messages in co-tenanted deployments.
type MsgStoreDispatchPublisher struct {
	broker       *queuemsgstore.Broker
	destinations destinationResolver
}

var _ DispatchPublisher = (*MsgStoreDispatchPublisher)(nil)

// NewMsgStoreDispatchPublisher wires a publisher onto the default in-process
// msgstore broker.
func NewMsgStoreDispatchPublisher(destinations destinationResolver) *MsgStoreDispatchPublisher {
	return NewMsgStoreDispatchPublisherWithBroker(queuemsgstore.DefaultBroker(), destinations)
}

// NewMsgStoreDispatchPublisherWithBroker wires a publisher onto an explicit
// broker (used by tests).
func NewMsgStoreDispatchPublisherWithBroker(broker *queuemsgstore.Broker, destinations destinationResolver) *MsgStoreDispatchPublisher {
	if broker == nil {
		broker = queuemsgstore.DefaultBroker()
	}
	return &MsgStoreDispatchPublisher{broker: broker, destinations: destinations}
}

// Publish enqueues every item in order onto its resolved in-process FIFO queue.
func (p *MsgStoreDispatchPublisher) Publish(ctx context.Context, items []PublishItem) ([]string, error) {
	if len(items) == 0 {
		return nil, nil
	}
	// Preserve per-destination order while grouping items by resolved queue name.
	byQueue := make(map[string][]common.Message)
	var order []string
	for _, item := range items {
		name, err := p.destinations.Destination(ctx, item)
		if err != nil {
			return jobIDs(items), fmt.Errorf("resolve dispatch destination: %w", err)
		}
		if _, seen := byQueue[name]; !seen {
			order = append(order, name)
		}
		byQueue[name] = append(byQueue[name], item.Message)
	}
	for _, name := range order {
		if _, err := p.broker.EnqueueBatch(name, byQueue[name]); err != nil {
			return jobIDs(items), fmt.Errorf("msgstore dispatch publish: %w", err)
		}
	}
	slog.Debug("dispatch batch published to in-process msgstore broker", "count", len(items), "queues", len(order))
	return nil, nil
}
