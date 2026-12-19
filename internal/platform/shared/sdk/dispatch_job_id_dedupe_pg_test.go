//go:build integration

package sdk

import (
	"context"
	"encoding/json"
	"net/http"
	"strings"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/dispatchjob"
	"github.com/logres-io/logres/internal/platform/shared/payloadstore/payloadtest"
	"github.com/logres-io/logres/internal/testpg"
	"github.com/logres-io/logres/internal/tsid"
)

// A dispatch job's id names it (owner ruling 2026-12-19): a TSID id gives the
// job its created_at (dispatchjob.StampCreatedAt), so the same item sent again
// meets its own (id, created_at) and creates nothing, with no second payload
// row or key row; the answer names the job. An id that is not a TSID, or whose
// time no partition holds, is created at arrival, and a resend is a second job.

// tsidAt is a TSID minted at t (the sequence and random bits fixed).
func tsidAt(t time.Time) string {
	return tsid.FromLong(t.UnixMilli()<<22 | 0x2A5)
}

func postBatch(t *testing.T, url string, items ...string) []BatchResultItem {
	t.Helper()
	resp, body := postJSON(t, url+"/api/dispatch-jobs/batch", `{"items":[`+strings.Join(items, ",")+`]}`)
	require.Equal(t, http.StatusCreated, resp.StatusCode, body)
	var out BatchResponse
	require.NoError(t, json.Unmarshal([]byte(body), &out))
	require.Len(t, out.Results, len(items))
	return out.Results
}

type jobCounts struct{ jobs, payloads, keys int }

// countFor counts the rows made for a job id: job rows, the payload rows they
// point at, and idempotency-key rows naming it.
func countFor(t *testing.T, id string) jobCounts {
	t.Helper()
	pool := testpg.Pool(t)
	var c jobCounts
	ctx := context.Background()
	require.NoError(t, pool.QueryRow(ctx, `SELECT count(*) FROM msg_dispatch_jobs WHERE id = $1`, id).Scan(&c.jobs))
	require.NoError(t, pool.QueryRow(ctx, `
		SELECT count(*) FROM msg_payloads p
		 WHERE p.id IN (SELECT payload_id FROM msg_dispatch_jobs WHERE id = $1)`, id).Scan(&c.payloads))
	require.NoError(t, pool.QueryRow(ctx, `SELECT count(*) FROM msg_dispatch_job_keys WHERE job_id = $1`, id).Scan(&c.keys))
	return c
}

func createdAtOf(t *testing.T, id string) []time.Time {
	t.Helper()
	rows, err := testpg.Pool(t).Query(context.Background(), `SELECT created_at FROM msg_dispatch_jobs WHERE id = $1 ORDER BY created_at`, id)
	require.NoError(t, err)
	defer rows.Close()
	var out []time.Time
	for rows.Next() {
		var at time.Time
		require.NoError(t, rows.Scan(&at))
		out = append(out, at.UTC())
	}
	require.NoError(t, rows.Err())
	return out
}

func idItem(code, id, payload, extra string) string {
	return jobItem(code, payload, `,"id":"`+id+`"`+extra)
}

func TestDispatchJobID_BatchSentTwiceIsOneJob(t *testing.T) {
	rig := newJobRig(t, nil, payloadtest.WritingService(t, nil, nil))
	code := "djid:" + strings.ToLower(tsid.GenerateUntyped()) + ":job"
	id := tsid.GenerateUntyped()
	keyed := tsid.GenerateUntyped()
	key := `,"idempotencyKey":"k-` + keyed + `"`
	items := []string{idItem(code, id, `{"n":1}`, ""), idItem(code, keyed, `{"n":2}`, key)}

	first := postBatch(t, rig.api, items...)
	again := postBatch(t, rig.api, items...)
	for i, wantID := range []string{id, keyed} {
		assert.Equal(t, "SUCCESS", first[i].Status, first[i].Error)
		assert.Equal(t, "SUCCESS", again[i].Status, again[i].Error)
		assert.Equal(t, wantID, first[i].ID)
		assert.Equal(t, wantID, again[i].ID, "the resend names the job already made")
	}

	assert.Equal(t, jobCounts{jobs: 1, payloads: 1}, countFor(t, id), "one job, one payload row")
	assert.Equal(t, jobCounts{jobs: 1, payloads: 1, keys: 1}, countFor(t, keyed), "one job, one payload row, one key row")

	idAt, ok := dispatchjob.IDTime(id)
	require.True(t, ok)
	assert.Equal(t, []time.Time{idAt}, createdAtOf(t, id), "created_at is the id's time")
	payloadAt := readJob(t, rig.pool, id).createdAt.UTC()
	assert.Equal(t, idAt, payloadAt)
}

// The same item twice in one batch is one job; two different jobs under one
// id in one batch are both created, the later at its arrival time.
func TestDispatchJobID_RepeatedInOneBatch(t *testing.T) {
	rig := newJobRig(t, nil, payloadtest.WritingService(t, nil, nil))
	code := "djid:" + strings.ToLower(tsid.GenerateUntyped()) + ":job"

	same := tsid.GenerateUntyped()
	r := postBatch(t, rig.api, idItem(code, same, `{"n":1}`, ""), idItem(code, same, `{"n":1}`, ""))
	assert.Equal(t, []BatchResultItem{{ID: same, Status: "SUCCESS"}, {ID: same, Status: "SUCCESS"}}, r)
	assert.Equal(t, jobCounts{jobs: 1, payloads: 1}, countFor(t, same))

	differ := tsid.GenerateUntyped()
	r = postBatch(t, rig.api, idItem(code, differ, `{"first":true}`, ""), idItem(code, differ, `{"second":true}`, ""))
	assert.Equal(t, []BatchResultItem{{ID: differ, Status: "SUCCESS"}, {ID: differ, Status: "SUCCESS"}}, r)
	assert.Equal(t, jobCounts{jobs: 2, payloads: 2}, countFor(t, differ), "a different job under the same id is never lost")
	idAt, _ := dispatchjob.IDTime(differ)
	ats := createdAtOf(t, differ)
	require.Len(t, ats, 2)
	assert.Equal(t, idAt, ats[0], "the earlier item has the id's time")
	assert.True(t, ats[1].After(idAt), "the later one its arrival time")
}

// Two producers minting the same TSID: the second job differs (payload, or
// code), so it is created at its arrival time rather than answered with the
// first.
func TestDispatchJobID_CollisionCreatesBoth(t *testing.T) {
	rig := newJobRig(t, nil, payloadtest.WritingService(t, nil, nil))
	code := "djid:" + strings.ToLower(tsid.GenerateUntyped()) + ":job"
	id := tsid.GenerateUntyped()

	a := postBatch(t, rig.api, idItem(code, id, `{"producer":"a"}`, ""))
	b := postBatch(t, rig.api, idItem(code, id, `{"producer":"b"}`, ""))
	c := postBatch(t, rig.api, idItem(code+":other", id, `{"producer":"a"}`, ""))
	for _, r := range [][]BatchResultItem{a, b, c} {
		assert.Equal(t, []BatchResultItem{{ID: id, Status: "SUCCESS"}}, r)
	}
	assert.Equal(t, jobCounts{jobs: 3, payloads: 3}, countFor(t, id), "no job is lost to the collision")

	again := postBatch(t, rig.api, idItem(code, id, `{"producer":"a"}`, ""))
	assert.Equal(t, []BatchResultItem{{ID: id, Status: "SUCCESS"}}, again)
	assert.Equal(t, 3, countFor(t, id).jobs, "the first job sent again is still the same job")
}

// The singular route takes no id (CreateDispatchJobRequest has none), so it
// mints one: a repeat is deduplicated by its idempotencyKey, as before, and
// the minted id gives the job its created_at.
func TestDispatchJobID_SingularRouteRepeated(t *testing.T) {
	rig := newJobRig(t, nil, payloadtest.WritingService(t, nil, nil))
	code := "djid:" + strings.ToLower(tsid.GenerateUntyped()) + ":job"
	body := `{"code":"` + code + `","targetUrl":"https://target.test/hook","serviceAccountId":"sac_x",` +
		`"payload":"{}","idempotencyKey":"single-` + tsid.GenerateUntyped() + `"}`
	var ids []string
	for range 2 {
		resp, raw := postJSON(t, rig.api+"/api/dispatch-jobs", body)
		require.Equal(t, http.StatusCreated, resp.StatusCode, raw)
		var out CreatedResponse
		require.NoError(t, json.Unmarshal([]byte(raw), &out))
		ids = append(ids, out.ID)
	}
	assert.Equal(t, ids[0], ids[1])
	assert.Equal(t, jobCounts{jobs: 1, payloads: 1, keys: 1}, countFor(t, ids[0]))
	idAt, ok := dispatchjob.IDTime(ids[0])
	require.True(t, ok)
	assert.Equal(t, []time.Time{idAt}, createdAtOf(t, ids[0]))
}

// An id that is not a TSID is created at arrival, as before: each send is a
// job. With an idempotencyKey, the key still holds the resend to one job, even
// though it carries the holder's own id.
func TestDispatchJobID_NotATSIDFallsBackToArrival(t *testing.T) {
	rig := newJobRig(t, nil, payloadtest.WritingService(t, nil, nil))
	code := "djid:" + strings.ToLower(tsid.GenerateUntyped()) + ":job"
	id := "z" + strings.ToLower(tsid.GenerateUntyped()[1:]) // 13 characters, first one above F
	_, ok := dispatchjob.IDTime(id)
	require.False(t, ok)

	before := time.Now().UTC().Add(-time.Second)
	postBatch(t, rig.api, idItem(code, id, `{}`, ""))
	postBatch(t, rig.api, idItem(code, id, `{}`, ""))
	ats := createdAtOf(t, id)
	require.Len(t, ats, 2, "a resend of a non-TSID id is a second job")
	for _, at := range ats {
		assert.True(t, at.After(before), "arrival time")
	}

	keyedID := "kk-" + strings.ToLower(tsid.GenerateUntyped())[:10]
	key := `,"idempotencyKey":"nt-` + tsid.GenerateUntyped() + `"`
	r1 := postBatch(t, rig.api, idItem(code, keyedID, `{}`, key))
	r2 := postBatch(t, rig.api, idItem(code, keyedID, `{}`, key))
	assert.Equal(t, keyedID, r1[0].ID)
	assert.Equal(t, keyedID, r2[0].ID)
	assert.Equal(t, jobCounts{jobs: 1, payloads: 1, keys: 1}, countFor(t, keyedID), "the key holds the resend to one job")
}

// A TSID whose time no partition holds (migration 019 makes this month - 1
// through + 12; nothing here runs the partition manager) is created at
// arrival: inserting it under its own time would fail the batch.
func TestDispatchJobID_OutsideThePartitionsFallsBackToArrival(t *testing.T) {
	rig := newJobRig(t, nil, payloadtest.WritingService(t, nil, nil))
	code := "djid:" + strings.ToLower(tsid.GenerateUntyped()) + ":job"
	for _, at := range []time.Time{time.Now().AddDate(-2, 0, 0), time.Now().AddDate(3, 0, 0)} {
		id := tsidAt(at)
		before := time.Now().UTC().Add(-time.Second)
		r := postBatch(t, rig.api, idItem(code, id, `{}`, ""))
		assert.Equal(t, "SUCCESS", r[0].Status, r[0].Error)
		postBatch(t, rig.api, idItem(code, id, `{}`, ""))
		ats := createdAtOf(t, id)
		require.Len(t, ats, 2, "%s: on the fallback a resend is a second job", at)
		assert.True(t, ats[0].After(before), "arrival time, not %s", at)
	}
}
