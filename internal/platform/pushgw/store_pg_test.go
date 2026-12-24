//go:build integration

package pushgw

import (
	"context"
	"log/slog"
	"strings"
	"testing"
	"time"

	"github.com/jackc/pgx/v5"
	"github.com/jackc/pgx/v5/pgxpool"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"
)

// heldReload marks the context of the reload that holdSettings stops.
type heldReload struct{}

// holdSettings stops a marked reload before it reads the settings, its last read: it has the rules
// and keys by then, but has not replaced the snapshot.
type holdSettings struct{ reached, release chan struct{} }

func (h holdSettings) TraceQueryStart(ctx context.Context, _ *pgx.Conn, q pgx.TraceQueryStartData) context.Context {
	if ctx.Value(heldReload{}) != nil && strings.Contains(q.SQL, "push_app_settings") {
		close(h.reached)
		<-h.release
	}
	return ctx
}

func (holdSettings) TraceQueryEnd(context.Context, *pgx.Conn, pgx.TraceQueryEndData) {}

// A reload that read the tables before a key was synced, and finishes after the reload that saw the
// key, does not take the key away again.
func TestASlowReloadDoesNotPutOldKeysBack(t *testing.T) {
	w := newWorld(t, "alpha")
	hold := holdSettings{reached: make(chan struct{}), release: make(chan struct{})}
	cfg, err := pgxpool.ParseConfig(w.url)
	require.NoError(t, err)
	cfg.ConnConfig.Tracer = hold
	pool, err := pgxpool.NewWithConfig(t.Context(), cfg)
	require.NoError(t, err)
	defer pool.Close()
	s := NewStore(pool, slog.New(slog.DiscardHandler))

	slow, fresh := make(chan error, 1), make(chan error, 1)
	go func() { slow <- s.Reload(context.WithValue(t.Context(), heldReload{}, true)) }()
	<-hold.reached

	_, _, jwk := jwkOf(t)
	_, err = NewConfigRepo(w.pool).ReplaceRulesAndKeys(t.Context(), w.apps["alpha"], nil, []SyncKey{{Kid: "k1", JWK: jwk}})
	require.NoError(t, err)
	go func() { fresh <- s.Reload(t.Context()) }()
	// give the fresh reload the time to overtake the slow one, if it can
	time.Sleep(300 * time.Millisecond)
	close(hold.release)
	require.NoError(t, <-slow)
	require.NoError(t, <-fresh)

	_, ok := s.PublicKey("alpha", "k1")
	assert.True(t, ok, "the synced key is still served")
}
