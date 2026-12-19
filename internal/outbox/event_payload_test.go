package outbox

import (
	"context"
	"encoding/json"
	"io"
	"net/http"
	"net/http/httptest"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/tsid"
)

// An EVENT payload names no id (no SDK writes one): it is sent with the row's
// id when that is a Unix-epoch TSID, so the platform stores the event under it
// and answers a batch sent again with the events already made (owner ruling
// 2026-12-19). A payload with an id keeps it; a row id that is not such a TSID
// adds nothing, and the rest of the payload is forwarded as written.
func TestSendBatch_EventGetsTheRowIDWhenItHasNone(t *testing.T) {
	rowID := tsid.GenerateUntyped()
	body := `{"specVersion":"1.0","type":"shop:sales:order:placed","data":"{\"orderId\":\"o-1\"}","deduplicationId":"order-placed:o-1"}`
	items := []Item{
		{ID: rowID, ItemType: common.OutboxItemEvent, Payload: json.RawMessage(body)},
		{ID: tsid.GenerateUntyped(), ItemType: common.OutboxItemEvent, Payload: json.RawMessage(`{"id":"0EV0000000001","type":"shop:sales:order:placed","data":"{}"}`)},
		{ID: "ob-3", ItemType: common.OutboxItemEvent, Payload: json.RawMessage(body)},
	}
	var got []byte
	srv := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		assert.Equal(t, "/api/events/batch", r.URL.Path)
		got, _ = io.ReadAll(r.Body)
		results := make([]map[string]any, len(items))
		for i := range items {
			results[i] = map[string]any{"id": "e", "status": "SUCCESS"}
		}
		w.WriteHeader(http.StatusCreated)
		_ = json.NewEncoder(w).Encode(map[string]any{"results": results})
	}))
	defer srv.Close()
	out := NewHTTPDispatcher(srv.URL, "", 5*time.Second).SendBatch(context.Background(), items)
	for _, it := range items {
		require.Equal(t, common.OutboxSuccess, out[it.ID].Status, out[it.ID].Message)
	}
	var req struct {
		Items []map[string]json.RawMessage `json:"items"`
	}
	require.NoError(t, json.Unmarshal(got, &req), "%s", got)
	require.Len(t, req.Items, 3)
	id := func(i int) string {
		var s string
		if raw, ok := req.Items[i]["id"]; ok {
			require.NoError(t, json.Unmarshal(raw, &s))
		}
		return s
	}
	assert.Equal(t, rowID, id(0), "the row id names the event")
	assert.Equal(t, "0EV0000000001", id(1), "a payload's own id is kept")
	assert.Empty(t, id(2), "a row id that is not a TSID is not sent")
	assert.JSONEq(t, `"order-placed:o-1"`, string(req.Items[0]["deduplicationId"]), "the rest is forwarded as written")
	assert.JSONEq(t, `"{\"orderId\":\"o-1\"}"`, string(req.Items[0]["data"]))
}
