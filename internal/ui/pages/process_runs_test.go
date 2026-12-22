package pages

import (
	"context"
	"encoding/json"
	"net/http"
	"slices"
	"testing"
	"time"

	pm "github.com/logres-io/logres/internal/platform/processmanager"
	"github.com/logres-io/logres/internal/platform/shared/auth"
)

type fakeProcessRunsStore struct {
	instances  []pm.Instance
	scenarios  []pm.Scenario
	managers   []pm.Manager
	lastFilter pm.InstanceFilter
}

func (f *fakeProcessRunsStore) ListInstances(_ context.Context, filter pm.InstanceFilter) ([]pm.Instance, int64, error) {
	f.lastFilter = filter
	var out []pm.Instance
	for _, inst := range f.instances {
		if filter.ClientID != "" && inst.ClientID != filter.ClientID {
			continue
		}
		if filter.ClientIDs != nil && !slices.Contains(filter.ClientIDs, inst.ClientID) {
			continue
		}
		out = append(out, inst)
	}
	return out, int64(len(out)), nil
}

func (f *fakeProcessRunsStore) FindInstanceByID(_ context.Context, id string) (*pm.Instance, error) {
	for i := range f.instances {
		if f.instances[i].ID == id {
			inst := f.instances[i]
			return &inst, nil
		}
	}
	return nil, nil
}

func (f *fakeProcessRunsStore) ListCorrelationsForInstance(context.Context, string) ([]pm.Correlation, error) {
	return nil, nil
}

func (f *fakeProcessRunsStore) ListTransitions(context.Context, string) ([]pm.Transition, error) {
	return nil, nil
}

func (f *fakeProcessRunsStore) GetVersion(context.Context, string, int) (*pm.Version, error) {
	return nil, nil
}

func (f *fakeProcessRunsStore) ListScenarios(context.Context, string, []string) ([]pm.Scenario, error) {
	return slices.Clone(f.scenarios), nil
}

func (f *fakeProcessRunsStore) ListManagers(context.Context, string, string, []string) ([]pm.Manager, error) {
	return slices.Clone(f.managers), nil
}

func TestProcessRunsMountAndTenantIsolation(t *testing.T) {
	now := time.Date(2026, 12, 1, 10, 0, 0, 0, time.UTC)
	scA := "orders:checkout"
	scB := "billing:invoice"
	store := &fakeProcessRunsStore{
		instances: []pm.Instance{
			{
				ID: "pri_a1", ManagerID: "pmg_1", ManagerCode: "orders:fulfil:main", ManagerVersion: 1,
				ClientID: "clt_a", Status: pm.InstanceActive, CurrentState: "AWAITING_PAYMENT",
				Data: json.RawMessage(`{"apiKey":"top-secret-a","order":"ord-1"}`), CreatedAt: now, UpdatedAt: now,
			},
			{
				ID: "pri_b1", ManagerID: "pmg_2", ManagerCode: "billing:collect:main", ManagerVersion: 1,
				ClientID: "clt_b", Status: pm.InstanceActive, CurrentState: "INVOICED",
				Data: json.RawMessage(`{"token":"top-secret-b","invoice":"inv-9"}`), CreatedAt: now, UpdatedAt: now,
			},
		},
		scenarios: []pm.Scenario{
			{ID: "psc_a", Code: scA, Name: "Checkout Scenario", ApplicationCode: "orders"},
			{ID: "psc_b", Code: scB, Name: "Invoice Scenario", ApplicationCode: "billing"},
		},
		managers: []pm.Manager{
			{ID: "pmg_1", Code: "orders:fulfil:main", Name: "Fulfil Manager", ScenarioCode: &scA, Availability: pm.AvailabilityClientScoped, ScopedClientIDs: []string{"clt_a"}, Status: pm.ManagerActive},
			{ID: "pmg_2", Code: "billing:collect:main", Name: "Collect Manager", ScenarioCode: &scB, Availability: pm.AvailabilityClientScoped, ScopedClientIDs: []string{"clt_b"}, Status: pm.ManagerActive},
		},
	}
	page := &ProcessRuns{Store: store, Shell: shellForTest()}

	// Mounted under /ui without double /ui/ui prefix.
	recAnchor := serveMounted(t, anchorAdmin(), req{target: "/ui/processes/runs"}, page)
	if recAnchor.Code != http.StatusOK {
		t.Fatalf("GET /ui/processes/runs status = %d, want 200", recAnchor.Code)
	}
	mustContain(t, recAnchor.Body.String(), "pri_a1", "pri_b1")

	// Non-anchor user scoped to clt_a only sees clt_a's run, never clt_b's.
	clientAViewer := &auth.AuthContext{
		PrincipalID: "prn_clta", Scope: auth.ScopeClient, Clients: []string{"clt_a"},
		Permissions: []string{procViewPerm}, AllApplications: true,
	}
	recClientA := serveMounted(t, clientAViewer, req{target: "/ui/processes/runs"}, page)
	if recClientA.Code != http.StatusOK {
		t.Fatalf("client A GET /ui/processes/runs status = %d, want 200", recClientA.Code)
	}
	mustContain(t, recClientA.Body.String(), "pri_a1")
	mustNotContain(t, recClientA.Body.String(), "pri_b1")

	// Asking for another client's runs is 403 Forbidden.
	recOther := serveMounted(t, clientAViewer, req{target: "/ui/processes/runs?clientId=clt_b"}, page)
	if recOther.Code != http.StatusForbidden {
		t.Fatalf("client A requesting clt_b status = %d, want 403", recOther.Code)
	}

	// Non-anchor user with zero accessible clients gets an empty list, never all tenants.
	noClientViewer := &auth.AuthContext{
		PrincipalID: "prn_noclient", Scope: auth.ScopePartner, Clients: nil,
		Permissions: []string{procViewPerm}, AllApplications: true,
	}
	recNoClient := serveMounted(t, noClientViewer, req{target: "/ui/processes/runs"}, page)
	if recNoClient.Code != http.StatusOK {
		t.Fatalf("zero-client partner status = %d, want 200", recNoClient.Code)
	}
	mustNotContain(t, recNoClient.Body.String(), "pri_a1", "pri_b1")

	// Scenarios page is mounted at /ui/processes/scenarios and confines non-anchor callers.
	recScenarios := serveMounted(t, clientAViewer, req{target: "/ui/processes/scenarios"}, page)
	if recScenarios.Code != http.StatusOK {
		t.Fatalf("GET /ui/processes/scenarios status = %d, want 200", recScenarios.Code)
	}
	mustContain(t, recScenarios.Body.String(), "Checkout Scenario", "orders:fulfil:main")
	mustNotContain(t, recScenarios.Body.String(), "Invoice Scenario", "billing:collect:main")
}
