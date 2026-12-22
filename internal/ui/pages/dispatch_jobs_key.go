package pages

import (
	"context"
	"slices"

	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/platform/dispatchjob"
	djops "github.com/logres-io/logres/internal/platform/dispatchjob/operations"
	"github.com/logres-io/logres/internal/platform/shared/auth"
	"seroni.logres.io/go/ui/kit"
)

// Key/value lookup on the main Dispatch Jobs page: see keysearch.go. A key
// finds the jobs raised from the events whose key matches, and the jobs whose
// own metadata key matches.

// keyView populates v when a key/value search is active (or waiting on a
// missing key or client). Nothing is read until a client, a key and a value are
// known. A client outside the caller's scope is refused (403).
func (h *DispatchJobs) keyView(ctx context.Context, ac *auth.AuthContext, v djView, activeClients []kit.Option) (djView, error) {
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
	clients := resolveKeyClients(q.facet(djFacetClients), activeClients)
	if len(clients) == 0 {
		v.KeyNotice = keyNeedClientText
		return v, nil
	}
	if err := q.validate(); err != nil {
		return djView{}, err
	}
	p := djops.VisibleTo(ac, q.filterParams())
	kq := keyQueryFor(clients, q.Key.Key, q.Key.Value)
	if err := kq.CheckScope(p.AccessibleClientIDs); err != nil {
		return djView{}, err
	}
	now := h.now()
	kq.Since, kq.Until = q.keyBounds(now)
	if q.stuckLens() {
		if cap := now.Add(-djStuckAfter); kq.Until == nil || cap.Before(*kq.Until) {
			kq.Until = &cap
		}
	}
	p.Since, p.Until = nil, nil
	p.SortAscending = q.Dir == kit.SortAsc
	var err error
	p, err = h.Jobs.ResolveRefs(ctx, p)
	if err != nil {
		return djView{}, readFailed(err, "resolve_refs failed")
	}
	res, err := boundedRead(ctx, h.ReadLimit, func(ctx context.Context) (dispatchjob.KeyResult, error) {
		return h.Keys.FindByKey(ctx, kq, p.AccessibleClientIDs, p)
	})
	if err != nil {
		return djView{}, readFailed(err, "find_by_key failed")
	}
	labels := h.Labels.Names(ctx, djLabelRefs(res.Jobs))
	for i := range res.Jobs {
		row := h.toRow(ctx, q, &res.Jobs[i], labels[i])
		row.CanRequeue = v.CanRequeue && slices.Contains(dispatchjob.RequeueableStatuses, res.Jobs[i].Status)
		row.CanRedrive = v.CanRedrive && res.Jobs[i].Status == common.DispatchCompleted
		v.Rows = append(v.Rows, row)
	}
	h.markHeld(ctx, res.Jobs, v.Rows)
	if res.CapReached {
		v.KeyNotice = keyCapText
	}
	return v, nil
}
