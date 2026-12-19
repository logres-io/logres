//go:build integration

package bridge

import (
	"context"
	"net/http"
	"net/http/httptest"
	"net/url"
	"testing"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/loginattempt"
)

func TestOIDCLoginForwardsLoginHintAndPrompt(t *testing.T) {
	f := newOidcTestFixture(t)
	ctx := context.Background()

	// Valid same-domain login_hint and allow-listed prompt are forwarded upstream
	// and persisted on the login state row.
	req := httptest.NewRequest(http.MethodGet,
		"/auth/oidc/login?domain="+f.domain+"&login_hint="+url.QueryEscape("Alice@"+f.domain)+"&prompt=select_account", nil)
	rec := httptest.NewRecorder()
	f.endpoint.handleLogin(rec, req)
	require.Equal(t, http.StatusFound, rec.Code)

	loc, err := url.Parse(rec.Header().Get("Location"))
	require.NoError(t, err)
	assert.Equal(t, "alice@"+f.domain, loc.Query().Get("login_hint"))
	assert.Equal(t, "select_account", loc.Query().Get("prompt"))

	state := loc.Query().Get("state")
	require.NotEmpty(t, state)
	stored, err := f.states.FindByState(ctx, state)
	require.NoError(t, err)
	require.NotNil(t, stored)
	require.NotNil(t, stored.ExpectedEmail)
	assert.Equal(t, "alice@"+f.domain, *stored.ExpectedEmail)

	// Cross-domain login_hint and unknown prompt values are dropped.
	req2 := httptest.NewRequest(http.MethodGet,
		"/auth/oidc/login?domain="+f.domain+"&login_hint="+url.QueryEscape("mallory@other.example")+"&prompt=consent", nil)
	rec2 := httptest.NewRecorder()
	f.endpoint.handleLogin(rec2, req2)
	require.Equal(t, http.StatusFound, rec2.Code)

	loc2, err := url.Parse(rec2.Header().Get("Location"))
	require.NoError(t, err)
	assert.Empty(t, loc2.Query().Get("login_hint"))
	assert.Empty(t, loc2.Query().Get("prompt"))
}

func TestOIDCCallbackRejectsIdentityMismatch(t *testing.T) {
	f := newOidcTestFixture(t)
	ctx := context.Background()

	startFor := func(t *testing.T, expectedEmail string) (string, *http.Cookie) {
		t.Helper()
		req := httptest.NewRequest(http.MethodGet,
			"/auth/oidc/login?domain="+f.domain+
				"&login_hint="+url.QueryEscape(expectedEmail)+
				"&return_url="+url.QueryEscape("/ui/auth/callback")+
				"&oauth_client_id=app_1&oauth_redirect_uri="+url.QueryEscape("https://app.example/cb")+"&oauth_state=st1", nil)
		rec := httptest.NewRecorder()
		f.endpoint.handleLogin(rec, req)
		require.Equal(t, http.StatusFound, rec.Code)
		loc, err := url.Parse(rec.Header().Get("Location"))
		require.NoError(t, err)
		state := loc.Query().Get("state")
		nonce := loc.Query().Get("nonce")
		f.idp.idTokenClaims = map[string]any{
			"nonce": nonce, "email": "bob@" + f.domain,
			"preferred_username": "robert@" + f.domain, "name": "Bob Builder",
		}
		var binding *http.Cookie
		for _, c := range rec.Result().Cookies() {
			if c.Name == f.endpoint.loginBindingCookieName(state) {
				binding = c
			}
		}
		require.NotNil(t, binding)
		return state, binding
	}

	t.Run("non-HTML caller gets 403 IDENTITY_MISMATCH JSON and no session or user", func(t *testing.T) {
		f.lastSessionCalled = false
		state, binding := startFor(t, "alice@"+f.domain)

		req := httptest.NewRequest(http.MethodGet, "/auth/oidc/callback?state="+state+"&code=fake-code", nil)
		req.AddCookie(binding)
		rec := httptest.NewRecorder()
		f.endpoint.handleCallback(rec, req)

		require.Equal(t, http.StatusForbidden, rec.Code, rec.Body.String())
		assert.Equal(t, "IDENTITY_MISMATCH", envelopeCode(t, rec))
		assert.False(t, f.lastSessionCalled, "no session may be issued on identity mismatch")

		bob, err := f.endpoint.principals.FindByEmail(ctx, "bob@"+f.domain)
		require.NoError(t, err)
		assert.Nil(t, bob, "mismatched user must not be JIT-provisioned")
	})

	t.Run("browser HTML callback invokes IdentityMismatchHandler with verified details and select_account retry", func(t *testing.T) {
		f.lastSessionCalled = false
		var got IdentityMismatchInfo
		called := false
		f.endpoint.IdentityMismatchHandler = func(w http.ResponseWriter, _ *http.Request, info IdentityMismatchInfo) {
			called = true
			got = info
			w.WriteHeader(http.StatusForbidden)
		}
		t.Cleanup(func() { f.endpoint.IdentityMismatchHandler = nil })

		state, binding := startFor(t, "alice@"+f.domain)
		req := httptest.NewRequest(http.MethodGet, "/auth/oidc/callback?state="+state+"&code=fake-code", nil)
		req.Header.Set("Accept", "text/html,application/xhtml+xml")
		req.AddCookie(binding)
		rec := httptest.NewRecorder()
		f.endpoint.handleCallback(rec, req)

		require.Equal(t, http.StatusForbidden, rec.Code)
		require.True(t, called)
		assert.False(t, f.lastSessionCalled)
		assert.Equal(t, "alice@"+f.domain, got.RequestedEmail)
		assert.Equal(t, "bob@"+f.domain, got.ReturnedEmail)
		assert.Equal(t, "robert@"+f.domain, got.ReturnedUsername, "a username that differs from the email is shown")
		assert.Equal(t, "Bob Builder", got.ReturnedName)
		assert.False(t, got.DomainMismatch)
		assert.NotEmpty(t, got.ProviderName)

		retryURL, err := url.Parse(got.RetryURL)
		require.NoError(t, err)
		assert.Equal(t, "/auth/oidc/login", retryURL.Path)
		assert.Equal(t, "select_account", retryURL.Query().Get("prompt"))
		assert.Equal(t, "alice@"+f.domain, retryURL.Query().Get("login_hint"))
		assert.Equal(t, "app_1", retryURL.Query().Get("oauth_client_id"))

		loginURL, err := url.Parse(got.LoginURL)
		require.NoError(t, err)
		assert.Equal(t, "/ui/auth/login", loginURL.Path)
		assert.Equal(t, "true", loginURL.Query().Get("oauth"))
		assert.Equal(t, "app_1", loginURL.Query().Get("client_id"))
	})

	t.Run("case-insensitive matching email completes login normally", func(t *testing.T) {
		f.lastSessionCalled = false
		req := httptest.NewRequest(http.MethodGet,
			"/auth/oidc/login?domain="+f.domain+"&login_hint="+url.QueryEscape("Alice@"+f.domain), nil)
		rec := httptest.NewRecorder()
		f.endpoint.handleLogin(rec, req)
		require.Equal(t, http.StatusFound, rec.Code)

		loc, err := url.Parse(rec.Header().Get("Location"))
		require.NoError(t, err)
		state := loc.Query().Get("state")
		f.idp.idTokenClaims = map[string]any{"nonce": loc.Query().Get("nonce"), "email": "alice@" + f.domain}

		cb := httptest.NewRequest(http.MethodGet, "/auth/oidc/callback?state="+state+"&code=fake-code", nil)
		for _, c := range rec.Result().Cookies() {
			if c.Name == f.endpoint.loginBindingCookieName(state) {
				cb.AddCookie(c)
			}
		}
		cbRec := httptest.NewRecorder()
		f.endpoint.handleCallback(cbRec, cb)
		require.Equal(t, http.StatusOK, cbRec.Code, cbRec.Body.String())
		assert.True(t, f.lastSessionCalled)
	})
}

func TestOIDCCallbackRecordsOAuthClientContext(t *testing.T) {
	f := newOidcTestFixture(t)
	ctx := context.Background()
	attempts := loginattempt.NewRepository(f.pool)
	f.endpoint.LoginAttempts = attempts

	email := "client-ctx@" + f.domain
	req := httptest.NewRequest(http.MethodGet,
		"/auth/oidc/login?domain="+f.domain+
			"&login_hint="+url.QueryEscape(email)+
			"&oauth_client_id=client_integral"+
			"&oauth_redirect_uri="+url.QueryEscape("https://integral.example.com/flowcatalyst/callback?foo=bar#frag"), nil)
	rec := httptest.NewRecorder()
	f.endpoint.handleLogin(rec, req)
	require.Equal(t, http.StatusFound, rec.Code)

	loc, err := url.Parse(rec.Header().Get("Location"))
	require.NoError(t, err)
	state := loc.Query().Get("state")
	f.idp.idTokenClaims = map[string]any{"nonce": loc.Query().Get("nonce"), "email": email}

	cb := httptest.NewRequest(http.MethodGet, "/auth/oidc/callback?state="+state+"&code=fake-code", nil)
	for _, c := range rec.Result().Cookies() {
		if c.Name == f.endpoint.loginBindingCookieName(state) {
			cb.AddCookie(c)
		}
	}
	cbRec := httptest.NewRecorder()
	f.endpoint.handleCallback(cbRec, cb)
	require.Equal(t, http.StatusOK, cbRec.Code, cbRec.Body.String())

	rows, err := attempts.FindRecentByIdentifier(ctx, email, 5)
	require.NoError(t, err)
	require.Len(t, rows, 1)
	assert.Equal(t, loginattempt.OutcomeSuccess, rows[0].Outcome)
	require.NotNil(t, rows[0].OAuthClientID)
	require.NotNil(t, rows[0].RedirectURI)
	assert.Equal(t, "client_integral", *rows[0].OAuthClientID)
	assert.Equal(t, "https://integral.example.com/flowcatalyst/callback", *rows[0].RedirectURI)
}

// startOIDCLogin begins an OIDC login with loginHint, sets the upstream
// id_token claims (nonce added) and returns a callback request carrying the
// login binding cookie.
func startOIDCLogin(t *testing.T, f *oidcTestFixture, loginHint string, claims map[string]any) *http.Request {
	t.Helper()
	req := httptest.NewRequest(http.MethodGet,
		"/auth/oidc/login?domain="+f.domain+"&login_hint="+url.QueryEscape(loginHint), nil)
	rec := httptest.NewRecorder()
	f.endpoint.handleLogin(rec, req)
	require.Equal(t, http.StatusFound, rec.Code)
	loc, err := url.Parse(rec.Header().Get("Location"))
	require.NoError(t, err)
	state := loc.Query().Get("state")
	claims["nonce"] = loc.Query().Get("nonce")
	f.idp.idTokenClaims = claims

	cb := httptest.NewRequest(http.MethodGet, "/auth/oidc/callback?state="+state+"&code=fake-code", nil)
	for _, c := range rec.Result().Cookies() {
		if c.Name == f.endpoint.loginBindingCookieName(state) {
			cb.AddCookie(c)
		}
	}
	return cb
}

func TestOIDCIdentityMismatchRecordsRequestedIdentifier(t *testing.T) {
	f := newOidcTestFixture(t)
	ctx := context.Background()
	attempts := loginattempt.NewRepository(f.pool)
	f.endpoint.LoginAttempts = attempts

	requested := "requested-user@" + f.domain
	returned := "signed-in-user@" + f.domain
	cb := startOIDCLogin(t, f, requested, map[string]any{"email": returned, "preferred_username": returned})
	rec := httptest.NewRecorder()
	f.endpoint.handleCallback(rec, cb)
	require.Equal(t, http.StatusForbidden, rec.Code, rec.Body.String())

	rows, err := attempts.FindRecentByIdentifier(ctx, returned, 5)
	require.NoError(t, err)
	require.Len(t, rows, 1)
	assert.Equal(t, loginattempt.OutcomeFailure, rows[0].Outcome)
	require.NotNil(t, rows[0].RequestedIdentifier)
	assert.Equal(t, requested, *rows[0].RequestedIdentifier)
	assert.Equal(t, map[string]string{"email": returned, "preferred_username": returned}, rows[0].IdPClaims)
}

func TestOIDCRejectionStoresIdPClaimsButNotRoles(t *testing.T) {
	f := newOidcTestFixture(t)
	ctx := context.Background()
	attempts := loginattempt.NewRepository(f.pool)
	f.endpoint.LoginAttempts = attempts

	returned := "claims-user@" + f.domain
	cb := startOIDCLogin(t, f, "typo-user@"+f.domain, map[string]any{
		"email": returned, "preferred_username": "claims.upn@" + f.domain, "oid": "oid-9", "name": "Claims User",
		"roles": []string{"secret-role"}, "groups": []string{"secret-group"},
	})
	rec := httptest.NewRecorder()
	f.endpoint.handleCallback(rec, cb)
	require.Equal(t, http.StatusForbidden, rec.Code, rec.Body.String())

	rows, err := attempts.FindRecentByIdentifier(ctx, returned, 5)
	require.NoError(t, err)
	require.Len(t, rows, 1)
	assert.Equal(t, "claims.upn@"+f.domain, rows[0].IdPClaims["preferred_username"])
	assert.Equal(t, "oid-9", rows[0].IdPClaims["oid"])
	assert.Equal(t, "Claims User", rows[0].IdPClaims["name"])
	for _, v := range rows[0].IdPClaims {
		assert.NotContains(t, v, "secret")
	}
}

func TestOIDCPreferredUsernameMatchCompletesLogin(t *testing.T) {
	f := newOidcTestFixture(t)
	ctx := context.Background()
	attempts := loginattempt.NewRepository(f.pool)
	f.endpoint.LoginAttempts = attempts
	f.lastSessionCalled = false

	// Entra: the user typed their UPN; the email claim is a different mail
	// attribute of the same account.
	upn := "alice.smith@" + f.domain
	mail := "alices@" + f.domain
	cb := startOIDCLogin(t, f, upn, map[string]any{"email": mail, "preferred_username": upn})
	rec := httptest.NewRecorder()
	f.endpoint.handleCallback(rec, cb)
	require.Equal(t, http.StatusOK, rec.Code, rec.Body.String())
	assert.True(t, f.lastSessionCalled)

	// The principal is resolved by the email claim, not the UPN.
	p, err := f.endpoint.principals.FindByEmail(ctx, mail)
	require.NoError(t, err)
	assert.NotNil(t, p)

	rows, err := attempts.FindRecentByIdentifier(ctx, mail, 5)
	require.NoError(t, err)
	require.Len(t, rows, 1)
	assert.Equal(t, loginattempt.OutcomeSuccess, rows[0].Outcome)
	require.NotNil(t, rows[0].RequestedIdentifier)
	assert.Equal(t, upn, *rows[0].RequestedIdentifier)
	assert.Nil(t, rows[0].IdPClaims, "successful logins keep no claims")
}

func TestOIDCIdentityMismatchLogsReturnedClaims(t *testing.T) {
	f := newOidcTestFixture(t)
	logs := captureLogs(t)

	requested := "typed-user@" + f.domain
	returned := "session-user@" + f.domain
	cb := startOIDCLogin(t, f, requested, map[string]any{
		"email":              returned,
		"preferred_username": "session.upn@" + f.domain,
		"oid":                "oid-123",
		"name":               "Session User",
		"roles":              []string{"secret-role"},
	})
	rec := httptest.NewRecorder()
	f.endpoint.handleCallback(rec, cb)
	require.Equal(t, http.StatusForbidden, rec.Code, rec.Body.String())

	assert.Equal(t, 1, logs.count("SSO login rejected"))
	assert.Equal(t, 1, logs.count("requested_email="+requested))
	assert.Equal(t, 1, logs.count("claim_email="+returned))
	assert.Equal(t, 1, logs.count("claim_preferred_username=session.upn@"+f.domain))
	assert.Equal(t, 1, logs.count("claim_oid=oid-123"))
	assert.Equal(t, 0, logs.count("secret-role"), "roles must not be logged")
}

func TestOIDCSuccessfulLoginLogsNoRejection(t *testing.T) {
	f := newOidcTestFixture(t)
	logs := captureLogs(t)

	email := "ok-user@" + f.domain
	cb := startOIDCLogin(t, f, email, map[string]any{"email": email})
	rec := httptest.NewRecorder()
	f.endpoint.handleCallback(rec, cb)
	require.Equal(t, http.StatusOK, rec.Code, rec.Body.String())
	assert.Equal(t, 0, logs.count("SSO login rejected"))
}

// setMappingSSOOptions sets the fixture domain's SSO login options.
func setMappingSSOOptions(t *testing.T, f *oidcTestFixture, matchRequestedEmail, forceIDPLogin bool) {
	t.Helper()
	_, err := f.pool.Exec(context.Background(),
		`UPDATE tnt_email_domain_mappings SET match_requested_email = $2, force_idp_login = $3 WHERE id = $1`,
		f.mappingID, matchRequestedEmail, forceIDPLogin)
	require.NoError(t, err)
}

// A domain that turns the match off accepts a different returned identity
// as itself: the account comes from the verified id_token, never from the
// hint, and the attempt keeps what was requested.
func TestOIDCRequestedEmailMismatchAcceptedWhenDomainTurnsMatchOff(t *testing.T) {
	f := newOidcTestFixture(t)
	ctx := context.Background()
	attempts := loginattempt.NewRepository(f.pool)
	f.endpoint.LoginAttempts = attempts
	setMappingSSOOptions(t, f, false, false)
	f.lastSessionCalled = false
	logs := captureLogs(t)

	hinted := "previous-user@" + f.domain
	actual := "current-user@" + f.domain
	cb := startOIDCLogin(t, f, hinted, map[string]any{"email": actual})
	rec := httptest.NewRecorder()
	f.endpoint.handleCallback(rec, cb)
	require.Equal(t, http.StatusOK, rec.Code, rec.Body.String())
	assert.True(t, f.lastSessionCalled)

	actualP, err := f.endpoint.principals.FindByEmail(ctx, actual)
	require.NoError(t, err)
	assert.NotNil(t, actualP, "the session is for the IdP's identity")
	hintedP, err := f.endpoint.principals.FindByEmail(ctx, hinted)
	require.NoError(t, err)
	assert.Nil(t, hintedP, "the hinted email is never used to find or create an account")

	rows, err := attempts.FindRecentByIdentifier(ctx, actual, 5)
	require.NoError(t, err)
	require.Len(t, rows, 1)
	assert.Equal(t, loginattempt.OutcomeSuccess, rows[0].Outcome)
	require.NotNil(t, rows[0].RequestedIdentifier)
	assert.Equal(t, hinted, *rows[0].RequestedIdentifier)
	assert.Equal(t, 1, logs.count("differs from the requested email; accepted"))
	assert.Equal(t, 0, logs.count("SSO login rejected"))
}

// A new mapping requires the match: the fixture's mapping, created through the
// identity provider with no options given, refuses a different identity.
func TestOIDCMappingRequiresRequestedEmailMatchByDefault(t *testing.T) {
	f := newOidcTestFixture(t)
	var match, force bool
	require.NoError(t, f.pool.QueryRow(context.Background(),
		`SELECT match_requested_email, force_idp_login FROM tnt_email_domain_mappings WHERE id = $1`,
		f.mappingID).Scan(&match, &force))
	assert.True(t, match)
	assert.False(t, force)

	cb := startOIDCLogin(t, f, "someone-else@"+f.domain, map[string]any{"email": "signed-in@" + f.domain})
	rec := httptest.NewRecorder()
	f.endpoint.handleCallback(rec, cb)
	assert.Equal(t, http.StatusForbidden, rec.Code, rec.Body.String())
}

// force_idp_login sends prompt=login to the IdP, replacing a requested
// select_account; without it the requested prompt passes through.
func TestOIDCForceIDPLoginSendsPromptLogin(t *testing.T) {
	f := newOidcTestFixture(t)
	promptFor := func(query string) string {
		t.Helper()
		rec := httptest.NewRecorder()
		f.endpoint.handleLogin(rec, httptest.NewRequest(http.MethodGet, "/auth/oidc/login?domain="+f.domain+query, nil))
		require.Equal(t, http.StatusFound, rec.Code, rec.Body.String())
		loc, err := url.Parse(rec.Header().Get("Location"))
		require.NoError(t, err)
		return loc.Query().Get("prompt")
	}

	assert.Empty(t, promptFor(""))
	assert.Equal(t, "select_account", promptFor("&prompt=select_account"))

	setMappingSSOOptions(t, f, true, true)
	assert.Equal(t, "login", promptFor(""))
	assert.Equal(t, "login", promptFor("&prompt=select_account"))
	assert.Equal(t, "login", promptFor("&login_hint="+url.QueryEscape("a@"+f.domain)))
}

// startOIDCLoginQuery starts a sign-in with extra query parameters and
// returns the callback request and the authorize URL the browser was sent to.
func startOIDCLoginQuery(t *testing.T, f *oidcTestFixture, query string, claims map[string]any) (*http.Request, *url.URL) {
	t.Helper()
	rec := httptest.NewRecorder()
	f.endpoint.handleLogin(rec, httptest.NewRequest(http.MethodGet, "/auth/oidc/login?domain="+f.domain+query, nil))
	require.Equal(t, http.StatusFound, rec.Code, rec.Body.String())
	loc, err := url.Parse(rec.Header().Get("Location"))
	require.NoError(t, err)
	state := loc.Query().Get("state")
	claims["nonce"] = loc.Query().Get("nonce")
	f.idp.idTokenClaims = claims
	cb := httptest.NewRequest(http.MethodGet, "/auth/oidc/callback?state="+state+"&code=fake-code", nil)
	for _, c := range rec.Result().Cookies() {
		if c.Name == f.endpoint.loginBindingCookieName(state) {
			cb.AddCookie(c)
		}
	}
	return cb, loc
}

func setAutoCreateUsers(t *testing.T, f *oidcTestFixture, on bool) {
	t.Helper()
	_, err := f.pool.Exec(context.Background(),
		`UPDATE tnt_email_domain_mappings SET auto_create_users = $2 WHERE id = $1`, f.mappingID, on)
	require.NoError(t, err)
}

func setSharedAccount(t *testing.T, f *oidcTestFixture, email string) {
	t.Helper()
	tag, err := f.pool.Exec(context.Background(),
		`UPDATE iam_principals SET shared_account = TRUE WHERE lower(email) = lower($1)`, email)
	require.NoError(t, err)
	require.EqualValues(t, 1, tag.RowsAffected())
}

// A domain that does not create users refuses a verified sign-in by someone
// with no account: nothing is created, the attempt is recorded, a browser
// gets the no-account page and an API caller 403 NO_ACCOUNT. Someone who
// already has an account signs in as before.
func TestOIDCNoAccountRefusedWhenDomainDoesNotCreateUsers(t *testing.T) {
	f := newOidcTestFixture(t)
	ctx := context.Background()
	attempts := loginattempt.NewRepository(f.pool)
	f.endpoint.LoginAttempts = attempts

	// An existing user, created while the domain still created users.
	existing := "existing@" + f.domain
	cb, _ := startOIDCLoginQuery(t, f, "", map[string]any{"email": existing})
	rec := httptest.NewRecorder()
	f.endpoint.handleCallback(rec, cb)
	require.Equal(t, http.StatusOK, rec.Code, rec.Body.String())

	setAutoCreateUsers(t, f, false)

	newcomer := "newcomer@" + f.domain
	f.lastSessionCalled = false
	cb, _ = startOIDCLoginQuery(t, f, "", map[string]any{"email": newcomer, "name": "New Comer"})
	rec = httptest.NewRecorder()
	f.endpoint.handleCallback(rec, cb)
	require.Equal(t, http.StatusForbidden, rec.Code, rec.Body.String())
	assert.Contains(t, rec.Body.String(), "NO_ACCOUNT")
	assert.False(t, f.lastSessionCalled)
	p, err := f.endpoint.principals.FindByEmail(ctx, newcomer)
	require.NoError(t, err)
	assert.Nil(t, p, "no user is created")
	rows, err := attempts.FindRecentByIdentifier(ctx, newcomer, 5)
	require.NoError(t, err)
	require.Len(t, rows, 1)
	assert.Equal(t, loginattempt.OutcomeFailure, rows[0].Outcome)
	require.NotNil(t, rows[0].FailureReason)
	assert.Equal(t, "SSO: no account for this identity", *rows[0].FailureReason)

	// A browser gets the page, with who signed in.
	var got NoAccountInfo
	f.endpoint.NoAccountHandler = func(w http.ResponseWriter, _ *http.Request, info NoAccountInfo) {
		got = info
		w.WriteHeader(http.StatusForbidden)
	}
	t.Cleanup(func() { f.endpoint.NoAccountHandler = nil })
	cb, _ = startOIDCLoginQuery(t, f, "", map[string]any{"email": newcomer, "name": "New Comer"})
	cb.Header.Set("Accept", "text/html")
	rec = httptest.NewRecorder()
	f.endpoint.handleCallback(rec, cb)
	require.Equal(t, http.StatusForbidden, rec.Code)
	assert.Equal(t, newcomer, got.ReturnedEmail)
	assert.Equal(t, "New Comer", got.ReturnedName)
	assert.NotEmpty(t, got.ProviderName)
	assert.NotEmpty(t, got.LoginURL)

	// The existing user still signs in.
	f.lastSessionCalled = false
	cb, _ = startOIDCLoginQuery(t, f, "", map[string]any{"email": existing})
	rec = httptest.NewRecorder()
	f.endpoint.handleCallback(rec, cb)
	require.Equal(t, http.StatusOK, rec.Code, rec.Body.String())
	assert.True(t, f.lastSessionCalled)
}

// A shared account always signs in afresh at the IdP: prompt=login is sent
// up front when the request names it, and a callback for it that did not ask
// for a fresh sign-in sends the browser back once with prompt=login.
func TestOIDCSharedAccountForcesFreshSignIn(t *testing.T) {
	f := newOidcTestFixture(t)
	shared := "shared-desk@" + f.domain

	cb, _ := startOIDCLoginQuery(t, f, "", map[string]any{"email": shared})
	rec := httptest.NewRecorder()
	f.endpoint.handleCallback(rec, cb)
	require.Equal(t, http.StatusOK, rec.Code, rec.Body.String())
	setSharedAccount(t, f, shared)

	// Named up front: prompt=login goes to the IdP and the sign-in completes.
	f.lastSessionCalled = false
	cb, loc := startOIDCLoginQuery(t, f, "&login_hint="+url.QueryEscape(shared), map[string]any{"email": shared})
	assert.Equal(t, "login", loc.Query().Get("prompt"))
	rec = httptest.NewRecorder()
	f.endpoint.handleCallback(rec, cb)
	require.Equal(t, http.StatusOK, rec.Code, rec.Body.String())
	assert.True(t, f.lastSessionCalled)

	// Not named (no hint): the callback sends the browser back for a fresh
	// sign-in as that account, without a session.
	f.lastSessionCalled = false
	cb, loc = startOIDCLoginQuery(t, f, "", map[string]any{"email": shared})
	assert.Empty(t, loc.Query().Get("prompt"))
	rec = httptest.NewRecorder()
	f.endpoint.handleCallback(rec, cb)
	require.Equal(t, http.StatusFound, rec.Code, rec.Body.String())
	assert.False(t, f.lastSessionCalled)
	retry, err := url.Parse(rec.Header().Get("Location"))
	require.NoError(t, err)
	assert.Equal(t, "/auth/oidc/login", retry.Path)
	assert.Equal(t, "login", retry.Query().Get("prompt"))
	assert.Equal(t, shared, retry.Query().Get("login_hint"))
	assert.Equal(t, f.domain, retry.Query().Get("domain"))

	// Following it completes the sign-in.
	cb, loc = startOIDCLoginQuery(t, f, "&"+retry.RawQuery, map[string]any{"email": shared})
	assert.Equal(t, "login", loc.Query().Get("prompt"))
	rec = httptest.NewRecorder()
	f.endpoint.handleCallback(rec, cb)
	require.Equal(t, http.StatusOK, rec.Code, rec.Body.String())
	assert.True(t, f.lastSessionCalled)

	// An ordinary user is never bounced.
	f.lastSessionCalled = false
	cb, _ = startOIDCLoginQuery(t, f, "", map[string]any{"email": "ordinary@" + f.domain})
	rec = httptest.NewRecorder()
	f.endpoint.handleCallback(rec, cb)
	require.Equal(t, http.StatusOK, rec.Code, rec.Body.String())
}
