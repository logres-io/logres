package oauthapi

import (
	"context"
	"encoding/json"
	"errors"
	"log/slog"
	"net/http"
	"strings"

	"github.com/go-chi/chi/v5"

	"github.com/logres-io/logres/internal/platform/auth"
	"github.com/logres-io/logres/internal/platform/auth/accesstokenstore"
	"github.com/logres-io/logres/internal/platform/auth/authservice"
	"github.com/logres-io/logres/internal/platform/auth/grantstore"
	sharedauth "github.com/logres-io/logres/internal/platform/shared/auth"
)

// validateAccessToken validates either an opaque "fc_at_..." platform bearer
// token (via State.ValidateOpaqueToken) or a JWT access token (via State.Auth).
func (s *State) validateAccessToken(ctx context.Context, raw string) (*authservice.AccessTokenClaims, error) {
	if accesstokenstore.IsOpaqueToken(raw) {
		if s.ValidateOpaqueToken == nil {
			return nil, errors.New("opaque access tokens are not configured")
		}
		return s.ValidateOpaqueToken(ctx, raw)
	}
	return s.Auth.ValidateToken(raw)
}

// RegisterIntrospectRoutes mounts POST /oauth/introspect.
func (s *State) RegisterIntrospectRoutes(r chi.Router) {
	r.Post("/oauth/introspect", s.Introspect)
}

// RegisterRevokeRoutes mounts POST /oauth/revoke.
func (s *State) RegisterRevokeRoutes(r chi.Router) {
	r.Post("/oauth/revoke", s.Revoke)
}

// authenticateClientOrBearer authorizes a call to a protected OAuth
// endpoint (introspect/revoke) via either a valid Bearer access token or
// client credentials (Basic header / body). It returns the authenticated OAuth
// client, or the validated Bearer claims when the caller authenticated with a
// Bearer token, plus the error (nil = authorized).
// bearerAllowed=false refuses the Bearer path (client credentials only).
func (s *State) authenticateClientOrBearer(r *http.Request, clientIDBody, clientSecretBody string, bearerAllowed bool) (*auth.OAuthClient, *authservice.AccessTokenClaims, *oauthError) {
	if authHeader := r.Header.Get("Authorization"); authHeader != "" {
		if token := authservice.ExtractBearerToken(authHeader); token != "" {
			if !bearerAllowed {
				return nil, nil, newOAuthError(http.StatusUnauthorized, "invalid_client", "Client authentication required")
			}
			claims, err := s.validateAccessToken(r.Context(), token)
			if err != nil {
				return nil, nil, newOAuthError(http.StatusUnauthorized, "invalid_token", "Token is invalid or expired")
			}
			return nil, claims, nil
		}
		// A non-Bearer scheme (Basic ...) falls through to client auth.
	}
	client, errResp := s.authenticateClient(r, clientIDBody, clientSecretBody)
	if errResp != nil {
		return nil, nil, errResp
	}
	return client, nil, nil
}

// IntrospectResponse is the RFC 7662 result. Every field except `active`
// is omitted when absent.
type IntrospectResponse struct {
	Active        bool     `json:"active"`
	Sub           *string  `json:"sub,omitempty"`
	Scope         *string  `json:"scope,omitempty"`
	Tier          *string  `json:"tier,omitempty"`
	ClientID      *string  `json:"client_id,omitempty"`
	Email         *string  `json:"email,omitempty"`
	Name          *string  `json:"name,omitempty"`
	PrincipalType *string  `json:"type,omitempty"`
	Roles         []string `json:"roles,omitempty"`
	Exp           *int64   `json:"exp,omitempty"`
	Iat           *int64   `json:"iat,omitempty"`
	Iss           *string  `json:"iss,omitempty"`
	TokenType     *string  `json:"token_type,omitempty"`
}

// Introspect is POST /oauth/introspect (RFC 7662). It authenticates the
// caller, then echoes the token's claims when valid or {active:false}
// otherwise — always 200.
func (s *State) Introspect(w http.ResponseWriter, r *http.Request) {
	w.Header().Set("Cache-Control", "no-store")
	w.Header().Set("Pragma", "no-cache")
	if err := r.ParseForm(); err != nil {
		writeOAuthError(w, http.StatusBadRequest, "invalid_request", "Malformed form body")
		return
	}
	client, _, errResp := s.authenticateClientOrBearer(r, r.PostFormValue("client_id"), r.PostFormValue("client_secret"), !s.IntrospectClientAuthOnly)
	if errResp != nil {
		errResp.write(w)
		return
	}
	if client != nil && client.SecretRef == nil {
		writeOAuthError(w, http.StatusUnauthorized, "invalid_client", "Public clients cannot authenticate to the introspection endpoint")
		return
	}

	claims, err := s.validateAccessToken(r.Context(), r.PostFormValue("token"))
	if err != nil {
		// RFC 7662: an inactive/unknown token is reported, not errored.
		writeJSON(w, http.StatusOK, IntrospectResponse{Active: false})
		return
	}

	resp := IntrospectResponse{
		Active:        true,
		Sub:           new(claims.Subject),
		Tier:          new(claims.Tier),
		Email:         claims.Email,
		Name:          new(claims.Name),
		PrincipalType: new(claims.PrincipalType),
		Roles:         claims.Roles,
		Iss:           new(claims.Issuer),
		TokenType:     new("Bearer"),
	}
	// RFC 7662 `scope` carries the token's granted scopes (now permissions).
	if claims.Scope != "" {
		resp.Scope = new(claims.Scope)
	}
	if len(claims.Clients) > 0 {
		resp.ClientID = new(claims.Clients[0])
	}
	if claims.ExpiresAt != nil {
		resp.Exp = new(claims.ExpiresAt.Unix())
	}
	if claims.IssuedAt != nil {
		resp.Iat = new(claims.IssuedAt.Unix())
	}
	writeJSON(w, http.StatusOK, resp)
}

// Revoke is POST /oauth/revoke (RFC 7009). It authenticates the caller then
// revokes either an opaque access token ("fc_at_...") directly, or a refresh
// token (plus any opaque access tokens in that refresh token's family). Always
// responds 200 per RFC 7009.
func (s *State) Revoke(w http.ResponseWriter, r *http.Request) {
	if err := r.ParseForm(); err != nil {
		writeOAuthError(w, http.StatusBadRequest, "invalid_request", "Malformed form body")
		return
	}
	client, bearerClaims, errResp := s.authenticateClientOrBearer(r, r.PostFormValue("client_id"), r.PostFormValue("client_secret"), true)
	if errResp != nil {
		errResp.write(w)
		return
	}
	var bearerIsAdmin bool
	if client == nil {
		if bearerClaims == nil ||
			strings.HasPrefix(bearerClaims.Subject, portalSubjectPrefix) ||
			(bearerClaims.TokenUse != "" && bearerClaims.TokenUse != authservice.TokenUseAPI) {
			writeOAuthError(w, http.StatusUnauthorized, "invalid_token", "Token is not permitted to revoke platform tokens")
			return
		}
		bearerIsAdmin = s.isBearerAnchorIAMAdmin(r.Context(), bearerClaims)
	}

	rawToken := r.PostFormValue("token")
	if accesstokenstore.IsOpaqueToken(rawToken) {
		if s.AccessTokens != nil {
			tok, lookupErr := s.AccessTokens.Lookup(r.Context(), rawToken)
			if client != nil && !s.RevokeAnyClient {
				if client.SecretRef == nil {
					if lookupErr != nil || tok == nil || tok.OAuthClientID == "" || tok.OAuthClientID != client.ClientID {
						if tok != nil && tok.OAuthClientID != client.ClientID {
							slog.Warn("oauth revoke: public client rejected for unbound or foreign opaque access token",
								"caller_client", client.ClientID, "token_client", tok.OAuthClientID)
						}
						w.WriteHeader(http.StatusOK)
						return
					}
				} else if lookupErr == nil && tok != nil && tok.OAuthClientID != "" && tok.OAuthClientID != client.ClientID {
					slog.Warn("oauth revoke: opaque access token belongs to another client; not revoked",
						"caller_client", client.ClientID, "token_client", tok.OAuthClientID)
					w.WriteHeader(http.StatusOK)
					return
				}
			} else if client == nil && !bearerIsAdmin {
				if lookupErr != nil || tok == nil || tok.PrincipalID != bearerClaims.Subject {
					w.WriteHeader(http.StatusOK)
					return
				}
			}
			_, _ = s.AccessTokens.Revoke(r.Context(), rawToken)
		}
		w.WriteHeader(http.StatusOK)
		return
	}

	if s.RefreshTokens == nil {
		w.WriteHeader(http.StatusOK)
		return
	}

	// Refresh-token path (matched by hash). Best-effort; RFC 7009 mandates
	// 200 even when the token is unknown.
	tokenHash := grantstore.HashToken(rawToken)
	stored, findErr := s.RefreshTokens.FindByHash(r.Context(), tokenHash)
	if client != nil && !s.RevokeAnyClient {
		if client.SecretRef == nil {
			// Public clients have no secret, so they may only revoke refresh
			// tokens explicitly bound to their client_id (never unbound session
			// tokens or another client's tokens).
			if findErr != nil || stored == nil || stored.OAuthClientID == nil || *stored.OAuthClientID == "" || *stored.OAuthClientID != client.ClientID {
				if findErr == nil && stored != nil && (stored.OAuthClientID == nil || *stored.OAuthClientID != client.ClientID) {
					slog.Warn("oauth revoke: public client rejected for unbound or foreign refresh token",
						"caller_client", client.ClientID)
				}
				w.WriteHeader(http.StatusOK)
				return
			}
		} else if findErr == nil && stored != nil && stored.OAuthClientID != nil && *stored.OAuthClientID != client.ClientID {
			slog.Warn("oauth revoke: token belongs to another client; not revoked",
				"caller_client", client.ClientID, "token_client", *stored.OAuthClientID)
			w.WriteHeader(http.StatusOK)
			return
		}
	} else if client == nil && !bearerIsAdmin {
		if findErr != nil || stored == nil || stored.PrincipalID != bearerClaims.Subject {
			w.WriteHeader(http.StatusOK)
			return
		}
	}
	// The whole rotation family goes, not the presented token alone: a sibling
	// (issued within the replay leeway) or a successor would otherwise keep
	// refreshing after the client has signed out.
	if findErr == nil && stored != nil && stored.TokenFamily != nil && *stored.TokenFamily != "" {
		_, _ = s.RefreshTokens.RevokeAllInFamily(r.Context(), *stored.TokenFamily)
		if s.AccessTokens != nil {
			_, _ = s.AccessTokens.RevokeByFamily(r.Context(), *stored.TokenFamily)
		}
	} else {
		_, _ = s.RefreshTokens.RevokeByHash(r.Context(), tokenHash)
	}
	w.WriteHeader(http.StatusOK)
}

func (s *State) isBearerAnchorIAMAdmin(ctx context.Context, claims *authservice.AccessTokenClaims) bool {
	if claims == nil || claims.Tier != "ANCHOR" {
		return false
	}
	var perms []string
	if claims.Scope != "" {
		perms = strings.Fields(claims.Scope)
	} else if s.FlattenPermissions != nil && len(claims.Roles) > 0 {
		if flattened, err := s.FlattenPermissions(ctx, claims.Roles); err == nil {
			perms = flattened
		}
	}
	return sharedauth.Grants(perms, "platform:iam:user:update")
}

// writeJSON renders v with the given status and Content-Type, without the
// no-store cache headers the token endpoint adds (introspect/revoke
// responses are cacheable per their RFCs).
func writeJSON(w http.ResponseWriter, status int, v any) {
	w.Header().Set("Content-Type", "application/json")
	w.WriteHeader(status)
	_ = json.NewEncoder(w).Encode(v)
}
