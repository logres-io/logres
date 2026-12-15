package pages

import (
	"context"
	"errors"

	"github.com/flowcatalyst/framework/go/ui/ds"
	"github.com/flowcatalyst/framework/go/ui/kit"
	"github.com/logres-io/logres/internal/platform/client"
	"github.com/logres-io/logres/internal/platform/event"
	"github.com/logres-io/logres/internal/platform/searchkey"
	"github.com/logres-io/logres/internal/platform/shared/auth"
)

// The Find by key tab of the events page: see keysearch.go.

// keyView builds the Find by key view: the form, and the matches once a
// client, a key and a value are chosen. Nothing is read before that. A client
// outside the caller's scope is refused by the read (403), not shown as empty.
func (h *Events) keyView(ctx context.Context, ac *auth.AuthContext, v evView, cs []client.Client) (evView, error) {
	q := v.Query
	keys, err := declaredKeyOptions(ctx, h.KeyDefs, h.KeyApps, ac)
	if err != nil {
		return evView{}, err
	}
	v.Key = &keyPanel{
		ID: evKeyID, FormID: evFormID, Live: evLiveGet,
		Clients: keyClientOptions(clientFilterOptions(cs, ac), q.Key.Client), Keys: withChosenOption(keys, q.Key.Key),
		Client: preselected(q.Key.Client, clientFilterOptions(cs, ac)), Key: q.Key.Key, Value: q.Key.Value, From: q.fromInput(), To: q.toInput(),
		NoKeys: len(keys) == 0,
	}
	if v.Key.NoKeys || !q.Key.ready() {
		return v, nil
	}
	p := evScope(ac, q.filterParams())
	// A client outside the caller's scope is refused before any read (the
	// repository refuses it again).
	if err := (searchkey.Query{ClientID: q.Key.Client}).CheckScope(p.AccessibleClientIDs); err != nil {
		return evView{}, err
	}
	since, until := q.customBounds()
	res, err := boundedRead(ctx, h.ReadLimit, func(ctx context.Context) (event.KeyResult, error) {
		return h.Keys.FindByKey(ctx, event.KeyQuery{ClientID: q.Key.Client, Key: q.Key.Key, Value: q.Key.Value, Since: since, Until: until}, p.AccessibleClientIDs, p)
	})
	if err != nil {
		return evView{}, readFailed(err, "find_by_key failed")
	}
	for i := range res.Events {
		v.Rows = append(v.Rows, toEvRow(q, &res.Events[i]))
	}
	if res.CapReached {
		v.Key.Notice = keyCapText
	}
	return v, nil
}

// patchKey patches what a live read of the Find by key view changes: the
// table, the cap notice, the toolbar's live parts (or, with full, the whole
// toolbar) and the address. The form is left alone (the operator may be typing
// in it).
func (v evView) patchKey(sse *ds.SSE, full bool) error {
	errs := []error{
		sse.Patch(evTable(v), ds.WithMode(ds.ModeReplace)), sse.Patch(keyNotice(*v.Key)),
	}
	if full {
		errs = append(errs, sse.Patch(kit.TableToolbar(v.toolbar())))
	} else {
		errs = append(errs, sse.Patch(kit.TableToolbarState(v.toolbar().State())))
		for _, f := range evFacets {
			if f == evFacetClients {
				continue
			}
			p := v.facetProps(f)
			errs = append(errs, sse.Patch(kit.MultiSelectSummary(p)))
			if f == evFacetSubs || f == evFacetAggs || f == evFacetTypes {
				errs = append(errs, sse.Patch(kit.MultiSelectOptions(p)))
			}
		}
	}
	errs = append(errs, sse.ReplaceURL(v.Query.URL()))
	return errors.Join(errs...)
}
