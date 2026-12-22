//go:build integration

package migrate_test

import (
	"context"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/migrate"
)

// TestMigration204_AuditAndTraceLogsPartitioned migrates a database up to 203,
// populates aud_logs across multiple years and fng_trace_log + ing_trace_log
// across multiple months, applies migration 204, and verifies that every row,
// partition strategy, DEFAULT policy, and canonical index name is preserved,
// and that re-running migrations is an idempotent no-op.
func TestMigration204_AuditAndTraceLogsPartitioned(t *testing.T) {
	ctx := context.Background()
	p := emptyDB(t, "mig204_part_logs")
	require.NoError(t, migrate.UpTo(ctx, p, 203))

	now := time.Now().UTC().Truncate(time.Second)
	threeYearsAgo := now.AddDate(-3, 0, 0)
	fiveMonthsAgo := now.AddDate(0, -5, 0)

	_, err := p.Exec(ctx, `
		INSERT INTO aud_logs (id, entity_type, entity_id, operation, operation_json, principal_id, performed_at, application_id, client_id)
		VALUES
		    ('aud_mig204_old01', 'Client', 'long-entity-id-exceeding-17-chars-from-mig058', 'Sync', '{"ok":true}'::jsonb, 'prn_1', $1, 'app_1', 'clt_1'),
		    ('aud_mig204_now01', 'User',   'usr_1',                                        'Create', '{"v":2}'::jsonb,   'prn_2', $2, NULL,    'clt_2')`,
		threeYearsAgo, now)
	require.NoError(t, err)

	_, err = p.Exec(ctx, `
		INSERT INTO fng_trace_log (id, function_id, version, invocation_id, correlation_id, reference, context, kind, level, message, data, at, runner_id, created_at)
		VALUES
		    ('ftl_mig204_old', 'fnc_1', 1, 'inv_1', 'corr_1', 'ref_1', 'orders', 'trace', 'info', 'old trace', '{"a":1}'::jsonb, $1, 'run_1', $1),
		    ('ftl_mig204_now', 'fnc_1', 2, 'inv_2', NULL,     NULL,    'http',   'http',  'warn', 'now trace', NULL,             $2, 'run_2', $2)`,
		fiveMonthsAgo, now)
	require.NoError(t, err)

	_, err = p.Exec(ctx, `
		INSERT INTO ing_trace_log (id, ingestion_id, version, window_id, capture_id, runtime_id, kind, level, message, data, at, created_at)
		VALUES
		    ('itr_mig204_old', 'ing_1', 1, 'win_1', 'cap_1', 'rt_1', 'poll', 'info', 'old ing', '{"p":1}'::jsonb, $1, $1),
		    ('itr_mig204_now', 'ing_1', 1, 'win_1', 'cap_2', 'rt_1', 'http', 'error','now ing', NULL,             $2, $2)`,
		fiveMonthsAgo, now)
	require.NoError(t, err)

	require.NoError(t, migrate.Run(ctx, p))

	for _, tbl := range []string{"aud_logs", "fng_trace_log", "ing_trace_log"} {
		assert.True(t, exists(t, p, `EXISTS (
			SELECT 1 FROM pg_partitioned_table pt
			JOIN pg_class c ON c.oid = pt.partrelid
			WHERE c.relname = $1 AND pt.partstrat = 'r'
		)`, tbl), "%s should be range-partitioned", tbl)

		var rowCount int
		require.NoError(t, p.QueryRow(ctx, "SELECT count(*) FROM "+tbl).Scan(&rowCount))
		assert.Equal(t, 2, rowCount, "%s must preserve all pre-existing rows", tbl)
	}

	assert.True(t, hasTable(t, p, "aud_logs_default"), "aud_logs keeps a DEFAULT safety partition")
	assert.False(t, hasTable(t, p, "fng_trace_log_default"), "fng_trace_log follows stream.PartitionedTables (no DEFAULT)")
	assert.False(t, hasTable(t, p, "ing_trace_log_default"), "ing_trace_log follows stream.PartitionedTables (no DEFAULT)")

	expectedIndexes := []string{
		"aud_logs_pkey",
		"idx_aud_logs_entity",
		"idx_aud_logs_performed",
		"idx_aud_logs_principal",
		"idx_aud_logs_operation",
		"idx_aud_logs_application_id",
		"idx_aud_logs_client_id",
		"idx_aud_logs_entity_id_performed",
		"idx_aud_logs_principal_performed",
		"fng_trace_log_pkey",
		"idx_fng_trace_log_function_at",
		"idx_fng_trace_log_function_reference",
		"idx_fng_trace_log_function_correlation",
		"idx_fng_trace_log_function_invocation",
		"idx_fng_trace_log_function_context",
		"idx_fng_trace_log_created_at",
		"idx_fng_trace_log_function_created_at",
		"ing_trace_log_pkey",
		"idx_ing_trace_log_ingestion_at",
		"idx_ing_trace_log_ingestion_capture",
		"idx_ing_trace_log_created_at",
	}
	for _, idx := range expectedIndexes {
		var n int
		require.NoError(t, p.QueryRow(ctx,
			`SELECT count(*) FROM pg_indexes WHERE schemaname = current_schema() AND indexname = $1`, idx).Scan(&n))
		assert.Equal(t, 1, n, "canonical parent index %s must exist", idx)
	}

	// Second boot is an idempotent no-op and preserves all rows.
	require.NoError(t, migrate.Run(ctx, p))
	var audCount int
	require.NoError(t, p.QueryRow(ctx, `SELECT count(*) FROM aud_logs`).Scan(&audCount))
	assert.Equal(t, 2, audCount)
}

// Another running instance may be writing when 204 copies a table. Its row
// must be in the new table, not dropped with the old one.
func TestMigration204_KeepsAWriteInProgress(t *testing.T) {
	ctx := context.Background()
	p := emptyDB(t, "mig204_inflight")
	require.NoError(t, migrate.UpTo(ctx, p, 203))

	tx, err := p.Begin(ctx)
	require.NoError(t, err)
	defer func() { _ = tx.Rollback(ctx) }()
	_, err = tx.Exec(ctx, `INSERT INTO aud_logs (id, entity_type, entity_id, operation, performed_at) VALUES ('aud_inflight', 'T', '1', 'op', NOW())`)
	require.NoError(t, err)

	done := make(chan error, 1)
	go func() { done <- migrate.UpTo(ctx, p, 204) }()
	require.Eventually(t, func() bool {
		var waiting bool
		err := p.QueryRow(ctx, `SELECT EXISTS (SELECT 1 FROM pg_locks l JOIN pg_class c ON c.oid = l.relation
			WHERE NOT l.granted AND c.relname = 'aud_logs')`).Scan(&waiting)
		return err == nil && waiting
	}, 4*time.Second, 10*time.Millisecond, "the migration waits for the open transaction")
	require.NoError(t, tx.Commit(ctx))
	require.NoError(t, <-done)

	var n int
	require.NoError(t, p.QueryRow(ctx, `SELECT count(*) FROM aud_logs WHERE id = 'aud_inflight'`).Scan(&n))
	assert.Equal(t, 1, n)
}
