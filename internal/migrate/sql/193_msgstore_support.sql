-- +goose Up
-- Support tables for the pluggable message store (docs/message-store-design.md).
--
-- 1. msg_platform_event_outbox: tiny unpartitioned transactional outbox used by
--    platformsink.Sink when FC_MSG_STORE != postgres. Admin/control-plane use
--    cases insert their domain event inside the same Postgres UnitOfWork
--    transaction as aggregate mutations and aud_logs; outboxrelay drains rows
--    into msgstore.EventStore.Ingest (idempotent by deduplication_id) and
--    deletes them.
-- 2. msg_store_cursors: stores the latest durably projected WAL LSN per store
--    name, updated inside the same Postgres transaction as pgsink.Apply so
--    projection crash recovery resumes cleanly without lost rows or drift.

CREATE TABLE IF NOT EXISTS msg_platform_event_outbox (
    id              VARCHAR(13) PRIMARY KEY,
    spec_version    VARCHAR(20) NOT NULL DEFAULT '1.0',
    type            VARCHAR(200) NOT NULL,
    source          VARCHAR(200) NOT NULL,
    subject         VARCHAR(500),
    time            TIMESTAMPTZ NOT NULL,
    data            TEXT NOT NULL,
    context_data    JSONB,
    deduplication_id VARCHAR(200) NOT NULL,
    client_id       VARCHAR(17),
    message_group   VARCHAR(200),
    correlation_id  VARCHAR(100),
    causation_id    VARCHAR(100),
    created_at      TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_msg_platform_event_outbox_created
    ON msg_platform_event_outbox (created_at, id);

CREATE TABLE IF NOT EXISTS msg_store_cursors (
    name          VARCHAR(64) PRIMARY KEY,
    projected_lsn BIGINT      NOT NULL DEFAULT 0,
    updated_at    TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

-- +goose Down
DROP TABLE IF EXISTS msg_store_cursors;
DROP TABLE IF EXISTS msg_platform_event_outbox;
