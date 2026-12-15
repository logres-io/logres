package oauthapi

import (
	"context"
	"encoding/json"
	"net/http"
	"net/http/httptest"
	"strings"
	"testing"
	"time"

	"github.com/logres-io/logres/internal/platform/auth"
	"github.com/logres-io/logres/internal/platform/oauthresource"
)

// TestMatchRedirectURIParityCases keeps the original /oauth/authorize
// redirect_uri cases, now exercising the unified MatchRedirectURI.
func TestMatchRedirectURIParityCases(t *testing.T) {
	cases := []struct {
		uri        string
		registered []string
		want       bool
	}{
		{"https://app.example.com/cb", []string{"https://app.example.com/cb"}, true}, // exact
		{"https://app.example.com/cb", []string{"https://other/cb"}, false},          // no match
		{"https://x.example.com/cb", []string{"https://*.example.com/cb"}, true},     // wildcard one segment
		{"https://x.y.example.com/cb", []string{"https://*.example.com/cb"}, false},  // dotted segment rejected
		{"https://.example.com/cb", []string{"https://*.example.com/cb"}, false},     // empty segment rejected
		{"https://app.example.com/foo", []string{"https://app.example.com/*"}, true}, // trailing wildcard
		{"https://evil.com/cb", []string{"https://app.example.com/cb", "https://*.x.com/cb"}, false},
	}
	for _, c := range cases {
		if got := MatchRedirectURI(c.uri, c.registered); got != c.want {
			t.Errorf("MatchRedirectURI(%q, %v) = %v, want %v", c.uri, c.registered, got, c.want)
		}
	}
}

func TestPctEncode(t *testing.T) {
	cases := map[string]string{
		"abc-_.~":          "abc-_.~",
		"a b":              "a%20b",
		"https://x/cb?a=1": "https%3A%2F%2Fx%2Fcb%3Fa%3D1",
		"openid profile":   "openid%20profile",
	}
	for in, want := range cases {
		if got := pctEncode(in); got != want {
			t.Errorf("pctEncode(%q) = %q, want %q", in, got, want)
		}
	}
}

// The `client` branding hint is relying-party supplied and reaches the
// login URL, so anything that isn't a plain client identifier is dropped
// rather than forwarded.
func TestSanitizeClientHint(t *testing.T) {
	cases := map[string]string{
		"acme":                   "acme",
		"acme-corp":              "acme-corp",
		"a":                      "a",
		"client9":                "client9",
		"  acme  ":               "acme", // trimmed
		"":                       "",
		"Acme":                   "", // uppercase is not an identifier
		"acme corp":              "", // whitespace
		"-acme":                  "", // leading hyphen
		"acme-":                  "", // trailing hyphen
		"acme/../x":              "", // path traversal
		"acme&redirect_uri=evil": "", // query injection
		"acme%26foo":             "",
		strings.Repeat("a", 65):  "", // over the length cap
		strings.Repeat("a", 64):  strings.Repeat("a", 64),
	}
	for in, want := range cases {
		if got := sanitizeClientHint(in); got != want {
			t.Errorf("sanitizeClientHint(%q) = %q, want %q", in, got, want)
		}
	}
}

func TestInvalidScopes(t *testing.T) {
	if got := invalidScopes("openid profile email offline_access", nil); len(got) != 0 {
		t.Errorf("standard scopes should be valid, got %v", got)
	}
	if got := invalidScopes("openid custom", []string{"custom"}); len(got) != 0 {
		t.Errorf("client scope should be valid, got %v", got)
	}
	got := invalidScopes("openid bogus", nil)
	if len(got) != 1 || got[0] != "bogus" {
		t.Errorf("want [bogus], got %v", got)
	}
}

func TestMaxAgeExceeded(t *testing.T) {
	now := time.Now()
	cases := []struct {
		name     string
		maxAge   string
		issuedAt time.Time
		want     bool
	}{
		{"absent max_age", "", now.Add(-time.Hour), false},
		{"zero issuedAt", "60", time.Time{}, false},
		{"within window", "3600", now.Add(-10 * time.Minute), false},
		{"exceeded", "60", now.Add(-10 * time.Minute), true},
		{"max_age=0 always re-auth", "0", now.Add(-time.Second), true},
		{"invalid max_age ignored", "abc", now.Add(-time.Hour), false},
		{"negative max_age ignored", "-5", now.Add(-time.Hour), false},
	}
	for _, c := range cases {
		if got := maxAgeExceeded(c.maxAge, c.issuedAt); got != c.want {
			t.Errorf("%s: maxAgeExceeded(%q, %v) = %v, want %v", c.name, c.maxAge, c.issuedAt, got, c.want)
		}
	}
}

// fakeClientFinder injects a client (or the "unknown client" nil) into the
// authorize handler without a database.
type fakeClientFinder struct {
	client *auth.OAuthClient
	err    error
}

func (f fakeClientFinder) FindByClientID(context.Context, string) (*auth.OAuthClient, error) {
	return f.client, f.err
}

// activeClient is a minimal active client with one registered redirect_uri.
func activeClient(redirectURIs ...string) *auth.OAuthClient {
	return &auth.OAuthClient{Active: true, RedirectURIs: redirectURIs}
}

// Once the client + redirect_uri are validated, an unsupported response_type
// is reported by bouncing back to the (now-vetted) redirect_uri.
func TestAuthorizeUnsupportedResponseType(t *testing.T) {
	s := &State{OAuthClients: fakeClientFinder{client: activeClient("https://app/cb")}}
	rec := httptest.NewRecorder()
	req := httptest.NewRequest("GET", "/oauth/authorize?response_type=token&client_id=c&redirect_uri=https://app/cb&state=xyz", nil)
	s.Authorize(rec, req)

	if rec.Code != 307 {
		t.Fatalf("status = %d, want 307", rec.Code)
	}
	loc := rec.Header().Get("Location")
	if !strings.HasPrefix(loc, "https://app/cb?") {
		t.Fatalf("Location = %q", loc)
	}
	if !strings.Contains(loc, "error=unsupported_response_type") || !strings.Contains(loc, "state=xyz") {
		t.Errorf("Location missing error/state: %q", loc)
	}
}

// A ?provider= authorize request with no session chains into the OIDC bridge
// (provider-direct login) carrying the full oauth_* param set, so the
// downstream app's code can be issued after the IdP callback. It must NOT
// touch the pending-auth stash (State.PendingAuth is nil here — a DB write
// would panic) and must NOT bounce to the SPA login page.
func TestAuthorizeProviderChainsIntoBridge(t *testing.T) {
	s := &State{OAuthClients: fakeClientFinder{client: activeClient("https://app/cb")}}
	rec := httptest.NewRecorder()
	req := httptest.NewRequest("GET", "/oauth/authorize?response_type=code&client_id=c&redirect_uri=https://app/cb&state=xyz"+
		"&provider=idp_123&scope=openid&code_challenge=abc&code_challenge_method=S256&nonce=n1", nil)
	s.Authorize(rec, req)

	if rec.Code != 307 {
		t.Fatalf("status = %d, want 307", rec.Code)
	}
	loc := rec.Header().Get("Location")
	if !strings.HasPrefix(loc, "/auth/oidc/login?provider_id=idp_123") {
		t.Fatalf("Location = %q, want bridge provider-direct URL", loc)
	}
	for _, want := range []string{
		"oauth_client_id=c",
		"oauth_redirect_uri=https%3A%2F%2Fapp%2Fcb",
		"oauth_state=xyz",
		"oauth_scope=openid",
		"oauth_code_challenge=abc",
		"oauth_code_challenge_method=S256",
		"oauth_nonce=n1",
	} {
		if !strings.Contains(loc, want) {
			t.Errorf("Location missing %q: %q", want, loc)
		}
	}
}

// H1 regression: an UNKNOWN client must never trigger a redirect to the
// caller-supplied redirect_uri — that would be an open redirect (RFC 6749
// §4.1.2.1). The error must be a direct 4xx, not a 3xx bounce to evil.com.
func TestAuthorizeUnknownClientDoesNotOpenRedirect(t *testing.T) {
	s := &State{OAuthClients: fakeClientFinder{client: nil}}
	rec := httptest.NewRecorder()
	req := httptest.NewRequest("GET", "/oauth/authorize?response_type=token&client_id=c&redirect_uri=https://evil.com&state=xyz", nil)
	s.Authorize(rec, req)

	if rec.Code >= 300 && rec.Code < 400 {
		t.Fatalf("open redirect: unknown client produced a %d to %q", rec.Code, rec.Header().Get("Location"))
	}
	if rec.Code != 400 {
		t.Fatalf("status = %d, want 400", rec.Code)
	}
}

// H1 regression: a KNOWN client with an UNREGISTERED redirect_uri must also be
// a direct 4xx — we must not bounce to an unvetted URI even for a valid client.
func TestAuthorizeUnregisteredRedirectURIDoesNotOpenRedirect(t *testing.T) {
	s := &State{OAuthClients: fakeClientFinder{client: activeClient("https://app/cb")}}
	rec := httptest.NewRecorder()
	req := httptest.NewRequest("GET", "/oauth/authorize?response_type=code&client_id=c&redirect_uri=https://evil.com&state=xyz", nil)
	s.Authorize(rec, req)

	if rec.Code >= 300 && rec.Code < 400 {
		t.Fatalf("open redirect: unregistered redirect_uri produced a %d to %q", rec.Code, rec.Header().Get("Location"))
	}
	if rec.Code != 400 {
		t.Fatalf("status = %d, want 400", rec.Code)
	}
}

func TestAuthorizeMissingState(t *testing.T) {
	s := &State{}
	rec := httptest.NewRecorder()
	req := httptest.NewRequest("GET", "/oauth/authorize?response_type=code&redirect_uri=https://app/cb", nil)
	s.Authorize(rec, req)

	if rec.Code != 400 {
		t.Fatalf("status = %d, want 400", rec.Code)
	}
	var body map[string]any
	if err := json.Unmarshal(rec.Body.Bytes(), &body); err != nil {
		t.Fatalf("unmarshal: %v", err)
	}
	if body["error"] != "invalid_request" {
		t.Errorf("error = %v, want invalid_request", body["error"])
	}
}

// Plane separation: a portal-flagged OAuth client is refused at
// /oauth/authorize (it belongs on /portal/authorize) — otherwise a
// misconfigured portal would silently authenticate PLATFORM users.
func TestAuthorizeRefusesPortalClient(t *testing.T) {
	owner := "clt_owner"
	c := activeClient("https://portal/cb")
	c.PortalClientID = &owner
	s := &State{OAuthClients: fakeClientFinder{client: c}}
	rec := httptest.NewRecorder()
	req := httptest.NewRequest("GET", "/oauth/authorize?response_type=code&client_id=c&redirect_uri=https://portal/cb&state=xyz&code_challenge=abc", nil)
	s.Authorize(rec, req)

	if rec.Code != 400 {
		t.Fatalf("status = %d, want 400", rec.Code)
	}
	if !strings.Contains(rec.Body.String(), "portal/authorize") {
		t.Errorf("body should point at /portal/authorize: %s", rec.Body.String())
	}
}

func TestParsePrompt(t *testing.T) {
	cases := []struct {
		in             string
		wantNone       bool
		wantForceLogin bool
		wantForward    string
		wantInvalid    bool
	}{
		{"", false, false, "", false},
		{"none", true, false, "", false},
		{"login", false, true, "login", false},
		{"select_account", false, true, "select_account", false},
		{"login select_account", false, true, "select_account", false},
		{"select_account login", false, true, "select_account", false},
		{"none login", false, false, "", true},
		{"none select_account", false, false, "", true},
		{"consent", false, false, "", false},
		{"none consent", false, false, "", true},
		{"unknown", false, false, "", false},
	}
	for _, c := range cases {
		none, forceLogin, forward, invalid := parsePrompt(c.in)
		if none != c.wantNone || forceLogin != c.wantForceLogin || forward != c.wantForward || invalid != c.wantInvalid {
			t.Errorf("parsePrompt(%q) = (%v, %v, %q, %v), want (%v, %v, %q, %v)",
				c.in, none, forceLogin, forward, invalid,
				c.wantNone, c.wantForceLogin, c.wantForward, c.wantInvalid)
		}
	}
}

// prompt=select_account (and prompt=login) must bypass an existing active
// session and forward prompt to the OIDC bridge when ?provider= is set, while
// an omitted prompt keeps silent auto-login intact.
func TestAuthorizePromptForwardsToBridgeAndBypassesSession(t *testing.T) {
	validSession := func(context.Context, string, bool) (string, time.Time, bool) {
		return "prn_existing", time.Now().Add(-time.Minute), true
	}
	for _, prompt := range []string{"select_account", "login"} {
		t.Run(prompt, func(t *testing.T) {
			s := &State{
				OAuthClients:    fakeClientFinder{client: activeClient("https://app/cb")},
				ValidateSession: validSession,
			}
			rec := httptest.NewRecorder()
			req := httptest.NewRequest(http.MethodGet,
				"/oauth/authorize?response_type=code&client_id=c&redirect_uri=https://app/cb&state=xyz&provider=idp_123&prompt="+prompt, nil)
			req.AddCookie(&http.Cookie{Name: "fc_session", Value: "tok"})
			s.Authorize(rec, req)

			if rec.Code != http.StatusTemporaryRedirect {
				t.Fatalf("status = %d, want 307", rec.Code)
			}
			loc := rec.Header().Get("Location")
			if !strings.HasPrefix(loc, "/auth/oidc/login?provider_id=idp_123") {
				t.Fatalf("Location = %q, want bridge redirect (session must be bypassed)", loc)
			}
			if !strings.Contains(loc, "&prompt="+prompt) {
				t.Errorf("Location missing &prompt=%s: %q", prompt, loc)
			}
		})
	}
}

// Combining prompt=none with any interactive prompt value is invalid per OIDC
// Core §3.1.2.1 and must return invalid_request to the validated redirect_uri.
func TestAuthorizePromptNoneCombinedRejected(t *testing.T) {
	s := &State{OAuthClients: fakeClientFinder{client: activeClient("https://app/cb")}}
	rec := httptest.NewRecorder()
	req := httptest.NewRequest(http.MethodGet,
		"/oauth/authorize?response_type=code&client_id=c&redirect_uri=https://app/cb&state=xyz&prompt=none%20select_account", nil)
	s.Authorize(rec, req)

	if rec.Code != http.StatusTemporaryRedirect {
		t.Fatalf("status = %d, want 307", rec.Code)
	}
	loc := rec.Header().Get("Location")
	if !strings.HasPrefix(loc, "https://app/cb?") || !strings.Contains(loc, "error=invalid_request") {
		t.Fatalf("Location = %q, want invalid_request redirect", loc)
	}
}

func TestSanitizeLoginHint(t *testing.T) {
	cases := []struct {
		in         string
		wantEmail  string
		wantDomain string
	}{
		{"Alice@Acme.com", "alice@acme.com", "acme.com"},
		{"  bob+tag@sub.example.org  ", "bob+tag@sub.example.org", "sub.example.org"},
		{"", "", ""},
		{"no-at-sign", "", ""},
		{"@acme.com", "", ""},
		{"alice@", "", ""},
		{"a@b@c.com", "", ""},
		{"alice@acme.com\r\nEvil: 1", "", ""},
		{"alice smith@acme.com", "", ""},
		{strings.Repeat("a", 315) + "@acme.com", "", ""},
	}
	for _, c := range cases {
		email, domain := sanitizeLoginHint(c.in)
		if email != c.wantEmail || domain != c.wantDomain {
			t.Errorf("sanitizeLoginHint(%q) = (%q, %q), want (%q, %q)", c.in, email, domain, c.wantEmail, c.wantDomain)
		}
	}
}

// When the Logres session is expired and login_hint belongs to an OIDC-managed
// domain, /oauth/authorize skips the email-entry page and chains straight to
// /auth/oidc/login with login_hint and every oauth_* param (preserving state
// and return chain).
func TestAuthorizeLoginHintSilentSSOFastPath(t *testing.T) {
	s := &State{
		OAuthClients: fakeClientFinder{client: activeClient("https://app/cb")},
		IsOIDCDomain: func(_ context.Context, domain string) bool { return domain == "acme.com" },
	}
	rec := httptest.NewRecorder()
	req := httptest.NewRequest(http.MethodGet,
		"/oauth/authorize?response_type=code&client_id=c&redirect_uri=https://app/cb&scope=openid%20email&state=st_orig&code_challenge=cc1&code_challenge_method=S256&nonce=n1&login_hint=Alice@Acme.com",
		nil)
	s.Authorize(rec, req)

	if rec.Code != http.StatusTemporaryRedirect {
		t.Fatalf("status = %d, want 307", rec.Code)
	}
	loc := rec.Header().Get("Location")
	if !strings.HasPrefix(loc, "/auth/oidc/login?") {
		t.Fatalf("Location = %q, want direct bridge redirect", loc)
	}
	for _, want := range []string{
		"domain=acme.com",
		"login_hint=alice%40acme.com",
		"oauth_client_id=c",
		"oauth_redirect_uri=https%3A%2F%2Fapp%2Fcb",
		"oauth_state=st_orig",
		"oauth_scope=openid%20email",
		"oauth_code_challenge=cc1",
		"oauth_code_challenge_method=S256",
		"oauth_nonce=n1",
	} {
		if !strings.Contains(loc, want) {
			t.Errorf("Location missing %q: %s", want, loc)
		}
	}
	if strings.Contains(loc, "prompt=") {
		t.Errorf("silent expiry fast-path must not force prompt: %s", loc)
	}
}

// When login_hint is on a non-OIDC (internal password) domain, /oauth/authorize
// redirects to /auth/login with login_hint pre-filled and full OAuth params.
func TestAuthorizeLoginHintInternalDomainPrefillsLogin(t *testing.T) {
	s := &State{
		OAuthClients: fakeClientFinder{client: activeClient("https://app/cb")},
		IsOIDCDomain: func(context.Context, string) bool { return false },
	}
	rec := httptest.NewRecorder()
	req := httptest.NewRequest(http.MethodGet,
		"/oauth/authorize?response_type=code&client_id=c&redirect_uri=https://app/cb&state=st_orig&login_hint=alice@local.example",
		nil)
	s.Authorize(rec, req)

	if rec.Code != http.StatusTemporaryRedirect {
		t.Fatalf("status = %d, want 307", rec.Code)
	}
	loc := rec.Header().Get("Location")
	if !strings.HasPrefix(loc, "/auth/login?oauth=true&") {
		t.Fatalf("Location = %q, want /auth/login redirect", loc)
	}
	if !strings.Contains(loc, "login_hint=alice%40local.example") || !strings.Contains(loc, "state=st_orig") {
		t.Errorf("Location missing login_hint or state: %s", loc)
	}
	if strings.Contains(loc, "prompt=") {
		t.Errorf("normal expiry must not force prompt: %s", loc)
	}
}

// When an active Logres session belongs to a DIFFERENT user than login_hint,
// /oauth/authorize must NOT silently swap identities: it bypasses fc_session
// and forces prompt=select_account on the login flow while preserving state.
func TestAuthorizeLoginHintMismatchedSessionForcesSelectAccount(t *testing.T) {
	validSession := func(context.Context, string, bool) (string, time.Time, bool) {
		return "prn_bob", time.Now().Add(-time.Minute), true
	}
	lookup := func(_ context.Context, sub string) (string, bool) {
		if sub == "prn_bob" {
			return "bob@acme.com", true
		}
		return "", false
	}

	t.Run("interactive redirects with prompt=select_account", func(t *testing.T) {
		s := &State{
			OAuthClients:         fakeClientFinder{client: activeClient("https://app/cb")},
			ValidateSession:      validSession,
			LookupPrincipalEmail: lookup,
			IsOIDCDomain:         func(context.Context, string) bool { return true },
		}
		rec := httptest.NewRecorder()
		req := httptest.NewRequest(http.MethodGet,
			"/oauth/authorize?response_type=code&client_id=c&redirect_uri=https://app/cb&state=st_orig&login_hint=alice@acme.com",
			nil)
		req.AddCookie(&http.Cookie{Name: "fc_session", Value: "tok"})
		s.Authorize(rec, req)

		if rec.Code != http.StatusTemporaryRedirect {
			t.Fatalf("status = %d, want 307", rec.Code)
		}
		loc := rec.Header().Get("Location")
		if !strings.HasPrefix(loc, "/auth/login?oauth=true&") {
			t.Fatalf("Location = %q, want /auth/login redirect on cross-account mismatch", loc)
		}
		if !strings.Contains(loc, "prompt=select_account") || !strings.Contains(loc, "login_hint=alice%40acme.com") || !strings.Contains(loc, "state=st_orig") {
			t.Errorf("Location missing expected params: %s", loc)
		}
	})

	t.Run("prompt=none rejects mismatched session with login_required", func(t *testing.T) {
		s := &State{
			OAuthClients:         fakeClientFinder{client: activeClient("https://app/cb")},
			ValidateSession:      validSession,
			LookupPrincipalEmail: lookup,
		}
		rec := httptest.NewRecorder()
		req := httptest.NewRequest(http.MethodGet,
			"/oauth/authorize?response_type=code&client_id=c&redirect_uri=https://app/cb&state=st_orig&prompt=none&login_hint=alice@acme.com",
			nil)
		req.AddCookie(&http.Cookie{Name: "fc_session", Value: "tok"})
		s.Authorize(rec, req)

		if rec.Code != http.StatusTemporaryRedirect {
			t.Fatalf("status = %d, want 307", rec.Code)
		}
		loc := rec.Header().Get("Location")
		if !strings.HasPrefix(loc, "https://app/cb?") || !strings.Contains(loc, "error=login_required") || !strings.Contains(loc, "state=st_orig") {
			t.Fatalf("Location = %q, want login_required redirect with state", loc)
		}
	})

	t.Run("matching session stays silent (no bypass)", func(t *testing.T) {
		// Use a MetadataDocument client with a declared resource and prompt=none:
		// reaching consent_required proves the handler stayed on the silent
		// authenticated path instead of bypassing fc_session.
		c := activeClient("https://app/cb")
		c.MetadataDocument = true
		s := &State{
			OAuthClients:         fakeClientFinder{client: c},
			Resources:            fakeResourceFinder{res: &oauthresource.Resource{URI: "https://api.example"}},
			ValidateSession:      validSession,
			LookupPrincipalEmail: lookup,
		}
		rec := httptest.NewRecorder()
		req := httptest.NewRequest(http.MethodGet,
			"/oauth/authorize?response_type=code&client_id=c&redirect_uri=https://app/cb&state=st_orig&resource=https://api.example&prompt=none&login_hint=BOB@ACME.COM",
			nil)
		req.AddCookie(&http.Cookie{Name: "fc_session", Value: "tok"})
		s.Authorize(rec, req)

		loc := rec.Header().Get("Location")
		if !strings.Contains(loc, "error=consent_required") {
			t.Fatalf("Location = %q, expected authenticated branch (consent_required), not login bypass", loc)
		}
	})
}

type fakeResourceFinder struct {
	res *oauthresource.Resource
}

func (f fakeResourceFinder) FindByURI(context.Context, string) (*oauthresource.Resource, error) {
	return f.res, nil
}
