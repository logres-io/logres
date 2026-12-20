package oauthapi

import (
	"context"
	"net/http"
	"net/http/httptest"
	"strings"
	"testing"

	"github.com/go-chi/chi/v5"

	"github.com/logres-io/logres/internal/ids"
	"github.com/logres-io/logres/internal/platform/auth"
	"github.com/logres-io/logres/internal/platform/principal"
	"github.com/logres-io/logres/internal/platform/serviceaccount"
)

type stubPrincipalLookup map[ids.PrincipalID]*principal.Principal

func (m stubPrincipalLookup) FindByID(_ context.Context, id ids.PrincipalID) (*principal.Principal, error) {
	return m[id], nil
}

type stubServiceAccountLookup map[string]*serviceaccount.ServiceAccount

func (m stubServiceAccountLookup) FindByID(_ context.Context, id string) (*serviceaccount.ServiceAccount, error) {
	return m[id], nil
}

type mapClientFinder map[string]*auth.OAuthClient

func (m mapClientFinder) FindByClientID(_ context.Context, clientID string) (*auth.OAuthClient, error) {
	return m[clientID], nil
}

func TestClientCredentialsRejectsUserPrincipalAndInactiveServiceAccount(t *testing.T) {
	s := overlapState(t)

	userP := principal.NewUser("alice@example.com", principal.ScopeAnchor)
	userPID := string(userP.ID)

	saInactive := serviceaccount.New("sa:inactive", "Inactive SA")
	saInactive.Deactivate()
	svcP := principal.NewService(saInactive.ID, "Inactive SA")
	svcPID := string(svcP.ID)

	saActive := serviceaccount.New("sa:active", "Active SA")
	activeP := principal.NewService(saActive.ID, "Active SA")
	activePID := string(activeP.ID)

	cUser := &auth.OAuthClient{ClientID: "oac_user", Active: true, ClientType: auth.OAuthClientConfidential, PrincipalID: &userPID}
	cUser.SetSecretRef(encrypted(t, s, "s3cr3t"))

	cInactiveSA := &auth.OAuthClient{ClientID: "oac_inactivesa", Active: true, ClientType: auth.OAuthClientConfidential, PrincipalID: &svcPID}
	cInactiveSA.SetSecretRef(encrypted(t, s, "s3cr3t"))

	cActiveSA := &auth.OAuthClient{ClientID: "oac_activesa", Active: true, ClientType: auth.OAuthClientConfidential, PrincipalID: &activePID}
	cActiveSA.SetSecretRef(encrypted(t, s, "s3cr3t"))

	s.OAuthClients = mapClientFinder{
		cUser.ClientID:       cUser,
		cInactiveSA.ClientID: cInactiveSA,
		cActiveSA.ClientID:   cActiveSA,
	}
	s.PrincipalLookup = stubPrincipalLookup{
		userP.ID:   userP,
		svcP.ID:    svcP,
		activeP.ID: activeP,
	}
	s.ServiceAccounts = stubServiceAccountLookup{
		saInactive.ID: saInactive,
		saActive.ID:   saActive,
	}

	status, body := postToken(t, s, "grant_type=client_credentials&client_id=oac_user&client_secret=s3cr3t")
	if status != http.StatusBadRequest || body["error"] != "unauthorized_client" {
		t.Fatalf("USER principal: status=%d body=%v, want 400 unauthorized_client", status, body)
	}

	status, body = postToken(t, s, "grant_type=client_credentials&client_id=oac_inactivesa&client_secret=s3cr3t")
	if status != http.StatusUnauthorized || body["error"] != "invalid_client" {
		t.Fatalf("inactive service account: status=%d body=%v, want 401 invalid_client", status, body)
	}

	reqOK := httptest.NewRequest(http.MethodPost, "/oauth/token", strings.NewReader("grant_type=client_credentials&client_id=oac_activesa&client_secret=s3cr3t"))
	reqOK.Header.Set("Content-Type", "application/x-www-form-urlencoded")
	recOK := httptest.NewRecorder()
	s.Token(recOK, reqOK)
	if recOK.Code != http.StatusOK || !strings.Contains(recOK.Body.String(), `"access_token"`) {
		t.Fatalf("active service account: status=%d body=%s, want 200 with access_token", recOK.Code, recOK.Body.String())
	}
}

func TestIntrospectRejectsPublicClientAndSetsNoStore(t *testing.T) {
	s := overlapState(t)
	pub := &auth.OAuthClient{ClientID: "oac_public", Active: true, ClientType: auth.OAuthClientPublic}
	conf := &auth.OAuthClient{ClientID: "oac_conf", Active: true, ClientType: auth.OAuthClientConfidential}
	conf.SetSecretRef(encrypted(t, s, "s3cr3t"))
	s.OAuthClients = mapClientFinder{pub.ClientID: pub, conf.ClientID: conf}

	r := chi.NewRouter()
	s.RegisterIntrospectRoutes(r)

	// Public client (no secret) MUST NOT be able to introspect tokens.
	req := httptest.NewRequest(http.MethodPost, "/oauth/introspect", strings.NewReader("client_id=oac_public&token=anything"))
	req.Header.Set("Content-Type", "application/x-www-form-urlencoded")
	rec := httptest.NewRecorder()
	r.ServeHTTP(rec, req)
	if rec.Code != http.StatusUnauthorized {
		t.Fatalf("public client introspect status = %d, want 401; body=%s", rec.Code, rec.Body.String())
	}

	// Confidential client succeeds and response carries Cache-Control: no-store.
	req2 := httptest.NewRequest(http.MethodPost, "/oauth/introspect", strings.NewReader("client_id=oac_conf&client_secret=s3cr3t&token=bogus"))
	req2.Header.Set("Content-Type", "application/x-www-form-urlencoded")
	rec2 := httptest.NewRecorder()
	r.ServeHTTP(rec2, req2)
	if rec2.Code != http.StatusOK {
		t.Fatalf("confidential client introspect status = %d, want 200; body=%s", rec2.Code, rec2.Body.String())
	}
	if got := rec2.Header().Get("Cache-Control"); got != "no-store" {
		t.Errorf("Cache-Control = %q, want no-store", got)
	}
}

func TestRevokeRejectsNonPlatformBearerTokens(t *testing.T) {
	s := testState(t)
	p := principal.NewUser("u@example.com", principal.ScopeAnchor)
	idTok, err := s.Auth.GenerateIdentityAccessToken(p)
	if err != nil {
		t.Fatalf("mint identity token: %v", err)
	}

	r := chi.NewRouter()
	s.RegisterRevokeRoutes(r)

	req := httptest.NewRequest(http.MethodPost, "/oauth/revoke", strings.NewReader("token=rt_123"))
	req.Header.Set("Content-Type", "application/x-www-form-urlencoded")
	req.Header.Set("Authorization", "Bearer "+idTok)
	rec := httptest.NewRecorder()
	r.ServeHTTP(rec, req)
	if rec.Code != http.StatusUnauthorized {
		t.Fatalf("identity-only bearer on /oauth/revoke: status=%d, want 401; body=%s", rec.Code, rec.Body.String())
	}
}

func TestUserinfoRejectsInactiveOrMissingPrincipalWhenStoreWired(t *testing.T) {
	s := testState(t)
	active := principal.NewUser("active@example.com", principal.ScopeAnchor)
	inactive := principal.NewUser("inactive@example.com", principal.ScopeAnchor)
	inactive.Deactivate()
	deleted := principal.NewUser("deleted@example.com", principal.ScopeAnchor)

	s.PrincipalLookup = stubPrincipalLookup{
		active.ID:   active,
		inactive.ID: inactive,
	}

	r := chi.NewRouter()
	s.RegisterUserinfoRoutes(r)

	call := func(p *principal.Principal) *httptest.ResponseRecorder {
		tok, err := s.Auth.GenerateIdentityAccessToken(p)
		if err != nil {
			t.Fatalf("mint: %v", err)
		}
		req := httptest.NewRequest(http.MethodGet, "/oauth/userinfo", nil)
		req.Header.Set("Authorization", "Bearer "+tok)
		rec := httptest.NewRecorder()
		r.ServeHTTP(rec, req)
		return rec
	}

	if rec := call(inactive); rec.Code != http.StatusUnauthorized {
		t.Errorf("inactive principal userinfo status = %d, want 401", rec.Code)
	}
	if rec := call(deleted); rec.Code != http.StatusUnauthorized {
		t.Errorf("missing principal userinfo status = %d, want 401", rec.Code)
	}
	rec := call(active)
	if rec.Code != http.StatusOK {
		t.Fatalf("active principal userinfo status = %d, want 200; body=%s", rec.Code, rec.Body.String())
	}
	if got := rec.Header().Get("Cache-Control"); got != "no-store" {
		t.Errorf("Cache-Control = %q, want no-store", got)
	}
}
