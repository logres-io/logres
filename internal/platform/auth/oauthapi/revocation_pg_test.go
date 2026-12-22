//go:build integration

package oauthapi

import (
	"context"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/go-sdk/usecaseop"
	"github.com/logres-io/logres/internal/platform/auth"
	"github.com/logres-io/logres/internal/platform/auth/grantstore"
	principalops "github.com/logres-io/logres/internal/platform/principal/operations"
	"github.com/logres-io/logres/internal/testpg"
)

// A code issued before the sessions were cut off redeems for nothing, even
// when its row is still there (issued while the cut-off was committing).
func TestCodeIssuedBeforeTheSessionCutOffIsRefused(t *testing.T) {
	rig := newLoginRig(t, "fcdev-oldcode@login.test")
	p := newPKCE(t)
	code := codeFrom(t, rig.pkceAuthorize(p))
	_, err := testpg.Pool(t).Exec(context.Background(),
		`UPDATE iam_principals SET sessions_valid_after = $2 WHERE id = $1`,
		rig.user, time.Now().UTC().Add(2*time.Second).Truncate(time.Second))
	require.NoError(t, err)

	st, body := rig.exchange(code, p.verifier, loopbackCB)
	assert.Equal(t, 400, st, "%v", body)
	assert.Equal(t, "invalid_grant", body["error"])
	assert.Nil(t, body["refresh_token"])
}

// A password reset deletes the outstanding codes with the refresh tokens, so a
// code from the very second of the reset is gone too.
func TestPasswordResetDeletesOutstandingCodes(t *testing.T) {
	rig := newLoginRig(t, "fcdev-resetcode@login.test")
	p := newPKCE(t)
	code := codeFrom(t, rig.pkceAuthorize(p))

	_, err := usecaseop.Run(testpg.AnchorCtx(), testpg.NewUoW(t), principalops.ResetPassword(rig.principals),
		principalops.ResetPasswordCommand{ID: rig.user, NewPassword: "AfterTheReset-2026!"}, testpg.TestEC())
	require.NoError(t, err)

	stored, err := rig.s.AuthCodes.FindByCode(context.Background(), code)
	require.NoError(t, err)
	assert.Nil(t, stored, "the code row is deleted")
	st, body := rig.exchange(code, p.verifier, loopbackCB)
	assert.Equal(t, 400, st, "%v", body)
}

// Revoking any token of a family ends the family: the sibling issued within
// the replay leeway, and the successor of a rotated-out token.
func TestRevokeEndsTheWholeRefreshFamily(t *testing.T) {
	rig := newLoginRig(t, "fcdev-family@login.test")
	live := func(raw string) bool {
		v, err := rig.s.RefreshTokens.FindValidByHash(context.Background(), grantstore.HashToken(raw))
		require.NoError(t, err)
		return v != nil
	}
	first := rig.login()["refresh_token"].(string)
	st, body := rig.refresh(auth.FcdevCLIClientID, first)
	require.Equal(t, 200, st, "%v", body)
	own := body["refresh_token"].(string)
	st, body = rig.refresh(auth.FcdevCLIClientID, first) // replay within the leeway
	require.Equal(t, 200, st, "%v", body)
	sibling := body["refresh_token"].(string)
	require.True(t, live(own))
	require.True(t, live(sibling))

	require.Equal(t, 200, rig.revoke(auth.FcdevCLIClientID, own))
	assert.False(t, live(own))
	assert.False(t, live(sibling), "the sibling no longer refreshes")

	// Revoking the already rotated-out token ends its successor.
	first = rig.login()["refresh_token"].(string)
	st, body = rig.refresh(auth.FcdevCLIClientID, first)
	require.Equal(t, 200, st, "%v", body)
	next := body["refresh_token"].(string)
	require.Equal(t, 200, rig.revoke(auth.FcdevCLIClientID, first))
	assert.False(t, live(next))
}

// An apiAccess client's explicit permission request that grants nothing is
// refused: a token without a scope claim would carry everything the roles hold.
func TestNarrowedAPITokenWithNothingGrantedIsRefused(t *testing.T) {
	rig := newLoginRig(t, "fcdev-narrow@login.test")
	const clientID = "narrow-api-app"
	client := &auth.OAuthClient{ClientID: clientID, Active: true, APIAccess: true}
	p, err := rig.principals.FindByID(context.Background(), rig.user)
	require.NoError(t, err)

	_, err = rig.s.mintInteractiveAccessToken(context.Background(), p, client, "openid nobody:holds:this:perm")
	assert.ErrorIs(t, err, errEmptyGrant)

	// On refresh: the one permission asked for has since left the user.
	rig.s.OAuthClients.(finderWithExtras).extra[clientID] = client
	raw, entity, err := grantstore.GenerateTokenPair(string(rig.user))
	require.NoError(t, err)
	cid := clientID
	entity.OAuthClientID = &cid
	entity.Scopes = []string{"perm:" + rig.roleNames[1]}
	entity.TokenFamily = &entity.ID
	require.NoError(t, rig.s.RefreshTokens.Insert(context.Background(), entity))
	_, err = usecaseop.Run(testpg.AnchorCtx(), testpg.NewUoW(t), principalops.AssignRoles(rig.principals, rig.roles),
		principalops.AssignRolesCommand{UserID: rig.user, Roles: rig.roleNames[:1]}, testpg.TestEC())
	require.NoError(t, err)

	st, body := rig.refresh(clientID, raw)
	assert.Equal(t, 400, st, "%v", body)
	assert.Equal(t, "invalid_grant", body["error"])
	assert.Nil(t, body["access_token"])
}
