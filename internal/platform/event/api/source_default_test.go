package api

import (
	"encoding/json"
	"testing"

	"github.com/stretchr/testify/assert"

	"github.com/logres-io/logres/internal/platform/dispatchjob"
	"github.com/logres-io/logres/internal/platform/event"
)

// A source the sender gave is kept as sent; one it did not give is unknown,
// never derived from the event type (owner ruling 2026-12-15).
func TestEventSource(t *testing.T) {
	for _, c := range []struct{ given, want string }{
		{"", event.UnknownSource},
		{"   ", event.UnknownSource},
		{"orders", "orders"},
		{"orders:sales", "orders:sales"},
		{" orders ", " orders "}, // stored as sent
	} {
		assert.Equal(t, c.want, eventSource(c.given), "%q", c.given)
	}
}

// A batch item is never refused for its source, whatever its type looks like,
// and validation leaves the unknown source on the item for the insert.
func TestValidateBatchItem_AMissingSourceIsUnknown(t *testing.T) {
	for _, typ := range []string{"orders:sales:order:created", "orders", ":sales:order:created"} {
		it := BatchEventItem{Type: typ, Data: json.RawMessage(`{}`)}
		assert.Empty(t, validateBatchItem(&it), typ)
		assert.Equal(t, "unknown", it.Source, typ)
	}
	it := BatchEventItem{Type: "orders:sales:order:created", Source: "billing", Data: json.RawMessage(`{}`)}
	assert.Empty(t, validateBatchItem(&it))
	assert.Equal(t, "billing", it.Source)
}

// An event's unknown source and a job's are one value: a job made from an
// event copies the event's.
func TestUnknownSourceIsOneValue(t *testing.T) {
	assert.Equal(t, event.UnknownSource, dispatchjob.UnknownSource)
}
