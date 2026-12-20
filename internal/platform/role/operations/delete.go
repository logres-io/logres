package operations

import (
	"context"
	"strings"

	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/go-sdk/usecaseop"
	"github.com/logres-io/logres/internal/platform/role"
	"github.com/logres-io/logres/internal/platform/shared/auth"
	"github.com/logres-io/logres/internal/platform/shared/httperror"
)

// DeleteCommand is the input DTO.
type DeleteCommand struct {
	ID string `json:"id"`
}

// DeleteRole removes a role and emits RoleDeleted. Roles with
// source=CODE cannot be deleted.
func DeleteRole(repo *role.Repository) usecaseop.Operation[DeleteCommand, RoleDeleted] {
	return usecaseop.Operation[DeleteCommand, RoleDeleted]{
		Name: "DeleteRole",
		Validate: func(_ context.Context, cmd DeleteCommand) error {
			if strings.TrimSpace(cmd.ID) == "" {
				return usecase.Validation("ID_REQUIRED", "id is required")
			}
			return nil
		},
		// Roles are global (no per-client resource dimension), so there is no
		// per-resource authz; the coarse CanDeleteRoles permission is enforced
		// at the controller. The permission ceiling (F10) is checked post-load:
		// deleting a role strips it from everyone holding it, so it removes
		// each of its permissions, and each platform one must be the caller's
		// (403 role.PermissionCeilingCode).
		Authorize: usecaseop.Public[DeleteCommand],
		Execute: func(ctx context.Context, cmd DeleteCommand, ec usecase.ExecutionContext) (usecaseop.Plan[RoleDeleted], error) {
			r, err := repo.FindByID(ctx, cmd.ID)
			if err != nil {
				return nil, usecase.Internal("REPO", "find_by_id failed", err)
			}
			if r == nil {
				return nil, httperror.NotFound("Role", cmd.ID)
			}
			if r.Source == role.SourceCode {
				return nil, usecase.Conflict("CODE_ROLE_IMMUTABLE", "Roles with source=CODE cannot be deleted")
			}
			if err := role.RequirePermissionsWithinCaller(auth.FromContext(ctx), r.Permissions); err != nil {
				return nil, err
			}
			count, err := repo.CountAssignments(ctx, r.Name)
			if err != nil {
				return nil, usecase.Internal("REPO", "count_assignments failed", err)
			}
			if count > 0 {
				return nil, usecase.BusinessRule("ROLE_HAS_ASSIGNMENTS",
					"Role '"+r.Name+"' cannot be deleted while assigned to principals")
			}
			event := RoleDeleted{
				Metadata: usecase.NewEventMetadata(ec, RoleDeletedType, Source, subjectFor(r.ID)),
				RoleID:   r.ID,
				Name:     r.Name,
			}
			return usecaseop.Delete(r, repo, event), nil
		},
	}
}
