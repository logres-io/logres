//go:build integration

package stream

import (
	"context"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/testpg"
)

// Partition DDL takes an exclusive lock on the parent, and everything queues
// behind a statement waiting for it. So it gives up while a long read holds the
// table, and the next pass does the work.
func TestPartitionManager_GivesUpOnALockedTableAndRetries(t *testing.T) {
	ctx := context.Background()
	pool := testpg.ScratchDB(t, "pm_locks")
	old := partitionLockTimeout
	partitionLockTimeout = 200 * time.Millisecond
	t.Cleanup(func() { partitionLockTimeout = old })

	exists := func(name string) bool {
		var n int
		require.NoError(t, pool.QueryRow(ctx, `SELECT count(*) FROM pg_class WHERE relname = $1`, name).Scan(&n))
		return n == 1
	}
	far := "msg_payloads_" + monthStart(time.Now().UTC(), 6).Format("2006_01")
	_, err := pool.Exec(ctx, `CREATE TABLE msg_payloads_2020_01 PARTITION OF msg_payloads
		FOR VALUES FROM ('2020-01-01') TO ('2020-02-01')`)
	require.NoError(t, err)

	reader, err := pool.Begin(ctx)
	require.NoError(t, err)
	defer func() { _ = reader.Rollback(ctx) }()
	_, err = reader.Exec(ctx, `SELECT count(*) FROM msg_payloads`)
	require.NoError(t, err)

	m := NewPartitionManager(pool)
	m.Config = PartitionManagerConfig{MonthsForward: 6}
	passCtx, cancel := context.WithTimeout(ctx, 30*time.Second)
	defer cancel()
	_, _, err = m.pass(passCtx)
	require.NoError(t, err)
	require.NoError(t, passCtx.Err(), "the pass must not wait for the reader")
	assert.False(t, exists(far), "create gave up")
	assert.True(t, exists("msg_payloads_2020_01"), "drop gave up")

	require.NoError(t, reader.Rollback(ctx))
	_, _, err = m.pass(ctx)
	require.NoError(t, err)
	assert.True(t, exists(far))
	assert.False(t, exists("msg_payloads_2020_01"))
}
