-- +goose Up
-- Record the email a user asked to sign in as when an SSO provider returns a
-- different identity (wrong account signed in at the IdP, or a mail alias that
-- differs from the UPN). `identifier` keeps the identity the IdP returned;
-- `requested_identifier` keeps what the user entered, so a mismatch failure
-- can be diagnosed from the audit row alone. NULL when they agree or no email
-- was requested.
--
-- Lock/duration: iam_login_attempts is RANGE-partitioned by quarter
-- (migration 049). ADD COLUMN of a nullable column with no default is a
-- catalog-only change (no table rewrite, no scan) that propagates to every
-- partition; it takes a brief ACCESS EXCLUSIVE lock, bounded by lock_timeout
-- so a long-running reader makes the migration fail fast instead of queueing
-- writers behind it. No index: the column is display-only.

SET LOCAL lock_timeout = '5s';

ALTER TABLE iam_login_attempts
    ADD COLUMN IF NOT EXISTS requested_identifier VARCHAR(320);

-- +goose Down
ALTER TABLE iam_login_attempts
    DROP COLUMN IF EXISTS requested_identifier;
