package outbox

import (
	"crypto/sha256"
	"crypto/subtle"
	"encoding/json"
	"fmt"
	"net"
	"net/http"
	"strings"

	"github.com/go-chi/chi/v5"

	"github.com/logres-io/logres/internal/envutil"
)

// EnvAdminAuthToken names the environment variable holding the optional bearer
// token required by the outbox operational admin HTTP listener.
const EnvAdminAuthToken = "FC_OUTBOX_ADMIN_AUTH_TOKEN"

// AdminAuthTokenFromEnv returns the configured outbox admin bearer token, or "".
func AdminAuthTokenFromEnv() string { return envutil.Get(EnvAdminAuthToken) }

// AdminOptions configures caller authentication on [Processor.AdminHandlerWithOptions].
type AdminOptions struct {
	// AuthToken, when non-empty, requires "Authorization: Bearer <AuthToken>"
	// on admin HTTP requests. When empty, unauthenticated requests are accepted
	// only on loopback listeners (see CheckAdminBind), while browser cross-origin
	// state-changing requests are still blocked by CrossOriginProtection.
	AuthToken string
}

// CheckAdminBind refuses to serve the outbox admin API on a non-loopback
// address without a bearer token. addr is "host:port" (an empty host means all
// interfaces).
func CheckAdminBind(addr, token string) error {
	if token != "" {
		return nil
	}
	host := addr
	if h, _, err := net.SplitHostPort(addr); err == nil {
		host = h
	}
	if isLoopbackAdminHost(host) {
		return nil
	}
	shown := host
	if shown == "" {
		shown = "(all interfaces)"
	}
	return fmt.Errorf("refusing to serve outbox admin API on %s without authentication: set %s to a bearer token "+
		"callers must send as 'Authorization: Bearer <token>', or bind a loopback address such as 127.0.0.1",
		shown, EnvAdminAuthToken)
}

func isLoopbackAdminHost(host string) bool {
	host = strings.Trim(host, "[]")
	if strings.EqualFold(host, "localhost") {
		return true
	}
	ip := net.ParseIP(host)
	return ip != nil && ip.IsLoopback()
}

// AdminHandler returns an HTTP handler exposing the operational state machine so
// an operator can inspect message-group states and pause / resume / unblock /
// skip a group. StartOutboxProcessor serves it on FC_OUTBOX_ADMIN_PORT when set,
// making the GroupDistributor's programmatic controls operable over HTTP:
//
//	GET  /outbox/groups               — non-default (Paused/Blocked) group states
//	GET  /outbox/groups/blocked       — Blocked groups only
//	GET  /outbox/holds                — groups/types/rows waiting out a 429 or a retryable failure,
//	                                    the rate-limit holds per type (rateLimits) and the rows
//	                                    refused with a 429 since start (rateLimitedRows)
//	GET  /outbox/claim-order          — the order claims take pending rows in: "age" (oldest
//	                                    first) or "group" (message groups by name; Postgres
//	                                    without the age index), "" not decided yet
//	POST /outbox/groups/{group}/pause
//	POST /outbox/groups/{group}/resume
//	POST /outbox/groups/{group}/unblock  — clear + re-queue the poison (retry)
//	POST /outbox/groups/{group}/skip     — clear + leave the poison failed (marked skipped)
func (p *Processor) AdminHandler() http.Handler {
	return p.AdminHandlerWithOptions(AdminOptions{AuthToken: p.cfg.AdminAuthToken})
}

// AdminHandlerWithOptions returns the outbox operational admin HTTP handler
// protected by browser cross-origin protection on mutating POST endpoints and
// optional constant-time bearer authentication when opts.AuthToken != "".
func (p *Processor) AdminHandlerWithOptions(opts AdminOptions) http.Handler {
	r := chi.NewRouter()
	r.Get("/outbox/groups", func(w http.ResponseWriter, _ *http.Request) {
		writeAdminJSON(w, http.StatusOK, map[string]any{"groups": p.GroupStates()})
	})
	r.Get("/outbox/groups/blocked", func(w http.ResponseWriter, _ *http.Request) {
		writeAdminJSON(w, http.StatusOK, map[string]any{"blocked": p.BlockedGroups()})
	})
	r.Get("/outbox/holds", func(w http.ResponseWriter, _ *http.Request) {
		writeAdminJSON(w, http.StatusOK, map[string]any{
			"holds":           p.Holds(),
			"rateLimits":      p.RateLimitHolds(),
			"rateLimitedRows": p.RateLimited(),
		})
	})
	r.Get("/outbox/claim-order", func(w http.ResponseWriter, _ *http.Request) {
		writeAdminJSON(w, http.StatusOK, map[string]any{"claimOrder": p.ClaimOrder()})
	})

	cop := http.NewCrossOriginProtection()
	cop.SetDenyHandler(http.HandlerFunc(func(w http.ResponseWriter, _ *http.Request) {
		writeAdminJSON(w, http.StatusForbidden, map[string]string{"error": "cross-origin request forbidden"})
	}))

	r.Group(func(mut chi.Router) {
		mut.Use(cop.Handler)
		mut.Post("/outbox/groups/{group}/pause", func(w http.ResponseWriter, req *http.Request) {
			p.PauseGroup(chi.URLParam(req, "group"))
			writeAdminJSON(w, http.StatusOK, map[string]string{"status": "PAUSED"})
		})
		mut.Post("/outbox/groups/{group}/resume", func(w http.ResponseWriter, req *http.Request) {
			p.ResumeGroup(chi.URLParam(req, "group"))
			writeAdminJSON(w, http.StatusOK, map[string]string{"status": "RUNNING"})
		})
		mut.Post("/outbox/groups/{group}/unblock", func(w http.ResponseWriter, req *http.Request) {
			ok, err := p.UnblockGroup(req.Context(), chi.URLParam(req, "group"))
			writeAdminOutcome(w, ok, err, "UNBLOCKED")
		})
		mut.Post("/outbox/groups/{group}/skip", func(w http.ResponseWriter, req *http.Request) {
			ok, err := p.SkipGroup(req.Context(), chi.URLParam(req, "group"))
			writeAdminOutcome(w, ok, err, "SKIPPED")
		})
	})

	return requireAdminBearerToken(opts.AuthToken, r)
}

func requireAdminBearerToken(token string, next http.Handler) http.Handler {
	if token == "" {
		return next
	}
	want := sha256.Sum256([]byte(token))
	return http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		h := r.Header.Get("Authorization")
		scheme, got, ok := strings.Cut(h, " ")
		okScheme := ok && strings.EqualFold(scheme, "Bearer")
		have := sha256.Sum256([]byte(strings.TrimSpace(got)))
		if !okScheme || subtle.ConstantTimeCompare(have[:], want[:]) != 1 {
			w.Header().Set("WWW-Authenticate", `Bearer realm="flowcatalyst-outbox-admin"`)
			writeAdminJSON(w, http.StatusUnauthorized, map[string]string{"error": "unauthorized"})
			return
		}
		next.ServeHTTP(w, r)
	})
}

// writeAdminOutcome answers an unblock/skip: 404 when the group is not blocked, 500 when the
// operator's decision could not be stored (the group stays blocked), else the new status.
func writeAdminOutcome(w http.ResponseWriter, ok bool, err error, status string) {
	switch {
	case !ok:
		writeAdminJSON(w, http.StatusNotFound, map[string]string{"error": "group not blocked"})
	case err != nil:
		writeAdminJSON(w, http.StatusInternalServerError, map[string]string{"error": err.Error()})
	default:
		writeAdminJSON(w, http.StatusOK, map[string]string{"status": status})
	}
}

func writeAdminJSON(w http.ResponseWriter, status int, v any) {
	w.Header().Set("Content-Type", "application/json")
	w.WriteHeader(status)
	_ = json.NewEncoder(w).Encode(v)
}
