//go:build integration

package login

import (
	"net/http"
	"strings"
	"testing"

	"github.com/go-chi/chi/v5"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/auth/loginbackoff"
	"github.com/logres-io/logres/internal/platform/loginattempt"
	"github.com/logres-io/logres/internal/testpg"
)

// Failed sign-ins are slowed down whatever else the request carries. The
// client id is stored with the attempt, cut to its column: one whose cut splits
// a character, or that holds a NUL, once made the attempt impossible to store,
// so guesses sent with it were never counted.
func TestLogin_AClientIDCannotKeepFailuresFromCounting(t *testing.T) {
	for name, clientID := range map[string]string{
		"none":             "",
		"split by the cut": strings.Repeat("é", 500),
		"with a NUL":       "app\x00",
	} {
		t.Run(name, func(t *testing.T) {
			base := newForceChangeRig(t)
			cfg := base.cfg
			cfg.LoginAttempts = loginattempt.NewRepository(testpg.Pool(t))
			cfg.BackoffPolicy = loginbackoff.PolicyFromEnv()
			r := chi.NewRouter()
			New(cfg).RegisterPublicRoutes(r)
			base.router = r
			email := "guessed@" + mfaSlug(name) + ".backoff.example.test"
			(&factorRig{forceChangeRig: base}).newUser(t, email, factorPassword, false)

			var codes []int
			for range cfg.BackoffPolicy.FreeAttempts + 2 {
				rec, _ := base.postJSON(t, "/auth/login", map[string]any{"email": email, "password": "wrong", "oauthClientId": clientID})
				codes = append(codes, rec.Code)
			}
			require.Equal(t, http.StatusUnauthorized, codes[0])
			assert.Equal(t, http.StatusTooManyRequests, codes[len(codes)-1], "%v", codes)
		})
	}
}
