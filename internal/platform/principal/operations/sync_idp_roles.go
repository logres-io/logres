package operations

import (
	"context"
	"strings"
	"time"

	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/go-sdk/usecaseop"
	"github.com/logres-io/logres/internal/ids"
	"github.com/logres-io/logres/internal/platform/principal"
	"github.com/logres-io/logres/internal/platform/role"
	"github.com/logres-io/logres/internal/platform/serviceaccount"
	"github.com/logres-io/logres/internal/platform/shared/httperror"
)

// IdpSyncSource is the AssignmentSource value used to tag role
// assignments that came from an IDP claim. Distinguishes them from
// ADMIN_ASSIGNED rows so the next sync only touches its own set.
const IdpSyncSource = "IDP_SYNC"

// SyncIdpRolesCommand is the input DTO. PlatformRoles is the set of
// internal role names the IDP claim resolved to AFTER applying the
// EmailDomainMapping.AllowedRoleIDs filter. Empty slice = remove all
// IDP-sourced roles (the user lost every group upstream).
type SyncIdpRolesCommand struct {
	UserID        ids.PrincipalID `json:"userId"`
	PlatformRoles []string        `json:"platformRoles"`
}

// SyncIdpRoles replaces the principal's IDP_SYNC-sourced role
// assignments with the supplied set. Non-IDP role assignments
// (ADMIN_ASSIGNED, SYSTEM, etc.) are preserved untouched. The IDP-
// mapping lookup happens upstream in the caller.
//
// Validates every supplied role name exists. Refuses to run on
// non-USER principals (service accounts get their roles via a
// separate flow).
//
// Authorize is intentionally Public: this op runs as part of the
// UNAUTHENTICATED login bridge (auth/bridge) — it is a system flow that
// reconciles a just-authenticated user's roles from their IDP claims. There is
// no admin actor to authorize; the login flow itself is the gate. Baking an
// admin check in here would break login.
func SyncIdpRoles(principals *principal.Repository, roles *role.Repository) usecaseop.Operation[SyncIdpRolesCommand, RolesAssigned] {
	return usecaseop.Operation[SyncIdpRolesCommand, RolesAssigned]{
		Name: "SyncIdpRoles",
		Validate: func(_ context.Context, cmd SyncIdpRolesCommand) error {
			if strings.TrimSpace(string(cmd.UserID)) == "" {
				return usecase.Validation("USER_ID_REQUIRED", "User ID is required")
			}
			return nil
		},
		Authorize: usecaseop.Public[SyncIdpRolesCommand],
		Execute: func(ctx context.Context, cmd SyncIdpRolesCommand, ec usecase.ExecutionContext) (usecaseop.Plan[RolesAssigned], error) {
			p, err := principals.FindByID(ctx, cmd.UserID)
			if err != nil {
				return nil, usecase.Internal("REPO", "find_by_id failed", err)
			}
			if p == nil {
				return nil, httperror.NotFound("User", string(cmd.UserID))
			}
			if p.Type != principal.TypeUser {
				return nil, usecase.BusinessRule("NOT_A_USER",
					"IDP role sync only applies to USER principals")
			}

			// Validate every incoming role exists.
			// (shape first, 400 INVALID_ROLE_NAME; then existence, ROLE_NOT_FOUND)
			resolved, err := role.ResolveNames(ctx, roles, cmd.PlatformRoles)
			if err != nil {
				return nil, err
			}
			if p.Synthetic && roles != nil {
				for _, name := range resolved {
					r, ferr := roles.FindByName(ctx, name.String())
					if ferr != nil {
						return nil, usecase.Internal("REPO", "find_role failed", ferr)
					}
					if r != nil && (r.IsPlatform() || roleHasPlatformPermission(r)) {
						return nil, usecase.BusinessRule("SYNTHETIC_PLATFORM_ROLE_FORBIDDEN",
							"Synthetic users cannot be assigned platform roles: "+name.String())
					}
				}
			}

			// Snapshot the prior set for the event payload.
			previous := make([]string, 0, len(p.Roles))
			for _, ra := range p.Roles {
				previous = append(previous, ra.Role.String())
			}

			// Rebuild Roles: keep every non-IDP_SYNC assignment, then append the
			// new IDP_SYNC set (deduped against what we kept).
			now := time.Now().UTC()
			idpSource := IdpSyncSource
			preserved := make([]serviceaccount.RoleAssignment, 0, len(p.Roles))
			keptByName := make(map[string]struct{}, len(p.Roles))
			for _, ra := range p.Roles {
				if ra.AssignmentSource != nil && *ra.AssignmentSource == IdpSyncSource {
					continue
				}
				preserved = append(preserved, ra)
				keptByName[ra.Role.String()] = struct{}{}
			}
			for _, name := range resolved {
				if _, dup := keptByName[name.String()]; dup {
					continue
				}
				preserved = append(preserved, serviceaccount.RoleAssignment{
					Role:             name,
					AssignmentSource: &idpSource,
					AssignedAt:       now,
				})
			}
			p.Roles = preserved
			p.UpdatedAt = now

			current := make([]string, 0, len(p.Roles))
			for _, ra := range p.Roles {
				current = append(current, ra.Role.String())
			}
			added := stringDifference(current, previous)
			removed := stringDifference(previous, current)

			event := RolesAssigned{
				Metadata: usecase.NewEventMetadata(ec, RolesAssignedType, Source, subjectFor(p.ID)),
				UserID:   p.ID,
				Roles:    current,
				Added:    added,
				Removed:  removed,
			}
			// RolesPersister writes the merged role set to iam_principal_roles in
			// the same tx as the event; the base Persist would skip the junction.
			return usecaseop.Save(p, principal.RolesPersister{Repository: principals}, event), nil
		},
	}
}
