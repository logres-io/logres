package outbox

import (
	"cmp"
	"context"
	"errors"
	"fmt"
	"log/slog"
	"maps"
	"math/rand/v2"
	"slices"
	"strings"
	"sync"
	"sync/atomic"
	"time"

	"github.com/logres-io/logres/internal/common"
)

// Config tunes the outbox processor.
type Config struct {
	// PollInterval is the wait after a claim that came back short (fewer than BatchSize rows) or
	// empty: a full claim is followed by the next one at once while fewer than MaxInFlight rows
	// are in flight, so a standing backlog drains as fast as the platform takes it, not at
	// BatchSize rows per PollInterval. At MaxInFlight the next claim waits for in-flight rows to
	// settle (or for the next tick).
	PollInterval time.Duration
	// BatchSize is the most rows one claim takes, and the most rows one request carries.
	BatchSize int
	// MaxInFlight caps the claimed rows not yet settled; at or above it nothing is claimed.
	MaxInFlight int64
	HTTPTimeout time.Duration
	PlatformURL string
	AuthToken   string
	// TokenSource, when non-nil, supplies the platform bearer token per request
	// (self-refreshing) and takes precedence over the static AuthToken. Used by
	// the standalone poller to mint its own client_credentials token.
	TokenSource TokenSource
	// MaxRetries no longer does anything and is kept so callers that set it
	// still compile. It used to cap re-queues of a retryable failure, after
	// which the row kept its failure status and was never sent: an outage of a
	// few seconds lost events. A retryable failure is now retried until it
	// succeeds, with RetryBackoffBase..RetryBackoffMax between attempts.
	//
	// Deprecated: retryable failures are retried without a limit.
	MaxRetries int
	// RetryBackoffBase / RetryBackoffMax bound the hold after a retryable
	// failure (5xx, transport error, 401, an unreadable answer): the message
	// group (or, for ungrouped rows, the item type or the row) waits
	// RetryBackoffBase after its first consecutive failure, doubling with each
	// further one up to RetryBackoffMax, less up to a quarter of jitter.
	// Defaults 1 s and 5 min.
	RetryBackoffBase time.Duration
	RetryBackoffMax  time.Duration
	// RecoveryInterval / RecoveryThreshold drive crash recovery (OB2): every
	// RecoveryInterval, rows stuck IN_PROGRESS longer than RecoveryThreshold
	// (claimed by a since-crashed processor) are reset to PENDING.
	RecoveryInterval  time.Duration
	RecoveryThreshold time.Duration
	// MaxConcurrentGroups caps how many distinct message groups dispatch
	// concurrently (OB7). <= 0 = unbounded.
	MaxConcurrentGroups int
	// BlockOnError stops a message group at a non-retryable failure until an
	// operator unblocks (retries) or skips the row, releasing the rest of the
	// group to re-run in order behind it (OB4 ordering guarantee). The block
	// is rebuilt from the stored failed rows at start-up. Default true.
	// Ungrouped items are unaffected. Off, a non-retryable row is left failed
	// and its group carries on past it.
	BlockOnError bool
	// DBTimeout bounds each repository call the processor makes, so that a locked table or a
	// stuck connection fails the call instead of hanging the poll loop. 0: no bound (the call
	// ends with Run's context).
	DBTimeout time.Duration
	// TakeoverRecoveryDelay, when > 0 and the repository is a [ClaimRecoverer], returns to
	// PENDING, this long after each leadership begins, the rows left IN_PROGRESS by claims made
	// before it began (a previous leader's, or this poller's own before a restart), instead of
	// waiting RecoveryThreshold for them. It must exceed HTTPTimeout: a previous leader stops
	// sending before this leadership begins (see Processor.IsLeader), and every request it sent
	// is over HTTPTimeout later, so no row is put back while its request may still be running.
	// Until then those rows' message groups are not claimed at all (ClaimPending passes over a
	// group with a row IN_PROGRESS), so a group's order holds across the takeover.
	TakeoverRecoveryDelay time.Duration
	// MaxRequestBytes is the largest request body the processor sends, in
	// bytes (FC_OUTBOX_MAX_REQUEST_BYTES). Both ungrouped batches and
	// cross-group head-of-line waves are cut at BatchSize rows or at this many
	// bytes, whichever comes first; a request always carries at least one row,
	// so a row larger than this is sent on its own. <= 0 is
	// DefaultMaxRequestBytes: half the platform's default batch cap
	// (FC_INGEST_BATCH_MAX_BYTES, 16 MiB), so a request this size is accepted
	// with room to spare.
	MaxRequestBytes int
	// AdminAuthToken, when non-empty, requires callers of AdminHandler() to
	// authenticate with "Authorization: Bearer <AdminAuthToken>"
	// (FC_OUTBOX_ADMIN_AUTH_TOKEN). Mandatory on non-loopback admin binds
	// (see CheckAdminBind).
	AdminAuthToken string
}

// DefaultConfig returns the standard outbox defaults.
func DefaultConfig() Config {
	return Config{
		PollInterval:        1 * time.Second,
		BatchSize:           100,
		MaxRequestBytes:     DefaultMaxRequestBytes,
		MaxInFlight:         1000,
		HTTPTimeout:         30 * time.Second,
		RetryBackoffBase:    defaultRetryBackoffBase,
		RetryBackoffMax:     defaultRetryBackoffMax,
		RecoveryInterval:    60 * time.Second,
		RecoveryThreshold:   5 * time.Minute,
		MaxConcurrentGroups: 10,
		BlockOnError:        true,
	}
}

const (
	defaultRetryBackoffBase = time.Second
	defaultRetryBackoffMax  = 5 * time.Minute
)

// DefaultMaxRequestBytes is Config.MaxRequestBytes's default: 8 MiB, half the
// platform's default batch cap (FC_INGEST_BATCH_MAX_BYTES).
const DefaultMaxRequestBytes = 8 << 20

// maxRequestBytes is Config.MaxRequestBytes, or its default.
func (p *Processor) maxRequestBytes() int {
	if p.cfg.MaxRequestBytes > 0 {
		return p.cfg.MaxRequestBytes
	}
	return DefaultMaxRequestBytes
}

// retryBackoff is the hold after the n-th consecutive retryable failure (n >= 1): base doubled
// n-1 times, at most ceiling, less jitter (in [0, 1)) times a quarter of it.
func retryBackoff(n int, base, ceiling time.Duration, jitter float64) time.Duration {
	if base <= 0 {
		base = defaultRetryBackoffBase
	}
	if ceiling < base {
		ceiling = base
	}
	d := base
	for i := 1; i < n && d < ceiling; i++ {
		d *= 2
	}
	d = min(d, ceiling)
	return d - time.Duration(jitter*float64(d)/4)
}

// Processor wires the outbox pipeline:
//
//	repo.ClaimPending → groupDistributor → httpDispatcher → repo.MarkSuccess/Failed
//
// No row is ever given up on. A retryable failure puts the row back to PENDING
// and holds what it belongs to — its message group, else its type (the whole
// request failed) or the row alone — with a growing backoff; a non-retryable
// failure leaves the row failed and blocks its group (BlockOnError) until an
// operator resolves it, and the block outlives a restart.
type Processor struct {
	cfg          Config
	repo         Repository
	dispatcher   *HTTPDispatcher
	groupBatcher *groupBatcher
	groups       *GroupStateManager
	inFlight     atomic.Int64
	totalSucceed atomic.Uint64
	totalFailed  atomic.Uint64
	totalRetried atomic.Uint64

	// IsLeader gates polling; nil means always-leader (single instance /
	// standby disabled). When standby is enabled only the leader polls — the
	// Mongo backend has no atomic claim, so a single active poller avoids
	// double-claims. It is also checked before every request to the platform
	// (immediately before it is sent): a claimed row whose turn comes after
	// the leadership is lost is put back to PENDING unsent, and only the
	// leader listens for push notifications.
	IsLeader func() bool
	// Term, when set, numbers the leaderships (it changes each time the
	// leadership is taken): a new term reloads the stored state even if no
	// poll saw IsLeader false in between.
	Term func() uint64
	term uint64

	// takeover recovery of the current leadership (see Config.TakeoverRecoveryDelay); Run's
	// goroutine only.
	recoverAt     time.Time
	recoverBefore time.Time

	actMu sync.Mutex
	act   Activity

	// prepared is set once the start-up sweep and the blocked-group rebuild
	// have run for the current leadership (see prepare). Read and written by
	// the Run goroutine only.
	prepared bool

	// holds keeps what must wait until its time: a message group, an item type
	// (its ungrouped rows) or a single row. A 429's Retry-After sets one, and so
	// does a retryable failure, for a backoff that grows with the key's
	// consecutive failures (failures).
	holdMu   sync.Mutex
	holds    map[string]time.Time
	failures map[string]int

	// rateHolds are the rate-limit holds in force, per item type (see rateLimit); rateLimited
	// counts the rows the platform refused with a 429 since start.
	rateMu      sync.Mutex
	rateHolds   map[common.OutboxItemType]*rateHold
	rateLimited atomic.Uint64

	// settled is signalled (never closed) each time claimed rows settle, so a poll loop waiting at
	// MaxInFlight with a backlog claims again at once. Buffered 1: one signal is enough.
	settled chan struct{}
	// work counts the dispatch goroutines, so Run can let them record their outcome on a stop.
	work sync.WaitGroup
}

// rateHold is one rate-limit hold of an item type: from the first 429 until no 429 of the type has
// come for rateHoldQuiet after its last hold passed.
type rateHold struct {
	since, until time.Time
	retryAfter   time.Duration // the last Retry-After
	refusals     int           // requests refused
	rows         int           // rows refused
	groups       map[string]struct{}
}

// RateLimitHold is a rate-limit hold in force, for the status/admin surface.
type RateLimitHold struct {
	ItemType common.OutboxItemType `json:"itemType"`
	Since    time.Time             `json:"since"`
	// Until is when its last hold passes; the hold is over once no 429 has come for a while after.
	Until time.Time `json:"until"`
	// RetryAfter is the platform's last Retry-After, as a Go duration ("1s").
	RetryAfter string `json:"retryAfter"`
	// Refusals counts the refused requests, Rows their rows, Groups the distinct message groups
	// held (0 for ungrouped rows, which are held by type).
	Refusals int `json:"refusals"`
	Rows     int `json:"rows"`
	Groups   int `json:"groups"`
}

const (
	// rateHoldQuiet is how long after its last hold passed a rate-limit hold is reported over: a
	// platform that refuses every second or so holds one hold, not one per refusal.
	rateHoldQuiet = 5 * time.Second
	// stopRecordTimeout bounds a call that records an outcome once Run's context is cancelled: a
	// stopping poller still returns its rows (or deletes the delivered ones) at once, instead of
	// leaving them IN_PROGRESS for crash recovery.
	stopRecordTimeout = 3 * time.Second
	// stopWait bounds how long Run waits, on a stop, for the dispatches to record their outcome. It
	// is under the 5 s the standalone poller gives Run to return.
	stopWait = 4 * time.Second
)

// Hold key prefixes: what a hold applies to.
const (
	holdGroupPrefix = "group:"
	holdTypePrefix  = "type:"
	holdItemPrefix  = "item:"
)

// holdKey names what a 429 holds: the item's message group, else its type (ungrouped rows are
// sent in batches per type).
func holdKey(item Item) string {
	if grouped(item) {
		return holdGroupPrefix + *item.MessageGroup
	}
	return holdTypePrefix + string(item.ItemType)
}

// itemHoldKey names a hold on one ungrouped row.
func itemHoldKey(item Item) string { return holdItemPrefix + item.ID }

func grouped(item Item) bool { return item.MessageGroup != nil && *item.MessageGroup != "" }

func (p *Processor) hold(item Item, d time.Duration) { p.holdUntil(holdKey(item), time.Now().Add(d)) }

// holdUntil holds key until until, or keeps a later hold it already has: a straggling answer
// never shortens a hold.
func (p *Processor) holdUntil(key string, until time.Time) {
	p.holdMu.Lock()
	defer p.holdMu.Unlock()
	if p.holds == nil {
		p.holds = map[string]time.Time{}
	}
	if until.After(p.holds[key]) {
		p.holds[key] = until
	}
}

// backoff records a retryable failure of key and holds it for the backoff of its consecutive
// failures. A failure that comes back while key is already held was sent before the hold (another
// batch of the same type in flight) and does not escalate it. It logs each escalation once.
func (p *Processor) backoff(key string, item Item, out DispatchOutcome) {
	now := time.Now()
	p.holdMu.Lock()
	if p.holds == nil {
		p.holds = map[string]time.Time{}
	}
	if p.failures == nil {
		p.failures = map[string]int{}
	}
	if now.Before(p.holds[key]) {
		p.holdMu.Unlock()
		return
	}
	p.failures[key]++
	n := p.failures[key]
	d := retryBackoff(n, p.cfg.RetryBackoffBase, p.cfg.RetryBackoffMax, rand.Float64()) //nolint:gosec // G404: jitter, not a secret
	p.holds[key] = now.Add(d)
	p.holdMu.Unlock()
	slog.Warn("outbox holding after a retryable failure; the row stays pending and is retried",
		"hold", key, "consecutiveFailures", n, "retryIn", d.Round(time.Millisecond),
		"id", item.ID, "attempts", item.AttemptCount+1, "status", out.Status.String(), "error", out.Message)
}

// recovered forgets key's consecutive failures after a success, logging the recovery.
func (p *Processor) recovered(key string) {
	p.holdMu.Lock()
	n := p.failures[key]
	delete(p.failures, key)
	p.holdMu.Unlock()
	if n > 0 {
		slog.Info("outbox delivering again after retryable failures", "hold", key, "consecutiveFailures", n)
	}
}

// held reports whether item's group (or type, or the row itself) is held now.
func (p *Processor) held(item Item) bool { return p.heldAt(item, time.Now()) }

// heldAt reports whether item's group (or type, or the row itself) is held at now, and forgets
// holds that have passed by then.
func (p *Processor) heldAt(item Item, now time.Time) bool {
	p.holdMu.Lock()
	defer p.holdMu.Unlock()
	if len(p.holds) == 0 {
		return false
	}
	for k, until := range p.holds {
		if !now.Before(until) {
			delete(p.holds, k)
		}
	}
	if now.Before(p.holds[holdKey(item)]) {
		return true
	}
	return !grouped(item) && now.Before(p.holds[itemHoldKey(item)])
}

// HoldInfo is one current hold (for the status/admin surface).
type HoldInfo struct {
	// Key is "group:<message group>", "type:<item type>" (ungrouped rows of the type) or
	// "item:<row id>".
	Key   string    `json:"key"`
	Until time.Time `json:"until"`
	// ConsecutiveFailures counts the retryable failures behind the hold; 0 for a 429 hold.
	ConsecutiveFailures int `json:"consecutiveFailures"`
}

// Holds returns the holds in force now: what is waiting out a 429 or a retryable failure.
func (p *Processor) Holds() []HoldInfo {
	now := time.Now()
	p.holdMu.Lock()
	defer p.holdMu.Unlock()
	out := make([]HoldInfo, 0, len(p.holds))
	for k, until := range p.holds {
		if now.Before(until) {
			out = append(out, HoldInfo{Key: k, Until: until.UTC(), ConsecutiveFailures: p.failures[k]})
		}
	}
	slices.SortFunc(out, func(a, b HoldInfo) int { return strings.Compare(a.Key, b.Key) })
	return out
}

// rateLimit holds what the platform refused with a 429 for retryAfter (each row's message group,
// or its type for an ungrouped row), before the rows go back to PENDING, and records the
// rate-limit hold of their type: it logs one line when a hold starts and none for the refusals
// that come while it lasts (endRateHolds logs its end). items are the refused rows of one request,
// or of one wave, all of one type.
func (p *Processor) rateLimit(items []Item, retryAfter time.Duration) {
	if len(items) == 0 {
		return
	}
	now := time.Now()
	until := now.Add(retryAfter)
	groups := map[string]struct{}{}
	for _, it := range items {
		p.holdUntil(holdKey(it), until)
		if grouped(it) {
			groups[*it.MessageGroup] = struct{}{}
		}
	}
	p.rateLimited.Add(uint64(len(items)))
	t := items[0].ItemType
	p.rateMu.Lock()
	if p.rateHolds == nil {
		p.rateHolds = map[common.OutboxItemType]*rateHold{}
	}
	h := p.rateHolds[t]
	started := h == nil
	if started {
		h = &rateHold{since: now, groups: map[string]struct{}{}}
		p.rateHolds[t] = h
	}
	if until.After(h.until) {
		h.until = until
	}
	h.retryAfter = retryAfter
	h.refusals++
	h.rows += len(items)
	maps.Copy(h.groups, groups)
	p.rateMu.Unlock()
	if started {
		slog.Warn("outbox rate-limit hold: the platform refuses this type for now; its rows wait in the outbox and go again after the Retry-After",
			"type", string(t), "groups", len(groups), "rows", len(items), "retryAfter", retryAfter)
	}
}

// endRateHolds ends, and logs, the rate-limit holds whose last hold passed rateHoldQuiet before now
// with no 429 since.
func (p *Processor) endRateHolds(now time.Time) {
	type ended struct {
		t common.OutboxItemType
		h *rateHold
	}
	var over []ended
	p.rateMu.Lock()
	for t, h := range p.rateHolds {
		if now.Sub(h.until) >= rateHoldQuiet {
			over = append(over, ended{t, h})
			delete(p.rateHolds, t)
		}
	}
	p.rateMu.Unlock()
	for _, e := range over {
		slog.Info("outbox rate-limit hold over",
			"type", string(e.t), "held", e.h.until.Sub(e.h.since).Round(time.Millisecond),
			"refusals", e.h.refusals, "rows", e.h.rows, "groups", len(e.h.groups))
	}
}

// RateLimitHolds returns the rate-limit holds in force: the item types the platform is refusing
// with a 429 (the push gateway's PUSH_RATE or PUSH_PAUSED, for one).
func (p *Processor) RateLimitHolds() []RateLimitHold {
	p.rateMu.Lock()
	defer p.rateMu.Unlock()
	out := make([]RateLimitHold, 0, len(p.rateHolds))
	for t, h := range p.rateHolds {
		out = append(out, RateLimitHold{
			ItemType: t, Since: h.since.UTC(), Until: h.until.UTC(), RetryAfter: h.retryAfter.String(),
			Refusals: h.refusals, Rows: h.rows, Groups: len(h.groups),
		})
	}
	slices.SortFunc(out, func(a, b RateLimitHold) int { return strings.Compare(string(a.ItemType), string(b.ItemType)) })
	return out
}

// RateLimited returns how many rows the platform refused with a 429 since process start (each
// refusal of a row counts; the row is sent again).
func (p *Processor) RateLimited() uint64 { return p.rateLimited.Load() }

// claimFilter is what the next claim leaves alone: inactive groups and the holds in force at now.
func (p *Processor) claimFilter(now time.Time) ClaimFilter {
	f := ClaimFilter{Groups: p.groups.Inactive()}
	p.holdMu.Lock()
	defer p.holdMu.Unlock()
	for k, until := range p.holds {
		if !now.Before(until) {
			continue
		}
		switch {
		case strings.HasPrefix(k, holdGroupPrefix):
			f.Groups = append(f.Groups, strings.TrimPrefix(k, holdGroupPrefix))
		case strings.HasPrefix(k, holdTypePrefix):
			f.Types = append(f.Types, common.OutboxItemType(strings.TrimPrefix(k, holdTypePrefix)))
		case strings.HasPrefix(k, holdItemPrefix):
			f.IDs = append(f.IDs, strings.TrimPrefix(k, holdItemPrefix))
		}
	}
	return f
}

// NewProcessor wires a processor.
func NewProcessor(cfg Config, repo Repository) *Processor {
	d := NewHTTPDispatcher(cfg.PlatformURL, cfg.AuthToken, cfg.HTTPTimeout)
	d.tokenSource = cfg.TokenSource
	p := &Processor{
		cfg:        cfg,
		repo:       repo,
		dispatcher: d,
		groups:     NewGroupStateManager(),
		settled:    make(chan struct{}, 1),
	}
	p.groupBatcher = newGroupBatcher(cfg.MaxConcurrentGroups, runMaxRows(cfg.BatchSize), p.maxRequestBytes())
	d.gate = p.leading
	return p
}

// settle counts n claimed rows as settled (recorded, put back or left to crash recovery) and wakes
// a poll loop waiting at MaxInFlight.
func (p *Processor) settle(n int) {
	if n == 0 {
		return
	}
	p.inFlight.Add(-int64(n))
	select {
	case p.settled <- struct{}{}:
	default: // a wake-up is already pending (or nobody waits: NewProcessor makes the channel)
	}
}

// leading reports whether this processor may claim and send now.
func (p *Processor) leading() bool { return p.IsLeader == nil || p.IsLeader() }

// dbCtx bounds one repository call by Config.DBTimeout.
func (p *Processor) dbCtx(ctx context.Context) (context.Context, context.CancelFunc) {
	if p.cfg.DBTimeout <= 0 {
		return ctx, func() {}
	}
	return context.WithTimeout(ctx, p.cfg.DBTimeout)
}

// recordCtx bounds a repository call that records what already happened to claimed rows (delivered,
// refused, failed, or put back unsent). It is detached from ctx's cancel: a poller that is
// stopping still records it, so a clean stop deletes what was delivered and returns the rest to
// PENDING at once instead of leaving them IN_PROGRESS until crash recovery. Once ctx is cancelled
// the call is bounded by stopRecordTimeout (or Config.DBTimeout, if shorter); before that, by
// Config.DBTimeout as every repository call is.
func (p *Processor) recordCtx(ctx context.Context) (context.Context, context.CancelFunc) {
	detached := context.WithoutCancel(ctx)
	if ctx.Err() == nil {
		return p.dbCtx(detached)
	}
	d := stopRecordTimeout
	if p.cfg.DBTimeout > 0 {
		d = min(d, p.cfg.DBTimeout)
	}
	return context.WithTimeout(detached, d)
}

// Activity is what the poll loop last did, for a health check.
type Activity struct {
	// LastIteration is when the poll loop last finished handling a tick (in any role).
	LastIteration time.Time
	// LastClaimOK is when a claim last returned without an error.
	LastClaimOK time.Time
	// LastClaimError is when a claim last failed, ClaimError its error and ClaimTimedOut whether
	// it ran out of Config.DBTimeout (a locked table or a slow database: a restart cannot help).
	LastClaimError time.Time
	ClaimError     string
	ClaimTimedOut  bool
}

// Activity returns a snapshot of the poll loop's activity.
func (p *Processor) Activity() Activity {
	p.actMu.Lock()
	defer p.actMu.Unlock()
	return p.act
}

// LastIteration is when the poll loop last finished handling a tick.
func (p *Processor) LastIteration() time.Time { return p.Activity().LastIteration }

func (p *Processor) noteClaim(err error) {
	now := time.Now()
	p.actMu.Lock()
	defer p.actMu.Unlock()
	if err == nil {
		p.act.LastClaimOK = now
		return
	}
	p.act.LastClaimError, p.act.ClaimError = now, err.Error()
	p.act.ClaimTimedOut = errors.Is(err, context.DeadlineExceeded)
}

func (p *Processor) noteIteration() {
	now := time.Now()
	p.actMu.Lock()
	p.act.LastIteration = now
	p.actMu.Unlock()
}

// prepare runs before the first claim of a leadership: it returns rows an older version left in a
// retryable failure status to PENDING, marks rows an older version refused (no marker) as skipped
// before upgrade, and (BlockOnError) loads the blocked groups from the rows this version refused
// (BlockingMarker), so a restart or a new leader never moves a group past its poison row. Until it
// succeeds nothing is claimed.
func (p *Processor) prepare(parent context.Context) error {
	ctx, cancel := p.dbCtx(parent)
	defer cancel()
	p.recoverAt = time.Time{}
	if cr, ok := p.repo.(ClaimRecoverer); ok && p.cfg.TakeoverRecoveryDelay > 0 {
		before, err := cr.DBNow(ctx)
		if err != nil {
			return fmt.Errorf("read the database clock: %w", err)
		}
		p.recoverBefore, p.recoverAt = before, time.Now().Add(p.cfg.TakeoverRecoveryDelay)
	}
	n, err := p.repo.RequeueRetryableFailures(ctx)
	if err != nil {
		return fmt.Errorf("requeue retryable failures: %w", err)
	}
	if n > 0 {
		slog.Warn("outbox returned rows left in a retryable failure status to pending", "count", n)
	} else {
		slog.Info("outbox start-up sweep: no rows left in a retryable failure status")
	}
	legacy, err := p.repo.MarkLegacyRefusals(ctx)
	if err != nil {
		return fmt.Errorf("mark legacy refusals: %w", err)
	}
	if legacy > 0 {
		slog.Warn("outbox marked rows refused by an earlier version as skipped before upgrade; their groups carry on",
			"count", legacy, "marker", SkippedBeforeUpgradeMarker)
	}
	if !p.cfg.BlockOnError {
		return nil
	}
	heads, err := p.repo.BlockingFailures(ctx)
	if err != nil {
		return fmt.Errorf("load blocking failures: %w", err)
	}
	blocks := make([]GroupInfo, 0, len(heads))
	for _, h := range heads {
		if !grouped(h) {
			continue
		}
		msg := StripMarkers(h.StatusMessage)
		blocks = append(blocks, GroupInfo{Group: *h.MessageGroup, Status: GroupBlocked, BlockedItemID: h.ID, Error: msg})
		slog.Warn("outbox message group blocked by a stored failure; unblock or skip it to resume",
			"group", *h.MessageGroup, "id", h.ID, "status", h.Status.String(), "error", msg)
	}
	p.groups.ReplaceBlocked(blocks)
	slog.Info("outbox blocked groups loaded from stored failures", "count", len(blocks))
	return nil
}

// Run drives the processor until ctx is cancelled. Two tickers: the poll
// loop (claim + dispatch) and the crash-recovery loop (reset stuck rows).
//
// A claim that comes back full (BatchSize rows) means a backlog stands: the next claim follows at
// once while fewer than MaxInFlight rows are in flight, and, at MaxInFlight, as soon as claimed
// rows settle. Only a short or empty claim waits for the next tick (or a push wake-up).
//
// On a stop Run waits (up to stopWait) for the dispatches under way to record their outcome, so
// the rows they hold are deleted or put back to PENDING before it returns.
func (p *Processor) Run(ctx context.Context) {
	tick := time.NewTicker(p.cfg.PollInterval)
	defer tick.Stop()
	recoveryInterval := p.cfg.RecoveryInterval
	if recoveryInterval <= 0 {
		recoveryInterval = 60 * time.Second
	}
	recoveryTick := time.NewTicker(recoveryInterval)
	defer recoveryTick.Stop()
	// A repository that can listen wakes the loop when a PUSH row is written (ChannelPush). Only
	// the leader listens: a standby keeps no connection for it.
	var woken chan struct{}
	var stopListening context.CancelFunc
	listen := func(on bool) {}
	if w, ok := p.repo.(Waker); ok {
		woken = make(chan struct{}, 1)
		listen = func(on bool) {
			switch {
			case on && stopListening == nil:
				var listenCtx context.Context
				listenCtx, stopListening = context.WithCancel(ctx)
				go w.Listen(listenCtx, func() {
					select {
					case woken <- struct{}{}:
					default: // one wake is already pending
					}
				})
			case !on && stopListening != nil:
				stopListening()
				stopListening = nil
			}
		}
		defer func() { listen(false) }()
		listen(p.leading())
	}
	p.noteIteration()
	backlog := false // the last claim came back full (or was held back at MaxInFlight)
	for {
		if backlog && p.inFlight.Load() < p.cfg.MaxInFlight {
			// a backlog stands and there is room: claim again at once
			select {
			case <-ctx.Done(): // shutdown
				p.stop()
				return
			case <-recoveryTick.C: // crash recovery is due; it must not wait for the backlog
				p.recoverStuck(ctx)
			default:
				backlog = p.poll(ctx, listen)
			}
			p.noteIteration()
			continue
		}
		var settled <-chan struct{} // nil (never ready) unless a backlog waits at MaxInFlight
		if backlog {
			settled = p.settled
		}
		select {
		case <-ctx.Done(): // shutdown
			p.stop()
			return
		case <-woken: // a PUSH row was written
			backlog = p.poll(ctx, listen)
		case <-tick.C: // the poll interval passed
			backlog = p.poll(ctx, listen)
		case <-settled: // claimed rows settled below MaxInFlight; the loop claims again
		case <-recoveryTick.C: // crash recovery is due
			p.recoverStuck(ctx)
		}
		p.noteIteration()
	}
}

// stop waits, at most stopWait, for the dispatches under way to record their outcome (they see the
// cancelled context: a request not yet answered is given up and its rows are put back).
func (p *Processor) stop() {
	done := make(chan struct{}) // closed by the waiter below once every dispatch returned
	go func() {
		p.work.Wait()
		close(done)
	}()
	select {
	case <-done: // every dispatch recorded its outcome
		slog.Info("outbox processor stopped")
	case <-time.After(stopWait): // a dispatch is stuck; its rows are left to crash recovery
		slog.Warn("outbox processor stopped with dispatches still running; crash recovery returns their rows",
			"inFlight", p.inFlight.Load())
	}
}

// recoverStuck is the crash-recovery tick: the leader returns rows IN_PROGRESS longer than
// RecoveryThreshold to PENDING.
func (p *Processor) recoverStuck(ctx context.Context) {
	if !p.leading() {
		return
	}
	threshold := p.cfg.RecoveryThreshold
	if threshold <= 0 {
		threshold = 5 * time.Minute
	}
	rctx, cancel := p.dbCtx(ctx)
	defer cancel()
	if n, err := p.repo.RecoverStuck(rctx, threshold); err != nil {
		slog.Warn("outbox recover stuck failed", "err", err)
	} else if n > 0 {
		slog.Info("outbox recovered stuck items", "count", n)
	}
}

// poll is one turn of the poll loop: only the leader claims; a new leadership reloads the stored
// state; the takeover recovery runs when it is due. It reports whether a backlog may stand: the
// claim came back full, or nothing was claimed because MaxInFlight rows are in flight.
func (p *Processor) poll(ctx context.Context, listen func(bool)) bool {
	p.endRateHolds(time.Now())
	if !p.leading() {
		p.prepared = false // only the leader polls; a new leadership reloads the stored state
		listen(false)
		return false
	}
	if p.Term != nil {
		if t := p.Term(); t != p.term {
			p.term, p.prepared = t, false
		}
	}
	listen(true)
	if p.inFlight.Load() >= p.cfg.MaxInFlight {
		return true // backpressure: claim again once rows settle
	}
	full := p.tick(ctx)
	if p.prepared && !p.recoverAt.IsZero() && !time.Now().Before(p.recoverAt) {
		cr := p.repo.(ClaimRecoverer) //nolint:errcheck // recoverAt is set only for a ClaimRecoverer
		rctx, cancel := p.dbCtx(ctx)
		n, err := cr.RecoverClaimedBefore(rctx, p.recoverBefore)
		cancel()
		if err != nil {
			slog.Warn("outbox could not return the rows claimed before this leadership; retrying", "err", err)
			return full
		}
		p.recoverAt = time.Time{}
		if n > 0 {
			slog.Warn("outbox returned rows claimed before this leadership began (a previous leader's) to pending",
				"count", n)
		}
	}
	return full
}

// tick claims once and dispatches what it claimed. It reports whether the claim came back full
// (BatchSize rows, some of them dispatched): a backlog may stand, so the poll loop claims again at
// once. A claim whose rows all went straight back (held, paused, the leadership lost) is not full:
// claiming again at once would only take them again.
func (p *Processor) tick(ctx context.Context) bool {
	if !p.prepared {
		if err := p.prepare(ctx); err != nil {
			slog.Warn("outbox start-up preparation failed; nothing is claimed until it succeeds", "err", err)
			return false
		}
		p.prepared = true
	}
	cctx, cancel := p.dbCtx(ctx)
	items, err := p.repo.ClaimPending(cctx, p.cfg.BatchSize, p.claimFilter(time.Now()))
	cancel()
	p.noteClaim(err)
	if err != nil {
		slog.Warn("outbox claim failed", "err", err)
		return false
	}
	if len(items) == 0 {
		return false
	}
	// A claim's rows come back in no particular order (UPDATE ... RETURNING), and rows written in
	// the same instant tie on created_at: order them as written, (created_at, id), before a group's
	// rows go to its serial lane. The id breaks ties: a TSID grows with time.
	slices.SortStableFunc(items, func(a, b Item) int {
		return cmp.Or(a.CreatedAt.Compare(b.CreatedAt), strings.Compare(a.ID, b.ID))
	})

	// Partition the claim: grouped items keep strict per-group FIFO +
	// block-on-error while batching the head-of-line item of distinct active
	// groups of the same ItemType into one HTTP request (groupBatcher);
	// ungrouped items are batched by ItemType (OB4 throughput — there's no
	// ordering to preserve for them), each batch cut into requests by count
	// and bytes (dispatchBatch).
	byType := make(map[common.OutboxItemType][]Item)
	var groupedItems []Item
	// One instant for the whole claim, and a group (or type) that had a row put back stays put
	// back for the rest of the claim: a hold expiring, or a group resuming, half-way through must
	// not send a later row ahead of an earlier one.
	now := time.Now()
	putBack := map[string]bool{}
	var release []string
	defer func() { p.releaseIDs(ctx, release) }()
	if !p.leading() {
		// the leadership went while the claim ran: send nothing, put every row back
		for _, item := range items {
			release = append(release, item.ID)
		}
		return false
	}
	for _, item := range items {
		key := holdKey(item)
		// a group (or type, or row) that is waiting: back to PENDING, no penalty
		if putBack[key] || p.heldAt(item, now) {
			putBack[key] = true
			release = append(release, item.ID)
			continue
		}
		if grouped(item) {
			// State machine: skip a Paused/Blocked group — release its claimed
			// items back to PENDING (re-claimed once the group is resumed/
			// unblocked) instead of dispatching past a block.
			if !p.groups.IsActive(*item.MessageGroup) {
				putBack[key] = true
				release = append(release, item.ID)
				continue
			}
			groupedItems = append(groupedItems, item)
			continue
		}
		byType[item.ItemType] = append(byType[item.ItemType], item)
	}
	if len(groupedItems) > 0 {
		p.inFlight.Add(int64(len(groupedItems)))
		p.dispatchGroupedWaves(ctx, p.groupBatcher.enqueue(groupedItems))
	}
	for _, batch := range byType {
		p.inFlight.Add(int64(len(batch)))
		p.work.Go(func() { p.dispatchBatch(ctx, batch) })
	}
	return len(items) >= p.cfg.BatchSize && len(release) < len(items)
}

// dispatchBatch sends a batch of ungrouped, same-ItemType items (OB4) in as
// few HTTP calls as the limits allow, and records each item's outcome —
// MarkSuccess in bulk, and per item the same rules as dispatch: a retryable
// failure goes back to PENDING under a hold, a non-retryable one keeps its
// failure status. When a request failed as a whole, or every item failed
// retryably, the type is held; otherwise only the failed rows are, so one bad
// row does not slow its whole type.
//
// The cut (docs/payload-offload-design.md, section 8). The batch is sent in
// requests of at most BatchSize rows and MaxRequestBytes bytes, in claim
// order, one after the other; a row larger than MaxRequestBytes goes alone.
// A request the platform refuses as too large (413) is split in two and the
// halves sent in order; a single row refused so is a terminal BAD_REQUEST.
// Once a request fails as a whole (a retryable failure, a 429, the
// leadership lost), the later requests are not sent and their rows are put
// back untouched, after the hold is set.
//
// How the cut meets message groups: grouped rows are dispatched by
// groupBatcher in head-of-line waves holding each group's head run (one row,
// or for PUSH a group's consecutive rows in written order, see runsKeepOrder),
// all of the same ItemType, using sendCutGrouped so each wave is cut between
// runs by count and bytes and bisected on 413 or whole-request 400/403.
// A group's next run is never sent until the one before it is delivered, a
// cut never splits a run, and a split holds back (NotSent) the later rows of a
// group whose earlier row was not delivered: so neither can deliver a later
// row of a group before an earlier one. A grouped row refused as too large on
// its own is a terminal BAD_REQUEST, which blocks its group (BlockOnError)
// without affecting peer groups in the same wave. Ungrouped rows have no order
// to keep; they go here, in claim order.
func (p *Processor) dispatchBatch(ctx context.Context, batch []Item) {
	defer p.settle(len(batch))
	outcomes, requestFailed := p.dispatcher.sendCut(ctx, batch, p.cfg.BatchSize, p.maxRequestBytes())
	var succeeded []string
	var retry []Item
	// Rows not sent (the leadership lost, or an earlier request of the batch
	// failed) and rows the platform asked to wait for (429) go back to PENDING
	// untouched once the holds below are set, so no poll can claim them ahead
	// of the hold.
	var unsent []string
	defer func() { p.releaseIDs(ctx, unsent) }()
	var limited []Item
	var limitedFor time.Duration
	defer func() { p.rateLimit(limited, limitedFor) }() // runs before the release above
	for _, item := range batch {
		out, ok := outcomes[item.ID]
		if !ok {
			out = DispatchOutcome{Status: common.OutboxInternalError, Message: "no per-item result"}
		}
		if out.NotSent {
			unsent = append(unsent, item.ID)
			continue
		}
		if out.RetryAfter > 0 {
			limited = append(limited, item)
			limitedFor = max(limitedFor, out.RetryAfter)
			unsent = append(unsent, item.ID)
			continue
		}
		switch {
		case out.Status == common.OutboxSuccess:
			succeeded = append(succeeded, item.ID)
			p.totalSucceed.Add(1)
		case out.Status.IsRetryable():
			retry = append(retry, item)
		default:
			p.refuse(ctx, item, out)
		}
	}
	if len(succeeded) > 0 {
		mctx, cancel := p.recordCtx(ctx)
		err := p.repo.MarkSuccess(mctx, succeeded)
		cancel()
		if err != nil {
			slog.Warn("outbox mark success failed (batch)", "count", len(succeeded), "err", err)
		}
	}
	if len(retry) == 0 {
		if len(succeeded) > 0 {
			p.recovered(holdKey(batch[0]))
			for _, item := range batch {
				p.recovered(itemHoldKey(item))
			}
		}
		return
	}
	// Hold before the rows go back to PENDING, so no poll can claim them ahead of the hold.
	if requestFailed || len(retry) == len(batch) {
		p.backoff(holdKey(retry[0]), retry[0], outcomes[retry[0].ID])
	} else {
		p.recovered(holdKey(batch[0]))
		for _, item := range retry {
			p.backoff(itemHoldKey(item), item, outcomes[item.ID])
		}
	}
	for _, item := range retry {
		out := outcomes[item.ID]
		p.requeue(ctx, item, out)
	}
}

// requeue records a retryable failure and puts the row back to PENDING: it is never left in a
// failure status, however many attempts it has had.
func (p *Processor) requeue(ctx context.Context, item Item, out DispatchOutcome) {
	msg := out.Message
	if msg == "" {
		msg = "no per-item result"
	}
	ctx, cancel := p.recordCtx(ctx)
	defer cancel()
	if err := p.repo.MarkFailed(ctx, []string{item.ID}, out.Status, msg, true); err != nil {
		slog.Warn("outbox requeue failed; crash recovery will return the row", "id", item.ID, "err", err)
	}
	p.totalRetried.Add(1)
}

// requeueAll is requeue for several rows (outs[i] is items[i]'s outcome), one statement per
// distinct outcome: a request that failed as a whole gives every row of a run the same one.
func (p *Processor) requeueAll(ctx context.Context, items []Item, outs []DispatchOutcome) {
	if len(items) == 0 {
		return
	}
	type outcome struct {
		status common.OutboxStatus
		msg    string
	}
	byOutcome := map[outcome][]string{}
	var order []outcome
	for i, it := range items {
		k := outcome{outs[i].Status, outs[i].Message}
		if k.msg == "" {
			k.msg = "no per-item result"
		}
		if _, seen := byOutcome[k]; !seen {
			order = append(order, k)
		}
		byOutcome[k] = append(byOutcome[k], it.ID)
	}
	ctx, cancel := p.recordCtx(ctx)
	defer cancel()
	for _, k := range order {
		ids := byOutcome[k]
		if err := p.repo.MarkFailed(ctx, ids, k.status, k.msg, true); err != nil {
			slog.Warn("outbox requeue failed; crash recovery will return the rows", "ids", ids, "err", err)
		}
		p.totalRetried.Add(uint64(len(ids)))
	}
}

// refuse records a non-retryable failure: the row keeps its failure status and its message is
// stored behind BlockingMarker, which is what blocks its group again after a restart.
func (p *Processor) refuse(ctx context.Context, item Item, out DispatchOutcome) {
	ctx, cancel := p.recordCtx(ctx)
	defer cancel()
	if err := p.repo.MarkFailed(ctx, []string{item.ID}, out.Status, BlockingMarker+out.Message, false); err != nil {
		slog.Warn("outbox mark failed", "id", item.ID, "err", err)
	}
	p.totalFailed.Add(1)
}

// release returns an undispatched, group-blocked item to PENDING (no failure
// penalty) so the next poll re-claims it in order behind the failed item.
func (p *Processor) release(ctx context.Context, item Item) { p.releaseIDs(ctx, []string{item.ID}) }

// releaseIDs puts claimed rows back to PENDING in one statement, also when ctx is cancelled (a
// stopping poller returns its rows at once; see recordCtx).
func (p *Processor) releaseIDs(ctx context.Context, ids []string) {
	if len(ids) == 0 {
		return
	}
	ctx, cancel := p.recordCtx(ctx)
	defer cancel()
	if err := p.repo.Release(ctx, ids); err != nil {
		slog.Warn("outbox release failed; crash recovery will return the rows", "ids", ids, "err", err)
	}
}

// dispatch sends one grouped item and records its outcome. Returns true on
// success, false otherwise.
func (p *Processor) dispatch(ctx context.Context, item Item) bool {
	return p.send(ctx, item) == stepDelivered
}

// send sends one grouped item, records its outcome and says what it means for
// the group's drain (groupStep): the distributor releases the group's later
// rows to re-run behind this one when the row is still to be delivered, and,
// with BlockOnError, when the platform refused it.
func (p *Processor) send(ctx context.Context, item Item) groupStep {
	out := p.dispatcher.Send(ctx, item)
	if out.NotSent {
		p.release(ctx, item) // the leadership went before it was sent
		return stepUndelivered
	}
	if out.RetryAfter > 0 {
		// the platform asked to wait: hold the group, put the row back untouched, and stop the
		// group for this drain (its other claimed rows are released behind it)
		p.rateLimit([]Item{item}, out.RetryAfter)
		p.release(ctx, item)
		return stepUndelivered
	}
	if out.Status == common.OutboxSuccess {
		mctx, cancel := p.recordCtx(ctx)
		err := p.repo.MarkSuccess(mctx, []string{item.ID})
		cancel()
		if err != nil {
			// delivered, but left in progress: crash recovery returns it later
			slog.Warn("outbox mark success failed", "id", item.ID, "err", err)
			return stepFailed
		}
		p.totalSucceed.Add(1)
		p.recovered(holdKey(item))
		return stepDelivered
	}
	if out.Status.IsRetryable() {
		// Never terminal: hold the group with a growing backoff (before the row is PENDING again,
		// so no poll claims it ahead of the hold), put the row back, and stop the group's drain
		// whatever BlockOnError says: the hold alone does not keep the later rows back, as it can
		// pass before the next row's turn. retry_count and error_message still record the attempt.
		p.backoff(holdKey(item), item, out)
		p.requeue(ctx, item, out)
		return stepUndelivered
	}
	// Non-retryable: the platform refused the row. It keeps its failure status
	// and, with BlockOnError, blocks its group until an operator unblocks
	// (retry) or skips it; the stored row re-blocks the group after a restart.
	p.refuse(ctx, item, out)
	if p.cfg.BlockOnError && grouped(item) {
		p.groups.Block(*item.MessageGroup, item.ID, out.Message)
		slog.Warn("outbox message group blocked", "group", *item.MessageGroup, "id", item.ID, "error", out.Message)
	}
	return stepFailed
}

// ── Operational state machine controls ──

// PauseGroup stops dispatching a message group; its rows stay PENDING (claims
// pass over them) until ResumeGroup. In memory only: a restart resumes it.
// No-op when the group is Blocked.
func (p *Processor) PauseGroup(group string) { p.groups.Pause(group) }

// ResumeGroup resumes a Paused group.
func (p *Processor) ResumeGroup(group string) { p.groups.Resume(group) }

// UnblockGroup re-queues a Blocked group's poison item (a fresh retry) and
// clears the block, so the whole group runs again in order. Returns false if
// the group is not Blocked; on an error the group stays Blocked.
func (p *Processor) UnblockGroup(ctx context.Context, group string) (bool, error) {
	itemID, ok := p.groups.BlockedItem(group)
	if !ok {
		return false, nil
	}
	if itemID != "" {
		if err := p.repo.Requeue(ctx, []string{itemID}); err != nil {
			return true, fmt.Errorf("requeue %s: %w", itemID, err)
		}
	}
	p.groups.ClearBlock(group)
	slog.Info("outbox group unblocked (poison re-queued)", "group", group, "id", itemID)
	return true, nil
}

// SkipGroup clears a Blocked group WITHOUT re-queuing the poison item: it stays
// failed, marked skipped so a restart does not block the group on it again, and
// the group advances past it. Returns false if the group is not Blocked; on an
// error the group stays Blocked.
func (p *Processor) SkipGroup(ctx context.Context, group string) (bool, error) {
	itemID, ok := p.groups.BlockedItem(group)
	if !ok {
		return false, nil
	}
	if itemID != "" {
		if err := p.repo.MarkSkipped(ctx, []string{itemID}); err != nil {
			return true, fmt.Errorf("mark %s skipped: %w", itemID, err)
		}
	}
	p.groups.ClearBlock(group)
	slog.Info("outbox group skipped blocking item", "group", group, "id", itemID)
	return true, nil
}

// GroupStates returns the non-default (Paused/Blocked) message-group states.
func (p *Processor) GroupStates() []GroupInfo { return p.groups.Snapshot() }

// BlockedGroups returns only the Blocked message groups.
func (p *Processor) BlockedGroups() []GroupInfo { return p.groups.Blocked() }

// InFlight returns the count of claimed items not yet settled: in dispatch, or waiting in a
// group's queue for the run before them. Run claims again at once while it is under
// MaxInFlight and the last claim was full.
func (p *Processor) InFlight() int64 { return p.inFlight.Load() }

// Totals returns (success, failure) counters since process start; failure
// counts non-retryable failures only.
func (p *Processor) Totals() (uint64, uint64) {
	return p.totalSucceed.Load(), p.totalFailed.Load()
}

// Retried returns how many retryable failures were put back to PENDING since
// process start.
func (p *Processor) Retried() uint64 { return p.totalRetried.Load() }

// ClaimOrder returns the order the repository's claims take pending rows in ([ClaimOrderer]), or
// "" when the repository does not say or has not decided yet.
func (p *Processor) ClaimOrder() ClaimOrder {
	if o, ok := p.repo.(ClaimOrderer); ok {
		return o.ClaimOrder()
	}
	return ""
}
