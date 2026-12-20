package api

import (
	"context"
	"testing"

	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/logres/internal/ids"
	"github.com/logres-io/logres/internal/platform/principal"
	"github.com/logres-io/logres/internal/platform/role"
	"github.com/logres-io/logres/internal/platform/serviceaccount"
	platformauth "github.com/logres-io/logres/internal/platform/shared/auth"
)

type stubPrincipalFinder map[ids.PrincipalID]*principal.Principal

func (m stubPrincipalFinder) FindByID(_ context.Context, id ids.PrincipalID) (*principal.Principal, error) {
	return m[id], nil
}

func TestValidateLinkedPrincipal(t *testing.T) {
	roles := map[string][]string{
		"platform:viewer":      {"platform:iam:user:view"},
		"platform:super-admin": {"platform:*"},
	}
	rolePerms := role.PermissionsOf(func(_ context.Context, name string) ([]string, error) {
		return roles[name], nil
	})

	mustRole := func(s string) role.Name {
		n, err := role.ParseName(s)
		if err != nil {
			t.Fatalf("ParseName(%q): %v", s, err)
		}
		return n
	}

	userP := principal.NewUser("alice@example.com", principal.ScopeAnchor)
	saViewer := principal.NewService("sac_1", "viewer-sa")
	saViewer.AllApplications = false
	saViewer.Roles = []serviceaccount.RoleAssignment{{Role: mustRole("platform:viewer")}}
	saViewer.AccessibleApplicationIDs = []ids.ApplicationID{"app_allowed"}

	saOtherApp := principal.NewService("sac_2", "other-app-sa")
	saOtherApp.AllApplications = false
	saOtherApp.AccessibleApplicationIDs = []ids.ApplicationID{"app_other"}

	saAllApps := principal.NewService("sac_3", "all-apps-sa")
	saAllApps.AllApplications = true

	saSuper := principal.NewService("sac_4", "super-sa")
	saSuper.AllApplications = false
	saSuper.Roles = []serviceaccount.RoleAssignment{{Role: mustRole("platform:super-admin")}}

	principals := stubPrincipalFinder{
		userP.ID:      userP,
		saViewer.ID:   saViewer,
		saOtherApp.ID: saOtherApp,
		saAllApps.ID:  saAllApps,
		saSuper.ID:    saSuper,
	}

	scopedCaller := platformauth.WithContext(context.Background(), &platformauth.AuthContext{
		PrincipalID:  "prn_caller",
		Scope:        platformauth.ScopeAnchor,
		Applications: []string{"app_allowed"},
		Permissions:  []string{"platform:iam:oauth-client:create", "platform:iam:user:view"},
	})

	ptr := func(s string) *string { return &s }

	if err := ValidateLinkedPrincipal(scopedCaller, principals, rolePerms, nil); err != nil {
		t.Fatalf("nil principalId rejected: %v", err)
	}
	if err := ValidateLinkedPrincipal(scopedCaller, principals, rolePerms, ptr("prn_missing")); usecase.AsError(err) == nil || usecase.AsError(err).Kind != usecase.KindNotFound {
		t.Fatalf("missing principal: got %v, want NotFound", err)
	}
	if err := ValidateLinkedPrincipal(scopedCaller, principals, rolePerms, ptr(string(userP.ID))); usecase.AsError(err) == nil || usecase.AsError(err).Code != "INVALID_PRINCIPAL_TYPE" {
		t.Fatalf("USER principal: got %v, want INVALID_PRINCIPAL_TYPE", err)
	}
	if err := ValidateLinkedPrincipal(scopedCaller, principals, rolePerms, ptr(string(saAllApps.ID))); usecase.AsError(err) == nil || usecase.AsError(err).Code != "APPLICATION_ACCESS_REQUIRED" {
		t.Fatalf("AllApplications escalation: got %v, want APPLICATION_ACCESS_REQUIRED", err)
	}
	if err := ValidateLinkedPrincipal(scopedCaller, principals, rolePerms, ptr(string(saOtherApp.ID))); usecase.AsError(err) == nil || usecase.AsError(err).Code != "APPLICATION_ACCESS_REQUIRED" {
		t.Fatalf("out-of-scope application: got %v, want APPLICATION_ACCESS_REQUIRED", err)
	}
	if err := ValidateLinkedPrincipal(scopedCaller, principals, rolePerms, ptr(string(saSuper.ID))); usecase.AsError(err) == nil || usecase.AsError(err).Code != role.CeilingCode {
		t.Fatalf("role ceiling violation: got %v, want %s", err, role.CeilingCode)
	}
	if err := ValidateLinkedPrincipal(scopedCaller, principals, rolePerms, ptr(string(saViewer.ID))); err != nil {
		t.Fatalf("valid SERVICE principal within caller scope/roles rejected: %v", err)
	}
}
