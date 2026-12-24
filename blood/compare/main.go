// Command compare runs the Go dispatch scheduler and the Blood one, each on its own copy of the same
// database, and compares what they did: every queue message, the order within every message group, and
// every job row.
//
//	go run ./blood/compare -url postgres://postgres:pw@127.0.0.1:5432/postgres -blood blood/build/scheduler
//
// The URL must be a server it may create and drop databases on.
package main

import (
	"context"
	"encoding/hex"
	"flag"
	"fmt"
	"log/slog"
	"maps"
	"net/url"
	"os"
	"os/exec"
	"slices"
	"syscall"
	"time"

	"github.com/jackc/pgx/v5"
	"github.com/jackc/pgx/v5/pgxpool"

	"github.com/logres-io/logres/internal/migrate"
	"github.com/logres-io/logres/internal/platform/dispatch"
	"github.com/logres-io/logres/internal/platform/scheduler"
	"github.com/logres-io/logres/internal/platform/shared/encryption"
)

const (
	appKey   = "compare-app-key"
	endpoint = "http://localhost:8080/api/dispatch/process"
	prefix   = "cmp"
	region   = "eu-west-1"
	account  = "000000000000"
	// Late enough that everything else has been sent, so that the order of the recovered jobs is fixed.
	staleScan = 12 * time.Second
)

func main() {
	base := flag.String("url", "", "a PostgreSQL server to make databases on")
	binary := flag.String("blood", "blood/build/scheduler", "the Blood scheduler")
	jobs := flag.Int("jobs", 20000, "how many jobs")
	wait := flag.Duration("wait", 25*time.Second, "how long each one runs; stale recovery comes after staleScan")
	sqsURL := flag.String("sqs", "", "publish to this SQS stand-in instead of PostgreSQL, such as http://127.0.0.1:9324")
	only := flag.String("only-go", "", "only run the Go scheduler, for -wait, on this database URL (to measure it)")
	flag.Parse()
	if *only != "" {
		if err := runGo(context.Background(), *only, "", *wait); err != nil {
			fmt.Fprintln(os.Stderr, "FAIL:", err)
			os.Exit(1)
		}
		return
	}
	if err := run(*base, *binary, *sqsURL, *jobs, *wait); err != nil {
		fmt.Fprintln(os.Stderr, "FAIL:", err)
		os.Exit(1)
	}
}

func run(base, binary, sqsURL string, jobs int, wait time.Duration) error {
	ctx := context.Background()
	admin, err := pgx.Connect(ctx, base)
	if err != nil {
		return err
	}
	defer func() { _ = admin.Close(ctx) }()
	for _, name := range []string{"cmp_go", "cmp_blood", "cmp_seed"} {
		if _, err := admin.Exec(ctx, "DROP DATABASE IF EXISTS "+name+" WITH (FORCE)"); err != nil {
			return err
		}
	}
	if _, err := admin.Exec(ctx, "CREATE DATABASE cmp_seed"); err != nil {
		return err
	}
	if err := prepare(ctx, on(base, "cmp_seed"), jobs); err != nil {
		return fmt.Errorf("prepare: %w", err)
	}
	for _, name := range []string{"cmp_go", "cmp_blood"} {
		if _, err := admin.Exec(ctx, "CREATE DATABASE "+name+" TEMPLATE cmp_seed"); err != nil {
			return err
		}
	}
	goPrefix, bloodPrefix := prefix, prefix
	if sqsURL != "" {
		for k, v := range map[string]string{"AWS_ENDPOINT_URL_SQS": sqsURL, "AWS_ACCESS_KEY_ID": "x", "AWS_SECRET_ACCESS_KEY": "x", "AWS_REGION": region} {
			if err := os.Setenv(k, v); err != nil {
				return err
			}
		}
		run := time.Now().Format("150405")
		goPrefix, bloodPrefix = "go"+run, "bl"+run
	}
	errs := make(chan error, 2)
	go func() { errs <- runGo(ctx, on(base, "cmp_go"), sqsPrefix(sqsURL, goPrefix), wait) }()
	go func() { errs <- runBlood(on(base, "cmp_blood"), binary, bloodPrefix, sqsURL != "", wait) }()
	if err := <-errs; err != nil {
		return err
	}
	if err := <-errs; err != nil {
		return err
	}
	if sqsURL != "" {
		// The rest of the comparison reads a table, so what is on SQS goes into one.
		if err := drain(ctx, on(base, "cmp_go"), goPrefix); err != nil {
			return err
		}
		if err := drain(ctx, on(base, "cmp_blood"), bloodPrefix); err != nil {
			return err
		}
	}
	return compare(ctx, on(base, "cmp_go"), on(base, "cmp_blood"))
}

func on(base, database string) string {
	u, err := url.Parse(base)
	if err != nil {
		panic(err)
	}
	u.Path = "/" + database
	q := u.Query()
	q.Set("sslmode", "disable")
	u.RawQuery = q.Encode()
	return u.String()
}

func prepare(ctx context.Context, dsn string, jobs int) error {
	pool, err := pgxpool.New(ctx, dsn)
	if err != nil {
		return err
	}
	defer pool.Close()
	if err := migrate.Run(ctx, pool); err != nil {
		return err
	}
	for _, sql := range seedSQL {
		if _, err := pool.Exec(ctx, sql); err != nil {
			return fmt.Errorf("%w\nin %s", err, sql)
		}
	}
	if _, err = pool.Exec(ctx, fmt.Sprintf(jobsSQL, jobs)); err != nil {
		return err
	}
	_, err = pool.Exec(ctx, returnedSQL)
	return err
}

func runGo(ctx context.Context, dsn, sqs string, wait time.Duration) error {
	pc, err := pgxpool.ParseConfig(dsn)
	if err != nil {
		return err
	}
	maps.Copy(pc.ConnConfig.RuntimeParams, scheduler.PoolRuntimeParams)
	pool, err := pgxpool.NewWithConfig(ctx, pc)
	if err != nil {
		return err
	}
	defer pool.Close()
	cur, _, err := encryption.DeriveKeys(appKey, nil, "fc-dispatch-auth")
	if err != nil {
		return err
	}
	cfg := scheduler.DefaultConfig()
	cfg.ProcessingEndpoint = endpoint
	cfg.StaleScanInterval = staleScan
	codes := scheduler.NewPoolCodeResolver(pool, cfg.HoldCacheTTL)
	dest := scheduler.NewDestinationResolver(codes, scheduler.NewSubscriptionPriorityCache(pool, time.Second*5), dispatch.Settings{Prefix: prefix})
	var pub scheduler.DispatchPublisher
	if sqs != "" {
		settings := dispatch.Settings{SQS: true, Prefix: sqs, SQSAccountID: account, SQSRegion: region}
		dest = scheduler.NewDestinationResolver(codes, scheduler.NewSubscriptionPriorityCache(pool, 5*time.Second), settings)
		pub, err = scheduler.NewSQSDispatchPublisher(ctx, settings, dest)
	} else {
		pub, err = scheduler.NewPostgresDispatchPublisher(ctx, pool, dest)
	}
	if err != nil {
		return err
	}
	s := scheduler.New(cfg, pool, pub, hex.EncodeToString(cur))
	s.SetPoolCodeResolver(codes)
	ctx, cancel := context.WithTimeout(ctx, wait)
	defer cancel()
	s.Run(ctx)
	return nil
}

func runBlood(dsn, binary, queuePrefix string, sqs bool, wait time.Duration) error {
	cmd := exec.Command(binary)
	cmd.Env = append(os.Environ(), "LOGRES_DATABASE_URL="+dsn, "LOGRES_APP_KEY="+appKey,
		"LOGRES_DISPATCH_PROCESSING_ENDPOINT="+endpoint, "LOGRES_DISPATCH_QUEUE_PREFIX="+queuePrefix,
		fmt.Sprintf("LOGRES_SCHEDULER_STALE_SCAN_SECONDS=%d", int(staleScan.Seconds())))
	if sqs {
		cmd.Env = append(cmd.Env, "LOGRES_DISPATCH_QUEUE_TYPE=SQS", "LOGRES_DISPATCH_QUEUE_URL=https://sqs."+region+".amazonaws.com/"+account+"/x")
	}
	cmd.Stderr = os.Stderr
	if err := cmd.Start(); err != nil {
		return err
	}
	exited := make(chan error, 1)
	go func() { exited <- cmd.Wait() }()
	select {
	case err := <-exited:
		return fmt.Errorf("the Blood scheduler ended by itself: %w", err)
	case <-time.After(wait):
	}
	if err := cmd.Process.Signal(syscall.SIGTERM); err != nil {
		return err
	}
	select {
	case err := <-exited:
		return err
	case <-time.After(15 * time.Second):
		_ = cmd.Process.Kill()
		return fmt.Errorf("the Blood scheduler did not stop on SIGTERM")
	}
}

func compare(ctx context.Context, goDSN, bloodDSN string) error {
	failed := false
	for _, c := range comparisons {
		a, err := lines(ctx, goDSN, c.sql)
		if err != nil {
			return err
		}
		b, err := lines(ctx, bloodDSN, c.sql)
		if err != nil {
			return err
		}
		if slices.Equal(a, b) {
			fmt.Printf("same  %-34s %d rows\n", c.name, len(a))
			continue
		}
		failed = true
		fmt.Printf("DIFF  %-34s go %d rows, blood %d rows\n", c.name, len(a), len(b))
		shown := 0
		for i := 0; i < max(len(a), len(b)) && shown < 5; i++ {
			x, y := at(a, i), at(b, i)
			if x != y {
				fmt.Printf("      go    %s\n      blood %s\n", x, y)
				shown++
			}
		}
	}
	summary, err := lines(ctx, bloodDSN, `SELECT status || ' ' || count(*) FROM msg_dispatch_jobs GROUP BY status ORDER BY 1`)
	if err != nil {
		return err
	}
	slog.Info("jobs after the run", "by_status", summary)
	if failed {
		return fmt.Errorf("the schedulers did not do the same")
	}
	return nil
}

func at(s []string, i int) string {
	if i < len(s) {
		return s[i]
	}
	return "(none)"
}

func lines(ctx context.Context, dsn, sql string) ([]string, error) {
	conn, err := pgx.Connect(ctx, dsn)
	if err != nil {
		return nil, err
	}
	defer func() { _ = conn.Close(ctx) }()
	rows, err := conn.Query(ctx, sql)
	if err != nil {
		return nil, err
	}
	return pgx.CollectRows(rows, pgx.RowTo[string])
}
