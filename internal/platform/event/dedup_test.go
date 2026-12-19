package event

import (
	"context"
	"slices"
	"strings"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/tsid"
)

// A deduplication id is checked only when it says something the id does not:
// empty, the event's own id, and the legacy {type}-{id} are not checked.
func TestValueDeduplicationID(t *testing.T) {
	id := tsid.GenerateUntyped()
	const typ = "shop:sales:order:placed"
	another := typ + "-" + tsid.GenerateUntyped()
	for _, c := range []struct {
		dedup, want string
	}{
		{"", ""},
		{"   ", ""},
		{id, ""},             // the Seroni frameworks, the Go SDK before 2026-12-19
		{typ + "-" + id, ""}, // the TypeScript and Laravel unit of work, platform events
		{"ing:ing_1:ext-9", "ing:ing_1:ext-9"},
		{"order-shipped:o-1", "order-shipped:o-1"},
		{another, another},                         // another event's {type}-{id}: checked
		{"other:type-" + id, "other:type-" + id},   // {type}-{id} of another type
		{strings.ToLower(id), strings.ToLower(id)}, // not the id as stored
	} {
		e := Event{ID: id, Type: typ, DeduplicationID: c.dedup}
		assert.Equal(t, c.want, e.ValueDeduplicationID(), "%q", c.dedup)
	}
}

// event.New mints a TSID id and sets no deduplication id.
func TestNewHasNoDeduplicationID(t *testing.T) {
	e := New("shop:sales:order:placed", "src", "", []byte(`{}`))
	assert.Empty(t, e.DeduplicationID)
	assert.Empty(t, e.ValueDeduplicationID())
	assert.False(t, e.CreatedAt.IsZero())
}

// The lock keys are the checked deduplication ids' hashes, distinct and
// sorted, so two batches sharing ids take their locks in one order.
func TestLockKeys(t *testing.T) {
	id := tsid.GenerateUntyped()
	events := []Event{
		{ID: id, Type: "a:b:c:d", DeduplicationID: "k-2"},
		{ID: tsid.GenerateUntyped(), Type: "a:b:c:d", DeduplicationID: "k-1"},
		{ID: tsid.GenerateUntyped(), Type: "a:b:c:d", DeduplicationID: "k-2"}, // repeated
		{ID: id, Type: "a:b:c:d", DeduplicationID: id},                        // restates the id: no lock
		{ID: tsid.GenerateUntyped(), Type: "a:b:c:d"},                         // none
	}
	keys := lockKeys(events)
	require.Len(t, keys, 2)
	assert.True(t, slices.IsSorted(keys))
	assert.Equal(t, keys, lockKeys([]Event{events[1], events[0]}), "the same ids, the same keys, whatever the order")
	assert.Empty(t, lockKeys(events[3:]))
}

// The same deduplication id in another scope (client or application) takes
// another lock, so tenants never wait on each other's deduplication ids.
func TestLockKeys_Scoped(t *testing.T) {
	c1, c2 := "clt_1", "clt_2"
	at := func(typ string, client *string) Event {
		return Event{ID: tsid.GenerateUntyped(), Type: typ, ClientID: client, DeduplicationID: "k"}
	}
	keys := lockKeys([]Event{
		at("shop:sales:order:placed", &c1),
		at("shop:sales:order:placed", &c2),
		at("shop:sales:order:placed", nil),
		at("crm:sales:order:placed", &c1),
		at("shop:billing:invoice:sent", &c1), // same client and application as the first
	})
	assert.Len(t, keys, 4)
	e := at("shop:a:b:c", &c1)
	k, ok := e.DeduplicationKey()
	require.True(t, ok)
	assert.Equal(t, DeduplicationKey{Application: "shop", ClientID: c1, ID: "k"}, k)
}

// Only a checked statement reads msg_events, and it bounds created_at by its
// last parameter, so the check opens only the window's partitions.
func TestInsertEventSQL(t *testing.T) {
	for _, newShape := range []bool{false, true} {
		unchecked := insertEventSQL[shapeOf(newShape, false)]
		checked := insertEventSQL[shapeOf(newShape, true)]
		assert.NotContains(t, unchecked, "FROM msg_events x")
		assert.Contains(t, checked, "x.deduplication_id = $9::varchar")
		assert.Contains(t, checked, "COALESCE(x.client_id, '') = COALESCE($11::varchar, '')")
		assert.Contains(t, checked, "split_part(x.type, ':', 1) = split_part($3::varchar, ':', 1)")
		since := "$15::timestamptz"
		if newShape {
			since = "$19::timestamptz"
			assert.Contains(t, checked, "INSERT INTO msg_payloads")
		}
		assert.Contains(t, checked, "x.created_at >= "+since)
	}
}

func TestSameJSON(t *testing.T) {
	assert.True(t, sameJSON([]byte(`{"a":1,"b":[1,2]}`), []byte(`{"b": [1, 2], "a": 1}`)), "JSONB reorders keys and drops whitespace")
	assert.True(t, sameJSON([]byte(`x`), []byte(`x`)), "the same bytes")
	assert.False(t, sameJSON([]byte(`{"a":1}`), []byte(`{"a":2}`)))
	assert.False(t, sameJSON([]byte(`{"a":1}`), []byte(`not json`)))
	assert.False(t, sameJSON(nil, []byte(`{}`)))
}

// Without a database the partitions are unknown: every event keeps the
// arrival time it has (or is given now), and a nil repository is a no-op.
func TestStampCreatedAt_NoDatabaseFallsBack(t *testing.T) {
	r := NewRepository(nil)
	arrived := time.Date(2026, 1, 2, 3, 4, 5, 0, time.UTC)
	events := []Event{
		{ID: tsid.FromLong(time.Now().Add(-time.Hour).UnixMilli() << 22), CreatedAt: arrived},
		{ID: "evt-not-tsid"},
	}
	r.StampCreatedAt(context.Background(), events)
	assert.Equal(t, arrived, events[0].CreatedAt, "partitions unknown: arrival time")
	assert.WithinDuration(t, time.Now(), events[1].CreatedAt, 5*time.Second, "none given: now")

	var nilRepo *Repository
	nilRepo.StampCreatedAt(context.Background(), events)
}

func TestValidateDeduplicationWindow(t *testing.T) {
	for _, d := range []time.Duration{time.Minute, DefaultDeduplicationWindow, 30 * 24 * time.Hour} {
		assert.NoError(t, ValidateDeduplicationWindow(d), d)
	}
	for _, d := range []time.Duration{0, -time.Hour, 59 * time.Second, 30*24*time.Hour + time.Second} {
		assert.Error(t, ValidateDeduplicationWindow(d), d)
	}
	var r *Repository
	assert.Equal(t, DefaultDeduplicationWindow, r.DeduplicationWindow())
	assert.Equal(t, 24*time.Hour, NewRepository(nil).DeduplicationWindow())
	assert.Equal(t, time.Hour, NewRepository(nil).UseDeduplicationWindow(time.Hour).DeduplicationWindow())
}
