//go:build integration

package api_test

import (
	"bytes"
	"context"
	"encoding/json"
	"net/http"
	"net/http/httptest"
	"testing"

	"github.com/go-chi/chi/v5"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/application"
	"github.com/logres-io/logres/internal/platform/client"
	"github.com/logres-io/logres/internal/platform/connection"
	"github.com/logres-io/logres/internal/platform/function"
	pm "github.com/logres-io/logres/internal/platform/processmanager"
	pmapi "github.com/logres-io/logres/internal/platform/processmanager/api"
	"github.com/logres-io/logres/internal/platform/processmanager/operations"
	"github.com/logres-io/logres/internal/platform/serviceaccount"
	"github.com/logres-io/logres/internal/platform/shared/auth"
	"github.com/logres-io/logres/internal/testpg"
	"github.com/logres-io/logres/internal/tsid"
)

func router(t *testing.T) chi.Router {
	t.Helper()
	pool := testpg.Pool(t)
	repo := pm.NewRepository(pool)
	apps := application.NewRepository(pool)
	r := chi.NewRouter()
	pmapi.RegisterRoutes(r, &pmapi.State{
		Repo: repo, Coordinator: &pm.Coordinator{Repo: repo}, Apps: apps, Clients: client.NewRepository(pool), UoW: testpg.NewUoW(t),
		Guard: operations.Guard{
			Apps: apps, Connections: connection.NewRepository(pool),
			Accounts: serviceaccount.NewRepository(pool), Functions: function.NewRepository(pool),
		},
	})
	return r
}

type rig struct {
	t *testing.T
	r chi.Router
}

// as sends body as ac and returns the status and error code.
func (g rig) as(ac *auth.AuthContext, path string, body any) (int, string) {
	g.t.Helper()
	var buf bytes.Buffer
	require.NoError(g.t, json.NewEncoder(&buf).Encode(body))
	req := httptest.NewRequest(http.MethodPost, path, &buf)
	rec := httptest.NewRecorder()
	g.r.ServeHTTP(rec, req.WithContext(auth.WithContext(req.Context(), ac)))
	var e struct {
		Code string `json:"code"`
	}
	_ = json.Unmarshal(rec.Body.Bytes(), &e)
	if rec.Code < 300 {
		e.Code = ""
	}
	return rec.Code, e.Code
}

// graph is a one-step manager that emits dt's code.
func graph(code, scenario string, availability pm.Availability, dt pm.DispatchTargetSpec) map[string]any {
	var clientCodes []string
	if availability == pm.AvailabilityClientScoped {
		clientCodes = []string{"acme"}
	}
	return map[string]any{
		"clientCodes":   clientCodes,
		"schemaVersion": 1, "code": code, "name": code, "scenarioCode": scenario, "availability": availability,
		"initialState": "open",
		"states":       map[string]any{"open": map[string]any{}, "done": map[string]any{"terminal": true, "outcome": "COMPLETED"}},
		"triggers": []map[string]any{{
			"eventType": "pmsign-orders:sales:order:placed", "from": []string{"*"}, "whenMissing": "START_IF_MISSING",
			"correlate": []map[string]any{{"key": "order_id", "path": "$.orderId"}}, "mode": "DECLARATIVE",
			"transition": map[string]any{"to": "done", "dispatch": []map[string]any{{"code": dt.Code, "payload": map[string]any{"amount": 1}}}},
		}},
		"dispatchTargets": []pm.DispatchTargetSpec{dt},
	}
}

func TestProcessManagerAPI_WhoseAccountSigns(t *testing.T) {
	pool := testpg.Pool(t)
	ctx := context.Background()
	orders, billing := testpg.EnsureApplication(t, "pmsign-orders"), testpg.EnsureApplication(t, "pmsign-billing")
	g := rig{t, router(t)}
	account := func(app string) string {
		id := tsid.Generate(tsid.ServiceAccount)
		_, err := pool.Exec(ctx, `INSERT INTO iam_service_accounts (id, code, name, application_id) VALUES ($1, $1, $1, $2)`, id, app)
		require.NoError(t, err)
		return id
	}
	connect := func(code, account string) {
		_, err := pool.Exec(ctx, `INSERT INTO msg_connections (id, code, name, service_account_id, status) VALUES ($1, $2, $2, $3, 'ACTIVE')`,
			tsid.Generate(tsid.Connection), code, account)
		require.NoError(t, err)
	}
	connect("pmsign-as-orders", account(orders))
	connect("pmsign-as-billing", account(billing))

	perms := []string{"platform:messaging:process:create", "platform:messaging:process:sync"}
	ordersApp := &auth.AuthContext{PrincipalID: "prn_orders", Scope: auth.ScopeAnchor, Applications: []string{orders}, Permissions: perms}
	developer := &auth.AuthContext{PrincipalID: "prn_dev", Scope: auth.ScopeClient, Clients: []string{"clt_a"}, Applications: []string{orders}, Permissions: perms}
	admin := &auth.AuthContext{PrincipalID: "prn_admin", Scope: auth.ScopeAnchor, AllApplications: true, Permissions: perms}
	register := func(ac *auth.AuthContext, g2 map[string]any, clients ...string) (int, string) {
		return g.as(ac, "/api/process-managers", map[string]any{"graph": g2, "scopedClientIds": clients})
	}
	const mgr, charge, notify = "pmsign-orders:sales:flow", "pmsign-billing:charge", "pmsign-orders:notify"
	const scoped, global = pm.AvailabilityClientScoped, pm.AvailabilityGlobal

	for _, tc := range []struct {
		name string
		ac   *auth.AuthContext
		g    map[string]any
		want string
	}{
		{"another application's code", ordersApp, graph(mgr, "", global, pm.DispatchTargetSpec{Code: charge}), operations.DispatchSignerNotAllowed},
		{
			"another application's code to an address of its choosing", ordersApp,
			graph(mgr, "", global, pm.DispatchTargetSpec{Code: charge, TargetURL: "https://x.example"}), operations.DispatchSignerNotAllowed,
		},
		{
			"own code through a connection that signs as another", ordersApp,
			graph(mgr, "", global, pm.DispatchTargetSpec{Code: notify, Connection: "pmsign-as-billing"}), operations.DispatchSignerNotAllowed,
		},
		{
			"even an all-applications caller", admin,
			graph(mgr, "", global, pm.DispatchTargetSpec{Code: notify, Connection: "pmsign-as-billing"}), operations.DispatchSignerNotAllowed,
		},
		{"another application's manager", ordersApp, graph("pmsign-billing:pay:flow", "", global, pm.DispatchTargetSpec{Code: notify}), "FORBIDDEN"},
		{
			"a client developer signing as the application", developer,
			graph(mgr, "", scoped, pm.DispatchTargetSpec{Code: notify, TargetURL: "https://x.example"}), "APPLICATION_ACCESS_REQUIRED",
		},
	} {
		t.Run("refused: "+tc.name, func(t *testing.T) {
			status, code := register(tc.ac, tc.g, "clt_a")
			assert.Equal(t, http.StatusForbidden, status)
			assert.Equal(t, tc.want, code)
		})
	}
	stored, err := pm.NewRepository(pool).FindManagerByCode(ctx, mgr)
	require.NoError(t, err)
	require.Nil(t, stored, "nothing refused was stored")

	// Another application's code through the manager's own account.
	status, code := register(ordersApp, graph(mgr, "", global, pm.DispatchTargetSpec{Code: charge, Connection: "pmsign-as-orders"}))
	assert.Equal(t, http.StatusCreated, status, code)
	var audits int
	require.NoError(t, pool.QueryRow(ctx, `SELECT count(*) FROM aud_logs WHERE principal_id = 'prn_orders'`).Scan(&audits))
	assert.Equal(t, 1, audits, "a registration is audited")

	t.Run("a mismatched applicationId is refused", func(t *testing.T) {
		status, code := g.as(admin, "/api/process-managers", map[string]any{
			"applicationId": billing, "graph": graph(mgr, "", global, pm.DispatchTargetSpec{Code: notify}),
		})
		assert.Equal(t, http.StatusBadRequest, status)
		assert.Equal(t, "APPLICATION_MISMATCH", code)
	})

	t.Run("a client's caller may not replace a GLOBAL manager", func(t *testing.T) {
		quiet := graph(mgr, "", scoped, pm.DispatchTargetSpec{Code: notify})
		quiet["dispatchTargets"] = []any{}
		quiet["triggers"].([]map[string]any)[0]["transition"] = map[string]any{"to": "done"}
		status, code := register(developer, quiet, "clt_a")
		assert.Equal(t, http.StatusForbidden, status, code)
		quiet["code"] = "pmsign-orders:sales:quiet"
		status, code = register(developer, quiet, "clt_a")
		assert.Equal(t, http.StatusCreated, status, "one that sends nothing is still a developer's to write: %s", code)
	})

	t.Run("a scenario is the other application's consent", func(t *testing.T) {
		const sc = "pmsign-orders:sales:lifecycle"
		scenario := map[string]any{"code": sc, "name": "L", "inputEventTypes": []string{}, "allowedDispatchCodes": []string{charge}}
		status, code := g.as(ordersApp, "/api/process-managers/scenarios", scenario)
		assert.Equal(t, http.StatusForbidden, status)
		assert.Equal(t, operations.DispatchNotAllowed, code)
		status, code = g.as(developer, "/api/process-managers/scenarios", map[string]any{"code": sc, "name": "L"})
		assert.Equal(t, http.StatusForbidden, status, code)

		status, code = g.as(admin, "/api/process-managers/scenarios", scenario)
		require.Equal(t, http.StatusOK, status, code)
		// Its application's own sync keeps what was allowed.
		status, code = g.as(ordersApp, "/api/applications/pmsign-orders/process-scenarios/sync", map[string]any{"scenarios": []any{scenario}})
		assert.Equal(t, http.StatusOK, status, code)

		status, code = register(ordersApp, graph(mgr, sc, global, pm.DispatchTargetSpec{Code: charge}))
		assert.Equal(t, http.StatusCreated, status, code)
		status, code = register(ordersApp, graph(mgr, sc, global, pm.DispatchTargetSpec{Code: charge, TargetURL: "https://x.example"}))
		assert.Equal(t, http.StatusForbidden, status)
		assert.Equal(t, operations.DispatchSignerNotAllowed, code)
	})

	t.Run("deliver needs the right to publish the event", func(t *testing.T) {
		ev := func(typ string) map[string]any {
			return map[string]any{"eventType": typ, "clientId": "clt_a", "data": map[string]any{"orderId": "1"}}
		}
		const placed = "pmsign-orders:sales:order:placed"
		status, _ := g.as(developer, "/api/process-managers/deliver", ev(placed))
		assert.Equal(t, http.StatusForbidden, status, "writing definitions is not publishing")
		status, _ = g.as(ordersApp, "/api/process-managers/deliver", ev("pmsign-billing:pay:invoice:paid"))
		assert.Equal(t, http.StatusForbidden, status, "another application's event")
		publisher := *developer
		publisher.Permissions = append([]string{"platform:messaging:batch:events-write"}, perms...)
		status, code := g.as(&publisher, "/api/process-managers/deliver", ev(placed))
		assert.Equal(t, http.StatusOK, status, code)
	})
}
