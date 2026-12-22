//go:build integration

package api_test

import (
	"bytes"
	"context"
	"encoding/json"
	"net/http"
	"net/http/httptest"
	"testing"
	"time"

	"github.com/go-chi/chi/v5"
	"github.com/jackc/pgx/v5/pgxpool"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	pm "github.com/logres-io/logres/internal/platform/processmanager"
	"github.com/logres-io/logres/internal/platform/seed"
	"github.com/logres-io/logres/internal/platform/shared/auth"
	"github.com/logres-io/logres/internal/testpg"
	"github.com/logres-io/logres/internal/tsid"
)

// appServicePerms is everything the built-in application service role grants.
func appServicePerms(t *testing.T) []string {
	t.Helper()
	for _, r := range seed.PlatformRoles() {
		if r.Name == "platform:application-service" {
			return r.Permissions
		}
	}
	t.Fatal("no application-service role")
	return nil
}

func call(t *testing.T, r chi.Router, ac *auth.AuthContext, method, path string, body any) (int, string, []byte) {
	t.Helper()
	var buf bytes.Buffer
	if body != nil {
		require.NoError(t, json.NewEncoder(&buf).Encode(body))
	}
	req := httptest.NewRequest(method, path, &buf)
	rec := httptest.NewRecorder()
	r.ServeHTTP(rec, req.WithContext(auth.WithContext(req.Context(), ac)))
	var e struct {
		Code string `json:"code"`
	}
	if rec.Code >= 300 {
		_ = json.Unmarshal(rec.Body.Bytes(), &e)
	}
	return rec.Code, e.Code, rec.Body.Bytes()
}

const (
	accOrders, accBilling = "pmacc-orders", "pmacc-billing"
	ordersScenario        = accOrders + ":sales:lifecycle"
	billingScenario       = accBilling + ":pay:lifecycle"
	ordersFlow            = accOrders + ":sales:flow"
	ordersPlain           = accOrders + ":sales:plain"
	billingFlow           = accBilling + ":pay:flow"
	partnerFlow           = accBilling + ":sales:partner" // billing's, written for orders' scenario
	accAcme, accOther     = "pmacc-acme", "pmacc-other"   // client identifiers
	pmBase                = "/api/process-managers"
)

// access is two applications, each with a scenario, a manager and instances
// for two clients, and one manager of billing written for orders' scenario.
type access struct {
	t           *testing.T
	pool        *pgxpool.Pool
	r           chi.Router
	orders      string
	billing     string
	acme, other string // client ids
	// Instance ids.
	ordersAcme, ordersOther, billingAcme, partnerAcme string

	app, appOfAcme, billingApp, unbound, noPermission *auth.AuthContext
	user, anchor                                      *auth.AuthContext
}

func newAccess(t *testing.T) *access {
	t.Helper()
	ctx := context.Background()
	a := &access{
		t: t, pool: testpg.Pool(t), r: router(t),
		orders: testpg.EnsureApplication(t, accOrders), billing: testpg.EnsureApplication(t, accBilling),
	}
	exec := func(q string, args ...any) {
		_, err := a.pool.Exec(ctx, q, args...)
		require.NoError(t, err)
	}
	exec(`DELETE FROM pm_scenario_bindings`)
	exec(`DELETE FROM pm_instances`)
	exec(`DELETE FROM pm_versions WHERE manager_id IN (SELECT id FROM pm_managers WHERE code LIKE 'pmacc-%')`)
	exec(`DELETE FROM pm_managers WHERE code LIKE 'pmacc-%'`)
	exec(`DELETE FROM pm_scenarios WHERE code LIKE 'pmacc-%'`)
	client := func(identifier string) (id string) {
		require.NoError(t, a.pool.QueryRow(ctx, `INSERT INTO tnt_clients (id, name, identifier) VALUES ($1, $2, $2)
			ON CONFLICT (identifier) DO UPDATE SET name = EXCLUDED.name RETURNING id`, tsid.Generate(tsid.Client), identifier).Scan(&id))
		return id
	}
	a.acme, a.other = client(accAcme), client(accOther)

	perms := appServicePerms(t)
	account := func(scope auth.Scope, clients, apps, perms []string) *auth.AuthContext {
		return &auth.AuthContext{
			PrincipalID: "prn_pmacc_app", PrincipalType: auth.PrincipalTypeService,
			Scope: scope, Clients: clients, Applications: apps, Permissions: perms,
		}
	}
	a.app = account(auth.ScopeAnchor, nil, []string{a.orders}, perms)
	a.appOfAcme = account(auth.ScopeClient, []string{a.acme}, []string{a.orders}, perms)
	a.billingApp = account(auth.ScopeAnchor, nil, []string{a.billing}, perms)
	a.unbound = account(auth.ScopeAnchor, nil, nil, perms)
	a.noPermission = account(auth.ScopeAnchor, nil, []string{a.orders}, []string{"platform:application-service:event:view"})
	general := []string{"platform:messaging:process:view", "platform:messaging:process:create", "platform:messaging:process:update"}
	// Bound to no application: the general permission is not confined to one.
	a.user = &auth.AuthContext{
		PrincipalID: "prn_pmacc_user", PrincipalType: auth.PrincipalTypeUser,
		Scope: auth.ScopeClient, Clients: []string{a.acme}, Permissions: general,
	}
	a.anchor = &auth.AuthContext{
		PrincipalID: "prn_pmacc_anchor", PrincipalType: auth.PrincipalTypeUser,
		Scope: auth.ScopeAnchor, AllApplications: true, Permissions: general,
	}

	for _, sc := range []struct{ code, dispatch string }{{ordersScenario, accOrders + ":notify"}, {billingScenario, accBilling + ":notify"}} {
		a.want(a.anchor, http.MethodPost, pmBase+"/scenarios", map[string]any{
			"code": sc.code, "name": "Lifecycle", "allowedDispatchCodes": []string{sc.dispatch},
		}, http.StatusOK, "")
	}
	for _, m := range []struct{ code, scenario string }{
		{ordersFlow, ordersScenario}, {ordersPlain, ""}, {billingFlow, billingScenario}, {partnerFlow, ordersScenario},
	} {
		a.want(a.anchor, http.MethodPost, pmBase, a.manager(m.code, m.scenario), http.StatusCreated, "")
	}
	instance := func(manager, scenario, client string) string {
		id := tsid.Generate(tsid.ProcessManagerInstance)
		exec(`INSERT INTO pm_instances (id, created_at, client_id, manager_id, manager_code, manager_version, scenario_code,
				status, current_state, correlation_id, data, updated_at)
			SELECT $1::text, $2::timestamptz, $3::text, id, code, 1, NULLIF($5::text, ''), 'ACTIVE', 'open', $1::text, '{"note":"do-not-leak"}', $2::timestamptz FROM pm_managers WHERE code = $4`,
			id, time.Now().UTC(), client, manager, scenario)
		return id
	}
	a.ordersAcme, a.ordersOther = instance(ordersFlow, ordersScenario, a.acme), instance(ordersFlow, ordersScenario, a.other)
	a.billingAcme, a.partnerAcme = instance(billingFlow, billingScenario, a.acme), instance(partnerFlow, ordersScenario, a.acme)
	return a
}

// manager is a registration of a GLOBAL manager that sends its own
// application's job.
func (a *access) manager(code, scenario string) map[string]any {
	return map[string]any{"graph": graph(code, scenario, pm.AvailabilityGlobal,
		pm.DispatchTargetSpec{Code: pm.CodeApplication(code) + ":notify"})}
}

func (a *access) want(ac *auth.AuthContext, method, path string, body any, status int, code string) []byte {
	a.t.Helper()
	gotStatus, gotCode, raw := call(a.t, a.r, ac, method, path, body)
	assert.Equal(a.t, status, gotStatus, "%s %s: %s", method, path, raw)
	assert.Equal(a.t, code, gotCode, "%s %s", method, path)
	return raw
}

// items are the listed codes (or ids, for instances) and the total.
func (a *access) items(ac *auth.AuthContext, path string) ([]string, int64) {
	a.t.Helper()
	var out struct {
		Items []struct {
			ID     string `json:"id"`
			Code   string `json:"code"`
			Status string `json:"status"`
		} `json:"items"`
		Total int64 `json:"total"`
	}
	require.NoError(a.t, json.Unmarshal(a.want(ac, http.MethodGet, path, nil, http.StatusOK, ""), &out))
	got := []string{}
	for _, it := range out.Items {
		if it.Code != "" {
			got = append(got, it.Code)
		} else {
			got = append(got, it.ID)
		}
	}
	return got, out.Total
}

const forbidden, notFoundInstance, notFoundScenario = "FORBIDDEN", "INSTANCE_NOT_FOUND", "SCENARIO_NOT_FOUND"

func TestAppAccess_Lists(t *testing.T) {
	a := newAccess(t)
	lists := func(ac *auth.AuthContext, path string, want ...string) {
		t.Helper()
		got, _ := a.items(ac, path)
		assert.ElementsMatch(t, want, got, path)
	}
	t.Run("scenarios", func(t *testing.T) {
		lists(a.app, pmBase+"/scenarios", ordersScenario)
		lists(a.appOfAcme, pmBase+"/scenarios", ordersScenario)
		lists(a.billingApp, pmBase+"/scenarios", billingScenario)
		lists(a.app, pmBase+"/scenarios?application="+accBilling)
		lists(a.user, pmBase+"/scenarios?application="+accBilling, billingScenario)
		got, _ := a.items(a.anchor, pmBase+"/scenarios")
		assert.Subset(t, got, []string{ordersScenario, billingScenario})
		got, _ = a.items(a.user, pmBase+"/scenarios")
		assert.Subset(t, got, []string{ordersScenario, billingScenario})
	})
	t.Run("managers", func(t *testing.T) {
		lists(a.app, pmBase, ordersFlow, ordersPlain)
		lists(a.appOfAcme, pmBase, ordersFlow, ordersPlain)
		lists(a.billingApp, pmBase, billingFlow, partnerFlow)
		lists(a.app, pmBase+"?application="+accBilling)
		lists(a.app, pmBase+"?scenario="+billingScenario)
		lists(a.app, pmBase+"?scenario="+ordersScenario, ordersFlow)
		lists(a.user, pmBase+"?scenario="+ordersScenario, ordersFlow, partnerFlow)
		lists(a.anchor, pmBase+"?application="+accBilling, billingFlow, partnerFlow)
	})
	t.Run("instances", func(t *testing.T) {
		instances := func(ac *auth.AuthContext, query string, total int64, want ...string) {
			t.Helper()
			got, n := a.items(ac, pmBase+"/instances"+query)
			assert.ElementsMatch(t, want, got, query)
			assert.Equal(t, total, n, "total of %q", query)
		}
		instances(a.app, "", 2, a.ordersAcme, a.ordersOther)
		instances(a.app, "?clientId="+a.acme, 1, a.ordersAcme)
		instances(a.app, "?status=ACTIVE&scenarioCode="+ordersScenario, 2, a.ordersAcme, a.ordersOther)
		instances(a.app, "?managerCode="+billingFlow, 0)
		instances(a.app, "?correlationKey="+a.billingAcme, 0)
		instances(a.app, "?limit=1", 2, a.ordersOther)
		instances(a.app, "?limit=1&offset=1", 2, a.ordersAcme)
		instances(a.app, "?limit=1&offset=2", 2)
		instances(a.appOfAcme, "", 1, a.ordersAcme)
		instances(a.billingApp, "", 2, a.billingAcme, a.partnerAcme)
		instances(a.user, "", 3, a.ordersAcme, a.billingAcme, a.partnerAcme)
		instances(a.anchor, "", 4, a.ordersAcme, a.ordersOther, a.billingAcme, a.partnerAcme)
		a.want(a.appOfAcme, http.MethodGet, pmBase+"/instances?clientId="+a.other, nil, http.StatusForbidden, forbidden)
	})
	for _, path := range []string{"/scenarios", "", "/instances"} {
		a.want(a.noPermission, http.MethodGet, pmBase+path, nil, http.StatusForbidden, forbidden)
		a.want(a.unbound, http.MethodGet, pmBase+path, nil, http.StatusForbidden, forbidden)
		a.want(nil, http.MethodGet, pmBase+path, nil, http.StatusForbidden, forbidden)
	}
}

func TestAppAccess_Candidates(t *testing.T) {
	a := newAccess(t)
	path := func(scenario, client string) string {
		return pmBase + "/scenarios/" + scenario + "/candidates?clientId=" + client
	}
	flows := func(ac *auth.AuthContext, path string) (codes []string, resp pm.ScenarioCandidatesResponse) {
		t.Helper()
		require.NoError(t, json.Unmarshal(a.want(ac, http.MethodGet, path, nil, http.StatusOK, ""), &resp))
		for _, c := range resp.Candidates {
			codes = append(codes, c.ManagerCode)
		}
		return codes, resp
	}
	for _, ac := range []*auth.AuthContext{a.app, a.appOfAcme, a.user, a.anchor} {
		got, _ := flows(ac, path(ordersScenario, a.acme))
		assert.ElementsMatch(t, []string{ordersFlow, partnerFlow}, got,
			"a scenario lists every flow the client may select, another application's too")
	}
	got, _ := flows(a.user, path(billingScenario, a.acme))
	assert.Equal(t, []string{billingFlow}, got)

	// Another application's scenario and one that does not exist: one answer.
	_, _, theirs := call(t, a.r, a.app, http.MethodGet, path(billingScenario, a.acme), nil)
	_, _, none := call(t, a.r, a.app, http.MethodGet, path(accBilling+":pay:none", a.acme), nil)
	assert.Equal(t, string(none), string(theirs))
	a.want(a.app, http.MethodGet, path(billingScenario, a.acme), nil, http.StatusNotFound, notFoundScenario)
	// Billing's flow serves orders' scenario; the scenario is still not billing's.
	a.want(a.billingApp, http.MethodGet, path(ordersScenario, a.acme), nil, http.StatusNotFound, notFoundScenario)

	a.want(a.appOfAcme, http.MethodGet, path(ordersScenario, a.other), nil, http.StatusForbidden, forbidden)
	a.want(a.noPermission, http.MethodGet, path(ordersScenario, a.acme), nil, http.StatusForbidden, forbidden)
	a.want(a.unbound, http.MethodGet, path(ordersScenario, a.acme), nil, http.StatusForbidden, forbidden)
}

func TestAppAccess_OneInstance(t *testing.T) {
	a := newAccess(t)
	path := func(id string) string { return pmBase + "/instances/" + id }
	for _, ac := range []*auth.AuthContext{a.app, a.appOfAcme, a.user, a.anchor} {
		body := a.want(ac, http.MethodGet, path(a.ordersAcme), nil, http.StatusOK, "")
		assert.NotContains(t, string(body), "do-not-leak")
	}
	// Billing's flow, run for orders' scenario, is billing's.
	for _, id := range []string{a.billingAcme, a.partnerAcme, "pmi_none"} {
		a.want(a.app, http.MethodGet, path(id), nil, http.StatusNotFound, notFoundInstance)
		a.want(a.app, http.MethodGet, path(id)+"?includePayload=true", nil, http.StatusNotFound, notFoundInstance)
	}
	a.want(a.billingApp, http.MethodGet, path(a.partnerAcme), nil, http.StatusOK, "")
	a.want(a.unbound, http.MethodGet, path(a.ordersAcme), nil, http.StatusNotFound, notFoundInstance)
	a.want(a.user, http.MethodGet, path(a.billingAcme), nil, http.StatusOK, "")
	a.want(a.appOfAcme, http.MethodGet, path(a.ordersOther), nil, http.StatusForbidden, forbidden)
	a.want(a.noPermission, http.MethodGet, path(a.ordersAcme), nil, http.StatusForbidden, forbidden)

	a.want(a.app, http.MethodGet, path(a.ordersAcme)+"?includePayload=true", nil, http.StatusForbidden, "PAYLOAD_FORBIDDEN")
	revealed := a.want(a.user, http.MethodGet, path(a.ordersAcme)+"?includePayload=true", nil, http.StatusOK, "")
	assert.Contains(t, string(revealed), "do-not-leak")
}

func TestAppAccess_Register(t *testing.T) {
	a := newAccess(t)
	mine, theirs := accOrders+":sales:new", accBilling+":pay:new"
	scoped := func(code string, clients ...string) map[string]any {
		g := graph(code, "", pm.AvailabilityClientScoped, pm.DispatchTargetSpec{Code: accOrders + ":notify"})
		g["dispatchTargets"] = []any{}
		g["triggers"].([]map[string]any)[0]["transition"] = map[string]any{"to": "done"}
		return map[string]any{"graph": g, "scopedClientIds": clients}
	}

	a.want(a.app, http.MethodPost, pmBase, a.manager(theirs, ""), http.StatusForbidden, forbidden)
	a.want(a.app, http.MethodPost, pmBase, a.manager(billingFlow, ""), http.StatusForbidden, forbidden)
	body := a.manager(theirs, "")
	body["applicationId"], body["applicationCode"] = a.orders, accOrders
	a.want(a.app, http.MethodPost, pmBase, body, http.StatusForbidden, forbidden)
	a.want(a.noPermission, http.MethodPost, pmBase, a.manager(mine, ""), http.StatusForbidden, forbidden)
	a.want(a.unbound, http.MethodPost, pmBase, a.manager(mine, ""), http.StatusForbidden, forbidden)
	a.want(a.appOfAcme, http.MethodPost, pmBase, scoped(mine, a.other), http.StatusForbidden, forbidden)
	a.want(a.appOfAcme, http.MethodPost, pmBase, a.manager(mine, ""), http.StatusForbidden, forbidden)
	var n int
	require.NoError(t, a.pool.QueryRow(context.Background(),
		`SELECT count(*) FROM pm_managers WHERE code = ANY($1)`, []string{mine, theirs}).Scan(&n))
	require.Zero(t, n, "nothing refused was stored")

	a.want(a.appOfAcme, http.MethodPost, pmBase, scoped(mine, a.acme), http.StatusCreated, "")
	a.want(a.app, http.MethodPost, pmBase, a.manager(mine, ordersScenario), http.StatusCreated, "")
	a.want(a.app, http.MethodPost, pmBase, a.manager(mine, ordersScenario), http.StatusCreated, "") // again, at the next start-up
	a.want(a.anchor, http.MethodPost, pmBase, a.manager(theirs, ""), http.StatusCreated, "")
	writer := *a.user
	writer.Applications = []string{a.orders}
	a.want(&writer, http.MethodPost, pmBase, scoped(accOrders+":sales:user", a.acme), http.StatusCreated, "")

	// The stored manager decides, not the code: one kept under another
	// application than its code names is not the application account's.
	_, err := a.pool.Exec(context.Background(), `UPDATE pm_managers SET application_id = $1, application_code = $2 WHERE code = $3`,
		a.billing, accBilling, mine)
	require.NoError(t, err)
	a.want(a.app, http.MethodPost, pmBase, a.manager(mine, ""), http.StatusForbidden, forbidden)
	a.want(a.anchor, http.MethodPost, pmBase, a.manager(mine, ""), http.StatusCreated, "")
}

// The writes an application's account is not given, on its own resources.
func TestAppAccess_RefusedWrites(t *testing.T) {
	a := newAccess(t)
	binding := "/api/clients/" + a.acme + "/process-scenarios/" + ordersScenario
	scenario := map[string]any{"code": ordersScenario, "name": "Renamed"}
	event := map[string]any{"eventType": accOrders + ":sales:order:placed", "clientId": a.acme, "data": map[string]any{"orderId": "1"}}
	timeout := map[string]any{"instanceId": a.ordersAcme}
	bind := map[string]any{"managerCode": ordersFlow}
	cancel := pmBase + "/instances/" + a.ordersAcme + "/cancel"

	a.want(a.anchor, http.MethodPut, binding, map[string]any{"managerCode": partnerFlow}, http.StatusOK, "")
	for _, ac := range []*auth.AuthContext{a.app, a.appOfAcme, a.billingApp, a.unbound, a.noPermission} {
		a.want(ac, http.MethodPost, pmBase+"/scenarios", scenario, http.StatusForbidden, forbidden)
		a.want(ac, http.MethodPost, pmBase+"/deliver", event, http.StatusForbidden, forbidden)
		a.want(ac, http.MethodPost, pmBase+"/timeout", timeout, http.StatusForbidden, forbidden)
	}
	var bound, status, name string
	var instances int
	require.NoError(t, a.pool.QueryRow(context.Background(), `
		SELECT (SELECT m.code FROM pm_scenario_bindings b JOIN pm_managers m ON m.id = b.manager_id WHERE b.client_id = $1),
		       (SELECT status FROM pm_instances WHERE id = $2), (SELECT name FROM pm_scenarios WHERE code = $3),
		       (SELECT count(*) FROM pm_instances)`, a.acme, a.ordersAcme, ordersScenario).Scan(&bound, &status, &name, &instances))
	assert.Equal(t, []any{partnerFlow, "ACTIVE", "Lifecycle", 4}, []any{bound, status, name, instances}, "nothing changed")

	// A client's user with the general permission, and an anchor, as before.
	a.want(a.user, http.MethodPost, pmBase+"/scenarios", scenario, http.StatusForbidden, forbidden) // anchors only
	a.want(a.user, http.MethodPost, pmBase+"/deliver", event, http.StatusForbidden, "PERMISSION_REQUIRED")
	other := "/api/clients/" + a.other + "/process-scenarios/" + ordersScenario
	a.want(a.user, http.MethodPut, other, bind, http.StatusForbidden, forbidden)
	a.want(a.user, http.MethodPost, pmBase+"/instances/"+a.ordersOther+"/cancel", nil, http.StatusForbidden, forbidden)
	a.want(a.anchor, http.MethodPost, pmBase+"/scenarios", scenario, http.StatusOK, "")
	for _, ac := range []*auth.AuthContext{a.user, a.anchor} {
		a.want(ac, http.MethodPut, binding, bind, http.StatusOK, "")
		a.want(ac, http.MethodDelete, binding, nil, http.StatusNoContent, "")
		a.want(ac, http.MethodPost, pmBase+"/timeout", timeout, http.StatusOK, "")
	}
	a.want(a.user, http.MethodPost, cancel, nil, http.StatusNoContent, "")
	a.want(a.anchor, http.MethodPost, pmBase+"/instances/"+a.billingAcme+"/cancel", nil, http.StatusNoContent, "")
}

// An application's account selects and clears a client's flow for its own scenarios.
func TestAppAccess_Bind(t *testing.T) {
	a := newAccess(t)
	path := func(client, scenario string) string {
		return "/api/clients/" + client + "/process-scenarios/" + scenario
	}
	bind := func(manager string) map[string]any { return map[string]any{"managerCode": manager} }
	bound := func() string {
		t.Helper()
		var got string
		require.NoError(t, a.pool.QueryRow(context.Background(), `SELECT COALESCE(string_agg(b.client_id || '=' || m.code || ' by ' || b.bound_by, ',' ORDER BY m.code), '')
			FROM pm_scenario_bindings b JOIN pm_managers m ON m.id = b.manager_id`).Scan(&got))
		return got
	}
	// Another application's scenario, though billing's own flow serves it, and an account bound to none.
	for _, c := range []struct {
		ac       *auth.AuthContext
		scenario string
	}{{a.app, billingScenario}, {a.app, accOrders + ":sales:none"}, {a.billingApp, ordersScenario}, {a.unbound, ordersScenario}} {
		a.want(c.ac, http.MethodPut, path(a.acme, c.scenario), bind(partnerFlow), http.StatusNotFound, notFoundScenario)
		a.want(c.ac, http.MethodDelete, path(a.acme, c.scenario), nil, http.StatusNotFound, notFoundScenario)
	}
	// Reading and registering do not include it.
	sync := *a.app
	sync.Permissions = []string{"platform:application-service:process:view", "platform:application-service:process:sync", "platform:application-service:process:cancel"}
	for _, ac := range []*auth.AuthContext{&sync, a.noPermission} {
		a.want(ac, http.MethodPut, path(a.acme, ordersScenario), bind(ordersFlow), http.StatusForbidden, forbidden)
		a.want(ac, http.MethodDelete, path(a.acme, ordersScenario), nil, http.StatusForbidden, forbidden)
	}
	a.want(a.appOfAcme, http.MethodPut, path(a.other, ordersScenario), bind(ordersFlow), http.StatusForbidden, forbidden)
	a.want(a.appOfAcme, http.MethodDelete, path(a.other, ordersScenario), nil, http.StatusForbidden, forbidden)
	a.want(a.app, http.MethodPut, path(a.acme, ordersScenario), bind(billingFlow), http.StatusBadRequest, "BINDING_FAILED")
	require.Empty(t, bound(), "nothing refused was stored")
	audited := func() (got string) {
		t.Helper()
		require.NoError(t, a.pool.QueryRow(context.Background(), `SELECT COALESCE(string_agg(operation || ' by ' || principal_id, ',' ORDER BY id), '')
			FROM aud_logs WHERE operation IN ('BindScenarioCommand', 'UnbindScenarioCommand') AND principal_id = 'prn_pmacc_app'`).Scan(&got))
		return got
	}
	// Clearing what was never chosen is a success that records nothing.
	a.want(a.app, http.MethodDelete, path(accAcme, ordersScenario), nil, http.StatusNoContent, "")
	require.Empty(t, audited(), "nothing refused and nothing without effect was audited")

	for _, ac := range []*auth.AuthContext{a.app, a.appOfAcme} {
		for _, flow := range []string{ordersFlow, partnerFlow} {
			a.want(ac, http.MethodPut, path(accAcme, ordersScenario), bind(flow), http.StatusOK, "")
			assert.Equal(t, a.acme+"="+flow+" by prn_pmacc_app", bound())
		}
		a.want(a.billingApp, http.MethodDelete, path(a.acme, ordersScenario), nil, http.StatusNotFound, notFoundScenario)
		require.NotEmpty(t, bound())
		a.want(ac, http.MethodDelete, path(accAcme, ordersScenario), nil, http.StatusNoContent, "")
		assert.Empty(t, bound())
	}
	one := "BindScenarioCommand by prn_pmacc_app,BindScenarioCommand by prn_pmacc_app,UnbindScenarioCommand by prn_pmacc_app"
	assert.Equal(t, one+","+one, audited())
}

// An application's account cancels instances of its own managers.
func TestAppAccess_Cancel(t *testing.T) {
	a := newAccess(t)
	path := func(id string) string { return pmBase + "/instances/" + id + "/cancel" }
	status := func(id string) (got string) {
		t.Helper()
		require.NoError(t, a.pool.QueryRow(context.Background(), `SELECT status FROM pm_instances WHERE id = $1`, id).Scan(&got))
		return got
	}
	// Billing's flow run for orders' scenario is billing's.
	for _, id := range []string{a.billingAcme, a.partnerAcme, "pmi_none"} {
		a.want(a.app, http.MethodPost, path(id), nil, http.StatusNotFound, notFoundInstance)
	}
	a.want(a.unbound, http.MethodPost, path(a.ordersAcme), nil, http.StatusNotFound, notFoundInstance)
	a.want(a.appOfAcme, http.MethodPost, path(a.ordersOther), nil, http.StatusForbidden, forbidden)
	binder := *a.app
	binder.Permissions = []string{"platform:application-service:process:view", "platform:application-service:process:sync", "platform:application-service:process:bind"}
	for _, ac := range []*auth.AuthContext{&binder, a.noPermission} {
		a.want(ac, http.MethodPost, path(a.ordersAcme), nil, http.StatusForbidden, forbidden)
	}
	for _, id := range []string{a.ordersAcme, a.ordersOther, a.billingAcme, a.partnerAcme} {
		require.Equal(t, "ACTIVE", status(id), "nothing refused was cancelled")
	}

	a.want(a.appOfAcme, http.MethodPost, path(a.ordersAcme), map[string]any{"reason": "wrong order"}, http.StatusNoContent, "")
	a.want(a.app, http.MethodPost, path(a.ordersOther), nil, http.StatusNoContent, "")
	a.want(a.billingApp, http.MethodPost, path(a.partnerAcme), nil, http.StatusNoContent, "")
	assert.Equal(t, []string{"CANCELLED", "CANCELLED", "ACTIVE", "CANCELLED"},
		[]string{status(a.ordersAcme), status(a.ordersOther), status(a.billingAcme), status(a.partnerAcme)})
}

// An application's own account saves its scenarios by the sync route.
func TestAppAccess_ScenarioSync(t *testing.T) {
	a := newAccess(t)
	path := func(app string) string { return "/api/applications/" + app + "/process-scenarios/sync" }
	body := func(code string) map[string]any {
		return map[string]any{"scenarios": []any{map[string]any{"code": code, "name": "Synced"}}}
	}
	a.want(a.app, http.MethodPost, path(accOrders), body(ordersScenario), http.StatusOK, "")
	a.want(a.app, http.MethodPost, path(accBilling), body(billingScenario), http.StatusForbidden, forbidden)
	a.want(a.app, http.MethodPost, path(accOrders), body(billingScenario), http.StatusBadRequest, "INVALID_SCENARIO")
	a.want(a.appOfAcme, http.MethodPost, path(accOrders), body(ordersScenario), http.StatusForbidden, forbidden)
	a.want(a.unbound, http.MethodPost, path(accOrders), body(ordersScenario), http.StatusForbidden, forbidden)
	a.want(a.noPermission, http.MethodPost, path(accOrders), body(ordersScenario), http.StatusForbidden, forbidden)
	a.want(a.user, http.MethodPost, path(accOrders), body(ordersScenario), http.StatusForbidden, forbidden)
}

// Every route that takes a client takes its id or its identifier.
func TestAppAccess_ClientByIdentifier(t *testing.T) {
	a := newAccess(t)
	candidates := func(client string) string {
		return pmBase + "/scenarios/" + ordersScenario + "/candidates?clientId=" + client
	}
	binding := func(client string) string { return "/api/clients/" + client + "/process-scenarios/" + ordersScenario }

	for _, ref := range []string{a.acme, accAcme, "PMACC-Acme"} {
		a.want(a.anchor, http.MethodPut, binding(ref), map[string]any{"managerCode": partnerFlow}, http.StatusOK, "")
		var boundTo string
		require.NoError(t, a.pool.QueryRow(context.Background(), `SELECT client_id FROM pm_scenario_bindings`).Scan(&boundTo), "one row for %q", ref)
		assert.Equal(t, a.acme, boundTo, "bound through %q", ref)

		for _, ac := range []*auth.AuthContext{a.app, a.appOfAcme, a.user, a.anchor} {
			var resp pm.ScenarioCandidatesResponse
			require.NoError(t, json.Unmarshal(a.want(ac, http.MethodGet, candidates(ref), nil, http.StatusOK, ""), &resp))
			assert.Equal(t, a.acme, resp.ClientID)
			assert.Equal(t, partnerFlow, resp.ActiveCode, "the client's own choice, through %q", ref)
			_, total := a.items(ac, pmBase+"/instances?managerCode="+ordersFlow+"&clientId="+ref)
			assert.EqualValues(t, 1, total)
		}
		a.want(a.anchor, http.MethodDelete, binding(ref), nil, http.StatusNoContent, "")
		var left int
		require.NoError(t, a.pool.QueryRow(context.Background(), `SELECT count(*) FROM pm_scenario_bindings`).Scan(&left))
		assert.Zero(t, left, "cleared through %q", ref)
	}

	a.want(a.anchor, http.MethodPost, pmBase+"/deliver", map[string]any{
		"eventType": "pmsign-orders:sales:order:placed", "clientId": accAcme, "managerCode": ordersPlain, "data": map[string]any{"orderId": "by-identifier"},
	}, http.StatusOK, "")
	var startedFor string
	require.NoError(t, a.pool.QueryRow(context.Background(),
		`SELECT client_id FROM pm_instances WHERE manager_code = $1`, ordersPlain).Scan(&startedFor))
	assert.Equal(t, a.acme, startedFor)

	// Unknown to an anchor; to anyone else no different from out of reach.
	a.want(a.app, http.MethodGet, candidates("pmacc-none"), nil, http.StatusNotFound, "CLIENT_NOT_FOUND")
	a.want(a.anchor, http.MethodPut, binding("pmacc-none"), map[string]any{"managerCode": ordersFlow}, http.StatusNotFound, "CLIENT_NOT_FOUND")
	for _, ref := range []string{"pmacc-none", accOther, a.other} {
		a.want(a.appOfAcme, http.MethodGet, candidates(ref), nil, http.StatusForbidden, forbidden)
	}
}
