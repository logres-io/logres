// Package api exposes the HTTP REST API for Process Managers, Scenarios,
// per-client Scenario Bindings, and Process Instances.
package api

import (
	"context"
	"encoding/json"
	"log/slog"
	"net/http"
	"strconv"
	"strings"

	"github.com/go-chi/chi/v5"

	"github.com/logres-io/go-sdk/usecaseop"
	"github.com/logres-io/go-sdk/usecasepgx"
	"github.com/logres-io/logres/internal/platform/application"
	"github.com/logres-io/logres/internal/platform/processmanager"
	"github.com/logres-io/logres/internal/platform/processmanager/operations"
	"github.com/logres-io/logres/internal/platform/shared/auth"
	"github.com/logres-io/logres/internal/platform/shared/httperror"
	"github.com/logres-io/logres/internal/platform/shared/sdk"
)

// State bundles dependencies for the Process Manager HTTP routes.
type State struct {
	Repo        *processmanager.Repository
	Coordinator *processmanager.Coordinator
	Apps        *application.Repository
	// Guard decides whose service accounts a manager's jobs may be signed by.
	Guard operations.Guard
	UoW   *usecasepgx.UnitOfWork
}

// RegisterRoutes mounts the Process Manager, Scenario, Binding, and Instance endpoints.
func RegisterRoutes(r chi.Router, s *State) {
	if s == nil || s.Repo == nil {
		return
	}
	r.Route("/api/process-managers", func(r chi.Router) {
		r.Get("/scenarios", s.listScenarios)
		r.Post("/scenarios", s.upsertScenario)
		r.Get("/scenarios/{code}/candidates", s.listScenarioCandidates)

		r.Get("/", s.listManagers)
		r.Post("/", s.registerManager)

		r.Get("/instances", s.listInstances)
		r.Get("/instances/{id}", s.getInstance)
		r.Post("/instances/{id}/cancel", s.cancelInstance)

		r.Post("/deliver", s.deliverEvent)
		r.Post("/timeout", s.fireTimeout)
	})
	r.Post("/api/applications/{appCode}/process-scenarios/sync", s.syncAppScenarios)
	r.Put("/api/clients/{clientId}/process-scenarios/{code}", s.setScenarioBinding)
	r.Delete("/api/clients/{clientId}/process-scenarios/{code}", s.clearScenarioBinding)
}

const maxProcessManagerJSONBytes = 1 << 20

func decodeProcessJSON(w http.ResponseWriter, r *http.Request, dst any) error {
	r.Body = http.MaxBytesReader(w, r.Body, maxProcessManagerJSONBytes)
	return json.NewDecoder(r.Body).Decode(dst)
}

func writeJSON(w http.ResponseWriter, status int, v any) {
	w.Header().Set("Content-Type", "application/json")
	w.WriteHeader(status)
	_ = json.NewEncoder(w).Encode(v)
}

func writeErr(w http.ResponseWriter, status int, code, msg string) {
	writeJSON(w, status, map[string]string{"code": code, "message": msg})
}

// writeUseCaseErr writes an operation's error in this API's envelope. A 500's
// cause is logged, not answered.
func writeUseCaseErr(w http.ResponseWriter, err error) {
	status := httperror.Status(err)
	uc, ok := httperror.As(err)
	if status >= http.StatusInternalServerError || !ok {
		slog.Error("process manager request failed", "err", err)
		writeErr(w, status, "INTERNAL", "Internal server error")
		return
	}
	writeErr(w, status, uc.Code, uc.Message)
}

func (s *State) listScenarios(w http.ResponseWriter, r *http.Request) {
	ac := auth.FromContext(r.Context())
	if err := auth.CanReadProcesses(ac); err != nil {
		writeErr(w, http.StatusForbidden, "FORBIDDEN", err.Error())
		return
	}
	items, err := s.Repo.ListScenarios(r.Context(), r.URL.Query().Get("application"))
	if err != nil {
		writeErr(w, http.StatusInternalServerError, "INTERNAL", err.Error())
		return
	}
	if items == nil {
		items = []processmanager.Scenario{}
	}
	writeJSON(w, http.StatusOK, map[string]any{"items": items})
}

func (s *State) upsertScenario(w http.ResponseWriter, r *http.Request) {
	ac := auth.FromContext(r.Context())
	if err := auth.CanWriteProcesses(ac); err != nil {
		writeErr(w, http.StatusForbidden, "FORBIDDEN", err.Error())
		return
	}
	var req operations.ScenarioInput
	if err := decodeProcessJSON(w, r, &req); err != nil {
		writeErr(w, http.StatusBadRequest, "INVALID_JSON", err.Error())
		return
	}
	saved, err := s.saveScenarios(r, processmanager.SourceAPI, []operations.ScenarioInput{req})
	if err != nil {
		writeUseCaseErr(w, err)
		return
	}
	writeJSON(w, http.StatusOK, saved[0])
}

func (s *State) saveScenarios(r *http.Request, source processmanager.Source, in []operations.ScenarioInput) ([]processmanager.Scenario, error) {
	return usecaseop.RunTx(r.Context(), s.UoW, operations.SaveScenarios(s.Repo, s.Guard),
		operations.SaveScenariosCommand{Source: source, Scenarios: in}, auth.NewExecutionContext(r.Context()))
}

func (s *State) syncAppScenarios(w http.ResponseWriter, r *http.Request) {
	ac := auth.FromContext(r.Context())
	if err := auth.CanSyncProcesses(ac); err != nil {
		writeErr(w, http.StatusForbidden, "FORBIDDEN", err.Error())
		return
	}
	appCode := chi.URLParam(r, "appCode")
	var body struct {
		Scenarios []operations.ScenarioInput `json:"scenarios"`
	}
	if err := decodeProcessJSON(w, r, &body); err != nil {
		writeErr(w, http.StatusBadRequest, "INVALID_JSON", err.Error())
		return
	}
	// Checked here too, for a sync of no scenarios.
	if ok, err := sdk.NewAppScope(s.Apps).CanAccessCode(r.Context(), ac, appCode); err != nil {
		writeUseCaseErr(w, err)
		return
	} else if !ok {
		writeErr(w, http.StatusForbidden, "FORBIDDEN", "no access to application "+appCode)
		return
	}
	for i := range body.Scenarios {
		if processmanager.CodeApplication(body.Scenarios[i].Code) != appCode {
			writeErr(w, http.StatusBadRequest, "INVALID_SCENARIO", "scenario code prefix must match owning application code")
			return
		}
		body.Scenarios[i].ApplicationID, body.Scenarios[i].ApplicationCode = "", appCode
	}
	synced, err := s.saveScenarios(r, processmanager.SourceCode, body.Scenarios)
	if err != nil {
		writeUseCaseErr(w, err)
		return
	}
	writeJSON(w, http.StatusOK, map[string]any{"synced": len(synced), "items": synced})
}

func (s *State) listScenarioCandidates(w http.ResponseWriter, r *http.Request) {
	ac := auth.FromContext(r.Context())
	if err := auth.CanReadProcesses(ac); err != nil {
		writeErr(w, http.StatusForbidden, "FORBIDDEN", err.Error())
		return
	}
	code := chi.URLParam(r, "code")
	clientID := strings.TrimSpace(r.URL.Query().Get("clientId"))
	if clientID == "" {
		writeErr(w, http.StatusBadRequest, "CLIENT_ID_REQUIRED", "clientId query parameter is required")
		return
	}
	if !ac.CanAccessClient(clientID) {
		writeErr(w, http.StatusForbidden, "FORBIDDEN", "no access to client "+clientID)
		return
	}
	resp, err := s.Repo.ListScenarioCandidates(r.Context(), code, clientID)
	if err != nil {
		writeErr(w, http.StatusInternalServerError, "INTERNAL", err.Error())
		return
	}
	if resp == nil {
		writeErr(w, http.StatusNotFound, "SCENARIO_NOT_FOUND", "scenario not found")
		return
	}
	writeJSON(w, http.StatusOK, resp)
}

func (s *State) setScenarioBinding(w http.ResponseWriter, r *http.Request) {
	ac := auth.FromContext(r.Context())
	if err := auth.CanWriteProcesses(ac); err != nil {
		writeErr(w, http.StatusForbidden, "FORBIDDEN", err.Error())
		return
	}
	clientID := chi.URLParam(r, "clientId")
	code := chi.URLParam(r, "code")
	if !ac.CanAccessClient(clientID) {
		writeErr(w, http.StatusForbidden, "FORBIDDEN", "no access to client "+clientID)
		return
	}
	var body struct {
		ManagerCode string `json:"managerCode"`
	}
	if err := json.NewDecoder(r.Body).Decode(&body); err != nil || strings.TrimSpace(body.ManagerCode) == "" {
		writeErr(w, http.StatusBadRequest, "INVALID_REQUEST", "managerCode is required")
		return
	}
	binding, err := s.Repo.SetScenarioBinding(r.Context(), clientID, code, body.ManagerCode, ac.PrincipalID)
	if err != nil {
		writeErr(w, http.StatusBadRequest, "BINDING_FAILED", err.Error())
		return
	}
	writeJSON(w, http.StatusOK, binding)
}

func (s *State) clearScenarioBinding(w http.ResponseWriter, r *http.Request) {
	ac := auth.FromContext(r.Context())
	if err := auth.CanWriteProcesses(ac); err != nil {
		writeErr(w, http.StatusForbidden, "FORBIDDEN", err.Error())
		return
	}
	clientID := chi.URLParam(r, "clientId")
	code := chi.URLParam(r, "code")
	if !ac.CanAccessClient(clientID) {
		writeErr(w, http.StatusForbidden, "FORBIDDEN", "no access to client "+clientID)
		return
	}
	if err := s.Repo.ClearScenarioBinding(r.Context(), clientID, code); err != nil {
		writeErr(w, http.StatusInternalServerError, "INTERNAL", err.Error())
		return
	}
	w.WriteHeader(http.StatusNoContent)
}

func (s *State) listManagers(w http.ResponseWriter, r *http.Request) {
	ac := auth.FromContext(r.Context())
	if err := auth.CanReadProcesses(ac); err != nil {
		writeErr(w, http.StatusForbidden, "FORBIDDEN", err.Error())
		return
	}
	items, err := s.Repo.ListManagers(r.Context(), r.URL.Query().Get("application"), r.URL.Query().Get("scenario"))
	if err != nil {
		writeErr(w, http.StatusInternalServerError, "INTERNAL", err.Error())
		return
	}
	if items == nil {
		items = []processmanager.Manager{}
	}
	writeJSON(w, http.StatusOK, map[string]any{"items": items})
}

func (s *State) registerManager(w http.ResponseWriter, r *http.Request) {
	ac := auth.FromContext(r.Context())
	if err := auth.CanWriteProcesses(ac); err != nil {
		writeErr(w, http.StatusForbidden, "FORBIDDEN", err.Error())
		return
	}
	var req operations.RegisterManagerCommand
	if err := decodeProcessJSON(w, r, &req); err != nil {
		writeErr(w, http.StatusBadRequest, "INVALID_JSON", err.Error())
		return
	}
	res, err := usecaseop.RunTx(r.Context(), s.UoW, operations.RegisterManager(s.Repo, s.Guard), req, auth.NewExecutionContext(r.Context()))
	if err != nil {
		writeUseCaseErr(w, err)
		return
	}
	writeJSON(w, http.StatusCreated, res)
}

func (s *State) listInstances(w http.ResponseWriter, r *http.Request) {
	ac := auth.FromContext(r.Context())
	if err := auth.CanReadProcesses(ac); err != nil {
		writeErr(w, http.StatusForbidden, "FORBIDDEN", err.Error())
		return
	}
	q := r.URL.Query()
	clientID := q.Get("clientId")
	if clientID != "" && !ac.CanAccessClient(clientID) {
		writeErr(w, http.StatusForbidden, "FORBIDDEN", "no access to client "+clientID)
		return
	}
	if !ac.IsAnchor() && clientID == "" {
		if len(ac.Clients) == 1 {
			clientID = ac.Clients[0]
		} else {
			writeErr(w, http.StatusBadRequest, "CLIENT_ID_REQUIRED", "clientId is required for non-anchor callers")
			return
		}
	}
	var st processmanager.InstanceStatus
	if rawSt := q.Get("status"); rawSt != "" {
		parsed, ok := processmanager.ParseInstanceStatus(rawSt)
		if !ok {
			writeErr(w, http.StatusBadRequest, "INVALID_STATUS", "unknown status "+rawSt)
			return
		}
		st = parsed
	}
	limit, _ := strconv.Atoi(q.Get("limit"))
	offset, _ := strconv.Atoi(q.Get("offset"))
	items, total, err := s.Repo.ListInstances(r.Context(), processmanager.InstanceFilter{
		ClientID:       clientID,
		ManagerCode:    q.Get("managerCode"),
		ScenarioCode:   q.Get("scenarioCode"),
		Status:         st,
		CorrelationKey: q.Get("correlationKey"),
		Limit:          limit,
		Offset:         offset,
	})
	if err != nil {
		writeErr(w, http.StatusInternalServerError, "INTERNAL", err.Error())
		return
	}
	redacted := make([]processmanager.Instance, len(items))
	for i, inst := range items {
		redacted[i] = inst.Redacted()
	}
	writeJSON(w, http.StatusOK, map[string]any{"items": redacted, "total": total})
}

func (s *State) getInstance(w http.ResponseWriter, r *http.Request) {
	ac := auth.FromContext(r.Context())
	if err := auth.CanReadProcesses(ac); err != nil {
		writeErr(w, http.StatusForbidden, "FORBIDDEN", err.Error())
		return
	}
	id := chi.URLParam(r, "id")
	inst, err := s.Repo.FindInstanceByID(r.Context(), id)
	if err != nil {
		writeErr(w, http.StatusInternalServerError, "INTERNAL", err.Error())
		return
	}
	if inst == nil {
		writeErr(w, http.StatusNotFound, "INSTANCE_NOT_FOUND", "process instance not found")
		return
	}
	if !ac.CanAccessClient(inst.ClientID) {
		writeErr(w, http.StatusForbidden, "FORBIDDEN", "no access to client")
		return
	}
	includePayload := r.URL.Query().Get("includePayload") == "true"
	out := *inst
	if includePayload {
		if err := auth.CanWriteProcesses(ac); err != nil {
			writeErr(w, http.StatusForbidden, "PAYLOAD_FORBIDDEN", "elevated process permission required to reveal payloads")
			return
		}
		w.Header().Set("Cache-Control", "no-store")
	} else {
		out = inst.Redacted()
	}
	transitions, err := s.Repo.ListTransitions(r.Context(), inst.ID)
	if err != nil {
		writeErr(w, http.StatusInternalServerError, "INTERNAL", err.Error())
		return
	}
	corrs, err := s.Repo.ListCorrelationsForInstance(r.Context(), inst.ID)
	if err != nil {
		writeErr(w, http.StatusInternalServerError, "INTERNAL", err.Error())
		return
	}
	mermaid := ""
	if ver, err := s.Repo.GetVersion(r.Context(), inst.ManagerID, inst.ManagerVersion); err == nil && ver != nil {
		mermaid = ver.Mermaid
	}
	writeJSON(w, http.StatusOK, map[string]any{
		"instance":     out,
		"correlations": corrs,
		"transitions":  transitions,
		"mermaid":      mermaid,
	})
}

func (s *State) cancelInstance(w http.ResponseWriter, r *http.Request) {
	ac := auth.FromContext(r.Context())
	if err := auth.CanWriteProcesses(ac); err != nil {
		writeErr(w, http.StatusForbidden, "FORBIDDEN", err.Error())
		return
	}
	id := chi.URLParam(r, "id")
	inst, err := s.Repo.FindInstanceByID(r.Context(), id)
	if err != nil {
		writeErr(w, http.StatusInternalServerError, "INTERNAL", err.Error())
		return
	}
	if inst == nil {
		writeErr(w, http.StatusNotFound, "INSTANCE_NOT_FOUND", "process instance not found")
		return
	}
	if !ac.CanAccessClient(inst.ClientID) {
		writeErr(w, http.StatusForbidden, "FORBIDDEN", "no access to client")
		return
	}
	var body struct {
		Reason string `json:"reason"`
	}
	_ = json.NewDecoder(r.Body).Decode(&body)
	if err := s.Coordinator.CancelInstance(r.Context(), id, ac.PrincipalID, body.Reason); err != nil {
		writeErr(w, http.StatusInternalServerError, "INTERNAL", err.Error())
		return
	}
	w.WriteHeader(http.StatusNoContent)
}

// mayPublish is who may hand a process manager an event directly: the event
// has the effects of a published one (the jobs it leads to are signed by the
// platform), so the caller must be one who could publish it. Writing process
// definitions does not include that; an anchor's process permission does.
func (s *State) mayPublish(ctx context.Context, ac *auth.AuthContext, eventType string) error {
	if !ac.IsAnchor() {
		if err := auth.CanWritePermission(ac, "platform:messaging:batch:events-write"); err != nil {
			return err
		}
	}
	ok, err := sdk.NewAppScope(s.Apps).CanAccessCode(ctx, ac, sdk.FirstSegment(eventType))
	if err != nil {
		return err
	}
	if !ok {
		return httperror.Forbidden("no access to the application of event type " + eventType)
	}
	return nil
}

func (s *State) deliverEvent(w http.ResponseWriter, r *http.Request) {
	ac := auth.FromContext(r.Context())
	if err := auth.CanWriteProcesses(ac); err != nil {
		writeErr(w, http.StatusForbidden, "FORBIDDEN", err.Error())
		return
	}
	var ev processmanager.IncomingEvent
	if err := decodeProcessJSON(w, r, &ev); err != nil {
		writeErr(w, http.StatusBadRequest, "INVALID_JSON", err.Error())
		return
	}
	if !ac.CanAccessClient(ev.ClientID) {
		writeErr(w, http.StatusForbidden, "FORBIDDEN", "no access to client")
		return
	}
	if err := s.mayPublish(r.Context(), ac, ev.EventType); err != nil {
		writeUseCaseErr(w, err)
		return
	}
	ev.ActorID = ac.PrincipalID
	res, err := s.Coordinator.HandleEvent(r.Context(), ev)
	if err != nil {
		writeErr(w, http.StatusBadRequest, "DELIVER_FAILED", err.Error())
		return
	}
	if res.DeferDelay > 0 && len(res.InstancesAffected) == 0 {
		w.Header().Set("Retry-After", strconv.Itoa(int(res.DeferDelay.Seconds())))
		writeJSON(w, http.StatusAccepted, map[string]any{
			"deferred":          true,
			"retryAfterSeconds": int(res.DeferDelay.Seconds()),
			"reason":            res.DeferReason,
		})
		return
	}
	writeJSON(w, http.StatusOK, res)
}

func (s *State) fireTimeout(w http.ResponseWriter, r *http.Request) {
	ac := auth.FromContext(r.Context())
	if err := auth.CanWriteProcesses(ac); err != nil {
		writeErr(w, http.StatusForbidden, "FORBIDDEN", err.Error())
		return
	}
	var trig processmanager.TimeoutTrigger
	if err := decodeProcessJSON(w, r, &trig); err != nil {
		writeErr(w, http.StatusBadRequest, "INVALID_JSON", err.Error())
		return
	}
	inst, err := s.Repo.FindInstanceByID(r.Context(), trig.InstanceID)
	if err != nil {
		writeErr(w, http.StatusInternalServerError, "INTERNAL", err.Error())
		return
	}
	if inst == nil {
		writeErr(w, http.StatusNotFound, "INSTANCE_NOT_FOUND", "process instance not found")
		return
	}
	if !ac.CanAccessClient(inst.ClientID) {
		writeErr(w, http.StatusForbidden, "FORBIDDEN", "no access to client")
		return
	}
	fired, err := s.Coordinator.HandleTimeout(r.Context(), trig)
	if err != nil {
		writeErr(w, http.StatusInternalServerError, "INTERNAL", err.Error())
		return
	}
	writeJSON(w, http.StatusOK, map[string]any{"fired": fired})
}
