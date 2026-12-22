package operations

import (
	"context"
	"slices"

	"github.com/jackc/pgx/v5"

	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/go-sdk/usecaseop"
	"github.com/logres-io/go-sdk/usecasepgx"
	"github.com/logres-io/logres/internal/platform/processmanager"
	"github.com/logres-io/logres/internal/platform/shared/auth"
	"github.com/logres-io/logres/internal/platform/shared/httperror"
)

// ScenarioInput is one scenario to save.
type ScenarioInput struct {
	Code                 string   `json:"code"`
	ApplicationID        string   `json:"applicationId,omitempty"`
	ApplicationCode      string   `json:"applicationCode,omitempty"`
	Name                 string   `json:"name"`
	Description          *string  `json:"description,omitempty"`
	InputEventTypes      []string `json:"inputEventTypes"`
	AllowedDispatchCodes []string `json:"allowedDispatchCodes"`
	DefaultManagerCode   *string  `json:"defaultManagerCode,omitempty"`
}

// SaveScenariosCommand creates or replaces scenarios, all or none.
type SaveScenariosCommand struct {
	Source    processmanager.Source `json:"source"`
	Scenarios []ScenarioInput       `json:"scenarios"`
}

// SaveScenarios saves scenarios. It is a TxOperation because a sync writes
// several and answers with all of them.
//
// A scenario is shared by every client, so the caller is an anchor with
// access to the application its code names. Allowing a dispatch code lets the
// scenario's managers have jobs signed as the code's application, so adding
// another application's code needs access to that application too; codes the
// stored scenario already allows are kept. An unchanged scenario is not
// written.
func SaveScenarios(repo *processmanager.Repository, guard Guard) usecaseop.TxOperation[SaveScenariosCommand, []processmanager.Scenario] {
	return usecaseop.TxOperation[SaveScenariosCommand, []processmanager.Scenario]{
		Name: "SaveProcessScenarios",
		Validate: func(_ context.Context, cmd SaveScenariosCommand) error {
			for _, in := range cmd.Scenarios {
				if _, err := processmanager.NewScenario(in.Code, "", "", in.Name); err != nil {
					return usecase.Validation("INVALID_SCENARIO", err.Error())
				}
			}
			return nil
		},
		Authorize: func(ctx context.Context, _ SaveScenariosCommand) error {
			if !auth.FromContext(ctx).IsAnchor() {
				return httperror.Forbidden("a scenario is shared by every client; saving one requires anchor access")
			}
			return nil
		},
		Execute: func(ctx context.Context, s *usecasepgx.TxScopedUnitOfWork, cmd SaveScenariosCommand, ec usecase.ExecutionContext) ([]processmanager.Scenario, error) {
			out := make([]processmanager.Scenario, 0, len(cmd.Scenarios))
			for _, in := range cmd.Scenarios {
				sc, err := saveScenario(ctx, s, repo, guard, in, cmd.Source, ec)
				if err != nil {
					return nil, err
				}
				out = append(out, *sc)
			}
			return out, nil
		},
	}
}

func saveScenario(ctx context.Context, s *usecasepgx.TxScopedUnitOfWork, repo *processmanager.Repository, guard Guard, in ScenarioInput, source processmanager.Source, ec usecase.ExecutionContext) (*processmanager.Scenario, error) {
	ac := auth.FromContext(ctx)
	app, err := owningApplication(ctx, guard, ac, in.Code, in.ApplicationID, in.ApplicationCode)
	if err != nil {
		return nil, err
	}
	existing, err := repo.FindScenarioByCode(ctx, in.Code)
	if err != nil {
		return nil, usecase.Internal("REPO", "find scenario failed", err)
	}
	var had []string
	if existing != nil {
		had = existing.AllowedDispatchCodes
	}
	for _, code := range in.AllowedDispatchCodes {
		codeApp := processmanager.CodeApplication(code)
		if codeApp == app.Code || slices.Contains(had, code) || !ac.IsApplicationScoped() {
			continue
		}
		other, err := guard.application(ctx, codeApp)
		if err != nil {
			return nil, err
		}
		if other == nil || !ac.CanAccessApplication(string(other.ID)) {
			return nil, usecase.Authorization(DispatchNotAllowed,
				"allowing dispatch code "+code+" lets this scenario's managers send as application "+codeApp+"; that needs access to "+codeApp)
		}
	}
	sc, err := processmanager.NewScenario(in.Code, string(app.ID), app.Code, in.Name)
	if err != nil {
		return nil, usecase.Validation("INVALID_SCENARIO", err.Error())
	}
	sc.Description = in.Description
	sc.InputEventTypes = in.InputEventTypes
	sc.AllowedDispatchCodes = in.AllowedDispatchCodes
	sc.DefaultManagerCode = in.DefaultManagerCode
	sc.Source = source
	if existing != nil && sameScenario(*existing, *sc) {
		return existing, nil
	}
	if err := s.WithTx(ctx, func(tx pgx.Tx) error { return repo.UpsertScenarioTx(ctx, tx, sc) }); err != nil {
		return nil, usecase.Internal("REPO", "save scenario failed", err)
	}
	event := ProcessScenarioSaved{
		Metadata:             usecase.NewEventMetadata(ec, ProcessScenarioSavedType, Source, scenarioSubject(sc.ID)),
		ScenarioID:           sc.ID,
		Code:                 sc.Code,
		ApplicationCode:      sc.ApplicationCode,
		AllowedDispatchCodes: sc.AllowedDispatchCodes,
	}
	if _, err := usecase.Into(usecasepgx.EmitEventScoped(ctx, s, event, in)); err != nil {
		return nil, err
	}
	return sc, nil
}

func sameScenario(a, b processmanager.Scenario) bool {
	return a.ApplicationID == b.ApplicationID && a.Name == b.Name && a.Source == b.Source &&
		eqPtr(a.Description, b.Description) && eqPtr(a.DefaultManagerCode, b.DefaultManagerCode) &&
		slices.Equal(a.InputEventTypes, b.InputEventTypes) &&
		slices.Equal(a.AllowedDispatchCodes, b.AllowedDispatchCodes)
}

func eqPtr(a, b *string) bool {
	if a == nil || b == nil {
		return a == b
	}
	return *a == *b
}
