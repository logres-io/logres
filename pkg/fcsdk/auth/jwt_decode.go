package auth

import (
	"encoding/base64"
	"encoding/json"
	"errors"
	"fmt"
	"strconv"
	"strings"

	"github.com/lestrrat-go/jwx/v4/jwt"

	"github.com/logres-io/go-sdk/internal/compactjws"
)

// decodeAccessTokenClaims pulls the payload out of a JWT string and
// unmarshals it as AccessTokenClaims. The token MUST already be verified
// and validated by jwx for signature and standard claims; this helper
// also guards against OIDC ID-token replay on marker-less tokens.
func decodeAccessTokenClaims(token string) (AccessTokenClaims, error) {
	var claims AccessTokenClaims
	parts := strings.SplitN(token, ".", 3)
	if len(parts) != 3 {
		return claims, newErr(KindInvalidToken, "JWT does not have three segments")
	}
	payload, err := base64.RawURLEncoding.DecodeString(parts[1])
	if err != nil {
		return claims, newErr(KindInvalidToken, "decode payload: "+err.Error())
	}
	if err := json.Unmarshal(payload, &claims); err != nil {
		return claims, newErr(KindInvalidToken, "parse claims: "+err.Error())
	}
	// OIDC ID-token replay guard (matching Laravel and TypeScript SDKs):
	// marker-less tokens (token_use == "") carrying ID-token claims must not
	// be accepted as access tokens.
	if claims.TokenUse == "" {
		var raw map[string]json.RawMessage
		if err := json.Unmarshal(payload, &raw); err == nil {
			for _, idClaim := range []string{"nonce", "at_hash", "auth_time"} {
				if _, exists := raw[idClaim]; exists {
					return claims, newErr(KindInvalidToken, "ID token cannot be used as an access token")
				}
			}
		}
	}
	return claims, nil
}

// validateAccessTokenUse enforces the token_use allowlist ("api", "identity", "")
// and optional RequireAPIToken strict mode ("api" only).
func validateAccessTokenUse(claims AccessTokenClaims, requireAPIToken bool) error {
	// Only an API/identity credential is an authority for an application backend:
	// an ALLOWLIST ("api", "identity", or no marker on older tokens). Field and
	// any future token class are refused rather than treated as empty-authority.
	if claims.TokenUse != "" && claims.TokenUse != "api" && claims.TokenUse != "identity" {
		return newErr(KindInvalidToken, "token_use "+claims.TokenUse+" is not an API credential")
	}
	if requireAPIToken && claims.TokenUse != "api" {
		return newErr(KindInvalidToken, fmt.Sprintf("token_use %q is not an API credential (RequireAPIToken requires \"api\")", claims.TokenUse))
	}
	return nil
}

// checkSpelling refuses a token that is not three segments of canonical
// base64url: the spelling the platform issues, and the only one it accepts
// (docs/wire-contract.md, Authentication, "Token spelling").
func checkSpelling(token string) *Error {
	if err := compactjws.Check(token); err != nil {
		return newErr(KindInvalidToken, "token is not spelled as issued: "+err.Error())
	}
	return nil
}

// mapJWXError translates a jwx parse/validate/verify failure into our
// Error taxonomy. We surface TokenExpired separately so callers can
// distinguish refresh-needed from outright-bad-token.
func mapJWXError(err error) *Error {
	if err == nil {
		return nil
	}
	if errors.Is(err, jwt.TokenExpiredError{}) {
		return ErrTokenExpired
	}
	return newErr(KindInvalidToken, err.Error())
}

// stripBearer removes a leading "Bearer " from an Authorization header
// value, returning the bare token. Returns InvalidToken if the prefix
// is missing.
func stripBearer(authHeader string) (string, *Error) {
	const prefix = "Bearer "
	if !strings.HasPrefix(authHeader, prefix) {
		return "", newErr(KindInvalidToken, "missing 'Bearer ' prefix")
	}
	return authHeader[len(prefix):], nil
}

// allowedAccessTokenAlgs are the JWS algorithms a platform access token may
// carry. Anything else is refused before key lookup.
var allowedAccessTokenAlgs = map[string]bool{"RS256": true, "EdDSA": true, "ML-DSA-65": true}

// checkAlgorithm refuses a token whose protected-header alg is not on the
// allow-list. The token has already passed checkSpelling.
// It returns the header's kid ("" when absent).
func checkAlgorithm(token string) (string, *Error) {
	head, _, _ := strings.Cut(token, ".")
	raw, err := base64.RawURLEncoding.DecodeString(head)
	if err != nil {
		return "", newErr(KindInvalidToken, "token header is not base64url")
	}
	var h struct {
		Alg string `json:"alg"`
		Kid string `json:"kid"`
	}
	if err := json.Unmarshal(raw, &h); err != nil {
		return "", newErr(KindInvalidToken, "token header is not JSON")
	}
	if !allowedAccessTokenAlgs[h.Alg] {
		return "", newErr(KindInvalidToken, "token alg "+strconv.Quote(h.Alg)+" is not accepted (RS256, EdDSA and ML-DSA-65 only)")
	}
	return h.Kid, nil
}
