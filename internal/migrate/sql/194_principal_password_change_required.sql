-- +goose Up
-- Forces a human USER principal to set a new password on their next sign-in
-- (e.g. after a platform user manager resets their password directly). Cleared
-- automatically when the user sets their own password via the sign-in flow,
-- their Profile page, or a self-service reset link.
ALTER TABLE iam_principals
    ADD COLUMN IF NOT EXISTS password_change_required BOOLEAN NOT NULL DEFAULT FALSE;
