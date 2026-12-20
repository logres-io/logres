//go:build integration

package api

import (
	"context"
	"encoding/json"
	"testing"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/principal"
	"github.com/logres-io/logres/internal/platform/role"
	"github.com/logres-io/logres/internal/platform/shared/apicommon"
	"github.com/logres-io/logres/internal/platform/shared/auth"
	"github.com/logres-io/logres/internal/testpg"
)

// F13 (owner ruling 2026-09-25, as Java's PrincipalApiTest
// aSyncNeverReplacesAnExistingPasswordHashAndSaysSo and Rust decision #22):
// POST /api/principals/sync never applies a passwordHash to a user that
// already exists, not even for an anchor; the rest of the entry applies, a
// user the sync creates still takes its hash, and the response names the
// ignored emails in passwordHashIgnored (omitted when none).
func TestSyncUsers_NeverReplacesAnExistingPasswordHashAndSaysSo(t *testing.T) {
	ctx := context.Background()
	pool := testpg.Pool(t)
	s := &State{Repo: principal.NewRepository(pool), Roles: role.NewRepository(pool), UoW: testpg.NewUoW(t)}
	anchor := auth.WithContext(ctx, &auth.AuthContext{
		PrincipalID: "p_synchash_anchor",
		Scope:       auth.ScopeAnchor,
		Permissions: []string{"platform:*:*:*"},
	})
	sync := func(body string) SyncUsersResponse {
		t.Helper()
		var req SyncUsersRequest
		require.NoError(t, json.Unmarshal([]byte(body), &req))
		out, err := s.syncUsers(anchor, &apicommon.In[SyncUsersRequest]{Body: req})
		require.NoError(t, err)
		return out.Body
	}

	const (
		keep           = "hashkeep-f13@example.test"
		fresh          = "hashnew-f13@example.test"
		originalHash   = "$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy"
		replacementVal = "$2y$10$wS6x0fB8u/oY7zK9vP1nMe3qR4sT5uV6wX7yZ8aB9cD0eF1gH2iJ."
		migratedHash   = "$2y$10$R9h/cIPz0gi.URNNX3kh2OPST9/PgBkqquzi.Ss7KIUgO2t0jWMUW"
	)
	sync(`{"principals":[{"email":"` + keep + `","name":"Keep","passwordHash":"` + originalHash + `"}]}`)

	got := sync(`{"principals":[` +
		`{"email":"HashKeep-F13@Example.test","name":"Kept","passwordHash":"` + replacementVal + `"},` +
		`{"email":"` + fresh + `","name":"New","passwordHash":"` + migratedHash + `"}]}`)
	assert.Equal(t, []string{keep}, got.PasswordHashIgnored)
	assert.Equal(t, uint32(1), got.Created)
	assert.Equal(t, uint32(1), got.Updated)

	kept, err := s.Repo.FindByEmail(ctx, keep)
	require.NoError(t, err)
	require.NotNil(t, kept.UserIdentity.PasswordHash)
	assert.Equal(t, originalHash, *kept.UserIdentity.PasswordHash)
	assert.Equal(t, "Kept", kept.Name, "the rest of the entry applies")
	created, err := s.Repo.FindByEmail(ctx, fresh)
	require.NoError(t, err)
	require.NotNil(t, created.UserIdentity.PasswordHash)
	assert.Equal(t, migratedHash, *created.UserIdentity.PasswordHash)

	noHash := sync(`{"principals":[{"email":"` + keep + `","name":"K"}]}`)
	raw, err := json.Marshal(noHash)
	require.NoError(t, err)
	assert.NotContains(t, string(raw), "passwordHashIgnored", "omitted when nothing was ignored")
}
