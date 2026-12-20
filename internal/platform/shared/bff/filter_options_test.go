package bff

import (
	"net/http"
	"net/http/httptest"
	"testing"

	"github.com/go-chi/chi/v5"

	"github.com/logres-io/logres/internal/platform/shared/auth"
)

func TestFilterOptionsClientsAuthGates(t *testing.T) {
	r := chi.NewRouter()
	RegisterFilterOptions(r, &FilterOptionsState{})

	// Unauthenticated caller must not panic or query Clients.
	rec := httptest.NewRecorder()
	r.ServeHTTP(rec, httptest.NewRequest(http.MethodGet, "/bff/filter-options/clients", nil))
	if rec.Code != http.StatusForbidden && rec.Code != http.StatusUnauthorized {
		t.Fatalf("unauthenticated status = %d, want 401/403", rec.Code)
	}

	// Anchor caller without client-read permission is refused before Repo access.
	anchorNoPerm := auth.WithContext(httptest.NewRequest(http.MethodGet, "/bff/filter-options/clients", nil).Context(), &auth.AuthContext{
		PrincipalID: "prn_anchor_noperm",
		Scope:       auth.ScopeAnchor,
		Permissions: []string{"platform:messaging:event:view"},
	})
	req2 := httptest.NewRequest(http.MethodGet, "/bff/filter-options/clients", nil).WithContext(anchorNoPerm)
	rec2 := httptest.NewRecorder()
	r.ServeHTTP(rec2, req2)
	if rec2.Code != http.StatusForbidden {
		t.Fatalf("anchor without client:view status = %d, want 403", rec2.Code)
	}

	// Roleless non-anchor caller is refused before Repo access.
	roleless := auth.WithContext(httptest.NewRequest(http.MethodGet, "/bff/filter-options/clients", nil).Context(), &auth.AuthContext{
		PrincipalID: "prn_roleless",
		Scope:       auth.ScopeClient,
		Clients:     []string{"clt_1"},
	})
	req3 := httptest.NewRequest(http.MethodGet, "/bff/filter-options/clients", nil).WithContext(roleless)
	rec3 := httptest.NewRecorder()
	r.ServeHTTP(rec3, req3)
	if rec3.Code != http.StatusForbidden {
		t.Fatalf("roleless client caller status = %d, want 403", rec3.Code)
	}
}
