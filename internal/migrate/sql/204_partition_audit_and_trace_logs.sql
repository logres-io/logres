-- +goose Up
-- Range-partition aud_logs by year on performed_at, and fng_trace_log +
-- ing_trace_log by month on created_at.
--
-- Why:
--   - aud_logs is an append-only compliance audit trail retained for at least
--     7 years (never auto-deleted by default). Yearly RANGE partitions
--     (aud_logs_YYYY + aud_logs_default) keep recent time-bounded queries and
--     B-tree index maintenance fast while allowing cold archival or >=7-year
--     partition drops without row-level DELETE WAL bloat.
--   - fng_trace_log and ing_trace_log are high-volume operational trace tables
--     kept for 3 months (90 days) by default via stream.PartitionManager.
--     Monthly RANGE partitions (<table_name>_YYYY_MM, matching the messaging
--     tables in stream.PartitionedTables) allow expired months to drop in O(1)
--     DDL without vacuum pressure.
--
-- All three tables may already hold data in existing deployments, so each uses
-- an idempotent rebuild-and-swap (guarded by pg_partitioned_table): build the
-- partitioned replacement, create partitions covering every existing row plus
-- the forward horizon, copy all rows, drop the old table, and rename the PK
-- constraint and indexes back to their canonical names.
--
-- Each table is locked against writes before its rows are read, so a row
-- another running instance writes during the copy waits for the new table
-- instead of being dropped with the old one. Reads continue until the swap.
-- lock_timeout makes a busy table fail the migration (to be run again) rather
-- than queue every other session behind it.

-- +goose StatementBegin
DO $migration204$
DECLARE
    already_partitioned BOOLEAN;
    min_ts              TIMESTAMPTZ;
    max_ts              TIMESTAMPTZ;
    upper_bound         TIMESTAMPTZ;
    p_start             TIMESTAMPTZ;
    partition_name      TEXT;
BEGIN
    SET LOCAL lock_timeout = '5s';

    -- =========================================================================
    -- 1. aud_logs — yearly RANGE partitions on performed_at (+ DEFAULT)
    -- =========================================================================
    SELECT EXISTS (
        SELECT 1
        FROM pg_partitioned_table pt
        JOIN pg_class c ON c.oid = pt.partrelid
        WHERE c.relname = 'aud_logs'
          AND c.relnamespace = current_schema()::regnamespace
    ) INTO already_partitioned;

    IF NOT already_partitioned THEN
        LOCK TABLE aud_logs IN SHARE ROW EXCLUSIVE MODE;

        CREATE TABLE aud_logs_new (
            id             VARCHAR(17)  NOT NULL,
            entity_type    VARCHAR(100) NOT NULL,
            entity_id      VARCHAR(100) NOT NULL,
            operation      VARCHAR(100) NOT NULL,
            operation_json JSONB,
            principal_id   VARCHAR(100),
            performed_at   TIMESTAMPTZ  NOT NULL DEFAULT NOW(),
            application_id VARCHAR(17),
            client_id      VARCHAR(17),
            PRIMARY KEY (id, performed_at)
        ) PARTITION BY RANGE (performed_at);

        CREATE INDEX idx_aud_logs_np_entity
            ON aud_logs_new (entity_type, entity_id);
        CREATE INDEX idx_aud_logs_np_performed
            ON aud_logs_new (performed_at);
        CREATE INDEX idx_aud_logs_np_principal
            ON aud_logs_new (principal_id);
        CREATE INDEX idx_aud_logs_np_operation
            ON aud_logs_new (operation);
        CREATE INDEX idx_aud_logs_np_application_id
            ON aud_logs_new (application_id);
        CREATE INDEX idx_aud_logs_np_client_id
            ON aud_logs_new (client_id);
        CREATE INDEX idx_aud_logs_np_entity_id_performed
            ON aud_logs_new (entity_id, performed_at, id);
        CREATE INDEX idx_aud_logs_np_principal_performed
            ON aud_logs_new (principal_id, performed_at, id);

        SELECT LEAST(
                   date_trunc('year', COALESCE(MIN(performed_at), NOW())),
                   date_trunc('year', NOW())
               ),
               GREATEST(
                   date_trunc('year', COALESCE(MAX(performed_at), NOW())) + INTERVAL '1 year',
                   date_trunc('year', NOW()) + INTERVAL '2 years'
               )
          INTO min_ts, upper_bound
          FROM aud_logs;

        p_start := min_ts;
        WHILE p_start < upper_bound LOOP
            partition_name := 'aud_logs_' || to_char(p_start, 'YYYY');
            EXECUTE format(
                'CREATE TABLE IF NOT EXISTS %I PARTITION OF aud_logs_new FOR VALUES FROM (%L) TO (%L)',
                partition_name, p_start, p_start + INTERVAL '1 year'
            );
            p_start := p_start + INTERVAL '1 year';
        END LOOP;

        CREATE TABLE IF NOT EXISTS aud_logs_default
            PARTITION OF aud_logs_new DEFAULT;

        INSERT INTO aud_logs_new
            (id, entity_type, entity_id, operation, operation_json,
             principal_id, performed_at, application_id, client_id)
        SELECT id, entity_type, entity_id, operation, operation_json,
               principal_id, performed_at, application_id, client_id
          FROM aud_logs;

        ALTER TABLE aud_logs RENAME TO aud_logs_old;
        ALTER TABLE aud_logs_new RENAME TO aud_logs;
        DROP TABLE aud_logs_old;

        ALTER TABLE aud_logs RENAME CONSTRAINT aud_logs_new_pkey TO aud_logs_pkey;
        ALTER INDEX idx_aud_logs_np_entity RENAME TO idx_aud_logs_entity;
        ALTER INDEX idx_aud_logs_np_performed RENAME TO idx_aud_logs_performed;
        ALTER INDEX idx_aud_logs_np_principal RENAME TO idx_aud_logs_principal;
        ALTER INDEX idx_aud_logs_np_operation RENAME TO idx_aud_logs_operation;
        ALTER INDEX idx_aud_logs_np_application_id RENAME TO idx_aud_logs_application_id;
        ALTER INDEX idx_aud_logs_np_client_id RENAME TO idx_aud_logs_client_id;
        ALTER INDEX idx_aud_logs_np_entity_id_performed RENAME TO idx_aud_logs_entity_id_performed;
        ALTER INDEX idx_aud_logs_np_principal_performed RENAME TO idx_aud_logs_principal_performed;
    END IF;

    -- =========================================================================
    -- 2. fng_trace_log — monthly RANGE partitions on created_at
    -- =========================================================================
    SELECT EXISTS (
        SELECT 1
        FROM pg_partitioned_table pt
        JOIN pg_class c ON c.oid = pt.partrelid
        WHERE c.relname = 'fng_trace_log'
          AND c.relnamespace = current_schema()::regnamespace
    ) INTO already_partitioned;

    IF NOT already_partitioned THEN
        LOCK TABLE fng_trace_log IN SHARE ROW EXCLUSIVE MODE;

        CREATE TABLE fng_trace_log_new (
            id             TEXT           NOT NULL,
            function_id    TEXT           NOT NULL,
            version        INTEGER        NOT NULL,
            invocation_id  TEXT           NOT NULL,
            correlation_id TEXT,
            reference      TEXT,
            context        TEXT           NOT NULL,
            kind           TEXT           NOT NULL,
            level          TEXT           NOT NULL,
            message        TEXT           NOT NULL,
            data           JSONB,
            at             TIMESTAMPTZ(6) NOT NULL,
            runner_id      TEXT,
            created_at     TIMESTAMPTZ    NOT NULL,
            PRIMARY KEY (id, created_at)
        ) PARTITION BY RANGE (created_at);

        CREATE INDEX idx_fng_trace_log_np_function_at
            ON fng_trace_log_new (function_id, at DESC, id DESC);
        CREATE INDEX idx_fng_trace_log_np_function_reference
            ON fng_trace_log_new (function_id, reference, at DESC) WHERE reference IS NOT NULL;
        CREATE INDEX idx_fng_trace_log_np_function_correlation
            ON fng_trace_log_new (function_id, correlation_id, at DESC) WHERE correlation_id IS NOT NULL;
        CREATE INDEX idx_fng_trace_log_np_function_invocation
            ON fng_trace_log_new (function_id, invocation_id);
        CREATE INDEX idx_fng_trace_log_np_function_context
            ON fng_trace_log_new (function_id, context, at DESC);
        CREATE INDEX idx_fng_trace_log_np_created_at
            ON fng_trace_log_new (created_at);
        CREATE INDEX idx_fng_trace_log_np_function_created_at
            ON fng_trace_log_new (function_id, created_at);

        SELECT LEAST(
                   date_trunc('month', COALESCE(MIN(created_at), NOW())),
                   date_trunc('month', NOW()) - INTERVAL '3 months'
               ),
               GREATEST(
                   date_trunc('month', COALESCE(MAX(created_at), NOW())) + INTERVAL '1 month',
                   date_trunc('month', NOW()) + INTERVAL '4 months'
               )
          INTO min_ts, max_ts
          FROM fng_trace_log;

        p_start := min_ts;
        WHILE p_start < max_ts LOOP
            partition_name := 'fng_trace_log_' || to_char(p_start, 'YYYY_MM');
            EXECUTE format(
                'CREATE TABLE IF NOT EXISTS %I PARTITION OF fng_trace_log_new FOR VALUES FROM (%L) TO (%L)',
                partition_name, p_start, p_start + INTERVAL '1 month'
            );
            p_start := p_start + INTERVAL '1 month';
        END LOOP;

        INSERT INTO fng_trace_log_new
            (id, function_id, version, invocation_id, correlation_id, reference,
             context, kind, level, message, data, at, runner_id, created_at)
        SELECT id, function_id, version, invocation_id, correlation_id, reference,
               context, kind, level, message, data, at, runner_id, created_at
          FROM fng_trace_log;

        ALTER TABLE fng_trace_log RENAME TO fng_trace_log_old;
        ALTER TABLE fng_trace_log_new RENAME TO fng_trace_log;
        DROP TABLE fng_trace_log_old;

        ALTER TABLE fng_trace_log RENAME CONSTRAINT fng_trace_log_new_pkey TO fng_trace_log_pkey;
        ALTER INDEX idx_fng_trace_log_np_function_at RENAME TO idx_fng_trace_log_function_at;
        ALTER INDEX idx_fng_trace_log_np_function_reference RENAME TO idx_fng_trace_log_function_reference;
        ALTER INDEX idx_fng_trace_log_np_function_correlation RENAME TO idx_fng_trace_log_function_correlation;
        ALTER INDEX idx_fng_trace_log_np_function_invocation RENAME TO idx_fng_trace_log_function_invocation;
        ALTER INDEX idx_fng_trace_log_np_function_context RENAME TO idx_fng_trace_log_function_context;
        ALTER INDEX idx_fng_trace_log_np_created_at RENAME TO idx_fng_trace_log_created_at;
        ALTER INDEX idx_fng_trace_log_np_function_created_at RENAME TO idx_fng_trace_log_function_created_at;
    END IF;

    -- =========================================================================
    -- 3. ing_trace_log — monthly RANGE partitions on created_at
    -- =========================================================================
    SELECT EXISTS (
        SELECT 1
        FROM pg_partitioned_table pt
        JOIN pg_class c ON c.oid = pt.partrelid
        WHERE c.relname = 'ing_trace_log'
          AND c.relnamespace = current_schema()::regnamespace
    ) INTO already_partitioned;

    IF NOT already_partitioned THEN
        LOCK TABLE ing_trace_log IN SHARE ROW EXCLUSIVE MODE;

        CREATE TABLE ing_trace_log_new (
            id           TEXT           NOT NULL,
            ingestion_id TEXT           NOT NULL,
            version      INTEGER        NOT NULL,
            window_id    TEXT           NOT NULL,
            capture_id   TEXT           NOT NULL,
            runtime_id   TEXT           NOT NULL,
            kind         TEXT           NOT NULL,
            level        TEXT           NOT NULL,
            message      TEXT           NOT NULL,
            data         JSONB,
            at           TIMESTAMPTZ(6) NOT NULL,
            created_at   TIMESTAMPTZ    NOT NULL,
            PRIMARY KEY (id, created_at)
        ) PARTITION BY RANGE (created_at);

        CREATE INDEX idx_ing_trace_log_np_ingestion_at
            ON ing_trace_log_new (ingestion_id, at DESC, id DESC);
        CREATE INDEX idx_ing_trace_log_np_ingestion_capture
            ON ing_trace_log_new (ingestion_id, capture_id);
        CREATE INDEX idx_ing_trace_log_np_created_at
            ON ing_trace_log_new (created_at);

        SELECT LEAST(
                   date_trunc('month', COALESCE(MIN(created_at), NOW())),
                   date_trunc('month', NOW()) - INTERVAL '3 months'
               ),
               GREATEST(
                   date_trunc('month', COALESCE(MAX(created_at), NOW())) + INTERVAL '1 month',
                   date_trunc('month', NOW()) + INTERVAL '4 months'
               )
          INTO min_ts, max_ts
          FROM ing_trace_log;

        p_start := min_ts;
        WHILE p_start < max_ts LOOP
            partition_name := 'ing_trace_log_' || to_char(p_start, 'YYYY_MM');
            EXECUTE format(
                'CREATE TABLE IF NOT EXISTS %I PARTITION OF ing_trace_log_new FOR VALUES FROM (%L) TO (%L)',
                partition_name, p_start, p_start + INTERVAL '1 month'
            );
            p_start := p_start + INTERVAL '1 month';
        END LOOP;

        INSERT INTO ing_trace_log_new
            (id, ingestion_id, version, window_id, capture_id, runtime_id,
             kind, level, message, data, at, created_at)
        SELECT id, ingestion_id, version, window_id, capture_id, runtime_id,
               kind, level, message, data, at, created_at
          FROM ing_trace_log;

        ALTER TABLE ing_trace_log RENAME TO ing_trace_log_old;
        ALTER TABLE ing_trace_log_new RENAME TO ing_trace_log;
        DROP TABLE ing_trace_log_old;

        ALTER TABLE ing_trace_log RENAME CONSTRAINT ing_trace_log_new_pkey TO ing_trace_log_pkey;
        ALTER INDEX idx_ing_trace_log_np_ingestion_at RENAME TO idx_ing_trace_log_ingestion_at;
        ALTER INDEX idx_ing_trace_log_np_ingestion_capture RENAME TO idx_ing_trace_log_ingestion_capture;
        ALTER INDEX idx_ing_trace_log_np_created_at RENAME TO idx_ing_trace_log_created_at;
    END IF;
END
$migration204$;
-- +goose StatementEnd
