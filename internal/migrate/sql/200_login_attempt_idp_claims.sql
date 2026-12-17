-- +goose Up
-- The identity claims the upstream IdP returned (email, preferred_username,
-- upn, oid, tid, name, email_verified) for an SSO login rejected after its
-- id_token was verified, so the Login Attempt Details drawer shows what the
-- IdP sent without access to the IdP's own sign-in logs. Identity claims
-- only: no roles, groups or tokens. NULL for every other attempt. A cohesive
-- display-only document, never filtered on: JSONB, no index.
--
-- Lock/duration: iam_login_attempts is RANGE-partitioned by quarter
-- (migration 049). ADD COLUMN of a nullable column with no default is a
-- catalog-only change (no rewrite, no scan) that propagates to every
-- partition; its brief ACCESS EXCLUSIVE lock is bounded by lock_timeout.

SET LOCAL lock_timeout = '5s';

ALTER TABLE iam_login_attempts
    ADD COLUMN IF NOT EXISTS idp_claims JSONB;

-- +goose Down
ALTER TABLE iam_login_attempts
    DROP COLUMN IF EXISTS idp_claims;
