package outbox

import (
	"net/http"
	"net/http/httptest"
	"testing"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"
)

func TestCheckAdminBind(t *testing.T) {
	assert.NoError(t, CheckAdminBind("127.0.0.1:9090", ""))
	assert.NoError(t, CheckAdminBind("[::1]:9090", ""))
	assert.NoError(t, CheckAdminBind("localhost:9090", ""))

	assert.Error(t, CheckAdminBind("0.0.0.0:9090", ""))
	assert.Error(t, CheckAdminBind(":9090", ""))
	assert.Error(t, CheckAdminBind("10.0.0.5:9090", ""))

	assert.NoError(t, CheckAdminBind("0.0.0.0:9090", "secret-admin-token"))
	assert.NoError(t, CheckAdminBind(":9090", "secret-admin-token"))
}

func TestAdminHandler_CrossOriginProtectionAndBearerAuth(t *testing.T) {
	repo := &stubRepo{}
	cfg := DefaultConfig()
	cfg.PlatformURL = "http://127.0.0.1:1"
	p := NewProcessor(cfg, repo)

	t.Run("unauthenticated loopback handler blocks cross-origin POSTs while allowing non-browser/same-origin", func(t *testing.T) {
		h := p.AdminHandler()

		// Cross-origin browser POST (Sec-Fetch-Site: cross-site) -> 403 Forbidden.
		crossReq := httptest.NewRequest(http.MethodPost, "http://127.0.0.1:9090/outbox/groups/orders/pause", nil)
		crossReq.Header.Set("Sec-Fetch-Site", "cross-site")
		crossRec := httptest.NewRecorder()
		h.ServeHTTP(crossRec, crossReq)
		assert.Equal(t, http.StatusForbidden, crossRec.Code)
		assert.Empty(t, p.GroupStates(), "cross-origin POST must not mutate group state")

		// Mismatched Origin header without Sec-Fetch-Site -> 403 Forbidden.
		originReq := httptest.NewRequest(http.MethodPost, "http://127.0.0.1:9090/outbox/groups/orders/pause", nil)
		originReq.Header.Set("Origin", "https://evil.example.com")
		originRec := httptest.NewRecorder()
		h.ServeHTTP(originRec, originReq)
		assert.Equal(t, http.StatusForbidden, originRec.Code)
		assert.Empty(t, p.GroupStates())

		// Non-browser / CLI POST (no Origin/Sec-Fetch-Site) with empty token -> 200 OK.
		cliReq := httptest.NewRequest(http.MethodPost, "http://127.0.0.1:9090/outbox/groups/orders/pause", nil)
		cliRec := httptest.NewRecorder()
		h.ServeHTTP(cliRec, cliReq)
		assert.Equal(t, http.StatusOK, cliRec.Code)
		require.Len(t, p.GroupStates(), 1)
		assert.Equal(t, GroupPaused, p.GroupStates()[0].Status)

		// Same-origin browser POST -> 200 OK.
		resumeReq := httptest.NewRequest(http.MethodPost, "http://127.0.0.1:9090/outbox/groups/orders/resume", nil)
		resumeReq.Header.Set("Sec-Fetch-Site", "same-origin")
		resumeReq.Header.Set("Origin", "http://127.0.0.1:9090")
		resumeRec := httptest.NewRecorder()
		h.ServeHTTP(resumeRec, resumeReq)
		assert.Equal(t, http.StatusOK, resumeRec.Code)
		assert.Empty(t, p.GroupStates())
	})

	t.Run("configured AuthToken enforces constant-time Bearer token on GET and POST", func(t *testing.T) {
		h := p.AdminHandlerWithOptions(AdminOptions{AuthToken: "top-secret-token"})

		// Missing header -> 401.
		rec := httptest.NewRecorder()
		h.ServeHTTP(rec, httptest.NewRequest(http.MethodGet, "/outbox/groups", nil))
		assert.Equal(t, http.StatusUnauthorized, rec.Code)
		assert.Contains(t, rec.Header().Get("WWW-Authenticate"), "Bearer")

		// Wrong token -> 401.
		badReq := httptest.NewRequest(http.MethodPost, "/outbox/groups/g1/pause", nil)
		badReq.Header.Set("Authorization", "Bearer wrong-token")
		badRec := httptest.NewRecorder()
		h.ServeHTTP(badRec, badReq)
		assert.Equal(t, http.StatusUnauthorized, badRec.Code)

		// Correct token -> 200.
		okReq := httptest.NewRequest(http.MethodPost, "/outbox/groups/g1/pause", nil)
		okReq.Header.Set("Authorization", "Bearer top-secret-token")
		okRec := httptest.NewRecorder()
		h.ServeHTTP(okRec, okReq)
		assert.Equal(t, http.StatusOK, okRec.Code)
	})
}
