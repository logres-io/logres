// Package outboxsql is the outbox for consumer apps running against
// database/sql, for both Postgres (any driver: lib/pq, pgx/stdlib, etc.)
// and MySQL (go-sql-driver/mysql). [InitSchema] (and the
// [CreateOutboxTableSQLPostgres] / [CreateOutboxTableSQLMySQL] constants it
// dispatches on) create the outbox_messages table an outbox processor then
// drains; [Writer] writes event, audit-log and dispatch-job rows into it
// inside the caller's transaction, the same rows outboxpgx writes.
package outboxsql

import (
	"context"
	"database/sql"
	"fmt"
)

// Dialect picks the placeholder style and dialect-specific SQL.
type Dialect int

const (
	// DialectPostgres uses $1, $2 placeholders and Postgres-flavoured DDL.
	DialectPostgres Dialect = iota
	// DialectMySQL uses ? placeholders and MySQL-flavoured DDL.
	DialectMySQL
)

// CreateOutboxTableSQLPostgres is the schema for Postgres. Mirrors
// the TypeScript SDK's migration so all SDKs converge on one shape.
const CreateOutboxTableSQLPostgres = `
CREATE TABLE IF NOT EXISTS outbox_messages (
    id VARCHAR(26) PRIMARY KEY,
    type VARCHAR(20) NOT NULL,
    message_group VARCHAR(255),
    payload TEXT NOT NULL,
    status SMALLINT NOT NULL DEFAULT 0,
    retry_count SMALLINT NOT NULL DEFAULT 0,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    error_message TEXT,
    client_id VARCHAR(26),
    payload_size INTEGER,
    headers JSONB
);
CREATE INDEX IF NOT EXISTS idx_outbox_messages_pending
    ON outbox_messages(status, message_group, created_at)
    WHERE status = 0;
CREATE INDEX IF NOT EXISTS idx_outbox_messages_stuck
    ON outbox_messages(status, created_at)
    WHERE status = 9;
CREATE INDEX IF NOT EXISTS idx_outbox_client_pending
    ON outbox_messages(client_id, status, created_at);
`

// CreatePendingAgeIndexSQLPostgres builds idx_outbox_messages_pending_age, the
// index the outbox poller needs on Postgres to claim the oldest pending rows
// first (without it the poller serves message groups in name order under a
// backlog). It is built CONCURRENTLY, so writes go on while it builds, and so
// it cannot run inside a transaction block: run it on its own, outside a
// transaction. On an existing table `logres outbox create-index` runs it. A
// failed or cancelled build leaves an INVALID index that IF NOT EXISTS then
// passes over: drop it (DROP INDEX CONCURRENTLY
// idx_outbox_messages_pending_age) and run it again.
//
// MySQL needs no such index: idx_outbox_messages_stuck (status, created_at)
// serves the oldest-first claim, as InnoDB appends the primary key id to it.
const CreatePendingAgeIndexSQLPostgres = `CREATE INDEX CONCURRENTLY IF NOT EXISTS idx_outbox_messages_pending_age
    ON outbox_messages (created_at, id) WHERE status = 0`

// CreateOutboxTableSQLMySQL is the schema for MySQL 8.0+. Includes
// SDK-specific columns and indexes matching the Java outbox-processor's
// expectations. Mirrors the TypeScript SDK migration.
const CreateOutboxTableSQLMySQL = `
CREATE TABLE IF NOT EXISTS outbox_messages (
    id VARCHAR(26) PRIMARY KEY,
    type VARCHAR(20) NOT NULL,
    message_group VARCHAR(255),
    payload LONGTEXT NOT NULL,
    status SMALLINT NOT NULL DEFAULT 0,
    retry_count SMALLINT NOT NULL DEFAULT 0,
    created_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
    updated_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
    error_message TEXT,
    client_id VARCHAR(26),
    payload_size BIGINT,
    headers JSON,
    INDEX idx_outbox_messages_pending (status, message_group, created_at),
    INDEX idx_outbox_messages_stuck (status, created_at),
    INDEX idx_outbox_client_pending (client_id, status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
`

// InitSchema creates the outbox_messages table for the given dialect.
// Idempotent. In production, run your real migration system instead.
//
// Postgres: a single Exec covers all statements (the driver handles
// the script); when it creates the table it also builds
// [CreatePendingAgeIndexSQLPostgres] (on the empty table, at once), and it
// leaves an existing table as it is (`logres outbox create-index` adds the
// index to one). MySQL: one statement, the CREATE TABLE with its indexes
// inline. For richer schemas, use a real migration tool.
func InitSchema(ctx context.Context, db *sql.DB, dialect Dialect) error {
	switch dialect {
	case DialectPostgres:
		var existed bool
		if err := db.QueryRowContext(ctx, `SELECT to_regclass('outbox_messages') IS NOT NULL`).Scan(&existed); err != nil {
			return err
		}
		if _, err := db.ExecContext(ctx, CreateOutboxTableSQLPostgres); err != nil {
			return err
		}
		if existed {
			return nil
		}
		_, err := db.ExecContext(ctx, CreatePendingAgeIndexSQLPostgres)
		return err
	case DialectMySQL:
		_, err := db.ExecContext(ctx, CreateOutboxTableSQLMySQL)
		return err
	}
	return fmt.Errorf("outboxsql: unknown dialect %d", dialect)
}
