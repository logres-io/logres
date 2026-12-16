-- +goose Up
-- Record which OAuth client and callback URL initiated a login attempt so
-- operators can distinguish direct Platform Console logins from downstream
-- application OAuth/OIDC sign-ins (and tell multiple apps apart when a user
-- signs in within seconds of another attempt).
--
-- iam_login_attempts is RANGE-partitioned by quarter (migration 049); adding
-- nullable columns propagates automatically to all existing and future
-- partitions. The partial index only covers rows with an OAuth client.

ALTER TABLE iam_login_attempts
    ADD COLUMN IF NOT EXISTS oauth_client_id VARCHAR(255),
    ADD COLUMN IF NOT EXISTS redirect_uri VARCHAR(1024);

CREATE INDEX IF NOT EXISTS idx_iam_login_attempts_oauth_client_at
    ON iam_login_attempts (oauth_client_id, attempted_at DESC)
    WHERE oauth_client_id IS NOT NULL;

-- +goose Down
DROP INDEX IF EXISTS idx_iam_login_attempts_oauth_client_at;
ALTER TABLE iam_login_attempts
    DROP COLUMN IF EXISTS redirect_uri,
    DROP COLUMN IF EXISTS oauth_client_id;
