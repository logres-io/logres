// Command ingest sends the same requests to the event routes of the Go server and of the Blood one, each on its own copy of
// a database, and compares every answer and every row.
//
//	go run ./blood/compare/ingest -url postgres://postgres:pw@127.0.0.1:5432/postgres -go /tmp/logres-server -blood blood/build/ingest
//
// Without -blood it prints what the Go server answers. It drops and makes databases named cmp_ingest_* on the server it is given.
package main

import (
	"bytes"
	"context"
	"errors"
	"flag"
	"fmt"
	"io"
	"log"
	"net"
	"net/http"
	"net/url"
	"os"
	"os/exec"
	"path/filepath"
	"slices"
	"strings"
	"sync/atomic"
	"syscall"
	"time"

	"github.com/jackc/pgx/v5"
	"github.com/jackc/pgx/v5/pgxpool"
	"golang.org/x/sync/errgroup"

	"github.com/logres-io/logres/internal/migrate"
	"github.com/logres-io/logres/internal/platform/auth/jwtkeys"
	"github.com/logres-io/logres/internal/platform/auth/signingkeys"
	"github.com/logres-io/logres/internal/platform/shared/encryption"
)

const issuer = "https://platform.test"

type side struct {
	name, path, dsn, api string
	logs                 *bytes.Buffer
	answers              []answer
	rows                 []string
}

func main() {
	server := flag.String("url", "", "a PostgreSQL server to make the databases on")
	goPath := flag.String("go", "/tmp/logres-server", "the Go server")
	bloodPath := flag.String("blood", "", "the Blood ingest server")
	load := flag.Duration("load", 0, "measure instead: how long each server gets batches of 100 events, one server after the other")
	payloadRows := flag.Bool("payload-rows", false, "give the data of an event a row of its own")
	flag.Parse()
	if *server == "" {
		flag.Usage()
		return
	}
	ctx, cancel := context.WithTimeout(context.Background(), 2*time.Minute)
	defer cancel()
	if err := run(ctx, *server, *goPath, *bloodPath, *payloadRows, *load); err != nil {
		cancel()
		log.Fatal(err) //nolint:gocritic // cancel was called
	}
}

func run(ctx context.Context, server, goPath, bloodPath string, payloadRows bool, load time.Duration) error {
	appKey, err := encryption.GenerateKey()
	if err != nil {
		return err
	}
	admin, err := pgx.Connect(ctx, server)
	if err != nil {
		return err
	}
	defer func() { _ = admin.Close(context.WithoutCancel(ctx)) }()
	prefix := "cmp_ingest_"
	if payloadRows {
		prefix = "cmp_ingest_rows_"
	}
	seed, err := makeDatabase(ctx, admin, server, prefix+"seed", "template1")
	if err != nil {
		return err
	}
	keys, err := prepare(ctx, seed, appKey)
	if err != nil {
		return err
	}
	sides := []*side{{name: "go", path: goPath}}
	if bloodPath != "" {
		sides = append(sides, &side{name: "blood", path: bloodPath})
	}
	m := newMint(keys)
	all := cases(m, time.Now())
	var work errgroup.Group
	for _, s := range sides {
		// It runs in a directory of its own.
		if s.path, err = filepath.Abs(s.path); err != nil {
			return err
		}
		if s.dsn, err = makeDatabase(ctx, admin, server, prefix+s.name, prefix+"seed"); err != nil {
			return err
		}
		if load > 0 {
			if err := s.measure(ctx, appKey, payloadRows, bearer(m.token(nil)), load); err != nil {
				return err
			}
			continue
		}
		work.Go(func() error { return s.work(ctx, appKey, payloadRows, all) })
	}
	if err := work.Wait(); err != nil {
		return err
	}
	if load > 0 {
		return nil
	}
	if len(sides) == 1 {
		for i, a := range sides[0].answers {
			fmt.Printf("%-34s %d %s\n", all[i].name, a.status, a.body)
		}
		fmt.Println(strings.Join(sides[0].rows, "\n"))
		return nil
	}
	return compare(all, sides[0], sides[1])
}

func compare(all []request, a, b *side) error {
	bad := 0
	for i, c := range all {
		if x, y := a.answers[i], b.answers[i]; x != y {
			bad++
			fmt.Printf("DIFF %s\n  %-5s %d %s\n  %-5s %d %s\n", c.name, a.name, x.status, x.body, b.name, y.status, y.body)
		}
	}
	for _, r := range a.rows {
		if !slices.Contains(b.rows, r) {
			bad++
			fmt.Printf("DIFF only %s stored %s\n", a.name, r)
		}
	}
	for _, r := range b.rows {
		if !slices.Contains(a.rows, r) {
			bad++
			fmt.Printf("DIFF only %s stored %s\n", b.name, r)
		}
	}
	if len(a.rows) != len(b.rows) {
		bad++
		fmt.Printf("DIFF %d rows and %d\n", len(a.rows), len(b.rows))
	}
	if bad > 0 {
		return fmt.Errorf("%d differences", bad)
	}
	fmt.Printf("same: %d answers and %d rows\n", len(all), len(a.rows))
	return nil
}

func makeDatabase(ctx context.Context, admin *pgx.Conn, server, name, template string) (string, error) {
	for _, sql := range []string{"DROP DATABASE IF EXISTS " + name + " WITH (FORCE)", "CREATE DATABASE " + name + " TEMPLATE " + template} {
		if _, err := admin.Exec(ctx, sql); err != nil {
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

var seedSQL = []string{
	`INSERT INTO app_applications (id, code, name, type) VALUES ('app_shop', 'shop', 'Shop', 'APPLICATION'), ('app_other', 'other', 'Other', 'APPLICATION') ON CONFLICT DO NOTHING`,
	`INSERT INTO tnt_clients (id, name, identifier) VALUES ('clt_one', 'One', 'one'), ('clt_two', 'Two', 'two'), ('clt_three', 'Three', 'three')`,
	`INSERT INTO iam_roles (id, name, display_name) VALUES ('rol_w', 'cmp:writer', 'Writer'), ('rol_r', 'cmp:reader', 'Reader')`,
	`INSERT INTO iam_role_permissions (role_id, permission) VALUES ('rol_w', 'platform:messaging:batch:events-write'), ('rol_r', 'platform:messaging:event:view')`,
}

// prepare fills the seed and answers the key that signs, and those that must not.
func prepare(ctx context.Context, dsn, appKey string) (map[string]jwtkeys.Key, error) {
	pool, err := pgxpool.New(ctx, dsn)
	if err != nil {
		return nil, err
	}
	defer pool.Close()
	if err := migrate.Run(ctx, pool); err != nil {
		return nil, err
	}
	for _, sql := range seedSQL {
		if _, err := pool.Exec(ctx, sql); err != nil {
			return nil, fmt.Errorf("%w\nin %s", err, sql)
		}
	}
	enc, err := encryption.New(appKey)
	if err != nil {
		return nil, err
	}
	store := signingkeys.NewStore(pool, enc)
	if err := signingkeys.NewRotator(store, signingkeys.DefaultPolicy(time.Hour), nil).Bootstrap(ctx); err != nil {
		return nil, err
	}
	records, err := store.Live(ctx)
	if err != nil {
		return nil, err
	}
	keys := map[string]jwtkeys.Key{}
	for _, r := range records {
		if r.Status == signingkeys.StatusActive {
			if keys[r.Alg], err = store.Open(r, true); err != nil {
				return nil, err
			}
		}
	}
	return keys, nil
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

func (s *side) work(ctx context.Context, appKey string, payloadRows bool, all []request) (err error) {
	stop, err := s.start(ctx, appKey, payloadRows)
	if err != nil {
		return err
	}
	defer func() {
		if e := stop(); e != nil {
			err = errors.Join(err, e)
		}
	}()
	began := time.Now()
	for _, c := range all {
		a, err := s.send(ctx, c)
		if err != nil {
			return fmt.Errorf("%s, %s: %w\n%s", s.name, c.name, err, tail(s.logs))
		}
		s.answers = append(s.answers, a)
	}
	if err := s.burst(ctx, all[len(all)-1].headers); err != nil {
		return err
	}
	s.rows, err = readRows(ctx, s.dsn, began)
	return err
}

// measure keeps 32 clients busy.
func (s *side) measure(ctx context.Context, appKey string, payloadRows bool, headers map[string]string, load time.Duration) error {
	stop, err := s.start(ctx, appKey, payloadRows)
	if err != nil {
		return err
	}
	item := `{"type":"shop:orders:order:placed","source":"cmp","subject":"s","messageGroup":"g","data":{"order":"1234567890","lines":[1,2,3],"note":"` + strings.Repeat("x", 300) + `"}}`
	body := `{"items":[` + strings.Join(many(100, item), ",") + `]}`
	client := &http.Client{Transport: &http.Transport{MaxIdleConnsPerHost: 32}}
	var sent atomic.Int64
	var together errgroup.Group
	began := time.Now()
	for range 32 {
		together.Go(func() error {
			for time.Since(began) < load {
				req, err := http.NewRequestWithContext(ctx, http.MethodPost, s.api+batch, strings.NewReader(body))
				if err != nil {
					return err
				}
				for k, v := range headers {
					req.Header.Set(k, v)
				}
				res, err := client.Do(req)
				if err != nil {
					return err
				}
				_, err = io.Copy(io.Discard, res.Body)
				_ = res.Body.Close()
				if err != nil || res.StatusCode != http.StatusCreated {
					return fmt.Errorf("%s: %d %w", s.name, res.StatusCode, err)
				}
				sent.Add(100)
			}
			return nil
		})
	}
	err = together.Wait()
	fmt.Printf("%-5s %d events a second\n", s.name, int64(float64(sent.Load())/time.Since(began).Seconds()))
	return errors.Join(err, stop())
}

// burst sends the same facts many times at once: only one of each may be stored.
func (s *side) burst(ctx context.Context, headers map[string]string) error {
	var together errgroup.Group
	for i := range 48 {
		facts := []string{"b1", "b2", "b3"}
		if i%2 == 1 {
			slices.Reverse(facts)
		}
		var items []string
		for _, f := range facts {
			items = append(items, fmt.Sprintf(`{"type":"shop:a:b:burst","subject":%q,"deduplicationId":%q,"data":1}`, f, f))
		}
		together.Go(func() error {
			a, err := s.send(ctx, request{method: "POST", path: batch, headers: headers, body: `{"items":[` + strings.Join(items, ",") + `]}`})
			if err == nil && a.status != http.StatusCreated {
				err = fmt.Errorf("%s, all at once: %d %s", s.name, a.status, a.body)
			}
			return err
		})
	}
	return together.Wait()
}

func tail(b *bytes.Buffer) string {
	t := b.String()
	return t[max(0, len(t)-3000):]
}

// start runs a server, waits until it answers, and returns what stops it.
func (s *side) start(ctx context.Context, appKey string, payloadRows bool) (func() error, error) {
	port, err := freePort(ctx)
	if err != nil {
		return nil, err
	}
	metrics, err := freePort(ctx)
	if err != nil {
		return nil, err
	}
	home, err := os.MkdirTemp("", "cmp-ingest")
	if err != nil {
		return nil, err
	}
	cmd := exec.CommandContext(ctx, s.path) //nolint:gosec // the program to compare, given by who runs this
	// Nothing of the caller's environment: a server must not reach another platform by accident.
	cmd.Env = []string{
		"HOME=" + home, "PATH=" + os.Getenv("PATH"),
		"LOGRES_DATABASE_URL=" + s.dsn, "LOGRES_METRICS_PORT=" + metrics, "LOGRES_API_BIND=127.0.0.1", "LOGRES_API_PORT=" + port,
		"LOGRES_APP_KEY=" + appKey, "LOGRES_JWT_ISSUER=" + issuer,
		"LOGRES_PLATFORM_ENABLED=true", "LOGRES_ROUTER_ENABLED=false", "LOGRES_SCHEDULER_ENABLED=false", "LOGRES_STREAM_ENABLED=false",
		fmt.Sprintf("LOGRES_PAYLOAD_TABLE_WRITES=%t", payloadRows),
		"LOGRES_PAYLOAD_INLINE_MAX_BYTES=100000", "LOGRES_INGEST_BATCH_MAX_BYTES=300000",
	}
	cmd.Dir = home
	s.logs = &bytes.Buffer{}
	cmd.Stderr, cmd.Stdout = s.logs, s.logs
	s.api = "http://127.0.0.1:" + port
	if err := cmd.Start(); err != nil {
		return nil, err
	}
	ended := make(chan error, 1)
	go func() { ended <- cmd.Wait() }()
	stop := func() error {
		defer func() { _ = os.RemoveAll(home) }()
		if err := cmd.Process.Signal(syscall.SIGTERM); err != nil {
			return fmt.Errorf("%s is not running: %w\n%s", s.name, err, tail(s.logs))
		}
		select {
		case err := <-ended:
			if err != nil {
				return fmt.Errorf("%s: %w\n%s", s.name, err, tail(s.logs))
			}
			return nil
		case <-time.After(20 * time.Second):
			_ = cmd.Process.Kill()
			return errors.Join(fmt.Errorf("%s did not stop", s.name), <-ended)
		}
	}
	for range 600 {
		if conn, err := (&net.Dialer{}).DialContext(ctx, "tcp", "127.0.0.1:"+port); err == nil {
			_ = conn.Close()
			return stop, nil
		}
		select {
		case err := <-ended:
			return nil, fmt.Errorf("%s ended by itself: %w\n%s", s.name, err, tail(s.logs))
		case <-time.After(50 * time.Millisecond):
		}
	}
	return nil, errors.Join(fmt.Errorf("%s does not listen\n%s", s.name, tail(s.logs)), stop())
}

type answer struct {
	status int
	body   string
}

func (s *side) send(ctx context.Context, c request) (answer, error) {
	req, err := http.NewRequestWithContext(ctx, c.method, s.api+c.path, strings.NewReader(c.body))
	if err != nil {
		return answer{}, err
	}
	for k, v := range c.headers {
		req.Header.Set(k, v)
	}
	began := time.Now()
	res, err := http.DefaultClient.Do(req)
	if err != nil {
		return answer{}, err
	}
	defer func() { _ = res.Body.Close() }()
	body, err := io.ReadAll(res.Body)
	if err != nil {
		return answer{}, err
	}
	// A body that is larger than any route takes is refused by Blood's HTTP server itself, in fewer words. A path that is not
	// there is named by Go.
	if res.StatusCode == http.StatusRequestEntityTooLarge || res.StatusCode == http.StatusNotFound || res.StatusCode == http.StatusMethodNotAllowed {
		return answer{res.StatusCode, ""}, nil
	}
	kind := res.Header.Get("Content-Type")
	return answer{res.StatusCode, kind + " " + res.Header.Get("WWW-Authenticate") + " " + settle(body, began)}, nil
}
