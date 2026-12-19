// Package idtime reads the time a TSID id was minted and says whether the
// partitions of a set of tables hold it.
//
// Dispatch jobs and events are identified by their id (owner rulings
// 2026-12-19). Their tables are partitioned by created_at and their primary
// key is (id, created_at), so an id alone cannot be unique there. A TSID
// carries the millisecond it was minted, though: when created_at is that
// millisecond rather than the arrival time, a row sent again has the same (id,
// created_at) as the row it already made, and the insert's ON CONFLICT makes
// nothing. Of reads that millisecond; a Window says whether every table the
// row is written to has a partition for it (an insert into no partition would
// fail the whole batch, so a time outside them falls back to the arrival
// time).
package idtime

import (
	"context"
	"fmt"
	"log/slog"
	"strings"
	"sync"
	"time"

	"github.com/jackc/pgx/v5/pgxpool"

	"github.com/logres-io/logres/internal/tsid"
)

// Of is the time a TSID id was minted: the top 42 bits of the TSID are
// Unix-epoch milliseconds. A typed id ({prefix}_{13 characters}) is read by
// its last 13 characters. ok is false for an id that is not a TSID: not 13
// Crockford base-32 characters, or a first character above F (a 64-bit TSID
// never has one).
func Of(id string) (time.Time, bool) {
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

// Reasons a row's created_at fell back to its arrival time, the label of the
// fallback counters of dispatch jobs and events.
const (
	FallbackNotTSID           = "not_tsid"
	FallbackOutsidePartitions = "outside_partitions"
	FallbackPartitionsUnknown = "partitions_unknown"
)

// Reasons lists every fallback reason, for counters that pre-create a series
// per reason.
var Reasons = []string{FallbackNotTSID, FallbackOutsidePartitions, FallbackPartitionsUnknown}

// windowTTL is how long the partition bounds a Window checks against are
// reused before they are read again. The partition manager adds and drops
// whole periods, so a minute-old view is only wrong at a period's edge, and
// there only for a row about as old as the retention.
const windowTTL = time.Minute

// Window caches the partition bounds of a set of partitioned tables. Safe for
// concurrent use. The zero value knows no tables; use NewWindow.
type Window struct {
	tables []string

	mu     sync.Mutex
	loaded time.Time
	// ranges holds, for each of tables that is partitioned, the ranges of its
	// partitions. A table that is not partitioned, or absent, has no entry and
	// limits nothing.
	ranges map[string][]timeRange
	// failed is the time the last load failed; a failure is retried after
	// windowTTL, not on every row.
	failed time.Time
	err    error
}

// NewWindow is a Window over the named tables: every one of them that is
// partitioned must have a partition holding a time for Covers to answer true.
func NewWindow(tables ...string) *Window {
	return &Window{tables: append([]string(nil), tables...)}
}

// timeRange is one partition's [lo, hi). Nil is unbounded (MINVALUE,
// MAXVALUE, or both for a DEFAULT partition).
type timeRange struct{ lo, hi *time.Time }

func (rg timeRange) holds(t time.Time) bool {
	return (rg.lo == nil || !t.Before(*rg.lo)) && (rg.hi == nil || t.Before(*rg.hi))
}

// Covers reports whether every partitioned table of the window has a
// partition holding t. A nil window, or no pool, knows no partitions: it
// answers an error, so the row falls back to its arrival time.
func (w *Window) Covers(ctx context.Context, pool *pgxpool.Pool, t time.Time) (bool, error) {
	if w == nil || pool == nil {
		return false, fmt.Errorf("partitions unknown: no database")
	}
	w.mu.Lock()
	defer w.mu.Unlock()
	now := time.Now()
	if w.ranges == nil || now.Sub(w.loaded) > windowTTL {
		if w.err != nil && now.Sub(w.failed) <= windowTTL {
			return false, w.err
		}
		ranges, err := loadPartitionRanges(ctx, pool, w.tables)
		if err != nil {
			w.failed, w.err = now, err
			slog.Warn("partitions could not be read; rows are created at their arrival time", "tables", w.tables, "err", err)
			return false, err
		}
		w.ranges, w.loaded, w.err = ranges, now, nil
	}
	return w.holds(t), nil
}

// holds reports whether every table of the loaded ranges has a partition
// holding t.
func (w *Window) holds(t time.Time) bool {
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

func loadPartitionRanges(ctx context.Context, pool *pgxpool.Pool, tables []string) (map[string][]timeRange, error) {
	rows, err := pool.Query(ctx, partitionRangesSQL, tables)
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
