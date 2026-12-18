//go:build integration

package pushgw

import (
	"encoding/json"
	"fmt"
	"net/http"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/principal"
)

// The items of one ingest request reach the log in the order of the request, end to end: the
// request over HTTP, the pushes written in one transaction (in item order, fw_push_outbox ids
// ascending), and the relay moving them to fw_push_log in id order. Two topics interleaved, a
// refused item in the middle (it is left out, the rest keep their order) and a repeated pushId
// (written once, at its first place). The outbox processor relies on it to send a message group's
// consecutive PUSH rows in one request (internal/outbox runsKeepOrder).
func TestIngestKeepsTheOrderOfARequestIntoTheLog(t *testing.T) {
	w := newWorld(t, "alpha")
	n := w.start()
	tok, _ := w.bearer(who{scope: principal.ScopeAnchor, perms: []string{PermIngest}})

	const total = 400
	items := make([]map[string]any, total)
	var want []int // the seqs the log must hold, in order
	for i := range total {
		it := map[string]any{
			"topic":  fmt.Sprintf("alpha:feed:%d", i%2+1),
			"type":   "x.y",
			"data":   map[string]any{"seq": i},
			"pushId": fmt.Sprintf("p-%03d", i),
		}
		switch i {
		case 137:
			it["type"] = "Not A Type" // refused: BAD_REQUEST
		case 250:
			it["pushId"] = "p-010" // a repeat of an earlier push id: SUCCESS, written once
		default:
			want = append(want, i)
		}
		items[i] = it
	}

	res := n.do(request{path: IngestPath, body: map[string]any{"items": items}, header: bearerHeader(tok)})
	require.Equal(t, http.StatusOK, res.status, string(res.body))
	var answer PushBatchResponse
	require.NoError(t, json.Unmarshal(res.body, &answer))
	require.Len(t, answer.Results, total, "positional: one result per item")
	for i, r := range answer.Results {
		switch i {
		case 137:
			assert.Equal(t, statusBadRequest, r.Status, "item %d", i)
		case 250:
			assert.Equal(t, statusSuccess, r.Status, "item %d", i)
			assert.Equal(t, codeDuplicate, r.Code, "item %d", i)
		default:
			assert.Equal(t, statusSuccess, r.Status, "item %d", i)
			assert.Empty(t, r.Code, "item %d", i)
		}
	}

	eventually(t, "the relay moved every push to the log", 10*time.Second, func() bool {
		var outbox, logged int
		require.NoError(t, w.pool.QueryRow(t.Context(),
			`SELECT (SELECT count(*) FROM fw_push_outbox), (SELECT count(*) FROM fw_push_log)`).Scan(&outbox, &logged))
		return outbox == 0 && logged == len(want)
	})
	rows, err := w.pool.Query(t.Context(), `SELECT data FROM fw_push_log ORDER BY id`)
	require.NoError(t, err)
	defer rows.Close()
	var got []int
	for rows.Next() {
		var data string
		require.NoError(t, rows.Scan(&data))
		var d struct {
			Seq int `json:"seq"`
		}
		require.NoError(t, json.Unmarshal([]byte(data), &d))
		got = append(got, d.Seq)
	}
	require.NoError(t, rows.Err())
	assert.Equal(t, want, got, "the log holds the request's pushes in the request's order")
}
