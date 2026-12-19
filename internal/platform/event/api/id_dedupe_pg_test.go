//go:build integration

package api

import (
	"context"
	"encoding/json"
	"strings"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/event"
	"github.com/logres-io/logres/internal/platform/shared/apicommon"
	"github.com/logres-io/logres/internal/platform/shared/idtime"
	"github.com/logres-io/logres/internal/platform/shared/payloadstore/payloadtest"
	"github.com/logres-io/logres/internal/testpg"
	"github.com/logres-io/logres/internal/tsid"
)

// An event's id is the event (owner ruling 2026-12-19): a TSID id gives the
// event its createdAt, so the same batch sent again (an outbox whose answer
// was lost) meets its own (id, created_at) and stores nothing, with no second
// payload row; every item is answered as the first time. A different event
// under the same id is stored at its arrival time and counted; an id that is
// not a TSID is stored at its arrival time.

func eventCounter(t *testing.T, name string) float64 {
	t.Helper()
	families, err := event.MetricsRegistry.Gather()
	require.NoError(t, err)
	var v float64
	for _, f := range families {
		if f.GetName() != name {
			continue
		}
		for _, m := range f.GetMetric() {
			v += m.GetCounter().GetValue()
		}
	}
	return v
}

func sendEvents(t *testing.T, s *State, raw ...string) []BatchResultItem {
	t.Helper()
	var items []BatchEventItem
	require.NoError(t, json.Unmarshal([]byte("["+strings.Join(raw, ",")+"]"), &items))
	out, err := s.batchIngest(anchorCtx(), &apicommon.In[BatchRequest]{Body: BatchRequest{Items: items}})
	require.NoError(t, err)
	require.Len(t, out.Body.Results, len(raw))
	return out.Body.Results
}

func idEvItem(typ, id, data, extra string) string {
	return `{"id":"` + id + `","type":"` + typ + `","source":"test://id-dedupe","data":` + data + extra + `}`
}

type idEventRow struct {
	createdAt time.Time
	payloadID *string
}

func idEventRows(t *testing.T, id string) []idEventRow {
	t.Helper()
	rows, err := testpg.Pool(t).Query(context.Background(),
		`SELECT created_at, payload_id FROM msg_events WHERE id = $1 ORDER BY created_at`, id)
	require.NoError(t, err)
	defer rows.Close()
	var out []idEventRow
	for rows.Next() {
		var r idEventRow
		require.NoError(t, rows.Scan(&r.createdAt, &r.payloadID))
		r.createdAt = r.createdAt.UTC()
		out = append(out, r)
	}
	require.NoError(t, rows.Err())
	return out
}

func idType() string {
	return "evid:" + strings.ToLower(tsid.GenerateUntyped()) + ":order:placed"
}

func TestEventID_BatchSentTwiceIsOneEventEach(t *testing.T) {
	for _, tc := range []struct {
		name     string
		payloads bool
	}{{"legacy shape", false}, {"payload table", true}} {
		t.Run(tc.name, func(t *testing.T) {
			repo := event.NewRepository(testpg.Pool(t))
			if tc.payloads {
				repo.UsePayloads(payloadtest.WritingService(t, nil, nil))
			}
			s := &State{Repo: repo}
			typ := idType()
			a, b := tsid.GenerateUntyped(), tsid.GenerateUntyped()
			items := []string{
				idEvItem(typ, a, `{"n":1}`, ""),
				// a legacy SDK's deduplication id restates the id: not checked
				idEvItem(typ, b, `"{\"n\":2}"`, `,"deduplicationId":"`+typ+`-`+b+`"`),
			}
			first := sendEvents(t, s, items...)
			again := sendEvents(t, s, items...)
			assert.Equal(t, first, again, "the resend is answered as the first send")
			for i, id := range []string{a, b} {
				assert.Equal(t, BatchResultItem{ID: id, Status: "SUCCESS"}, first[i])
				rows := idEventRows(t, id)
				require.Len(t, rows, 1, "one event for %s", id)
				at, ok := idtime.Of(id)
				require.True(t, ok)
				assert.Equal(t, at, rows[0].createdAt, "created_at is the id's time")
				if tc.payloads {
					require.NotNil(t, rows[0].payloadID)
					var n int
					require.NoError(t, testpg.Pool(t).QueryRow(context.Background(),
						`SELECT count(*) FROM msg_payloads WHERE id = $1`, *rows[0].payloadID).Scan(&n))
					assert.Equal(t, 1, n, "one payload row")
				}
			}
		})
	}
}

// A different event under an id already stored (another type, client or
// data) is stored at its arrival time, logged and counted, never dropped: in
// one batch and across batches. The same event repeated in one batch is one.
func TestEventID_DifferentEventUnderTheSameID(t *testing.T) {
	s := &State{Repo: event.NewRepository(testpg.Pool(t))}
	typ := idType()

	same := tsid.GenerateUntyped()
	r := sendEvents(t, s, idEvItem(typ, same, `{"n":1}`, ""), idEvItem(typ, same, `{ "n" : 1 }`, ""))
	assert.Equal(t, []BatchResultItem{{ID: same, Status: "SUCCESS"}, {ID: same, Status: "SUCCESS"}}, r)
	assert.Len(t, idEventRows(t, same), 1, "the same event twice in one batch is one")

	before := eventCounter(t, "fc_event_id_collision_total")
	differ := tsid.GenerateUntyped()
	r = sendEvents(t, s, idEvItem(typ, differ, `{"first":true}`, ""), idEvItem(typ, differ, `{"second":true}`, ""))
	assert.Equal(t, []BatchResultItem{{ID: differ, Status: "SUCCESS"}, {ID: differ, Status: "SUCCESS"}}, r)
	rows := idEventRows(t, differ)
	require.Len(t, rows, 2, "a different event under the same id is never lost")
	idAt, _ := idtime.Of(differ)
	assert.Equal(t, idAt, rows[0].createdAt, "the earlier has the id's time")
	assert.True(t, rows[1].createdAt.After(idAt), "the later its arrival time")

	other := typ[:len(typ)-len("placed")] + "cancelled"
	r = sendEvents(t, s, idEvItem(other, same, `{"n":1}`, ""))
	assert.Equal(t, "SUCCESS", r[0].Status)
	assert.Len(t, idEventRows(t, same), 2, "another type under a stored id is another event")
	assert.Equal(t, before+2, eventCounter(t, "fc_event_id_collision_total"))
}

// An id that is not a TSID gives no time: the event is stored at its arrival
// time (counted), and a resend of it is a second event.
func TestEventID_NotATSIDIsStoredAtArrival(t *testing.T) {
	s := &State{Repo: event.NewRepository(testpg.Pool(t))}
	typ := idType()
	id := "ord-" + strings.ToLower(tsid.GenerateUntyped())[:9]
	before := eventCounter(t, "fc_event_id_time_fallback_total")
	from := time.Now().UTC().Add(-time.Second)
	sendEvents(t, s, idEvItem(typ, id, `{"n":1}`, ""))
	sendEvents(t, s, idEvItem(typ, id, `{"n":1}`, ""))
	rows := idEventRows(t, id)
	require.Len(t, rows, 2, "no time in the id: a resend is a second event")
	assert.True(t, rows[0].createdAt.After(from), "arrival time")
	assert.Equal(t, before+2, eventCounter(t, "fc_event_id_time_fallback_total"))
}

// POST /api/events answers isDuplicate=true when it stores nothing: the same
// event sent again under its id, or an event whose deduplication id is
// already stored in its scope, which is the event answered.
func TestCreateEvent_IsDuplicate(t *testing.T) {
	ctx := anchorCtx()
	pool := testpg.Pool(t)
	s := &State{Repo: event.NewRepository(pool)}
	typ := idType()
	create := func(req CreateEventRequest) CreateEventResponse {
		t.Helper()
		req.EventType, req.Source = typ, "test://single"
		out, err := s.create(ctx, &apicommon.In[CreateEventRequest]{Body: req})
		require.NoError(t, err)
		return out.Body
	}

	// By id.
	id := tsid.GenerateUntyped()
	first := create(CreateEventRequest{ID: id, Data: json.RawMessage(`{"n":1}`)})
	assert.False(t, first.IsDuplicate)
	assert.Equal(t, id, first.Event.ID)
	again := create(CreateEventRequest{ID: id, Data: json.RawMessage(`{"n":1}`)})
	assert.True(t, again.IsDuplicate, "the same event sent again")
	assert.Equal(t, id, again.Event.ID)
	assert.Len(t, idEventRows(t, id), 1)

	// By a checked deduplication id: the stored event is answered.
	key := "order-placed:" + tsid.GenerateUntyped()
	stored := create(CreateEventRequest{Data: json.RawMessage(`{"n":2}`), DeduplicationID: key})
	assert.False(t, stored.IsDuplicate)
	dup := create(CreateEventRequest{Data: json.RawMessage(`{"n":3}`), DeduplicationID: key})
	assert.True(t, dup.IsDuplicate, "its deduplication id is stored")
	assert.Equal(t, stored.Event.ID, dup.Event.ID, "the stored event is answered")
	assert.Empty(t, idEventRows(t, dup.Event.ID)[1:], "one event")

	// Another event under a stored id is created (at its arrival time).
	other := create(CreateEventRequest{ID: id, Data: json.RawMessage(`{"n":"other"}`)})
	assert.False(t, other.IsDuplicate)
	assert.Len(t, idEventRows(t, id), 2)

	// No id, no deduplication id: always a new event.
	a := create(CreateEventRequest{Data: json.RawMessage(`{"n":4}`)})
	b := create(CreateEventRequest{Data: json.RawMessage(`{"n":4}`)})
	assert.False(t, a.IsDuplicate)
	assert.False(t, b.IsDuplicate)
	assert.NotEqual(t, a.Event.ID, b.Event.ID)
}
