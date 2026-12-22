package twofa

import (
	"context"
	"testing"

	"github.com/jackc/pgx/v5/pgxpool"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/emaildomainmapping"
)

// A mapping lookup that fails is an error, not "this domain has no 2FA".
func TestEvaluateFailsClosedWhenTheLookupFails(t *testing.T) {
	// Nothing listens on port 1, so every query fails.
	pool, err := pgxpool.New(context.Background(), "postgres://u:p@127.0.0.1:1/db?connect_timeout=2")
	require.NoError(t, err)
	defer pool.Close()

	_, err = Policy{Mappings: emaildomainmapping.NewRepository(pool)}.Evaluate(context.Background(), "a@x.test")
	assert.Error(t, err)

	ev, err := Policy{}.Evaluate(context.Background(), "no-domain")
	require.NoError(t, err)
	assert.False(t, ev.Requires2FA())
}
