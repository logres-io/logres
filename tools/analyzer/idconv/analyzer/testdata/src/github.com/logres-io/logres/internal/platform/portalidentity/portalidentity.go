package portalidentity

import (
	"github.com/logres-io/logres/internal/ids"
	"github.com/logres-io/logres/internal/platform/auth"
	"github.com/logres-io/logres/internal/platform/principal"
	"github.com/logres-io/logres/internal/platform/subscription"
)

type Identity struct{ ID string }

// SetStatusCommand is a request shape: its ID is whatever the caller sent.
type SetStatusCommand struct{ ID string }

type AliasedPrincipalID = ids.PrincipalID
type AliasedClientID = ids.ClientID
type AliasedIdentity = Identity

func fine(cmd SetStatusCommand, p principal.Principal, r subscription.Replay, oc auth.OAuthClient, raw string) {
	_ = ids.PrincipalID(cmd.ID)                // request shape: allowed
	_ = ids.PrincipalID(raw)                   // a plain string: allowed here
	_ = ids.PrincipalID(string(p.ID))          // its own entity's id: allowed
	_ = ids.PrincipalID(p.ID.String())         // its own entity's id via .String(): allowed
	_ = ids.SubscriptionReplayID(string(r.ID)) // Replay owns SubscriptionReplayID
	_ = ids.OAuthClientID(oc.ID)               // OAuthClient owns OAuthClientID
	_ = ids.OAuthClientID(oc.ClientID)         // non-ID field: allowed
	_ = ids.PtrOf[ids.PrincipalID](&cmd.ID)    // request shape pointer: allowed
	_ = ids.PtrOf[ids.PrincipalID](&raw)       // plain string pointer: allowed
	_ = ids.PtrOf[ids.PrincipalID](ids.StringPtr(&p.ID))
	_ = ids.Typed[ids.PrincipalID]([]string{raw, cmd.ID})
}

func wrong(i Identity, ai AliasedIdentity, cid ids.ClientID, acid AliasedClientID, p principal.Principal, oc auth.OAuthClient) {
	_ = ids.PrincipalID(i.ID)          // want `ids.PrincipalID built from portalidentity.Identity.ID: that is not a principal.Principal`
	_ = ids.PrincipalID((i.ID))        // want `ids.PrincipalID built from portalidentity.Identity.ID: that is not a principal.Principal`
	_ = ids.PrincipalID(string(i.ID))  // want `ids.PrincipalID built from portalidentity.Identity.ID: that is not a principal.Principal`
	_ = ids.PrincipalID(ai.ID)         // want `ids.PrincipalID built from portalidentity.Identity.ID: that is not a principal.Principal`
	_ = ids.PrincipalID(cid)           // want `converting ids.ClientID to ids.PrincipalID`
	_ = ids.PrincipalID(string(cid))   // want `converting ids.ClientID to ids.PrincipalID`
	_ = ids.PrincipalID(cid.String())  // want `converting ids.ClientID to ids.PrincipalID`
	_ = AliasedPrincipalID(acid)       // want `converting ids.ClientID to ids.PrincipalID`
	_ = ids.ApplicationID(p.ID)        // want `converting ids.PrincipalID to ids.ApplicationID`
	_ = ids.SubscriptionReplayID(i.ID) // want `ids.SubscriptionReplayID built from portalidentity.Identity.ID: that is not a subscription.Replay`
	_ = ids.SubscriptionReplayID(cid)  // want `converting ids.ClientID to ids.SubscriptionReplayID`
	_ = ids.OAuthClientID(i.ID)        // want `ids.OAuthClientID built from portalidentity.Identity.ID: that is not a auth.OAuthClient`
	_ = ids.PrincipalID(oc.ID)         // want `ids.PrincipalID built from auth.OAuthClient.ID: that is not a principal.Principal`

	_ = ids.PtrOf[ids.PrincipalID](&i.ID)                            // want `ids.PrincipalID built from portalidentity.Identity.ID: that is not a principal.Principal`
	_ = ids.PtrOf[ids.PrincipalID](&(i.ID))                          // want `ids.PrincipalID built from portalidentity.Identity.ID: that is not a principal.Principal`
	_ = ids.PtrOf[ids.PrincipalID](ids.StringPtr(&cid))              // want `converting ids.ClientID to ids.PrincipalID`
	_ = ids.PtrOf[ids.PrincipalID]((*string)(&cid))                  // want `converting ids.ClientID to ids.PrincipalID`
	_ = ids.Typed[ids.PrincipalID]([]string{i.ID})                   // want `ids.PrincipalID built from portalidentity.Identity.ID: that is not a principal.Principal`
	_ = ids.Typed[ids.PrincipalID](ids.Strings([]ids.ClientID{cid})) // want `converting ids.ClientID to ids.PrincipalID`

	_ = ids.PrincipalID(i.ID) //idconv:ok ptu_ subject travels as a principal id in this legacy path
	//idconv:ok waived on the line above
	_ = ids.ClientID(i.ID)
	_ = ids.ClientID(i.ID) // want `ids.ClientID built from`
}
