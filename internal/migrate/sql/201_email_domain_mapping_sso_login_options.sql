-- +goose Up
-- Per-domain SSO login options (OIDC domains only):
--
-- match_requested_email (default TRUE): refuse an SSO login when the identity
-- the IdP returns (its email or preferred_username claim) differs from the
-- email requested for it, typed on the sign-in page or sent by an app as
-- login_hint. A domain whose people share browsers, or hold more than one
-- account in the same directory, can turn it off; the account is then still
-- resolved only from the verified id_token.
--
-- force_idp_login (default FALSE): send OIDC prompt=login so the IdP asks for
-- credentials even when the browser already has a session there.
--
-- Lock/duration: tnt_email_domain_mappings holds one row per mapped domain.
-- ADD COLUMN with a constant default is catalog-only (no rewrite) on
-- PostgreSQL 11+; lock_timeout bounds the brief ACCESS EXCLUSIVE lock.

SET LOCAL lock_timeout = '5s';

ALTER TABLE tnt_email_domain_mappings
    ADD COLUMN IF NOT EXISTS match_requested_email BOOLEAN NOT NULL DEFAULT TRUE,
    ADD COLUMN IF NOT EXISTS force_idp_login BOOLEAN NOT NULL DEFAULT FALSE;

-- +goose Down
ALTER TABLE tnt_email_domain_mappings
    DROP COLUMN IF EXISTS match_requested_email,
    DROP COLUMN IF EXISTS force_idp_login;
