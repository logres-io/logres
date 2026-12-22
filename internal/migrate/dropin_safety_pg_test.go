//go:build integration

package migrate_test

import (
	"context"
	"fmt"
	"testing"

	"github.com/jackc/pgx/v5/stdlib"

	"github.com/logres-io/logres/internal/migrate"
)

// Booting the schema runner against an already-migrated database must NOT re-run
// the destructive partition migrations (019/022, which DROP and recreate the
// messaging tables).
func TestDropInSafety(t *testing.T) {
	ctx := context.Background()
	pool := emptyDB(t, "dropin_safety")

	mustExec := func(sql string, args ...any) {
		t.Helper()
		if _, err := pool.Exec(ctx, sql, args...); err != nil {
			t.Fatalf("exec %q: %v", sql, err)
		}
	}
	sentinelCount := func() int {
		t.Helper()
		var n int
		if err := pool.QueryRow(ctx, `SELECT count(*) FROM msg_events WHERE id = 'SENTINEL'`).Scan(&n); err != nil {
			t.Fatalf("count sentinel: %v", err)
		}
		return n
	}

	// Fresh migrate → full schema + goose ledger. Then drop a sentinel into a
	// table migration 019 would DROP CASCADE if it ever re-ran.
	if err := migrate.Run(ctx, pool); err != nil {
		t.Fatalf("initial migrate: %v", err)
	}
	mustExec(`INSERT INTO msg_events (id, type, source, time) VALUES ('SENTINEL','test','test',NOW())`)
	if sentinelCount() != 1 {
		t.Fatal("sentinel not inserted")
	}

	// ── Scenario A: a DB migrated by the previous platform — populated schema
	//    + its _schema_migrations tracker, but no goose ledger. ─────────────
	mustExec(`DROP TABLE goose_db_version`)
	mustExec(`CREATE TABLE _schema_migrations (
		migration_id VARCHAR(100) PRIMARY KEY,
		applied_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
		duration_ms INTEGER, checksum TEXT)`)
	// The previous platform had applied everything this binary ships (the
	// database is fully migrated), so its tracker lists every shipped version.
	shipped, err := migrate.ShippedVersions()
	if err != nil {
		t.Fatalf("shipped versions: %v", err)
	}
	for _, v := range shipped {
		mustExec(`INSERT INTO _schema_migrations (migration_id) VALUES ($1)`,
			fmt.Sprintf("%03d_rust_migration", v))
	}

	if err := migrate.Run(ctx, pool); err != nil {
		t.Fatalf("scenario A re-migrate: %v", err)
	}
	if got := sentinelCount(); got != 1 {
		t.Fatalf("scenario A: msg_events was recreated — DATA LOSS (sentinel count=%d)", got)
	}
	var v19, hasLegacyTracker int
	if err := pool.QueryRow(ctx, `SELECT count(*) FROM goose_db_version WHERE version_id = 19 AND is_applied`).Scan(&v19); err != nil {
		t.Fatalf("check goose v19: %v", err)
	}
	if v19 != 1 {
		t.Fatalf("scenario A: goose version 19 not seeded as applied (got %d)", v19)
	}
	if err := pool.QueryRow(ctx, `SELECT count(*) FROM information_schema.tables WHERE table_name='_schema_migrations'`).Scan(&hasLegacyTracker); err != nil {
		t.Fatalf("check _schema_migrations: %v", err)
	}
	if hasLegacyTracker != 1 {
		t.Fatal("scenario A: _schema_migrations was dropped (must be preserved for legacy rollback)")
	}
	t.Log("scenario A (legacy _schema_migrations): sentinel survived, goose seeded, legacy tracker preserved")

	// ── Scenario B: populated schema, NO tracker, NO goose ledger. The
	//    tnt_clients fallback must baseline so nothing re-runs. ─────────────
	mustExec(`DROP TABLE _schema_migrations`)
	mustExec(`DROP TABLE goose_db_version`)
	if err := migrate.Run(ctx, pool); err != nil {
		t.Fatalf("scenario B re-migrate: %v", err)
	}
	if got := sentinelCount(); got != 1 {
		t.Fatalf("scenario B: msg_events was recreated — DATA LOSS (sentinel count=%d)", got)
	}
	t.Log("scenario B (no tracker, populated schema): sentinel survived via tnt_clients baseline")

	// ── Scenario C: goose already tracks the database, and another
	//    implementation's tracker has advanced past goose's ledger. The legacy
	//    tracker must not add rows: goose's ledger is the only truth. ───────
	if err := migrate.Run(ctx, pool); err != nil {
		t.Fatalf("scenario C re-migrate: %v", err)
	}
	mustExec(`DELETE FROM goose_db_version WHERE version_id > 30`)
	mustExec(`CREATE TABLE _schema_migrations (
		migration_id VARCHAR(100) PRIMARY KEY,
		applied_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
		duration_ms INTEGER, checksum TEXT)`)
	for v := 1; v <= 61; v++ {
		mustExec(`INSERT INTO _schema_migrations (migration_id) VALUES ($1)`,
			fmt.Sprintf("%03d_other_implementation", v))
	}
	db := stdlib.OpenDBFromPool(pool)
	defer db.Close()
	if err := migrate.Bootstrap(ctx, db); err != nil {
		t.Fatalf("scenario C bootstrap: %v", err)
	}
	var late int
	if err := pool.QueryRow(ctx, `SELECT count(*) FROM goose_db_version WHERE version_id > 30`).Scan(&late); err != nil {
		t.Fatalf("scenario C count: %v", err)
	}
	if late != 0 {
		t.Fatalf("scenario C: the legacy tracker seeded %d goose rows beyond goose's own ledger", late)
	}
	t.Log("scenario C (goose ledger present, legacy tracker ahead): nothing seeded")
}
