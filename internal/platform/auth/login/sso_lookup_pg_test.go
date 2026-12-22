//go:build integration

package login

import (
	"bytes"
	"context"
	"crypto/rand"
	"crypto/rsa"
	"crypto/x509"
	"encoding/pem"
	"net/http"
	"net/http/httptest"
	"testing"

	"github.com/jackc/pgx/v5/pgxpool"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/auth/provider"
	"github.com/logres-io/logres/internal/platform/auth/sessionstore"
	"github.com/logres-io/logres/internal/platform/emaildomainmapping"
	"github.com/logres-io/logres/internal/platform/identityprovider"
	"github.com/logres-io/logres/internal/platform/mfa"
	"github.com/logres-io/logres/internal/platform/role"
	"github.com/logres-io/logres/internal/platform/shared/auth"
	platformmw "github.com/logres-io/logres/internal/platform/shared/middleware"
	"github.com/logres-io/logres/internal/testpg"
)

// A domain-mapping lookup that fails must not open the password path, nor
// report a domain as a password domain.
func TestSignInMethodLookupFailureFailsClosed(t *testing.T) {
	rig := newForceChangeRig(t)
	const pw = "CurrentPass-2026!"
	p := rig.newUser(t, "lookup-fails@example.test", pw, false)

	// Nothing listens on port 1: every mapping lookup fails, the rest works.
	down, err := pgxpool.New(context.Background(), "postgres://u:p@127.0.0.1:1/db?connect_timeout=2")
	require.NoError(t, err)
	t.Cleanup(down.Close)
	pool := testpg.Pool(t)
	key, err := rsa.GenerateKey(rand.Reader, 2048)
	require.NoError(t, err)
	prov, err := provider.NewProvider(provider.Config{
		Issuer: "https://test.example", Audience: "https://test.example",
		SigningKey: pem.EncodeToMemory(&pem.Block{Type: "RSA PRIVATE KEY", Bytes: x509.MarshalPKCS1PrivateKey(key)}),
		Sessions:   sessionstore.New(pool),
	}, rig.principals, role.NewRepository(pool))
	require.NoError(t, err)
	e := New(Config{
		Principals:        rig.principals,
		Mappings:          emaildomainmapping.NewRepository(down),
		IdentityProviders: identityprovider.NewRepository(pool),
		Provider:          prov,
	})
	call := func(h http.HandlerFunc, method, target, body string, ctx context.Context) *httptest.ResponseRecorder {
		req := httptest.NewRequest(method, target, bytes.NewBufferString(body))
		if ctx != nil {
			req = req.WithContext(ctx)
		}
		rec := httptest.NewRecorder()
		h(rec, req)
		return rec
	}
	signedIn := auth.WithContext(context.Background(), &auth.AuthContext{PrincipalID: p.ID.String()})

	for name, rec := range map[string]*httptest.ResponseRecorder{
		"password login":   call(e.handleLogin, http.MethodPost, "/auth/login", `{"email":"lookup-fails@example.test","password":"`+pw+`"}`, nil),
		"check-domain":     call(e.handleCheckDomain, http.MethodPost, "/auth/check-domain", `{"email":"lookup-fails@example.test"}`, nil),
		"check-domain GET": call(e.handleCheckDomainQuery, http.MethodGet, "/auth/check-domain?email=lookup-fails@example.test", "", nil),
		"change password": call(e.handleChangePassword, http.MethodPost, "/auth/change-password",
			`{"currentPassword":"`+pw+`","newPassword":"NextChosenPass-2026!"}`, signedIn),
	} {
		assert.Equal(t, http.StatusInternalServerError, rec.Code, "%s: %s", name, rec.Body.String())
		assert.Empty(t, rec.Header().Values("Set-Cookie"), name)
	}
}

// No email code is sent to a caller who could not submit the change.
func TestSendEmailCodeRefusesBearers(t *testing.T) {
	e, principalID := sendEmailCodeState(t, "bearer-code@change-password.test", mfa.MethodEmailPin)
	req := httptest.NewRequest(http.MethodPost, "/auth/change-password/send-email-code", nil)
	req = req.WithContext(platformmw.WithBearerAuth(auth.WithContext(req.Context(), &auth.AuthContext{PrincipalID: principalID})))
	rec := httptest.NewRecorder()
	e.handleChangePasswordSendEmailCode(rec, req)
	assert.Equal(t, http.StatusForbidden, rec.Code, rec.Body.String())
	assert.Contains(t, rec.Body.String(), "SESSION_REQUIRED")
}
