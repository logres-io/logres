// Command router runs the Go and the Blood message router on the same messages, against a target that fails now
// and then, and compares how often each message was delivered. The target itself checks the order in every group.
//
//	go build -o /tmp/logres-server ./cmd/logres-server
//	go run ./blood/compare/router -url postgres://postgres:pw@127.0.0.1:5432/postgres -go /tmp/logres-server -blood blood/build/router
//
// It drops and makes the databases cmp_router_go and cmp_router_blood on the server it is given.
package main

import (
	"context"
	"encoding/json"
	"errors"
	"flag"
	"fmt"
	"log"
	"net"
	"net/http"
	"net/url"
	"os"
	"os/exec"
	"strings"
	"syscall"
	"time"

	"github.com/jackc/pgx/v5"
	"github.com/jackc/pgx/v5/pgxpool"

	"github.com/logres-io/logres/internal/queue/postgres"
)

type options struct {
	url         string
	messages    int
	groups      int
	concurrency int
	latency     time.Duration
	limit       time.Duration
}

// callers is the setting LOGRES_ROUTER_CALLERS; empty is the default.
var callers string

func main() {
	var o options
	flag.StringVar(&o.url, "url", "", "a PostgreSQL server to make the databases on")
	goPath := flag.String("go", "", "the Go server")
	bloodPath := flag.String("blood", "blood/build/router", "the Blood router")
	flag.IntVar(&o.messages, "messages", 3000, "how many messages")
	flag.IntVar(&o.groups, "groups", 300, "how many groups")
	flag.IntVar(&o.concurrency, "concurrency", 20, "places in the pool")
	flag.DurationVar(&o.latency, "latency", 5*time.Millisecond, "how long the target takes")
	flag.DurationVar(&o.limit, "limit", 2*time.Minute, "when to give up")
	flag.StringVar(&callers, "callers", "", "how many tasks make the calls of the Blood router; 0 leaves them to its loop")
	flag.Parse()
	if o.url == "" || *goPath == "" {
		flag.Usage()
		os.Exit(2)
	}

	ctx := context.Background()
	type result struct {
		target *target
		err    error
	}
	programs := map[string]string{"go": *goPath, "blood": *bloodPath}
	results := map[string]chan result{}
	for name, path := range programs {
		c := make(chan result, 1)
		results[name] = c
		go func() {
			t, err := runOne(ctx, o, name, path)
			c <- result{t, err}
		}()
	}
	failed := false
	targets := map[string]*target{}
	for name, c := range results {
		r := <-c
		if r.err != nil {
			log.Printf("%s: %v", name, r.err)
			failed = true
			continue
		}
		targets[name] = r.target
		fmt.Printf("%-6s %s\n", name, r.target.summary())
		failed = failed || r.target.broken(o)
	}
	if len(targets) == len(programs) {
		if differ(targets["go"], targets["blood"]) {
			failed = true
		} else {
			fmt.Println("same number of deliveries for every message")
		}
	}
	if failed {
		os.Exit(1)
	}
}

func differ(a, b *target) bool {
	n := 0
	for id, calls := range a.calls {
		if b.calls[id] != calls || a.done[id] != b.done[id] {
			n++
			if n <= 10 {
				fmt.Printf("%s: go %d %s, blood %d %s\n", id, calls, a.done[id], b.calls[id], b.done[id])
			}
		}
	}
	if n > 0 {
		fmt.Printf("%d messages differ\n", n)
	}
	return n > 0
}

func runOne(ctx context.Context, o options, name, path string) (*target, error) {
	dsn, err := makeDatabase(ctx, o.url, "cmp_router_"+name)
	if err != nil {
		return nil, err
	}
	pool, err := pgxpool.New(ctx, dsn)
	if err != nil {
		return nil, err
	}
	defer pool.Close()
	if err := postgres.InitSchema(ctx, pool); err != nil {
		return nil, err
	}

	t := newTarget(o.latency)
	listener, err := (&net.ListenConfig{}).Listen(ctx, "tcp", "127.0.0.1:0")
	if err != nil {
		return nil, err
	}
	base := "http://" + listener.Addr().String()
	config, err := json.Marshal(map[string]any{
		"processingPools": []any{map[string]any{"code": "P", "concurrency": o.concurrency}},
		"queues":          []any{map[string]any{"queueName": "q", "queueUri": dsn, "visibilityTimeout": 60}},
	})
	if err != nil {
		return nil, err
	}
	server := t.serve(listener, config)
	defer func() { _ = server.Close() }()

	if _, err := pool.Exec(ctx, `
INSERT INTO queue_messages (id, queue_name, message_group_id, visible_at, payload, created_at)
SELECT id, 'q', g, 0, json_build_object('id', id, 'poolCode', 'P', 'authToken', 'token-' || id, 'mediationType', 'HTTP',
       'mediationTarget', $3::text || '/t?group=' || g, 'messageGroupId', g, 'dispatchMode', 'NEXT_ON_ERROR')::text, n
  FROM (SELECT n, 'M' || lpad(n::text, 8, '0') AS id, 'g' || n % $2 AS g FROM generate_series(1, $1::int) n) x`,
		o.messages, o.groups, base); err != nil {
		return nil, err
	}

	stop, err := start(ctx, name, path, base, dsn)
	if err != nil {
		return nil, err
	}
	waitErr := waitUntilEmpty(ctx, pool, o.limit)
	return t, errors.Join(waitErr, stop())
}

func makeDatabase(ctx context.Context, server, name string) (string, error) {
	conn, err := pgx.Connect(ctx, server)
	if err != nil {
		return "", err
	}
	defer func() { _ = conn.Close(ctx) }()
	quoted := pgx.Identifier{name}.Sanitize()
	for _, sql := range []string{"DROP DATABASE IF EXISTS " + quoted + " WITH (FORCE)", "CREATE DATABASE " + quoted} {
		if _, err := conn.Exec(ctx, sql); err != nil {
			return "", err
		}
	}
	u, err := url.Parse(server)
	if err != nil {
		return "", err
	}
	u.Path = "/" + name
	return u.String(), nil
}

func waitUntilEmpty(ctx context.Context, pool *pgxpool.Pool, limit time.Duration) error {
	left := 0
	for end := time.Now().Add(limit); time.Now().Before(end); time.Sleep(250 * time.Millisecond) {
		if err := pool.QueryRow(ctx, `SELECT count(*) FROM queue_messages`).Scan(&left); err != nil {
			return err
		}
		if left == 0 {
			return nil
		}
	}
	return fmt.Errorf("%d messages are left after %s", left, limit)
}

// start runs a router and returns what stops it.
func start(ctx context.Context, name, path, base, dsn string) (func() error, error) {
	api, err := freePort(ctx)
	if err != nil {
		return nil, err
	}
	metrics, err := freePort(ctx)
	if err != nil {
		return nil, err
	}
	home, err := os.MkdirTemp("", "cmp-router")
	if err != nil {
		return nil, err
	}
	cmd := exec.CommandContext(ctx, path)
	// Nothing of the caller's environment: a router must not reach another platform by accident.
	cmd.Env = []string{
		"HOME=" + home, "PATH=" + os.Getenv("PATH"),
		"LOGRES_ROUTER_CALLERS=" + callers,
		"LOGRES_CONFIG_URL=" + base + "/config", "LOGRES_DATABASE_URL=" + dsn, "LOGRES_METRICS_PORT=" + metrics,
		"LOGRES_PLATFORM_ENABLED=false", "LOGRES_ROUTER_ENABLED=true", "LOGRES_API_BIND=127.0.0.1", "LOGRES_API_PORT=" + api,
	}
	logs := &strings.Builder{}
	cmd.Stderr = logs
	if err := cmd.Start(); err != nil {
		return nil, err
	}
	return func() error {
		defer func() { _ = os.RemoveAll(home) }()
		if err := cmd.Process.Signal(syscall.SIGTERM); err != nil {
			return fmt.Errorf("%s is not running: %w\n%s", name, err, logs)
		}
		if err := cmd.Wait(); err != nil {
			return fmt.Errorf("%s: %w\n%s", name, err, logs)
		}
		return nil
	}, nil
}

func freePort(ctx context.Context) (string, error) {
	l, err := (&net.ListenConfig{}).Listen(ctx, "tcp", "127.0.0.1:0")
	if err != nil {
		return "", err
	}
	defer func() { _ = l.Close() }()
	_, port, err := net.SplitHostPort(l.Addr().String())
	return port, err
}

func (t *target) serve(l net.Listener, config []byte) *http.Server {
	mux := http.NewServeMux()
	mux.HandleFunc("/t", t.deliver)
	mux.HandleFunc("/config", func(w http.ResponseWriter, _ *http.Request) {
		w.Header().Set("Content-Type", "application/json")
		_, _ = w.Write(config)
	})
	// The Go router speaks HTTP/2 to plain http targets, the Blood one HTTP/1.1.
	p := new(http.Protocols)
	p.SetHTTP1(true)
	p.SetUnencryptedHTTP2(true)
	server := &http.Server{Handler: mux, Protocols: p, ReadHeaderTimeout: 10 * time.Second}
	go func() { _ = server.Serve(l) }()
	return server
}
