package server

import (
	"context"
	"encoding/json"
	"net/http"
	"sync/atomic"

	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore"
)

// MsgStoreHealthPath is where the API listener reports the message store's
// live health (docs/message-store-design.md §9.2).
const MsgStoreHealthPath = "/health/msg-store"

// runningMsgStore is the active message store of this process, set by Run once
// the platform is wired (nil when this process runs no platform API).
var runningMsgStore atomic.Pointer[msgstore.Store]

// msgStoreHealth answers GET /health/msg-store with the store's health report:
// 200 for UP/DEGRADED, 503 for DOWN (unlike payloadstore, a down message store
// cannot accept durable writes safely).
func msgStoreHealth(st *msgstore.Store) http.HandlerFunc {
	return func(w http.ResponseWriter, r *http.Request) {
		h := st.Health(r.Context())
		w.Header().Set("Content-Type", "application/json")
		w.Header().Set("Cache-Control", "no-store")
		if h.Status == msgstore.HealthDown {
			w.WriteHeader(http.StatusServiceUnavailable)
		}
		_ = json.NewEncoder(w).Encode(h)
	}
}

// msgStoreReady returns the message store's status for the metrics listener's
// /ready endpoint: ok is false when no message store is running in this process.
func msgStoreReady(ctx context.Context) (status msgstore.HealthStatus, ok bool) {
	st := runningMsgStore.Load()
	if st == nil {
		return "", false
	}
	return st.Health(ctx).Status, true
}
