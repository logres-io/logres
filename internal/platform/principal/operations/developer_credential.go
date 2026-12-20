package operations

import (
	"context"
	"crypto/rand"
	"encoding/base64"
	"errors"
	"slices"
	"strings"
	"sync"
	"time"

	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/go-sdk/usecaseop"
	"github.com/logres-io/logres/internal/ids"
	"github.com/logres-io/logres/internal/platform/principal"
	"github.com/logres-io/logres/internal/platform/role"
	"github.com/logres-io/logres/internal/platform/serviceaccount"
	"github.com/logres-io/logres/internal/platform/shared/auth"
	"github.com/logres-io/logres/internal/platform/shared/encryption"
	"github.com/logres-io/logres/internal/platform/shared/httperror"
)

// developerRoleName is the seeded role (internal/platform/seed/roles.go)
// that gates the self-service developer client_credentials flow.
const developerRoleName = "platform:developer"

// hasRole reports whether p currently holds roleName, checked against the
// freshly-loaded principal's hydrated Roles. This is the same live
// re-verification the /oauth/token principal-branch performs at mint time —
// checking it here too means SetDeveloperCredential fails fast with a clear
// error instead of silently minting a secret nothing can ever use.
func hasRole(p *principal.Principal, roleName string) bool {
	return slices.ContainsFunc(p.Roles, func(ra serviceaccount.RoleAssignment) bool { return ra.Role.String() == roleName })
}

// requireSelfOrUserAdmin allows a principal to manage its own developer
// credential unconditionally (the coarse platform:developer:api-credential:manage
// permission is already checked at the controller); managing someone else's
// credential — the Developer Users admin page granting/rotating on behalf of
// another user — requires the same user-admin bar role assignment does.
func requireSelfOrUserAdmin(ctx context.Context, p *principal.Principal) error {
	ac := auth.FromContext(ctx)
	if ac != nil && ac.PrincipalID == string(p.ID) {
		return nil
	}
	return requireUserAdmin(ctx, p)
}

// ── Set (create-or-rotate) ──────────────────────────────────────────────

type SetDeveloperCredentialCommand struct {
	PrincipalID ids.PrincipalID `json:"principalId"`
}

// SetDeveloperCredential creates or rotates a developer's self-service
// client_credentials secret. The plaintext is returned exactly once via the
// process-local stash (PopDevClientSecret) — the same one-time-disclosure
// pattern service-account secret rotation uses.
func SetDeveloperCredential(repo *principal.Repository, roles *role.Repository) usecaseop.Operation[SetDeveloperCredentialCommand, DeveloperCredentialSet] {
	return usecaseop.Operation[SetDeveloperCredentialCommand, DeveloperCredentialSet]{
		Name: "SetDeveloperCredential",
		Validate: func(_ context.Context, cmd SetDeveloperCredentialCommand) error {
			if strings.TrimSpace(string(cmd.PrincipalID)) == "" {
				return usecase.Validation("PRINCIPAL_ID_REQUIRED", "Principal ID is required")
			}
			return nil
		},
		Authorize: usecaseop.Public[SetDeveloperCredentialCommand],
		Execute: func(ctx context.Context, cmd SetDeveloperCredentialCommand, ec usecase.ExecutionContext) (usecaseop.Plan[DeveloperCredentialSet], error) {
			p, err := repo.FindByID(ctx, cmd.PrincipalID)
			if err != nil {
				return nil, usecase.Internal("REPO", "find_by_id failed", err)
			}
			if p == nil {
				return nil, httperror.NotFound("User", string(cmd.PrincipalID))
			}
			if err := requireSelfOrUserAdmin(ctx, p); err != nil {
				return nil, err
			}
			if p.Type != principal.TypeUser {
				return nil, usecase.BusinessRule("NOT_A_USER",
					"Developer credentials can only be set on USER type principals")
			}
			if !hasRole(p, developerRoleName) {
				return nil, usecase.BusinessRule("NOT_A_DEVELOPER",
					"Principal does not hold the developer role")
			}
			// The secret signs in as the target with all its roles, so an
			// administrator setting someone else's must hold what they grant
			// (a principal setting its own is not escalating).
			if err := RequireTargetRolesWithinCaller(ctx, roles, p); err != nil {
				return nil, err
			}

			plaintext, ref, err := generateDevClientSecret()
			if err != nil {
				return nil, usecase.Internal("SECRET", "generate developer client secret failed", err)
			}
			p.SetDevClientSecretRef(ref)
			stashDevSecret(ec.ExecutionID, string(p.ID), plaintext)

			event := DeveloperCredentialSet{
				Metadata: usecase.NewEventMetadata(ec, DeveloperCredentialSetType, Source, subjectFor(p.ID)),
				UserID:   p.ID,
			}
			return usecaseop.Save(p, repo, event), nil
		},
	}
}

// ── Revoke ───────────────────────────────────────────────────────────────

type RevokeDeveloperCredentialCommand struct {
	PrincipalID ids.PrincipalID `json:"principalId"`
}

// RevokeDeveloperCredential clears a principal's developer client_credentials
// secret without touching their role — lets a user or admin kill a leaked
// secret and set a fresh one later.
func RevokeDeveloperCredential(repo *principal.Repository) usecaseop.Operation[RevokeDeveloperCredentialCommand, DeveloperCredentialRevoked] {
	return usecaseop.Operation[RevokeDeveloperCredentialCommand, DeveloperCredentialRevoked]{
		Name: "RevokeDeveloperCredential",
		Validate: func(_ context.Context, cmd RevokeDeveloperCredentialCommand) error {
			if strings.TrimSpace(string(cmd.PrincipalID)) == "" {
				return usecase.Validation("PRINCIPAL_ID_REQUIRED", "Principal ID is required")
			}
			return nil
		},
		Authorize: usecaseop.Public[RevokeDeveloperCredentialCommand],
		Execute: func(ctx context.Context, cmd RevokeDeveloperCredentialCommand, ec usecase.ExecutionContext) (usecaseop.Plan[DeveloperCredentialRevoked], error) {
			p, err := repo.FindByID(ctx, cmd.PrincipalID)
			if err != nil {
				return nil, usecase.Internal("REPO", "find_by_id failed", err)
			}
			if p == nil {
				return nil, httperror.NotFound("User", string(cmd.PrincipalID))
			}
			if err := requireSelfOrUserAdmin(ctx, p); err != nil {
				return nil, err
			}
			p.ClearDevClientSecretRef()

			event := DeveloperCredentialRevoked{
				Metadata: usecase.NewEventMetadata(ec, DeveloperCredentialRevokedType, Source, subjectFor(p.ID)),
				UserID:   p.ID,
			}
			return usecaseop.Save(p, repo, event), nil
		},
	}
}

// ── secret generation + one-time disclosure stash ───────────────────────

// generateDevClientSecret mirrors serviceaccount/operations.generateOAuthClientSecret
// (duplicated rather than cross-imported — this package already follows that
// convention for small resource-checks like blockNonClientTarget): 32 random
// bytes, base64url plaintext, hashed via the same encryption.Service OAuth
// client secrets use, so /oauth/token's verifyClientSecret can verify either
// kind of secret through one shared helper. This secret is verify-only — the
// platform only ever checks a caller-supplied guess against the stored
// ref — so it's a keyed hash, not a reversible encryption.
func generateDevClientSecret() (plaintext, ref string, err error) {
	b := make([]byte, 32)
	if _, err = rand.Read(b); err != nil {
		return "", "", err
	}
	plaintext = base64.RawURLEncoding.EncodeToString(b)
	enc, err := encryption.FromEnv()
	if err != nil {
		return "", "", err
	}
	if enc == nil {
		return "", "", errors.New("FLOWCATALYST_APP_KEY not configured; cannot hash developer client secret")
	}
	return plaintext, enc.Hash(plaintext), nil
}

// devSecretStash is a process-local one-shot stash keyed by
// (executionID, principalID) so concurrent rotations or rolled-back commits
// never cross-disclose secrets across callers.
var devSecretStash sync.Map

type devStashKey struct {
	executionID string
	principalID string
}

type devStashEntry struct {
	plaintext string
	storedAt  time.Time
}

// devStashTTL bounds how long an un-popped plaintext may sit in process
// memory — mirrors serviceaccount/operations.stashTTL.
const devStashTTL = 2 * time.Minute

func stashDevSecret(executionID, principalID, value string) {
	now := time.Now().UTC()
	devSecretStash.Range(func(k, v any) bool {
		if e, ok := v.(devStashEntry); ok && now.Sub(e.storedAt) >= devStashTTL {
			devSecretStash.Delete(k)
		}
		return true
	})
	devSecretStash.Store(devStashKey{executionID: executionID, principalID: principalID},
		devStashEntry{plaintext: value, storedAt: now})
}

// PopDevClientSecretForExecution retrieves and removes a stashed plaintext
// developer secret scoped to (executionID, principalID).
func PopDevClientSecretForExecution(executionID, principalID string) (string, bool) {
	v, ok := devSecretStash.LoadAndDelete(devStashKey{executionID: executionID, principalID: principalID})
	if !ok {
		return "", false
	}
	e, ok := v.(devStashEntry)
	if !ok || time.Now().UTC().Sub(e.storedAt) >= devStashTTL {
		return "", false
	}
	return e.plaintext, true
}

// DiscardDevClientSecretForExecution clears any stashed developer secret for
// (executionID, principalID) when a commit fails after Execute ran.
func DiscardDevClientSecretForExecution(executionID, principalID string) {
	devSecretStash.Delete(devStashKey{executionID: executionID, principalID: principalID})
}

// PopDevClientSecret retrieves and removes a stashed plaintext developer
// secret matching principalID.
func PopDevClientSecret(principalID string) (string, bool) {
	if secret, ok := PopDevClientSecretForExecution("", principalID); ok {
		return secret, true
	}
	var found string
	var matched bool
	now := time.Now().UTC()
	devSecretStash.Range(func(k, v any) bool {
		dk, ok := k.(devStashKey)
		if !ok || dk.principalID != principalID {
			return true
		}
		if _, loaded := devSecretStash.LoadAndDelete(k); !loaded {
			return true
		}
		if e, eok := v.(devStashEntry); eok && now.Sub(e.storedAt) < devStashTTL {
			found = e.plaintext
			matched = true
			return false
		}
		return true
	})
	return found, matched
}
