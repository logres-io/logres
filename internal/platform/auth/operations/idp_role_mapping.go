package operations

import (
	"context"
	"strings"

	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/go-sdk/usecaseop"
	"github.com/logres-io/logres/internal/platform/auth"
	"github.com/logres-io/logres/internal/platform/role"
	sharedauth "github.com/logres-io/logres/internal/platform/shared/auth"
	"github.com/logres-io/logres/internal/platform/shared/httperror"
)

// ── Create ────────────────────────────────────────────────────────────────

type CreateIdpRoleMappingCommand struct {
	IdpType          string `json:"idpType"`
	IdpRoleName      string `json:"idpRoleName"`
	PlatformRoleName string `json:"platformRoleName"`
}

// CreateIdpRoleMapping validates the command, persists the mapping, and emits
// [IdpRoleMappingCreated]. IDP role mappings are platform-level config with no
// per-client resource dimension (Authorize: Public); the controller gates
// writes with auth.RequireAnchor.
func CreateIdpRoleMapping(repo *auth.IdpRoleMappingRepo, roles *role.Repository) usecaseop.Operation[CreateIdpRoleMappingCommand, IdpRoleMappingCreated] {
	return usecaseop.Operation[CreateIdpRoleMappingCommand, IdpRoleMappingCreated]{
		Name: "CreateIdpRoleMapping",
		Validate: func(_ context.Context, cmd CreateIdpRoleMappingCommand) error {
			for k, v := range map[string]string{
				"idpType": cmd.IdpType, "idpRoleName": cmd.IdpRoleName, "platformRoleName": cmd.PlatformRoleName,
			} {
				if strings.TrimSpace(v) == "" {
					return usecase.Validation("FIELD_REQUIRED", k+" is required")
				}
			}
			// F18: the platform role is a canonical role name; a malformed one
			// is refused, never trimmed. Existence is checked in Execute.
			return role.ValidateName(cmd.PlatformRoleName)
		},
		Authorize: usecaseop.Public[CreateIdpRoleMappingCommand],
		Execute: func(ctx context.Context, cmd CreateIdpRoleMappingCommand, ec usecase.ExecutionContext) (usecaseop.Plan[IdpRoleMappingCreated], error) {
			// F33: the platform role must exist when the mapping is written.
			// Login treats a mapping whose role has since gone as stale and
			// skips it with a warning; a mapping never starts out stale.
			if _, err := role.ResolveName(ctx, roles, cmd.PlatformRoleName); err != nil {
				return nil, err
			}
			if ac := sharedauth.FromContext(ctx); ac != nil && roles != nil {
				if err := role.RequireRolesWithinCaller(ctx, ac, []string{cmd.PlatformRoleName}, role.PermissionsFrom(roles)); err != nil {
					return nil, err
				}
			}
			// An IdP role name maps to one platform role (the table's unique
			// index is on idp_role_name). A duplicate used to reach that index
			// and answer 500; it is a conflict (owner decision #38).
			existing, err := repo.FindByIdpRole(ctx, cmd.IdpType, cmd.IdpRoleName)
			if err != nil {
				return nil, usecase.Internal("REPO", "find_by_idp_role failed", err)
			}
			if len(existing) > 0 {
				return nil, usecase.Conflict("MAPPING_EXISTS",
					"Mapping for '"+cmd.IdpType+":"+cmd.IdpRoleName+"' already exists")
			}
			m := auth.NewIdpRoleMapping(cmd.IdpType, cmd.IdpRoleName, cmd.PlatformRoleName)
			event := IdpRoleMappingCreated{
				Metadata:         usecase.NewEventMetadata(ec, IdpRoleMappingCreatedType, Source, mappingSubject(m.ID)),
				MappingID:        m.ID,
				IdpType:          m.IdpType,
				IdpRoleName:      m.IdpRoleName,
				PlatformRoleName: m.PlatformRoleName,
			}
			return usecaseop.Save(m, repo, event), nil
		},
	}
}

// ── Delete ────────────────────────────────────────────────────────────────

type DeleteIdpRoleMappingCommand struct {
	ID string `json:"id"`
}

// DeleteIdpRoleMapping removes the mapping and emits [IdpRoleMappingDeleted].
// Platform-level config (Authorize: Public); the controller gates on anchor
// and passes the role repository so the caller's role ceiling applies to the
// removed mapping too (SEC-02).
func DeleteIdpRoleMapping(repo *auth.IdpRoleMappingRepo, roles ...*role.Repository) usecaseop.Operation[DeleteIdpRoleMappingCommand, IdpRoleMappingDeleted] {
	var roleRepo *role.Repository
	if len(roles) > 0 {
		roleRepo = roles[0]
	}
	return usecaseop.Operation[DeleteIdpRoleMappingCommand, IdpRoleMappingDeleted]{
		Name: "DeleteIdpRoleMapping",
		Validate: func(_ context.Context, cmd DeleteIdpRoleMappingCommand) error {
			if strings.TrimSpace(cmd.ID) == "" {
				return usecase.Validation("ID_REQUIRED", "id is required")
			}
			return nil
		},
		Authorize: usecaseop.Public[DeleteIdpRoleMappingCommand],
		Execute: func(ctx context.Context, cmd DeleteIdpRoleMappingCommand, ec usecase.ExecutionContext) (usecaseop.Plan[IdpRoleMappingDeleted], error) {
			m, err := repo.FindByID(ctx, cmd.ID)
			if err != nil {
				return nil, usecase.Internal("REPO", "find_by_id failed", err)
			}
			if m == nil {
				return nil, httperror.NotFound("IdpRoleMapping", cmd.ID)
			}
			if ac := sharedauth.FromContext(ctx); ac != nil && roleRepo != nil {
				if err := role.RequireRolesWithinCaller(ctx, ac, []string{m.PlatformRoleName}, role.PermissionsFrom(roleRepo)); err != nil {
					return nil, err
				}
			}
			event := IdpRoleMappingDeleted{
				Metadata:    usecase.NewEventMetadata(ec, IdpRoleMappingDeletedType, Source, mappingSubject(m.ID)),
				MappingID:   m.ID,
				IdpRoleName: m.IdpRoleName,
			}
			return usecaseop.Delete(m, repo, event), nil
		},
	}
}
