package postgreslock

import (
	"context"
	"sync"
	"testing"
	"time"

	"github.com/jackc/pgx/v5/pgxpool"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/go-sdk/lock"
)

func TestValidateAndRenderCreateTableSQL(t *testing.T) {
	t.Parallel()

	ddl, err := renderCreateTableSQL(DefaultTable)
	require.NoError(t, err)
	assert.Contains(t, ddl, "CREATE TABLE IF NOT EXISTS fc_locks (")
	assert.Contains(t, ddl, "CREATE INDEX IF NOT EXISTS fc_locks_expires_at_idx ON fc_locks (expires_at);")

	// Schema-qualified table strips "schema." prefix from the index identifier.
	schemaDDL, err := renderCreateTableSQL("tenant_a.custom_locks")
	require.NoError(t, err)
	assert.Contains(t, schemaDDL, "CREATE TABLE IF NOT EXISTS tenant_a.custom_locks (")
	assert.Contains(t, schemaDDL, "CREATE INDEX IF NOT EXISTS custom_locks_expires_at_idx ON tenant_a.custom_locks (expires_at);")
	assert.NotContains(t, schemaDDL, "INDEX IF NOT EXISTS tenant_a.")

	invalidNames := []string{
		"",
		"123_starts_with_digit",
		"fc-locks",
		"a.b.c",
		"public.",
		".fc_locks",
		"fc_locks; DROP TABLE users;--",
		`public."fc_locks"`,
		"fc locks",
	}
	for _, bad := range invalidNames {
		_, err := renderCreateTableSQL(bad)
		require.ErrorIs(t, err, ErrInvalidTable, "table=%q", bad)

		require.ErrorIs(t, InitSchemaWithTable(context.Background(), nil, bad), ErrInvalidTable, "InitSchemaWithTable(%q)", bad)

		p := WithTable(nil, bad)
		_, err = p.Acquire(context.Background(), "k", time.Second)
		require.ErrorIs(t, err, ErrInvalidTable, "Acquire(%q)", bad)

		_, err = p.ReapExpired(context.Background())
		require.ErrorIs(t, err, ErrInvalidTable, "ReapExpired(%q)", bad)

		h := &handle{table: bad}
		require.ErrorIs(t, h.Release(context.Background()), ErrInvalidTable, "Release(%q)", bad)
	}
}

func TestHandleReleaseRetryableAndConcurrentOnFailure(t *testing.T) {
	t.Parallel()

	// Create a pool pointing to a closed/unreachable port and close it immediately
	// so Exec deterministically fails without network delays.
	cfg, err := pgxpool.ParseConfig("postgres://user:pass@127.0.0.1:1/db")
	require.NoError(t, err)
	pool, err := pgxpool.NewWithConfig(context.Background(), cfg)
	require.NoError(t, err)
	pool.Close()

	h := &handle{
		pool:   pool,
		table:  DefaultTable,
		key:    "job:1",
		holder: "holder-1",
	}

	// Concurrent failed releases must be race-free and keep released == false for retry.
	var wg sync.WaitGroup
	for range 8 {
		wg.Go(func() {
			err := h.Release(context.Background())
			assert.ErrorIs(t, err, lock.ErrBackend)
		})
	}
	wg.Wait()

	h.mu.Lock()
	stillUnreleased := !h.released
	h.mu.Unlock()
	assert.True(t, stillUnreleased, "released flag must remain false when backend delete fails")
}
