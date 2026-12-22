//go:build integration

package migrate_test

import (
	"context"
	"errors"
	"sync"
	"testing"
	"time"

	"github.com/jackc/pgx/v5"
	"github.com/jackc/pgx/v5/pgxpool"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/migrate"
)

// emptyConfig returns the pool config of an unmigrated database.
func emptyConfig(t *testing.T, name string) *pgxpool.Config {
	t.Helper()
	return emptyDB(t, name).Config()
}

func open(t *testing.T, cfg *pgxpool.Config) *pgxpool.Pool {
	t.Helper()
	p, err := pgxpool.NewWithConfig(context.Background(), cfg.Copy())
	require.NoError(t, err)
	t.Cleanup(p.Close)
	return p
}

func holdLock(t *testing.T, cfg *pgxpool.Config) *pgx.Conn {
	t.Helper()
	ctx := context.Background()
	conn, err := pgx.ConnectConfig(ctx, cfg.ConnConfig.Copy())
	require.NoError(t, err)
	t.Cleanup(func() { _ = conn.Close(context.Background()) })
	_, err = conn.Exec(ctx, `SELECT pg_advisory_lock(hashtextextended($1, 0))`, migrate.LockName)
	require.NoError(t, err)
	return conn
}

// Several processes booting against one database each call Run; all succeed.
func TestRunConcurrently(t *testing.T) {
	cfg := emptyConfig(t, "migrate_lock_concurrent")
	const n = 4
	errs := make([]error, n)
	var wg sync.WaitGroup
	for i := range n {
		pool := open(t, cfg)
		wg.Go(func() { errs[i] = migrate.Run(context.Background(), pool) })
	}
	wg.Wait()
	for i, err := range errs {
		assert.NoError(t, err, "process %d", i)
	}
}

// Run waits for the lock and proceeds once its holder's session ends.
func TestRunWaitsForTheLockHolder(t *testing.T) {
	cfg := emptyConfig(t, "migrate_lock_wait")
	holder := holdLock(t, cfg)
	pool := open(t, cfg)

	done := make(chan error, 1)
	go func() { done <- migrate.Run(context.Background(), pool) }()
	select {
	case err := <-done:
		t.Fatalf("Run returned while another session held the lock: %v", err)
	case <-time.After(2 * time.Second):
	}
	var ledger bool
	require.NoError(t, pool.QueryRow(context.Background(),
		`SELECT to_regclass('goose_db_version') IS NOT NULL`).Scan(&ledger))
	assert.False(t, ledger, "nothing is touched before the lock is held")

	// The holder dies without unlocking: Postgres frees the lock.
	require.NoError(t, holder.Close(context.Background()))
	select {
	case err := <-done:
		require.NoError(t, err)
	case <-time.After(2 * time.Minute):
		t.Fatal("Run did not proceed after the holder's session ended")
	}

	// And Run released it in turn.
	var got bool
	require.NoError(t, pool.QueryRow(context.Background(),
		`SELECT pg_try_advisory_xact_lock(hashtextextended($1, 0))`, migrate.LockName).Scan(&got))
	assert.True(t, got)
}

// A shutdown signal cancels the context, which ends the wait.
func TestRunWaitIsInterruptible(t *testing.T) {
	cfg := emptyConfig(t, "migrate_lock_cancel")
	holdLock(t, cfg)
	pool := open(t, cfg)

	ctx, cancel := context.WithCancel(context.Background())
	defer cancel()
	done := make(chan error, 1)
	go func() { done <- migrate.Run(ctx, pool) }()
	time.Sleep(time.Second)
	cancel()
	select {
	case err := <-done:
		require.Error(t, err)
		assert.True(t, errors.Is(err, context.Canceled), "got %v", err)
		assert.ErrorContains(t, err, "migration lock")
	case <-time.After(5 * time.Second):
		t.Fatal("Run did not return after its context was cancelled")
	}
}

// The lock connection is opened outside the pool, so it must get the pool's
// BeforeConnect hook (rotated database credentials) and must not need a free
// pool slot.
func TestRunLockConnectionUsesBeforeConnect(t *testing.T) {
	cfg := emptyConfig(t, "migrate_lock_hook")
	password := cfg.ConnConfig.Password
	cfg.ConnConfig.Password = "rotated-away"
	cfg.BeforeConnect = func(_ context.Context, cc *pgx.ConnConfig) error {
		cc.Password = password
		return nil
	}
	cfg.MaxConns = 1
	ctx, cancel := context.WithTimeout(context.Background(), 2*time.Minute)
	defer cancel()
	require.NoError(t, migrate.Run(ctx, open(t, cfg)))
}
