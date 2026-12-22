-- Migration 196 PRODUCTION ONLINE INDEX BUILD (optional, run BEFORE deploying 196).
--
-- 196_message_group_read_indexes.sql creates two partial composite indexes on the
-- partitioned read projections:
--   idx_msg_events_read_message_group_created        ON msg_events_read (message_group varchar_pattern_ops, created_at DESC) WHERE message_group IS NOT NULL
--   idx_msg_dispatch_jobs_read_message_group_created ON msg_dispatch_jobs_read (message_group varchar_pattern_ops, created_at DESC) WHERE message_group IS NOT NULL
--
-- CREATE INDEX on a partitioned parent builds every partition under one ACCESS
-- EXCLUSIVE lock (projection writes stall for the whole build). On a busy
-- production database, build them online first: parent index ON ONLY (invalid,
-- no build), each partition CONCURRENTLY, then ATTACH. Afterwards migration
-- 196's CREATE ... IF NOT EXISTS statements find the parent indexes and do
-- nothing; only its DROP of idx_msg_dispatch_jobs_read_message_group runs
-- (instant).
--
-- Run with psql (the \gexec statements must run outside a transaction):
--     psql "$DATABASE_URL" -v ON_ERROR_STOP=1 -f scripts/ops/196-message-group-read-indexes-online.sql
-- Re-runnable: a finished step is skipped. A failed CONCURRENTLY build leaves an
-- INVALID index on that partition; drop it (DROP INDEX CONCURRENTLY <name>) and
-- re-run. Migration 196 refuses to run while either parent index is INVALID.
--
-- A database that applied 196 before it had that check can be verified with
-- (both must be true; if one is not, run this script, which finishes it):
--     SELECT indexrelid::regclass, indisvalid FROM pg_index
--      WHERE indexrelid::regclass::text IN ('idx_msg_events_read_message_group_created',
--                                          'idx_msg_dispatch_jobs_read_message_group_created');

CREATE INDEX IF NOT EXISTS idx_msg_events_read_message_group_created
    ON ONLY msg_events_read (message_group varchar_pattern_ops, created_at DESC)
    WHERE message_group IS NOT NULL;

CREATE INDEX IF NOT EXISTS idx_msg_dispatch_jobs_read_message_group_created
    ON ONLY msg_dispatch_jobs_read (message_group varchar_pattern_ops, created_at DESC)
    WHERE message_group IS NOT NULL;

-- One concurrent build per partition for msg_events_read.
SELECT format(
        'CREATE INDEX CONCURRENTLY IF NOT EXISTS %I ON %I (message_group varchar_pattern_ops, created_at DESC) WHERE message_group IS NOT NULL',
        c.relname || '_message_group_created_idx',
        c.relname
       )
  FROM pg_inherits h
  JOIN pg_class c ON c.oid = h.inhrelid
 WHERE h.inhparent = 'msg_events_read'::regclass
 ORDER BY c.relname
\gexec

-- One concurrent build per partition for msg_dispatch_jobs_read.
SELECT format(
        'CREATE INDEX CONCURRENTLY IF NOT EXISTS %I ON %I (message_group varchar_pattern_ops, created_at DESC) WHERE message_group IS NOT NULL',
        c.relname || '_message_group_created_idx',
        c.relname
       )
  FROM pg_inherits h
  JOIN pg_class c ON c.oid = h.inhrelid
 WHERE h.inhparent = 'msg_dispatch_jobs_read'::regclass
 ORDER BY c.relname
\gexec

-- Attach each msg_events_read partition index to its parent index.
SELECT format(
        'ALTER INDEX idx_msg_events_read_message_group_created ATTACH PARTITION %I',
        c.relname || '_message_group_created_idx'
       )
  FROM pg_inherits h
  JOIN pg_class c ON c.oid = h.inhrelid
 WHERE h.inhparent = 'msg_events_read'::regclass
   AND NOT EXISTS (
        SELECT 1 FROM pg_inherits ih
         WHERE ih.inhrelid = (c.relname || '_message_group_created_idx')::regclass
           AND ih.inhparent = 'idx_msg_events_read_message_group_created'::regclass)
 ORDER BY c.relname
\gexec

-- Attach each msg_dispatch_jobs_read partition index to its parent index.
SELECT format(
        'ALTER INDEX idx_msg_dispatch_jobs_read_message_group_created ATTACH PARTITION %I',
        c.relname || '_message_group_created_idx'
       )
  FROM pg_inherits h
  JOIN pg_class c ON c.oid = h.inhrelid
 WHERE h.inhparent = 'msg_dispatch_jobs_read'::regclass
   AND NOT EXISTS (
        SELECT 1 FROM pg_inherits ih
         WHERE ih.inhrelid = (c.relname || '_message_group_created_idx')::regclass
           AND ih.inhparent = 'idx_msg_dispatch_jobs_read_message_group_created'::regclass)
 ORDER BY c.relname
\gexec

-- Verify every partition index is valid and attached.
SELECT c.relname AS partition_index, i.indisvalid AS valid, p.relname AS parent_index
  FROM pg_index i
  JOIN pg_class c ON c.oid = i.indexrelid
  LEFT JOIN pg_inherits ih ON ih.inhrelid = c.oid
  LEFT JOIN pg_class p ON p.oid = ih.inhparent
 WHERE i.indrelid IN (
        SELECT inhrelid FROM pg_inherits
         WHERE inhparent IN ('msg_events_read'::regclass, 'msg_dispatch_jobs_read'::regclass)
       )
   AND c.relname LIKE '%\_message\_group\_created\_idx'
 ORDER BY 1;
