//go:build integration

package migrate_test

import (
	"context"
	"testing"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/migrate"
)

// Migration 196 after a half-finished online pre-build (parent index created ON
// ONLY, so INVALID): it must refuse, and keep the index it was about to replace.
func TestMigration196RefusesAnInvalidReplacementIndex(t *testing.T) {
	ctx := context.Background()
	pool := emptyDB(t, "migrate_196_invalid")
	require.NoError(t, migrate.UpTo(ctx, pool, 195))
	_, err := pool.Exec(ctx, `CREATE INDEX idx_msg_dispatch_jobs_read_message_group_created
		ON ONLY msg_dispatch_jobs_read (message_group varchar_pattern_ops, created_at DESC)
		WHERE message_group IS NOT NULL`)
	require.NoError(t, err)

	err = migrate.UpTo(ctx, pool, 196)
	require.Error(t, err)
	assert.ErrorContains(t, err, "idx_msg_dispatch_jobs_read_message_group_created is missing or invalid")
	assert.True(t, exists(t, pool, `to_regclass('idx_msg_dispatch_jobs_read_message_group') IS NOT NULL`),
		"the old index must survive")

	// Dropping the invalid index lets it run.
	_, err = pool.Exec(ctx, `DROP INDEX idx_msg_dispatch_jobs_read_message_group_created`)
	require.NoError(t, err)
	require.NoError(t, migrate.UpTo(ctx, pool, 196))
	assert.True(t, exists(t, pool, `to_regclass('idx_msg_dispatch_jobs_read_message_group') IS NULL`))
}
