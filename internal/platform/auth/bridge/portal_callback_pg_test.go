//go:build integration

package bridge

import (
	"context"
	"net/http"
	"net/http/httptest"
	"net/url"
	"strings"
	"testing"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/go-sdk/usecaseop"
	platformauth "github.com/logres-io/logres/internal/platform/auth"
	"github.com/logres-io/logres/internal/platform/auth/grantstore"
	authops "github.com/logres-io/logres/internal/platform/auth/operations"
	"github.com/logres-io/logres/internal/platform/client"
	clientops "github.com/logres-io/logres/internal/platform/client/operations"
	"github.com/logres-io/logres/internal/platform/credentialpublish"
	"github.com/logres-io/logres/internal/platform/portalauth"
	"github.com/logres-io/logres/internal/platform/portalidentity"
	platformmw "github.com/logres-io/logres/internal/platform/shared/middleware"
	"github.com/logres-io/logres/internal/testpg"
)

const portalIssuer = "https://fc.test"

// portalCallbackRig is the OIDC fixture with the portal plane wired: a tenant
// with a customer portal app and the OAuth client that fronts it.
type portalCallbackRig struct {
	*oidcTestFixture
	identities *portalidentity.Repository
	apps       *portalidentity.AppRepository
	clients    *client.Repository
	codes      *grantstore.AuthorizationCodeRepository
	tenant     string
	app        string
	oauth      string
}

const portalRedirect = "https://portal.acme.test/cb?tenant=acme"

func newPortalCallbackRig(t *testing.T) *portalCallbackRig {
	t.Helper()
	f := newOidcTestFixture(t)
	rig := &portalCallbackRig{
		oidcTestFixture: f,
		identities:      portalidentity.NewRepository(f.pool),
		apps:            portalidentity.NewAppRepository(f.pool),
		clients:         client.NewRepository(f.pool),
		codes:           grantstore.NewAuthorizationCodeRepository(f.pool),
	}
	portal := &portalauth.State{AuthCodes: rig.codes, Issuer: portalIssuer}
	f.endpoint.Portal = &PortalBridge{
		Flows: portalauth.NewFlowRepo(f.pool), Identities: rig.identities, Clients: rig.clients,
		Apps: rig.apps, IssueCode: portal.IssueCode, Issuer: portalIssuer,
	}
	rig.tenant = rig.newTenant(t, "acme-"+strings.TrimSuffix(f.domain, ".test"))
	rig.app = rig.newApp(t, "customers")
	rig.oauth = rig.newOAuthClient(t, &rig.app)
	return rig
}

func (rig *portalCallbackRig) newTenant(t *testing.T, identifier string) string {
	t.Helper()
	ev, err := usecaseop.Run(testpg.AnchorCtx(), testpg.NewUoW(t), clientops.CreateClient(rig.clients),
		clientops.CreateCommand{Name: identifier, Identifier: identifier}, testpg.TestEC())
	require.NoError(t, err)
	return ev.ClientID
}

func (rig *portalCallbackRig) newApp(t *testing.T, code string) string {
	t.Helper()
	ev, err := usecaseop.Run(testpg.AnchorCtx(), testpg.NewUoW(t), portalidentity.CreateApp(rig.apps, rig.clients),
		portalidentity.CreateAppCommand{ClientID: rig.tenant, Code: code, Name: code}, testpg.TestEC())
	require.NoError(t, err)
	return ev.AppID
}

func (rig *portalCallbackRig) newOAuthClient(t *testing.T, appID *string) string {
	t.Helper()
	ev, err := usecaseop.Run(testpg.AnchorCtx(), testpg.NewUoW(t),
		authops.CreateOAuthClient(platformauth.NewRepository(rig.pool).OAuthClients, credentialpublish.Config{}, platformauth.SigningAlgs{}),
		authops.CreateOAuthClientCommand{
			ClientName: "portal", ClientType: "PUBLIC", RedirectURIs: []string{portalRedirect},
			GrantTypes: []string{"authorization_code"}, PortalClientID: &rig.tenant, PortalAppID: appID,
		}, testpg.TestEC())
	require.NoError(t, err)
	return ev.ClientID
}

func (rig *portalCallbackRig) ensure(t *testing.T, tenant, email, appID string) string {
	t.Helper()
	ev, err := usecaseop.Run(testpg.AnchorCtx(), testpg.NewUoW(t), portalidentity.Ensure(rig.identities, rig.clients, rig.apps),
		portalidentity.EnsureCommand{ClientID: tenant, Email: email, Source: "INVITE", PortalAppID: appID}, testpg.TestEC())
	require.NoError(t, err)
	return ev.IdentityID
}

func (rig *portalCallbackRig) identity(t *testing.T, tenant, email string) *portalidentity.Identity {
	t.Helper()
	got, err := rig.identities.FindByClientAndEmail(context.Background(), tenant, email)
	require.NoError(t, err)
	return got
}

// callback drives the real callback for a portal login of email through
// oauthClientID: the state row handlePortalOIDCLogin would have stored, the
// binding cookie, and a verified id_token.
func (rig *portalCallbackRig) callback(t *testing.T, oauthClientID, email string) *httptest.ResponseRecorder {
	t.Helper()
	state := randString(16)
	s := NewLoginState(state, "", rig.identityProviderID, "", "nonce-"+state, "")
	s.PortalClientID = &rig.tenant
	s.OAuthClientID = &oauthClientID
	s.OAuthRedirectURI = new(portalRedirect)
	s.OAuthState = new("rp state&1")
	s.OAuthNonce = new("rp-nonce")
	s.OAuthCodeChallenge = new("rp-challenge")
	s.OAuthCodeChallengeMethod = new("S256")
	require.NoError(t, rig.states.Insert(context.Background(), s))

	rig.idp.idTokenClaims = map[string]any{"nonce": s.Nonce, "email": email, "name": "  Pat Portal ", "roles": []string{rig.rawIdpRoleName}}
	rig.lastSessionCalled = false
	req := httptest.NewRequest(http.MethodGet, "/auth/oidc/callback?state="+url.QueryEscape(state)+"&code=fake", nil)
	req.AddCookie(rig.endpoint.loginBindingCookie(state))
	rec := httptest.NewRecorder()
	rig.endpoint.handleCallback(rec, req)

	// Whatever the outcome, a portal login never signs in to the platform.
	assert.False(t, rig.lastSessionCalled, "a portal login wrote a platform session")
	for _, c := range rec.Result().Cookies() {
		assert.NotContains(t, []string{platformmw.SessionCookieName, platformmw.HostSessionCookieName}, c.Name)
	}
	var principals int
	require.NoError(t, rig.pool.QueryRow(context.Background(),
		`SELECT count(*) FROM iam_principals WHERE lower(email) = lower($1)`, email).Scan(&principals))
	assert.Zero(t, principals, "a portal login made a platform principal")
	return rec
}

// answer is where the portal app was sent.
func answer(t *testing.T, rec *httptest.ResponseRecorder) url.Values {
	t.Helper()
	require.Equal(t, http.StatusFound, rec.Code, rec.Body.String())
	loc, err := url.Parse(rec.Header().Get("Location"))
	require.NoError(t, err)
	assert.Equal(t, "https://portal.acme.test/cb", loc.Scheme+"://"+loc.Host+loc.Path)
	q := loc.Query()
	assert.Equal(t, "acme", q.Get("tenant"), "the redirect URI keeps its own query")
	assert.Equal(t, "rp state&1", q.Get("state"))
	assert.Equal(t, portalIssuer, q.Get("iss"))
	return q
}

// refused asserts access_denied and that no code exists for the OAuth client.
func (rig *portalCallbackRig) refused(t *testing.T, rec *httptest.ResponseRecorder, oauthClientID string) {
	t.Helper()
	q := answer(t, rec)
	assert.Equal(t, "access_denied", q.Get("error"))
	assert.Empty(t, q.Get("code"))
	assert.Zero(t, rig.codeCount(t, oauthClientID))
}

func (rig *portalCallbackRig) codeCount(t *testing.T, oauthClientID string) int {
	t.Helper()
	var n int
	require.NoError(t, rig.pool.QueryRow(context.Background(),
		`SELECT count(*) FROM oauth_oidc_payloads WHERE type = 'AuthorizationCode' AND payload->>'clientId' = $1`, oauthClientID).Scan(&n))
	return n
}

// A first login makes the tenant's portal identity, holding the app it came
// through and no other, and sends the app a code for that identity bound to the
// app's request. The second login is the same identity.
func TestPortalCallback_FirstLoginCreatesTheIdentityAndIssuesItsCode(t *testing.T) {
	rig := newPortalCallbackRig(t)
	otherApp := rig.newApp(t, "suppliers")
	otherTenant := rig.newTenant(t, "acme-two-"+strings.TrimSuffix(rig.domain, ".test"))
	email := "pat@" + rig.domain
	elsewhere := rig.ensure(t, otherTenant, email, "")

	q := answer(t, rig.callback(t, rig.oauth, email))
	assert.Empty(t, q.Get("error"))
	ident := rig.identity(t, rig.tenant, email)
	require.NotNil(t, ident)
	assert.NotEqual(t, elsewhere, ident.ID, "another tenant's identity for the address is not used")
	assert.Equal(t, portalidentity.SourceJIT, ident.Source)
	assert.Equal(t, "Pat Portal", ident.Name)
	assert.True(t, ident.HasApp(rig.app))
	assert.False(t, ident.HasApp(otherApp))
	assert.NotNil(t, ident.LastLoginAt)

	code, err := rig.codes.FindAndConsume(context.Background(), q.Get("code"))
	require.NoError(t, err)
	require.NotNil(t, code)
	assert.Equal(t, ident.ID, code.PrincipalID, "the code's subject is the portal identity")
	assert.Equal(t, rig.oauth, string(code.ClientID))
	assert.Equal(t, portalRedirect, code.RedirectURI)
	require.NotNil(t, code.CodeChallenge)
	assert.Equal(t, "rp-challenge", *code.CodeChallenge)
	assert.Equal(t, "S256", *code.CodeChallengeMethod)
	require.NotNil(t, code.Nonce)
	assert.Equal(t, "rp-nonce", *code.Nonce)

	q = answer(t, rig.callback(t, rig.oauth, strings.ToUpper(email)))
	require.NotEmpty(t, q.Get("code"))
	code, err = rig.codes.FindAndConsume(context.Background(), q.Get("code"))
	require.NoError(t, err)
	require.NotNil(t, code)
	assert.Equal(t, ident.ID, code.PrincipalID)
}

// Suspended stays suspended: the identity provider still vouching for someone
// neither lets them in nor reactivates them, whatever the address's casing.
func TestPortalCallback_SuspendedIdentityRefused(t *testing.T) {
	rig := newPortalCallbackRig(t)
	email := "suspended@" + rig.domain
	id := rig.ensure(t, rig.tenant, email, rig.app)
	_, err := usecaseop.Run(testpg.AnchorCtx(), testpg.NewUoW(t), portalidentity.SetStatus(rig.identities),
		portalidentity.SetStatusCommand{ClientID: rig.tenant, ID: id, Status: "DISABLED"}, testpg.TestEC())
	require.NoError(t, err)

	for _, asserted := range []string{email, "Suspended@" + rig.domain} {
		rig.refused(t, rig.callback(t, rig.oauth, asserted), rig.oauth)
	}
	got := rig.identity(t, rig.tenant, email)
	require.NotNil(t, got)
	assert.Equal(t, id, got.ID)
	assert.Equal(t, portalidentity.StatusDisabled, got.Status)
}

// An identity the tenant gave one portal is not let into, or granted, another
// by signing in there; once granted it is.
func TestPortalCallback_IdentityWithoutTheAppRefused(t *testing.T) {
	rig := newPortalCallbackRig(t)
	email := "supplier@" + rig.domain
	id := rig.ensure(t, rig.tenant, email, rig.newApp(t, "suppliers"))

	rig.refused(t, rig.callback(t, rig.oauth, email), rig.oauth)
	assert.False(t, rig.identity(t, rig.tenant, email).HasApp(rig.app), "the refused login granted the app")

	_, err := usecaseop.Run(testpg.AnchorCtx(), testpg.NewUoW(t), portalidentity.GrantApp(rig.identities, rig.apps),
		portalidentity.AppGrantCommand{ClientID: rig.tenant, IdentityID: id, PortalAppID: rig.app}, testpg.TestEC())
	require.NoError(t, err)
	assert.NotEmpty(t, answer(t, rig.callback(t, rig.oauth, email)).Get("code"))
}

// A portal app that is switched off admits nobody, and a first login through it
// leaves no identity behind.
func TestPortalCallback_InactiveAppRefused(t *testing.T) {
	rig := newPortalCallbackRig(t)
	known := "known@" + rig.domain
	rig.ensure(t, rig.tenant, known, rig.app)
	inactive := false
	_, err := usecaseop.Run(testpg.AnchorCtx(), testpg.NewUoW(t), portalidentity.UpdateApp(rig.apps),
		portalidentity.UpdateAppCommand{ClientID: rig.tenant, ID: rig.app, Active: &inactive}, testpg.TestEC())
	require.NoError(t, err)

	rig.refused(t, rig.callback(t, rig.oauth, known), rig.oauth)
	rig.refused(t, rig.callback(t, rig.oauth, "new@"+rig.domain), rig.oauth)
	assert.Nil(t, rig.identity(t, rig.tenant, "new@"+rig.domain))
}

// An identity provider vouches only for the domains it owns: an address outside
// them never reaches the portal, though the tenant knows it.
func TestPortalCallback_AddressOutsideTheProvidersDomainsRefused(t *testing.T) {
	rig := newPortalCallbackRig(t)
	const victim = "victim@not-this-provider.test"
	rig.ensure(t, rig.tenant, victim, rig.app)

	rec := rig.callback(t, rig.oauth, victim)
	assert.Equal(t, http.StatusForbidden, rec.Code, rec.Body.String())
	assert.Empty(t, rec.Header().Get("Location"))
	assert.Zero(t, rig.codeCount(t, rig.oauth))
}

// A portal state on a server without the portal plane fails closed: it must not
// fall through to a platform sign-in.
func TestPortalCallback_PortalNotWiredFailsClosed(t *testing.T) {
	rig := newPortalCallbackRig(t)
	rig.endpoint.Portal = nil
	rec := rig.callback(t, rig.oauth, "pat@"+rig.domain)
	assert.Equal(t, http.StatusInternalServerError, rec.Code, rec.Body.String())
	assert.Zero(t, rig.codeCount(t, rig.oauth))
	assert.Nil(t, rig.identity(t, rig.tenant, "pat@"+rig.domain))
}
