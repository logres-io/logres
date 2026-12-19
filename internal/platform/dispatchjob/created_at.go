package dispatchjob

import (
	"context"
	"fmt"
	"log/slog"
	"strings"
	"sync"
	"time"

	"github.com/jackc/pgx/v5/pgxpool"
	"github.com/prometheus/client_golang/prometheus"

	"github.com/logres-io/logres/internal/tsid"
)

// A dispatch job's id names it (owner ruling 2026-12-19): creating a job with
// an id that already exists is the same job, never a second row.
//
// msg_dispatch_jobs is partitioned by created_at and its primary key is (id,
// created_at), so an id alone cannot be unique there. A job id is a TSID,
// though, and a TSID carries the millisecond it was minted. When created_at is
// that millisecond rather than the arrival time, a job sent again (an
// application's outbox resends a batch whose answer it never saw) has the
// same (id, created_at) as the job it already made, and the create's ON
// CONFLICT (id, created_at) DO NOTHING (Lifecycle.insertPending) makes
// nothing: no job row, no payload row, no idempotency key row.
//
// StampCreatedAt is the step that sets created_at from the id. It falls back
// to the arrival time, as before, for an id that is not a TSID (an older SDK's
// own ids) and for a TSID whose time no partition holds (older than the oldest
// kept partition, or past the newest premade one; inserting there would fail
// the whole batch). Only a job created on that fallback is not deduplicated
// by its id when it is sent again.

// createdAtWindowTTL is how long the partition bounds StampCreatedAt checks
// against are reused before they are read again. The partition manager adds
// and drops whole months, so a minute-old view is only wrong at a month's
// edge, and there only for a job about as old as the retention.
const createdAtWindowTTL = time.Minute

// createdAtTables are the partitioned tables a job's created_at must have a
// partition in: the job row itself, its payload row (written by the same
// statement under the job's created_at), and the read projection and search
// keys the projector later copies it into (internal/stream/dispatch_jobs.go),
// which would otherwise stop on the row.
var createdAtTables = []string{"msg_dispatch_jobs", "msg_payloads", "msg_dispatch_jobs_read", "msg_dispatch_job_search_keys"}

// Reasons a job's created_at fell back to its arrival time, the label of
// fc_dispatch_job_id_time_fallback_total.
const (
	FallbackNotTSID           = "not_tsid"
	FallbackOutsidePartitions = "outside_partitions"
	FallbackPartitionsUnknown = "partitions_unknown"
)

// idTimeFallback counts jobs whose created_at is their arrival time although
// they could have had their id's: a sent-again copy of one of them is a second
// job. A steady not_tsid rate is a producer that does not send TSID ids.
var idTimeFallback = func() *prometheus.CounterVec {
	v := prometheus.NewCounterVec(prometheus.CounterOpts{
		Name: "fc_dispatch_job_id_time_fallback_total",
		Help: "Dispatch jobs created with created_at = arrival time instead of their id's TSID time (so a resend is not deduplicated by id), by reason.",
	}, []string{"reason"})
	for _, r := range []string{FallbackNotTSID, FallbackOutsidePartitions, FallbackPartitionsUnknown} {
		v.WithLabelValues(r)
	}
	MetricsRegistry.MustRegister(v)
	return v
}()

// idCollisions counts creates that met an existing job under their (id,
// created_at) that is not the same job (another code, client or payload): two
// producers minted the same TSID in the same millisecond, or one batch carried
// two jobs under one id. The item is created at its arrival time instead
// (Repository.createCollided), so it is never lost.
var idCollisions = func() prometheus.Counter {
	c := prometheus.NewCounter(prometheus.CounterOpts{
		Name: "fc_dispatch_job_id_collision_total",
		Help: "Dispatch job creates whose (id, created_at) was held by another job (code, client or payload differ); the item was created at its arrival time instead.",
	})
	MetricsRegistry.MustRegister(c)
	return c
}()

// IDTime is the time a TSID job id was minted: the top 42 bits of the TSID are
// Unix-epoch milliseconds. A typed id ({prefix}_{13 characters}) is read by
// its last 13 characters. ok is false for an id that is not a TSID: not 13
// Crockford base-32 characters, or a first character above F (a 64-bit TSID
// never has one).
func IDTime(id string) (time.Time, bool) {
	raw := id
	if _, after, ok := strings.CutLast(id, "_"); ok {
		raw = after
	}
	if len(raw) != 13 || !strings.ContainsRune("0123456789ABCDEFabcdef", rune(raw[0])) {
		return time.Time{}, false
	}
	v, ok := tsid.ToLong(raw)
	if !ok {
		return time.Time{}, false
	}
	return time.UnixMilli(int64(uint64(v) >> 22)).UTC(), true
}

// StampCreatedAt sets the created_at of each job that has none to the time of
// its id (IDTime), when the partitions of createdAtTables hold that time. Any
// other job is left without one, so it is created at its arrival time as
// before: counted in fc_dispatch_job_id_time_fallback_total and logged once a
// call. Call it before PreparePayloads, which stores a payload under the
// job's created_at, and before any transaction opens: it may read the
// catalog.
func (r *Repository) StampCreatedAt(ctx context.Context, jobs []DispatchJob) {
	if r == nil {
		return
	}
	var fellBack map[string][]string // reason → ids
	fallBack := func(reason, id string) {
		if fellBack == nil {
			fellBack = map[string][]string{}
		}
		fellBack[reason] = append(fellBack[reason], id)
	}
	for i := range jobs {
		j := &jobs[i]
		if !j.CreatedAt.IsZero() {
			continue
		}
		at, ok := IDTime(j.ID)
		if !ok {
			fallBack(FallbackNotTSID, j.ID)
			continue
		}
		in, err := r.window.covers(ctx, r.pool, at)
		switch {
		case err != nil:
			fallBack(FallbackPartitionsUnknown, j.ID)
		case !in:
			fallBack(FallbackOutsidePartitions, j.ID)
		default:
			j.CreatedAt = at
		}
	}
	for reason, ids := range fellBack {
		idTimeFallback.WithLabelValues(reason).Add(float64(len(ids)))
		sample := ids[:min(len(ids), 5)]
		slog.Warn("dispatch job created at its arrival time, not its id's time: a resend of it is not deduplicated by id",
			"reason", reason, "jobs", len(ids), "ids", sample)
	}
}

// createdAtWindow caches the partition bounds of createdAtTables.
type createdAtWindow struct {
	mu     sync.Mutex
	loaded time.Time
	// ranges holds, for each table of createdAtTables that is partitioned, the
	// ranges of its partitions. A table that is not partitioned, or absent, has
	// no entry and limits nothing.
	ranges map[string][]timeRange
	// failed is the time the last load failed; a failure is retried after
	// createdAtWindowTTL, not on every job.
	failed time.Time
	err    error
}

// timeRange is one partition's [lo, hi). Nil is unbounded (MINVALUE,
// MAXVALUE, or both for a DEFAULT partition).
type timeRange struct{ lo, hi *time.Time }

func (rg timeRange) holds(t time.Time) bool {
	return (rg.lo == nil || !t.Before(*rg.lo)) && (rg.hi == nil || t.Before(*rg.hi))
}

// covers reports whether every partitioned table of createdAtTables has a
// partition holding t. A nil window, or a repository without a pool, knows no
// partitions: it answers an error, so the job falls back to its arrival time.
func (w *createdAtWindow) covers(ctx context.Context, pool *pgxpool.Pool, t time.Time) (bool, error) {
	if w == nil || pool == nil {
		return false, fmt.Errorf("dispatch job partitions unknown: no database")
	}
	w.mu.Lock()
	defer w.mu.Unlock()
	now := time.Now()
	if w.ranges == nil || now.Sub(w.loaded) > createdAtWindowTTL {
		if w.err != nil && now.Sub(w.failed) <= createdAtWindowTTL {
			return false, w.err
		}
		ranges, err := loadPartitionRanges(ctx, pool)
		if err != nil {
			w.failed, w.err = now, err
			slog.Warn("dispatch job partitions could not be read; jobs are created at their arrival time", "err", err)
			return false, err
		}
		w.ranges, w.loaded, w.err = ranges, now, nil
	}
	return w.holds(t), nil
}

// holds reports whether every table of the loaded ranges has a partition
// holding t.
func (w *createdAtWindow) holds(t time.Time) bool {
	for _, rs := range w.ranges {
		held := false
		for _, rg := range rs {
			if rg.holds(t) {
				held = true
				break
			}
		}
		if !held {
			return false
		}
	}
	return true
}

// partitionRangesSQL lists the partitions of the named tables in the current
// schema with their bounds. Postgres renders a range partition's bound as
// FOR VALUES FROM ('…') TO ('…') (MINVALUE / MAXVALUE unquoted) and a default
// partition's as DEFAULT; the quoted literals are cast back by Postgres itself,
// so the session's time zone never matters. A table that is not partitioned
// comes back once, with partitioned false.
const partitionRangesSQL = `
SELECT c.relname, c.relkind = 'p', b.bound = 'DEFAULT',
       substring(b.bound from 'FROM \(''([^'']*)''\)')::timestamptz,
       substring(b.bound from 'TO \(''([^'']*)''\)')::timestamptz
  FROM pg_class c
  LEFT JOIN pg_inherits i ON i.inhparent = c.oid AND c.relkind = 'p'
  LEFT JOIN LATERAL (SELECT pg_get_expr(ch.relpartbound, ch.oid) AS bound
                       FROM pg_class ch WHERE ch.oid = i.inhrelid) b ON TRUE
 WHERE c.relname = ANY($1) AND c.relnamespace = current_schema()::regnamespace`

func loadPartitionRanges(ctx context.Context, pool *pgxpool.Pool) (map[string][]timeRange, error) {
	rows, err := pool.Query(ctx, partitionRangesSQL, createdAtTables)
	if err != nil {
		return nil, fmt.Errorf("read partition bounds: %w", err)
	}
	defer rows.Close()
	ranges := map[string][]timeRange{}
	for rows.Next() {
		var (
			name        string
			partitioned bool
			isDefault   *bool
			lo, hi      *time.Time
		)
		if err := rows.Scan(&name, &partitioned, &isDefault, &lo, &hi); err != nil {
			return nil, fmt.Errorf("read partition bounds: %w", err)
		}
		if !partitioned {
			continue
		}
		rs := ranges[name]
		switch {
		case isDefault == nil: // a partitioned table with no partition yet
		case *isDefault:
			rs = append(rs, timeRange{})
		default:
			rs = append(rs, timeRange{lo: lo, hi: hi})
		}
		ranges[name] = rs
	}
	if err := rows.Err(); err != nil {
		return nil, fmt.Errorf("read partition bounds: %w", err)
	}
	return ranges, nil
}
