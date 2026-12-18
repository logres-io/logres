package postgres

import (
	"context"
	"errors"
	"fmt"
	"log/slog"
	"slices"
	"strings"
	"sync"
	"time"

	"github.com/logres-io/logres/internal/outbox"
)

// The claim takes the oldest pending rows first ([outbox.ClaimOrderAge]) when outbox_messages has
// an index that serves it, and keeps the message-group order ([outbox.ClaimOrderGroup]) when it
// has none: without the index the oldest-first claim would read and sort every pending row on
// each claim. The repository looks in the catalog when it first claims (or when asked,
// [Repository.DetectClaimOrder]) and again every few minutes, so an index built while the poller
// runs is picked up without a restart.

const (
	// DefaultOrderRecheck is how often the repository looks again for the age index.
	DefaultOrderRecheck = 5 * time.Minute
	// orderRetry is how soon a failed look is tried again.
	orderRetry = 30 * time.Second
)

// orderState is the claim order decided last, and when to look again.
type orderState struct {
	mu      sync.Mutex
	order   outbox.ClaimOrder // "" until the first look
	next    time.Time
	invalid []string // matching indexes last seen INVALID or not ready
}

// AgeIndexes is what the catalog holds of the indexes that serve the oldest-first claim.
type AgeIndexes struct {
	// Usable names the valid, ready indexes (empty: none).
	Usable []string
	// Invalid names the matching indexes still being built CONCURRENTLY, or left INVALID by a
	// build that failed or was cancelled.
	Invalid []string
}

// ageIndexesSQL finds, on the table outbox_messages resolves to, the btree indexes that serve
// WHERE status = 0 ORDER BY created_at, id: plain columns in ascending order (default operator
// class, id in its column's collation), keyed (created_at, id) with the predicate status = 0, or
// keyed (status, created_at, id) with that predicate or none. The definition decides, not the
// name. A built index is valid, ready and live; an index under CREATE INDEX CONCURRENTLY, or one
// an interrupted build left behind, is not valid.
const ageIndexesSQL = `
WITH t AS (SELECT to_regclass('outbox_messages') AS rel),
cols AS (
  SELECT max(a.attnum) FILTER (WHERE a.attname = 'status')     AS st,
         max(a.attnum) FILTER (WHERE a.attname = 'created_at') AS ca,
         max(a.attnum) FILTER (WHERE a.attname = 'id')         AS id,
         max(a.attcollation) FILTER (WHERE a.attname = 'id')   AS id_coll
    FROM t JOIN pg_attribute a ON a.attrelid = t.rel AND a.attnum > 0 AND NOT a.attisdropped
)
SELECT c.relname::text, (i.indisvalid AND i.indisready AND i.indislive) AS usable
  FROM t
  JOIN pg_index i ON i.indrelid = t.rel
  JOIN pg_class c ON c.oid = i.indexrelid
  JOIN pg_am am ON am.oid = c.relam AND am.amname = 'btree'
  CROSS JOIN cols
 WHERE i.indexprs IS NULL
   AND (   (i.indnkeyatts = 2 AND i.indpred IS NOT NULL
            AND i.indkey[0] = cols.ca AND i.indkey[1] = cols.id AND i.indcollation[1] = cols.id_coll)
        OR (i.indnkeyatts = 3
            AND i.indkey[0] = cols.st AND i.indkey[1] = cols.ca AND i.indkey[2] = cols.id
            AND i.indcollation[2] = cols.id_coll))
   AND (i.indpred IS NULL
        OR regexp_replace(pg_get_expr(i.indpred, i.indrelid), '[()]|::smallint', '', 'g') = 'status = 0')
   AND NOT EXISTS (SELECT 1 FROM unnest(i.indoption::int2[]) o WHERE o <> 0)
   AND NOT EXISTS (SELECT 1 FROM unnest(i.indclass::oid[]) oc JOIN pg_opclass op ON op.oid = oc
                    WHERE NOT op.opcdefault)
 ORDER BY c.relname`

// FindAgeIndexes reads the catalog for the indexes that serve the oldest-first claim. It runs no
// DDL and does not decide the claim order.
func (r *Repository) FindAgeIndexes(ctx context.Context) (AgeIndexes, error) {
	rows, err := r.pool.Query(ctx, ageIndexesSQL)
	if err != nil {
		return AgeIndexes{}, err
	}
	defer rows.Close()
	var out AgeIndexes
	for rows.Next() {
		var name string
		var usable bool
		if err := rows.Scan(&name, &usable); err != nil {
			return AgeIndexes{}, err
		}
		if usable {
			out.Usable = append(out.Usable, name)
		} else {
			out.Invalid = append(out.Invalid, name)
		}
	}
	return out, rows.Err()
}

// ClaimOrder implements [outbox.ClaimOrderer]: the order of the next claim, "" before the first
// look.
func (r *Repository) ClaimOrder() outbox.ClaimOrder {
	r.ord.mu.Lock()
	defer r.ord.mu.Unlock()
	return r.ord.order
}

// DetectClaimOrder looks in the catalog now and sets the claim order: oldest first when an index
// serves it, else the message-group order. It logs when the order is first decided (a warning
// naming the missing index and how to build it) and when it changes. On an error the order stays
// as it was (the message-group order if it was never decided) and the next claim looks again
// soon.
func (r *Repository) DetectClaimOrder(ctx context.Context) (outbox.ClaimOrder, error) {
	r.ord.mu.Lock()
	defer r.ord.mu.Unlock()
	return r.detectLocked(ctx, time.Now())
}

// claimOrder is the order for a claim now: the one decided, looked at again when it is due.
func (r *Repository) claimOrder(ctx context.Context) outbox.ClaimOrder {
	r.ord.mu.Lock()
	defer r.ord.mu.Unlock()
	now := time.Now()
	if r.ord.order != "" && now.Before(r.ord.next) {
		return r.ord.order
	}
	order, err := r.detectLocked(ctx, now)
	if err != nil {
		slog.Warn("outbox could not look for the oldest-first claim index; keeping the claim order",
			"order", order, "err", err)
	}
	return order
}

func (r *Repository) detectLocked(ctx context.Context, now time.Time) (outbox.ClaimOrder, error) {
	prev := r.ord.order
	found, err := r.FindAgeIndexes(ctx)
	if err != nil {
		if prev == "" {
			r.ord.order = outbox.ClaimOrderGroup
		}
		r.ord.next = now.Add(min(orderRetry, r.recheck()))
		return r.ord.order, err
	}
	r.ord.next = now.Add(r.recheck())
	order := outbox.ClaimOrderGroup
	if len(found.Usable) > 0 {
		order = outbox.ClaimOrderAge
	}
	r.ord.order = order
	invalidChanged := !slices.Equal(r.ord.invalid, found.Invalid)
	r.ord.invalid = found.Invalid
	switch {
	case order == outbox.ClaimOrderAge && prev != outbox.ClaimOrderAge:
		slog.Info("outbox claims the oldest pending rows first", "index", strings.Join(found.Usable, ","))
	case order == outbox.ClaimOrderGroup && (prev != outbox.ClaimOrderGroup || invalidChanged):
		args := []any{
			"missing", outbox.PendingAgeIndex + " ON outbox_messages (created_at, id) WHERE status = 0",
			"fix", outbox.CreateIndexCommand + " (or run: " + oneLine(outbox.CreatePendingAgeIndexPostgres) + ")",
		}
		if len(found.Invalid) > 0 {
			args = append(args, "invalid", strings.Join(found.Invalid, ","),
				"invalid_fix", "a build still running, or one that failed or was cancelled: once no build runs, "+
					"DROP INDEX CONCURRENTLY "+strings.Join(found.Invalid, ", ")+" and build it again")
		}
		if prev == outbox.ClaimOrderAge {
			slog.Warn("outbox_messages lost its oldest-first claim index; claims take message groups in name order again", args...)
		} else if prev == "" || len(found.Invalid) > 0 {
			slog.Warn("outbox_messages has no index for the oldest-first claim; under a backlog, message groups are "+
				"served in name order and ungrouped rows wait behind grouped ones", args...)
		}
	}
	return order, nil
}

func (r *Repository) recheck() time.Duration {
	if r.orderRecheck > 0 {
		return r.orderRecheck
	}
	return DefaultOrderRecheck
}

// SetOrderRecheck sets how often the repository looks again for the age index (default
// [DefaultOrderRecheck]; zero or less restores it). Call it before the first claim.
func (r *Repository) SetOrderRecheck(d time.Duration) { r.orderRecheck = d }

// CreateIndexResult is what [Repository.CreatePendingAgeIndex] did.
type CreateIndexResult struct {
	// Created is true when this call built the index; false when one was there already.
	Created bool
	// Index names the usable index that serves the oldest-first claim now.
	Index string
}

// ErrInvalidAgeIndex reports an index that matches the oldest-first claim but is not valid: an
// earlier CREATE INDEX CONCURRENTLY failed or was cancelled (or is still running). It is not
// dropped here: the operator drops it and runs the build again.
var ErrInvalidAgeIndex = errors.New("invalid oldest-first claim index")

// CreatePendingAgeIndex adds [outbox.PendingAgeIndex] to an existing outbox_messages with CREATE
// INDEX CONCURRENTLY (writes go on during the build; it waits for the transactions writing to the
// table when it starts). It does nothing when an index serving the oldest-first claim is there
// already (by definition, whatever its name), and refuses, with [ErrInvalidAgeIndex], when a
// matching index is INVALID: drop it (DROP INDEX CONCURRENTLY) and run it again. Idempotent.
func (r *Repository) CreatePendingAgeIndex(ctx context.Context) (CreateIndexResult, error) {
	var exists bool
	if err := r.pool.QueryRow(ctx, `SELECT to_regclass('outbox_messages') IS NOT NULL`).Scan(&exists); err != nil {
		return CreateIndexResult{}, err
	}
	if !exists {
		return CreateIndexResult{}, errors.New("outbox_messages does not exist (create it first: logres outbox create-table)")
	}
	found, err := r.FindAgeIndexes(ctx)
	if err != nil {
		return CreateIndexResult{}, fmt.Errorf("read the indexes of outbox_messages: %w", err)
	}
	if len(found.Usable) > 0 {
		return CreateIndexResult{Index: found.Usable[0]}, nil
	}
	if len(found.Invalid) > 0 {
		return CreateIndexResult{}, invalidIndexError(found.Invalid)
	}
	// IF NOT EXISTS passes over an index of this name whatever its definition: say so rather
	// than report success.
	var other bool
	if err := r.pool.QueryRow(ctx, `
SELECT EXISTS (SELECT 1 FROM pg_index i JOIN pg_class c ON c.oid = i.indexrelid
                WHERE i.indrelid = to_regclass('outbox_messages') AND c.relname = $1)`,
		outbox.PendingAgeIndex).Scan(&other); err != nil {
		return CreateIndexResult{}, err
	}
	if other {
		return CreateIndexResult{}, fmt.Errorf("outbox_messages has an index named %s that is not (created_at, id) WHERE status = 0: drop or rename it and run this again",
			outbox.PendingAgeIndex)
	}
	if _, err := r.pool.Exec(ctx, outbox.CreatePendingAgeIndexPostgres); err != nil {
		return CreateIndexResult{}, fmt.Errorf("%s (a failed or cancelled build leaves an INVALID index %s: DROP INDEX CONCURRENTLY %s, then run it again): %w",
			"CREATE INDEX CONCURRENTLY failed", outbox.PendingAgeIndex, outbox.PendingAgeIndex, err)
	}
	found, err = r.FindAgeIndexes(ctx)
	if err != nil {
		return CreateIndexResult{}, err
	}
	if len(found.Usable) == 0 {
		if len(found.Invalid) > 0 {
			return CreateIndexResult{}, invalidIndexError(found.Invalid)
		}
		return CreateIndexResult{}, errors.New("the index was built but does not serve the oldest-first claim")
	}
	return CreateIndexResult{Created: true, Index: found.Usable[0]}, nil
}

func invalidIndexError(names []string) error {
	return fmt.Errorf("%w: %s on outbox_messages is not valid; an earlier CREATE INDEX CONCURRENTLY failed or was cancelled, or is still running. "+
		"Once no build runs, drop it (DROP INDEX CONCURRENTLY %s;) and run this again",
		ErrInvalidAgeIndex, strings.Join(names, ", "), strings.Join(names, "; DROP INDEX CONCURRENTLY "))
}

func oneLine(s string) string { return strings.Join(strings.Fields(s), " ") }
