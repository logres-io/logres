package pages

import (
	"context"
	"time"

	"github.com/logres-io/logres/internal/platform/credentialpublish"

	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/go-sdk/usecaseop"
	"github.com/logres-io/go-sdk/usecasepgx"
	platformauth "github.com/logres-io/logres/internal/platform/auth"
	authapi "github.com/logres-io/logres/internal/platform/auth/api"
	authops "github.com/logres-io/logres/internal/platform/auth/operations"
	"github.com/logres-io/logres/internal/platform/portalidentity"
	"github.com/logres-io/logres/internal/platform/principal"
	"github.com/logres-io/logres/internal/platform/role"
	"github.com/logres-io/logres/internal/platform/shared/auth"
)

// IssuedOAuthClient is a created client with the secret it was issued (empty
// for a PUBLIC client). The secret is read once, from the use case's stash.
type IssuedOAuthClient struct {
	ID       string
	ClientID string
	Secret   string
}

// RotatedOAuthSecret is a rotation's answer: the new secret, and when the
// outgoing one stops being accepted (nil: an immediate cutover).
type RotatedOAuthSecret struct {
	ClientID          string
	Secret            string
	PreviousExpiresAt *time.Time
}

// OAuthClientCommands are the OAuth client operations the page runs. The
// production implementation (OAuthClientOps) runs the same use cases as
// internal/platform/auth/api, so validation, the domain event and the audit
// record are the use case's; the permission gates (anchor scope and the
// operation's permission) are the caller's, as they are the API handlers'.
type OAuthClientCommands interface {
	Create(ctx context.Context, cmd authops.CreateOAuthClientCommand) (IssuedOAuthClient, error)
	Update(ctx context.Context, cmd authops.UpdateOAuthClientCommand) error
	Activate(ctx context.Context, id string) error
	Deactivate(ctx context.Context, id string) error
	Delete(ctx context.Context, id string) error
	// Rotate issues a new secret; a nil grace keeps the outgoing secret for
	// the default 24-hour overlap, zero cuts over at once.
	Rotate(ctx context.Context, id string, graceSeconds *int64) (RotatedOAuthSecret, error)
	// RevokePreviousSecret ends a rotation overlap now.
	RevokePreviousSecret(ctx context.Context, id string) error
}

// OAuthClientOps runs the OAuth client use cases through the unit of work,
// exactly as internal/platform/auth/api does.
type OAuthClientOps struct {
	Repo       *platformauth.OAuthClientRepo
	Principals authapi.PrincipalFinder
	Roles      *role.Repository
	// PortalApps resolves a portal app to its owning client, as the API does.
	PortalApps *portalidentity.AppRepository
	UoW        *usecasepgx.UnitOfWork
	// CredentialPublish is the deployment's publishing setting; a create follows
	// its default (docs/credential-publishing.md).
	CredentialPublish credentialpublish.Config
	// SigningAlgs are the optional signing algorithms this deployment has on
	// (FC_JWT_MLDSA_ENABLED), as the API enforces them.
	SigningAlgs platformauth.SigningAlgs
}

// linkedPrincipalDeps are what the linked-principal checks read.
func (o OAuthClientOps) linkedPrincipalDeps() (authapi.PrincipalFinder, role.PermissionsOf) {
	principals := o.Principals
	if principals == nil && o.Repo != nil && o.Repo.Pool() != nil {
		principals = principal.NewRepository(o.Repo.Pool())
	}
	roles := o.Roles
	if roles == nil && o.Repo != nil && o.Repo.Pool() != nil {
		roles = role.NewRepository(o.Repo.Pool())
	}
	if roles == nil {
		return principals, nil
	}
	return principals, role.PermissionsFrom(roles)
}

// Create runs CreateOAuthClient and collects the plaintext secret the use
// case stashed for this client.
func (o OAuthClientOps) Create(ctx context.Context, cmd authops.CreateOAuthClientCommand) (IssuedOAuthClient, error) {
	principals, rolePerms := o.linkedPrincipalDeps()
	if err := authapi.ValidateLinkedPrincipal(ctx, principals, rolePerms, cmd.PrincipalID); err != nil {
		return IssuedOAuthClient{}, err
	}
	if err := authapi.ResolvePortalApp(ctx, o.PortalApps, cmd.PortalAppID, &cmd.PortalClientID); err != nil {
		return IssuedOAuthClient{}, err
	}
	event, err := usecaseop.Run(ctx, o.UoW, authops.CreateOAuthClient(o.Repo, o.CredentialPublish, o.SigningAlgs), cmd, auth.NewExecutionContext(ctx))
	if err != nil {
		return IssuedOAuthClient{}, err
	}
	secret, _ := authops.PopStashedSecret(event.OAuthClientID)
	return IssuedOAuthClient{ID: event.OAuthClientID, ClientID: event.ClientID, Secret: secret}, nil
}

// Update runs UpdateOAuthClient.
func (o OAuthClientOps) Update(ctx context.Context, cmd authops.UpdateOAuthClientCommand) error {
	if err := authapi.ResolvePortalApp(ctx, o.PortalApps, cmd.PortalAppID, &cmd.PortalClientID); err != nil {
		return err
	}
	_, err := usecaseop.Run(ctx, o.UoW, authops.UpdateOAuthClient(o.Repo, o.SigningAlgs), cmd, auth.NewExecutionContext(ctx))
	return err
}

// Activate runs ActivateOAuthClient.
func (o OAuthClientOps) Activate(ctx context.Context, id string) error {
	_, err := usecaseop.Run(ctx, o.UoW, authops.ActivateOAuthClient(o.Repo), authops.ActivateOAuthClientCommand{ID: id}, auth.NewExecutionContext(ctx))
	return err
}

// Deactivate runs DeactivateOAuthClient.
func (o OAuthClientOps) Deactivate(ctx context.Context, id string) error {
	_, err := usecaseop.Run(ctx, o.UoW, authops.DeactivateOAuthClient(o.Repo), authops.DeactivateOAuthClientCommand{ID: id}, auth.NewExecutionContext(ctx))
	return err
}

// Delete runs DeleteOAuthClient.
func (o OAuthClientOps) Delete(ctx context.Context, id string) error {
	_, err := usecaseop.Run(ctx, o.UoW, authops.DeleteOAuthClient(o.Repo), authops.DeleteOAuthClientCommand{ID: id}, auth.NewExecutionContext(ctx))
	return err
}

// Rotate runs RotateOAuthClientSecret. The plaintext is collected only after
// the commit: a failed rotation discloses nothing.
func (o OAuthClientOps) Rotate(ctx context.Context, id string, graceSeconds *int64) (RotatedOAuthSecret, error) {
	principals, rolePerms := o.linkedPrincipalDeps()
	if err := authapi.RequireRotatable(ctx, o.Repo, principals, rolePerms, id); err != nil {
		return RotatedOAuthSecret{}, err
	}
	event, err := usecaseop.Run(ctx, o.UoW, authops.RotateOAuthClientSecret(o.Repo),
		authops.RotateOAuthClientSecretCommand{ID: id, GraceSeconds: graceSeconds}, auth.NewExecutionContext(ctx))
	if err != nil {
		return RotatedOAuthSecret{}, err
	}
	c, err := o.Repo.FindByID(ctx, event.OAuthClientID)
	if err != nil {
		return RotatedOAuthSecret{}, usecase.Internal("REPO", "find_by_id failed", err)
	}
	out := RotatedOAuthSecret{PreviousExpiresAt: event.PreviousSecretExpiresAt}
	if c != nil {
		out.ClientID = c.ClientID
	}
	out.Secret, _ = authops.PopStashedSecret(event.OAuthClientID)
	return out, nil
}

// RevokePreviousSecret runs RevokeOAuthClientPreviousSecret.
func (o OAuthClientOps) RevokePreviousSecret(ctx context.Context, id string) error {
	_, err := usecaseop.Run(ctx, o.UoW, authops.RevokeOAuthClientPreviousSecret(o.Repo),
		authops.RevokeOAuthClientPreviousSecretCommand{ID: id}, auth.NewExecutionContext(ctx))
	return err
}
