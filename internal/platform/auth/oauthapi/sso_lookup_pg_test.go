//go:build integration

package oauthapi

import (
	"context"
	"net/http"
	"testing"

	"github.com/jackc/pgx/v5/pgxpool"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/emaildomainmapping"
)

// With the sign-in recency rule on, a developer credential is refused while it
// cannot be told whether the developer's account is SSO-managed.
func TestDeveloperCredentialRefusedWhenTheSSOLookupFails(t *testing.T) {
	enc := ssoDevEncryption(t)
	s := ssoDevState(t, enc, 30)
	pid, secret := ssoDeveloper(t, "lookupdown", true, 0)
	down, err := pgxpool.New(context.Background(), "postgres://u:p@127.0.0.1:1/db?connect_timeout=2")
	require.NoError(t, err)
	t.Cleanup(down.Close)
	s.Mappings = emaildomainmapping.NewRepository(down)

	status, body := devToken(t, s, pid, secret)
	require.Equal(t, http.StatusInternalServerError, status, body)
	require.NotContains(t, body, "access_token")
}
