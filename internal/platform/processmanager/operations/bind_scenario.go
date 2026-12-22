package operations

import (
	"context"

	"github.com/jackc/pgx/v5"

	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/go-sdk/usecaseop"
	"github.com/logres-io/go-sdk/usecasepgx"
	"github.com/logres-io/logres/internal/platform/processmanager"
)

// BindScenarioCommand chooses the flow that serves a scenario for one client.
type BindScenarioCommand struct {
	ClientID     string `json:"clientId"`
	ScenarioCode string `json:"scenarioCode"`
	ManagerCode  string `json:"managerCode"`
}

// BindScenario stores a client's choice of flow and records it. It is a
// TxOperation because it answers with the stored binding. The controller
// decides who may choose for the client and the scenario.
func BindScenario(repo *processmanager.Repository) usecaseop.TxOperation[BindScenarioCommand, *processmanager.ScenarioBinding] {
	return usecaseop.TxOperation[BindScenarioCommand, *processmanager.ScenarioBinding]{
		Name:      "BindProcessScenario",
		Authorize: usecaseop.Public[BindScenarioCommand],
		Execute: func(ctx context.Context, s *usecasepgx.TxScopedUnitOfWork, cmd BindScenarioCommand, ec usecase.ExecutionContext) (*processmanager.ScenarioBinding, error) {
			sc, mgr, err := repo.BindableManager(ctx, cmd.ClientID, cmd.ScenarioCode, cmd.ManagerCode)
			if err != nil {
				return nil, err
			}
			var b *processmanager.ScenarioBinding
			if err := s.WithTx(ctx, func(tx pgx.Tx) error {
				var err error
				b, err = repo.SetScenarioBindingTx(ctx, tx, cmd.ClientID, sc.ID, mgr.ID, ec.PrincipalID)
				return err
			}); err != nil {
				return nil, usecase.Internal("REPO", "store scenario binding failed", err)
			}
			event := ProcessScenarioBound{
				Metadata:     usecase.NewEventMetadata(ec, ProcessScenarioBoundType, Source, scenarioSubject(sc.ID)),
				ScenarioID:   sc.ID,
				ScenarioCode: sc.Code,
				ClientID:     cmd.ClientID,
				ManagerCode:  mgr.Code,
			}
			if _, err := usecase.Into(usecasepgx.EmitEventScoped(ctx, s, event, cmd)); err != nil {
				return nil, err
			}
			return b, nil
		},
	}
}

// UnbindScenarioCommand returns a client to a scenario's default flow.
type UnbindScenarioCommand struct {
	ClientID     string `json:"clientId"`
	ScenarioCode string `json:"scenarioCode"`
}

// UnbindScenario removes a client's choice of flow and records it; it answers
// whether there was one. It is a TxOperation because removing nothing is a
// success that records nothing.
func UnbindScenario(repo *processmanager.Repository) usecaseop.TxOperation[UnbindScenarioCommand, bool] {
	return usecaseop.TxOperation[UnbindScenarioCommand, bool]{
		Name:      "UnbindProcessScenario",
		Authorize: usecaseop.Public[UnbindScenarioCommand],
		Execute: func(ctx context.Context, s *usecasepgx.TxScopedUnitOfWork, cmd UnbindScenarioCommand, ec usecase.ExecutionContext) (bool, error) {
			sc, err := repo.FindScenarioByCode(ctx, cmd.ScenarioCode)
			if err != nil {
				return false, usecase.Internal("REPO", "find scenario failed", err)
			}
			if sc == nil {
				return false, nil
			}
			removed := false
			if err := s.WithTx(ctx, func(tx pgx.Tx) error {
				var err error
				removed, err = repo.ClearScenarioBindingTx(ctx, tx, cmd.ClientID, sc.ID)
				return err
			}); err != nil {
				return false, usecase.Internal("REPO", "clear scenario binding failed", err)
			}
			if !removed {
				return false, nil
			}
			event := ProcessScenarioUnbound{
				Metadata:     usecase.NewEventMetadata(ec, ProcessScenarioUnboundType, Source, scenarioSubject(sc.ID)),
				ScenarioID:   sc.ID,
				ScenarioCode: sc.Code,
				ClientID:     cmd.ClientID,
			}
			if _, err := usecase.Into(usecasepgx.EmitEventScoped(ctx, s, event, cmd)); err != nil {
				return false, err
			}
			return true, nil
		},
	}
}
