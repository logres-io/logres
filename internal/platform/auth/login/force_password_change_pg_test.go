//go:build integration

package login

import (
	"bytes"
	"crypto/rand"
	"crypto/rsa"
	"crypto/x509"
	"encoding/json"
	"encoding/pem"
	"net/http"
	"net/http/httptest"
	"testing"
	"time"

	"github.com/go-chi/chi/v5"
	"github.com/logres-io/go-sdk/usecaseop"
	"github.com/logres-io/go-sdk/usecasepgx"
	"github.com/pquerna/otp/totp"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/auth/mfatoken"
	"github.com/logres-io/logres/internal/platform/auth/provider"
	"github.com/logres-io/logres/internal/platform/auth/sessionstore"
	"github.com/logres-io/logres/internal/platform/emaildomainmapping"
	"github.com/logres-io/logres/internal/platform/identityprovider"
	"github.com/logres-io/logres/internal/platform/mfa"
	"github.com/logres-io/logres/internal/platform/principal"
	principalops "github.com/logres-io/logres/internal/platform/principal/operations"
	"github.com/logres-io/logres/internal/platform/role"
	"github.com/logres-io/logres/internal/platform/shared/email"
	"github.com/logres-io/logres/internal/platform/shared/encryption"
	"github.com/logres-io/logres/internal/testpg"
)

type forceChangeRig struct {
	cfg        Config
	router     http.Handler
	principals *principal.Repository
	mfaSvc     *mfa.Service
	uow        *usecasepgx.UnitOfWork
}

func newForceChangeRig(t *testing.T) *forceChangeRig {
	t.Helper()
	pool := testpg.Pool(t)
	principals := principal.NewRepository(pool)
	idps := identityprovider.NewRepository(pool)
	mappings := emaildomainmapping.NewRepository(pool)
	mfaRepo := mfa.NewRepository(pool)

	rsaKey, err := rsa.GenerateKey(rand.Reader, 2048)
	require.NoError(t, err)
	pemKey := pem.EncodeToMemory(&pem.Block{Type: "RSA PRIVATE KEY", Bytes: x509.MarshalPKCS1PrivateKey(rsaKey)})
	authProv, err := provider.NewProvider(provider.Config{
		Issuer:     "https://test.example",
		Audience:   "https://test.example",
		SigningKey: pemKey,
		Sessions:   sessionstore.New(pool),
	}, principals, role.NewRepository(pool))
	require.NoError(t, err)

	tokIssuer := mfatoken.NewIssuer(rsaKey, "https://test.example")
	rawKey, err := encryption.GenerateKey()
	require.NoError(t, err)
	encSvc, err := encryption.New(rawKey)
	require.NoError(t, err)
	mfaSvc := mfa.NewService(mfaRepo, encSvc, email.LogService{}, mfa.DefaultConfig())
	cfg := Config{
		Principals:        principals,
		IdentityProviders: idps,
		Mappings:          mappings,
		Provider:          authProv,
		MFA:               mfaSvc,
		MFATokens:         tokIssuer,
	}
	ep := New(cfg)
	r := chi.NewRouter()
	ep.RegisterPublicRoutes(r)
	return &forceChangeRig{
		cfg:        cfg,
		router:     r,
		principals: principals,
		mfaSvc:     mfaSvc,
		uow:        testpg.NewUoW(t),
	}
}

func (f *forceChangeRig) postJSON(t *testing.T, path string, body any) (*httptest.ResponseRecorder, map[string]any) {
	t.Helper()
	b, err := json.Marshal(body)
	require.NoError(t, err)
	req := httptest.NewRequest(http.MethodPost, path, bytes.NewReader(b))
	req.Header.Set("Content-Type", "application/json")
	rec := httptest.NewRecorder()
	f.router.ServeHTTP(rec, req)
	var out map[string]any
	if rec.Body.Len() > 0 {
		require.NoError(t, json.Unmarshal(rec.Body.Bytes(), &out))
	}
	return rec, out
}

func TestForcePasswordChangeAfterAdminReset(t *testing.T) {
	rig := newForceChangeRig(t)
	ctx := testpg.AnchorCtx()

	const (
		emailAddr = "forced-change@example.test"
		tempPass  = "TempResetPass-2026!"
		newPass   = "UserChosenPass-2026!"
	)
	created, err := usecaseop.Run(ctx, rig.uow, principalops.CreateUser(rig.principals),
		principalops.CreateCommand{Email: emailAddr, Scope: "ANCHOR"}, testpg.TestEC())
	require.NoError(t, err)

	// Admin resets the user's password with RequirePasswordChange=true.
	_, err = usecaseop.Run(ctx, rig.uow, principalops.ResetPassword(rig.principals),
		principalops.ResetPasswordCommand{
			ID:                    created.UserID,
			NewPassword:           tempPass,
			RequirePasswordChange: true,
		}, testpg.TestEC())
	require.NoError(t, err)

	stored, err := rig.principals.FindByID(ctx, created.UserID)
	require.NoError(t, err)
	require.True(t, stored.UserIdentity.PasswordChangeRequired)

	// 1. Logging in with the temporary password returns password_change_required and NO session cookie.
	rec, body := rig.postJSON(t, "/auth/login", map[string]any{"email": emailAddr, "password": tempPass})
	require.Equal(t, http.StatusOK, rec.Code)
	assert.Equal(t, "password_change_required", body["status"])
	tok, _ := body["passwordChangeToken"].(string)
	require.NotEmpty(t, tok)
	assert.Empty(t, rec.Header().Values("Set-Cookie"), "no session cookie before password is changed")

	// 2. Reusing the temporary password is rejected.
	rec, body = rig.postJSON(t, "/auth/change-required-password", map[string]any{
		"passwordChangeToken": tok,
		"newPassword":         tempPass,
	})
	require.Equal(t, http.StatusBadRequest, rec.Code)
	assert.Equal(t, "SAME_PASSWORD", body["code"])
	assert.Empty(t, rec.Header().Values("Set-Cookie"))

	// 3. Weak password is rejected by passwordpolicy.
	rec, _ = rig.postJSON(t, "/auth/change-required-password", map[string]any{
		"passwordChangeToken": tok,
		"newPassword":         "password",
	})
	require.Equal(t, http.StatusBadRequest, rec.Code)
	assert.Empty(t, rec.Header().Values("Set-Cookie"))

	// 4. Valid new password clears the flag and issues a session cookie.
	rec, body = rig.postJSON(t, "/auth/change-required-password", map[string]any{
		"passwordChangeToken": tok,
		"newPassword":         newPass,
	})
	require.Equal(t, http.StatusOK, rec.Code)
	assert.Equal(t, "ok", body["status"])
	assert.NotEmpty(t, rec.Header().Values("Set-Cookie"), "session cookie issued after password change")

	stored, err = rig.principals.FindByID(ctx, created.UserID)
	require.NoError(t, err)
	assert.False(t, stored.UserIdentity.PasswordChangeRequired)

	// 5. Replaying the token fails (single-use once flag is cleared).
	rec, _ = rig.postJSON(t, "/auth/change-required-password", map[string]any{
		"passwordChangeToken": tok,
		"newPassword":         "AnotherNewPass-2026!",
	})
	require.Equal(t, http.StatusUnauthorized, rec.Code)

	// 6. Subsequent login with the new password succeeds directly without another prompt.
	rec, body = rig.postJSON(t, "/auth/login", map[string]any{"email": emailAddr, "password": newPass})
	require.Equal(t, http.StatusOK, rec.Code)
	assert.Equal(t, "ok", body["status"])
	assert.NotEmpty(t, rec.Header().Values("Set-Cookie"))

	// 7. Self-service reset (RequirePasswordChange=false) clears any pending flag.
	_, err = usecaseop.Run(ctx, rig.uow, principalops.ResetPassword(rig.principals),
		principalops.ResetPasswordCommand{
			ID:                    created.UserID,
			NewPassword:           tempPass,
			RequirePasswordChange: true,
		}, testpg.TestEC())
	require.NoError(t, err)
	_, err = usecaseop.Run(ctx, rig.uow, principalops.ResetPassword(rig.principals),
		principalops.ResetPasswordCommand{
			ID:                    created.UserID,
			NewPassword:           newPass,
			RequirePasswordChange: false,
		}, testpg.TestEC())
	require.NoError(t, err)
	stored, err = rig.principals.FindByID(ctx, created.UserID)
	require.NoError(t, err)
	assert.False(t, stored.UserIdentity.PasswordChangeRequired)
}

func TestForcePasswordChangeWithEnrolled2FA(t *testing.T) {
	rig := newForceChangeRig(t)
	ctx := testpg.AnchorCtx()

	const (
		emailAddr = "forced-2fa@example.test"
		tempPass  = "TempReset2FA-2026!"
		newPass   = "ChosenAfter2FA-2026!"
	)
	created, err := usecaseop.Run(ctx, rig.uow, principalops.CreateUser(rig.principals),
		principalops.CreateCommand{Email: emailAddr, Scope: "ANCHOR"}, testpg.TestEC())
	require.NoError(t, err)

	// Enrol and confirm TOTP for the user (use prior 30s step so the current
	// step is fresh for the sign-in verify — TOTP forbids step reuse).
	enr, err := rig.mfaSvc.BeginTOTPEnrollment(ctx, string(created.UserID), emailAddr)
	require.NoError(t, err)
	code, err := totp.GenerateCode(enr.Secret, time.Now().UTC().Add(-30*time.Second))
	require.NoError(t, err)
	ok, err := rig.mfaSvc.ConfirmTOTPEnrollment(ctx, string(created.UserID), code)
	require.NoError(t, err)
	require.True(t, ok)

	// Admin resets password.
	_, err = usecaseop.Run(ctx, rig.uow, principalops.ResetPassword(rig.principals),
		principalops.ResetPasswordCommand{
			ID:                    created.UserID,
			NewPassword:           tempPass,
			RequirePasswordChange: true,
		}, testpg.TestEC())
	require.NoError(t, err)

	// 1. Password step requires 2FA first (temp password alone cannot change password).
	rec, body := rig.postJSON(t, "/auth/login", map[string]any{"email": emailAddr, "password": tempPass})
	require.Equal(t, http.StatusOK, rec.Code)
	assert.Equal(t, "mfa_required", body["status"])
	mfaTok, _ := body["mfaToken"].(string)
	require.NotEmpty(t, mfaTok)
	assert.Empty(t, rec.Header().Values("Set-Cookie"))

	// 2. Completing 2FA returns password_change_required (still no session cookie).
	code, err = totp.GenerateCode(enr.Secret, time.Now().UTC())
	require.NoError(t, err)
	rec, body = rig.postJSON(t, "/auth/2fa/verify", map[string]any{
		"mfaToken": mfaTok,
		"method":   "TOTP",
		"code":     code,
	})
	require.Equal(t, http.StatusOK, rec.Code)
	assert.Equal(t, "password_change_required", body["status"])
	pchgTok, _ := body["passwordChangeToken"].(string)
	require.NotEmpty(t, pchgTok)
	assert.Empty(t, rec.Header().Values("Set-Cookie"))

	// 3. Completing forced password change issues the session without re-challenging 2FA.
	rec, body = rig.postJSON(t, "/auth/change-required-password", map[string]any{
		"passwordChangeToken": pchgTok,
		"newPassword":         newPass,
	})
	require.Equal(t, http.StatusOK, rec.Code)
	assert.Equal(t, "ok", body["status"])
	assert.NotEmpty(t, rec.Header().Values("Set-Cookie"))
}

func TestSyntheticUserResetDoesNotRequirePasswordChange(t *testing.T) {
	rig := newForceChangeRig(t)
	ctx := testpg.AnchorCtx()

	const tempPass = "SyntheticRotated-2026!"
	p := principal.NewUser("smoke-bot@smoke.example.test", principal.ScopeClient)
	_, err := testpg.Pool(t).Exec(ctx,
		`INSERT INTO iam_principals (id, type, scope, name, active, email, email_domain, idp_type, synthetic, created_at, updated_at)
		 VALUES ($1, 'USER', 'CLIENT', 'Smoke Bot', TRUE, 'smoke-bot@smoke.example.test', 'smoke.example.test', 'INTERNAL', TRUE, NOW(), NOW())`,
		p.ID)
	require.NoError(t, err)

	_, err = usecaseop.Run(ctx, rig.uow, principalops.ResetPassword(rig.principals),
		principalops.ResetPasswordCommand{
			ID:                    p.ID,
			NewPassword:           tempPass,
			RequirePasswordChange: true,
		}, testpg.TestEC())
	require.NoError(t, err)

	stored, err := rig.principals.FindByID(ctx, p.ID)
	require.NoError(t, err)
	assert.False(t, stored.UserIdentity.PasswordChangeRequired, "synthetic users must never be forced to change password on login")
}
