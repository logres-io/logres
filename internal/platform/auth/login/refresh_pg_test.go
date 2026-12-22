//go:build integration

package login

import (
	"context"
	"net/http"
	"net/http/httptest"
	"strings"
	"testing"
	"time"

	"github.com/go-chi/chi/v5"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/auth/authservice"
	"github.com/logres-io/logres/internal/platform/auth/grantstore"
	"github.com/logres-io/logres/internal/platform/principal"
	"github.com/logres-io/logres/internal/testpg"
)

type refreshRig struct {
	*factorRig
	tokens *grantstore.RefreshTokenRepository
	auth   *authservice.AuthService
}

func newRefreshRig(t *testing.T) *refreshRig {
	t.Helper()
	base := newFactorRig(t, policy(false, 0))
	svc, err := authservice.New(authservice.Config{
		SecretKey: "refresh-test-secret-refresh-test-secret", Issuer: "https://test.example", Audience: "https://test.example",
	})
	require.NoError(t, err)
	rig := &refreshRig{factorRig: base, tokens: grantstore.NewRefreshTokenRepository(testpg.Pool(t)), auth: svc}
	cfg := base.ep.cfg
	cfg.RefreshTokens, cfg.Auth = rig.tokens, svc
	r := chi.NewRouter()
	New(cfg).RegisterRoutes(r)
	rig.router = r
	return rig
}

func (rig *refreshRig) mint(t *testing.T, p *principal.Principal, oauthClientID *string, created time.Time) string {
	t.Helper()
	raw, entity, err := grantstore.GenerateTokenPair(p.ID.String())
	require.NoError(t, err)
	entity.OAuthClientID = oauthClientID
	entity.CreatedAt = created
	family := "fam_" + entity.ID
	entity.TokenFamily = &family
	require.NoError(t, rig.tokens.Insert(context.Background(), entity))
	return raw
}

func (rig *refreshRig) live(t *testing.T, raw string) bool {
	t.Helper()
	got, err := rig.tokens.FindValidByHash(context.Background(), grantstore.HashToken(raw))
	require.NoError(t, err)
	return got != nil
}

// refused asserts a 401 that carries no token.
func (rig *refreshRig) refused(t *testing.T, raw string) map[string]any {
	t.Helper()
	rec, body := rig.send(t, nil, "/auth/refresh", map[string]any{"refreshToken": raw})
	assert.Equal(t, http.StatusUnauthorized, rec.Code, rec.Body.String())
	assert.NotContains(t, body, "accessToken")
	assert.NotContains(t, body, "refreshToken")
	return body
}

// A refresh answers a token for the same user and a new refresh token. The old
// one presented again is a theft signal: refused, and its successor ends too.
func TestRefresh_RotatesAndRefusesReplay(t *testing.T) {
	t.Setenv(grantstore.ReplayLeewayEnv, "0")
	rig := newRefreshRig(t)
	ann := rig.newUser(t, "ann@refresh.example.test", factorPassword, false)
	bob := rig.newUser(t, "bob@refresh.example.test", factorPassword, false)
	first, bobs := rig.mint(t, ann, nil, time.Now().UTC()), rig.mint(t, bob, nil, time.Now().UTC())

	rec, body := rig.send(t, nil, "/auth/refresh", map[string]any{"refreshToken": first})
	require.Equal(t, http.StatusOK, rec.Code, rec.Body.String())
	access, _ := body["accessToken"].(string)
	claims, err := rig.auth.ValidateToken(access)
	require.NoError(t, err)
	assert.Equal(t, ann.ID.String(), claims.Subject)
	second, _ := body["refreshToken"].(string)
	require.NotEmpty(t, second)
	assert.NotEqual(t, first, second)
	assert.False(t, rig.live(t, first))
	require.True(t, rig.live(t, second))

	rig.refused(t, first)
	assert.False(t, rig.live(t, second), "the replay ended the family")
	rig.refused(t, second)
	assert.True(t, rig.live(t, bobs), "another user's token is untouched")
}

// A token an OAuth client holds is not exchanged here, where nobody
// authenticates the client, and the attempt does not use it up.
func TestRefresh_TokenOfAnOAuthClientRefusedAndNotConsumed(t *testing.T) {
	rig := newRefreshRig(t)
	ann := rig.newUser(t, "ann@bound.example.test", factorPassword, false)
	raw := rig.mint(t, ann, new("oac_acme"), time.Now().UTC())
	rig.refused(t, raw)
	assert.True(t, rig.live(t, raw))
}

// Refreshing stops with the account, and with the user's session cut-off (a
// password change, a sign-out everywhere); the cut-off leaves no token behind.
func TestRefresh_RefusedAfterDeactivationOrSessionCutoff(t *testing.T) {
	rig := newRefreshRig(t)
	ctx := context.Background()
	off := rig.newUser(t, "off@refresh.example.test", factorPassword, false)
	raw := rig.mint(t, off, nil, time.Now().UTC())
	_, err := testpg.Pool(t).Exec(ctx, `UPDATE iam_principals SET active = FALSE WHERE id = $1`, off.ID.String())
	require.NoError(t, err)
	rig.refused(t, raw)

	cut := rig.newUser(t, "cut@refresh.example.test", factorPassword, false)
	now := time.Now().UTC()
	_, err = testpg.Pool(t).Exec(ctx, `UPDATE iam_principals SET sessions_valid_after = $2 WHERE id = $1`, cut.ID.String(), now.Add(-time.Minute))
	require.NoError(t, err)
	rig.refused(t, rig.mint(t, cut, nil, now.Add(-time.Hour)))
	left, err := rig.tokens.RevokeAllForPrincipal(ctx, cut.ID.String())
	require.NoError(t, err)
	assert.Zero(t, left, "the replacement minted by the refused refresh is still live")

	rec, _ := rig.send(t, nil, "/auth/refresh", map[string]any{"refreshToken": rig.mint(t, cut, nil, now)})
	assert.Equal(t, http.StatusOK, rec.Code, "a token from after the cut-off works: %s", rec.Body.String())
}

func TestRefresh_BadInputRefused(t *testing.T) {
	rig := newRefreshRig(t)
	rig.refused(t, "")
	rig.refused(t, "never-issued")
	rec := httptest.NewRecorder()
	rig.router.ServeHTTP(rec, httptest.NewRequest(http.MethodPost, "/auth/refresh", strings.NewReader("{")))
	assert.Equal(t, http.StatusBadRequest, rec.Code)
}
