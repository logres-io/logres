package pages

import (
	"context"

	"github.com/logres-io/go-sdk/usecaseop"
	"github.com/logres-io/go-sdk/usecasepgx"
	"github.com/logres-io/logres/internal/ids"
	"github.com/logres-io/logres/internal/platform/application"
	"github.com/logres-io/logres/internal/platform/client"
	"github.com/logres-io/logres/internal/platform/featureflag"
	flagops "github.com/logres-io/logres/internal/platform/featureflag/operations"
	"github.com/logres-io/logres/internal/platform/shared/auth"
)

// FeatureFlagStore narrows *featureflag.Repository for the console UI pages.
type FeatureFlagStore interface {
	ListAll(ctx context.Context) ([]featureflag.Flag, error)
	ListByApplication(ctx context.Context, appID ids.ApplicationID) ([]featureflag.Flag, error)
	FindByAppAndKey(ctx context.Context, appID ids.ApplicationID, key string) (*featureflag.Flag, error)
	ListOverridesByFlag(ctx context.Context, flagID ids.FeatureFlagID) ([]featureflag.ClientOverride, error)
	ListOverridesByApplication(ctx context.Context, appID ids.ApplicationID) ([]featureflag.ClientOverride, error)
	ListOverridesByClient(ctx context.Context, clientID ids.ClientID) ([]featureflag.ClientOverride, error)
	CurrentRevision(ctx context.Context, appID ids.ApplicationID) (string, error)
}

// FeatureFlagApps narrows *application.Repository for the flags pages.
type FeatureFlagApps interface {
	FindByCode(ctx context.Context, code string) (*application.Application, error)
	FindWithFilters(ctx context.Context, appType, active *string) ([]application.Application, error)
}

// FeatureFlagCommands executes feature-flag mutations directly in-process via
// usecaseop.Run (no HTTP self-calls).
type FeatureFlagCommands interface {
	Update(ctx context.Context, cmd flagops.UpdateFlagCommand) error
	SetClientOverride(ctx context.Context, cmd flagops.SetClientOverrideCommand) error
	DeleteClientOverride(ctx context.Context, cmd flagops.DeleteClientOverrideCommand) error
	DeleteOrphan(ctx context.Context, cmd flagops.DeleteOrphanFlagCommand) error
}

// FeatureFlagOps wires FeatureFlagCommands against the platform repositories and UoW.
type FeatureFlagOps struct {
	Repo          *featureflag.Repository
	ClientConfigs *application.ClientConfigRepo
	UoW           *usecasepgx.UnitOfWork
}

func (o FeatureFlagOps) Update(ctx context.Context, cmd flagops.UpdateFlagCommand) error {
	_, err := usecaseop.Run(ctx, o.UoW, flagops.UpdateFlag(o.Repo), cmd, auth.NewExecutionContext(ctx))
	return err
}

func (o FeatureFlagOps) SetClientOverride(ctx context.Context, cmd flagops.SetClientOverrideCommand) error {
	_, err := usecaseop.Run(ctx, o.UoW, flagops.SetClientOverride(o.Repo, o.ClientConfigs), cmd, auth.NewExecutionContext(ctx))
	return err
}

func (o FeatureFlagOps) DeleteClientOverride(ctx context.Context, cmd flagops.DeleteClientOverrideCommand) error {
	_, err := usecaseop.Run(ctx, o.UoW, flagops.DeleteClientOverride(o.Repo, o.ClientConfigs), cmd, auth.NewExecutionContext(ctx))
	return err
}

func (o FeatureFlagOps) DeleteOrphan(ctx context.Context, cmd flagops.DeleteOrphanFlagCommand) error {
	_, err := usecaseop.Run(ctx, o.UoW, flagops.DeleteOrphanFlag(o.Repo), cmd, auth.NewExecutionContext(ctx))
	return err
}

// ClientFlagsReader provides the cross-app Feature Flags section inside /ui/clients/{id}.
type ClientFlagsReader interface {
	ListForClient(ctx context.Context, ac *auth.AuthContext, clt *client.Client) ([]cliFlagRow, error)
}

// AppFlagsReader provides the Feature Flags section inside /ui/applications/{id|code}.
type AppFlagsReader interface {
	ListForApplication(ctx context.Context, ac *auth.AuthContext, app *application.Application) ([]appFlagRow, error)
}
