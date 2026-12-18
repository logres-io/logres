// Package outboxpgx implements the consumer-facing Sink for use cases
// running against pgx. It writes domain events, audit logs and dispatch jobs
// to the outbox_messages table; the fc-outbox-processor polls that table and
// forwards items to the FlowCatalyst platform API.
//
// The Sink satisfies usecasepgx.Sink, so any use case that uses
// usecasepgx.Commit / CommitDelete / CommitAll / EmitEvent will emit
// events through the outbox transparently.
package outboxpgx

import (
	"context"

	"github.com/jackc/pgx/v5/pgxpool"
)

// CreateOutboxTableSQL is the schema for the outbox_messages table.
// Matches the columns expected by the fc-outbox-processor (also used by
// the TypeScript and Laravel SDKs). Safe to run multiple times.
const CreateOutboxTableSQL = `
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

// CreatePendingAgeIndexSQL builds idx_outbox_messages_pending_age, the index the
// outbox poller needs to claim the oldest pending rows first (without it the
// poller serves message groups in name order under a backlog). It is built
// CONCURRENTLY, so writes go on while it builds, and so it cannot run inside a
// transaction block: run it on its own, outside a transaction (in a migration
// tool, in a migration that does not run in a transaction). On an existing
// table `logres outbox create-index` runs it. A failed or cancelled build
// leaves an INVALID index that IF NOT EXISTS then passes over: drop it
// (DROP INDEX CONCURRENTLY idx_outbox_messages_pending_age) and run it again.
const CreatePendingAgeIndexSQL = `CREATE INDEX CONCURRENTLY IF NOT EXISTS idx_outbox_messages_pending_age
    ON outbox_messages (created_at, id) WHERE status = 0`

// InitSchema creates the outbox_messages table and its indexes on the
// given pool. Idempotent — safe to call on every boot. In production,
// run your real migration system instead and skip this helper.
//
// When it creates the table it also builds [CreatePendingAgeIndexSQL] (on the
// empty table, at once). An existing table is left as it is: a build on a
// large table is an operator's decision (`logres outbox create-index`).
func InitSchema(ctx context.Context, pool *pgxpool.Pool) error {
	var existed bool
	if err := pool.QueryRow(ctx, `SELECT to_regclass('outbox_messages') IS NOT NULL`).Scan(&existed); err != nil {
		return err
	}
	if _, err := pool.Exec(ctx, CreateOutboxTableSQL); err != nil {
		return err
	}
	if existed {
		return nil
	}
	_, err := pool.Exec(ctx, CreatePendingAgeIndexSQL)
	return err
}
