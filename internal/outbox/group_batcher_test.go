package outbox

import (
	"context"
	"encoding/json"
	"errors"
	"fmt"
	"net/http"
	"net/http/httptest"
	"slices"
	"strings"
	"sync"
	"sync/atomic"
	"testing"
	"time"

	"github.com/logres-io/logres/internal/common"
)

// 50 distinct message groups claimed in one tick are sent in a single HTTP
// batch request (not 50 individual requests) and marked succeeded in bulk.
func TestGroupedWave_DistinctGroupsBatchIntoOneRequest(t *testing.T) {
	at := time.Date(2026, 12, 7, 10, 0, 0, 0, time.UTC)
	items := make([]Item, 50)
	for i := range items {
		items[i] = pushItem(fmt.Sprintf("g-%02d", i+1), fmt.Sprintf("ord:%02d", i+1))
		items[i].CreatedAt = at.Add(time.Duration(i) * time.Millisecond)
	}
	log := &requestLog{}
	srv := httptest.NewServer(log)
	defer srv.Close()

	repo := newMemRepo(items...)
	cfg := DefaultConfig()
	cfg.PlatformURL = srv.URL
	cfg.BatchSize = 100
	cfg.PollInterval = 5 * time.Millisecond
	p := NewProcessor(cfg, repo)

	ctx, cancel := context.WithCancel(context.Background())
	done := make(chan struct{})
	go func() { p.Run(ctx); close(done) }()
	waitFor(t, 5*time.Second, "all 50 distinct groups delivered", func() bool { return repo.remaining() == 0 && p.InFlight() == 0 })
	cancel()
	<-done

	sent := log.sent()
	if len(sent) != 1 || len(sent[0]) != 50 {
		t.Fatalf("got %d requests (%v), want 1 batch request of 50 distinct groups", len(sent), sent)
	}
	if s, f := p.Totals(); s != 50 || f != 0 {
		t.Fatalf("totals = %d/%d, want 50/0", s, f)
	}
}

// Multiple groups each with 3 rows dispatch in 3 head-of-line waves (3 HTTP
// requests instead of 9), preserving strict FIFO within every group. EVENT
// rows: one row per group per request (a PUSH group goes in runs, see
// TestGroupedWave_PushRunsGoInOneRequestInOrder).
func TestGroupedWave_MultiItemGroupsAdvanceInFIFO(t *testing.T) {
	at := time.Date(2026, 12, 7, 10, 0, 0, 0, time.UTC)
	var items []Item
	groups := []string{"g:a", "g:b", "g:c"}
	for gi, g := range groups {
		for seq := range 3 {
			it := pushItem(fmt.Sprintf("%s-%d", g, seq+1), g)
			it.ItemType = common.OutboxItemEvent
			it.CreatedAt = at.Add(time.Duration(gi*10+seq) * time.Millisecond)
			items = append(items, it)
		}
	}
	log := &requestLog{}
	srv := httptest.NewServer(log)
	defer srv.Close()

	repo := newMemRepo(items...)
	cfg := DefaultConfig()
	cfg.PlatformURL = srv.URL
	cfg.BatchSize = 100
	cfg.PollInterval = 5 * time.Millisecond
	p := NewProcessor(cfg, repo)

	ctx, cancel := context.WithCancel(context.Background())
	done := make(chan struct{})
	go func() { p.Run(ctx); close(done) }()
	waitFor(t, 5*time.Second, "all 9 grouped rows delivered", func() bool { return repo.remaining() == 0 && p.InFlight() == 0 })
	cancel()
	<-done

	sent := log.sent()
	if len(sent) != 3 {
		t.Fatalf("got %d requests %v, want 3 waves", len(sent), sent)
	}
	for waveIdx, req := range sent {
		if len(req) != 3 {
			t.Fatalf("wave %d had %v, want 3 items (1 per group)", waveIdx, req)
		}
		want := []string{
			fmt.Sprintf("g:a-%d", waveIdx+1),
			fmt.Sprintf("g:b-%d", waveIdx+1),
			fmt.Sprintf("g:c-%d", waveIdx+1),
		}
		got := slices.Clone(req)
		slices.Sort(got)
		if !slices.Equal(got, want) {
			t.Fatalf("wave %d = %v, want %v", waveIdx, got, want)
		}
	}
}

// A whole-request 400 (like dispatch-jobs/batch rejecting one bad item in a
// batch) is bisected so ONLY the offending group is refused and blocked; peer
// groups in the same wave succeed and advance to their subsequent rows.
func TestGroupedWave_WholeRequest400BisectsToIsolatePoisonGroup(t *testing.T) {
	at := time.Date(2026, 12, 7, 10, 0, 0, 0, time.UTC)
	items := []Item{
		pushItem("a-1", "grp:a"), pushItem("a-2", "grp:a"),
		pushItem("b-1", "grp:b"), pushItem("b-2", "grp:b"), // b-1 triggers whole-request 400
		pushItem("c-1", "grp:c"), pushItem("c-2", "grp:c"),
		pushItem("d-1", "grp:d"), pushItem("d-2", "grp:d"),
	}
	for i := range items {
		items[i].CreatedAt = at.Add(time.Duration(i) * time.Millisecond)
	}

	log := &requestLog{answer: func(w http.ResponseWriter, ids []string) bool {
		if slices.Contains(ids, "b-1") {
			w.WriteHeader(http.StatusBadRequest)
			return true
		}
		return false
	}}
	srv := httptest.NewServer(log)
	defer srv.Close()

	repo := newMemRepo(items...)
	cfg := DefaultConfig()
	cfg.PlatformURL = srv.URL
	cfg.BatchSize = 100
	cfg.PollInterval = 5 * time.Millisecond
	cfg.BlockOnError = true
	p := NewProcessor(cfg, repo)

	ctx, cancel := context.WithCancel(context.Background())
	done := make(chan struct{})
	go func() { p.Run(ctx); close(done) }()
	// Remaining: b-1 (BAD_REQUEST) and b-2 (PENDING behind blocked grp:b).
	waitFor(t, 5*time.Second, "all innocent groups delivered", func() bool { return repo.remaining() == 2 && p.InFlight() == 0 })
	time.Sleep(30 * time.Millisecond)
	cancel()
	<-done

	if r, ok := repo.row("b-1"); !ok || r.status != common.OutboxBadRequest || r.retries != 1 {
		t.Fatalf("b-1 = %+v, want BAD_REQUEST with 1 retry", r)
	}
	if r, ok := repo.row("b-2"); !ok || r.status != common.OutboxPending || r.retries != 0 {
		t.Fatalf("b-2 = %+v, want untouched PENDING", r)
	}
	blocked := p.BlockedGroups()
	if len(blocked) != 1 || blocked[0].Group != "grp:b" || blocked[0].BlockedItemID != "b-1" {
		t.Fatalf("blocked = %+v, want only grp:b on b-1", blocked)
	}
	if s, f := p.Totals(); s != 6 || f != 1 {
		t.Fatalf("totals = %d/%d, want 6/1", s, f)
	}
}

// Per-item retryable error (e.g. PAYLOAD_STORE_UNAVAILABLE) for one group in a
// wave backs off and releases only that group's trailing rows while peer groups
// in the same wave succeed and advance immediately. EVENT rows (the push
// gateway answers no per-item retryable status).
func TestGroupedWave_PerItemRetryableHoldsOnlyFailingGroup(t *testing.T) {
	at := time.Date(2026, 12, 7, 10, 0, 0, 0, time.UTC)
	items := ofType(common.OutboxItemEvent,
		pushItem("a-1", "grp:a"), pushItem("a-2", "grp:a"),
		pushItem("b-1", "grp:b"), pushItem("b-2", "grp:b"),
	)
	for i := range items {
		items[i].CreatedAt = at.Add(time.Duration(i) * time.Millisecond)
	}

	var mu sync.Mutex
	b1FailedOnce := false
	srv := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		got := pushIDs(r)
		mu.Lock()
		res := make([]map[string]string, len(got))
		for i, id := range got {
			if id == "b-1" && !b1FailedOnce {
				b1FailedOnce = true
				res[i] = map[string]string{"status": "INTERNAL_ERROR", "error": "PAYLOAD_STORE_UNAVAILABLE"}
			} else {
				res[i] = map[string]string{"status": "SUCCESS"}
			}
		}
		mu.Unlock()
		w.Header().Set("Content-Type", "application/json")
		_ = json.NewEncoder(w).Encode(map[string]any{"results": res})
	}))
	defer srv.Close()

	repo := newMemRepo(items...)
	cfg := DefaultConfig()
	cfg.PlatformURL = srv.URL
	cfg.BatchSize = 100
	cfg.PollInterval = 5 * time.Millisecond
	cfg.RetryBackoffBase = 20 * time.Millisecond
	cfg.RetryBackoffMax = 40 * time.Millisecond
	p := NewProcessor(cfg, repo)

	ctx, cancel := context.WithCancel(context.Background())
	done := make(chan struct{})
	go func() { p.Run(ctx); close(done) }()
	waitFor(t, 5*time.Second, "all rows eventually delivered", func() bool { return repo.remaining() == 0 && p.InFlight() == 0 })
	cancel()
	<-done

	if s, f := p.Totals(); s != 4 || f != 0 {
		t.Fatalf("totals = %d/%d, want 4/0", s, f)
	}
	if r := p.Retried(); r != 1 {
		t.Fatalf("retried = %d, want 1", r)
	}
}

// With BlockOnError=false, a refused item in a grouped wave stays failed and
// its group advances to its subsequent items in the next wave.
func TestGroupedWave_BlockOnErrorFalseAdvancesPastRefused(t *testing.T) {
	at := time.Date(2026, 12, 7, 10, 0, 0, 0, time.UTC)
	items := []Item{
		pushItem("a-1", "grp:a"), pushItem("a-2", "grp:a"),
		pushItem("b-1", "grp:b"), pushItem("b-2", "grp:b"),
	}
	for i := range items {
		items[i].CreatedAt = at.Add(time.Duration(i) * time.Millisecond)
	}

	srv := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		got := pushIDs(r)
		res := make([]map[string]string, len(got))
		for i, id := range got {
			if id == "a-1" {
				res[i] = map[string]string{"status": "BAD_REQUEST", "error": "invalid"}
			} else {
				res[i] = map[string]string{"status": "SUCCESS"}
			}
		}
		w.Header().Set("Content-Type", "application/json")
		_ = json.NewEncoder(w).Encode(map[string]any{"results": res})
	}))
	defer srv.Close()

	repo := newMemRepo(items...)
	cfg := DefaultConfig()
	cfg.PlatformURL = srv.URL
	cfg.BatchSize = 100
	cfg.PollInterval = 5 * time.Millisecond
	cfg.BlockOnError = false
	p := NewProcessor(cfg, repo)

	ctx, cancel := context.WithCancel(context.Background())
	done := make(chan struct{})
	go func() { p.Run(ctx); close(done) }()
	waitFor(t, 5*time.Second, "a-2 and grp:b delivered", func() bool { return repo.remaining() == 1 && p.InFlight() == 0 })
	cancel()
	<-done

	if r, ok := repo.row("a-1"); !ok || r.status != common.OutboxBadRequest {
		t.Fatalf("a-1 = %+v, want BAD_REQUEST", r)
	}
	if s, f := p.Totals(); s != 3 || f != 1 {
		t.Fatalf("totals = %d/%d, want 3/1", s, f)
	}
	if len(p.BlockedGroups()) != 0 {
		t.Fatalf("BlockOnError=false must not block groups: %+v", p.BlockedGroups())
	}
}

// runOrderCheck is a fake push gateway for runs: it answers each item as answer says (SUCCESS by
// default), and records a violation when a request carries a group's rows apart or out of written
// order, or a row whose earlier row of its group is neither delivered nor earlier in the request.
type runOrderCheck struct {
	mu         sync.Mutex
	written    map[string][]string // group → ids in written order
	groupOf    map[string]string
	delivered  map[string]bool // delivered or refused for good
	requests   [][]string
	violations []string
	answer     func(id string) string                         // per-item status; "" = SUCCESS
	whole      func(w http.ResponseWriter, ids []string) bool // a whole-request answer; true = answered
}

func newRunOrderCheck(items ...Item) *runOrderCheck {
	c := &runOrderCheck{written: map[string][]string{}, groupOf: map[string]string{}, delivered: map[string]bool{}}
	for _, it := range items {
		if grouped(it) {
			c.groupOf[it.ID] = *it.MessageGroup
			c.written[*it.MessageGroup] = append(c.written[*it.MessageGroup], it.ID)
		}
	}
	return c
}

func (c *runOrderCheck) ServeHTTP(w http.ResponseWriter, r *http.Request) {
	ids := pushIDs(r)
	c.mu.Lock()
	defer c.mu.Unlock()
	c.requests = append(c.requests, ids)
	inRequest := map[string]bool{}
	seen := map[string]bool{}
	prev := ""
	for _, id := range ids {
		g := c.groupOf[id]
		if seen[g] && prev != g {
			c.violations = append(c.violations, fmt.Sprintf("group %s apart in %v", g, ids))
		}
		seen[g], prev = true, g
		for _, earlier := range c.written[g] {
			if earlier == id {
				break
			}
			if !c.delivered[earlier] && !inRequest[earlier] {
				c.violations = append(c.violations, id+" sent before "+earlier)
			}
		}
		inRequest[id] = true
	}
	if c.whole != nil && c.whole(w, ids) {
		return
	}
	st := make([]string, len(ids))
	for i, id := range ids {
		st[i] = "SUCCESS"
		if c.answer != nil && c.answer(id) != "" {
			st[i] = c.answer(id)
		}
		if st[i] == "SUCCESS" || st[i] == "BAD_REQUEST" || st[i] == "FORBIDDEN" {
			c.delivered[id] = true // delivered, or refused for good: a later row may follow it
		}
	}
	writeResults(w, st...)
}

func (c *runOrderCheck) sent() ([][]string, []string) {
	c.mu.Lock()
	defer c.mu.Unlock()
	return slices.Clone(c.requests), slices.Clone(c.violations)
}

// groupRows writes n PUSH rows of each group, interleaved in time, ids <group>-<seq>.
func groupRows(n int, groups ...string) []Item {
	at := time.Date(2026, 12, 18, 9, 0, 0, 0, time.UTC)
	var out []Item
	for seq := range n {
		for gi, g := range groups {
			it := pushItem(fmt.Sprintf("%s-%02d", g, seq+1), g)
			it.CreatedAt = at.Add(time.Duration(seq*len(groups)+gi) * time.Millisecond)
			out = append(out, it)
		}
	}
	return out
}

func runProcessor(t *testing.T, p *Processor, until func() bool, what string) {
	t.Helper()
	ctx, cancel := context.WithCancel(context.Background())
	done := make(chan struct{})
	go func() { p.Run(ctx); close(done) }()
	waitFor(t, 10*time.Second, what, until)
	time.Sleep(30 * time.Millisecond) // a few more polls
	cancel()
	<-done
}

// PUSH rows of one group claimed together go in one request, in written order, the runs of
// distinct groups one after the other (the push gateway keeps a request's order into its log), and
// are marked delivered in one statement.
func TestGroupedWave_PushRunsGoInOneRequestInOrder(t *testing.T) {
	items := groupRows(5, "t:a", "t:b", "t:c")
	check := newRunOrderCheck(items...)
	srv := httptest.NewServer(check)
	defer srv.Close()
	repo := newMemRepo(items...)
	cfg := DefaultConfig()
	cfg.PlatformURL = srv.URL
	cfg.BatchSize = 100
	cfg.PollInterval = 5 * time.Millisecond
	p := NewProcessor(cfg, repo)
	runProcessor(t, p, func() bool { return repo.remaining() == 0 && p.InFlight() == 0 }, "every row delivered")

	sent, violations := check.sent()
	if len(violations) > 0 {
		t.Fatalf("violations: %v", violations)
	}
	want := []string{
		"t:a-01", "t:a-02", "t:a-03", "t:a-04", "t:a-05",
		"t:b-01", "t:b-02", "t:b-03", "t:b-04", "t:b-05",
		"t:c-01", "t:c-02", "t:c-03", "t:c-04", "t:c-05",
	}
	if len(sent) != 1 || !slices.Equal(sent[0], want) {
		t.Fatalf("requests %v, want one request %v", sent, want)
	}
	if s, f := p.Totals(); s != 15 || f != 0 {
		t.Fatalf("totals = %d/%d, want 15/0", s, f)
	}
}

// A run is at most BatchSize rows (and the gateway's 1,000), and a request's runs are cut between
// runs, never inside one.
func TestGroupedWave_PushRunsAreBoundedAndNeverCut(t *testing.T) {
	if got := runMaxRows(5000); got != maxPushBatchItems {
		t.Fatalf("runMaxRows(5000) = %d, want the gateway's %d", got, maxPushBatchItems)
	}
	items := groupRows(5, "t:a", "t:b", "t:c")
	check := newRunOrderCheck(items...)
	srv := httptest.NewServer(check)
	defer srv.Close()
	repo := newMemRepo(items...)
	cfg := DefaultConfig()
	cfg.PlatformURL = srv.URL
	cfg.BatchSize = 4
	cfg.PollInterval = 5 * time.Millisecond
	p := NewProcessor(cfg, repo)
	runProcessor(t, p, func() bool { return repo.remaining() == 0 && p.InFlight() == 0 }, "every row delivered")

	sent, violations := check.sent()
	if len(violations) > 0 {
		t.Fatalf("violations: %v", violations)
	}
	for _, req := range sent {
		if len(req) > 4 {
			t.Fatalf("request %v is over BatchSize 4", req)
		}
	}
}

// A partial failure inside a run is handled as for rows sent alone, as far as the gateway allows:
// the rows before a refused row are delivered; the refused row keeps its failure (blocking marker)
// and blocks its group with BlockOnError, so the group's later claimed rows are never sent; the
// rows after it in the same request were written by the gateway and are recorded as delivered.
// Without BlockOnError the group goes on past it.
func TestGroupedWave_PushRunPartialRefusal(t *testing.T) {
	for _, blockOnError := range []bool{true, false} {
		t.Run(fmt.Sprintf("BlockOnError=%v", blockOnError), func(t *testing.T) {
			items := groupRows(8, "t:a")
			check := newRunOrderCheck(items...)
			check.answer = func(id string) string {
				if id == "t:a-03" {
					return "BAD_REQUEST"
				}
				return ""
			}
			srv := httptest.NewServer(check)
			defer srv.Close()
			repo := newMemRepo(items...)
			cfg := DefaultConfig()
			cfg.PlatformURL = srv.URL
			cfg.BatchSize = 5 // the first run is a-01..a-05; a-06..a-08 come in the next claim
			cfg.PollInterval = 5 * time.Millisecond
			cfg.BlockOnError = blockOnError
			p := NewProcessor(cfg, repo)
			left := 1 // a-03
			if blockOnError {
				left = 4 // a-03, and a-06..a-08 behind the block
			}
			runProcessor(t, p, func() bool { return repo.remaining() == left && p.InFlight() == 0 }, "the run settled")

			sent, violations := check.sent()
			if len(violations) > 0 {
				t.Fatalf("violations: %v", violations)
			}
			if !slices.Equal(sent[0], []string{"t:a-01", "t:a-02", "t:a-03", "t:a-04", "t:a-05"}) {
				t.Fatalf("first request %v", sent[0])
			}
			if r, ok := repo.row("t:a-03"); !ok || r.status != common.OutboxBadRequest || !strings.HasPrefix(r.msg, BlockingMarker) {
				t.Fatalf("t:a-03 = %+v, want BAD_REQUEST behind the blocking marker", r)
			}
			for _, id := range []string{"t:a-01", "t:a-02", "t:a-04", "t:a-05"} {
				if _, ok := repo.row(id); ok {
					t.Fatalf("%s was delivered and is still in the table", id)
				}
			}
			if blockOnError {
				if b := p.BlockedGroups(); len(b) != 1 || b[0].BlockedItemID != "t:a-03" {
					t.Fatalf("blocked %+v, want t:a on t:a-03", b)
				}
				if len(sent) != 1 {
					t.Fatalf("requests %v: nothing more of the blocked group is sent", sent)
				}
				for _, id := range []string{"t:a-06", "t:a-07", "t:a-08"} {
					if r, _ := repo.row(id); r.status != common.OutboxPending || r.retries != 0 {
						t.Fatalf("%s = %+v, want PENDING and never tried", id, r)
					}
				}
				if s, f := p.Totals(); s != 4 || f != 1 {
					t.Fatalf("totals %d/%d, want 4/1", s, f)
				}
			} else if s, f := p.Totals(); s != 7 || f != 1 {
				t.Fatalf("totals %d/%d, want 7/1", s, f)
			}
		})
	}
}

// A whole-request failure of a run is a failure of each of its rows, as for a row sent alone: a 503
// requeues them all (one attempt each) and holds the group, and they go again in order; a 429
// puts them back untouched under the Retry-After.
func TestGroupedWave_PushRunWholeRequestFailures(t *testing.T) {
	for name, fail := range map[string]func(w http.ResponseWriter){
		"503": func(w http.ResponseWriter) { w.WriteHeader(http.StatusServiceUnavailable) },
		"429": func(w http.ResponseWriter) {
			w.Header().Set("Retry-After", "1")
			w.WriteHeader(http.StatusTooManyRequests)
		},
	} {
		t.Run(name, func(t *testing.T) {
			items := groupRows(4, "t:a", "t:b")
			check := newRunOrderCheck(items...)
			failed := false
			check.whole = func(w http.ResponseWriter, ids []string) bool {
				if failed {
					return false
				}
				failed = true
				fail(w)
				return true
			}
			srv := httptest.NewServer(check)
			defer srv.Close()
			repo := newMemRepo(items...)
			var mu sync.Mutex
			var attempts []int
			cfg := DefaultConfig()
			cfg.PlatformURL = srv.URL
			cfg.PollInterval = 5 * time.Millisecond
			cfg.RetryBackoffBase = 10 * time.Millisecond
			p := NewProcessor(cfg, &claimSpy{Repository: repo, onClaim: func(items []Item) {
				mu.Lock()
				defer mu.Unlock()
				for _, it := range items {
					attempts = append(attempts, it.AttemptCount)
				}
			}})
			runProcessor(t, p, func() bool { return repo.remaining() == 0 && p.InFlight() == 0 }, "every row delivered")

			sent, violations := check.sent()
			if len(violations) > 0 {
				t.Fatalf("violations: %v", violations)
			}
			if len(sent[0]) != 8 {
				t.Fatalf("first request %v, want both groups' runs", sent[0])
			}
			retried := p.Retried()
			mu.Lock()
			defer mu.Unlock()
			switch name {
			case "503":
				if retried != 8 || !slices.Contains(attempts, 1) {
					t.Fatalf("retried %d attempts %v: each row of the failed request spends an attempt", retried, attempts)
				}
			case "429":
				if retried != 0 || slices.Contains(attempts, 1) || p.RateLimited() != 8 {
					t.Fatalf("retried %d attempts %v rate-limited %d: a 429 spends no attempt", retried, attempts, p.RateLimited())
				}
			}
		})
	}
}

// claimSpy reports every claim's rows.
type claimSpy struct {
	Repository
	onClaim func([]Item)
}

func (c *claimSpy) ClaimPending(ctx context.Context, n int, skip ClaimFilter) ([]Item, error) {
	items, err := c.Repository.ClaimPending(ctx, n, skip)
	c.onClaim(items)
	return items, err
}

// A row of a run the processor cannot encode (not JSON) is refused without being sent, and the
// run's later rows are not sent past it: they go back to PENDING untouched.
func TestGroupedWave_PushRunStopsAtAnUnencodableRow(t *testing.T) {
	items := groupRows(5, "t:a")
	items[2].Payload = json.RawMessage(`{not json`)
	check := newRunOrderCheck(items...)
	srv := httptest.NewServer(check)
	defer srv.Close()
	repo := newMemRepo(items...)
	cfg := DefaultConfig()
	cfg.PlatformURL = srv.URL
	cfg.PollInterval = 5 * time.Millisecond
	p := NewProcessor(cfg, repo)
	runProcessor(t, p, func() bool { return repo.remaining() == 3 && p.InFlight() == 0 }, "the run settled")

	sent, _ := check.sent()
	if len(sent) != 1 || !slices.Equal(sent[0], []string{"t:a-01", "t:a-02"}) {
		t.Fatalf("requests %v, want only t:a-01, t:a-02", sent)
	}
	if r, _ := repo.row("t:a-03"); r.status != common.OutboxBadRequest {
		t.Fatalf("t:a-03 = %+v", r)
	}
	for _, id := range []string{"t:a-04", "t:a-05"} {
		if r, _ := repo.row(id); r.status != common.OutboxPending || r.retries != 0 {
			t.Fatalf("%s = %+v, want PENDING and never tried", id, r)
		}
	}
}

// A row refused behind one of its run that must be sent again does not block the group: the group
// would stop with the earlier row still pending. It is refused in its turn, after that row.
func TestGroupedWave_ARefusalWaitsForTheEarlierRowsOfItsRun(t *testing.T) {
	cases := map[string]struct {
		badPayload bool // t:a-03 is not JSON: refused without being sent
		fail       func(w http.ResponseWriter, ids []string)
	}{
		"not JSON behind a request that failed": {true, func(w http.ResponseWriter, _ []string) {
			w.WriteHeader(http.StatusUnauthorized)
		}},
		"not JSON behind a 429": {true, func(w http.ResponseWriter, _ []string) {
			w.Header().Set("Retry-After", "1")
			w.WriteHeader(http.StatusTooManyRequests)
		}},
		"refused by the platform behind a row it failed": {false, func(w http.ResponseWriter, ids []string) {
			results := make([]map[string]string, len(ids))
			for i, id := range ids {
				results[i] = map[string]string{"status": "INTERNAL_ERROR"}
				if id == "t:a-03" {
					results[i] = map[string]string{"status": "BAD_REQUEST", "error": "no"}
				}
			}
			_ = json.NewEncoder(w).Encode(map[string]any{"results": results})
		}},
	}
	for name, c := range cases {
		t.Run(name, func(t *testing.T) {
			items := groupRows(4, "t:a")
			if c.badPayload {
				items[2].Payload = json.RawMessage(`{not json`)
			}
			check := newRunOrderCheck(items...)
			var failed atomic.Bool
			check.whole = func(w http.ResponseWriter, ids []string) bool {
				if !failed.Swap(true) {
					c.fail(w, ids)
					return true
				}
				if !c.badPayload && slices.Contains(ids, "t:a-03") {
					w.WriteHeader(http.StatusBadRequest) // bisected down to the row
					return true
				}
				return false
			}
			srv := httptest.NewServer(check)
			defer srv.Close()
			repo := newMemRepo(items...)
			cfg := DefaultConfig()
			cfg.PlatformURL = srv.URL
			cfg.PollInterval = 5 * time.Millisecond
			cfg.RetryBackoffBase = 10 * time.Millisecond
			p := NewProcessor(cfg, repo)
			runProcessor(t, p, func() bool { return repo.remaining() == 2 && p.InFlight() == 0 }, "the first two rows arrived")

			if b := p.BlockedGroups(); len(b) != 1 || b[0].BlockedItemID != "t:a-03" {
				t.Fatalf("blocked %+v, want t:a-03", b)
			}
			if r, _ := repo.row("t:a-04"); r.status != common.OutboxPending {
				t.Fatalf("t:a-04 = %+v, want PENDING", r)
			}
		})
	}
}

// orderRepo notes the order in which outcomes are written, and can fail to delete.
type orderRepo struct {
	*memRepo
	mu         sync.Mutex
	writes     []string
	failDelete bool
}

func (r *orderRepo) MarkSuccess(ctx context.Context, ids []string) error {
	r.mu.Lock()
	defer r.mu.Unlock()
	r.writes = append(r.writes, "delivered")
	if r.failDelete {
		return errors.New("the database is away")
	}
	return r.memRepo.MarkSuccess(ctx, ids)
}

func (r *orderRepo) MarkFailed(ctx context.Context, ids []string, st common.OutboxStatus, msg string, requeue bool) error {
	r.mu.Lock()
	defer r.mu.Unlock()
	r.writes = append(r.writes, "refused")
	return r.memRepo.MarkFailed(ctx, ids, st, msg, requeue)
}

func (r *orderRepo) written() []string {
	r.mu.Lock()
	defer r.mu.Unlock()
	return slices.Clone(r.writes)
}

// A refusal is stored after the delivered rows of its run are deleted, and not at all when they
// could not be: stored first, a crash would leave a delivered row PENDING behind the block.
func TestGroupedWave_ARefusalIsStoredAfterTheDeliveredRows(t *testing.T) {
	for name, want := range map[string][]string{"deleted": {"delivered", "refused"}, "not deleted": {"delivered"}} {
		t.Run(name, func(t *testing.T) {
			items := groupRows(2, "t:a")
			items[1].Payload = json.RawMessage(`{not json`)
			srv := httptest.NewServer(newRunOrderCheck(items...))
			defer srv.Close()
			repo := &orderRepo{memRepo: newMemRepo(items...), failDelete: name == "not deleted"}
			cfg := DefaultConfig()
			cfg.PlatformURL = srv.URL
			cfg.PollInterval = 5 * time.Millisecond
			p := NewProcessor(cfg, repo)
			runProcessor(t, p, func() bool { return len(repo.written()) > 0 && p.InFlight() == 0 }, "the run settled")
			if got := repo.written(); !slices.Equal(got, want) {
				t.Fatalf("written %v, want %v", got, want)
			}
		})
	}
}

// A whole-request 400 on a run is bisected to the refused row; the half after it does not carry
// the group's later rows past it (they go back untouched), and the group blocks at the row.
func TestGroupedWave_PushRunBisectStopsAtTheRefusedRow(t *testing.T) {
	items := groupRows(4, "t:a")
	check := newRunOrderCheck(items...)
	check.whole = func(w http.ResponseWriter, ids []string) bool {
		if slices.Contains(ids, "t:a-02") {
			w.WriteHeader(http.StatusBadRequest)
			return true
		}
		return false
	}
	srv := httptest.NewServer(check)
	defer srv.Close()
	repo := newMemRepo(items...)
	cfg := DefaultConfig()
	cfg.PlatformURL = srv.URL
	cfg.PollInterval = 5 * time.Millisecond
	p := NewProcessor(cfg, repo)
	runProcessor(t, p, func() bool { return repo.remaining() == 3 && p.InFlight() == 0 }, "the run settled")

	sent, violations := check.sent()
	if len(violations) > 0 {
		t.Fatalf("violations: %v", violations)
	}
	for _, req := range sent {
		if slices.Contains(req, "t:a-03") || slices.Contains(req, "t:a-04") {
			if !slices.Contains(req, "t:a-02") {
				t.Fatalf("request %v sent the group's later rows past t:a-02", req)
			}
		}
	}
	if b := p.BlockedGroups(); len(b) != 1 || b[0].BlockedItemID != "t:a-02" {
		t.Fatalf("blocked %+v", b)
	}
	for _, id := range []string{"t:a-03", "t:a-04"} {
		if r, _ := repo.row(id); r.status != common.OutboxPending || r.retries != 0 {
			t.Fatalf("%s = %+v, want PENDING and never tried", id, r)
		}
	}
}
