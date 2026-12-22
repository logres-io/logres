//go:build integration

package grantstore_test

import (
	"context"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/auth/grantstore"
	"github.com/logres-io/logres/internal/testpg"
)

func refreshLive(t *testing.T, repo *grantstore.RefreshTokenRepository, raw string) bool {
	t.Helper()
	got, err := repo.FindValidByHash(context.Background(), grantstore.HashToken(raw))
	require.NoError(t, err)
	return got != nil
}

// A revoked refresh token buys nothing: not a lookup, not a rotation, not even
// within the replay leeway (it was ended, not rotated out). Only the token
// named is revoked.
func TestRevokeByHash_TokenIsUnusableAndOnlyThatToken(t *testing.T) {
	ctx := context.Background()
	repo := grantstore.NewRefreshTokenRepository(testpg.Pool(t))
	raw, entity := mintRoot(t, repo, "prn_revokehash01", nil, true)
	sameUser, _ := mintRoot(t, repo, "prn_revokehash01", nil, true)
	otherUser, _ := mintRoot(t, repo, "prn_revokehash02", nil, true)

	ok, err := repo.RevokeByHash(ctx, entity.TokenHash)
	require.NoError(t, err)
	assert.True(t, ok)

	assert.False(t, refreshLive(t, repo, raw))
	res, err := grantstore.Rotate(ctx, repo, raw, nil)
	require.NoError(t, err)
	assert.Nil(t, res.New, "a revoked token must not rotate")
	assert.Empty(t, res.NewRaw)
	stored, err := repo.FindByHash(ctx, entity.TokenHash)
	require.NoError(t, err)
	require.NotNil(t, stored)
	assert.True(t, stored.Revoked)
	assert.NotNil(t, stored.RevokedAt)

	assert.True(t, refreshLive(t, repo, sameUser), "the user's other session goes on")
	assert.True(t, refreshLive(t, repo, otherUser), "another user's token goes on")

	// The raw token is not its hash: a caller that forgets to hash revokes nothing.
	ok, err = repo.RevokeByHash(ctx, otherUser)
	require.NoError(t, err)
	assert.False(t, ok)
	assert.True(t, refreshLive(t, repo, otherUser))
}

// MarkAsReplaced is what makes a later presentation of the old token a replay:
// with the link the family is revoked, without it the token is only invalid.
func TestMarkAsReplaced_ReplayOfTheOldTokenEndsTheFamily(t *testing.T) {
	t.Setenv(grantstore.ReplayLeewayEnv, "0")
	ctx := context.Background()
	repo := grantstore.NewRefreshTokenRepository(testpg.Pool(t))

	// A hand-made rotation: old is revoked, next is its live successor.
	rotated := func(principalID string, link bool) (old, next, family string) {
		old, entity := mintRoot(t, repo, principalID, nil, true)
		next, successor, err := grantstore.GenerateTokenPair(principalID)
		require.NoError(t, err)
		successor.TokenFamily = entity.TokenFamily
		require.NoError(t, repo.Insert(ctx, successor))
		if link {
			ok, err := repo.MarkAsReplaced(ctx, entity.TokenHash, successor.TokenHash)
			require.NoError(t, err)
			require.True(t, ok)
		}
		_, err = repo.RevokeByHash(ctx, entity.TokenHash)
		require.NoError(t, err)
		return old, next, *entity.TokenFamily
	}

	old, next, family := rotated("prn_replaced0001", true)
	_, bystander, _ := rotated("prn_replaced0002", true)
	res, err := grantstore.Rotate(ctx, repo, old, nil)
	require.NoError(t, err)
	assert.Nil(t, res.New)
	assert.Equal(t, family, res.RevokedFamily, "the caller is told which family to cut off")
	assert.False(t, refreshLive(t, repo, next), "the live successor is revoked with its family")
	assert.True(t, refreshLive(t, repo, bystander), "another family is untouched")

	old, next, _ = rotated("prn_replaced0003", false)
	res, err = grantstore.Rotate(ctx, repo, old, nil)
	require.NoError(t, err)
	assert.Nil(t, res.New)
	assert.Empty(t, res.RevokedFamily)
	assert.True(t, refreshLive(t, repo, next), "an ended session is not a theft of the others")

	ok, err := repo.MarkAsReplaced(ctx, grantstore.HashToken("never-issued"), "whatever")
	require.NoError(t, err)
	assert.False(t, ok)
}

// The purges share one table. Each removes the expired rows of its own kind and
// leaves live grants, and the other kinds' rows, alone.
func TestDeleteExpired_RemovesOnlyExpiredRowsOfItsKind(t *testing.T) {
	ctx := context.Background()
	pool := testpg.Pool(t)
	tokens := grantstore.NewRefreshTokenRepository(pool)
	codes := grantstore.NewAuthorizationCodeRepository(pool)
	pending := grantstore.NewPendingAuthRepository(pool)
	past := time.Now().UTC().Add(-time.Minute)

	liveToken, _ := mintRoot(t, tokens, "prn_purgeexp0001", nil, true)
	oldToken, oldEntity := mintRoot(t, tokens, "prn_purgeexp0001", nil, true)
	oldEntity.ExpiresAt = past
	require.NoError(t, tokens.Insert(ctx, oldEntity))
	liveCode := grantstore.NewAuthorizationCode("purge-live-code", "oac_purge", "prn_purgeexp0001", "https://app.acme.test/cb")
	oldCode := grantstore.NewAuthorizationCode("purge-old-code", "oac_purge", "prn_purgeexp0001", "https://app.acme.test/cb")
	oldCode.ExpiresAt = past
	require.NoError(t, codes.Insert(ctx, liveCode))
	require.NoError(t, codes.Insert(ctx, oldCode))
	for _, state := range []string{"purge-live-state", "purge-old-state"} {
		require.NoError(t, pending.Insert(ctx, state, &grantstore.PendingAuth{
			ClientID: "oac_purge", RedirectURI: "https://app.acme.test/cb", CreatedAt: time.Now().UTC(),
		}))
	}
	_, err := pool.Exec(ctx, `UPDATE oauth_oidc_payloads SET expires_at = $1 WHERE id = 'PendingAuth:purge-old-state'`, past)
	require.NoError(t, err)

	// Expired is already unusable; the purge is only housekeeping.
	assert.False(t, refreshLive(t, tokens, oldToken))
	gotCode, err := codes.FindAndConsume(ctx, oldCode.Code)
	require.NoError(t, err)
	assert.Nil(t, gotCode)
	gotPending, err := pending.FindAndConsume(ctx, "purge-old-state")
	require.NoError(t, err)
	assert.Nil(t, gotPending)

	rows := map[string]string{
		"live token": "RefreshToken:" + mustFind(t, tokens, liveToken).ID, "old token": "RefreshToken:" + oldEntity.ID,
		"live code": "AuthorizationCode:" + liveCode.Code, "old code": "AuthorizationCode:" + oldCode.Code,
		"live state": "PendingAuth:purge-live-state", "old state": "PendingAuth:purge-old-state",
	}
	remaining := func() []string {
		t.Helper()
		var out []string
		for name, id := range rows {
			var n int
			require.NoError(t, pool.QueryRow(ctx, `SELECT count(*) FROM oauth_oidc_payloads WHERE id = $1`, id).Scan(&n))
			if n == 1 {
				out = append(out, name)
			}
		}
		return out
	}
	require.Len(t, remaining(), 6)

	n, err := tokens.DeleteExpired(ctx)
	require.NoError(t, err)
	assert.GreaterOrEqual(t, n, int64(1))
	assert.ElementsMatch(t, []string{"live token", "live code", "old code", "live state", "old state"}, remaining())
	n, err = codes.DeleteExpired(ctx)
	require.NoError(t, err)
	assert.GreaterOrEqual(t, n, int64(1))
	assert.ElementsMatch(t, []string{"live token", "live code", "live state", "old state"}, remaining())
	n, err = pending.DeleteExpired(ctx)
	require.NoError(t, err)
	assert.GreaterOrEqual(t, n, int64(1))
	assert.ElementsMatch(t, []string{"live token", "live code", "live state"}, remaining())

	// What survived still works, once.
	assert.True(t, refreshLive(t, tokens, liveToken))
	gotCode, err = codes.FindAndConsume(ctx, liveCode.Code)
	require.NoError(t, err)
	require.NotNil(t, gotCode)
	gotCode, err = codes.FindAndConsume(ctx, liveCode.Code)
	require.NoError(t, err)
	assert.Nil(t, gotCode, "a code is spent once")
	gotPending, err = pending.FindAndConsume(ctx, "purge-live-state")
	require.NoError(t, err)
	require.NotNil(t, gotPending)
	gotPending, err = pending.FindAndConsume(ctx, "purge-live-state")
	require.NoError(t, err)
	assert.Nil(t, gotPending, "a pending authorization is resumed once")
}

func mustFind(t *testing.T, repo *grantstore.RefreshTokenRepository, raw string) *grantstore.RefreshToken {
	t.Helper()
	got, err := repo.FindByHash(context.Background(), grantstore.HashToken(raw))
	require.NoError(t, err)
	require.NotNil(t, got)
	return got
}
