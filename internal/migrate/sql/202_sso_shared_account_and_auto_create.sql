-- +goose Up
-- SSO sign-in controls (docs: concepts/federation):
--
-- iam_principals.shared_account: a user several people sign in as (a shared
-- mailbox / operator account). Every SSO sign-in to it asks the identity
-- provider for fresh credentials (prompt=login), so nobody passes through on
-- the previous person's session at the provider.
--
-- tnt_email_domain_mappings.auto_create_users: whether an SSO sign-in by a
-- person with no account creates one (just-in-time). FALSE for every existing
-- and new mapping (owner ruling 2026-12-17): a person must be created or
-- invited before they can sign in, unless an administrator turns it on for
-- the domain. Provider-direct portal sign-ins (inert portal identities) are
-- not affected.
--
-- oauth_oidc_login_states.prompt: the OIDC prompt sent to the provider, so
-- the callback knows whether a fresh sign-in was already asked for.
--
-- Lock/duration: each ADD COLUMN has a constant default or none, which is a
-- catalog-only change on PostgreSQL 11+ (no table rewrite, no scan);
-- lock_timeout bounds the brief ACCESS EXCLUSIVE lock on each table.

SET LOCAL lock_timeout = '5s';

ALTER TABLE iam_principals
    ADD COLUMN IF NOT EXISTS shared_account BOOLEAN NOT NULL DEFAULT FALSE;

ALTER TABLE tnt_email_domain_mappings
    ADD COLUMN IF NOT EXISTS auto_create_users BOOLEAN NOT NULL DEFAULT FALSE;

ALTER TABLE oauth_oidc_login_states
    ADD COLUMN IF NOT EXISTS prompt VARCHAR(32);

-- +goose Down
ALTER TABLE oauth_oidc_login_states DROP COLUMN IF EXISTS prompt;
ALTER TABLE tnt_email_domain_mappings DROP COLUMN IF EXISTS auto_create_users;
ALTER TABLE iam_principals DROP COLUMN IF EXISTS shared_account;
