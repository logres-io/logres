//go:build integration

package loginattempt_test

import (
	"strings"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/loginattempt"
	"github.com/logres-io/logres/internal/testpg"
)

// The sign-in backoff counts these rows, so nothing a caller sends may keep a
// failure from being stored: text that is not UTF-8, a NUL, or more than a
// column holds.
func TestRecordStoresAFailureWhateverTheCallerSent(t *testing.T) {
	repo := loginattempt.NewRepository(testpg.Pool(t))
	ptr := func(s string) *string { return &s }
	const who = "record-text@acme.test"
	for i, change := range []func(*loginattempt.LoginAttempt){
		func(a *loginattempt.LoginAttempt) { a.UserAgent = ptr("bad\xffagent") },
		func(a *loginattempt.LoginAttempt) { a.UserAgent = ptr("nul\x00agent") },
		func(a *loginattempt.LoginAttempt) { a.UserAgent = ptr(strings.Repeat("é", 5000)) },
		func(a *loginattempt.LoginAttempt) { a.IPAddress = ptr(strings.Repeat("9", 80)) },
		func(a *loginattempt.LoginAttempt) { a.OAuthClientID = ptr("app\xff") },
		func(a *loginattempt.LoginAttempt) { a.OAuthClientID = ptr(strings.Repeat("é", 500)) },
		func(a *loginattempt.LoginAttempt) {
			a.RedirectURI = ptr("https://acme.test/a" + strings.Repeat("é", 5000))
		},
		func(a *loginattempt.LoginAttempt) { a.IdPClaims = map[string]string{"name": "x\x00\xff"} },
		func(a *loginattempt.LoginAttempt) {
			a.RequestedIdentifier = ptr("x\xff\x00" + strings.Repeat("y", 400))
		},
		func(a *loginattempt.LoginAttempt) { a.FailureReason = ptr("why\xff\x00") },
	} {
		a := loginattempt.New(loginattempt.AttemptUserLogin, loginattempt.OutcomeFailure)
		a.Identifier = ptr(who)
		change(a)
		require.NoError(t, repo.Record(t.Context(), a), "case %d", i)
		n, err := repo.CountRecentFailures(t.Context(), who, time.Hour)
		require.NoError(t, err)
		assert.Equal(t, i+1, n, "case %d", i)
	}
	a := loginattempt.New(loginattempt.AttemptUserLogin, loginattempt.OutcomeFailure)
	a.Identifier = ptr("\xff" + strings.Repeat("é", 300))
	require.NoError(t, repo.Record(t.Context(), a), "an identifier no account has")
}
