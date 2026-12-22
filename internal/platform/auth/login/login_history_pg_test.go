//go:build integration

package login

import (
	"context"
	"encoding/json"
	"net/http"
	"net/http/httptest"
	"strconv"
	"testing"
	"time"

	"github.com/go-chi/chi/v5"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/loginattempt"
	"github.com/logres-io/logres/internal/platform/shared/auth"
	"github.com/logres-io/logres/internal/testpg"
)

// The Profile page's sign-in history is the caller's own, newest first and
// capped; without a live account there is none to see.
func TestLoginHistory_OnlyTheCallersOwnAttempts(t *testing.T) {
	base := newFactorRig(t, policy(false, 0))
	pool := testpg.Pool(t)
	attempts := loginattempt.NewRepository(pool)
	cfg := base.ep.cfg
	cfg.LoginAttempts = attempts
	r := chi.NewRouter()
	New(cfg).RegisterRoutes(r)

	ann := base.newUser(t, "ann@history.example.test", factorPassword, false)
	bob := base.newUser(t, "bob@history.example.test", factorPassword, false)
	quiet := base.newUser(t, "quiet@history.example.test", factorPassword, false)
	start := time.Now().UTC().Add(-time.Hour).Truncate(time.Second)
	record := func(identifier, ip string, at time.Time) {
		t.Helper()
		a := loginattempt.New(loginattempt.AttemptUserLogin, loginattempt.OutcomeFailure)
		a.Identifier, a.IPAddress, a.AttemptedAt = &identifier, &ip, at
		require.NoError(t, attempts.Record(context.Background(), a))
	}
	for i := range 25 {
		record("ann@history.example.test", "10.0.0."+strconv.Itoa(i), start.Add(time.Duration(i)*time.Minute))
	}
	record("bob@history.example.test", "10.9.9.9", start.Add(30*time.Minute))

	get := func(principalID string) (int, loginHistoryResponse) {
		t.Helper()
		req := httptest.NewRequest(http.MethodGet, "/auth/login-history?email=bob@history.example.test", nil)
		if principalID != "" {
			req = req.WithContext(auth.WithContext(req.Context(), &auth.AuthContext{PrincipalID: principalID}))
		}
		rec := httptest.NewRecorder()
		r.ServeHTTP(rec, req)
		var out loginHistoryResponse
		require.NoError(t, json.Unmarshal(rec.Body.Bytes(), &out), rec.Body.String())
		return rec.Code, out
	}

	code, got := get(ann.ID.String())
	require.Equal(t, http.StatusOK, code)
	require.Len(t, got.Attempts, 20)
	for i, a := range got.Attempts {
		assert.Equal(t, "10.0.0."+strconv.Itoa(24-i), a.IPAddress)
	}
	code, got = get(bob.ID.String())
	require.Equal(t, http.StatusOK, code)
	require.Len(t, got.Attempts, 1)
	assert.Equal(t, "10.9.9.9", got.Attempts[0].IPAddress)
	code, got = get(quiet.ID.String())
	require.Equal(t, http.StatusOK, code)
	assert.NotNil(t, got.Attempts, "an empty list, not null")
	assert.Empty(t, got.Attempts)

	_, err := pool.Exec(context.Background(), `UPDATE iam_principals SET active = FALSE WHERE id = $1`, ann.ID.String())
	require.NoError(t, err)
	for _, id := range []string{"", ann.ID.String(), "prn_nobody"} {
		code, got = get(id)
		assert.Equal(t, http.StatusUnauthorized, code, "principal %q", id)
		assert.Empty(t, got.Attempts)
	}
}
