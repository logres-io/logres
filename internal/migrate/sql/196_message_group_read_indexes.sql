-- +goose Up
-- Partial composite message_group indexes on the two messaging read projections,
-- supporting both exact equality (`message_group = $1` / `= ANY($1)`) and
-- prefix range scans (`message_group ~>=~ $1 AND message_group ~<~ $2`, used
-- for trailing-* prefix filters) in created_at DESC order across any database
-- collation (varchar_pattern_ops).
--
--   * msg_events_read (append-only, previously unindexed on message_group):
--     adds a partial composite index (WHERE message_group IS NOT NULL) so
--     ungrouped events cost nothing.
--   * msg_dispatch_jobs_read (rewritten on every status transition — follows
--     migration 086's "SWAP, never add" rule): replaces the single-column
--     non-partial idx_msg_dispatch_jobs_read_message_group with a partial
--     composite (message_group varchar_pattern_ops, created_at DESC) WHERE
--     message_group IS NOT NULL.
--
-- Both tables are RANGE-partitioned by created_at: CREATE INDEX on the parent
-- builds every partition under an ACCESS EXCLUSIVE lock. Fine for a small or
-- fresh database; on a populated production database, build them online first
-- with scripts/ops/196-message-group-read-indexes-online.sql so IF NOT EXISTS
-- below is a no-op and only the DROP runs.

CREATE INDEX IF NOT EXISTS idx_msg_events_read_message_group_created
    ON msg_events_read (message_group varchar_pattern_ops, created_at DESC)
    WHERE message_group IS NOT NULL;

CREATE INDEX IF NOT EXISTS idx_msg_dispatch_jobs_read_message_group_created
    ON msg_dispatch_jobs_read (message_group varchar_pattern_ops, created_at DESC)
    WHERE message_group IS NOT NULL;
DROP INDEX IF EXISTS idx_msg_dispatch_jobs_read_message_group;

-- +goose Down
CREATE INDEX IF NOT EXISTS idx_msg_dispatch_jobs_read_message_group
    ON msg_dispatch_jobs_read (message_group);
DROP INDEX IF EXISTS idx_msg_dispatch_jobs_read_message_group_created;
DROP INDEX IF EXISTS idx_msg_events_read_message_group_created;
