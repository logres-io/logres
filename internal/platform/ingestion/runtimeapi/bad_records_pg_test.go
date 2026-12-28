//go:build integration

package runtimeapi_test

import (
	"net/http"
	"testing"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/ingestion"
)

// A record PostgreSQL would refuse is refused on its own, and the others of its
// request are stored: failing them all would have the runtime send them again.
func TestJobs_BadRecordIsRefusedOnItsOwn(t *testing.T) {
	e := newEnv(t)
	events := e.saveTarget("bad-evt", sqsSource, e.eventTarget(e.eventType(), `,"wrapNonJson":true`), true)
	jobs := e.saveTarget("bad-job", sqsSource, e.makeTargets().target(``), true)
	rt := "rt-" + unique()
	require.Equal(t, http.StatusOK, e.poll(rt, ingestion.ContractVersion).code)

	for _, c := range []struct {
		name, path, count, source string
		payload, why              string
	}{
		{"events", jobsPath(events.ID, rt), `SELECT count(*) FROM msg_events WHERE source = $1`, "ingestion:" + e.app.Code + ":bad-evt", `{"a":"\u0000"}`, "the data cannot be stored"},
		{"jobs", jobsPath(jobs.ID, rt), `SELECT count(*) FROM msg_dispatch_jobs WHERE source = $1`, "ingestion:" + e.app.Code + ":bad-job", "a\x00", "PAYLOAD_NOT_TEXT"},
	} {
		t.Run(c.name, func(t *testing.T) {
			r := e.do(http.MethodPost, c.path, map[string]any{"records": []map[string]any{
				{"payload": `{"n":0}`, "externalId": "b0"},
				{"payload": c.payload, "externalId": "b1"},
				{"payload": `{"n":2}`, "subject": "a\x00"},
				{"payload": `{"n":3}`, "externalId": "b3"},
			}})
			require.Equal(t, http.StatusOK, r.code, r.raw)
			assert.EqualValues(t, 2, r.json["created"])
			res := r.list("results")
			require.Len(t, res, 4)
			assert.Contains(t, res[1]["error"], c.why)
			assert.Contains(t, res[2]["error"], "subject contains a NUL character")
			for _, n := range []int{0, 3} {
				assert.NotEmpty(t, res[n]["id"])
				assert.NotContains(t, res[n], "error")
			}
			assert.Equal(t, 2, e.count(c.count, c.source))
		})
	}
}
