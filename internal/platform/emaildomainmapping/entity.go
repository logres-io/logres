// Package emaildomainmapping maps email domains to IDPs at signup; it
// carries optional client grants and 2FA
// policy applied to users who sign up via that domain. Role-sync config lives
// on the identity provider (identityprovider package), not here.
package emaildomainmapping

import (
	"time"

	"github.com/logres-io/logres/internal/ids"
	"github.com/logres-io/logres/internal/tsid"
)

// ScopeType is the scope at which a mapping operates.
type ScopeType string

const (
	ScopeAnchor  ScopeType = "ANCHOR"
	ScopePartner ScopeType = "PARTNER"
	ScopeClient  ScopeType = "CLIENT"
)

// ParseScopeType parses a stored/wire scope value. Returns ok=false for
// anything other than ANCHOR, PARTNER, or CLIENT — callers MUST reject on
// ok=false rather than coerce an unrecognised value to ANCHOR (X-06: a loud
// read error, never a silent default — and ANCHOR is the MOST privileged
// scope, so a coerced default here would be a privilege-escalation bug, not
// just a display bug). Follows the (T, bool) shape of
// common.ParseOutboxItemType.
func ParseScopeType(s string) (ScopeType, bool) {
	switch ScopeType(s) {
	case ScopeAnchor, ScopePartner, ScopeClient:
		return ScopeType(s), true
	default:
		return "", false
	}
}

// MFAMethod is a second-factor mechanism a domain may permit.
type MFAMethod string

const (
	// MFATOTP is a virtual-device authenticator (RFC 6238 TOTP).
	MFATOTP MFAMethod = "TOTP"
	// MFAEmailPin is a one-time numeric PIN delivered by email.
	MFAEmailPin MFAMethod = "EMAIL_PIN"
)

// ValidMFAMethod reports whether s is a known second-factor mechanism.
func ValidMFAMethod(s string) bool {
	switch MFAMethod(s) {
	case MFATOTP, MFAEmailPin:
		return true
	default:
		return false
	}
}

// EmailDomainMapping is the aggregate root.
type EmailDomainMapping struct {
	ID                   string        `json:"id"`
	EmailDomain          string        `json:"emailDomain"`
	IdentityProviderID   string        `json:"identityProviderId"`
	ScopeType            ScopeType     `json:"scopeType"`
	PrimaryClientID      *ids.ClientID `json:"primaryClientId,omitempty"`
	AdditionalClientIDs  []string      `json:"additionalClientIds"`
	GrantedClientIDs     []string      `json:"grantedClientIds"`
	RequiredOIDCTenantID *string       `json:"requiredOidcTenantId,omitempty"`
	// 2FA enforcement (internal-auth domains only; inert for OIDC domains).
	Require2FA bool `json:"require2fa"`
	// Allowed2FAMethods is the set of permitted mechanisms ("TOTP",
	// "EMAIL_PIN"). Must be non-empty when Require2FA is true.
	Allowed2FAMethods []string `json:"allowed2faMethods"`
	// RememberDeviceEnabled lets users skip the challenge on a remembered
	// browser for RememberDeviceDays. Only meaningful when Require2FA.
	RememberDeviceEnabled bool `json:"rememberDeviceEnabled"`
	RememberDeviceDays    int  `json:"rememberDeviceDays"`
	// MatchRequestedEmail (SSO domains) refuses a login when the IdP returns
	// an identity other than the email requested for it (typed, or an app's
	// login_hint): neither its email nor its preferred_username claim
	// matches. On by default. Turning it off suits domains whose people
	// share browsers or hold several accounts in one directory; the account
	// is still resolved only from the verified id_token, never the request.
	MatchRequestedEmail bool `json:"matchRequestedEmail"`
	// ForceIDPLogin (SSO domains) sends OIDC prompt=login, so the IdP asks
	// for credentials even when the browser has a session there. Off by
	// default.
	ForceIDPLogin bool `json:"forceIdpLogin"`
	// AutoCreateUsers (SSO domains) creates a user just in time when someone
	// with no account signs in through the domain's provider. Off by default
	// (migration 202): a person must be created or invited first.
	// Provider-direct portal sign-ins are not affected.
	AutoCreateUsers bool      `json:"autoCreateUsers"`
	CreatedAt       time.Time `json:"createdAt"`
	UpdatedAt       time.Time `json:"updatedAt"`
}

// IDStr satisfies usecase.HasID.
func (e EmailDomainMapping) IDStr() string { return e.ID }

// New constructs a mapping with a fresh TSID and empty junction slices.
func New(emailDomain, identityProviderID string, scope ScopeType) *EmailDomainMapping {
	now := time.Now().UTC()
	return &EmailDomainMapping{
		ID:                  tsid.Generate(tsid.EmailDomainMapping),
		EmailDomain:         emailDomain,
		IdentityProviderID:  identityProviderID,
		ScopeType:           scope,
		AdditionalClientIDs: []string{},
		GrantedClientIDs:    []string{},
		Allowed2FAMethods:   []string{},
		RememberDeviceDays:  30,
		MatchRequestedEmail: true,
		CreatedAt:           now,
		UpdatedAt:           now,
	}
}
