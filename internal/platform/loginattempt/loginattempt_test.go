package loginattempt

import (
	"context"
	"strings"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/sqlc/dbq"
)

// rowWithOutcome builds a minimal dbq.IamLoginAttempt row for testing
// rowToLoginAttempt's outcome handling in isolation.
func rowWithOutcome(id, outcome string) dbq.IamLoginAttempt {
	return dbq.IamLoginAttempt{
		ID:          id,
		AttemptType: string(AttemptUserLogin),
		Outcome:     outcome,
		AttemptedAt: time.Now().UTC(),
	}
}

// TestParseOutcome_KnownValuesRoundTrip pins the happy path.
func TestParseOutcome_KnownValuesRoundTrip(t *testing.T) {
	for _, want := range []Outcome{OutcomeSuccess, OutcomeFailure} {
		got, ok := ParseOutcome(string(want))
		assert.True(t, ok, "%s should parse", want)
		assert.Equal(t, want, got)
	}
}

// TestParseOutcome_UnknownValueRejectsLoudly is the X-06 fix: a corrupted or
// unrecognised outcome must never silently become SUCCESS (that undercounts
// lockout failures) — it must report ok=false so the caller decides what to
// do, rather than defaulting.
func TestParseOutcome_UnknownValueRejectsLoudly(t *testing.T) {
	for _, bad := range []string{"", "success", "FAIL", "SUCCES", "UNKNOWN", " SUCCESS"} {
		got, ok := ParseOutcome(bad)
		assert.False(t, ok, "%q must not parse", bad)
		assert.Equal(t, Outcome(""), got)
	}
}

// TestRowToLoginAttempt_UnknownOutcomeFailsSafe pins the read-boundary
// behaviour: a row whose outcome column holds something other than SUCCESS
// or FAILURE must display as FAILURE, never SUCCESS — an unreadable row
// must never make a login look more successful than it was. This is a
// display/audit path (FindPage, FindRecentByIdentifier), not the backoff
// counting path (which runs raw `outcome = 'FAILURE'` SQL and is unaffected
// by this Go-level parse), so it degrades to FAILURE rather than failing
// the whole read.
func TestRowToLoginAttempt_UnknownOutcomeFailsSafe(t *testing.T) {
	got := rowToLoginAttempt(rowWithOutcome("sa_row_corrupt01", "GARBAGE"))
	assert.Equal(t, OutcomeFailure, got.Outcome, "an unrecognised outcome must read as FAILURE, never SUCCESS")
}

// TestRowToLoginAttempt_KnownOutcomesPassThrough pins the happy path for the
// same helper.
func TestRowToLoginAttempt_KnownOutcomesPassThrough(t *testing.T) {
	assert.Equal(t, OutcomeSuccess, rowToLoginAttempt(rowWithOutcome("id1", "SUCCESS")).Outcome)
	assert.Equal(t, OutcomeFailure, rowToLoginAttempt(rowWithOutcome("id2", "FAILURE")).Outcome)
}

func TestSanitizeClientID(t *testing.T) {
	assert.Nil(t, SanitizeClientID(""))
	assert.Nil(t, SanitizeClientID("   "))
	assert.Nil(t, SanitizeClientID("bad\nid"))
	assert.Nil(t, SanitizeClientID("bad\x00id"))

	got := SanitizeClientID("  client_integral  ")
	require.NotNil(t, got)
	assert.Equal(t, "client_integral", *got)

	long := strings.Repeat("a", 300)
	gotLong := SanitizeClientID(long)
	require.NotNil(t, gotLong)
	assert.Len(t, *gotLong, maxOAuthClientIDLen)
}

func TestSanitizeRedirectURI(t *testing.T) {
	assert.Nil(t, SanitizeRedirectURI(""))
	assert.Nil(t, SanitizeRedirectURI("/relative/path"))
	assert.Nil(t, SanitizeRedirectURI("https://app.example/cb\r\nX-Inject: 1"))

	got := SanitizeRedirectURI("https://user:pass@integral.example.com/flowcatalyst/callback?code=secret&state=xyz#frag")
	require.NotNil(t, got)
	assert.Equal(t, "https://integral.example.com/flowcatalyst/callback", *got)

	custom := SanitizeRedirectURI("myapp://auth/callback?token=123")
	require.NotNil(t, custom)
	assert.Equal(t, "myapp://auth/callback", *custom)

	longPath := "https://app.example/" + strings.Repeat("x", 1200)
	gotLong := SanitizeRedirectURI(longPath)
	require.NotNil(t, gotLong)
	assert.Len(t, *gotLong, maxRedirectURILen)
}

func TestClientContextRoundTrip(t *testing.T) {
	assert.Equal(t, ClientContext{}, ClientContextFrom(context.Background()))
	ctx := WithClientContext(context.Background(), "app_1", "https://app.example/cb")
	assert.Equal(t, ClientContext{OAuthClientID: "app_1", RedirectURI: "https://app.example/cb"}, ClientContextFrom(ctx))
}

func TestSetRequestedIdentifier(t *testing.T) {
	returned := "fundiswam@value.example"
	cases := []struct {
		name, raw string
		want      *string
	}{
		{"different email is kept, normalised", "  Maurico@Value.Example ", strPtr("maurico@value.example")},
		{"same email (case-insensitive) is dropped", "FundiswaM@value.example", nil},
		{"empty is dropped", "  ", nil},
		{"control characters are dropped", "a\x00b@value.example", nil},
		{"over-long is dropped", strings.Repeat("a", 321) + "@x", nil},
	}
	for _, tc := range cases {
		t.Run(tc.name, func(t *testing.T) {
			a := New(AttemptUserLogin, OutcomeFailure)
			a.Identifier = &returned
			a.SetRequestedIdentifier(tc.raw)
			assert.Equal(t, tc.want, a.RequestedIdentifier)
		})
	}

	t.Run("kept when no identifier was returned", func(t *testing.T) {
		a := New(AttemptUserLogin, OutcomeFailure)
		a.SetRequestedIdentifier("alice@value.example")
		require.NotNil(t, a.RequestedIdentifier)
		assert.Equal(t, "alice@value.example", *a.RequestedIdentifier)
	})
}

func TestRowToLoginAttemptCarriesRequestedIdentifier(t *testing.T) {
	row := rowWithOutcome("lat_1", string(OutcomeFailure))
	req := "alice@value.example"
	row.RequestedIdentifier = &req
	got := rowToLoginAttempt(row)
	require.NotNil(t, got.RequestedIdentifier)
	assert.Equal(t, req, *got.RequestedIdentifier)
}

func strPtr(s string) *string { return &s }

func TestSetIdPClaimsKeepsOnlyIdentityClaims(t *testing.T) {
	a := New(AttemptUserLogin, OutcomeFailure)
	a.SetIdPClaims(map[string]string{
		"email": " a@x.example ", "preferred_username": "a.upn@x.example", "upn": "",
		"roles": "admin", "name": strings.Repeat("n", 600),
	})
	assert.Equal(t, "a@x.example", a.IdPClaims["email"])
	assert.Equal(t, "a.upn@x.example", a.IdPClaims["preferred_username"])
	assert.NotContains(t, a.IdPClaims, "upn", "empty values are dropped")
	assert.NotContains(t, a.IdPClaims, "roles", "only identity claims are kept")
	assert.Len(t, a.IdPClaims["name"], maxIdPClaimLen)

	b := New(AttemptUserLogin, OutcomeFailure)
	b.SetIdPClaims(map[string]string{"roles": "admin"})
	assert.Nil(t, b.IdPClaims)
}

func TestDecodeIdPClaims(t *testing.T) {
	assert.Nil(t, decodeIdPClaims("x", nil))
	assert.Nil(t, decodeIdPClaims("x", []byte("null")))
	assert.Nil(t, decodeIdPClaims("x", []byte(`{}`)))
	assert.Nil(t, decodeIdPClaims("x", []byte(`not json`)))
	assert.Equal(t, map[string]string{"email": "a@x"}, decodeIdPClaims("x", []byte(`{"email":"a@x"}`)))
}
