//go:build integration

package sdk

import (
	"encoding/json"
	"net/http"
	"strings"
	"testing"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/shared/auth"
	"github.com/logres-io/logres/internal/platform/shared/payloadstore/payloadtest"
	"github.com/logres-io/logres/internal/tsid"
)

// A job PostgreSQL would refuse is refused on its own, and the others of its
// batch are stored: failing them all would have an outbox send them for ever.
func TestDispatchJobRoutes_BadJobIsRefusedOnItsOwn(t *testing.T) {
	store := payloadtest.NewCountingStore()
	rig := newJobRig(t, store, payloadtest.Service(t, store))
	code := "sdkbad:" + strings.ToLower(tsid.GenerateUntyped()) + ":job"
	long := strings.Repeat("x", 501)
	bad := []struct{ name, item, why string }{
		{"subject", jobItem(code, "{}", `,"subject":"`+long+`"`), "subject may have at most 500 characters"},
		{"group", jobItem(code, "{}", `,"messageGroup":"`+long[:201]+`"`), "messageGroup may have at most 200 characters"},
		{"id", jobItem(code, "{}", `,"id":"01234567890123"`), "id may have at most 13 characters"},
		{"content type", jobItem(code, "{}", `,"payloadContentType":"`+long[:101]+`"`), "payloadContentType may have at most 100 characters"},
		{"code part", jobItem("a:"+long[:101]+":b:c", "{}", ""), "each part of code may have at most 100 characters"},
		{"timeout", jobItem(code, "{}", `,"timeoutSeconds":3000000000`), "timeoutSeconds is too large"},
		{"NUL subject", jobItem(code, "{}", `,"subject":"a\u0000"`), "subject contains a NUL character"},
		{"NUL payload", jobItem(code, "a\x00", ""), "PAYLOAD_NOT_TEXT"},
		{"NUL metadata", jobItem(code, "{}", `,"metadata":[{"key":"k","value":"\u0000"}]`), "metadata[0] contains a NUL character"},
	}
	good := jobItem(code, "{}", `,"subject":"`+strings.Repeat("é", 500)+`"`)
	items := []string{good}
	for _, b := range bad {
		items = append(items, b.item)
	}
	items = append(items, good)

	resp, body := postJSON(t, rig.api+"/api/dispatch-jobs/batch", `{"items":[`+strings.Join(items, ",")+`]}`)
	require.Equal(t, http.StatusCreated, resp.StatusCode, body)
	var out BatchResponse
	require.NoError(t, json.Unmarshal([]byte(body), &out))
	require.Len(t, out.Results, len(items))
	assert.Equal(t, "SUCCESS", out.Results[0].Status, out.Results[0].Error)
	assert.Equal(t, "SUCCESS", out.Results[len(items)-1].Status, out.Results[len(items)-1].Error)
	for i, b := range bad {
		assert.Equal(t, ItemStatusBadRequest, out.Results[i+1].Status, b.name)
		assert.Contains(t, out.Results[i+1].Error, b.why, b.name)
	}
	var n int
	require.NoError(t, rig.pool.QueryRow(t.Context(), `SELECT count(*) FROM msg_dispatch_jobs WHERE code = $1`, code).Scan(&n))
	assert.Equal(t, 2, n)

	for _, b := range bad {
		if b.name == "id" || b.name == "NUL metadata" {
			continue // the single route takes no id, and metadata as a map
		}
		resp, body := postJSON(t, rig.api+"/api/dispatch-jobs", b.item)
		assert.Equal(t, http.StatusBadRequest, resp.StatusCode, "%s: %s", b.name, body)
	}
}

func TestAuditBatchIngest_BadEntryIsRefusedOnItsOwn(t *testing.T) {
	anchor := &auth.AuthContext{
		PrincipalID: "prn_audit_anchor", Scope: auth.ScopeAnchor, AllApplications: true,
		Permissions: []string{"platform:admin:batch:audit-logs-write"},
	}
	sfx := strings.ToLower(tsid.GenerateUntyped())
	first, last, nul := "w_first_"+sfx, "w_last_"+sfx, "w_nul_"+sfx
	results, repo := postAuditBatch(t, anchor, strings.Join([]string{
		auditItem(first, `,"operationData":{"a":1}`),
		auditItem(strings.Repeat("e", 101), ""),
		auditItem(nul, `,"operationData":{"a":"\u0000"}`),
		`{"entityType":"widget","entityId":"w\u0000","operation":"CREATE","principalId":"prn_actor"}`,
		auditItem(last, ""),
	}, ","))
	require.Len(t, results, 5)
	assert.Equal(t, "SUCCESS", results[0].Status, results[0].Error)
	assert.Equal(t, "SUCCESS", results[4].Status, results[4].Error)
	for i, why := range map[int]string{1: "entityId may have at most 100 characters", 2: "operationData cannot be stored", 3: "entityId contains a NUL character"} {
		assert.Equal(t, ItemStatusBadRequest, results[i].Status)
		assert.Contains(t, results[i].Error, why)
	}
	assert.Len(t, storedAudit(t, repo, first), 1)
	assert.Len(t, storedAudit(t, repo, last), 1)
	assert.Empty(t, storedAudit(t, repo, nul))
}
