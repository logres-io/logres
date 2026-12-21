package pages

import (
	"context"
	"net/http"
	"net/http/httptest"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/platform/client"
	"github.com/logres-io/logres/internal/platform/dispatchjob"
	"github.com/logres-io/logres/internal/platform/event"
	"github.com/logres-io/logres/internal/platform/searchkey"
	"github.com/logres-io/logres/internal/platform/shared/auth"
)

type fakeKeyDir struct {
	keys []searchkey.SearchableKey
	err  error
}

func (f fakeKeyDir) ListAll(context.Context) ([]searchkey.SearchableKey, error) { return f.keys, f.err }

// declared is what the tests' applications declared: "order" twice (two
// applications), "sku" once (acme only).
func declared() fakeKeyDir {
	return fakeKeyDir{keys: []searchkey.SearchableKey{
		{ApplicationCode: "acme", Key: "order"}, {ApplicationCode: "acme", Key: "sku"}, {ApplicationCode: "billing", Key: "order"},
	}}
}

type evKeyCall struct {
	q     event.KeyQuery
	scope *[]string
	f     event.FilterParams
}

type fakeEventKeys struct {
	calls []evKeyCall
	res   event.KeyResult
}

func (f *fakeEventKeys) FindByKey(_ context.Context, q event.KeyQuery, scope *[]string, filters event.FilterParams) (event.KeyResult, error) {
	f.calls = append(f.calls, evKeyCall{q, scope, filters})
	return f.res, nil
}

type djKeyCall struct {
	q     dispatchjob.KeyQuery
	scope *[]string
	f     dispatchjob.FilterParams
}

type fakeDJKeys struct {
	calls []djKeyCall
	res   dispatchjob.KeyResult
}

func (f *fakeDJKeys) FindByKey(_ context.Context, q dispatchjob.KeyQuery, scope *[]string, filters dispatchjob.FilterParams) (dispatchjob.KeyResult, error) {
	f.calls = append(f.calls, djKeyCall{q, scope, filters})
	return f.res, nil
}

func clientUser(perm string, clients ...string) *auth.AuthContext {
	return &auth.AuthContext{PrincipalID: "p", Scope: auth.ScopeClient, Clients: clients, Roles: []string{"r"}, Permissions: []string{perm}, PrincipalType: auth.PrincipalTypeUser, AllApplications: true}
}

func evKeyPage(store *fakeEventStore, keys *fakeEventKeys, dir KeyDirectory) *Events {
	return &Events{Events: store, Clients: newCliHarness().store, Shell: shellForTest(), Keys: keys, KeyDefs: dir}
}

func newEvKeys() *fakeEventKeys {
	e1, e2 := ev("0EVENTID0000001", "orders:sales:order:created", "clt_1", 1), ev("0EVENTID0000002", "orders:sales:order:updated", "clt_1", 2)
	return &fakeEventKeys{res: event.KeyResult{Events: []event.Event{e1, e2}}}
}

const evKeyURL = "/ui/events?clients=clt_1&key=order&value=A-1001"

func TestEventsKeyFilter_IntegratedOnMainPage(t *testing.T) {
	keys := newEvKeys()
	body := serveMounted(t, anchorAdmin(), req{target: "/ui/events"}, evKeyPage(newEvStore(), keys, declared())).Body.String()
	mustContain(t, body, `id="ev-key-field"`, `id="ev-key-value"`, `>order<`, `>sku<`, `value="none"`, "(no client)", `data-testid="window-label"`, "Showing the 3 most recent events")
	mustNotContain(t, body, "key-tabs", "Find by key")
	assert.Empty(t, keys.calls)

	// Not wired: no key filter fields.
	plain := serveMounted(t, anchorAdmin(), req{target: "/ui/events"}, &Events{Events: newEvStore(), Clients: newCliHarness().store, Shell: shellForTest()}).Body.String()
	mustNotContain(t, plain, `id="ev-key-field"`, `id="ev-key-value"`, "key-tabs")
}

func TestEventsKeyFilter_MissingKeyOrClientReadsNothing(t *testing.T) {
	// Value without key: guidance shown, no key read.
	keys := newEvKeys()
	body := serveMounted(t, anchorAdmin(), req{target: "/ui/events?clients=clt_1&value=A-1001"}, evKeyPage(newEvStore(), keys, declared())).Body.String()
	mustContain(t, body, keyNeedKeyText, `data-testid="key-notice"`)
	mustNotContain(t, body, "0EVENTID0000001")
	assert.Empty(t, keys.calls)

	// Key + value without client when caller sees multiple clients: guidance shown, no read.
	twoClients := newCliHarness()
	twoClients.store.clients = append(twoClients.store.clients, cli("clt_3", "beta", "Beta", client.StatusActive))
	page := &Events{Events: newEvStore(), Clients: twoClients.store, Shell: shellForTest(), Keys: keys, KeyDefs: declared()}
	body = serveMounted(t, anchorAdmin(), req{target: "/ui/events?key=order&value=A-1001"}, page).Body.String()
	mustContain(t, body, keyNeedClientText, `data-testid="key-notice"`)
	mustNotContain(t, body, "0EVENTID0000001")
	assert.Empty(t, keys.calls)

	// Key without value: stays in normal Browse so picking a key doesn't blank the table.
	body = serveMounted(t, anchorAdmin(), req{target: "/ui/events?clients=clt_1&key=order"}, evKeyPage(newEvStore(), keys, declared())).Body.String()
	mustContain(t, body, "Showing the 3 most recent events")
	assert.Empty(t, keys.calls)
}

func TestEventsKeyFilter_RunsTheSearchAndOpensTheDrawer(t *testing.T) {
	keys := newEvKeys()
	page := evKeyPage(newEvStore(), keys, declared())
	body := serveMounted(t, anchorAdmin(), req{target: evKeyURL}, page).Body.String()
	require.Len(t, keys.calls, 1)
	c := keys.calls[0]
	assert.Equal(t, event.KeyQuery{ClientID: "clt_1", Key: "order", Value: "A-1001"}, c.q, "exactly the chosen client, key and value, no dates")
	assert.Nil(t, c.scope, "an anchor is not scoped")
	mustContain(t, body, `href="/ui/events/0EVENTID0000001"`, `href="/ui/events/0EVENTID0000002"`, "orders:sales:order:created", `value="A-1001"`,
		`data-testid="active-client"`, `data-testid="active-key"`, "order=A-1001", "Searching all retained history", ">All retained<")
	mustNotContain(t, body, keyCapText, "ev-pager\"", "default window")

	// A row's link opens the drawer (the page's own detail route).
	drawer := serveMounted(t, anchorAdmin(), req{target: "/ui/events/0EVENTID0000001", datastar: true}, page).Body.String()
	mustContain(t, drawer, "0EVENTID0000001", "orders:sales:order:created")

	// A client user is scoped to their own clients.
	scoped := clientUser(evViewPermTest, "clt_1")
	serveMounted(t, scoped, req{target: evKeyURL}, page)
	require.Len(t, keys.calls, 2)
	require.NotNil(t, keys.calls[1].scope)
	assert.Equal(t, []string{"clt_1"}, *keys.calls[1].scope)
}

func TestEventsKeyFilter_SingleClientAutoSelected(t *testing.T) {
	keys := newEvKeys()
	// clt_1 is the only active client the fake directory holds.
	body := serveMounted(t, clientUser(evViewPermTest, "clt_1"), req{target: "/ui/events?key=order&value=A-1001"}, evKeyPage(newEvStore(), keys, declared())).Body.String()
	require.Len(t, keys.calls, 1)
	assert.Equal(t, event.KeyQuery{ClientID: "clt_1", Key: "order", Value: "A-1001"}, keys.calls[0].q)
	mustContain(t, body, "0EVENTID0000001")
}

func TestEventsKeyFilter_MultiClientAndNoClient(t *testing.T) {
	keys := newEvKeys()
	page := evKeyPage(newEvStore(), keys, declared())

	// Multiple clients selected in the Client facet.
	serveMounted(t, anchorAdmin(), req{target: "/ui/events?clients=clt_1&clients=clt_2&key=order&value=A-1001"}, page)
	require.Len(t, keys.calls, 1)
	assert.Equal(t, event.KeyQuery{ClientIDs: []string{"clt_1", "clt_2"}, Key: "order", Value: "A-1001"}, keys.calls[0].q)

	// "(no client)" selected.
	target := "/ui/events?clients=none&key=order&value=A-1001"
	body := serveMounted(t, anchorAdmin(), req{target: target}, page).Body.String()
	require.Len(t, keys.calls, 2)
	assert.Equal(t, event.KeyQuery{ClientID: searchkey.NoClient, Key: "order", Value: "A-1001"}, keys.calls[1].q)
	mustContain(t, body, `data-testid="active-client"`, "(no client)")

	rec := serveMounted(t, clientUser(evViewPermTest, "clt_1"), req{target: target}, page)
	assert.Equal(t, http.StatusOK, rec.Code, "no client is not a client outside the caller's scope")
	require.Len(t, keys.calls, 3)
	require.NotNil(t, keys.calls[2].scope)
	assert.Equal(t, []string{"clt_1"}, *keys.calls[2].scope)
}

func TestEventsKeyFilter_NarrowingByApplicationAndFilters(t *testing.T) {
	keys := newEvKeys()
	target := evKeyURL + "&applications=billing&types=billing:sales:order:created&q=svc&group=ord-1"
	body := serveMounted(t, anchorAdmin(), req{target: target}, evKeyPage(newEvStore(), keys, declared())).Body.String()
	require.Len(t, keys.calls, 1)
	f := keys.calls[0].f
	assert.Equal(t, []string{"billing"}, f.Applications)
	assert.Equal(t, []string{"billing:sales:order:created"}, f.Types)
	require.NotNil(t, f.Source)
	assert.Equal(t, "svc", *f.Source)
	require.NotNil(t, f.MessageGroup)
	assert.Equal(t, "ord-1", *f.MessageGroup)
	assert.Equal(t, "clt_1", keys.calls[0].q.ClientID)
	// Billing only declares "order", not "sku", so the Key dropdown narrows to "order".
	mustContain(t, body, `>order<`)
	mustNotContain(t, body, `value="sku"`)
}

func TestEventsKeyFilter_ClientOutsideScopeIsRefusedAndNothingIsRead(t *testing.T) {
	keys := newEvKeys()
	rec := serveMounted(t, clientUser(evViewPermTest, "clt_1"), req{target: "/ui/events?clients=clt_2&key=order&value=A-1001"}, evKeyPage(newEvStore(), keys, declared()))
	assert.Equal(t, http.StatusForbidden, rec.Code)
	assert.Empty(t, keys.calls)
	rec = serveMounted(t, clientUser(evViewPermTest, "clt_1"), req{target: "/ui/events?clients=clt_2&key=order&value=A-1001", datastar: true}, evKeyPage(newEvStore(), keys, declared()))
	mustContain(t, rec.Body.String(), "no access to this client")
	assert.Empty(t, keys.calls)
}

func TestEventsKeyFilter_CapMessage(t *testing.T) {
	keys := newEvKeys()
	page := evKeyPage(newEvStore(), keys, declared())
	mustNotContain(t, serveMounted(t, anchorAdmin(), req{target: evKeyURL}, page).Body.String(), keyCapText)
	keys.res.CapReached = true
	mustContain(t, serveMounted(t, anchorAdmin(), req{target: evKeyURL}, page).Body.String(), keyCapText)
	live := serveMounted(t, anchorAdmin(), req{target: evKeyURL, datastar: true}, page).Body.String()
	mustContain(t, live, `data-testid="key-notice"`, keyCapText)
}

func TestEventsKeyFilter_DatesAndPresetsReachTheRead(t *testing.T) {
	keys := newEvKeys()
	fixed := time.Date(2026, 12, 10, 12, 0, 0, 0, time.UTC)
	page := evKeyPage(newEvStore(), keys, declared())
	page.Now = func() time.Time { return fixed }

	serveMounted(t, anchorAdmin(), req{target: evKeyURL + "&from=2026-12-01T10:30&to=2026-12-02"}, page)
	serveMounted(t, anchorAdmin(), req{target: evKeyURL}, page)
	serveMounted(t, anchorAdmin(), req{target: evKeyURL + "&window=24h"}, page)
	require.Len(t, keys.calls, 3)

	require.NotNil(t, keys.calls[0].q.Since)
	require.NotNil(t, keys.calls[0].q.Until)
	assert.True(t, keys.calls[0].q.Since.Equal(time.Date(2026, 12, 1, 10, 30, 0, 0, time.UTC)))
	assert.True(t, keys.calls[0].q.Until.Equal(time.Date(2026, 12, 3, 0, 0, 0, 0, time.UTC)), "a To day ends at the start of the next")
	assert.Nil(t, keys.calls[1].q.Since, "empty means no bound (all retained)")
	assert.Nil(t, keys.calls[1].q.Until)
	require.NotNil(t, keys.calls[2].q.Since)
	assert.True(t, keys.calls[2].q.Since.Equal(fixed.Add(-24*time.Hour)), "explicit 24h preset narrows key search")
}

func TestEventsKeyFilter_NoDeclaredKeys(t *testing.T) {
	keys := newEvKeys()
	body := serveMounted(t, anchorAdmin(), req{target: evKeyURL}, evKeyPage(newEvStore(), keys, fakeKeyDir{})).Body.String()
	mustContain(t, body, `data-testid="key-none"`, "No searchable keys are declared yet", `href="/ui/applications"`)
	mustNotContain(t, body, `id="ev-key-value"`, "0EVENTID0000001")
	assert.Empty(t, keys.calls)
}

// The key and value controls are locked (dimmed, inert, with the hint shown)
// until a client is chosen, and a live update moves the lock by its signal.
func TestEventsKeyFilter_LockedUntilAClientIsChosen(t *testing.T) {
	twoClients := func() *Events {
		h := newCliHarness()
		h.store.clients = append(h.store.clients, cli("clt_3", "beta", "Beta", client.StatusActive))
		return &Events{Events: newEvStore(), Clients: h.store, Shell: shellForTest(), Keys: newEvKeys(), KeyDefs: declared()}
	}
	const locked = `id="ev-key-fields" class="fc-filter-popover-body opacity-50" inert`

	// No client chosen, several to choose from: locked, the hint shown.
	body := serveMounted(t, anchorAdmin(), req{target: "/ui/events"}, twoClients()).Body.String()
	mustContain(t, body, locked, `data-signals:ev-key-locked="true"`, `data-attr:inert="$evKeyLocked"`, `data-class:opacity-50="$evKeyLocked"`,
		`data-testid="key-locked" data-show="$evKeyLocked">`+keyLockedText)

	// A key and value in the address stay in the locked controls, so choosing a client runs the search.
	body = serveMounted(t, anchorAdmin(), req{target: "/ui/events?key=order&value=A-1001"}, twoClients()).Body.String()
	mustContain(t, body, locked, `value="A-1001"`, keyNeedClientText)

	// A client chosen (or "(no client)"): unlocked, the hint hidden.
	for _, c := range []string{"clt_1", searchkey.NoClient} {
		body = serveMounted(t, anchorAdmin(), req{target: "/ui/events?clients=" + c}, twoClients()).Body.String()
		mustContain(t, body, `id="ev-key-fields" class="fc-filter-popover-body" data-`, `data-signals:ev-key-locked="false"`, `data-show="$evKeyLocked" style="display: none">`)
		mustNotContain(t, body, locked)
	}

	// One client to choose from: it is the client, so nothing is locked.
	body = serveMounted(t, anchorAdmin(), req{target: "/ui/events"}, evKeyPage(newEvStore(), newEvKeys(), declared())).Body.String()
	mustContain(t, body, `data-signals:ev-key-locked="false"`)
	mustNotContain(t, body, locked)

	// Live: the controls are not re-rendered, the signal is patched.
	live := serveMounted(t, anchorAdmin(), req{target: "/ui/events?clients=clt_1", datastar: true}, twoClients()).Body.String()
	mustContain(t, live, `"evKeyLocked":false`)
	mustNotContain(t, live, `id="ev-key-fields"`)
	live = serveMounted(t, anchorAdmin(), req{target: "/ui/events", datastar: true}, twoClients()).Body.String()
	mustContain(t, live, `"evKeyLocked":true`)
}

func TestEventsKeyFilter_ApplicationScopedCallerSeesOnlyItsKeys(t *testing.T) {
	ac := anchorAdmin()
	ac.AllApplications, ac.Applications = false, []string{"app_2"} // billing
	page := evKeyPage(newEvStore(), newEvKeys(), declared())
	page.KeyApps = newAppHarness().store
	body := serveMounted(t, ac, req{target: "/ui/events"}, page).Body.String()
	mustContain(t, body, `>order<`)
	mustNotContain(t, body, `value="sku"`, "(acme", "(billing")
}

func TestEventsKeyFilter_URLRoundTripsAndLegacyBookmark(t *testing.T) {
	in := "clients=clt_1&key=order&value=A-1001&from=2026-12-01T10%3A30&to=2026-12-02&applications=orders"
	q := parseEvQuery(mustQuery(t, "/x?"+in))
	assert.Equal(t, keyFilter{Key: "order", Value: "A-1001"}, q.Key)
	assert.Equal(t, []string{"clt_1"}, q.facet(evFacetClients))
	assert.Equal(t, mustQuery(t, "/x?"+in), mustQuery(t, q.URL()))
	assert.Equal(t, q.URL(), parseEvQuery(mustQuery(t, q.URL())).URL())

	// Legacy ?view=key&client=clt_1 bookmark folds client into clients facet.
	legacy := parseEvQuery(mustQuery(t, "/ui/events?view=key&client=clt_1&key=order&value=A-1001"))
	assert.Equal(t, []string{"clt_1"}, legacy.facet(evFacetClients))
	assert.Equal(t, keyFilter{Key: "order", Value: "A-1001"}, legacy.Key)

	live := serveMounted(t, anchorAdmin(), req{target: "/ui/events?" + in, datastar: true}, evKeyPage(newEvStore(), newEvKeys(), declared())).Body.String()
	mustContain(t, live, "history.replaceState", "clients=clt_1", "key=order", "value=A-1001", `id="ev-pager-slot"`, `id="ev-key-options"`)
}

// ── dispatch jobs ──────────────────────────────────────────────────────

func newDJKeys() *fakeDJKeys {
	return &fakeDJKeys{res: dispatchjob.KeyResult{Jobs: []dispatchjob.DispatchJob{
		djJob("djb_1", "orders:billing:invoice:created", common.DispatchFailed, "clt_1", 1),
		djJob("djb_2", "orders:shipping:parcel:sent", common.DispatchCompleted, "clt_1", 2),
	}}}
}

func djKeyRec(t *testing.T, h *djHarness, keys *fakeDJKeys, dir KeyDirectory, ac *auth.AuthContext, q req) *httptest.ResponseRecorder {
	t.Helper()
	page := &DispatchJobs{Jobs: h.store, Ops: h.ops, Clients: newCliHarness().store, Shell: shellForTest(), Keys: keys, KeyDefs: dir}
	return serveMounted(t, ac, q, h.wire(page))
}

const djKeyURL = "/ui/dispatch-jobs?clients=clt_1&key=order&value=A-1001"

func TestDispatchJobsKeyFilter_IntegratedOnMainPage(t *testing.T) {
	h, keys := newDJHarness(), newDJKeys()
	body := djKeyRec(t, h, keys, declared(), anchorAdmin(), req{target: "/ui/dispatch-jobs"}).Body.String()
	mustContain(t, body, `id="dj-key-field"`, `id="dj-key-value"`, `>order<`, `>sku<`, `data-testid="window-label"`, "djb_1", "Requeue all matching")
	mustNotContain(t, body, "key-tabs", "Find by key")
	assert.Empty(t, keys.calls)
}

func TestDispatchJobsKeyFilter_MissingKeyOrClientReadsNothing(t *testing.T) {
	h, keys := newDJHarness(), newDJKeys()
	body := djKeyRec(t, h, keys, declared(), anchorAdmin(), req{target: "/ui/dispatch-jobs?clients=clt_1&value=A-1001"}).Body.String()
	mustContain(t, body, keyNeedKeyText, `data-testid="key-notice"`)
	mustNotContain(t, body, "djb_1", "Requeue all matching")
	assert.Empty(t, keys.calls)
	assert.Empty(t, h.store.params)

	twoClients := newCliHarness()
	twoClients.store.clients = append(twoClients.store.clients, cli("clt_3", "beta", "Beta", client.StatusActive))
	page := &DispatchJobs{Jobs: h.store, Ops: h.ops, Clients: twoClients.store, Shell: shellForTest(), Keys: keys, KeyDefs: declared()}
	body = serveMounted(t, anchorAdmin(), req{target: "/ui/dispatch-jobs?key=order&value=A-1001"}, h.wire(page)).Body.String()
	mustContain(t, body, keyNeedClientText, `data-testid="key-notice"`)
	mustNotContain(t, body, "djb_1", "Requeue all matching")
	assert.Empty(t, keys.calls)
}

func TestDispatchJobsKeyFilter_LockedUntilAClientIsChosen(t *testing.T) {
	h := newDJHarness()
	twoClients := newCliHarness()
	twoClients.store.clients = append(twoClients.store.clients, cli("clt_3", "beta", "Beta", client.StatusActive))
	rec := func(q req) string {
		page := &DispatchJobs{Jobs: h.store, Ops: h.ops, Clients: twoClients.store, Shell: shellForTest(), Keys: newDJKeys(), KeyDefs: declared()}
		return serveMounted(t, anchorAdmin(), q, h.wire(page)).Body.String()
	}
	const locked = `id="dj-key-fields" class="fc-filter-popover-body opacity-50" inert`

	body := rec(req{target: "/ui/dispatch-jobs"})
	mustContain(t, body, locked, `data-signals:dj-key-locked="true"`, `data-testid="key-locked" data-show="$djKeyLocked">`+keyLockedText)

	body = rec(req{target: "/ui/dispatch-jobs?clients=clt_1"})
	mustContain(t, body, `data-signals:dj-key-locked="false"`, `data-show="$djKeyLocked" style="display: none">`)
	mustNotContain(t, body, locked)

	// One client to choose from: nothing is locked.
	body = djKeyRec(t, h, newDJKeys(), declared(), anchorAdmin(), req{target: "/ui/dispatch-jobs"}).Body.String()
	mustContain(t, body, `data-signals:dj-key-locked="false"`)
	mustNotContain(t, body, locked)

	mustContain(t, rec(req{target: "/ui/dispatch-jobs?clients=clt_1", datastar: true}), `"djKeyLocked":false`)
	mustContain(t, rec(req{target: "/ui/dispatch-jobs", datastar: true}), `"djKeyLocked":true`)
}

func TestDispatchJobsKeyFilter_RunsTheSearchWithQuickViewsAndDrawer(t *testing.T) {
	h, keys := newDJHarness(), newDJKeys()
	body := djKeyRec(t, h, keys, declared(), anchorAdmin(), req{target: djKeyURL}).Body.String()
	require.Len(t, keys.calls, 1)
	assert.Equal(t, dispatchjob.KeyQuery{ClientID: "clt_1", Key: "order", Value: "A-1001"}, keys.calls[0].q)
	assert.Nil(t, keys.calls[0].scope)
	mustContain(t, body, `href="/ui/dispatch-jobs/djb_1"`, `href="/ui/dispatch-jobs/djb_2"`, "orders:billing:invoice:created",
		`data-testid="active-client"`, `data-testid="active-key"`, "order=A-1001", "Searching all retained history", "Quick view", "Failed", "Stuck", "Last error")
	mustNotContain(t, body, keyCapText, "dj-pager\"", "Requeue all matching", "Requeue everything in error")

	drawer := djKeyRec(t, h, keys, declared(), anchorAdmin(), req{target: "/ui/dispatch-jobs/djb_1", datastar: true}).Body.String()
	mustContain(t, drawer, "djb_1", "orders:billing:invoice:created")

	djKeyRec(t, h, keys, declared(), clientUser(djViewPerm, "clt_1"), req{target: djKeyURL})
	require.Len(t, keys.calls, 2)
	require.NotNil(t, keys.calls[1].scope)
	assert.Equal(t, []string{"clt_1"}, *keys.calls[1].scope)
}

func TestDispatchJobsKeyFilter_NarrowingFiltersAndStuckLensReachTheRead(t *testing.T) {
	h, keys := newDJHarness(), newDJKeys()
	target := djKeyURL + "&statuses=PENDING&statuses=QUEUED&lens=stuck&applications=billing&codes=orders:billing:invoice:created&subscription=orders*&connection=billing&group=g1"
	body := djKeyRec(t, h, keys, declared(), anchorAdmin(), req{target: target}).Body.String()
	require.Len(t, keys.calls, 1)
	f := keys.calls[0].f
	assert.Equal(t, []string{"PENDING", "QUEUED"}, f.Statuses)
	assert.Equal(t, []string{"billing"}, f.Applications)
	assert.Equal(t, []string{"orders:billing:invoice:created"}, f.Codes)
	require.NotNil(t, f.SubscriptionName)
	assert.Equal(t, "orders*", *f.SubscriptionName)
	require.NotNil(t, f.ConnectionCode)
	assert.Equal(t, "billing", *f.ConnectionCode)
	require.NotNil(t, f.MessageGroup)
	assert.Equal(t, "g1", *f.MessageGroup)
	assert.Nil(t, f.Since)
	require.NotNil(t, keys.calls[0].q.Until, "Stuck quick view caps Until at 5 minutes ago")
	require.Len(t, h.store.resolved, 1, "the by-name references are resolved before the read")
	mustContain(t, body, `>order<`)
	mustNotContain(t, body, `value="sku"`)
}

func TestDispatchJobsKeyFilter_ClientOutsideScopeIsRefusedAndNothingIsRead(t *testing.T) {
	h, keys := newDJHarness(), newDJKeys()
	rec := djKeyRec(t, h, keys, declared(), clientUser(djViewPerm, "clt_1"), req{target: "/ui/dispatch-jobs?clients=clt_2&key=order&value=A-1001"})
	assert.Equal(t, http.StatusForbidden, rec.Code)
	assert.Empty(t, keys.calls)
	assert.Empty(t, h.store.resolved)
}

func TestDispatchJobsKeyFilter_CapMessage(t *testing.T) {
	h, keys := newDJHarness(), newDJKeys()
	mustNotContain(t, djKeyRec(t, h, keys, declared(), anchorAdmin(), req{target: djKeyURL}).Body.String(), keyCapText)
	keys.res.CapReached = true
	mustContain(t, djKeyRec(t, h, keys, declared(), anchorAdmin(), req{target: djKeyURL}).Body.String(), keyCapText)
	mustContain(t, djKeyRec(t, h, keys, declared(), anchorAdmin(), req{target: djKeyURL, datastar: true}).Body.String(), `data-testid="key-notice"`, keyCapText)
}

func TestDispatchJobsKeyFilter_DatesReachTheRead(t *testing.T) {
	h, keys := newDJHarness(), newDJKeys()
	djKeyRec(t, h, keys, declared(), anchorAdmin(), req{target: djKeyURL + "&from=2026-12-01T10:30&to=2026-12-02"})
	djKeyRec(t, h, keys, declared(), anchorAdmin(), req{target: djKeyURL})
	require.Len(t, keys.calls, 2)
	require.NotNil(t, keys.calls[0].q.Since)
	require.NotNil(t, keys.calls[0].q.Until)
	assert.True(t, keys.calls[0].q.Since.Equal(time.Date(2026, 12, 1, 10, 30, 0, 0, time.UTC)))
	assert.True(t, keys.calls[0].q.Until.Equal(time.Date(2026, 12, 3, 0, 0, 0, 0, time.UTC)))
	assert.Nil(t, keys.calls[1].q.Since)
	assert.Nil(t, keys.calls[1].q.Until)
	assert.Nil(t, keys.calls[1].f.Since, "the dates bound the key match only; no 24 hour default window applies")
}

func TestDispatchJobsKeyFilter_NoDeclaredKeys(t *testing.T) {
	h, keys := newDJHarness(), newDJKeys()
	body := djKeyRec(t, h, keys, fakeKeyDir{}, anchorAdmin(), req{target: djKeyURL}).Body.String()
	mustContain(t, body, `data-testid="key-none"`, `href="/ui/applications"`)
	mustNotContain(t, body, `id="dj-key-value"`, "djb_1")
	assert.Empty(t, keys.calls)
}

func TestDispatchJobsKeyFilter_URLRoundTripsAndLegacyBookmark(t *testing.T) {
	in := "clients=clt_1&key=order&value=A-1001&from=2026-12-01T10%3A30&statuses=FAILED&subscription=orders*"
	q := parseDJQuery(mustQuery(t, "/x?"+in))
	assert.Equal(t, keyFilter{Key: "order", Value: "A-1001"}, q.Key)
	assert.Equal(t, []string{"clt_1"}, q.facet(djFacetClients))
	assert.Equal(t, mustQuery(t, "/x?"+in), mustQuery(t, q.URL()))
	assert.Equal(t, q.URL(), parseDJQuery(mustQuery(t, q.URL())).URL())

	legacy := parseDJQuery(mustQuery(t, "/ui/dispatch-jobs?view=key&client=clt_1&key=order&value=A-1001"))
	assert.Equal(t, []string{"clt_1"}, legacy.facet(djFacetClients))
	assert.Equal(t, keyFilter{Key: "order", Value: "A-1001"}, legacy.Key)

	h := newDJHarness()
	live := djKeyRec(t, h, newDJKeys(), declared(), anchorAdmin(), req{target: "/ui/dispatch-jobs?" + in, datastar: true}).Body.String()
	mustContain(t, live, "history.replaceState", "clients=clt_1", "key=order", `id="dj-pager-slot"`, `id="dj-key-options"`)
}
