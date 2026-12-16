package pages

import (
	"context"

	"github.com/flowcatalyst/framework/go/ui/kit"
	"github.com/logres-io/logres/internal/platform/event"
	"github.com/logres-io/logres/internal/platform/shared/auth"
)

// Key/value lookup on the main Events page: see keysearch.go.

// keyView populates v when a key/value search is active (or waiting on a
// missing key or client). Nothing is read until a client, a key and a value are
// known. A client outside the caller's scope is refused (403).
func (h *Events) keyView(ctx context.Context, ac *auth.AuthContext, v evView, activeClients []kit.Option) (evView, error) {
	q := v.Query
	v.KeyMode = true
	v.WindowText = keyWindowText(q.windowQuery)
	if v.KeyFilter == nil || v.KeyFilter.NoKeys {
		return v, nil
	}
	if q.Key.needsKey() {
		v.KeyNotice = keyNeedKeyText
		return v, nil
	}
	clients := resolveKeyClients(q.facet(evFacetClients), activeClients)
	if len(clients) == 0 {
		v.KeyNotice = keyNeedClientText
		return v, nil
	}
	p := evScope(ac, q.filterParams())
	kq := keyQueryFor(clients, q.Key.Key, q.Key.Value)
	if err := kq.CheckScope(p.AccessibleClientIDs); err != nil {
		return evView{}, err
	}
	kq.Since, kq.Until = q.keyBounds(h.now())
	res, err := boundedRead(ctx, h.ReadLimit, func(ctx context.Context) (event.KeyResult, error) {
		return h.Keys.FindByKey(ctx, kq, p.AccessibleClientIDs, p)
	})
	if err != nil {
		return evView{}, readFailed(err, "find_by_key failed")
	}
	for i := range res.Events {
		v.Rows = append(v.Rows, toEvRow(q, &res.Events[i]))
	}
	if res.CapReached {
		v.KeyNotice = keyCapText
	}
	return v, nil
}
