-- +goose Up
-- Records the email address the user typed on the sign-in screen before being
-- redirected to their federated OIDC identity provider. Used on callback to
-- verify the IdP returned the requested identity (preventing silent wrong-user
-- sign-ins when another account is already active in the browser).
ALTER TABLE oauth_oidc_login_states
    ADD COLUMN IF NOT EXISTS expected_email VARCHAR(320);
