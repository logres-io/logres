//go:build integration

package bridge

import (
	"context"
	"net/http"
	"testing"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/principal"
)

// A domain with autoCreateUsers off creates no account through
// /auth/oidc/login?provider_id= either; someone who has one signs in.
func TestProviderDirect_DomainThatDoesNotCreateUsersRefusesNewcomers(t *testing.T) {
	f := newOidcTestFixture(t)
	idpID := f.newBareIdP(t)
	domain := uniqueDomain(t, "nocreate")
	f.mapDomain(t, domain, idpID, nil)
	_, err := f.pool.Exec(context.Background(),
		`UPDATE tnt_email_domain_mappings SET auto_create_users = FALSE WHERE email_domain = $1`, domain)
	require.NoError(t, err)

	rec := f.directCallback(t, idpID, map[string]any{"email": "newcomer@" + domain})
	assert.Equal(t, http.StatusForbidden, rec.Code, rec.Body.String())
	assert.Equal(t, "NO_ACCOUNT", envelopeCode(t, rec), rec.Body.String())
	assert.False(t, f.lastSessionCalled, "no session")
	created, err := principal.NewRepository(f.pool).FindByEmail(context.Background(), "newcomer@"+domain)
	require.NoError(t, err)
	assert.Nil(t, created, "no account is created")

	existing := f.newPortalUser(t, "a@"+domain)
	rec = f.directCallback(t, idpID, map[string]any{"email": "a@" + domain})
	require.Equal(t, http.StatusOK, rec.Code, rec.Body.String())
	assert.Equal(t, string(existing.ID), f.lastSessionPrincipalID)
}
