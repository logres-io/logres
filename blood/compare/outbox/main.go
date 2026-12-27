// Command outbox runs the Go and the Blood outbox poller on the same rows, against a platform that fails now and
// then, and compares what arrived and what is left in the table. The platform itself checks the order in every group.
//
//	go build -o /tmp/logres ./cmd/logres
//	go run ./blood/compare/outbox -url postgres://postgres:pw@127.0.0.1:5432/postgres -go /tmp/logres -blood blood/build/outbox
//
// With -takeover both work on one outbox instead: one leads, and is killed or frozen halfway, and the other must
// finish without breaking the order.
//
// It drops and makes databases named cmp_outbox_* on the server it is given.
package main

import (
	"context"
	"errors"
	"flag"
	"fmt"
	"log"
	"net"
	"net/url"
	"os"
	"os/exec"
	"path/filepath"
	"strings"
	"sync"
	"syscall"
	"time"

	"github.com/jackc/pgx/v5"
	"github.com/jackc/pgx/v5/pgxpool"

	"github.com/logres-io/logres/internal/outbox/postgres"
)

type options struct {
	url      string
	rows     int
	groups   int
	limit    time.Duration
	programs map[string]string
}

func main() {
	o := options{programs: map[string]string{}}
	flag.StringVar(&o.url, "url", "", "a PostgreSQL server to make the databases on")
	goPath := flag.String("go", "", "the Go command logres")
	bloodPath := flag.String("blood", "blood/build/outbox", "the Blood poller")
	flag.IntVar(&o.rows, "rows", 4000, "how many rows")
	flag.IntVar(&o.groups, "groups", 300, "how many groups")
	flag.DurationVar(&o.limit, "limit", 3*time.Minute, "when to give up")
	takeover := flag.Bool("takeover", false, "kill and freeze leaders instead")
	flag.Parse()
	if o.url == "" || *goPath == "" {
		flag.Usage()
		os.Exit(2)
	}
	// They are started in a folder of their own.
	for name, path := range map[string]string{"go": *goPath, "blood": *bloodPath} {
		full, err := filepath.Abs(path)
		if err != nil {
			log.Fatal(err)
		}
		o.programs[name] = full
	}

	ctx := context.Background()
	var err error
	if *takeover {
		err = takeovers(ctx, o)
	} else {
		err = compare(ctx, o)
	}
	if err != nil {
		log.Fatal(err)
	}
}

// run is one outbox and what became of it.
type run struct {
	dsn      string
	pool     *pgxpool.Pool
	platform *platform
	stop     func()
}

func newRun(ctx context.Context, o options, name string) (*run, error) {
	dsn, err := makeDatabase(ctx, o.url, "cmp_outbox_"+name)
	if err != nil {
		return nil, err
	}
	pool, err := pgxpool.New(ctx, dsn)
	if err != nil {
		return nil, err
	}
	if err := postgres.New(pool).InitSchema(ctx); err != nil {
		pool.Close()
		return nil, err
	}
	rows := makeRows(o.rows, o.groups)
	if err := insert(ctx, pool, rows); err != nil {
		pool.Close()
		return nil, err
	}
	p, closePlatform, err := servePlatform(ctx, rows)
	if err != nil {
		pool.Close()
		return nil, err
	}
	return &run{dsn: dsn, pool: pool, platform: p, stop: func() { closePlatform(); pool.Close() }}, nil
}

func compare(ctx context.Context, o options) error {
	type result struct {
		left map[string]string
		p    *platform
		took time.Duration
		err  error
	}
	one := func(name string) (res result) {
		r, err := newRun(ctx, o, name)
		if err != nil {
			return result{err: err}
		}
		defer r.stop()
		began := time.Now()
		p, err := start(ctx, name, o.programs[name], r)
		if err != nil {
			return result{err: err}
		}
		err = r.waitUntilSettled(ctx, o.limit)
		took := time.Since(began)
		err = errors.Join(err, p.end())
		if err != nil {
			return result{err: err}
		}
		left, err := r.left(ctx)
		return result{left: left, p: r.platform, took: took, err: err}
	}
	results := map[string]chan result{}
	for name := range o.programs {
		c := make(chan result, 1)
		results[name] = c
		go func() { c <- one(name) }()
	}
	got := map[string]result{}
	var failed error
	for name, c := range results {
		r := <-c
		if r.err != nil {
			failed = errors.Join(failed, fmt.Errorf("%s: %w", name, r.err))
			continue
		}
		got[name] = r
		fmt.Printf("%-6s %s, %d rows left, %s\n", name, r.p.summary(), len(r.left), r.took.Round(100*time.Millisecond))
		failed = errors.Join(failed, r.p.verdict(name))
	}
	if failed != nil {
		return failed
	}
	differ := difference("arrived", got["go"].p.content(), got["blood"].p.content()) + difference("left", got["go"].left, got["blood"].left)
	if differ > 0 {
		return fmt.Errorf("%d differences", differ)
	}
	fmt.Println("the same rows arrived with the same content, and the same are left with the same reasons")
	return nil
}

func difference(what string, a, b map[string]string) int {
	n := 0
	say := func(id, x, y string) {
		if n++; n <= 10 {
			fmt.Printf("%s %s:\n  go    %q\n  blood %q\n", what, id, x, y)
		}
	}
	for id, x := range a {
		if y, ok := b[id]; !ok || x != y {
			say(id, x, y)
		}
	}
	for id, y := range b {
		if _, ok := a[id]; !ok {
			say(id, "", y)
		}
	}
	return n
}

// takeovers lets each of the two lead first, once to be killed and once to be frozen, all at the same time.
func takeovers(ctx context.Context, o options) error {
	type plan struct{ first, second, how string }
	plans := []plan{{"go", "blood", "killed"}, {"blood", "go", "killed"}, {"go", "blood", "frozen"}, {"blood", "go", "frozen"}}
	out := make(chan error, len(plans))
	for _, p := range plans {
		go func() {
			err := takeover(ctx, o, p.first, p.second, p.how)
			if err != nil {
				err = fmt.Errorf("%s %s, then %s: %w", p.first, p.how, p.second, err)
			}
			out <- err
		}()
	}
	var failed error
	for range plans {
		failed = errors.Join(failed, <-out)
	}
	return failed
}

func takeover(ctx context.Context, o options, first, second, how string) error {
	r, err := newRun(ctx, o, first+"_"+how)
	if err != nil {
		return err
	}
	defer r.stop()
	r.platform.latency = 20 * time.Millisecond
	a, err := start(ctx, first, o.programs[first], r)
	if err != nil {
		return err
	}
	defer a.kill()
	if err := r.platform.waitFor(1, o.limit); err != nil {
		return fmt.Errorf("the first never sent anything: %w\n%s", err, a.lastLogs())
	}
	b, err := start(ctx, second, o.programs[second], r)
	if err != nil {
		return err
	}
	defer b.kill()
	if err := r.platform.waitFor(o.rows/4, o.limit); err != nil {
		return err
	}
	if by := r.platform.senders(); by[second] > 0 {
		return fmt.Errorf("both sent: %v", by)
	}
	if how == "killed" {
		a.kill()
		time.Sleep(500 * time.Millisecond) // what it had sent is still being counted
	} else {
		_ = a.cmd.Process.Signal(syscall.SIGSTOP)
		// Longer than the lease and the wait after it: the other leads when this one wakes up.
		time.Sleep(12 * time.Second)
		_ = a.cmd.Process.Signal(syscall.SIGCONT)
	}
	before := r.platform.senders()[first]
	if err := r.waitUntilSettled(ctx, o.limit); err != nil {
		return fmt.Errorf("%w\n%s\n%s", err, a.lastLogs(), b.lastLogs())
	}
	by := r.platform.senders()
	fmt.Printf("%s %s, then %s: %s, requests %v\n", first, how, second, r.platform.summary(), by)
	if by[second] == 0 {
		return errors.New("the second never led")
	}
	// One may be stopped between the question whether it leads and the request. No program can rule that out.
	if by[first] > before+1 {
		return fmt.Errorf("the first sent %d requests after it had lost the lead", by[first]-before)
	}
	return errors.Join(r.platform.verdict(first+" and "+second), r.nothingForgotten(ctx), b.end())
}

// waitUntilSettled returns when only refused rows and those behind them are left.
func (r *run) waitUntilSettled(ctx context.Context, limit time.Duration) error {
	left := 0
	for end := time.Now().Add(limit); time.Now().Before(end); time.Sleep(250 * time.Millisecond) {
		if err := r.pool.QueryRow(ctx, `
SELECT count(*) FROM outbox_messages m
 WHERE status = 9 OR (status = 0 AND NOT EXISTS (
       SELECT 1 FROM outbox_messages e WHERE e.message_group = m.message_group AND e.status IN (2, 5)))`).Scan(&left); err != nil {
			return err
		}
		if left == 0 {
			return nil
		}
	}
	return fmt.Errorf("%d rows are not settled after %s", left, limit)
}

// nothingForgotten makes sure that a refused row does not block earlier ones.
func (r *run) nothingForgotten(ctx context.Context) error {
	var n int
	err := r.pool.QueryRow(ctx, `
SELECT count(*) FROM outbox_messages p JOIN outbox_messages e
    ON e.message_group = p.message_group AND e.status IN (2, 5) AND (p.created_at, p.id) < (e.created_at, e.id)
 WHERE p.status = 0`).Scan(&n)
	if err == nil && n > 0 {
		err = fmt.Errorf("%d rows wait behind a later one that was refused", n)
	}
	return err
}

// left is each row that stays, with its state. How often it was tried is not compared: a request that fails as a
// whole counts for all of its rows, and which rows share one is left to chance.
func (r *run) left(ctx context.Context) (map[string]string, error) {
	rows, err := r.pool.Query(ctx, `SELECT id, status || ' ' || CASE WHEN status = 0 THEN '' ELSE COALESCE(error_message, '') END FROM outbox_messages`)
	if err != nil {
		return nil, err
	}
	out := map[string]string{}
	var id, state string
	_, err = pgx.ForEachRow(rows, []any{&id, &state}, func() error {
		// Each says in its own words what is wrong with a payload that is not JSON.
		if strings.Contains(state, "marshal: json:") {
			state = "2 [blocking] the payload is not JSON"
		}
		out[id] = state
		return nil
	})
	return out, err
}

// output keeps what a program writes; it can be read while the program still writes.
type output struct {
	mu   sync.Mutex
	text strings.Builder
}

func (o *output) Write(b []byte) (int, error) {
	o.mu.Lock()
	defer o.mu.Unlock()
	return o.text.Write(b)
}

func (o *output) String() string {
	o.mu.Lock()
	defer o.mu.Unlock()
	return o.text.String()
}

type program struct {
	name string
	cmd  *exec.Cmd
	logs *output
	home string
	done bool
}

func start(ctx context.Context, name, path string, r *run) (*program, error) {
	port, err := freePort(ctx)
	if err != nil {
		return nil, err
	}
	home, err := os.MkdirTemp("", "cmp-outbox")
	if err != nil {
		return nil, err
	}
	cmd := exec.CommandContext(ctx, path)
	if name == "go" {
		cmd.Args = append(cmd.Args, "outbox")
	}
	cmd.Dir = home // the Go command reads a .env where it is started
	// Nothing of the caller's environment: a poller must not reach another platform by accident.
	cmd.Env = []string{
		"HOME=" + home, "PATH=" + os.Getenv("PATH"), "LOGRES_METRICS_PORT=" + port,
		"FC_OUTBOX_SOURCE_DB_URL=" + r.dsn, "FC_OUTBOX_PLATFORM_URL=" + r.platform.url, "FC_OUTBOX_HEALTH_ADDR=off",
		"FC_OUTBOX_CLIENT_ID=" + name, "FC_OUTBOX_CLIENT_SECRET=a secret&with=signs", "FC_OUTBOX_MAX_REQUEST_BYTES=20000",
	}
	logs := &output{}
	cmd.Stderr, cmd.Stdout = logs, logs
	if err := cmd.Start(); err != nil {
		return nil, err
	}
	return &program{name: name, cmd: cmd, logs: logs, home: home}, nil
}

// end stops it as an operator does.
func (p *program) end() error {
	defer func() { _ = os.RemoveAll(p.home) }()
	p.done = true
	if err := p.cmd.Process.Signal(syscall.SIGTERM); err != nil {
		return fmt.Errorf("%s is not running: %w\n%s", p.name, err, p.lastLogs())
	}
	if err := p.cmd.Wait(); err != nil {
		return fmt.Errorf("%s: %w\n%s", p.name, err, p.lastLogs())
	}
	return nil
}

// lastLogs is the end of what it wrote.
func (p *program) lastLogs() string {
	lines := strings.Split(strings.TrimSpace(p.logs.String()), "\n")
	return p.name + ":\n" + strings.Join(lines[max(0, len(lines)-12):], "\n")
}

func (p *program) kill() {
	if p.done {
		return
	}
	p.done = true
	_ = p.cmd.Process.Kill()
	_ = p.cmd.Wait()
	_ = os.RemoveAll(p.home)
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

func freePort(ctx context.Context) (string, error) {
	l, err := (&net.ListenConfig{}).Listen(ctx, "tcp", "127.0.0.1:0")
	if err != nil {
		return "", err
	}
	defer func() { _ = l.Close() }()
	_, port, err := net.SplitHostPort(l.Addr().String())
	return port, err
}
