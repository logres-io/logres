package operations

import (
	"context"
	"strings"

	"github.com/jackc/pgx/v5"

	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/go-sdk/usecaseop"
	"github.com/logres-io/go-sdk/usecasepgx"
	"github.com/logres-io/logres/internal/platform/application"
	"github.com/logres-io/logres/internal/platform/processmanager"
	"github.com/logres-io/logres/internal/platform/shared/auth"
	"github.com/logres-io/logres/internal/platform/shared/httperror"
)

// RegisterManagerCommand creates a Process Manager or replaces its definition.
type RegisterManagerCommand struct {
	// ApplicationID and ApplicationCode are optional: the owner is the
	// application the graph's code names, and a different one is refused.
	ApplicationID   string                      `json:"applicationId,omitempty"`
	ApplicationCode string                      `json:"applicationCode,omitempty"`
	ApplicationType string                      `json:"applicationType,omitempty"`
	ExecutorKind    processmanager.ExecutorKind `json:"executorKind"`
	ScopedClientIDs []string                    `json:"scopedClientIds,omitempty"`
	EndpointPath    *string                     `json:"endpointPath,omitempty"`
	ConnectionCode  *string                     `json:"connectionCode,omitempty"`
	Graph           processmanager.Graph        `json:"graph"`
}

// RegisteredManager is the stored manager and its live version.
type RegisteredManager struct {
	Manager *processmanager.Manager `json:"manager"`
	Version *processmanager.Version `json:"version"`
}

// RegisterManager registers a Process Manager. It is a TxOperation because
// the version number, known only after the write, is in its event and result.
//
// The caller needs access to the application the code names and to every
// client the manager serves, before the change as well as after it; a GLOBAL
// manager needs an anchor. Every account that would sign its work must be one
// both the manager and the caller may use (Guard).
func RegisterManager(repo *processmanager.Repository, guard Guard) usecaseop.TxOperation[RegisterManagerCommand, RegisteredManager] {
	return usecaseop.TxOperation[RegisterManagerCommand, RegisteredManager]{
		Name: "RegisterProcessManager",
		Validate: func(_ context.Context, cmd RegisterManagerCommand) error {
			g := cmd.Graph
			g.Normalize()
			if err := g.Validate(); err != nil {
				return usecase.Validation("INVALID_GRAPH", err.Error())
			}
			if cmd.ExecutorKind != "" {
				if _, ok := processmanager.ParseExecutorKind(string(cmd.ExecutorKind)); !ok {
					return usecase.Validation("INVALID_EXECUTOR_KIND", "unknown executorKind "+string(cmd.ExecutorKind))
				}
			}
			return nil
		},
		// Needs the application and the stored manager: Execute, before any
		// write. The coarse permission is on the controller.
		Authorize: usecaseop.Public[RegisterManagerCommand],
		Execute: func(ctx context.Context, s *usecasepgx.TxScopedUnitOfWork, cmd RegisterManagerCommand, ec usecase.ExecutionContext) (RegisteredManager, error) {
			var zero RegisteredManager
			cmd.Graph.Normalize()
			mgr, err := authorizeManager(ctx, repo, guard, cmd)
			if err != nil {
				return zero, err
			}
			var ver *processmanager.Version
			if err := s.WithTx(ctx, func(tx pgx.Tx) error {
				var err error
				if ver, err = repo.RegisterManagerVersionTx(ctx, tx, mgr, cmd.Graph, nil); err != nil {
					return usecase.Internal("REPO", "register process manager failed", err)
				}
				if err := processmanager.SyncProcessCatalogTx(ctx, tx, *mgr, *ver); err != nil {
					return usecase.Internal("REPO", "process catalog sync failed", err)
				}
				return nil
			}); err != nil {
				return zero, err
			}
			event := ProcessManagerRegistered{
				Metadata:        usecase.NewEventMetadata(ec, ProcessManagerRegisteredType, Source, managerSubject(mgr.ID)),
				ManagerID:       mgr.ID,
				Code:            mgr.Code,
				ApplicationCode: mgr.ApplicationCode,
				Version:         ver.Version,
			}
			if _, err := usecase.Into(usecasepgx.EmitEventScoped(ctx, s, event, cmd)); err != nil {
				return zero, err
			}
			return RegisteredManager{Manager: mgr, Version: ver}, nil
		},
	}
}

func authorizeManager(ctx context.Context, repo *processmanager.Repository, guard Guard, cmd RegisterManagerCommand) (*processmanager.Manager, error) {
	ac := auth.FromContext(ctx)
	g := cmd.Graph
	app, err := owningApplication(ctx, guard, ac, g.Code, cmd.ApplicationID, cmd.ApplicationCode)
	if err != nil {
		return nil, err
	}
	if err := requireAudience(ac, g.Availability, cmd.ScopedClientIDs); err != nil {
		return nil, err
	}
	existing, err := repo.FindManagerByCode(ctx, g.Code)
	if err != nil {
		return nil, usecase.Internal("REPO", "find process manager failed", err)
	}
	if existing != nil {
		if !auth.CanReplaceProcessManagerOf(ac, existing.ApplicationID) {
			return nil, httperror.Forbidden("no access to application " + existing.ApplicationCode)
		}
		if err := requireAudience(ac, existing.Availability, existing.ScopedClientIDs); err != nil {
			return nil, err
		}
	}
	approved, err := approvedCodes(ctx, repo, g)
	if err != nil {
		return nil, err
	}

	kind := cmd.ExecutorKind
	if kind == "" {
		kind = processmanager.ExecutorDeclarative
	}
	d := Definition{
		Graph: g, ApplicationID: string(app.ID), ApplicationCode: app.Code,
		ClientIDs: cmd.ScopedClientIDs, Approved: approved, Caller: ac,
	}
	if g.Availability == processmanager.AvailabilityGlobal {
		d.ClientIDs = nil
	}
	if err := guard.CheckDispatches(ctx, d); err != nil {
		return nil, err
	}
	if kind == processmanager.ExecutorRemoteHTTP || kind == processmanager.ExecutorSelfHosted {
		if err := guard.CheckExecutor(ctx, d, cmd.ConnectionCode); err != nil {
			return nil, err
		}
	}
	appType := cmd.ApplicationType
	if appType == "" {
		appType = string(app.Type)
	}
	return &processmanager.Manager{
		Code:            g.Code,
		ApplicationID:   string(app.ID),
		ApplicationCode: app.Code,
		ApplicationType: appType,
		Availability:    g.Availability,
		ScopedClientIDs: cmd.ScopedClientIDs,
		ExecutorKind:    kind,
		EndpointPath:    cmd.EndpointPath,
		ConnectionCode:  cmd.ConnectionCode,
		Name:            g.Name,
	}, nil
}

// owningApplication is the application code names, which the caller must have
// access to. A given id or code of any other application is refused rather
// than ignored.
func owningApplication(ctx context.Context, guard Guard, ac *auth.AuthContext, code, givenID, givenCode string) (*application.Application, error) {
	appCode := processmanager.CodeApplication(code)
	app, err := guard.application(ctx, appCode)
	if err != nil {
		return nil, err
	}
	// One answer for both, so it does not say which applications exist.
	if app == nil || !ac.CanAccessApplication(string(app.ID)) {
		return nil, httperror.Forbidden("no access to application " + appCode)
	}
	if (givenCode != "" && givenCode != app.Code) || (givenID != "" && givenID != string(app.ID)) {
		return nil, usecase.Validation("APPLICATION_MISMATCH",
			"code "+code+" belongs to application "+app.Code+"; applicationId and applicationCode must name it")
	}
	return app, nil
}

// requireAudience is the client half of who may define a manager.
func requireAudience(ac *auth.AuthContext, availability processmanager.Availability, clientIDs []string) error {
	if availability == processmanager.AvailabilityGlobal {
		if !ac.IsAnchor() {
			return httperror.Forbidden("GLOBAL availability requires anchor access")
		}
		return nil
	}
	for _, id := range clientIDs {
		if !ac.CanAccessClient(id) {
			return httperror.Forbidden("no access to every client of this process manager")
		}
	}
	return nil
}

// approvedCodes are the dispatch codes the graph's scenario allows. A
// scenario that does not exist allows none.
func approvedCodes(ctx context.Context, repo *processmanager.Repository, g processmanager.Graph) ([]string, error) {
	if strings.TrimSpace(g.ScenarioCode) == "" {
		return nil, nil
	}
	sc, err := repo.FindScenarioByCode(ctx, g.ScenarioCode)
	if err != nil {
		return nil, usecase.Internal("REPO", "find scenario failed", err)
	}
	if sc == nil {
		return nil, nil
	}
	if err := g.ValidateAgainstScenario(*sc, processmanager.CodeApplication(g.Code)); err != nil {
		return nil, usecase.Validation("SCENARIO_CONTRACT_VIOLATION", err.Error())
	}
	return sc.AllowedDispatchCodes, nil
}
