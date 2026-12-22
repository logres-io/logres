-- +goose Up
-- Jobs waiting behind a pause no longer cost the scheduler's claim anything
-- (internal/platform/scheduler/parker.go). The claim walks the PENDING jobs in
-- index order and filters out the held ones, so a large held backlog was read
-- again by every claim. The scheduler now marks such jobs parked, and the index
-- keeps parked and unparked apart. parked says nothing about whether a job may
-- be delivered: the claim still filters by what is held now. The job stays
-- PENDING.
--
-- Cost. The column has a constant default, so no row is rewritten. The index is
-- idx_dispatch_jobs_status_group with parked as its second column, built beside
-- the old one, which is then dropped and its name taken over: built on every
-- partition under one lock on the parent. Seconds on a small database. On a
-- large one, add the column, then build the index online first under the name
-- idx_dispatch_jobs_status_parked_group (ON ONLY the parent, CONCURRENTLY per
-- partition, ATTACH: see docs/large-table-schema-changes.md); the statements
-- below are then no-ops.
--
-- A scheduler of the previous release running during the deploy still works: its
-- claim reads the PENDING range of the new index and sorts it.
SET LOCAL lock_timeout = '5s';

ALTER TABLE msg_dispatch_jobs ADD COLUMN IF NOT EXISTS parked BOOLEAN NOT NULL DEFAULT FALSE;

CREATE INDEX IF NOT EXISTS idx_dispatch_jobs_status_parked_group
    ON msg_dispatch_jobs (status, parked, message_group, sequence, created_at, id);

-- As in migration 184: an unfinished online build must not cost the old index.
-- +goose StatementBegin
DO $$
DECLARE
    is_valid boolean;
BEGIN
    SELECT ix.indisvalid INTO is_valid
      FROM pg_index ix
      JOIN pg_class c ON c.oid = ix.indexrelid
     WHERE c.relname = 'idx_dispatch_jobs_status_parked_group'
       AND c.relnamespace = current_schema()::regnamespace;
    IF NOT COALESCE(is_valid, false) THEN
        RAISE EXCEPTION 'migration 206: replacement index idx_dispatch_jobs_status_parked_group is missing or invalid; complete or drop the online pre-build before rerunning';
    END IF;
END $$;
-- +goose StatementEnd

DROP INDEX IF EXISTS idx_dispatch_jobs_status_group;
ALTER INDEX idx_dispatch_jobs_status_parked_group RENAME TO idx_dispatch_jobs_status_group;

-- What the parked jobs wait for: a row per combination, written with the first
-- job parked for it and deleted once its jobs are released. '' = none.
CREATE TABLE IF NOT EXISTS msg_parked_targets (
    subscription_id  VARCHAR(17) NOT NULL DEFAULT '',
    connection_id    VARCHAR(17) NOT NULL DEFAULT '',
    dispatch_pool_id VARCHAR(17) NOT NULL DEFAULT '',
    PRIMARY KEY (subscription_id, connection_id, dispatch_pool_id)
);

-- +goose Down
SET LOCAL lock_timeout = '5s';

DROP TABLE IF EXISTS msg_parked_targets;
CREATE INDEX IF NOT EXISTS idx_dispatch_jobs_status_group_old
    ON msg_dispatch_jobs (status, message_group, sequence, created_at, id);
DROP INDEX IF EXISTS idx_dispatch_jobs_status_group;
ALTER INDEX idx_dispatch_jobs_status_group_old RENAME TO idx_dispatch_jobs_status_group;
ALTER TABLE msg_dispatch_jobs DROP COLUMN IF EXISTS parked;
