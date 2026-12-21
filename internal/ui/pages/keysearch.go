package pages

import (
	"cmp"
	"context"
	"net/url"
	"slices"
	"strconv"
	"strings"

	"github.com/a-h/templ"
	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/logres/internal/platform/client"
	"github.com/logres-io/logres/internal/platform/searchkey"
	"github.com/logres-io/logres/internal/platform/shared/auth"
	"seroni.logres.io/go/ui/kit"
)

// Key/value search integrated into the Events and Dispatch Jobs pages: a record
// is found by a key an application declared searchable (migration 180) and its
// exact value, narrowed by the page's Client, Application, Status, Message
// group, and optional time window filters.

const (
	// keyCapText is shown when a search matched more records than the cap.
	keyCapText = "Showing the newest 1,000 matches. Narrow the date range or add a filter."
	// keyNeedClientText is shown when a key and value are entered without a client filter.
	keyNeedClientText = "Choose a client in Filters to search by key."
	// keyNeedKeyText is shown when a value is entered without choosing a key.
	keyNeedKeyText = "Choose a key in Filters to search for this value."
	// keyLockedText is shown above the key and value controls while they are
	// locked for want of a client.
	keyLockedText = "Choose a client to search by key."
)

// KeyDirectory reads the keys applications declared searchable;
// *searchkey.Repository satisfies it. The console reads the table, not the
// stream processor's cache, which a console node does not necessarily run.
type KeyDirectory interface {
	ListAll(ctx context.Context) ([]searchkey.SearchableKey, error)
}

// keyFilter is the key/value part of the Events and Dispatch Jobs URLs.
type keyFilter struct {
	Key, Value string
}

func parseKeyFilter(v url.Values) keyFilter {
	return keyFilter{
		Key:   clipQuery(v.Get("key")),
		Value: strings.TrimSpace(clipQuery(v.Get("value"))),
	}
}

// legacyKeyClient reads the old ?view=key&client=... parameter so bookmarked
// Find-by-key links keep working after integrating into the main page.
func legacyKeyClient(v url.Values) string {
	return clipQuery(v.Get("client"))
}

func (k keyFilter) values() url.Values {
	v := url.Values{}
	if k.Key != "" {
		v.Set("key", k.Key)
	}
	if k.Value != "" {
		v.Set("value", k.Value)
	}
	return v
}

// hasAny reports whether either key or value is set in the query.
func (k keyFilter) hasAny() bool { return k.Key != "" || k.Value != "" }

// ready reports whether both key and value are set so a key search can run.
func (k keyFilter) ready() bool { return k.Key != "" && k.Value != "" }

// needsKey reports whether a value was typed without choosing a key.
func (k keyFilter) needsKey() bool { return k.Key == "" && k.Value != "" }

// pillLabel is the compact "key=value" label shown in the window bar pill.
func (k keyFilter) pillLabel() string {
	if !k.ready() {
		return ""
	}
	return k.Key + "=" + k.Value
}

// keyFilterProps configures the Key + Value filter controls inside the
// Filters popover.
type keyFilterProps struct {
	// ID prefixes the element ids (e.g. "ev-key", "dj-key").
	ID, Signal, Live string
	Options          []kit.Option
	Key, Value       string
	// NoKeys is true when no searchable keys are declared for the caller.
	NoKeys bool
	// LockSignal is the boolean signal that locks the controls while no client
	// is chosen; NeedsClient is its value for this render. A key search needs a
	// client, so until one is chosen the controls are dimmed and inert, with
	// keyLockedText above them. They are inert, not disabled: a disabled control
	// is left out of the filter form, and a key and value already in the address
	// (a link, or a search whose client was then cleared) must stay in it, so
	// that choosing a client runs the search.
	LockSignal  string
	NeedsClient bool
}

// keyNeedsClient reports whether a key search cannot run for want of a client
// (see resolveKeyClients).
func keyNeedsClient(selected []string, activeClients []kit.Option) bool {
	return len(resolveKeyClients(selected, activeClients)) == 0
}

func (p keyFilterProps) lockExpr() string { return "$" + kit.Signal(p.LockSignal) }

// lockSignals is the lock signal's value, for the live updates: the controls
// are not re-rendered by one, so the signal is what locks and unlocks them.
func (p keyFilterProps) lockSignals() map[string]any {
	return map[string]any{kit.Signal(p.LockSignal): p.NeedsClient}
}

// lockAttrs go on the element around the key and value controls.
func (p keyFilterProps) lockAttrs() templ.Attributes {
	return templ.Attributes{
		"data-signals:" + kit.SignalAttr(p.LockSignal): strconv.FormatBool(p.NeedsClient),
		"data-attr:inert":       p.lockExpr(),
		"data-class:opacity-50": p.lockExpr(),
	}
}

func (p keyFilterProps) lockClass() string {
	if p.NeedsClient {
		return keyFieldsClass + " opacity-50"
	}
	return keyFieldsClass
}

// keyFieldsClass lays the key and value controls out as the Filters popover
// lays out its own fields, so the element around them changes no spacing.
const keyFieldsClass = "fc-filter-popover-body"

func (p keyFilterProps) selectProps() kit.SearchSelectProps {
	return kit.SearchSelectProps{
		ID: p.ID, Name: "key", Label: "Search key", Signal: p.Signal,
		Options: p.Options, Selected: p.Key, Placeholder: "Any key",
		OptionAttrs: templ.Attributes{"data-on:change": p.Live},
	}
}

// declaredKeyState lists the declared keys the caller's applications have,
// narrowed to selectedApps when the Application filter is active, one option
// per key name, and reports whether the caller has any declared keys at all
// (ignoring selectedApps).
func declaredKeyState(ctx context.Context, dir KeyDirectory, apps ApplicationStore, ac *auth.AuthContext, selectedApps []string) (opts []kit.Option, anyDeclared bool, err error) {
	all, err := dir.ListAll(ctx)
	if err != nil {
		return nil, false, usecase.Internal("REPO", "list searchable keys failed", err)
	}
	var allowed map[string]bool
	if ac.IsApplicationScoped() {
		allowed = map[string]bool{}
		if apps != nil {
			list, err := apps.FindWithFilters(ctx, nil, nil)
			if err != nil {
				return nil, false, usecase.Internal("REPO", "find applications failed", err)
			}
			for _, a := range list {
				if ac.CanAccessApplication(string(a.ID)) {
					allowed[a.Code] = true
				}
			}
		}
	}
	seen := map[string]bool{}
	for _, k := range all {
		if allowed != nil && !allowed[k.ApplicationCode] {
			continue
		}
		anyDeclared = true
		if len(selectedApps) > 0 && !slices.Contains(selectedApps, k.ApplicationCode) {
			continue
		}
		seen[k.Key] = true
	}
	opts = make([]kit.Option, 0, len(seen))
	for key := range seen {
		opts = append(opts, kit.Option{Value: key, Label: key})
	}
	slices.SortFunc(opts, func(a, b kit.Option) int { return cmp.Compare(a.Value, b.Value) })
	return opts, anyDeclared, nil
}

// withChosenOption keeps a chosen value that is not an option (a linked
// search for a key since removed or belonging to another app), so the filter
// shows what was searched.
func withChosenOption(opts []kit.Option, chosen string) []kit.Option {
	if chosen == "" || slices.ContainsFunc(opts, func(o kit.Option) bool { return o.Value == chosen }) {
		return opts
	}
	return append(slices.Clone(opts), kit.Option{Value: chosen, Label: chosen})
}

// clientFilterOptionsWithNone appends "(no client)" to the caller's active
// client choices so records with no client can be filtered or key-searched.
func clientFilterOptionsWithNone(cs []client.Client, ac *auth.AuthContext) []kit.Option {
	return append(clientFilterOptions(cs, ac), kit.Option{Value: searchkey.NoClient, Label: "(no client)"})
}

// resolveKeyClients returns the client id(s) to pass to FindByKey: the
// explicitly selected client facet(s), or, when none are selected and the
// caller has exactly one active client, that client automatically.
func resolveKeyClients(selected []string, activeClients []kit.Option) []string {
	if len(selected) > 0 {
		return selected
	}
	if len(activeClients) == 1 {
		return []string{activeClients[0].Value}
	}
	return nil
}

// keyQueryFor builds a searchkey.Query for one or more client IDs, keeping
// ClientID populated for single-client searches and ClientIDs for multi-client
// searches.
func keyQueryFor(clients []string, key, value string) searchkey.Query {
	q := searchkey.Query{Key: key, Value: value}
	if len(clients) == 1 {
		q.ClientID = clients[0]
	} else {
		q.ClientIDs = clients
	}
	return q
}

func keyFilterSearchText(o kit.Option) string {
	if o.Label == o.Value {
		return strings.ToLower(o.Label)
	}
	return strings.ToLower(o.Label + " " + o.Value)
}

func keyFilterShowExpr(signal string) string {
	s := "$" + kit.Signal(signal)
	return "!" + s + ".trim() || el.dataset.filterText.includes(" + s + ".trim().toLowerCase())"
}

func keyFilterEmptyExpr(signal string) string {
	s := "$" + kit.Signal(signal)
	return s + ".trim() && ![...el.parentElement.querySelectorAll('[data-filter-text]')].some(o => o.dataset.filterText.includes(" + s + ".trim().toLowerCase()))"
}
