// dto.go contains the wire-format types for the email_domain_mapping API.
package api

import (
	"encoding/json"

	"github.com/danielgtaylor/huma/v2"

	"github.com/logres-io/logres/internal/ids"
	"github.com/logres-io/logres/internal/platform/emaildomainmapping"
	"github.com/logres-io/logres/internal/platform/emaildomainmapping/operations"
	"github.com/logres-io/logres/internal/platform/shared/httpcompat"
	"github.com/logres-io/logres/internal/platform/shared/jsontime"
)

// CreateMappingRequest is the wire body for POST /api/email-domain-mappings.
type CreateMappingRequest struct {
	EmailDomain          string   `json:"emailDomain" doc:"DNS-like email domain (e.g. example.com)"`
	IdentityProviderID   string   `json:"identityProviderId"`
	ScopeType            string   `json:"scopeType" doc:"Scope of mapping (ANCHOR, PARTNER, CLIENT)"`
	PrimaryClientID      *string  `json:"primaryClientId,omitempty"`
	AdditionalClientIDs  []string `json:"additionalClientIds,omitempty"`
	GrantedClientIDs     []string `json:"grantedClientIds,omitempty"`
	RequiredOIDCTenantID *string  `json:"requiredOidcTenantId,omitempty"`
	// 2FA enforcement for internal-auth users of this domain. All optional
	// (default false / empty) — OIDC-domain creates omit them entirely.
	Require2FA            bool     `json:"require2fa,omitempty"`
	Allowed2FAMethods     []string `json:"allowed2faMethods,omitempty" doc:"Permitted 2FA methods (TOTP, EMAIL_PIN). ≥1 required when require2fa is set."`
	RememberDeviceEnabled bool     `json:"rememberDeviceEnabled,omitempty"`
	RememberDeviceDays    int      `json:"rememberDeviceDays,omitempty"`
	// SSO login options (OIDC domains).
	MatchRequestedEmail *bool `json:"matchRequestedEmail,omitempty" doc:"Refuse an SSO login when the identity provider returns a user other than the requested email (typed, or an app's login_hint). Default true."`
	ForceIDPLogin       bool  `json:"forceIdpLogin,omitempty" doc:"Send OIDC prompt=login so the identity provider asks for credentials even when it already has a session. Default false."`
	AutoCreateUsers     bool  `json:"autoCreateUsers,omitempty" doc:"Create a user on first SSO sign-in when the person has no account. Default false: users must be created or invited first."`
}

func (r CreateMappingRequest) toCommand() operations.CreateCommand {
	return operations.CreateCommand{
		EmailDomain:           r.EmailDomain,
		IdentityProviderID:    r.IdentityProviderID,
		ScopeType:             r.ScopeType,
		PrimaryClientID:       r.PrimaryClientID,
		AdditionalClientIDs:   r.AdditionalClientIDs,
		GrantedClientIDs:      r.GrantedClientIDs,
		RequiredOIDCTenantID:  r.RequiredOIDCTenantID,
		Require2FA:            r.Require2FA,
		Allowed2FAMethods:     r.Allowed2FAMethods,
		RememberDeviceEnabled: r.RememberDeviceEnabled,
		RememberDeviceDays:    r.RememberDeviceDays,
		MatchRequestedEmail:   r.MatchRequestedEmail,
		ForceIDPLogin:         r.ForceIDPLogin,
		AutoCreateUsers:       r.AutoCreateUsers,
	}
}

// UpdateMappingRequest is the wire body for PUT /api/email-domain-mappings/{id}.
// The identity provider is not updatable here — re-pointing a domain goes
// through POST /api/email-domain-mappings/{id}/move-provider, which applies
// the direction-specific side effects.
//
// primaryClientId and requiredOidcTenantId tell an absent member from an
// explicit null: absent leaves the stored value, null (or "") clears it.
// They used to be plain pointers, which cannot tell the two apart, so any
// update that did not resend them — a 2FA toggle, say — silently cleared the
// mapping's primary client (owner decision #38).
type UpdateMappingRequest struct {
	PrimaryClientID       nullableString `json:"primaryClientId,omitzero"`
	AdditionalClientIDs   []string       `json:"additionalClientIds,omitempty"`
	GrantedClientIDs      []string       `json:"grantedClientIds,omitempty"`
	RequiredOIDCTenantID  nullableString `json:"requiredOidcTenantId,omitzero"`
	Require2FA            *bool          `json:"require2fa,omitempty"`
	Allowed2FAMethods     []string       `json:"allowed2faMethods,omitempty"`
	RememberDeviceEnabled *bool          `json:"rememberDeviceEnabled,omitempty"`
	RememberDeviceDays    *int           `json:"rememberDeviceDays,omitempty"`
	MatchRequestedEmail   *bool          `json:"matchRequestedEmail,omitempty" doc:"Refuse an SSO login when the identity provider returns a user other than the requested email. Absent leaves it unchanged."`
	ForceIDPLogin         *bool          `json:"forceIdpLogin,omitempty" doc:"Send OIDC prompt=login to the identity provider. Absent leaves it unchanged."`
	AutoCreateUsers       *bool          `json:"autoCreateUsers,omitempty" doc:"Create a user on first SSO sign-in when the person has no account. Absent leaves it unchanged."`
}

func (r UpdateMappingRequest) toCommand(id string) operations.UpdateCommand {
	return operations.UpdateCommand{
		ID:                    id,
		PrimaryClientID:       r.PrimaryClientID.update(),
		AdditionalClientIDs:   r.AdditionalClientIDs,
		GrantedClientIDs:      r.GrantedClientIDs,
		RequiredOIDCTenantID:  r.RequiredOIDCTenantID.update(),
		Require2FA:            r.Require2FA,
		Allowed2FAMethods:     r.Allowed2FAMethods,
		RememberDeviceEnabled: r.RememberDeviceEnabled,
		RememberDeviceDays:    r.RememberDeviceDays,
		MatchRequestedEmail:   r.MatchRequestedEmail,
		ForceIDPLogin:         r.ForceIDPLogin,
		AutoCreateUsers:       r.AutoCreateUsers,
	}
}

// nullableString is a string member that tells absent (Set false) from an
// explicit null (Set true, Value nil). Documented to the OpenAPI contract as
// a plain string, exactly as the *string it replaces was.
type nullableString struct {
	Set   bool
	Value *string
}

// UnmarshalJSON runs only when the member is present: null or a string.
func (n *nullableString) UnmarshalJSON(b []byte) error {
	n.Set = true
	if string(b) == "null" {
		n.Value = nil
		return nil
	}
	var s string
	if err := json.Unmarshal(b, &s); err != nil {
		return err
	}
	n.Value = &s
	return nil
}

// Schema keeps the member's contract a plain string.
func (nullableString) Schema(huma.Registry) *huma.Schema {
	return &huma.Schema{Type: "string"}
}

// update is the command's tri-state for the member: nil leaves the stored
// value, a pointer to "" clears it, anything else sets it.
func (n nullableString) update() *string {
	if !n.Set {
		return nil
	}
	if n.Value == nil {
		return new("")
	}
	return n.Value
}

// MappingResponse mirrors emaildomainmapping.EmailDomainMapping.
type MappingResponse struct {
	ID                    string          `json:"id"`
	EmailDomain           string          `json:"emailDomain"`
	IdentityProviderID    string          `json:"identityProviderId"`
	IdentityProviderName  *string         `json:"identityProviderName,omitempty"`
	ScopeType             string          `json:"scopeType"`
	PrimaryClientID       *string         `json:"primaryClientId,omitempty"`
	AdditionalClientIDs   []string        `json:"additionalClientIds"`
	GrantedClientIDs      []string        `json:"grantedClientIds"`
	RequiredOIDCTenantID  *string         `json:"requiredOidcTenantId,omitempty"`
	Require2FA            bool            `json:"require2fa"`
	Allowed2FAMethods     []string        `json:"allowed2faMethods"`
	RememberDeviceEnabled bool            `json:"rememberDeviceEnabled"`
	RememberDeviceDays    int             `json:"rememberDeviceDays"`
	MatchRequestedEmail   bool            `json:"matchRequestedEmail"`
	ForceIDPLogin         bool            `json:"forceIdpLogin"`
	AutoCreateUsers       bool            `json:"autoCreateUsers"`
	CreatedAt             httpcompat.Time `json:"createdAt"`
	UpdatedAt             httpcompat.Time `json:"updatedAt"`
}

// fromEntity builds the wire shape. idpName is the resolved identity-provider
// display name (nil when it could not be looked up).
func fromEntity(e *emaildomainmapping.EmailDomainMapping, idpName *string) MappingResponse {
	addl := e.AdditionalClientIDs
	if addl == nil {
		addl = []string{}
	}
	granted := e.GrantedClientIDs
	if granted == nil {
		granted = []string{}
	}
	methods := e.Allowed2FAMethods
	if methods == nil {
		methods = []string{}
	}
	return MappingResponse{
		ID:                    e.ID,
		EmailDomain:           e.EmailDomain,
		IdentityProviderID:    e.IdentityProviderID,
		IdentityProviderName:  idpName,
		ScopeType:             string(e.ScopeType),
		PrimaryClientID:       ids.StringPtr(e.PrimaryClientID),
		AdditionalClientIDs:   addl,
		GrantedClientIDs:      granted,
		RequiredOIDCTenantID:  e.RequiredOIDCTenantID,
		Require2FA:            e.Require2FA,
		Allowed2FAMethods:     methods,
		RememberDeviceEnabled: e.RememberDeviceEnabled,
		RememberDeviceDays:    e.RememberDeviceDays,
		MatchRequestedEmail:   e.MatchRequestedEmail,
		ForceIDPLogin:         e.ForceIDPLogin,
		AutoCreateUsers:       e.AutoCreateUsers,
		CreatedAt:             jsontime.New(e.CreatedAt),
		UpdatedAt:             jsontime.New(e.UpdatedAt),
	}
}

// MappingListResponse is the wire shape for GET /api/email-domain-mappings.
// SPA's EmailDomainMappingListPage reads `response.mappings`.
type MappingListResponse struct {
	Mappings []MappingResponse `json:"mappings"`
	Total    int               `json:"total"`
}

// LookupNotFoundResponse is returned by the lookup endpoint when no
// mapping exists for the supplied domain (200 with {found:false}).
type LookupNotFoundResponse struct {
	Found bool `json:"found"`
}

// MoveProviderRequest is the wire body for
// POST /api/email-domain-mappings/{id}/move-provider.
type MoveProviderRequest struct {
	IdentityProviderID string `json:"identityProviderId" doc:"Target identity provider id"`
}

// MoveProviderResponse mirrors operations.MoveProviderResult.
type MoveProviderResponse struct {
	MappingID              string `json:"mappingId"`
	EmailDomain            string `json:"emailDomain"`
	FromIdentityProviderID string `json:"fromIdentityProviderId"`
	ToIdentityProviderID   string `json:"toIdentityProviderId"`
	UsersReset             int    `json:"usersReset" doc:"OIDC-provisioned users converted back to internal auth (0 when moving to an OIDC provider)"`
}
