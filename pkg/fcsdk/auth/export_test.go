package auth

import "time"

// SetRefetchInterval replaces the on-demand JWKS fetch rate limit. Test-only.
func (v *TokenValidator) SetRefetchInterval(d time.Duration) { v.cache.refetchEvery = d }

// SetRefetchInterval replaces the on-demand JWKS fetch rate limit. Test-only.
func (v *FieldTokenVerifier) SetRefetchInterval(d time.Duration) { v.cache.refetchEvery = d }
