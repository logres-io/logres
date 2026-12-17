package bridge

import (
	"context"
	"encoding/json"
	"log/slog"
	"net/http"
	"strings"
)

// rejectionClaims is the identity subset of a verified upstream id_token that
// is logged when the callback rejects the login, so an operator can see what
// the IdP actually returned without access to the IdP's own sign-in logs.
// Only identity claims: no roles, groups, tokens or other payload.
type rejectionClaims struct {
	IdentityProviderID string
	Email              string
	PreferredUsername  string
	UPN                string
	OID                string
	TID                string
	Name               string
	EmailVerified      string
}

// asMap is the claims keyed by their id_token names (loginattempt.IdPClaimKeys).
func (c rejectionClaims) asMap() map[string]string {
	return map[string]string{
		"email": c.Email, "preferred_username": c.PreferredUsername, "upn": c.UPN,
		"oid": c.OID, "tid": c.TID, "name": c.Name, "email_verified": c.EmailVerified,
	}
}

type rejectionClaimsKey struct{}

func withRejectionClaims(ctx context.Context, c rejectionClaims) context.Context {
	return context.WithValue(ctx, rejectionClaimsKey{}, c)
}

func rejectionClaimsFrom(ctx context.Context) (rejectionClaims, bool) {
	c, ok := ctx.Value(rejectionClaimsKey{}).(rejectionClaims)
	return c, ok
}

// logSSORejection writes one WARN line for an OIDC callback rejected after the
// id_token was verified: the requested email, the reason and the identity
// claims the IdP returned. Rejections before verification carry no claims in
// the context and are not logged here (their claims are untrusted).
func logSSORejection(r *http.Request, isPortal bool, loginState *OIDCLoginState, reason string) {
	c, ok := rejectionClaimsFrom(r.Context())
	if !ok {
		return
	}
	requested := ""
	domain := ""
	if loginState != nil {
		if loginState.ExpectedEmail != nil {
			requested = *loginState.ExpectedEmail
		}
		domain = loginState.EmailDomain
	}
	slog.WarnContext(r.Context(), "SSO login rejected",
		"reason", reason,
		"requested_email", requested,
		"login_domain", domain,
		"identity_provider", c.IdentityProviderID,
		"portal", isPortal,
		"claim_email", c.Email,
		"claim_preferred_username", c.PreferredUsername,
		"claim_upn", c.UPN,
		"claim_oid", c.OID,
		"claim_tid", c.TID,
		"claim_name", c.Name,
		"claim_email_verified", c.EmailVerified,
	)
}

// rawClaimString renders a raw JSON claim for logging: a JSON string is
// unquoted; absent or null is empty; any other JSON value is kept as-is
// (bounded).
func rawClaimString(raw json.RawMessage) string {
	t := strings.TrimSpace(string(raw))
	if t == "" || t == "null" {
		return ""
	}
	var s string
	if json.Unmarshal(raw, &s) == nil {
		return s
	}
	if len(t) > 256 {
		t = t[:256]
	}
	return t
}
