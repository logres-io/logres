//go:build integration

package principal_test

import (
	"context"
	"testing"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/go-sdk/usecaseop"
	"github.com/logres-io/logres/internal/ids"
	"github.com/logres-io/logres/internal/platform/principal"
	principalops "github.com/logres-io/logres/internal/platform/principal/operations"
	"github.com/logres-io/logres/internal/testpg"
)

// Every write that cuts a principal off deletes its refresh tokens AND its
// unredeemed authorization codes, and nobody else's.
func TestCuttingAPrincipalOffEndsItsGrants(t *testing.T) {
	ctx := context.Background()
	pool := testpg.Pool(t)
	repo := principal.NewRepository(pool)

	cuts := map[string]func(t *testing.T, id ids.PrincipalID){
		"invalidate": func(t *testing.T, id ids.PrincipalID) {
			_, err := repo.InvalidateSessions(ctx, id)
			require.NoError(t, err)
		},
		"change password": func(t *testing.T, id ids.PrincipalID) {
			_, err := repo.ChangePasswordHash(ctx, id, "h")
			require.NoError(t, err)
		},
		"required change": func(t *testing.T, id ids.PrincipalID) {
			_, err := pool.Exec(ctx, `UPDATE iam_principals SET password_change_required = TRUE WHERE id = $1`, id)
			require.NoError(t, err)
			_, ok, err := repo.ChangeRequiredPasswordHash(ctx, id, "h")
			require.NoError(t, err)
			require.True(t, ok)
		},
		"deactivate": func(t *testing.T, id ids.PrincipalID) { // Persist with InvalidateSessions
			_, err := usecaseop.Run(testpg.AnchorCtx(), testpg.NewUoW(t), principalops.DeactivateUser(repo),
				principalops.DeactivateCommand{ID: id}, testpg.TestEC())
			require.NoError(t, err)
		},
		"delete": func(t *testing.T, id ids.PrincipalID) {
			_, err := usecaseop.Run(testpg.AnchorCtx(), testpg.NewUoW(t), principalops.DeleteUser(repo),
				principalops.DeleteCommand{ID: id}, testpg.TestEC())
			require.NoError(t, err)
		},
	}
	for name, cut := range cuts {
		t.Run(name, func(t *testing.T) {
			ev, err := usecaseop.Run(testpg.AnchorCtx(), testpg.NewUoW(t), principalops.CreateUser(repo),
				principalops.CreateCommand{Email: "grants-" + string([]rune(name)[0:3]) + "@cut.test", Scope: "ANCHOR"}, testpg.TestEC())
			require.NoError(t, err)
			insert := func(rowID, typ, account string) {
				_, err := pool.Exec(ctx, `INSERT INTO oauth_oidc_payloads (id, type, payload, expires_at, created_at)
					VALUES ($1, $2, jsonb_build_object('accountId', $3::text), NOW() + interval '1 hour', NOW())`, rowID, typ, account)
				require.NoError(t, err)
			}
			insert(name+":rt", "RefreshToken", string(ev.UserID))
			insert(name+":code", "AuthorizationCode", string(ev.UserID))
			insert(name+":other", "AuthorizationCode", "prn_someoneelse")

			cut(t, ev.UserID)

			var left []string
			require.NoError(t, pool.QueryRow(ctx,
				`SELECT coalesce(array_agg(id), '{}') FROM oauth_oidc_payloads WHERE id LIKE $1`, name+":%").Scan(&left))
			assert.Equal(t, []string{name + ":other"}, left)
		})
	}
}
