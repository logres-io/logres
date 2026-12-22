package api

import (
	"context"
	"testing"

	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/logres/internal/ids"
	"github.com/logres-io/logres/internal/platform/auth"
	"github.com/logres-io/logres/internal/platform/principal"
	"github.com/logres-io/logres/internal/platform/role"
	"github.com/logres-io/logres/internal/platform/serviceaccount"
	platformauth "github.com/logres-io/logres/internal/platform/shared/auth"
)

type stubClientFinder map[string]*auth.OAuthClient

func (m stubClientFinder) FindByID(_ context.Context, id string) (*auth.OAuthClient, error) {
	return m[id], nil
}

// A rotated secret signs in as the client's service account, so a caller may
// not rotate the secret of an account above it.
func TestRequireRotatable(t *testing.T) {
	super, err := role.ParseName("platform:super-admin")
	if err != nil {
		t.Fatal(err)
	}
	perms := role.PermissionsOf(func(context.Context, string) ([]string, error) { return []string{"platform:*:*:*"}, nil })
	above := principal.NewService("sac_1", "above")
	above.Roles = []serviceaccount.RoleAssignment{{Role: super}}
	otherApp := principal.NewService("sac_2", "other")
	otherApp.AllApplications = false
	otherApp.AccessibleApplicationIDs = []ids.ApplicationID{"app_other"}
	own := principal.NewService("sac_3", "own")
	own.AllApplications = false
	own.AccessibleApplicationIDs = []ids.ApplicationID{"app_own"}
	user := principal.NewUser("legacy@example.test", principal.ScopeAnchor)
	principals := stubPrincipalFinder{above.ID: above, otherApp.ID: otherApp, own.ID: own, user.ID: user}
	link := func(id ids.PrincipalID) *auth.OAuthClient { v := string(id); return &auth.OAuthClient{PrincipalID: &v} }
	clients := stubClientFinder{
		"above": link(above.ID), "other": link(otherApp.ID), "own": link(own.ID), "user": link(user.ID),
		"gone": link("prn_gone"), "login": {},
	}
	scoped := platformauth.WithContext(context.Background(), &platformauth.AuthContext{
		PrincipalID: "prn_caller", Scope: platformauth.ScopeAnchor, Applications: []string{"app_own"},
	})
	all := platformauth.WithContext(context.Background(), &platformauth.AuthContext{
		PrincipalID: "prn_caller", Scope: platformauth.ScopeAnchor, AllApplications: true,
	})
	for _, tc := range []struct {
		name, client, want string
		ctx                context.Context
	}{
		{"account with more permissions", "above", role.CeilingCode, all},
		{"another application's account", "other", "APPLICATION_ACCESS_REQUIRED", scoped},
		{"own application's account", "own", "", scoped},
		{"legacy client linked to a user", "user", "", scoped},
		{"principal deleted", "gone", "", scoped},
		{"login client", "login", "", scoped},
		{"unknown client", "nope", "", scoped},
	} {
		t.Run(tc.name, func(t *testing.T) {
			err := RequireRotatable(tc.ctx, clients, principals, perms, tc.client)
			got := ""
			if e := usecase.AsError(err); e != nil {
				got = e.Code
			}
			if got != tc.want {
				t.Fatalf("code = %q, want %q (%v)", got, tc.want, err)
			}
		})
	}
	if err := RequireRotatable(all, clients, principals, nil, "above"); usecase.AsError(err) == nil {
		t.Fatal("an unwired role lookup must fail closed")
	}
}
