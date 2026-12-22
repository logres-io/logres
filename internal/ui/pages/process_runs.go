package pages

import (
	"context"
	"fmt"
	"net/http"
	"slices"
	"strings"

	"github.com/go-chi/chi/v5"

	pm "github.com/logres-io/logres/internal/platform/processmanager"
	"github.com/logres-io/logres/internal/platform/shared/auth"
	"github.com/logres-io/logres/internal/ui/shell"
)

// ProcessRunsStore is the slice of processmanager.Repository used by ProcessRuns,
// allowing unit tests to run against an in-memory stub without a database.
type ProcessRunsStore interface {
	ListInstances(ctx context.Context, f pm.InstanceFilter) ([]pm.Instance, int64, error)
	FindInstanceByID(ctx context.Context, id string) (*pm.Instance, error)
	ListCorrelationsForInstance(ctx context.Context, instanceID string) ([]pm.Correlation, error)
	ListTransitions(ctx context.Context, instanceID string) ([]pm.Transition, error)
	GetVersion(ctx context.Context, managerID string, version int) (*pm.Version, error)
	ListScenarios(ctx context.Context, appCode string, applicationIDs []string) ([]pm.Scenario, error)
	ListManagers(ctx context.Context, appCode, scenarioCode string, applicationIDs []string) ([]pm.Manager, error)
}

// ProcessRuns mounts the Platform Console Process Manager Runs and Scenarios UI
// under /ui/processes/runs and /ui/processes/scenarios.
type ProcessRuns struct {
	Repo        *pm.Repository
	Store       ProcessRunsStore
	Coordinator *pm.Coordinator
	Shell       *shell.Shell
}

const (
	procRunsPath      = "/ui/processes/runs"
	procScenariosPath = "/ui/processes/scenarios"

	procRunsRoute      = "/processes/runs"
	procScenariosRoute = "/processes/scenarios"
)

func (p *ProcessRuns) store() ProcessRunsStore {
	if p == nil {
		return nil
	}
	if p.Store != nil {
		return p.Store
	}
	if p.Repo != nil {
		return p.Repo
	}
	return nil
}

func (p *ProcessRuns) Mount(r chi.Router) {
	if p.store() == nil {
		return
	}
	r.Get(procRunsRoute, p.listRuns)
	r.Get(procRunsRoute+"/{id}", p.showRun)
	r.Post(procRunsRoute+"/{id}/cancel", p.cancelRun)
	r.Get(procScenariosRoute, p.listScenarios)
}

type procRunsView struct {
	Items          []pm.Instance
	Total          int64
	ManagerCode    string
	ScenarioCode   string
	ClientID       string
	Status         string
	CorrelationKey string
	CanWrite       bool
}

type procRunDetailView struct {
	Instance     pm.Instance
	Correlations []pm.Correlation
	Transitions  []pm.Transition
	Mermaid      string
	CanWrite     bool
}

type procScenariosView struct {
	Scenarios []pm.Scenario
	Managers  []pm.Manager
}

func (p *ProcessRuns) listRuns(w http.ResponseWriter, r *http.Request) {
	ac := auth.FromContext(r.Context())
	if err := auth.CanReadProcesses(ac); err != nil {
		http.Error(w, "forbidden", http.StatusForbidden)
		return
	}
	store := p.store()
	q := r.URL.Query()
	clientID := strings.TrimSpace(q.Get("clientId"))
	var clientIDs []string
	if !ac.IsAnchor() {
		if clientID == "" {
			switch len(ac.Clients) {
			case 0:
				clientIDs = []string{}
			case 1:
				clientID = ac.Clients[0]
			default:
				clientIDs = slices.Clone(ac.Clients)
			}
		} else if !ac.CanAccessClient(clientID) {
			http.Error(w, "forbidden", http.StatusForbidden)
			return
		}
	}
	var st pm.InstanceStatus
	if raw := strings.TrimSpace(q.Get("status")); raw != "" {
		if parsed, ok := pm.ParseInstanceStatus(raw); ok {
			st = parsed
		}
	}
	var (
		items []pm.Instance
		total int64
		err   error
	)
	if !ac.IsAnchor() && clientID == "" && len(ac.Clients) == 0 {
		items = []pm.Instance{}
	} else {
		items, total, err = store.ListInstances(r.Context(), pm.InstanceFilter{
			ClientID:       clientID,
			ClientIDs:      clientIDs,
			ManagerCode:    strings.TrimSpace(q.Get("managerCode")),
			ScenarioCode:   strings.TrimSpace(q.Get("scenarioCode")),
			Status:         st,
			CorrelationKey: strings.TrimSpace(q.Get("correlationKey")),
			Limit:          100,
		})
		if err != nil {
			http.Error(w, err.Error(), http.StatusInternalServerError)
			return
		}
	}
	canWrite := auth.CanWriteProcesses(ac) == nil
	if !canWrite {
		for i := range items {
			items[i] = items[i].Redacted()
		}
	}
	v := procRunsView{
		Items:          items,
		Total:          total,
		ManagerCode:    strings.TrimSpace(q.Get("managerCode")),
		ScenarioCode:   strings.TrimSpace(q.Get("scenarioCode")),
		ClientID:       clientID,
		Status:         string(st),
		CorrelationKey: strings.TrimSpace(q.Get("correlationKey")),
		CanWrite:       canWrite,
	}
	p.Shell.RenderStatus(w, r, http.StatusOK, shell.Page{Title: "Process Runs", Path: procsPath}, procRunsPage(v))
}

func (p *ProcessRuns) showRun(w http.ResponseWriter, r *http.Request) {
	ac := auth.FromContext(r.Context())
	if err := auth.CanReadProcesses(ac); err != nil {
		http.Error(w, "forbidden", http.StatusForbidden)
		return
	}
	store := p.store()
	id := chi.URLParam(r, "id")
	inst, err := store.FindInstanceByID(r.Context(), id)
	if err != nil {
		http.Error(w, err.Error(), http.StatusInternalServerError)
		return
	}
	if inst == nil {
		http.Error(w, "not found", http.StatusNotFound)
		return
	}
	if !ac.CanAccessClient(inst.ClientID) {
		http.Error(w, "forbidden", http.StatusForbidden)
		return
	}
	corrs, _ := store.ListCorrelationsForInstance(r.Context(), inst.ID)
	transitions, _ := store.ListTransitions(r.Context(), inst.ID)
	mermaid := ""
	if ver, err := store.GetVersion(r.Context(), inst.ManagerID, inst.ManagerVersion); err == nil && ver != nil {
		mermaid = ver.Mermaid
	}
	v := procRunDetailView{
		Instance:     inst.Redacted(),
		Correlations: corrs,
		Transitions:  transitions,
		Mermaid:      mermaid,
		CanWrite:     auth.CanWriteProcesses(ac) == nil,
	}
	p.Shell.RenderStatus(w, r, http.StatusOK, shell.Page{Title: fmt.Sprintf("Process Run %s", inst.ID), Path: procsPath}, procRunDetailPage(v))
}

func (p *ProcessRuns) cancelRun(w http.ResponseWriter, r *http.Request) {
	ac := auth.FromContext(r.Context())
	if err := auth.CanWriteProcesses(ac); err != nil {
		http.Error(w, "forbidden", http.StatusForbidden)
		return
	}
	store := p.store()
	id := chi.URLParam(r, "id")
	inst, err := store.FindInstanceByID(r.Context(), id)
	if err != nil || inst == nil {
		http.Error(w, "not found", http.StatusNotFound)
		return
	}
	if !ac.CanAccessClient(inst.ClientID) {
		http.Error(w, "forbidden", http.StatusForbidden)
		return
	}
	if p.Coordinator != nil {
		_ = p.Coordinator.CancelInstance(context.WithoutCancel(r.Context()), id, ac.PrincipalID, "Cancelled from Platform Console")
	}
	http.Redirect(w, r, procRunsPath+"/"+inst.ID, http.StatusSeeOther) //nolint:gosec // G710: path under procRunsPath with validated instance ID
}

func (p *ProcessRuns) listScenarios(w http.ResponseWriter, r *http.Request) {
	ac := auth.FromContext(r.Context())
	if err := auth.CanReadProcesses(ac); err != nil {
		http.Error(w, "forbidden", http.StatusForbidden)
		return
	}
	store := p.store()
	scenarios, err := store.ListScenarios(r.Context(), "", nil)
	if err != nil {
		http.Error(w, err.Error(), http.StatusInternalServerError)
		return
	}
	managers, err := store.ListManagers(r.Context(), "", "", nil)
	if err != nil {
		http.Error(w, err.Error(), http.StatusInternalServerError)
		return
	}
	if !ac.IsAnchor() {
		visibleScenarios := make(map[string]struct{})
		filteredManagers := make([]pm.Manager, 0, len(managers))
		for _, m := range managers {
			if ac.IsApplicationScoped() && m.ApplicationID != "" && !ac.CanAccessApplication(m.ApplicationID) {
				continue
			}
			if !slices.ContainsFunc(ac.Clients, m.VisibleToClient) {
				continue
			}
			filteredManagers = append(filteredManagers, m)
			if m.ScenarioCode != nil && *m.ScenarioCode != "" {
				visibleScenarios[*m.ScenarioCode] = struct{}{}
			}
		}
		managers = filteredManagers

		filteredScenarios := make([]pm.Scenario, 0, len(scenarios))
		for _, sc := range scenarios {
			if ac.IsApplicationScoped() && sc.ApplicationID != "" && !ac.CanAccessApplication(sc.ApplicationID) {
				continue
			}
			if len(ac.Clients) == 0 {
				continue
			}
			if _, ok := visibleScenarios[sc.Code]; ok {
				filteredScenarios = append(filteredScenarios, sc)
			}
		}
		scenarios = filteredScenarios
	} else if ac.IsApplicationScoped() {
		managers = slices.DeleteFunc(managers, func(m pm.Manager) bool {
			return m.ApplicationID != "" && !ac.CanAccessApplication(m.ApplicationID)
		})
		scenarios = slices.DeleteFunc(scenarios, func(sc pm.Scenario) bool {
			return sc.ApplicationID != "" && !ac.CanAccessApplication(sc.ApplicationID)
		})
	}
	v := procScenariosView{Scenarios: scenarios, Managers: managers}
	p.Shell.RenderStatus(w, r, http.StatusOK, shell.Page{Title: "Process Scenarios", Path: procsPath}, procScenariosPage(v))
}
