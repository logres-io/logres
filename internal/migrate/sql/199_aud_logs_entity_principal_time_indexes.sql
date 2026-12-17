-- +goose NO TRANSACTION
-- +goose Up
-- Audit log lookups by entity id and by acting principal, newest first: the
-- audit page's Entity ID / Performed By filters and "involving this id"
-- search, and the user page's audit section. Both read
--   WHERE entity_id = $1 [OR principal_id = $1]
--   ORDER BY performed_at DESC, id DESC LIMIT n
-- The existing (entity_type, entity_id) index cannot serve entity_id alone,
-- and (principal_id) alone must read and sort every row of a busy principal.
--
-- Lock/duration (docs/large-table-schema-changes.md): aud_logs is a plain,
-- unpartitioned table; the indexes are built CONCURRENTLY, so writes are not
-- blocked while they build (it takes two table scans per index). No
-- transaction for that reason. A failed concurrent build leaves an INVALID
-- index: DROP INDEX CONCURRENTLY it and run the migration again.

CREATE INDEX CONCURRENTLY IF NOT EXISTS idx_aud_logs_entity_id_performed
    ON aud_logs (entity_id, performed_at, id);

CREATE INDEX CONCURRENTLY IF NOT EXISTS idx_aud_logs_principal_performed
    ON aud_logs (principal_id, performed_at, id);

-- +goose Down
DROP INDEX CONCURRENTLY IF EXISTS idx_aud_logs_principal_performed;
DROP INDEX CONCURRENTLY IF EXISTS idx_aud_logs_entity_id_performed;
