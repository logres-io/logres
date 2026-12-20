//go:build integration

package featureflag_test

import (
	"context"
	"strconv"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/go-sdk/usecaseop"
	"github.com/logres-io/logres/internal/ids"
	"github.com/logres-io/logres/internal/platform/application"
	appops "github.com/logres-io/logres/internal/platform/application/operations"
	"github.com/logres-io/logres/internal/platform/client"
	clientops "github.com/logres-io/logres/internal/platform/client/operations"
	"github.com/logres-io/logres/internal/platform/featureflag"
	"github.com/logres-io/logres/internal/testpg"
)

type flagTestEvent struct {
	meta usecase.EventMetadata
}

func (e flagTestEvent) EventID() string       { return e.meta.EventID }
func (e flagTestEvent) EventType() string     { return "platform:admin:feature-flag:updated" }
func (e flagTestEvent) SpecVersion() string   { return "1.0" }
func (e flagTestEvent) Source() string        { return "platform:admin" }
func (e flagTestEvent) Subject() string       { return "platform.feature-flag.test" }
func (e flagTestEvent) Time() time.Time       { return e.meta.OccurredAt }
func (e flagTestEvent) PrincipalID() string   { return e.meta.PrincipalID }
func (e flagTestEvent) CorrelationID() string { return e.meta.CorrelationID }
func (e flagTestEvent) CausationID() string   { return e.meta.CausationID }
func (e flagTestEvent) ExecutionID() string   { return e.meta.ExecutionID }
func (e flagTestEvent) MessageGroup() string  { return "test" }
func (e flagTestEvent) ToDataJSON() ([]byte, error) {
	return []byte(`{"ok":true}`), nil
}

func mustRev(t *testing.T, repo *featureflag.Repository, appID ids.ApplicationID) int64 {
	t.Helper()
	revStr, err := repo.CurrentRevision(context.Background(), appID)
	require.NoError(t, err)
	rev, err := strconv.ParseInt(revStr, 10, 64)
	require.NoError(t, err)
	return rev
}

func TestFeatureFlagRevisionBumpsOnClientAndAppConfigChangesAndCleansUpOnDelete(t *testing.T) {
	ctx := testpg.AnchorCtx()
	pool := testpg.Pool(t)
	uow := testpg.NewUoW(t)
	ec := testpg.TestEC()

	appRepo := application.NewRepository(pool)
	cfgRepo := application.NewClientConfigRepo(pool)
	clientRepo := client.NewRepository(pool)
	ffRepo := featureflag.NewRepository(pool)

	appCreated, err := usecaseop.Run(ctx, uow, appops.CreateApplication(appRepo), appops.CreateCommand{
		Code: "ffrev-app",
		Name: "FF Revision App",
	}, ec)
	require.NoError(t, err)
	appID := ids.ApplicationID(appCreated.ApplicationID)

	cltCreated, err := usecaseop.Run(ctx, uow, clientops.CreateClient(clientRepo), clientops.CreateCommand{
		Name:       "FF Revision Client",
		Identifier: "ffrev-client",
	}, ec)
	require.NoError(t, err)
	cltID := ids.ClientID(cltCreated.ClientID)

	_, err = usecaseop.Run(ctx, uow, appops.EnableApplicationForClient(appRepo, clientRepo, cfgRepo), appops.EnableForClientCommand{
		ApplicationID: string(appID),
		ClientID:      string(cltID),
	}, ec)
	require.NoError(t, err)

	fl, err := featureflag.NewFlag(appID, "billing.new_checkout", featureflag.ValueBool, nil, false)
	require.NoError(t, err)
	_, err = usecaseop.Run(ctx, uow, usecaseop.Operation[struct{}, flagTestEvent]{
		Name:      "SaveTestFlag",
		Authorize: usecaseop.Public[struct{}],
		Execute: func(_ context.Context, _ struct{}, ec usecase.ExecutionContext) (usecaseop.Plan[flagTestEvent], error) {
			return usecaseop.Save(fl, ffRepo, flagTestEvent{meta: usecase.NewEventMetadata(ec, "platform:admin:feature-flag:updated", "platform:admin", "s")}), nil
		},
	}, struct{}{}, ec)
	require.NoError(t, err)

	ov := featureflag.NewClientOverride(fl, cltID)
	ov.Value = true
	_, err = usecaseop.Run(ctx, uow, usecaseop.Operation[struct{}, flagTestEvent]{
		Name:      "SaveTestOverride",
		Authorize: usecaseop.Public[struct{}],
		Execute: func(_ context.Context, _ struct{}, ec usecase.ExecutionContext) (usecaseop.Plan[flagTestEvent], error) {
			return usecaseop.Save(ov, ffRepo.Overrides(), flagTestEvent{meta: usecase.NewEventMetadata(ec, "platform:admin:feature-flag:updated", "platform:admin", "s")}), nil
		},
	}, struct{}{}, ec)
	require.NoError(t, err)

	rev0 := mustRev(t, ffRepo, appID)
	snap0, err := ffRepo.BuildSnapshot(ctx, appID, "ffrev-app")
	require.NoError(t, err)
	require.Len(t, snap0.Flags[0].ClientOverrides, 1)

	// 1) Suspending the client bumps the app revision and removes the override from active snapshot.
	_, err = usecaseop.Run(ctx, uow, clientops.SuspendClient(clientRepo), clientops.SuspendCommand{
		ID:     string(cltID),
		Reason: "billing hold",
	}, ec)
	require.NoError(t, err)
	rev1 := mustRev(t, ffRepo, appID)
	assert.Greater(t, rev1, rev0, "suspending client with override must bump ffg_app_revisions")
	snap1, err := ffRepo.BuildSnapshot(ctx, appID, "ffrev-app")
	require.NoError(t, err)
	assert.Empty(t, snap1.Flags[0].ClientOverrides)

	// 2) Re-activating the client bumps the app revision again.
	_, err = usecaseop.Run(ctx, uow, clientops.ActivateClient(clientRepo), clientops.ActivateCommand{
		ID: string(cltID),
	}, ec)
	require.NoError(t, err)
	rev2 := mustRev(t, ffRepo, appID)
	assert.Greater(t, rev2, rev1, "activating client with override must bump ffg_app_revisions")

	// 3) Disabling app for client bumps the app revision.
	_, err = usecaseop.Run(ctx, uow, appops.DisableApplicationForClient(cfgRepo), appops.DisableForClientCommand{
		ApplicationID: string(appID),
		ClientID:      string(cltID),
	}, ec)
	require.NoError(t, err)
	rev3 := mustRev(t, ffRepo, appID)
	assert.Greater(t, rev3, rev2, "disabling app for client with override must bump ffg_app_revisions")

	// 4) Deactivating + deleting the application cleans up ffg_flags, ffg_client_overrides, and ffg_app_revisions.
	_, err = usecaseop.Run(ctx, uow, appops.DeactivateApplication(appRepo), appops.DeactivateCommand{
		ID: string(appID),
	}, ec)
	require.NoError(t, err)
	_, err = usecaseop.Run(ctx, uow, appops.DeleteApplication(appRepo), appops.DeleteCommand{
		ID: string(appID),
	}, ec)
	require.NoError(t, err)

	var flagsLeft, ovLeft, revLeft int
	require.NoError(t, pool.QueryRow(ctx, `SELECT count(*) FROM ffg_flags WHERE application_id = $1`, string(appID)).Scan(&flagsLeft))
	require.NoError(t, pool.QueryRow(ctx, `SELECT count(*) FROM ffg_client_overrides WHERE application_id = $1`, string(appID)).Scan(&ovLeft))
	require.NoError(t, pool.QueryRow(ctx, `SELECT count(*) FROM ffg_app_revisions WHERE application_id = $1`, string(appID)).Scan(&revLeft))
	assert.Zero(t, flagsLeft)
	assert.Zero(t, ovLeft)
	assert.Zero(t, revLeft)
}
