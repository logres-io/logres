package mfatoken

import (
	"strings"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"
)

func TestBoundTokenDiesWithThePasswordHash(t *testing.T) {
	iss := NewIssuer(testKey(t), "iss")
	old, next := "$argon2id$old", "$argon2id$new"
	tok, err := iss.MintBound("prn_1", PurposeEnroll, time.Minute, &old)
	require.NoError(t, err)
	claims, err := iss.Parse(tok, PurposeEnroll)
	require.NoError(t, err)
	assert.True(t, claims.BoundTo(&old))
	assert.False(t, claims.BoundTo(&next))
	assert.False(t, claims.BoundTo(nil))
	assert.False(t, strings.Contains(claims.passwordFingerprint, old), "never the hash itself")

	// A token with no binding (minted before this, or by Mint) matches nothing.
	plain, err := iss.Mint("prn_1", PurposeEnroll, time.Minute)
	require.NoError(t, err)
	claims, err = iss.Parse(plain, PurposeEnroll)
	require.NoError(t, err)
	assert.False(t, claims.BoundTo(nil))
}
