package server

import (
	"net/http"
	"net/http/httptest"
	"testing"

	"github.com/go-chi/chi/v5"

	"github.com/logres-io/logres/internal/platform/shared/auth"
	routerapi "github.com/logres-io/logres/internal/router/api"
)

func TestNewDebugGateBasicAuth(t *testing.T) {
	mw := newDebugGate(routerapi.BasicAuthConfig{Username: "ops-admin", Password: "correct-password"}, nil)
	if mw == nil {
		t.Fatal("expected non-nil middleware")
	}
	h := mw(http.HandlerFunc(func(w http.ResponseWriter, _ *http.Request) {
		w.WriteHeader(http.StatusOK)
	}))

	cases := []struct {
		name         string
		setAuth      bool
		user, pass   string
		secFetchSite string
		want         int
	}{
		{"missing auth", false, "", "", "", http.StatusUnauthorized},
		{"wrong user right pass", true, "wrong", "correct-password", "", http.StatusUnauthorized},
		{"right user wrong pass", true, "ops-admin", "wrong", "", http.StatusUnauthorized},
		{"both wrong", true, "a", "b", "", http.StatusUnauthorized},
		{"valid creds", true, "ops-admin", "correct-password", "", http.StatusOK},
		{"valid creds cross-site blocked", true, "ops-admin", "correct-password", "cross-site", http.StatusForbidden},
	}
	for _, tc := range cases {
		t.Run(tc.name, func(t *testing.T) {
			req := httptest.NewRequest(http.MethodGet, "/debug/pprof/", nil)
			if tc.setAuth {
				req.SetBasicAuth(tc.user, tc.pass)
			}
			if tc.secFetchSite != "" {
				req.Header.Set("Sec-Fetch-Site", tc.secFetchSite)
			}
			rec := httptest.NewRecorder()
			h.ServeHTTP(rec, req)
			if rec.Code != tc.want {
				t.Fatalf("status = %d, want %d; body=%s", rec.Code, tc.want, rec.Body.String())
			}
		})
	}
}

func TestNewRouterGate(t *testing.T) {
	fakePlatformAuth := func(next http.Handler) http.Handler {
		return http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
			switch r.Header.Get("Authorization") {
			case "Bearer anchor-tok":
				r = r.WithContext(auth.WithContext(r.Context(), &auth.AuthContext{
					PrincipalID: "prn_anchor",
					Scope:       auth.ScopeAnchor,
				}))
			case "Bearer client-tok":
				r = r.WithContext(auth.WithContext(r.Context(), &auth.AuthContext{
					PrincipalID: "prn_client",
					Scope:       auth.ScopeClient,
					Clients:     []string{"clt_1"},
				}))
			}
			next.ServeHTTP(w, r)
		})
	}

	buildMounted := func(mw func(http.Handler) http.Handler) http.Handler {
		root := chi.NewRouter()
		root.Route("/router", func(sub chi.Router) {
			sub.Use(mw)
			sub.Get("/health/live", func(w http.ResponseWriter, _ *http.Request) { w.WriteHeader(http.StatusOK) })
			sub.Post("/messages", func(w http.ResponseWriter, _ *http.Request) { w.WriteHeader(http.StatusOK) })
		})
		return root
	}

	t.Run("platform fallback keeps health open and requires anchor for mutations", func(t *testing.T) {
		h := buildMounted(newRouterGate(routerapi.BasicAuthConfig{}, false, fakePlatformAuth))

		// Public probe remains unauthenticated.
		rec := httptest.NewRecorder()
		h.ServeHTTP(rec, httptest.NewRequest(http.MethodGet, "/router/health/live", nil))
		if rec.Code != http.StatusOK {
			t.Fatalf("health/live status = %d, want 200", rec.Code)
		}

		// Anonymous mutation refused 401.
		rec = httptest.NewRecorder()
		h.ServeHTTP(rec, httptest.NewRequest(http.MethodPost, "/router/messages", nil))
		if rec.Code != http.StatusUnauthorized {
			t.Fatalf("anonymous /router/messages = %d, want 401", rec.Code)
		}

		// Non-anchor bearer refused 403.
		req := httptest.NewRequest(http.MethodPost, "/router/messages", nil)
		req.Header.Set("Authorization", "Bearer client-tok")
		rec = httptest.NewRecorder()
		h.ServeHTTP(rec, req)
		if rec.Code != http.StatusForbidden {
			t.Fatalf("client-scoped /router/messages = %d, want 403", rec.Code)
		}

		// Anchor bearer permitted 200.
		req = httptest.NewRequest(http.MethodPost, "/router/messages", nil)
		req.Header.Set("Authorization", "Bearer anchor-tok")
		rec = httptest.NewRecorder()
		h.ServeHTTP(rec, req)
		if rec.Code != http.StatusOK {
			t.Fatalf("anchor /router/messages = %d, want 200", rec.Code)
		}
	})

	t.Run("no basic auth and no platform fails closed except public probes", func(t *testing.T) {
		h := buildMounted(newRouterGate(routerapi.BasicAuthConfig{}, false, nil))

		rec := httptest.NewRecorder()
		h.ServeHTTP(rec, httptest.NewRequest(http.MethodGet, "/router/health/live", nil))
		if rec.Code != http.StatusOK {
			t.Fatalf("health/live status = %d, want 200", rec.Code)
		}

		rec = httptest.NewRecorder()
		h.ServeHTTP(rec, httptest.NewRequest(http.MethodPost, "/router/messages", nil))
		if rec.Code != http.StatusUnauthorized {
			t.Fatalf("unconfigured /router/messages = %d, want 401", rec.Code)
		}
	})

	t.Run("AUTH_MODE=NONE allows opt-in pass-through", func(t *testing.T) {
		h := buildMounted(newRouterGate(routerapi.BasicAuthConfig{}, true, nil))
		rec := httptest.NewRecorder()
		h.ServeHTTP(rec, httptest.NewRequest(http.MethodPost, "/router/messages", nil))
		if rec.Code != http.StatusOK {
			t.Fatalf("AUTH_MODE=NONE /router/messages = %d, want 200", rec.Code)
		}
	})
}
