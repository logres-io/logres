//go:build integration

package api

import (
	"context"
	"testing"

	"github.com/jackc/pgx/v5/pgxpool"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/go-sdk/usecaseop"
	"github.com/logres-io/logres/internal/platform/client"
	clientops "github.com/logres-io/logres/internal/platform/client/operations"
	"github.com/logres-io/logres/internal/platform/identityprovider"
	"github.com/logres-io/logres/internal/platform/portalidentity"
	"github.com/logres-io/logres/internal/platform/shared/apicommon"
	"github.com/logres-io/logres/internal/platform/shared/auth"
	"github.com/logres-io/logres/internal/testpg"
)

// A failed identity-provider lookup sends no set-password invite: the domain
// may be one that signs in at its own provider.
func TestEnsurePortalUser_LookupFailureInvitesNobody(t *testing.T) {
	ctx := context.Background()
	down, err := pgxpool.New(ctx, "postgres://u:p@127.0.0.1:1/db?connect_timeout=2")
	require.NoError(t, err)
	t.Cleanup(down.Close)
	pool := testpg.Pool(t)
	clients := client.NewRepository(pool)
	uow := testpg.NewUoW(t)
	clientEv, err := usecaseop.Run(ctx, uow, clientops.CreateClient(clients),
		clientops.CreateCommand{Name: "Ensure Down Co", Identifier: "ensure-down-co"}, testpg.TestEC())
	require.NoError(t, err)

	minter := &fakeInviteMinter{}
	s := &State{
		Identities: portalidentity.NewRepository(pool), Clients: clients, UoW: uow,
		Invites: minter, IdPs: identityprovider.NewRepository(down),
	}
	admin := auth.WithContext(ctx, &auth.AuthContext{
		PrincipalID: "prn_ensuredown_admin", Scope: auth.ScopeAnchor,
		Permissions: []string{"platform:iam:portal-user:manage"},
	})
	_, err = s.ensure(admin, &apicommon.In[PortalUserRequest]{Body: PortalUserRequest{
		ClientID: clientEv.ClientID, Email: "pat@lookupdown.test",
	}})
	assert.Error(t, err)
	assert.Empty(t, minter.setPasswordInvites)
}
