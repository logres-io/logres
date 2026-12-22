//go:build integration

package accesstokenstore

import (
	"context"
	"errors"
	"testing"
	"time"

	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/ids"
	"github.com/logres-io/logres/internal/platform/auth/authcache"
	"github.com/logres-io/logres/internal/testpg"
)

func TestMain(m *testing.M) { testpg.RunMain(m) }

func newPrincipal(t *testing.T) string {
	t.Helper()
	id := ids.NewPrincipalID()
	_, err := testpg.Pool(t).Exec(context.Background(),
		`INSERT INTO iam_principals (id, type, scope, name, active, email, email_domain, idp_type)
		 VALUES ($1, 'USER', 'ANCHOR', 'AT', TRUE, $2, 'at.example.com', 'INTERNAL')`, id, string(id)+"@at.example.com")
	require.NoError(t, err)
	return string(id)
}

func TestCreateLookupRevokeAndFamilyCascade(t *testing.T) {
	ctx := context.Background()
	pool := testpg.Pool(t)
	cache := authcache.New(time.Minute, nil)
	s := NewWithCache(pool, cache)
	pid := newPrincipal(t)

	raw, meta, err := s.Create(ctx, CreateParams{
		PrincipalID:   pid,
		OAuthClientID: "fcdev-cli",
		TokenFamily:   "fam_test_1",
		ScopeMask:     []string{"platform:iam:user:read"},
		TTL:           time.Hour,
	})
	require.NoError(t, err)
	require.True(t, IsOpaqueToken(raw))
	require.Equal(t, Hash(raw), meta.TokenHash)

	// Stored under hash only; raw token is never persisted.
	var storedHash string
	require.NoError(t, pool.QueryRow(ctx, `SELECT token_hash FROM iam_access_tokens WHERE principal_id = $1`, pid).Scan(&storedHash))
	require.Equal(t, Hash(raw), storedHash)
	var rawCount int
	require.NoError(t, pool.QueryRow(ctx, `SELECT count(*) FROM iam_access_tokens t WHERE t::text LIKE '%'||$1||'%'`, raw).Scan(&rawCount))
	require.Zero(t, rawCount)

	got, err := s.Lookup(ctx, raw)
	require.NoError(t, err)
	require.Equal(t, pid, got.PrincipalID)
	require.Equal(t, "fcdev-cli", got.OAuthClientID)
	require.Equal(t, "fam_test_1", got.TokenFamily)
	require.Equal(t, []string{"platform:iam:user:read"}, got.ScopeMask)

	// Hash itself must not validate as a raw token.
	_, err = s.Lookup(ctx, storedHash)
	require.ErrorIs(t, err, ErrNotFound)

	// Revoke evicts both DB and cache synchronously.
	revoked, err := s.Revoke(ctx, raw)
	require.NoError(t, err)
	require.True(t, revoked)
	_, err = s.Lookup(ctx, raw)
	require.ErrorIs(t, err, ErrNotFound)

	// Family cascade revokes all tokens in that family and leaves other families untouched.
	fam1a, _, err := s.Create(ctx, CreateParams{PrincipalID: pid, OAuthClientID: "fcdev-cli", TokenFamily: "fam_a", TTL: time.Hour})
	require.NoError(t, err)
	fam1b, _, err := s.Create(ctx, CreateParams{PrincipalID: pid, OAuthClientID: "fcdev-cli", TokenFamily: "fam_a", TTL: time.Hour})
	require.NoError(t, err)
	fam2, _, err := s.Create(ctx, CreateParams{PrincipalID: pid, OAuthClientID: "fcdev-cli", TokenFamily: "fam_b", TTL: time.Hour})
	require.NoError(t, err)
	// Warm the cache for all three.
	_, err = s.Lookup(ctx, fam1a)
	require.NoError(t, err)
	_, err = s.Lookup(ctx, fam1b)
	require.NoError(t, err)
	_, err = s.Lookup(ctx, fam2)
	require.NoError(t, err)

	n, err := s.RevokeByFamily(ctx, "fam_a")
	require.NoError(t, err)
	require.EqualValues(t, 2, n)
	_, err = s.Lookup(ctx, fam1a)
	require.ErrorIs(t, err, ErrNotFound)
	_, err = s.Lookup(ctx, fam1b)
	require.ErrorIs(t, err, ErrNotFound)
	_, err = s.Lookup(ctx, fam2)
	require.NoError(t, err)

	// Expired token is refused on lookup and swept by DeleteExpired.
	expTok, _, err := s.Create(ctx, CreateParams{PrincipalID: pid, TTL: -time.Minute})
	require.NoError(t, err)
	_, err = s.Lookup(ctx, expTok)
	require.ErrorIs(t, err, ErrNotFound)
	swept, err := s.DeleteExpired(ctx)
	require.NoError(t, err)
	require.GreaterOrEqual(t, swept, int64(1))
	_, err = s.Lookup(ctx, fam2)
	require.NoError(t, err)
}

// Ending a principal's tokens ends every one of them, whatever client or family
// it came from, on this replica and on the others, and nobody else's.
func TestRevokeByPrincipalEndsOnlyThatPrincipalsTokensOnEveryReplica(t *testing.T) {
	ctx, cancel := context.WithCancel(context.Background())
	pool := testpg.Pool(t)
	s := NewWithCache(pool, authcache.New(time.Minute, nil))
	replicaCache := authcache.New(time.Minute, nil)
	done := make(chan struct{})
	go func() {
		defer close(done)
		replicaCache.Run(ctx, pool)
	}()
	defer func() { cancel(); <-done }()
	select {
	case <-replicaCache.Listening():
	case <-time.After(30 * time.Second):
		t.Fatal("timed out waiting for the replica's LISTEN")
	}
	replica := NewWithCache(pool, replicaCache)

	gone, other := newPrincipal(t), newPrincipal(t)
	mint := func(pid, client, family string) string {
		raw, _, err := s.Create(ctx, CreateParams{PrincipalID: pid, OAuthClientID: client, TokenFamily: family, TTL: time.Hour})
		require.NoError(t, err)
		return raw
	}
	revoked := []string{mint(gone, "fcdev-cli", "fam_rbp_1"), mint(gone, "fcdev-cli", "fam_rbp_2"), mint(gone, "", "")}
	kept := mint(other, "fcdev-cli", "fam_rbp_3")
	for _, store := range []*Store{s, replica} { // both caches hold every token
		for _, raw := range append([]string{kept}, revoked...) {
			_, err := store.Lookup(ctx, raw)
			require.NoError(t, err)
		}
	}

	// No principal named: nothing is revoked, rather than everything.
	n, err := s.RevokeByPrincipal(ctx, "")
	require.NoError(t, err)
	require.Zero(t, n)

	n, err = s.RevokeByPrincipal(ctx, gone)
	require.NoError(t, err)
	require.EqualValues(t, len(revoked), n)
	for _, raw := range revoked {
		_, err := s.Lookup(ctx, raw)
		require.ErrorIs(t, err, ErrNotFound, "here, at once")
		_, err = New(pool).Lookup(ctx, raw)
		require.ErrorIs(t, err, ErrNotFound, "in the database")
		require.Eventually(t, func() bool {
			_, err := replica.Lookup(ctx, raw)
			return errors.Is(err, ErrNotFound)
		}, 20*time.Second, 20*time.Millisecond, "on a replica that had it cached")
	}
	for _, store := range []*Store{s, replica, New(pool)} {
		got, err := store.Lookup(ctx, kept)
		require.NoError(t, err, "another principal's token is untouched")
		require.Equal(t, other, got.PrincipalID)
	}
}
