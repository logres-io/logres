//go:build integration

package api

import (
	"encoding/json"
	"net/http"
	"testing"

	"github.com/danielgtaylor/huma/v2"
	"github.com/danielgtaylor/huma/v2/humatest"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/event"
	"github.com/logres-io/logres/internal/platform/shared/apicommon"
	"github.com/logres-io/logres/internal/platform/shared/auth"
	"github.com/logres-io/logres/internal/platform/shared/httpcompat"
	"github.com/logres-io/logres/internal/testpg"
)

// Owner ruling 2026-12-15: an event without a source is not refused and the
// platform does not guess one: it stores event.UnknownSource. (2026-10-12,
// F14, stored the type's `{application}:{subdomain}`; before that the batch
// answered the item BAD_REQUEST "source is required", terminal for the outbox
// row, and the singular create a 400. The Java, TypeScript and Laravel SDKs
// omit an unset source.) A source that is given is stored as sent.
func TestEventIngest_AMissingSourceIsUnknown(t *testing.T) {
	ctx := anchorCtx()
	pool := testpg.Pool(t)
	s := &State{Repo: event.NewRepository(pool)}
	storedSource := func(id string) string {
		t.Helper()
		var src string
		require.NoError(t, pool.QueryRow(ctx, `SELECT source FROM msg_events WHERE id = $1`, id).Scan(&src))
		return src
	}

	for _, c := range []struct{ raw, want string }{
		{`{"type":"orders:sales:order:created","data":{}}`, "unknown"},                              // absent
		{`{"type":"orders:sales:order:created","source":null,"data":{}}`, "unknown"},                // Java's null
		{`{"type":"orders:sales:order:created","source":"  ","data":{}}`, "unknown"},                // blank
		{`{"event_type":"orders:sales:order:created","data":{}}`, "unknown"},                        // snake_case type
		{`{"type":"orders:sales:order:created","source":"orders","data":{}}`, "orders"},             // given: kept
		{`{"type":"orders:sales:order:created","source":"orders:sales","data":{}}`, "orders:sales"}, // given: kept
		{`{"type":"orders","data":{}}`, "unknown"},                                                  // one segment
		{`{"type":":sales:order:created","data":{}}`, "unknown"},                                    // no application segment: no longer refused
	} {
		var item BatchEventItem
		require.NoError(t, json.Unmarshal([]byte(c.raw), &item))
		out, err := s.batchIngest(ctx, &apicommon.In[BatchRequest]{Body: BatchRequest{Items: []BatchEventItem{item}}})
		require.NoError(t, err)
		require.Len(t, out.Body.Results, 1)
		require.Equal(t, "SUCCESS", out.Body.Results[0].Status, "%s: %s", c.raw, out.Body.Results[0].Error)
		assert.Equal(t, c.want, storedSource(out.Body.Results[0].ID), c.raw)
	}

	// The singular POST /api/events: source is optional on the wire and a
	// missing one is unknown the same way.
	httpcompat.Init()
	_, hapi := humatest.New(t)
	hapi.UseMiddleware(func(hctx huma.Context, next func(huma.Context)) {
		next(huma.WithContext(hctx, auth.WithContext(hctx.Context(), auth.FromContext(anchorCtx()))))
	})
	Register(hapi, s)
	resp := hapi.Post("/api/events", map[string]any{"eventType": "orders:sales:order:created", "data": map[string]any{"a": 1}})
	require.Equal(t, http.StatusCreated, resp.Code, resp.Body.String())
	var created CreateEventResponse
	require.NoError(t, json.Unmarshal(resp.Body.Bytes(), &created))
	assert.Equal(t, "unknown", created.Event.Source)
	assert.Equal(t, "unknown", storedSource(created.Event.ID))

	resp = hapi.Post("/api/events", map[string]any{"eventType": "orders:sales:order:created", "source": "orders", "data": map[string]any{}})
	require.Equal(t, http.StatusCreated, resp.Code, resp.Body.String())
	require.NoError(t, json.Unmarshal(resp.Body.Bytes(), &created))
	assert.Equal(t, "orders", created.Event.Source)
}
