package router

import "github.com/logres-io/logres/internal/ids"

func mint(s string, ss []string) ids.ClientID {
	_ = ids.PtrOf[ids.ClientID](&s) // want `ids.ClientID conversion outside the platform layers`
	_ = ids.Typed[ids.ClientID](ss) // want `ids.ClientID conversion outside the platform layers`
	_ = ids.SubscriptionReplayID(s) // want `ids.SubscriptionReplayID conversion outside the platform layers`
	return ids.ClientID(s)          // want `ids.ClientID conversion outside the platform layers`
}

func ok(id ids.ClientID) string { return string(id) }
