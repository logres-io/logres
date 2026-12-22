//go:build integration

package api

import (
	"context"
	"encoding/json"
	"net/http"
	"net/http/httptest"
	"strings"
	"testing"

	"github.com/danielgtaylor/huma/v2/adapters/humachi"
	"github.com/go-chi/chi/v5"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/go-sdk/usecaseop"
	"github.com/logres-io/logres/internal/platform/auth"
	"github.com/logres-io/logres/internal/platform/role"
	roleops "github.com/logres-io/logres/internal/platform/role/operations"
	"github.com/logres-io/logres/internal/platform/shared/apiroute"
	platformauth "github.com/logres-io/logres/internal/platform/shared/auth"
	"github.com/logres-io/logres/internal/platform/shared/encryption"
	"github.com/logres-io/logres/internal/platform/shared/httpcompat"
	"github.com/logres-io/logres/internal/testpg"
)

// The auth admin API through its registered routes, so what is tested is the
// route, the permission it asks for and the handler behind it together.

type adminRig struct {
	router http.Handler
	repo   *auth.Repository
	enc    *encryption.Service
}

func newAdminRig(t *testing.T) *adminRig {
	t.Helper()
	httpcompat.Init()
	enc, err := encryption.FromEnv()
	require.NoError(t, err)
	require.NotNil(t, enc)
	rig := &adminRig{repo: auth.NewRepository(testpg.Pool(t)), enc: enc}
	mux := chi.NewMux()
	Register(humachi.New(mux, apiroute.PlatformAPIConfig("auth-admin-test", "test")),
		&State{Repo: rig.repo, UoW: testpg.NewUoW(t), Enc: enc})
	rig.router = mux
	return rig
}

type adminReply struct {
	status int
	raw    string
	body   map[string]any
}

func (r adminReply) str(key string) string { s, _ := r.body[key].(string); return s }

// do sends a request as ac (nil: nobody signed in).
func (rig *adminRig) do(t *testing.T, ac *platformauth.AuthContext, method, path, body string) adminReply {
	t.Helper()
	req := httptest.NewRequest(method, path, strings.NewReader(body))
	if body != "" {
		req.Header.Set("Content-Type", "application/json")
	}
	if ac != nil {
		req = req.WithContext(platformauth.WithContext(req.Context(), ac))
	}
	rec := httptest.NewRecorder()
	rig.router.ServeHTTP(rec, req)
	out := adminReply{status: rec.Code, raw: rec.Body.String()}
	if rec.Body.Len() > 0 {
		require.NoError(t, json.Unmarshal(rec.Body.Bytes(), &out.body), out.raw)
	}
	return out
}

func anchorWithPerms(perms ...string) *platformauth.AuthContext {
	return &platformauth.AuthContext{
		PrincipalID: "prn_authadmin", Scope: platformauth.ScopeAnchor, Permissions: perms, AllApplications: true,
	}
}

func superAdmin() *platformauth.AuthContext { return anchorWithPerms("platform:*:*:*") }

const (
	pOAuth  = "platform:auth:oauth-client:"
	pAnchor = "platform:admin:anchor-domain:"
	pConfig = "platform:auth:client-auth-config:"
	pIdp    = "platform:iam:idp:"
)

// Who is refused, for every route: nobody signed in, a caller outside the
// anchor tier whatever permissions it holds, and an anchor holding every
// permission of the four families except the one the route needs. Nothing
// refused changes anything.
func TestAuthAdminRoutes_RefuseWithoutAnchorAndThePermission(t *testing.T) {
	rig := newAdminRig(t)
	admin := superAdmin()

	client := rig.do(t, admin, http.MethodPost, "/api/oauth-clients", `{"clientName":"gate","clientType":"CONFIDENTIAL"}`)
	require.Equal(t, http.StatusCreated, client.status, client.raw)
	clientRow := client.body["client"].(map[string]any)
	clientID, publicID := clientRow["id"].(string), clientRow["clientId"].(string)
	// An overlap in flight, so revoke-previous-secret has something to end.
	require.Equal(t, http.StatusOK, rig.do(t, admin, http.MethodPost, "/api/oauth-clients/"+clientID+"/rotate-secret", "").status)
	domain := rig.do(t, admin, http.MethodPost, "/api/anchor-domains", `{"domain":"gate-anchor.acme.test"}`)
	require.Equal(t, http.StatusCreated, domain.status, domain.raw)
	config := rig.do(t, admin, http.MethodPost, "/api/auth-configs",
		`{"emailDomain":"gate-config.acme.test","configType":"CLIENT","authProvider":"INTERNAL","oidcMultiTenant":false}`)
	require.Equal(t, http.StatusCreated, config.status, config.raw)
	platformRole := makeRole(t, "acmegate", "viewer")
	mapping := rig.do(t, admin, http.MethodPost, "/api/idp-role-mappings",
		`{"idpType":"OIDC","idpRoleName":"gate-raw","platformRoleName":"`+platformRole+`"}`)
	require.Equal(t, http.StatusCreated, mapping.status, mapping.raw)

	oauth, anchors, configs, mappings := "/api/oauth-clients", "/api/anchor-domains", "/api/auth-configs", "/api/idp-role-mappings"
	routes := []struct{ method, path, body, perm string }{
		{http.MethodGet, oauth, "", pOAuth + "view"},
		{http.MethodGet, oauth + "/" + clientID, "", pOAuth + "view"},
		{http.MethodGet, oauth + "/by-client-id/" + publicID, "", pOAuth + "view"},
		{http.MethodPost, oauth, `{"clientName":"intruder","clientType":"PUBLIC"}`, pOAuth + "create"},
		{http.MethodPut, oauth + "/" + clientID, `{"clientName":"intruder"}`, pOAuth + "update"},
		{http.MethodPost, oauth + "/" + clientID + "/activate", "", pOAuth + "update"},
		{http.MethodPost, oauth + "/" + clientID + "/deactivate", "", pOAuth + "update"},
		{http.MethodPost, oauth + "/" + clientID + "/rotate-secret", "", pOAuth + "regenerate-secret"},
		{http.MethodPost, oauth + "/" + clientID + "/regenerate-secret", "", pOAuth + "regenerate-secret"},
		{http.MethodPost, oauth + "/" + clientID + "/revoke-previous-secret", "", pOAuth + "regenerate-secret"},
		{http.MethodDelete, oauth + "/" + clientID, "", pOAuth + "delete"},

		{http.MethodGet, anchors, "", pAnchor + "view"},
		{http.MethodPost, anchors, `{"domain":"intruder.acme.test"}`, pAnchor + "create"},
		{http.MethodPut, anchors + "/" + domain.str("id"), `{"domain":"intruder.acme.test"}`, pAnchor + "update"},
		{http.MethodDelete, anchors + "/" + domain.str("id"), "", pAnchor + "delete"},

		{http.MethodGet, configs, "", pConfig + "view"},
		{http.MethodPost, configs, `{"emailDomain":"intruder.acme.test","configType":"CLIENT","authProvider":"INTERNAL","oidcMultiTenant":false}`, pConfig + "create"},
		{http.MethodPut, configs + "/" + config.str("id"), `{"oidcMultiTenant":true}`, pConfig + "update"},
		{http.MethodDelete, configs + "/" + config.str("id"), "", pConfig + "delete"},

		{http.MethodGet, mappings, "", pIdp + "view"},
		{http.MethodPost, mappings, `{"idpType":"OIDC","idpRoleName":"intruder","platformRoleName":"` + platformRole + `"}`, pIdp + "update"},
		{http.MethodDelete, mappings + "/" + mapping.str("id"), "", pIdp + "update"},
	}
	var all []string
	for _, family := range []string{pOAuth, pAnchor, pConfig, pIdp} {
		for _, action := range []string{"view", "create", "update", "delete", "regenerate-secret"} {
			all = append(all, family+action)
		}
	}
	snapshot := func() string {
		t.Helper()
		var s string
		require.NoError(t, testpg.Pool(t).QueryRow(context.Background(), `SELECT
			(SELECT COALESCE(string_agg(c::text, '|' ORDER BY id), '') FROM oauth_clients c) ||
			(SELECT COALESCE(string_agg(a::text, '|' ORDER BY id), '') FROM tnt_anchor_domains a) ||
			(SELECT COALESCE(string_agg(c::text, '|' ORDER BY id), '') FROM tnt_client_auth_configs c) ||
			(SELECT COALESCE(string_agg(m::text, '|' ORDER BY id), '') FROM oauth_idp_role_mappings m)`).Scan(&s))
		return s
	}
	before := snapshot()

	for _, rt := range routes {
		t.Run(rt.method+" "+strings.NewReplacer(clientID, "{id}", publicID, "{clientId}", domain.str("id"), "{id}",
			config.str("id"), "{id}", mapping.str("id"), "{id}").Replace(rt.path), func(t *testing.T) {
			var allButThis []string
			for _, p := range all {
				if p != rt.perm {
					allButThis = append(allButThis, p)
				}
			}
			clientAdmin := &platformauth.AuthContext{
				PrincipalID: "prn_tenantadmin", Scope: platformauth.ScopeClient, Clients: []string{"clt_acme"},
				Permissions: append([]string{"platform:*:*:*"}, all...), AllApplications: true,
			}
			partner := *clientAdmin
			partner.Scope = platformauth.ScopePartner
			for name, tc := range map[string]struct {
				ac   *platformauth.AuthContext
				code string
			}{
				"nobody signed in":               {nil, "UNAUTHENTICATED"},
				"client tier, every permission":  {clientAdmin, "ANCHOR_REQUIRED"},
				"partner tier, every permission": {&partner, "ANCHOR_REQUIRED"},
				"anchor with no permission":      {anchorWithPerms(), "PERMISSION_REQUIRED"},
				"anchor with every other one":    {anchorWithPerms(allButThis...), "PERMISSION_REQUIRED"},
			} {
				got := rig.do(t, tc.ac, rt.method, rt.path, rt.body)
				assert.Equal(t, http.StatusForbidden, got.status, "%s: %s", name, got.raw)
				assert.Contains(t, got.raw, tc.code, name)
			}
		})
	}
	assert.Equal(t, before, snapshot(), "a refused request changed something")

	// The permission named above is the one that opens the route: the reads
	// here, the writes in the tests below.
	for _, rt := range routes {
		if rt.method == http.MethodGet {
			got := rig.do(t, anchorWithPerms(rt.perm), rt.method, rt.path, "")
			assert.Equal(t, http.StatusOK, got.status, "%s: %s", rt.path, got.raw)
		}
	}
}

// makeRole creates the role "<app>:<name>" with perms and returns its name.
func makeRole(t *testing.T, app, name string, perms ...string) string {
	t.Helper()
	testpg.EnsureApplication(t, app)
	ev, err := usecaseop.Run(testpg.AnchorCtx(), testpg.NewUoW(t), roleops.CreateRole(role.NewRepository(testpg.Pool(t))),
		roleops.CreateCommand{ApplicationCode: app, RoleName: name, DisplayName: name, Permissions: perms}, testpg.TestEC())
	require.NoError(t, err)
	return ev.Name
}

func (rig *adminRig) client(t *testing.T, id string) *auth.OAuthClient {
	t.Helper()
	c, err := rig.repo.OAuthClients.FindByID(context.Background(), id)
	require.NoError(t, err)
	return c
}

// secretWorks reports whether /oauth/token would accept plaintext for c: the
// current secret, or the previous one while its overlap runs.
func (rig *adminRig) secretWorks(c *auth.OAuthClient, plaintext string) bool {
	for _, ref := range []*string{c.SecretRef, c.UsablePreviousSecretRef()} {
		if ref != nil {
			if ok, _ := rig.enc.VerifySecret(*ref, plaintext); ok {
				return true
			}
		}
	}
	return false
}

// The life of a confidential client's secret: shown once when made or rotated
// and never by a read; the old one lapses, is revoked, or is cut off at once
// with graceSeconds 0; a public client has none to rotate.
func TestOAuthClientSecretLifecycle(t *testing.T) {
	rig := newAdminRig(t)
	admin := anchorWithPerms(pOAuth+"view", pOAuth+"create", pOAuth+"regenerate-secret")

	made := rig.do(t, admin, http.MethodPost, "/api/oauth-clients", `{"clientName":"secret life","clientType":"CONFIDENTIAL"}`)
	require.Equal(t, http.StatusCreated, made.status, made.raw)
	row := made.body["client"].(map[string]any)
	id, publicID, first := row["id"].(string), row["clientId"].(string), made.str("clientSecret")
	require.NotEmpty(t, first)
	path := "/api/oauth-clients/" + id

	noSecretInReads := func(secrets ...string) {
		t.Helper()
		c := rig.client(t, id)
		secrets = append(secrets, *c.SecretRef)
		if c.PreviousSecretRef != nil {
			secrets = append(secrets, *c.PreviousSecretRef)
		}
		for _, p := range []string{"/api/oauth-clients", path, "/api/oauth-clients/by-client-id/" + publicID} {
			got := rig.do(t, admin, http.MethodGet, p, "")
			require.Equal(t, http.StatusOK, got.status, got.raw)
			require.Contains(t, got.raw, publicID)
			for _, s := range secrets {
				assert.NotContains(t, got.raw, s, p)
			}
		}
	}
	noSecretInReads(first)

	// Body-less: the default overlap. Both secrets work until it is revoked.
	rotated := rig.do(t, admin, http.MethodPost, path+"/rotate-secret", "")
	require.Equal(t, http.StatusOK, rotated.status, rotated.raw)
	second := rotated.str("clientSecret")
	assert.Equal(t, publicID, rotated.str("clientId"))
	assert.NotEmpty(t, rotated.str("previousSecretExpiresAt"))
	require.NotEmpty(t, second)
	require.NotEqual(t, first, second)
	assert.True(t, rig.secretWorks(rig.client(t, id), first), "the overlap keeps the old secret")
	assert.True(t, rig.secretWorks(rig.client(t, id), second))
	noSecretInReads(first, second)

	for range 2 { // idempotent
		revoked := rig.do(t, admin, http.MethodPost, path+"/revoke-previous-secret", "")
		require.Equal(t, http.StatusOK, revoked.status, revoked.raw)
		assert.False(t, rig.secretWorks(rig.client(t, id), first), "a revoked previous secret is dead at once")
		assert.True(t, rig.secretWorks(rig.client(t, id), second), "the current one is not touched")
	}

	// The immediate cutover for a compromised secret, through the SDK alias.
	cut := rig.do(t, admin, http.MethodPost, path+"/regenerate-secret", `{"graceSeconds":0}`)
	require.Equal(t, http.StatusOK, cut.status, cut.raw)
	assert.Empty(t, cut.str("previousSecretExpiresAt"))
	assert.False(t, rig.secretWorks(rig.client(t, id), second), "graceSeconds 0 leaves no overlap")
	assert.True(t, rig.secretWorks(rig.client(t, id), cut.str("clientSecret")))

	public := rig.do(t, admin, http.MethodPost, "/api/oauth-clients", `{"clientName":"no secret","clientType":"PUBLIC"}`)
	require.Equal(t, http.StatusCreated, public.status, public.raw)
	assert.Empty(t, public.str("clientSecret"))
	pubID := public.body["client"].(map[string]any)["id"].(string)
	got := rig.do(t, admin, http.MethodPost, "/api/oauth-clients/"+pubID+"/rotate-secret", "")
	assert.Equal(t, http.StatusConflict, got.status, got.raw)
	assert.Nil(t, rig.client(t, pubID).SecretRef)
}

// The rotated secret signs in as the client's service account, so the route
// refuses a caller below that account and leaves the working secret alone.
func TestRotateOAuthClientSecret_RefusedForAnAccountAboveTheCaller(t *testing.T) {
	rig := newAdminRig(t)
	ctx := context.Background()
	pool := testpg.Pool(t)
	above := makeRole(t, "acmerotate", "strong", "platform:iam:user:create")
	_, err := pool.Exec(ctx, `INSERT INTO iam_service_accounts (id, code, name, active, created_at, updated_at)
		VALUES ('sac_rotabove','rot-above','x',true,now(),now())`)
	require.NoError(t, err)
	_, err = pool.Exec(ctx, `INSERT INTO iam_principals (id, type, scope, name, service_account_id, active, created_at, updated_at)
		VALUES ('prn_rotabove','SERVICE','ANCHOR','x','sac_rotabove',true,now(),now())`)
	require.NoError(t, err)
	_, err = pool.Exec(ctx, `INSERT INTO iam_principal_roles (principal_id, role_name, assigned_at) VALUES ('prn_rotabove',$1,now())`, above)
	require.NoError(t, err)
	made := rig.do(t, superAdmin(), http.MethodPost, "/api/oauth-clients",
		`{"clientName":"above","clientType":"CONFIDENTIAL","principalId":"prn_rotabove"}`)
	require.Equal(t, http.StatusCreated, made.status, made.raw)
	id := made.body["client"].(map[string]any)["id"].(string)

	for _, alias := range []string{"rotate-secret", "regenerate-secret"} {
		got := rig.do(t, anchorWithPerms(pOAuth+"regenerate-secret"), http.MethodPost, "/api/oauth-clients/"+id+"/"+alias, `{"graceSeconds":0}`)
		assert.Equal(t, http.StatusForbidden, got.status, got.raw)
		assert.Contains(t, got.raw, role.CeilingCode)
		assert.Empty(t, got.str("clientSecret"))
	}
	assert.True(t, rig.secretWorks(rig.client(t, id), made.str("clientSecret")), "the refused rotation left the secret working")

	got := rig.do(t, anchorWithPerms(pOAuth+"regenerate-secret", "platform:iam:user:create"), http.MethodPost, "/api/oauth-clients/"+id+"/rotate-secret", "")
	assert.Equal(t, http.StatusOK, got.status, got.raw)
}

func TestOAuthClientDeactivateActivateDelete(t *testing.T) {
	rig := newAdminRig(t)
	made := rig.do(t, superAdmin(), http.MethodPost, "/api/oauth-clients", `{"clientName":"switch","clientType":"PUBLIC"}`)
	require.Equal(t, http.StatusCreated, made.status, made.raw)
	row := made.body["client"].(map[string]any)
	id, publicID := row["id"].(string), row["clientId"].(string)
	path := "/api/oauth-clients/" + id
	active := func() any {
		t.Helper()
		got := rig.do(t, superAdmin(), http.MethodGet, path, "")
		require.Equal(t, http.StatusOK, got.status, got.raw)
		return got.body["active"]
	}
	require.Equal(t, true, active())

	updater := anchorWithPerms(pOAuth + "update")
	require.Equal(t, http.StatusOK, rig.do(t, updater, http.MethodPost, path+"/deactivate", "").status)
	assert.Equal(t, false, active())
	assert.False(t, rig.client(t, id).Active)
	require.Equal(t, http.StatusOK, rig.do(t, updater, http.MethodPost, path+"/activate", "").status)
	assert.Equal(t, true, active())

	require.Equal(t, http.StatusNoContent, rig.do(t, anchorWithPerms(pOAuth+"delete"), http.MethodDelete, path, "").status)
	for _, p := range []string{path, "/api/oauth-clients/by-client-id/" + publicID} {
		assert.Equal(t, http.StatusNotFound, rig.do(t, superAdmin(), http.MethodGet, p, "").status, p)
	}
	for _, action := range []string{"/activate", "/deactivate", "/rotate-secret", "/revoke-previous-secret"} {
		assert.Equal(t, http.StatusNotFound, rig.do(t, superAdmin(), http.MethodPost, path+action, "").status, action)
	}
	assert.Equal(t, http.StatusNotFound, rig.do(t, superAdmin(), http.MethodDelete, path, "").status)
}

// itemsBy indexes a list response's items by field.
func itemsBy(r adminReply, field string) map[string]map[string]any {
	out := map[string]map[string]any{}
	items, _ := r.body["items"].([]any)
	for _, it := range items {
		m := it.(map[string]any)
		out[m[field].(string)] = m
	}
	return out
}

// An anchor domain is what makes an email address platform staff: it is stored
// normalised, once, and is gone when deleted.
func TestAnchorDomainAdmin(t *testing.T) {
	rig := newAdminRig(t)
	const path = "/api/anchor-domains"
	creator := anchorWithPerms(pAnchor + "create")
	domains := func() map[string]map[string]any {
		t.Helper()
		got := rig.do(t, anchorWithPerms(pAnchor+"view"), http.MethodGet, path, "")
		require.Equal(t, http.StatusOK, got.status, got.raw)
		return itemsBy(got, "domain")
	}

	made := rig.do(t, creator, http.MethodPost, path, `{"domain":"  Staff.ACME.test "}`)
	require.Equal(t, http.StatusCreated, made.status, made.raw)
	other := rig.do(t, creator, http.MethodPost, path, `{"domain":"other-staff.acme.test"}`)
	require.Equal(t, http.StatusCreated, other.status, other.raw)
	require.Contains(t, domains(), "staff.acme.test")
	assert.Equal(t, made.str("id"), domains()["staff.acme.test"]["id"])
	assert.Equal(t, http.StatusConflict, rig.do(t, creator, http.MethodPost, path, `{"domain":"STAFF.acme.test"}`).status)
	assert.Equal(t, http.StatusBadRequest, rig.do(t, creator, http.MethodPost, path, `{"domain":"someone@acme.test"}`).status)

	updater := anchorWithPerms(pAnchor + "update")
	assert.Equal(t, http.StatusConflict, rig.do(t, updater, http.MethodPut, path+"/"+made.str("id"), `{"domain":"other-staff.acme.test"}`).status)
	got := rig.do(t, updater, http.MethodPut, path+"/"+made.str("id"), `{"domain":"moved-staff.acme.test"}`)
	require.Equal(t, http.StatusNoContent, got.status, got.raw)
	assert.NotContains(t, domains(), "staff.acme.test", "the old domain no longer counts")
	assert.Contains(t, domains(), "moved-staff.acme.test")

	deleter := anchorWithPerms(pAnchor + "delete")
	require.Equal(t, http.StatusNoContent, rig.do(t, deleter, http.MethodDelete, path+"/"+made.str("id"), "").status)
	assert.NotContains(t, domains(), "moved-staff.acme.test")
	assert.Contains(t, domains(), "other-staff.acme.test", "only the one named is deleted")
	assert.Equal(t, http.StatusNotFound, rig.do(t, deleter, http.MethodDelete, path+"/"+made.str("id"), "").status)
}

// The identity provider secret of an auth config is stored encrypted, kept when
// an update leaves it out, replaced when one names it, and never taken as a
// ciphertext; the plaintext does not come back.
func TestAuthConfigAdmin_SecretIsStoredEncrypted(t *testing.T) {
	rig := newAdminRig(t)
	const path = "/api/auth-configs"
	admin := anchorWithPerms(pConfig+"view", pConfig+"create", pConfig+"update", pConfig+"delete")
	const secret, replaced = "idp-client-secret-one", "idp-client-secret-two"
	create := func(domain, ref string) adminReply {
		return rig.do(t, admin, http.MethodPost, path, `{"emailDomain":"`+domain+`","configType":"CLIENT","authProvider":"OIDC",
			"oidcIssuerUrl":"https://idp.acme.test","oidcClientId":"acme","oidcMultiTenant":false,"oidcClientSecretRef":"`+ref+`"}`)
	}
	made := create("Config.ACME.test", secret)
	require.Equal(t, http.StatusCreated, made.status, made.raw)
	id := made.str("id")

	stored := func() string {
		t.Helper()
		c, err := rig.repo.ClientAuthConfigs.FindByID(context.Background(), id)
		require.NoError(t, err)
		require.NotNil(t, c)
		assert.Equal(t, "config.acme.test", c.EmailDomain)
		require.NotNil(t, c.OIDCClientSecretRef)
		return *c.OIDCClientSecretRef
	}
	requireSealed := func(want string) {
		t.Helper()
		ref := stored()
		require.True(t, strings.HasPrefix(ref, "encrypted:"), "stored as %q", ref)
		assert.NotContains(t, ref, want)
		plain, err := rig.enc.Decrypt(ref)
		require.NoError(t, err)
		assert.Equal(t, want, plain)
		list := rig.do(t, admin, http.MethodGet, path, "")
		require.Equal(t, http.StatusOK, list.status, list.raw)
		require.Contains(t, itemsBy(list, "id"), id)
		assert.NotContains(t, list.raw, want)
		assert.NotContains(t, list.raw, "encrypted:", "nor its stored form")
	}
	requireSealed(secret)

	got := rig.do(t, admin, http.MethodPut, path+"/"+id, `{"oidcMultiTenant":true}`)
	require.Equal(t, http.StatusNoContent, got.status, got.raw)
	requireSealed(secret)
	got = rig.do(t, admin, http.MethodPut, path+"/"+id, `{"oidcClientSecretRef":"`+replaced+`"}`)
	require.Equal(t, http.StatusNoContent, got.status, got.raw)
	requireSealed(replaced)

	for _, reply := range []adminReply{
		create("ciphertext.acme.test", stored()),
		rig.do(t, admin, http.MethodPut, path+"/"+id, `{"oidcClientSecretRef":"`+stored()+`"}`),
	} {
		assert.Equal(t, http.StatusBadRequest, reply.status, reply.raw)
		assert.Contains(t, reply.raw, "SECRET_VALUE_INVALID")
	}
	assert.Equal(t, http.StatusConflict, create("config.acme.test", secret).status, "one config a domain")

	require.Equal(t, http.StatusNoContent, rig.do(t, admin, http.MethodDelete, path+"/"+id, "").status)
	assert.NotContains(t, itemsBy(rig.do(t, admin, http.MethodGet, path, ""), "id"), id)
	assert.Equal(t, http.StatusNotFound, rig.do(t, admin, http.MethodDelete, path+"/"+id, "").status)
}

// Without an app key a secret cannot be encrypted: it is refused, not stored as
// it came.
func TestAuthConfigAdmin_NoKeyRefusesASecret(t *testing.T) {
	s := &State{Repo: auth.NewRepository(testpg.Pool(t)), UoW: testpg.NewUoW(t)}
	mux := chi.NewMux()
	httpcompat.Init()
	Register(humachi.New(mux, apiroute.PlatformAPIConfig("auth-admin-test", "test")), s)
	rig := &adminRig{router: mux, repo: s.Repo}
	got := rig.do(t, superAdmin(), http.MethodPost, "/api/auth-configs", `{"emailDomain":"nokey.acme.test","configType":"CLIENT",
		"authProvider":"OIDC","oidcIssuerUrl":"https://idp.acme.test","oidcClientId":"acme","oidcMultiTenant":false,"oidcClientSecretRef":"plain"}`)
	assert.Equal(t, http.StatusBadRequest, got.status, got.raw)
	assert.Contains(t, got.raw, "ENCRYPTION_NOT_CONFIGURED")
	c, err := s.Repo.ClientAuthConfigs.FindByEmailDomain(context.Background(), "nokey.acme.test")
	require.NoError(t, err)
	assert.Nil(t, c)
}

// A mapping hands its platform role to everyone the identity provider puts in
// the group, so a caller may neither add nor remove one for a role above it.
func TestIdpRoleMappingAdmin_CallerCannotMapARoleAboveIt(t *testing.T) {
	rig := newAdminRig(t)
	const path = "/api/idp-role-mappings"
	strong, plain := makeRole(t, "acmemap", "strong", "platform:iam:user:create"), makeRole(t, "acmemap", "plain")
	body := func(raw, platformRole string) string {
		return `{"idpType":"OIDC","idpRoleName":"` + raw + `","platformRoleName":"` + platformRole + `"}`
	}
	mappings := func() map[string]map[string]any {
		t.Helper()
		got := rig.do(t, anchorWithPerms(pIdp+"view"), http.MethodGet, path, "")
		require.Equal(t, http.StatusOK, got.status, got.raw)
		return itemsBy(got, "idpRoleName")
	}
	idpAdmin := anchorWithPerms(pIdp + "update")

	got := rig.do(t, idpAdmin, http.MethodPost, path, body("acme-staff", strong))
	assert.Equal(t, http.StatusForbidden, got.status, got.raw)
	assert.Contains(t, got.raw, role.CeilingCode)
	got = rig.do(t, idpAdmin, http.MethodPost, path, body("acme-ghosts", "acmemap:ghost"))
	assert.GreaterOrEqual(t, got.status, 400, got.raw)
	assert.Less(t, got.status, 500, got.raw)
	assert.NotContains(t, mappings(), "acme-staff")
	assert.NotContains(t, mappings(), "acme-ghosts")

	// Within its own permissions the same caller maps and unmaps.
	made := rig.do(t, idpAdmin, http.MethodPost, path, body("acme-staff", plain))
	require.Equal(t, http.StatusCreated, made.status, made.raw)
	assert.Equal(t, plain, mappings()["acme-staff"]["platformRoleName"])
	assert.Equal(t, http.StatusConflict, rig.do(t, idpAdmin, http.MethodPost, path, body("acme-staff", plain)).status)
	require.Equal(t, http.StatusNoContent, rig.do(t, idpAdmin, http.MethodDelete, path+"/"+made.str("id"), "").status)
	assert.NotContains(t, mappings(), "acme-staff")

	holder := anchorWithPerms(pIdp+"update", "platform:iam:user:create")
	made = rig.do(t, holder, http.MethodPost, path, body("acme-staff", strong))
	require.Equal(t, http.StatusCreated, made.status, made.raw)
	got = rig.do(t, idpAdmin, http.MethodDelete, path+"/"+made.str("id"), "")
	assert.Equal(t, http.StatusForbidden, got.status, got.raw)
	assert.Contains(t, mappings(), "acme-staff", "the refused delete removed nothing")
	require.Equal(t, http.StatusNoContent, rig.do(t, holder, http.MethodDelete, path+"/"+made.str("id"), "").status)
}
