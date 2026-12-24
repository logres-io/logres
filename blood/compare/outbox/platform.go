package main

import (
	"context"
	"encoding/json"
	"errors"
	"fmt"
	"hash/fnv"
	"io"
	"maps"
	"net"
	"net/http"
	"slices"
	"strings"
	"sync"
	"time"

	"github.com/jackc/pgx/v5"
	"github.com/jackc/pgx/v5/pgxpool"

	"github.com/logres-io/logres/internal/tsid"
)

// row is one row of the outbox. What the platform does with it follows from its number only, so that it is the same
// for both pollers.
type row struct {
	n       int
	id      string
	kind    string
	group   string
	payload string
	created time.Time
}

func (r row) luck(kind string, of uint32) bool {
	h := fnv.New32a()
	_, _ = fmt.Fprintf(h, "%s %d", kind, r.n)
	return h.Sum32()%of == 0
}

var paths = map[string]string{
	"EVENT": "/api/events/batch", "DISPATCH_JOB": "/api/dispatch-jobs/batch", "AUDIT_LOG": "/api/audit-logs/batch",
	"PUSH": "/api/push/batch", "USAGE": "/api/usage/batch", "MAIL": "/api/mail/batch",
}

func makeRows(count, groups int) []row {
	const base = 1_766_000_000_000
	rows := make([]row, 0, count)
	for n := range count {
		// Three rows share an instant: then only the id tells which is first.
		ms := int64(base + n/3)
		r := row{n: n, id: tsid.FromLong(ms<<22 | int64(n%3)<<10), created: time.UnixMilli(ms)}
		if g := n % (groups + groups/10); g < groups {
			r.group = fmt.Sprintf("g%d", g)
			r.kind = []string{"EVENT", "DISPATCH_JOB", "PUSH", "MAIL"}[g%4]
			if r.luck("other kind", 9) { // a group can have rows of several kinds
				r.kind = "EVENT"
			}
		} else {
			r.kind = []string{"EVENT", "AUDIT_LOG", "USAGE", "DISPATCH_JOB"}[g%4]
			if r.luck("other id", 3) {
				r.id = fmt.Sprintf("row-%08d", n) // not a TSID: it must not become the event's id
			}
		}
		text := strings.Repeat("é\"\\", n%40)
		if r.luck("long", 60) {
			text = strings.Repeat("long ", 6000) // more than a request may have, so it goes alone
		}
		quoted, _ := json.Marshal(text)
		switch {
		// Not among pushes: when the request of their run fails too, the Go poller blocks the group with an earlier row
		// still to go. Whether that happens is chance.
		case r.kind != "PUSH" && r.luck("not JSON", 200):
			r.payload = fmt.Sprintf(`{"row":%d,`, n)
		case r.kind == "DISPATCH_JOB" && n%2 == 0: // as older SDKs wrote it
			r.payload = fmt.Sprintf(` {"row": %d, "text": %s, "metadata": {"b": "x", "a": {"n": [1, 2.50]}, "c": null}} `, n, quoted)
		case n%5 == 0:
			r.payload = fmt.Sprintf(`{"id":"own-%d","row":%d,"text":%s}`, n, n, quoted)
		default:
			r.payload = fmt.Sprintf(`{"row":%d,"amount":%d.10,"text":%s}`, n, n, quoted)
		}
		rows = append(rows, r)
	}
	return rows
}

func insert(ctx context.Context, pool *pgxpool.Pool, rows []row) error {
	_, err := pool.CopyFrom(ctx, pgx.Identifier{"outbox_messages"}, []string{"id", "type", "message_group", "payload", "created_at"},
		pgx.CopyFromSlice(len(rows), func(i int) ([]any, error) {
			var group any = rows[i].group
			if rows[i].group == "" && i%2 == 0 {
				group = nil // both mean: no group
			}
			return []any{rows[i].id, rows[i].kind, group, rows[i].payload, rows[i].created}, nil
		}))
	if err == nil {
		_, err = pool.Exec(ctx, "ANALYZE outbox_messages")
	}
	return err
}

// platform takes batches as the real one does: a result for each row, in their order, or a refusal of all.
type platform struct {
	url     string
	latency time.Duration
	rows    []row
	groups  map[string][]int // the numbers of a group's rows, in order

	mu       sync.Mutex
	seen     map[int]int    // how often a row was looked at
	once     map[string]int // failures of whole requests, by the row that made them
	arrived  map[int]string
	again    int
	requests map[string]int // by the poller that sent them
	revoked  map[string]bool
	wrong    []string
}

func servePlatform(ctx context.Context, rows []row) (*platform, func(), error) {
	p := &platform{
		latency: 3 * time.Millisecond, rows: rows, groups: map[string][]int{}, seen: map[int]int{}, once: map[string]int{},
		arrived: map[int]string{}, requests: map[string]int{}, revoked: map[string]bool{},
	}
	for _, r := range rows {
		if r.group != "" {
			p.groups[r.group] = append(p.groups[r.group], r.n)
		}
	}
	l, err := (&net.ListenConfig{}).Listen(ctx, "tcp", "127.0.0.1:0")
	if err != nil {
		return nil, nil, err
	}
	p.url = "http://" + l.Addr().String()
	mux := http.NewServeMux()
	mux.HandleFunc("POST /oauth/token", p.token)
	for kind, path := range paths {
		mux.HandleFunc("POST "+path, func(w http.ResponseWriter, r *http.Request) { p.batch(w, r, kind) })
	}
	server := &http.Server{Handler: mux, ReadHeaderTimeout: 10 * time.Second}
	go func() { _ = server.Serve(l) }()
	return p, func() { _ = server.Close() }, nil
}

func (p *platform) token(w http.ResponseWriter, r *http.Request) {
	if r.PostFormValue("grant_type") != "client_credentials" || r.PostFormValue("client_secret") != "a secret&with=signs" {
		p.blame("a token was asked for in the wrong way")
		w.WriteHeader(http.StatusBadRequest)
		return
	}
	name := r.PostFormValue("client_id")
	p.mu.Lock()
	defer p.mu.Unlock()
	token := name + "-first"
	if p.revoked[name] {
		token = name + "-second"
	}
	_ = json.NewEncoder(w).Encode(map[string]any{"access_token": token, "expires_in": 3600})
}

func (p *platform) blame(format string, args ...any) {
	p.mu.Lock()
	defer p.mu.Unlock()
	p.wrong = append(p.wrong, fmt.Sprintf(format, args...))
}

func (p *platform) batch(w http.ResponseWriter, r *http.Request, kind string) {
	time.Sleep(p.latency)
	body, err := io.ReadAll(r.Body)
	if err != nil {
		return
	}
	p.mu.Lock()
	defer p.mu.Unlock()
	name, which, _ := strings.Cut(strings.TrimPrefix(r.Header.Get("Authorization"), "Bearer "), "-")
	p.requests[name]++
	if p.requests[name] == 20 {
		p.revoked[name] = true // from here on only a second token is good
	}
	if (which != "first" && which != "second") || (p.revoked[name] && which == "first") {
		w.WriteHeader(http.StatusUnauthorized)
		return
	}
	var request struct {
		Items []json.RawMessage `json:"items"`
	}
	if err := json.Unmarshal(body, &request); err != nil || len(request.Items) == 0 {
		p.wrong = append(p.wrong, "a request without items: "+string(body[:min(len(body), 200)]))
		w.WriteHeader(http.StatusInternalServerError)
		return
	}
	if len(request.Items) > 100 || (len(body) > 20000 && len(request.Items) > 1) {
		p.wrong = append(p.wrong, fmt.Sprintf("a request with %d rows and %d bytes", len(request.Items), len(body)))
	}
	rows := make([]row, len(request.Items))
	for i, item := range request.Items {
		var x struct {
			Row *int `json:"row"`
		}
		if json.Unmarshal(item, &x) != nil || x.Row == nil {
			p.wrong = append(p.wrong, "an item that is no row: "+string(item))
			w.WriteHeader(http.StatusInternalServerError)
			return
		}
		rows[i] = p.rows[*x.Row]
		if rows[i].kind != kind {
			p.wrong = append(p.wrong, fmt.Sprintf("row %d is of kind %s and came as %s", *x.Row, rows[i].kind, kind))
		}
	}
	if status := p.refuseAll(w, rows, len(body)); status != 0 {
		w.WriteHeader(status)
		return
	}
	type result struct {
		ID     string `json:"id"`
		Status string `json:"status"`
		Error  string `json:"error,omitempty"`
	}
	results := make([]result, len(rows))
	for i, r := range rows {
		p.seen[r.n]++
		results[i] = result{ID: "made-here", Status: "SUCCESS"}
		switch {
		case kind == "PUSH": // it takes a group's rows together, and never one without the ones before it
		case r.luck("forbidden", 300):
			results[i].Status, results[i].Error = "FORBIDDEN", "not yours"
		case r.luck("bad", 300):
			results[i].Status, results[i].Error = "BAD_REQUEST", "bad: é \"quoted\" \\ {,}"
		case r.luck("skipped", 300):
			results[i].Status = "SKIPPED"
		case r.luck("later", 40) && p.seen[r.n] <= 1+r.n%2:
			results[i].Status, results[i].Error = "INTERNAL_ERROR", "later"
		}
		if results[i].Status == "SUCCESS" {
			p.arrive(r, request.Items[i])
		}
	}
	for _, r := range rows {
		if r.luck("lost answer", 400) && p.first("lost", r) {
			w.WriteHeader(http.StatusBadGateway) // stored, but the poller does not hear of it
			return
		}
	}
	_ = json.NewEncoder(w).Encode(map[string]any{"results": results})
}

func (p *platform) first(what string, r row) bool {
	key := fmt.Sprintf("%s %d", what, r.n)
	p.once[key]++
	return p.once[key] == 1
}

// refuseAll is the status with which the whole request is refused, or 0.
func (p *platform) refuseAll(w http.ResponseWriter, rows []row, size int) int {
	if size > 25000 {
		if len(rows) > 1 || rows[0].luck("too long for good", 2) {
			return http.StatusRequestEntityTooLarge
		}
	}
	for _, r := range rows {
		switch {
		case r.luck("down", 250) && p.first("down", r):
			return http.StatusServiceUnavailable
		case r.luck("wait", 250) && p.first("wait", r):
			w.Header().Set("Retry-After", "1")
			return http.StatusTooManyRequests
		case r.luck("small", 100) && len(rows) > 3:
			return http.StatusRequestEntityTooLarge
		// Without a group all rows of the request would be refused with it, and which those are is chance.
		case r.group != "" && r.kind != "PUSH" && r.luck("spoils all", 400):
			return http.StatusBadRequest
		}
	}
	return 0
}

func (p *platform) arrive(r row, item json.RawMessage) {
	if _, there := p.arrived[r.n]; there {
		p.again++
	} else {
		var v any
		_ = json.Unmarshal(item, &v)
		same, _ := json.Marshal(v)
		p.arrived[r.n] = string(same)
	}
	for _, earlier := range p.groups[r.group] {
		if earlier == r.n {
			break
		}
		if _, there := p.arrived[earlier]; !there {
			p.wrong = append(p.wrong, fmt.Sprintf("row %d of %s arrived before row %d", r.n, r.group, earlier))
		}
	}
}

func (p *platform) content() map[string]string {
	p.mu.Lock()
	defer p.mu.Unlock()
	out := map[string]string{}
	for n, text := range p.arrived {
		out[p.rows[n].id] = text
	}
	return out
}

func (p *platform) summary() string {
	p.mu.Lock()
	defer p.mu.Unlock()
	total := 0
	for _, n := range p.requests {
		total += n
	}
	return fmt.Sprintf("%d rows arrived, %d of them again, in %d requests", len(p.arrived), p.again, total)
}

func (p *platform) senders() map[string]int {
	p.mu.Lock()
	defer p.mu.Unlock()
	return maps.Clone(p.requests)
}

func (p *platform) verdict(name string) error {
	p.mu.Lock()
	defer p.mu.Unlock()
	if len(p.wrong) == 0 {
		return nil
	}
	return fmt.Errorf("%s: %d wrong: %s", name, len(p.wrong), strings.Join(slices.Clone(p.wrong)[:min(len(p.wrong), 5)], "; "))
}

func (p *platform) waitFor(rows int, limit time.Duration) error {
	for end := time.Now().Add(limit); time.Now().Before(end); time.Sleep(20 * time.Millisecond) {
		p.mu.Lock()
		n := len(p.arrived)
		p.mu.Unlock()
		if n >= rows {
			return nil
		}
	}
	return errors.New("too few rows arrived in time")
}
