//go:build integration

package portalauth

import (
	"context"
	"net/http"
	"testing"

	"github.com/jackc/pgx/v5/pgxpool"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/identityprovider"
	"github.com/logres-io/logres/internal/platform/portalidentity"
	"github.com/logres-io/logres/internal/testpg"
)

// A failed identity-provider lookup neither checks a portal password nor
// accepts a reset request.
func TestPortalSSOLookupFailureFailsClosed(t *testing.T) {
	ctx := context.Background()
	down, err := pgxpool.New(ctx, "postgres://u:p@127.0.0.1:1/db?connect_timeout=2")
	require.NoError(t, err)
	t.Cleanup(down.Close)
	pool := testpg.Pool(t)
	s := &State{
		Identities: portalidentity.NewRepository(pool),
		IdPs:       identityprovider.NewRepository(down),
		Flows:      NewFlowRepo(pool),
	}
	flow, err := NewLoginFlow("oac-lookup-down", "clt_lookupdown", "https://portal.example.test/cb", "s")
	require.NoError(t, err)
	require.NoError(t, s.Flows.Insert(ctx, flow))

	rec := postJSON(t, s.PasswordLogin, "/portal/auth/login",
		map[string]string{"flowId": flow.ID, "email": "pat@lookup-down.test", "password": "whatever-123456"})
	assert.Equal(t, http.StatusInternalServerError, rec.Code, rec.Body.String())
	rec = postJSON(t, s.RequestPasswordReset, "/portal/auth/password-reset",
		map[string]string{"flowId": flow.ID, "email": "pat@lookup-down.test"})
	assert.Equal(t, http.StatusInternalServerError, rec.Code, rec.Body.String())
}
