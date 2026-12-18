package outbox

import (
	"bytes"
	"context"
	"encoding/json"
	"fmt"
	"io"
	"log/slog"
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

// countingRepo counts the claims made of an in-memory table.
type countingRepo struct {
	*memRepo
	claims atomic.Int64
}

func (c *countingRepo) ClaimPending(ctx context.Context, n int, skip ClaimFilter) ([]Item, error) {
	c.claims.Add(1)
	return c.memRepo.ClaimPending(ctx, n, skip)
}

// backlog is n ungrouped EVENT rows and groups×perGroup grouped PUSH rows.
func backlog(n, groups, perGroup int) []Item {
	at := time.Date(2026, 12, 18, 9, 0, 0, 0, time.UTC)
	out := ofType(common.OutboxItemEvent, rowsFor("u", "", n, at)...)
	for g := range groups {
		out = append(out, rowsFor(fmt.Sprintf("g%03d", g), fmt.Sprintf("t:%03d", g), perGroup, at)...)
	}
	return out
}

// A standing backlog drains as fast as the platform takes it: after a full claim the next claim
// follows at once (while under MaxInFlight), so N rows take about N ÷ BatchSize claims and no more
// than one poll interval, not N ÷ BatchSize poll intervals.
func TestStandingBacklogDrainsWithoutWaitingForTheTick(t *testing.T) {
	const batch, poll = 50, 400 * time.Millisecond
	items := backlog(1500, 50, 10) // 2,000 rows: 40 full claims
	repo := &countingRepo{memRepo: newMemRepo(items...)}
	srv := httptest.NewServer(&requestLog{})
	defer srv.Close()
	cfg := DefaultConfig()
	cfg.PlatformURL = srv.URL
	cfg.BatchSize = batch
	cfg.PollInterval = poll
	p := NewProcessor(cfg, repo)

	start := time.Now()
	ctx, cancel := context.WithCancel(context.Background())
	done := make(chan struct{})
	go func() { p.Run(ctx); close(done) }()
	// One claim per tick would take 40 ticks (16 s).
	waitFor(t, 8*time.Second, "the backlog drained", func() bool { return repo.remaining() == 0 && p.InFlight() == 0 })
	elapsed := time.Since(start)
	claims := repo.claims.Load()
	cancel()
	<-done

	full := int64(len(items) / batch)
	if claims < full || claims > full+2 {
		t.Fatalf("%d claims for %d rows of %d: want about %d (the full ones and one short)", claims, len(items), batch, full+1)
	}
	if elapsed > 4*poll {
		t.Fatalf("drained in %v: a standing backlog must not wait a poll interval (%v) per claim", elapsed, poll)
	}
	if s, f := p.Totals(); s != uint64(len(items)) || f != 0 {
		t.Fatalf("totals %d/%d", s, f)
	}
}

// At MaxInFlight the drain waits for claimed rows to settle, not for the next tick, and never has
// more than MaxInFlight rows (plus the one claim that crossed it) in flight.
func TestStandingBacklogDrainsAtMaxInFlight(t *testing.T) {
	const batch, maxInFlight, poll = 50, 100, time.Second
	items := backlog(1000, 0, 0)
	repo := &countingRepo{memRepo: newMemRepo(items...)}
	var peak atomic.Int64
	var p *Processor
	srv := httptest.NewServer(&requestLog{answer: func(w http.ResponseWriter, ids []string) bool {
		if n := p.InFlight(); n > peak.Load() {
			peak.Store(n)
		}
		time.Sleep(5 * time.Millisecond)
		return false
	}})
	defer srv.Close()
	cfg := DefaultConfig()
	cfg.PlatformURL = srv.URL
	cfg.BatchSize = batch
	cfg.MaxInFlight = maxInFlight
	cfg.PollInterval = poll
	p = NewProcessor(cfg, repo)

	start := time.Now()
	ctx, cancel := context.WithCancel(context.Background())
	done := make(chan struct{})
	go func() { p.Run(ctx); close(done) }()
	// The first claim comes at the first tick; one claim per tick after it would take 20 s.
	waitFor(t, 10*time.Second, "the backlog drained", func() bool { return repo.remaining() == 0 && p.InFlight() == 0 })
	elapsed := time.Since(start)
	cancel()
	<-done

	if elapsed > poll+1500*time.Millisecond {
		t.Fatalf("drained in %v: at MaxInFlight the next claim waits for rows to settle, not for a tick", elapsed)
	}
	if got := peak.Load(); got > maxInFlight+batch {
		t.Fatalf("%d rows in flight, over MaxInFlight %d plus one claim of %d", got, maxInFlight, batch)
	}
}

// ctxRepo is an in-memory table whose writes fail on a cancelled context, as a database driver's
// do. onSuccess, when set, runs once at the first MarkSuccess, before the context is looked at.
type ctxRepo struct {
	*memRepo
	onSuccess func(ids []string)
	once      sync.Once
}

func (r *ctxRepo) ClaimPending(ctx context.Context, n int, skip ClaimFilter) ([]Item, error) {
	if err := ctx.Err(); err != nil {
		return nil, err
	}
	return r.memRepo.ClaimPending(ctx, n, skip)
}

func (r *ctxRepo) MarkSuccess(ctx context.Context, ids []string) error {
	if r.onSuccess != nil {
		r.once.Do(func() { r.onSuccess(ids) })
	}
	if err := ctx.Err(); err != nil {
		return err
	}
	return r.memRepo.MarkSuccess(ctx, ids)
}

func (r *ctxRepo) MarkFailed(ctx context.Context, ids []string, st common.OutboxStatus, msg string, requeue bool) error {
	if err := ctx.Err(); err != nil {
		return err
	}
	return r.memRepo.MarkFailed(ctx, ids, st, msg, requeue)
}

func (r *ctxRepo) Release(ctx context.Context, ids []string) error {
	if err := ctx.Err(); err != nil {
		return err
	}
	return r.memRepo.Release(ctx, ids)
}

// inProgress lists the rows left IN_PROGRESS.
func (r *ctxRepo) inProgress() []string {
	r.mu.Lock()
	defer r.mu.Unlock()
	var out []string
	for id, row := range r.rows {
		if row.status == common.OutboxInProgress {
			out = append(out, id)
		}
	}
	return out
}

// A poller stopped while requests are under way puts their rows back to PENDING before Run
// returns, untouched (no attempt counted): none is left IN_PROGRESS for crash recovery.
func TestStopReturnsClaimedRowsAtOnce(t *testing.T) {
	items := backlog(20, 3, 10)
	repo := &ctxRepo{memRepo: newMemRepo(items...)}
	arrived := make(chan struct{}, 100)
	over := make(chan struct{}) // closed when the test ends, so the server can close
	srv := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		_, _ = io.Copy(io.Discard, r.Body) // read to the end, so the server sees the client go
		arrived <- struct{}{}
		select { // the platform never answers; the poller gives up on its stop
		case <-r.Context().Done():
		case <-over:
		}
	}))
	defer srv.Close()
	defer close(over)
	cfg := DefaultConfig()
	cfg.PlatformURL = srv.URL
	cfg.PollInterval = 5 * time.Millisecond
	p := NewProcessor(cfg, repo)
	ctx, cancel := context.WithCancel(context.Background())
	done := make(chan struct{})
	go func() { p.Run(ctx); close(done) }()
	for range 2 { // the ungrouped batch and a grouped wave are under way
		select {
		case <-arrived:
		case <-time.After(5 * time.Second):
			t.Fatal("no request arrived")
		}
	}
	cancel()
	select {
	case <-done:
	case <-time.After(stopWait + time.Second):
		t.Fatal("Run did not return")
	}
	if left := repo.inProgress(); len(left) > 0 {
		t.Fatalf("rows left IN_PROGRESS after a clean stop: %v", left)
	}
	for _, it := range items {
		if r, ok := repo.row(it.ID); !ok || r.status != common.OutboxPending || r.retries != 0 {
			t.Fatalf("%s = %+v (present %v), want PENDING and no attempt counted", it.ID, r, ok)
		}
	}
	if p.InFlight() != 0 {
		t.Fatalf("%d rows still in flight", p.InFlight())
	}
}

// A poller stopped between a delivery and its record still deletes the delivered rows (and puts
// the rest back): nothing is left IN_PROGRESS to be sent again after crash recovery.
func TestStopRecordsWhatWasDelivered(t *testing.T) {
	items := backlog(0, 4, 5)
	ctx, cancel := context.WithCancel(context.Background())
	var first []string // the rows of the delivery that met the stop
	repo := &ctxRepo{memRepo: newMemRepo(items...), onSuccess: func(ids []string) {
		first = slices.Clone(ids)
		cancel() // the stop comes after the platform answered, before the record
	}}
	srv := httptest.NewServer(&requestLog{})
	defer srv.Close()
	cfg := DefaultConfig()
	cfg.PlatformURL = srv.URL
	cfg.PollInterval = 5 * time.Millisecond
	p := NewProcessor(cfg, repo)
	done := make(chan struct{})
	go func() { p.Run(ctx); close(done) }()
	select {
	case <-done:
	case <-time.After(10 * time.Second):
		t.Fatal("Run did not return")
	}
	if left := repo.inProgress(); len(left) > 0 {
		t.Fatalf("rows left IN_PROGRESS after a clean stop: %v", left)
	}
	if len(first) == 0 {
		t.Fatal("nothing was delivered")
	}
	for _, id := range first {
		if r, ok := repo.row(id); ok {
			t.Fatalf("%s was delivered before the stop and is still in the table: %+v", id, r)
		}
	}
}

// captureLogs sends the default logger to a buffer for the test.
func captureLogs(t *testing.T) func() string {
	t.Helper()
	var mu sync.Mutex
	var buf bytes.Buffer
	old := slog.Default()
	slog.SetDefault(slog.New(slog.NewTextHandler(&lockedWriter{mu: &mu, w: &buf}, nil)))
	t.Cleanup(func() { slog.SetDefault(old) })
	return func() string {
		mu.Lock()
		defer mu.Unlock()
		return buf.String()
	}
}

type lockedWriter struct {
	mu *sync.Mutex
	w  *bytes.Buffer
}

func (l *lockedWriter) Write(b []byte) (int, error) {
	l.mu.Lock()
	defer l.mu.Unlock()
	return l.w.Write(b)
}

// A rate-limit hold logs one line when it starts (type, groups, delay) and one when it is over,
// not one per refusal, and shows in RateLimitHolds, RateLimited and the admin holds.
func TestRateLimitHoldIsLoggedOnceAndShown(t *testing.T) {
	logs := captureLogs(t)
	srv := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, _ *http.Request) {
		w.Header().Set("Retry-After", "2")
		w.WriteHeader(http.StatusTooManyRequests)
	}))
	defer srv.Close()
	cfg := DefaultConfig()
	cfg.PlatformURL = srv.URL
	p := NewProcessor(cfg, &recordRepo{})

	for _, g := range []string{"t:a", "t:b", "t:c"} {
		p.dispatch(context.Background(), pushItem(g+"-1", g))
	}
	p.dispatchBatch(context.Background(), []Item{pushItem("u-1", ""), pushItem("u-2", "")})
	p.inFlight.Add(2)
	p.runGroupedWave(context.Background(), p.groupBatcher.enqueue([]Item{pushItem("t:d-1", "t:d"), pushItem("t:e-1", "t:e")})[0])

	if n := strings.Count(logs(), "outbox rate-limit hold:"); n != 1 {
		t.Fatalf("%d hold-start lines, want 1:\n%s", n, logs())
	}
	if !strings.Contains(logs(), "type=PUSH groups=1 rows=1 retryAfter=2s") {
		t.Fatalf("the start line lacks the type, groups or delay:\n%s", logs())
	}
	holds := p.RateLimitHolds()
	if len(holds) != 1 || holds[0].ItemType != common.OutboxItemPush || holds[0].Refusals != 5 || holds[0].Rows != 7 ||
		holds[0].Groups != 5 || holds[0].RetryAfter != "2s" {
		t.Fatalf("rate-limit holds %+v", holds)
	}
	if p.RateLimited() != 7 {
		t.Fatalf("rate-limited %d, want 7", p.RateLimited())
	}

	// the admin surface shows it
	rec := httptest.NewRecorder()
	p.AdminHandler().ServeHTTP(rec, httptest.NewRequest(http.MethodGet, "/outbox/holds", nil))
	var body struct {
		Holds           []HoldInfo      `json:"holds"`
		RateLimits      []RateLimitHold `json:"rateLimits"`
		RateLimitedRows uint64          `json:"rateLimitedRows"`
	}
	if err := json.Unmarshal(rec.Body.Bytes(), &body); err != nil {
		t.Fatal(err)
	}
	if len(body.RateLimits) != 1 || body.RateLimitedRows != 7 || len(body.Holds) != 6 {
		t.Fatalf("admin holds %s", rec.Body.String())
	}

	// not over while held, nor right after; over once quiet
	p.endRateHolds(time.Now())
	p.endRateHolds(time.Now().Add(2*time.Second + rateHoldQuiet/2))
	if strings.Contains(logs(), "hold over") || len(p.RateLimitHolds()) != 1 {
		t.Fatalf("the hold ended early:\n%s", logs())
	}
	p.endRateHolds(time.Now().Add(2*time.Second + rateHoldQuiet + time.Second))
	if n := strings.Count(logs(), "outbox rate-limit hold over"); n != 1 || len(p.RateLimitHolds()) != 0 {
		t.Fatalf("%d hold-over lines, want 1:\n%s", n, logs())
	}
	if !strings.Contains(logs(), "refusals=5 rows=7 groups=5") {
		t.Fatalf("the end line lacks the counts:\n%s", logs())
	}
}
