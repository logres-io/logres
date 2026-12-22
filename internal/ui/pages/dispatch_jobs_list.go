package pages

import (
	"cmp"
	"context"
	"errors"
	"log/slog"
	"net/http"
	"net/url"
	"slices"
	"strconv"
	"strings"
	"time"

	"github.com/a-h/templ"

	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/ids"
	"github.com/logres-io/logres/internal/platform/dispatchjob"
	"github.com/logres-io/logres/internal/platform/dispatchjobdescriptor"
	"github.com/logres-io/logres/internal/platform/searchkey"
	"github.com/logres-io/logres/internal/platform/shared/auth"
	"github.com/logres-io/logres/internal/tsid"
	"github.com/logres-io/logres/internal/ui/shell"
	"seroni.logres.io/go/ui/ds"
	"seroni.logres.io/go/ui/kit"
)

// ── list ───────────────────────────────────────────────────────────────

type djRow struct {
	ID, Href         string
	Descriptor, Code string
	Client           string
	ClientIsID       bool
	Platform         bool
	// CanRequeue and CanRedrive show the row's Requeue (a status the API
	// resets) or Redrive (a COMPLETED job, for holders of redrive-completed).
	CanRequeue, CanRedrive bool
	RedriveAction          string
	Group, GroupHref       string
	Status                 string
	Severity               kit.TagSeverity
	StatusTitle            string
	LastError              string
	Created                time.Time
	RequeueAction          string
	ValidID                bool
}

type djView struct {
	Query  djQuery
	Rows   []djRow
	Facets map[string][]kit.Option
	// ClientNames labels the client filter in the confirm summary.
	ClientNames map[string]string
	// ActiveClient is set when narrowed to a single client (shown as a banner
	// pill above the table while the redundant Client column is hidden).
	ActiveClient    string
	ClearClientHref string
	// OlderHref is the next page (empty on the last).
	OlderHref string
	CanSign   bool
	// CanRequeue shows the requeue actions (dispatch-job:requeue).
	CanRequeue bool
	// CanCancel shows "Ignore selected" (dispatch-job:cancel).
	CanCancel bool
	// CanRedrive adds the redrive of COMPLETED jobs (dispatch-job:redrive-completed
	// on top of the requeue permission).
	CanRedrive bool
	// Window is the created_at window the list covers (the one the query
	// applied, defaulted or not).
	Window dispatchjob.Window
	// WindowText is the line above the table ("Showing the last 24 hours").
	WindowText string
	// MaxDays is the widest range the page reads at once.
	MaxDays int
	// ByID is set when the search box held a job id and the list is that one
	// job (searchedJob): the window and the filters were not applied.
	ByID bool
	// EventTypeOptions are the distinct codes seen in the widest window, the
	// event type filter's suggestions.
	EventTypeOptions []kit.Option
	Dialog           templ.Component
	Drawer           *djDetail
	// KeyFilter configures the key/value filter inside the Filters popover
	// (nil when key search is not wired). KeyMode is true when a key/value
	// lookup is active (or waiting on a missing client/key).
	KeyFilter    *keyFilterProps
	KeyMode      bool
	KeyNotice    string
	ActiveKey    string
	ClearKeyHref string
}

func (v djView) inKey() bool { return v.KeyMode }

func (h *DispatchJobs) list(w http.ResponseWriter, r *http.Request) {
	ctx := r.Context()
	ac := auth.FromContext(ctx)
	if err := auth.CanWritePermission(ac, djViewPerm); err != nil {
		h.Shell.Fail(w, r, err)
		return
	}
	view, err := h.listView(ctx, ac, parseDJQuery(r.URL.Query()))
	if err != nil {
		h.Shell.Fail(w, r, err)
		return
	}
	if ds.IsDatastar(r) {
		sse := ds.NewSSE(w, r)
		if err := view.patchList(sse, r.Header.Get(djToolbarHeader) == "full"); err != nil {
			slog.DebugContext(ctx, "ui: dispatch jobs patch not delivered", "err", err)
		}
		return
	}
	h.renderPage(w, r, http.StatusOK, view)
}

func (h *DispatchJobs) renderPage(w http.ResponseWriter, r *http.Request, status int, view djView) {
	h.Shell.RenderStatus(w, r, status, shell.Page{Title: "Dispatch Jobs", Path: djPath}, djPage(view))
}

// patchList patches the table, the pager slot, the requeue bar, the window bar
// and the toolbar's live parts (or, with full, the whole toolbar), resets the
// selection and replaces the address.
func (v djView) patchList(sse *ds.SSE, full bool) error {
	errs := []error{
		patchDjTable(sse, v), sse.Patch(djPagerSlot(v)), sse.Patch(djBulkBar(v)), sse.Patch(djWindowBar(v)),
		sse.PatchSignals(map[string]any{djSelSig: 0}),
	}
	if full {
		errs = append(errs, sse.Patch(kit.TableToolbar(v.toolbar())))
	} else {
		errs = append(errs, sse.Patch(kit.TableToolbarState(v.toolbar().State())))
		for _, f := range djFacets {
			p := v.facetProps(f)
			errs = append(errs, sse.Patch(kit.MultiSelectSummary(p)))
			if f != djFacetClients && f != djFacetStatuses && f != djFacetApps {
				// The cascading facets' options follow the parents' choice.
				errs = append(errs, sse.Patch(kit.MultiSelectOptions(p)))
			}
		}
		if v.KeyFilter != nil && !v.KeyFilter.NoKeys {
			kp := v.KeyFilter.selectProps()
			errs = append(errs, sse.Patch(keySelectSummary(kp)), sse.Patch(keySelectOptions(kp)))
		}
	}
	if v.KeyFilter != nil && !v.KeyFilter.NoKeys {
		// After the patches: a re-rendered toolbar declares the signal again
		// only when its value differs from the markup it replaces.
		errs = append(errs, sse.PatchSignals(v.KeyFilter.lockSignals()))
	}
	errs = append(errs, sse.ReplaceURL(v.Query.URL()))
	return errors.Join(errs...)
}

func (h *DispatchJobs) keysOn() bool { return h.Keys != nil && h.KeyDefs != nil }

func (h *DispatchJobs) listView(ctx context.Context, ac *auth.AuthContext, q djQuery) (djView, error) {
	if !h.keysOn() {
		q.Key = keyFilter{}
	}
	v := djView{
		Query: q, CanSign: auth.CanWritePermission(ac, djRawPerm) == nil && ac.IsAnchor(),
		CanRequeue: auth.CanWritePermission(ac, djRequeuePerm) == nil,
		CanCancel:  auth.CanWritePermission(ac, djCancelPerm) == nil,
	}
	v.CanRedrive = v.CanRequeue && auth.CanWritePermission(ac, djRedrivePerm) == nil
	facets, activeClients, names, err := h.filterOptions(ctx, ac, q)
	if err != nil {
		return djView{}, err
	}
	v.Facets, v.ClientNames = facets, names
	v.EventTypeOptions = facets["eventTypes"]
	if name := activeClientLabel(q.facet(djFacetClients), names); name != "" {
		v.ActiveClient = name
		v.ClearClientHref = q.clearClientsURL()
	}
	if h.keysOn() {
		keyOpts, anyDeclared, err := declaredKeyState(ctx, h.KeyDefs, h.KeyApps, ac, q.facet(djFacetApps))
		if err != nil {
			return djView{}, err
		}
		v.KeyFilter = &keyFilterProps{
			ID: djKeyID, Signal: "djKeyQ", Live: djLiveGet,
			Options: withChosenOption(keyOpts, q.Key.Key), Key: q.Key.Key, Value: q.Key.Value,
			NoKeys:     !anyDeclared,
			LockSignal: "djKeyLocked", NeedsClient: keyNeedsClient(q.facet(djFacetClients), activeClients),
		}
		v.ActiveKey = q.Key.pillLabel()
		v.ClearKeyHref = q.clearKeyURL()
		if q.Key.ready() || q.Key.needsKey() {
			return h.keyView(ctx, ac, v, activeClients)
		}
	}
	p, win, err := h.scoped(ctx, ac, q)
	if err != nil {
		return djView{}, err
	}
	v.Window = win
	v.WindowText, v.MaxDays = windowText(win, h.now()), h.windowDays()
	p.Limit, p.SortAscending, p.Cursor = q.Size, q.Dir == kit.SortAsc, q.After
	var jobs []dispatchjob.DispatchJob
	if j, err := h.searchedJob(ctx, ac, q); err != nil {
		return djView{}, err
	} else if j != nil {
		jobs, v.ByID = []dispatchjob.DispatchJob{*j}, true
		v.WindowText = "Showing the job with this ID"
	} else if jobs, err = boundedRead(ctx, h.ReadLimit, func(ctx context.Context) ([]dispatchjob.DispatchJob, error) {
		return h.Jobs.FindWithFilters(ctx, p)
	}); err != nil {
		return djView{}, readFailed(err, "find_with_filters failed")
	}
	labels := h.Labels.Names(ctx, djLabelRefs(jobs))
	for i := range jobs {
		row := h.toRow(ctx, q, &jobs[i], labels[i])
		row.CanRequeue = v.CanRequeue && slices.Contains(dispatchjob.RequeueableStatuses, jobs[i].Status)
		row.CanRedrive = v.CanRedrive && jobs[i].Status == common.DispatchCompleted
		v.Rows = append(v.Rows, row)
	}
	h.markHeld(ctx, jobs, v.Rows)
	// A full page may have an older one; a short page is the last.
	if len(jobs) == q.Size && !v.ByID {
		last := jobs[len(jobs)-1]
		next := q
		next.After = &dispatchjob.ListCursor{CreatedAt: last.CreatedAt, ID: last.ID}
		v.OlderHref = next.URL()
	}
	return v, nil
}

// searchedJob is the job the search box names by id, or nil when the search is
// not a job id, no such job exists, or the caller may not see it. Someone
// holding an id (from a log line, an alert, a colleague) wants that job, and
// the list's window (24 hours unless chosen) would hide an older one, so the
// id is looked up on its own: the same read and the same access check as the
// job's own page (loadJob). Anything else in the box stays a source search.
func (h *DispatchJobs) searchedJob(ctx context.Context, ac *auth.AuthContext, q djQuery) (*dispatchjob.DispatchJob, error) {
	// Ids are upper case; one pasted in lower case is the same id.
	id := strings.ToUpper(q.Q)
	if !looksLikeJobID(id) || q.After != nil {
		return nil, nil
	}
	j, err := h.Jobs.FindByID(ctx, id)
	if err != nil {
		return nil, usecase.Internal("REPO", "find_by_id failed", err)
	}
	if j == nil || auth.CheckScopeAccess(ac, ids.StringPtr(j.ClientID)) != nil {
		return nil, nil
	}
	return j, nil
}

// looksLikeJobID reports whether s has the shape of a dispatch job's id: an
// untyped TSID, 13 Crockford base32 characters (tsid.GenerateUntyped).
func looksLikeJobID(s string) bool {
	if len(s) != 13 {
		return false
	}
	_, ok := tsid.ToLong(s)
	return ok
}

// filterOptions are the SPA's: the clients the caller can see (active,
// sorted by name), the distinct statuses and codes the API's filter-options
// returns (scoped to the caller's tenants, as the list), and (new: the SPA leaves them empty, see docs/ui/README.md) the
// application, subdomain and aggregate segments of those codes, each
// narrowed by the levels chosen above it. A chosen value that is not among
// the options is kept as an option, so a URL never silently loses a filter.
func (h *DispatchJobs) filterOptions(ctx context.Context, ac *auth.AuthContext, q djQuery) (map[string][]kit.Option, []kit.Option, map[string]string, error) {
	out := map[string][]kit.Option{}
	cs, err := allClients(ctx, h.Clients)
	if err != nil {
		return nil, nil, nil, err
	}
	names := clientNames(cs)
	activeClients := clientFilterOptions(cs, ac)
	if h.keysOn() {
		names[searchkey.NoClient] = "(no client)"
		out[djFacetClients] = clientFilterOptionsWithNone(cs, ac)
	} else {
		out[djFacetClients] = activeClients
	}
	// msg_dispatch_job_values_seen is small and retention-pruned, so read all
	// retained values (matching /ui/events) rather than restricting to the last
	// windowDays(); the cache keeps the read to one per scope per TTL.
	recent := func(ctx context.Context, column string, limit int, scope *[]string) ([]string, error) {
		return h.Jobs.DistinctValues(ctx, column, limit, scope, nil, nil)
	}
	distinct, err := h.facetCache.get(ctx, recent, distinctScope(ac), "status", "code")
	if err != nil {
		return nil, nil, nil, err
	}
	out[djFacetStatuses] = plainOptions(distinct["status"])
	levels := codeLevels(distinct["code"], q.facet(djFacetApps), q.facet(djFacetSubs), q.facet(djFacetAggs))
	for i, f := range []string{djFacetApps, djFacetSubs, djFacetAggs, djFacetCodes} {
		out[f] = plainOptions(levels[i])
	}
	for _, f := range djFacets {
		out[f] = withChosen(out[f], q.facet(f), names)
	}
	// Not a facet: the suggestions of the event type filter (every code seen).
	out["eventTypes"] = plainOptions(distinct["code"])
	return out, activeClients, names, nil
}

func djURL(id string) string { return djPath + "/" + url.PathEscape(id) }

// djSeverity is the list's statusSeverity (requeueByFilter.ts).
func djSeverity(status string) kit.TagSeverity {
	switch status {
	case "COMPLETED":
		return kit.TagSuccess
	case "PENDING", "QUEUED":
		return kit.TagInfo
	case "PROCESSING":
		return kit.TagWarn
	case "FAILED", "ERROR":
		return kit.TagDanger
	}
	return kit.TagSecondary
}

// activeClientLabel returns the display name of the single filtered client,
// or "" when zero or multiple clients are selected.
func activeClientLabel(selected []string, names map[string]string) string {
	if len(selected) != 1 {
		return ""
	}
	id := selected[0]
	if name := names[id]; name != "" {
		return name
	}
	return id
}

// displayMessageGroup returns the human-meaningful event message group for UI
// display, stripping a postfixed ":<subscriptionID>" (or legacy prefix) while
// preserving direct groups and over-long sha256 digests unchanged.
func displayMessageGroup(j *dispatchjob.DispatchJob) string {
	if j == nil || j.MessageGroup == nil || *j.MessageGroup == "" {
		return ""
	}
	if g, ok := dispatchjob.EventMessageGroup(j); ok && g != nil {
		return *g
	}
	raw := *j.MessageGroup
	if idx := strings.LastIndexByte(raw, ':'); idx > 0 && strings.HasPrefix(raw[idx+1:], "sub_") {
		return raw[:idx]
	}
	return raw
}

// djLabelRefs is what naming each job of a page reads from it (see
// DispatchJobs.Labels).
func djLabelRefs(jobs []dispatchjob.DispatchJob) []dispatchjobdescriptor.JobRef {
	refs := make([]dispatchjobdescriptor.JobRef, len(jobs))
	for i := range jobs {
		refs[i] = djLabelRef(&jobs[i])
	}
	return refs
}

func djLabelRef(j *dispatchjob.DispatchJob) dispatchjobdescriptor.JobRef {
	return dispatchjobdescriptor.JobRef{SubscriptionID: j.SubscriptionID, Code: j.Code, Descriptor: j.Descriptor}
}

// toRow is a job's grid row; name is its display name (DispatchJobs.Labels,
// "" when none is known: the code stands in).
func (h *DispatchJobs) toRow(ctx context.Context, q djQuery, j *dispatchjob.DispatchJob, name string) djRow {
	row := djRow{
		ID: j.ID, Href: djURL(j.ID), Descriptor: cmp.Or(name, j.Code), Code: j.Code,
		Status: string(j.Status), Severity: djSeverity(string(j.Status)), LastError: deref(j.LastError),
		Created:       j.CreatedAt,
		RequeueAction: djURL(j.ID) + "/requeue", RedriveAction: djURL(j.ID) + "/redrive", ValidID: kit.ValidRecordID(j.ID),
	}
	switch {
	case j.ClientID == nil || *j.ClientID == "":
		row.Platform = true
	case h.ClientIdentifier != nil:
		if ident, ok := h.ClientIdentifier(ctx, *j.ClientID); ok {
			row.Client = ident
		} else {
			row.Client, row.ClientIsID = *j.ClientID, true
		}
	default:
		row.Client, row.ClientIsID = *j.ClientID, true
	}
	if g := displayMessageGroup(j); g != "" {
		row.Group = g
		row.GroupHref = q.withGroup(row.Group).URL()
	}
	return row
}

// A PENDING job behind a pause shows as held: it waits for someone to resume what
// holds it, not for its turn. The API and the status filter keep PENDING.
const (
	djHeldLabel = "HELD"
	djHeldTitle = "PENDING: its subscription, connection or dispatch pool is paused or disabled. It is delivered once that is active again."
)

// markHeld labels the rows of the jobs that are held. Best effort: without it
// they show their status.
func (h *DispatchJobs) markHeld(ctx context.Context, jobs []dispatchjob.DispatchJob, rows []djRow) {
	held, err := h.Jobs.HeldAmong(ctx, jobs)
	if err != nil {
		slog.WarnContext(ctx, "dispatch jobs page: held jobs not looked up", "err", err)
		return
	}
	for i := range rows {
		if held[rows[i].ID] {
			rows[i].Status, rows[i].Severity, rows[i].StatusTitle = djHeldLabel, kit.TagWarn, djHeldTitle
		}
	}
}

// windowBarProps is the window bar of this view.
func (v djView) windowBarProps() windowBarProps {
	choices := windowChoices(v.Query.windowQuery, v.Query.windowURL)
	if v.KeyMode {
		choices = keyWindowChoices(v.Query.windowQuery, v.Query.windowURL)
	}
	p := windowBarProps{
		ID: djWindowID, FormID: djFormID, Live: djWindowGet, Nav: djNavLink,
		Choices: choices,
		Text:    v.WindowText, Defaulted: v.Window.Defaulted && !v.ByID && !v.KeyMode,
		From: v.Query.fromInput(), To: v.Query.toInput(),
	}
	switch {
	case v.KeyMode && v.KeyNotice != "":
		p.Note, p.NoteTestID = v.KeyNotice, "key-notice"
	case v.ByID:
		p.Note, p.NoteTestID = "The search is a job ID, so the list shows that job whatever its age: the window and the filters are not applied.", "by-id-note"
	case !v.KeyMode && v.Window.Defaulted:
		p.Note = "No dates were chosen, so only the last 24 hours are shown. Pick a longer window to look further back (up to " + strconv.Itoa(v.MaxDays) + " days at once)."
	}
	return p
}

// hidden is the toolbar form's hidden state: the sort, and the window preset
// and quick view (typing in the toolbar must not drop them).
func (v djView) hidden() []kit.HiddenField {
	h := append(v.Query.hidden(), v.Query.hiddenFields()...)
	if v.Query.Lens != "" {
		h = append(h, kit.HiddenField{Name: "lens", Value: v.Query.Lens})
	}
	if v.Query.ShowError {
		h = append(h, kit.HiddenField{Name: "showError", Value: "1"})
	}
	return h
}

func (v djView) hideClientCol() bool { return v.ActiveClient != "" }

func (v djView) colCount() int {
	n := 8 // checkbox, Job ID, Descriptor, Code, Group, Status, Created, Actions
	if !v.hideClientCol() {
		n++
	}
	if v.Query.ShowError {
		n++
	}
	return n
}

func djConfirm(id, title, message, label string, tone kit.ConfirmTone) kit.ConfirmDialogProps {
	return kit.ConfirmDialogProps{
		ID: id, Action: djPath, Title: title, Message: message, ConfirmLabel: label, Tone: tone,
		FormAttrs: templ.Attributes{"data-on:submit": kit.SubmitConfirm},
	}
}
