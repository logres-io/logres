//go:build integration

package api

import (
	"encoding/json"
	"net/http"
	"strings"
	"testing"

	"github.com/danielgtaylor/huma/v2"
	"github.com/danielgtaylor/huma/v2/humatest"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/event"
	"github.com/logres-io/logres/internal/platform/shared/auth"
	"github.com/logres-io/logres/internal/platform/shared/httpcompat"
	"github.com/logres-io/logres/internal/testpg"
	"github.com/logres-io/logres/internal/tsid"
)

// These go through the routes, as an outbox does: the schema check runs before
// the handler, and the tests that call the handler do not see it.
func eventRoutes(t *testing.T, s *State) func(path, body string) (int, string) {
	t.Helper()
	httpcompat.Init()
	_, hapi := humatest.New(t)
	hapi.UseMiddleware(func(hctx huma.Context, next func(huma.Context)) {
		next(huma.WithContext(hctx, auth.WithContext(hctx.Context(), auth.FromContext(anchorCtx()))))
	})
	Register(hapi, s)
	httpcompat.RelaxRequestBodies(hapi)
	return func(path, body string) (int, string) {
		resp := hapi.Post(path, strings.NewReader(body))
		return resp.Code, resp.Body.String()
	}
}

func batchResults(t *testing.T, code int, body string) []BatchResultItem {
	t.Helper()
	require.Equal(t, http.StatusCreated, code, body)
	var out BatchResponse
	require.NoError(t, json.Unmarshal([]byte(body), &out))
	return out.Results
}

func TestBatchRoute_ReadsSnakeCaseAndIgnoresUnknownMembers(t *testing.T) {
	pool := testpg.Pool(t)
	post := eventRoutes(t, &State{Repo: event.NewRepository(pool)})
	id := tsid.GenerateUntyped()
	code, body := post("/api/events/batch", `{"items":[{"id":"`+id+`","event_type":"snake:a:b:c","spec_version":"1.1","correlation_id":"corr",
			"deduplication_id":"d-`+id+`","message_group":"g","context_data":[{"key":"k","value":"v"}],"data":{"a":1},"not_a_member":{"x":1}}]}`)
	res := batchResults(t, code, body)
	require.Len(t, res, 1)
	require.Equal(t, "SUCCESS", res[0].Status, res[0].Error)
	var typ, spec, corr, dedup, group string
	require.NoError(t, pool.QueryRow(t.Context(), `SELECT type, spec_version, correlation_id, deduplication_id, message_group FROM msg_events WHERE id = $1`, id).
		Scan(&typ, &spec, &corr, &dedup, &group))
	assert.Equal(t, []string{"snake:a:b:c", "1.1", "corr", "d-" + id, "g"}, []string{typ, spec, corr, dedup, group})
}

func TestBatchRoute_ABadItemDoesNotHoldUpTheOthers(t *testing.T) {
	pool := testpg.Pool(t)
	post := eventRoutes(t, &State{Repo: event.NewRepository(pool)})
	good := []string{tsid.GenerateUntyped(), tsid.GenerateUntyped()}
	item := func(id, more string) string { return `{"id":"` + id + `","type":"bad:a:b:c",` + more + `}` }
	bad := []struct{ item, why string }{
		{item("12345678901234", `"data":1`), "id may have at most 13 characters"},
		{item("B1", `"data":{"a":"\u0000"}`), "the data cannot be stored: "},
		{item("B2", `"data":{"a":"\ud800"}`), "the data cannot be stored: "},
		{item("B4", `"data":1,"subject":"\u0000"`), "subject contains a NUL character"},
		{`{"id":"B5","type":"bad:` + strings.Repeat("x", 101) + `:b:c","data":1}`, "each part of type may have at most 100 characters"},
	}
	items := []string{item(good[0], `"data":1,"deduplicationId":"bad-items"`)}
	for _, b := range bad {
		items = append(items, b.item)
	}
	items = append(items, item(good[1], `"data":2`))
	code, body := post("/api/events/batch", `{"items":[`+strings.Join(items, ",")+`]}`)
	res := batchResults(t, code, body)
	require.Len(t, res, len(items))
	assert.Equal(t, BatchResultItem{ID: good[0], Status: "SUCCESS"}, res[0])
	assert.Equal(t, BatchResultItem{ID: good[1], Status: "SUCCESS"}, res[len(res)-1])
	for i, b := range bad {
		assert.Equal(t, "BAD_REQUEST", res[i+1].Status, b.item)
		assert.Contains(t, res[i+1].Error, b.why)
	}
	var n int
	require.NoError(t, pool.QueryRow(t.Context(), `SELECT count(*) FROM msg_events WHERE type LIKE 'bad:%'`).Scan(&n))
	assert.Equal(t, 2, n)

	// Only bad ones, and one on its own.
	code, body = post("/api/events/batch", `{"items":[`+bad[1].item+`]}`)
	res = batchResults(t, code, body)
	assert.Equal(t, "BAD_REQUEST", res[0].Status)
	for _, b := range []string{`"data":{"a":"\u0000"}`, `"data":1,"subject":"\u0000"`} {
		code, body = post("/api/events", `{"eventType":"bad:a:b:c",`+b+`}`)
		assert.Equal(t, http.StatusBadRequest, code, body)
		assert.Contains(t, body, "VALIDATION")
	}
}

// JSONB writes 1e3 as 1000: the event sent again was taken for another one
// under its id, and stored a second time.
func TestBatchRoute_ANumberWithAnExponentSentAgain(t *testing.T) {
	pool := testpg.Pool(t)
	post := eventRoutes(t, &State{Repo: event.NewRepository(pool)})
	id := tsid.GenerateUntyped()
	for range 2 {
		code, body := post("/api/events/batch", `{"items":[{"id":"`+id+`","type":"exp:a:b:c","data":{"a":1e3,"b":-0}}]}`)
		require.Equal(t, "SUCCESS", batchResults(t, code, body)[0].Status)
	}
	var n int
	require.NoError(t, pool.QueryRow(t.Context(), `SELECT count(*) FROM msg_events WHERE id = $1`, id).Scan(&n))
	assert.Equal(t, 1, n)
}
