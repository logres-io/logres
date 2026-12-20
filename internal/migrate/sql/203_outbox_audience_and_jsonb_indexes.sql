-- +goose Up
-- 1. Preserve addressed event audience (audience_application_code) across the
--    pluggable message store's transactional control-plane outbox (SEC-16).
ALTER TABLE msg_platform_event_outbox
    ADD COLUMN IF NOT EXISTS audience_application_code VARCHAR(100);

-- 2. Partial expression indexes for OAuth OIDC artifact lookups by tokenHash,
--    accountId, and principalId (G-21). Composite (type, expr) with IS NOT NULL
--    predicates satisfies both literal and parameterized `type = $1` queries
--    under custom and generic PostgreSQL plans while excluding unrelated rows.
CREATE INDEX IF NOT EXISTS idx_oauth_oidc_payloads_type_token_hash
    ON oauth_oidc_payloads (type, (payload->>'tokenHash'))
    WHERE (payload->>'tokenHash') IS NOT NULL;

CREATE INDEX IF NOT EXISTS idx_oauth_oidc_payloads_type_account_id
    ON oauth_oidc_payloads (type, (payload->>'accountId'))
    WHERE (payload->>'accountId') IS NOT NULL;

CREATE INDEX IF NOT EXISTS idx_oauth_oidc_payloads_type_principal_id
    ON oauth_oidc_payloads (type, (payload->>'principalId'))
    WHERE (payload->>'principalId') IS NOT NULL;

-- 3. Expression indexes for ingestion kind filtering (`source->>'kind'` and
--    custom `source->>'type'`) in Repository.List (G-21).
CREATE INDEX IF NOT EXISTS idx_ing_ingestions_source_kind
    ON ing_ingestions ((source->>'kind'));

CREATE INDEX IF NOT EXISTS idx_ing_ingestions_source_custom_type
    ON ing_ingestions ((source->>'type'))
    WHERE (source->>'kind') = 'custom';

-- +goose Down
DROP INDEX IF EXISTS idx_ing_ingestions_source_custom_type;
DROP INDEX IF EXISTS idx_ing_ingestions_source_kind;
DROP INDEX IF EXISTS idx_oauth_oidc_payloads_type_principal_id;
DROP INDEX IF EXISTS idx_oauth_oidc_payloads_type_account_id;
DROP INDEX IF EXISTS idx_oauth_oidc_payloads_type_token_hash;
ALTER TABLE msg_platform_event_outbox
    DROP COLUMN IF EXISTS audience_application_code;
