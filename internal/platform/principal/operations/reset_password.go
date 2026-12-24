package operations

import (
	"context"
	"fmt"
	"strings"

	"github.com/jackc/pgx/v5"

	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/go-sdk/usecaseop"
	"github.com/logres-io/go-sdk/usecasepgx"
	"github.com/logres-io/logres/internal/ids"
	"github.com/logres-io/logres/internal/platform/auth/passwordhash"
	"github.com/logres-io/logres/internal/platform/auth/passwordpolicy"
	"github.com/logres-io/logres/internal/platform/principal"
	"github.com/logres-io/logres/internal/platform/shared/httperror"
)

type ResetPasswordCommand struct {
	ID          ids.PrincipalID `json:"id"`
	NewPassword string          `json:"newPassword"`
	// GeneratePassword generates a strong 32-char random password, stores its
	// hash, and stashes the plaintext for one-time disclosure on the response
	// (PopGeneratedPassword). Mutually exclusive with NewPassword.
	GeneratePassword bool `json:"generatePassword,omitempty"`
	// EnforcePasswordComplexity defaults to true when nil: the full
	// passwordpolicy runs (length bounds, common-password blocklist, not
	// derived from the user's email/name). When false the caller owns its own
	// password policy — SDK applications may set any password ≥ 2 chars
	// (owner decision to keep the API fully permissive for external apps).
	EnforcePasswordComplexity *bool `json:"enforcePasswordComplexity,omitempty"`
	// RequirePasswordChange marks the user as having to choose a new password
	// on their next sign-in. Always ignored (forced false) for synthetic test
	// users, which authenticate programmatically. Self-service resets leave
	// this false, clearing any prior requirement.
	RequirePasswordChange bool `json:"requirePasswordChange,omitempty"`
}

// ResetPassword hashes and sets a user principal's password and emits
// [UserPasswordReset].
//
// Authorize is intentionally Public: this op is invoked by TWO entry points
// with DIFFERENT gating — the admin controller (CanUpdatePrincipals +
// per-resource requireScopeByID, done in the handler) AND the UNAUTHENTICATED
// token-gated password-reset confirm flow (passwordreset/api, gated by a valid
// single-use reset token). Baking an admin check in here would break the
// self-service password-reset path, so authorization stays at each caller.
func ResetPassword(repo *principal.Repository) usecaseop.Operation[ResetPasswordCommand, UserPasswordReset] {
	return resetPassword(repo, repo)
}

// ResetPasswordClaiming is [ResetPassword] for a caller whose right to reset is
// a single-use token: claim runs first in the transaction that writes the
// password, and its error rolls everything back. Of several requests with the
// same token, only the one whose claim succeeds changes the password, and a
// refused password leaves the token usable.
func ResetPasswordClaiming(repo *principal.Repository, claim func(ctx context.Context, tx pgx.Tx) error) usecaseop.Operation[ResetPasswordCommand, UserPasswordReset] {
	return resetPassword(repo, claimingPersist{Repository: repo, claim: claim})
}

// claimingPersist runs claim before the principal's write, in its transaction.
type claimingPersist struct {
	*principal.Repository
	claim func(ctx context.Context, tx pgx.Tx) error
}

func (c claimingPersist) Persist(ctx context.Context, p *principal.Principal, tx *usecasepgx.DbTx) error {
	if err := c.claim(ctx, tx.Inner()); err != nil {
		return err
	}
	return c.Repository.Persist(ctx, p, tx)
}

func resetPassword(repo *principal.Repository, persist usecasepgx.Persist[principal.Principal]) usecaseop.Operation[ResetPasswordCommand, UserPasswordReset] {
	return usecaseop.Operation[ResetPasswordCommand, UserPasswordReset]{
		Name: "ResetPassword",
		Validate: func(_ context.Context, cmd ResetPasswordCommand) error {
			if strings.TrimSpace(string(cmd.ID)) == "" {
				return usecase.Validation("ID_REQUIRED", "id is required")
			}
			if cmd.GeneratePassword {
				if cmd.NewPassword != "" {
					return usecase.Validation("PASSWORD_CONFLICT", "cannot specify both newPassword and generatePassword")
				}
				return nil
			}
			// The relaxed (SDK) path checks only its minimal floor here; the strict
			// path's cheap length bounds run here too, with the identity-aware
			// checks in Execute once the principal's email/name are loaded.
			if cmd.EnforcePasswordComplexity != nil && !*cmd.EnforcePasswordComplexity {
				if len(cmd.NewPassword) < 2 {
					return usecase.Validation("PASSWORD_TOO_SHORT",
						"newPassword must be at least 2 characters")
				}
				if len(cmd.NewPassword) > 256 {
					return usecase.Validation("PASSWORD_TOO_LONG",
						"newPassword must be at most 256 characters")
				}
				return nil
			}
			if len(cmd.NewPassword) < passwordpolicy.MinLength {
				return usecase.Validation("PASSWORD_TOO_SHORT",
					fmt.Sprintf("newPassword must be at least %d characters", passwordpolicy.MinLength))
			}
			if len(cmd.NewPassword) > 256 {
				return usecase.Validation("PASSWORD_TOO_LONG",
					"newPassword must be at most 256 characters")
			}
			return nil
		},
		Authorize: usecaseop.Public[ResetPasswordCommand],
		Execute: func(ctx context.Context, cmd ResetPasswordCommand, ec usecase.ExecutionContext) (usecaseop.Plan[UserPasswordReset], error) {
			p, err := repo.FindByID(ctx, cmd.ID)
			if err != nil {
				return nil, usecase.Internal("REPO", "find_by_id failed", err)
			}
			if p == nil {
				return nil, httperror.NotFound("Principal", string(cmd.ID))
			}
			if p.Type != principal.TypeUser {
				return nil, usecase.Conflict("NOT_A_USER", "Password reset only applies to USER principals")
			}
			if p.ExternalIdentity != nil || (p.UserIdentity != nil && p.UserIdentity.Provider != nil && *p.UserIdentity.Provider == "OIDC") {
				return nil, usecase.BusinessRule("OIDC_USER", "Cannot reset password for OIDC-federated users")
			}
			passwordToHash := cmd.NewPassword
			if cmd.GeneratePassword {
				generated, gerr := GenerateStrongPassword()
				if gerr != nil {
					return nil, usecase.Internal("PASSWORD_GEN", "generate password failed", gerr)
				}
				passwordToHash = generated
			} else if cmd.EnforcePasswordComplexity == nil || *cmd.EnforcePasswordComplexity {
				// Strict path: full policy, now that the principal's identity is
				// known. The relaxed SDK path skips it (the caller owns its policy).
				email := ""
				if p.UserIdentity != nil {
					email = p.UserIdentity.Email
				}
				if v := passwordpolicy.Validate(passwordToHash, email, p.Name); v != nil {
					return nil, usecase.Validation(v.Code, v.Message)
				}
			}
			hash, err := passwordhash.Hash(passwordToHash)
			if err != nil {
				return nil, usecase.Internal("HASH", "password hash failed", err)
			}
			p.SetPasswordHash(hash)
			p.UserIdentity.PasswordChangeRequired = cmd.RequirePasswordChange && !p.Synthetic
			if cmd.GeneratePassword {
				stashGeneratedPassword(ec.ExecutionID, string(p.ID), passwordToHash)
			}
			// A reset must cut off whoever held the old credential, sessions included.
			p.InvalidateSessions = true

			event := UserPasswordReset{
				Metadata: usecase.NewEventMetadata(ec, UserPasswordResetType, Source, subjectFor(p.ID)),
				UserID:   p.ID,
			}
			return usecaseop.Save(p, persist, event), nil
		},
	}
}
