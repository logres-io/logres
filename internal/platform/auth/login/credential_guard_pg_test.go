//go:build integration

package login

import (
	"bytes"
	"net/http"
	"net/http/httptest"
	"testing"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"
	"golang.org/x/crypto/bcrypt"

	"github.com/logres-io/go-sdk/usecaseop"
	"github.com/logres-io/logres/internal/ids"
	"github.com/logres-io/logres/internal/platform/auth/loginbackoff"
	"github.com/logres-io/logres/internal/platform/loginattempt"
	"github.com/logres-io/logres/internal/platform/principal"
	principalops "github.com/logres-io/logres/internal/platform/principal/operations"
	"github.com/logres-io/logres/internal/platform/shared/auth"
	platformmw "github.com/logres-io/logres/internal/platform/shared/middleware"
	"github.com/logres-io/logres/internal/testpg"
)

func (f *forceChangeRig) newUser(t *testing.T, emailAddr, password string, mustChange bool) *principal.Principal {
	t.Helper()
	ctx := testpg.AnchorCtx()
	created, err := usecaseop.Run(ctx, f.uow, principalops.CreateUser(f.principals),
		principalops.CreateCommand{Email: emailAddr, Scope: "ANCHOR"}, testpg.TestEC())
	require.NoError(t, err)
	f.adminReset(t, created.UserID.String(), password, mustChange)
	p, err := f.principals.FindByID(ctx, created.UserID)
	require.NoError(t, err)
	return p
}

func (f *forceChangeRig) adminReset(t *testing.T, id, password string, mustChange bool) {
	t.Helper()
	p, err := f.principals.FindByID(testpg.AnchorCtx(), ids.PrincipalID(id))
	require.NoError(t, err)
	_, err = usecaseop.Run(testpg.AnchorCtx(), f.uow, principalops.ResetPassword(f.principals),
		principalops.ResetPasswordCommand{ID: p.ID, NewPassword: password, RequirePasswordChange: mustChange}, testpg.TestEC())
	require.NoError(t, err)
}

// A second reset ends the change token the first temporary password earned.
func TestPasswordChangeTokenIsDeadAfterAnotherReset(t *testing.T) {
	rig := newForceChangeRig(t)
	p := rig.newUser(t, "twice-reset@example.test", "TempResetPass-2026!", true)

	_, body := rig.postJSON(t, "/auth/login", map[string]any{"email": "twice-reset@example.test", "password": "TempResetPass-2026!"})
	tok, _ := body["passwordChangeToken"].(string)
	require.NotEmpty(t, tok, "%v", body)

	rig.adminReset(t, p.ID.String(), "SecondTempPass-2026!", true)
	rec, _ := rig.postJSON(t, "/auth/change-required-password", map[string]any{
		"passwordChangeToken": tok, "newPassword": "AttackerChosen-2026!",
	})
	assert.Equal(t, http.StatusUnauthorized, rec.Code, rec.Body.String())
	assert.Empty(t, rec.Header().Values("Set-Cookie"))
}

// The login re-encodes a legacy hash before it mints the step token: the token
// is bound to the stored hash, not the one it replaced.
func TestPasswordChangeTokenSurvivesTheLoginRehash(t *testing.T) {
	rig := newForceChangeRig(t)
	p := rig.newUser(t, "rehash@example.test", "TempResetPass-2026!", true)
	raw, err := bcrypt.GenerateFromPassword([]byte("TempResetPass-2026!"), bcrypt.MinCost)
	require.NoError(t, err)
	legacy := string(raw)
	require.NoError(t, rig.principals.UpdatePasswordHash(testpg.AnchorCtx(), p.ID, legacy))

	_, body := rig.postJSON(t, "/auth/login", map[string]any{"email": "rehash@example.test", "password": "TempResetPass-2026!"})
	tok, _ := body["passwordChangeToken"].(string)
	require.NotEmpty(t, tok, "%v", body)
	rec, _ := rig.postJSON(t, "/auth/change-required-password", map[string]any{
		"passwordChangeToken": tok, "newPassword": "UserChosenPass-2026!",
	})
	assert.Equal(t, http.StatusOK, rec.Code, rec.Body.String())
}

func TestChangePasswordRefusesBearersAndThrottlesGuesses(t *testing.T) {
	rig := newForceChangeRig(t)
	const pw = "CurrentPass-2026!"
	p := rig.newUser(t, "guessed@example.test", pw, false)
	e := New(Config{
		Principals:    rig.principals,
		LoginAttempts: loginattempt.NewRepository(testpg.Pool(t)),
		BackoffPolicy: loginbackoff.Policy{FreeAttempts: 2, BaseDelaySecs: 60, MaxDelaySecs: 60, GlobalWindowSecs: 3600, GlobalCeiling: 100, GlobalLockSecs: 900},
	})
	change := func(current string, bearer bool) *httptest.ResponseRecorder {
		req := httptest.NewRequest(http.MethodPost, "/auth/change-password",
			bytes.NewBufferString(`{"currentPassword":"`+current+`","newPassword":"NextChosenPass-2026!"}`))
		ctx := auth.WithContext(req.Context(), &auth.AuthContext{PrincipalID: p.ID.String()})
		if bearer {
			ctx = platformmw.WithBearerAuth(ctx)
		}
		rec := httptest.NewRecorder()
		e.handleChangePassword(rec, req.WithContext(ctx))
		return rec
	}

	rec := change(pw, true)
	assert.Equal(t, http.StatusForbidden, rec.Code, rec.Body.String())
	assert.Contains(t, rec.Body.String(), "SESSION_REQUIRED")

	for range 2 {
		assert.Equal(t, http.StatusUnauthorized, change("wrong-guess", false).Code)
	}
	var last *httptest.ResponseRecorder
	for range 2 {
		last = change("wrong-guess", false)
	}
	assert.Equal(t, http.StatusTooManyRequests, last.Code, last.Body.String())
	assert.Equal(t, http.StatusTooManyRequests, change(pw, false).Code, "the right password is held too")
}
