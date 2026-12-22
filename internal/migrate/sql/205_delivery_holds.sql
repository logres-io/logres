-- +goose Up
-- When a subscription, connection or dispatch pool held its jobs (paused,
-- disabled, suspended or archived), so that the time a job waited behind one
-- does not count towards its subscription's maxAgeSeconds. A row per hold; the
-- jobs themselves are never touched.
CREATE TABLE IF NOT EXISTS msg_delivery_holds (
    id         BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    kind       VARCHAR(20) NOT NULL CHECK (kind IN ('SUBSCRIPTION', 'CONNECTION', 'POOL')),
    target_id  VARCHAR(17) NOT NULL,
    started_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    ended_at   TIMESTAMPTZ
);

-- One open hold per target.
CREATE UNIQUE INDEX IF NOT EXISTS uq_msg_delivery_holds_open
    ON msg_delivery_holds (kind, target_id) WHERE ended_at IS NULL;
CREATE INDEX IF NOT EXISTS idx_msg_delivery_holds_target
    ON msg_delivery_holds (kind, target_id, started_at);

-- What is held now counts from here: when it began was not recorded.
INSERT INTO msg_delivery_holds (kind, target_id)
SELECT 'SUBSCRIPTION', id FROM msg_subscriptions WHERE status <> 'ACTIVE'
UNION ALL
SELECT 'CONNECTION', id FROM msg_connections WHERE status <> 'ACTIVE'
UNION ALL
SELECT 'POOL', id FROM msg_dispatch_pools WHERE status <> 'ACTIVE'
ON CONFLICT DO NOTHING;

-- The default maximum age is 72 hours, and subscriptions on the old default of
-- 24 hours move to it. Jobs already made keep the expiry they were given.
ALTER TABLE msg_subscriptions ALTER COLUMN max_age_seconds SET DEFAULT 259200;
UPDATE msg_subscriptions SET max_age_seconds = 259200, updated_at = NOW() WHERE max_age_seconds = 86400;

-- +goose Down
ALTER TABLE msg_subscriptions ALTER COLUMN max_age_seconds SET DEFAULT 86400;
DROP TABLE IF EXISTS msg_delivery_holds;
