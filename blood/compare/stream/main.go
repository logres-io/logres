// Command stream runs the Go and the Blood stream processor on copies of one database, while events and jobs arrive and
// change, and compares every job that they make and everything that they write for the lists. On a third copy the Blood one
// is killed again and again.
//
//	go run ./blood/compare/stream -url postgres://postgres:pw@127.0.0.1:5432/postgres -blood blood/build/stream
//
// It drops and makes databases named cmp_stream_* on the server it is given.
package main

import (
	"bytes"
	"context"
	"errors"
	"flag"
	"fmt"
	"log"
	"math/rand/v2"
	"net"
	"net/url"
	"os"
	"os/exec"
	"slices"
	"strings"
	"sync"
	"syscall"
	"time"

	"github.com/jackc/pgx/v5"
	"github.com/jackc/pgx/v5/pgxpool"

	"github.com/logres-io/go-sdk/usecasepgx"
	"github.com/logres-io/logres/internal/migrate"
	"github.com/logres-io/logres/internal/platform/client"
	"github.com/logres-io/logres/internal/platform/searchkey"
	"github.com/logres-io/logres/internal/platform/shared/payloadstore"
	"github.com/logres-io/logres/internal/platform/shared/platformsink"
	"github.com/logres-io/logres/internal/platform/usage"
	usageops "github.com/logres-io/logres/internal/platform/usage/operations"
	"github.com/logres-io/logres/internal/stream"
)

func main() {
	server := flag.String("url", "", "a PostgreSQL server to make the databases on")
	binary := flag.String("blood", "blood/build/stream", "the Blood stream processor")
	events := flag.Int("events", 12000, "how many events")
	jobs := flag.Int("jobs", 6000, "how many jobs without an event")
	flag.BoolVar(&payloadRows, "payload-rows", false, "keep the data of the events that are made in rows of their own")
	limit := flag.Duration("limit", 90*time.Second, "when to give up")
	flag.IntVar(&goConnections, "go-connections", 0, "how many connections the Go one has at most (default: its driver's)")
	flag.BoolVar(&noCatchAll, "no-catch-all", false, "drop the mail that the sandbox does not let out")
	flag.Parse()
	if *server == "" {
		flag.Usage()
		os.Exit(2)
	}
	if err := waitForHour(context.Background()); err != nil {
		log.Fatal(err)
	}
	ctx, cancel := context.WithTimeout(context.Background(), *limit)
	defer cancel()
	if err := run(ctx, *server, *binary, *events, *jobs); err != nil {
		cancel()
		log.Fatal(err) //nolint:gocritic // cancel was called
	}
}

// payloadRows is the setting LOGRES_PAYLOAD_TABLE_WRITES of both.
var payloadRows bool

// A processor works on the database until the context ends.
type processor func(ctx context.Context, dsn string) error

func run(ctx context.Context, server, binary string, events, jobs int) error {
	admin, err := pgx.Connect(ctx, server)
	if err != nil {
		return err
	}
	defer func() { _ = admin.Close(context.WithoutCancel(ctx)) }()
	seed, err := makeDatabase(ctx, admin, server, "cmp_stream_seed", "template1")
	if err != nil {
		return err
	}
	if err := prepare(ctx, seed, events, jobs); err != nil {
		return fmt.Errorf("prepare: %w", err)
	}
	names := []string{"go", "blood", "killed"}
	processors := []processor{
		runGo,
		func(ctx context.Context, dsn string) error { return runBlood(ctx, dsn, binary) },
		func(ctx context.Context, dsn string) error { return runAndKill(ctx, dsn, binary) },
	}
	dsns := make([]string, len(names))
	for i, name := range names {
		if dsns[i], err = makeDatabase(ctx, admin, server, "cmp_stream_"+name, "cmp_stream_seed"); err != nil {
			return err
		}
	}
	errs := make([]error, len(names))
	var wg sync.WaitGroup
	for i, name := range names {
		wg.Go(func() {
			if err := workOff(ctx, name, dsns[i], processors[i]); err != nil {
				errs[i] = fmt.Errorf("%s: %w", name, err)
			}
		})
	}
	wg.Wait()
	if err := errors.Join(errs...); err != nil {
		return err
	}
	return compare(ctx, names, dsns)
}

func makeDatabase(ctx context.Context, admin *pgx.Conn, server, name, template string) (string, error) {
	if _, err := admin.Exec(ctx, "DROP DATABASE IF EXISTS "+name+" WITH (FORCE)"); err != nil {
		return "", err
	}
	if _, err := admin.Exec(ctx, "CREATE DATABASE "+name+" TEMPLATE "+template); err != nil {
		return "", err
	}
	u, err := url.Parse(server)
	if err != nil {
		return "", err
	}
	u.Path = "/" + name
	return u.String(), nil
}

func prepare(ctx context.Context, dsn string, events, jobs int) error {
	pool, err := pgxpool.New(ctx, dsn)
	if err != nil {
		return err
	}
	defer pool.Close()
	if err := migrate.Run(ctx, pool); err != nil {
		return err
	}
	// Everything is done in one session, so that every run has the same random numbers.
	conn, err := pool.Acquire(ctx)
	if err != nil {
		return err
	}
	defer conn.Release()
	for _, sql := range append(slices.Concat(seedSQL, partitionsSQL, usageSQL, mailSQL), fmt.Sprintf(eventsSQL, events), fmt.Sprintf(jobsSQL, jobs)) {
		if _, err := conn.Exec(ctx, sql); err != nil {
			return fmt.Errorf("%w\nin %s", err, sql)
		}
	}
	return nil
}

// workOff lets a processor work while the rows arrive, until nothing is left to do.
func workOff(ctx context.Context, name, dsn string, p processor) error {
	pool, err := pgxpool.New(ctx, dsn)
	if err != nil {
		return err
	}
	defer pool.Close()
	work, stop := context.WithCancel(ctx)
	defer stop()
	ended := make(chan error, 1)
	go func() { ended <- p(work, dsn) }()
	began := time.Now()
	for wave := range waves {
		if err := arrive(ctx, pool, wave); err != nil {
			return err
		}
		time.Sleep(600 * time.Millisecond)
	}
	if err := closeUsage(ctx, pool, ended); err != nil {
		return err
	}
	if err := waitForMail(ctx, name, pool, ended); err != nil {
		return fmt.Errorf("mail: %w", err)
	}
	if err := waitForNone(ctx, pool, ended, `SELECT (SELECT count(*) FROM msg_events WHERE projected_at IS NULL OR fanned_out_at IS NULL)
			+ (SELECT count(*) FROM msg_dispatch_jobs WHERE projected_at IS NULL OR updated_at <> projected_at)`); err != nil {
		return err
	}
	replaysFrom := time.Now()
	if err := requestReplays(ctx, pool); err != nil {
		return err
	}
	if err := waitForNone(ctx, pool, ended, `SELECT (SELECT count(*) FROM msg_subscription_replays WHERE status IN ('PENDING', 'RUNNING'))
			+ (SELECT count(*) FROM msg_dispatch_jobs WHERE projected_at IS NULL OR updated_at <> projected_at)`); err != nil {
		return err
	}
	// The pass over the partitions ends with what was seen long ago.
	if err := waitForNone(ctx, pool, ended, `SELECT (SELECT count(*) FROM msg_event_types_seen WHERE last_seen_on < '2021-01-01')
			+ (SELECT count(*) FROM msg_dispatch_job_values_seen WHERE last_seen_on < '2021-01-01')`); err != nil {
		return err
	}
	fmt.Printf("%-7s replays done after %.1fs\n", name, time.Since(replaysFrom).Seconds())
	fmt.Printf("%-7s everything done after %.1fs\n", name, time.Since(began).Seconds())
	stop()
	return <-ended
}

// goConnections is how many connections the Go one has; 0 is the default of its driver.
var goConnections int

func runGo(ctx context.Context, dsn string) error {
	config, err := pgxpool.ParseConfig(dsn)
	if err != nil {
		return err
	}
	if goConnections > 0 {
		config.MaxConns = int32(goConnections) //nolint:gosec // a small number, given by who runs this
	}
	pool, err := pgxpool.NewWithConfig(ctx, config)
	if err != nil {
		return err
	}
	defer pool.Close()
	keys := searchkey.NewCache(pool, nil)
	if err := keys.Reload(ctx); err != nil {
		return err
	}
	var wg sync.WaitGroup
	for _, p := range []*stream.Projector{
		stream.NewEventProjection(pool).UseSearchKeys(keys).Projector(stream.DefaultProjectorConfig()),
		stream.NewDispatchJobProjection(pool).UseSearchKeys(keys).Projector(stream.DefaultProjectorConfig()),
		stream.NewFanOut(pool).Projector(fanOutConfig()),
	} {
		wg.Go(func() { p.Run(ctx) })
	}
	wg.Go(func() { stream.NewReplayWorker(pool).Run(ctx) })
	partitions := stream.NewPartitionManager(pool)
	partitions.Config = partitionConfig
	wg.Go(func() { partitions.Run(ctx) })
	payloads, err := payloadstore.New(ctx, payloadstore.Config{TableWrites: payloadRows}, pool)
	if err != nil {
		return err
	}
	sink := platformsink.New().UsePayloads(payloads)
	closer := &usageops.Closer{
		Statements: usage.NewStatements(pool), Clients: client.NewRepository(pool),
		UoW: usecasepgx.New(pool, sink), Config: usageConfig,
	}
	wg.Go(func() { closer.Run(ctx) })
	wg.Go(func() { goMailSender(ctx, pool, sink).Run(ctx) })
	wg.Wait()
	return nil
}

// partitionConfig has no value that is a default, so that a setting which is not read is seen.
var partitionConfig = stream.PartitionManagerConfig{
	MonthsForward: 5, RetentionDays: 100, ScheduledJobRetentionDays: 45, UsageRetentionDays: 200, MailRetentionDays: 120, TraceRetentionDays: 60,
	TickInterval: 36 * time.Hour,
}

// usageConfig closes the months later than the default does on most days, and looks for them often.
var usageConfig = usage.Config{RetentionDays: partitionConfig.UsageRetentionDays, GraceDays: usage.MaxGraceDays, CloseInterval: time.Second}

func settings() []string {
	return append(append(partitionSettings(), bloodMailSettings()...),
		fmt.Sprintf("LOGRES_USAGE_STATEMENT_GRACE_DAYS=%d", usageConfig.GraceDays),
		fmt.Sprintf("LOGRES_USAGE_CLOSE_INTERVAL=%s", usageConfig.CloseInterval),
		fmt.Sprintf("LOGRES_PAYLOAD_TABLE_WRITES=%t", payloadRows))
}

func partitionSettings() []string {
	c := partitionConfig
	return []string{
		fmt.Sprintf("LOGRES_STREAM_PARTITION_MONTHS_FORWARD=%d", c.MonthsForward),
		fmt.Sprintf("LOGRES_STREAM_PARTITION_RETENTION_DAYS=%d", c.RetentionDays),
		fmt.Sprintf("LOGRES_STREAM_PARTITION_RETENTION_DAYS_SCHEDULED_JOBS=%d", c.ScheduledJobRetentionDays),
		fmt.Sprintf("LOGRES_STREAM_PARTITION_RETENTION_DAYS_TRACES=%d", c.TraceRetentionDays),
		fmt.Sprintf("LOGRES_USAGE_RETENTION_DAYS=%d", c.UsageRetentionDays),
		fmt.Sprintf("LOGRES_MAIL_RETENTION_DAYS=%d", c.MailRetentionDays),
		fmt.Sprintf("LOGRES_STREAM_PARTITION_TICK_HOURS=%d", int(c.TickInterval.Hours())),
	}
}

func fanOutConfig() stream.ProjectorConfig {
	c := stream.DefaultProjectorConfig()
	c.BatchSize = 200
	return c
}

func startBlood(ctx context.Context, dsn, binary string, logs *bytes.Buffer) (*exec.Cmd, error) {
	l, err := new(net.ListenConfig).Listen(ctx, "tcp", "127.0.0.1:0")
	if err != nil {
		return nil, err
	}
	port := l.Addr().(*net.TCPAddr).Port
	_ = l.Close()
	cmd := exec.CommandContext(context.WithoutCancel(ctx), binary) //nolint:gosec // the program to compare, given by who runs this
	cmd.Env = append(settings(), "LOGRES_DATABASE_URL="+dsn, fmt.Sprintf("LOGRES_METRICS_PORT=%d", port))
	cmd.Stderr = logs
	return cmd, cmd.Start()
}

// runBlood lets it work until the context ends, and then it must stop when it is told to, without having had an error.
func runBlood(ctx context.Context, dsn, binary string) error {
	var logs bytes.Buffer
	cmd, err := startBlood(ctx, dsn, binary, &logs)
	if err != nil {
		return err
	}
	exited := make(chan error, 1)
	go func() { exited <- cmd.Wait() }()
	select {
	case err := <-exited:
		return fmt.Errorf("it ended by itself: %w\n%s", err, logs.String())
	case <-ctx.Done():
	}
	_ = cmd.Process.Signal(syscall.SIGTERM)
	select {
	case err = <-exited:
	case <-time.After(10 * time.Second):
		_ = cmd.Process.Kill()
		err = errors.Join(errors.New("it did not stop"), <-exited)
	}
	bloodLetters.Write(logs.Bytes())
	refused, surges, others := 0, 0, false
	for line := range strings.Lines(logs.String()) {
		switch {
		case strings.Contains(line, "a statement could not be written") && strings.Contains(line, refusedClient):
			refused++
		case strings.Contains(line, "a mail type is paused, for far more"):
			surges++
		case strings.Contains(line, `"level":"warn"`), strings.Contains(line, `"level":"error"`):
			others = true
		}
	}
	if refused == 0 {
		return fmt.Errorf("it did not tell of the statement that was refused\n%s", logs.String())
	}
	if surges != surgesMade {
		return fmt.Errorf("it told %d times of a surge\n%s", surges, logs.String())
	}
	if err != nil || others {
		return fmt.Errorf("it did not go well: %w\n%s", err, logs.String())
	}
	return nil
}

func runAndKill(ctx context.Context, dsn, binary string) error {
	kills := 0
	for ctx.Err() == nil {
		var logs bytes.Buffer
		cmd, err := startBlood(ctx, dsn, binary, &logs)
		if err != nil {
			return err
		}
		select {
		case <-ctx.Done():
		case <-time.After(time.Duration(100+rand.IntN(600)) * time.Millisecond): //nolint:gosec // not a secret
			kills++
		}
		_ = cmd.Process.Kill()
		_ = cmd.Wait()
		if err := endLeases(context.WithoutCancel(ctx), dsn); err != nil {
			return err
		}
	}
	fmt.Printf("killed  %d times\n", kills)
	return nil
}

func compare(ctx context.Context, names, dsns []string) error {
	bad := 0
	for _, c := range append(slices.Concat(comparisons, usageComparisons, mailComparisons), mailTimes, comparison{"passes over partitions", passes, false}) {
		want, err := lines(ctx, dsns[0], c.sql)
		if err != nil {
			return fmt.Errorf("%s: %w", c.name, err)
		}
		if len(want) == 0 {
			bad++
			fmt.Printf("EMPTY %s\n", c.name)
		}
		for i := 1; i < len(dsns); i++ {
			if (c.sql == passes || c == mailTimes) && names[i] == "killed" {
				continue
			}
			got, err := lines(ctx, dsns[i], c.sql)
			if err != nil {
				return err
			}
			wanted := want
			if c.surged && names[i] == "killed" {
				wanted, got = withoutSurged(want), withoutSurged(got)
			}
			if tellDifference(names[i], c.name, wanted, got) {
				bad++
			}
		}
	}
	differs, err := compareLetters()
	if err != nil {
		return err
	}
	if differs {
		bad++
	}
	for _, f := range slices.Concat(faults, usageFaults, mailFaults) {
		for i, dsn := range dsns {
			found, err := lines(ctx, dsn, f.sql)
			if err != nil {
				return err
			}
			if len(found) > 0 {
				bad++
				fmt.Printf("FAULT %s: %s: %d times, first %s\n", names[i], f.name, len(found), found[0])
			}
		}
	}
	if bad > 0 {
		return errors.New("the stream processors did not do the same")
	}
	return nil
}

// tellDifference prints the first row that is not the same, and says whether there is one.
func tellDifference(name, what string, want, got []string) bool {
	if slices.Equal(want, got) {
		fmt.Printf("same  %-7s %-26s %d rows\n", name, what, len(got))
		return false
	}
	fmt.Printf("DIFF  %-7s %-26s go %d rows, blood %d rows\n", name, what, len(want), len(got))
	for k := range min(len(want), len(got)) {
		if want[k] != got[k] {
			fmt.Printf("      go    %s\n      blood %s\n", want[k], got[k])
			break
		}
	}
	return true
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
