package event

import (
	"bytes"
	"context"
	"encoding/json"
	"fmt"
	"log/slog"
	"math"
	"reflect"
	"strconv"
	"strings"
	"time"

	"github.com/jackc/pgx/v5"
	"github.com/prometheus/client_golang/prometheus"

	"github.com/logres-io/logres/internal/platform/shared/idtime"
	"github.com/logres-io/logres/internal/platform/shared/payloadstore"
)

// An event's id is the event (owner ruling 2026-12-19), as a dispatch job's
// is: storing an event under an id that is already stored is the same event,
// never a second row.
//
// msg_events is partitioned by created_at and its primary key is (id,
// created_at). StampCreatedAt sets created_at to the time of a TSID id when
// the partitions of every table the event is written to hold it, so an event
// sent again (an application's outbox resends a batch whose answer it never
// saw) has the same (id, created_at) as the row it already made, and the
// insert's ON CONFLICT DO NOTHING makes nothing. An id that is not a TSID, or
// whose time no partition holds, keeps the arrival time: a resend of it is a
// second event unless its deduplication id catches it.
//
// A repeat counts as the same event only when its type, client and data
// match the stored one's. Anything else under the same (id, created_at) (two
// producers minted the same TSID in the same millisecond, or one batch carried
// two events under one id) is created at its arrival time instead
// (PreparedIngest.CreateCollided), logged and counted, never dropped.

// createdAtTables are the partitioned tables an event's created_at must have a
// partition in: the event row, its payload row (written by the same statement
// under the event's created_at), the read projection and search keys the
// projector copies it into (internal/stream/events.go), and the dispatch jobs
// fan-out raises from it, which carry the event's created_at
// (internal/stream/fan_out.go), with their own read projection and search
// keys.
var createdAtTables = []string{
	"msg_events", "msg_payloads", "msg_events_read", "msg_event_search_keys",
	"msg_dispatch_jobs", "msg_dispatch_jobs_read", "msg_dispatch_job_search_keys",
}

// MetricsRegistry holds the event write path's counters; served on /metrics
// with the other registries (internal/server/http.go).
var MetricsRegistry = prometheus.NewRegistry()

// idTimeFallback counts events whose created_at is their arrival time although
// they could have had their id's: a sent-again copy of one of them is a second
// event (unless a deduplication id catches it). A steady not_tsid rate is a
// producer that does not send TSID ids.
var idTimeFallback = func() *prometheus.CounterVec {
	v := prometheus.NewCounterVec(prometheus.CounterOpts{
		Name: "fc_event_id_time_fallback_total",
		Help: "Events created with created_at = arrival time instead of their id's TSID time (so a resend is not deduplicated by id), by reason.",
	}, []string{"reason"})
	for _, r := range idtime.Reasons {
		v.WithLabelValues(r)
	}
	MetricsRegistry.MustRegister(v)
	return v
}()

// idCollisions counts inserts that met an existing event under their (id,
// created_at) that is not the same event (another type, client or data). The
// event is created at its arrival time instead, so it is never lost.
var idCollisions = func() prometheus.Counter {
	c := prometheus.NewCounter(prometheus.CounterOpts{
		Name: "fc_event_id_collision_total",
		Help: "Event inserts whose (id, created_at) was held by another event (type, client or data differ); the event was created at its arrival time instead.",
	})
	MetricsRegistry.MustRegister(c)
	return c
}()

// StampCreatedAt sets each event's created_at to the time of its id
// (idtime.Of), when the partitions of createdAtTables hold that time. Any
// other event keeps the created_at it has (event.New's arrival time; now when
// it has none): counted in fc_event_id_time_fallback_total and logged once a
// call. Call it on every ingest path before PrepareIngest, which stores a
// payload under the event's created_at, and before any transaction opens: it
// may read the catalog.
func (r *Repository) StampCreatedAt(ctx context.Context, events []Event) {
	if r == nil {
		return
	}
	now := time.Now().UTC()
	var fellBack map[string][]string // reason → ids
	fallBack := func(reason string, e *Event) {
		if fellBack == nil {
			fellBack = map[string][]string{}
		}
		fellBack[reason] = append(fellBack[reason], e.ID)
		if e.CreatedAt.IsZero() {
			e.CreatedAt = now
		}
	}
	for i := range events {
		e := &events[i]
		at, ok := idtime.Of(e.ID)
		if !ok {
			fallBack(idtime.FallbackNotTSID, e)
			continue
		}
		in, err := r.window.Covers(ctx, r.pool, at)
		switch {
		case err != nil:
			fallBack(idtime.FallbackPartitionsUnknown, e)
		case !in:
			fallBack(idtime.FallbackOutsidePartitions, e)
		default:
			e.CreatedAt = at
		}
	}
	for reason, ids := range fellBack {
		idTimeFallback.WithLabelValues(reason).Add(float64(len(ids)))
		sample := ids[:min(len(ids), 5)]
		slog.Warn("event created at its arrival time, not its id's time: a resend of it is not deduplicated by id",
			"reason", reason, "events", len(ids), "ids", sample)
	}
}

// CreateCollided makes sure no event of the batch was lost to an id
// collision, after Insert (and after the caller's transaction, when it gave
// one, has committed). An event that met an existing row on insert (outcome
// met: not inserted, and no stored event had its deduplication id) is the same
// event sent again when the row under its (id, created_at) has the same type,
// client and data, and nothing more is done; when no row is under its (id,
// created_at), it met (deduplication_id, created_at), the same deduplication
// id stored in the same millisecond, which is a value duplicate. Anything else
// is a collision: the event is created again at its arrival time, so it is
// never lost and keeps its id, logged as an error and counted in
// fc_event_id_collision_total. res is Insert's answer; the answer returned
// adds what this inserted, and an event whose copy the payload service
// refused is reported in Refused, so the caller answers it as a failure and
// the producer sends it again.
//
// It reads only when an insert met a row, so a batch without repeats costs
// nothing. Skipped with a write store (the rows are not in PostgreSQL).
func (p *PreparedIngest) CreateCollided(ctx context.Context, res IngestResult) (IngestResult, error) {
	if p == nil || p.store != nil || p.repo == nil || p.repo.pool == nil {
		return res, nil
	}
	var cands []int
	for i, o := range p.outcome {
		if o == outcomeMet {
			cands = append(cands, i)
		}
	}
	if len(cands) == 0 {
		return res, nil
	}
	ids, ats, ns := make([]string, len(cands)), make([]time.Time, len(cands)), make([]int32, len(cands))
	for k, i := range cands {
		ids[k], ats[k], ns[k] = p.events[i].ID, p.events[i].CreatedAt, int32(k)
	}
	rows, err := p.repo.pool.Query(ctx, `
		SELECT t.n, e.type, e.client_id, CASE WHEN e.payload_id IS NULL THEN e.data::text END,
		       e.payload_id, p.data, p.ref, p.size
		  FROM unnest($1::text[], $2::timestamptz[], $3::int[]) AS t(id, ca, n)
		  JOIN msg_events e ON e.id = t.id AND e.created_at = t.ca
		  LEFT JOIN msg_payloads p ON p.id = e.payload_id AND p.created_at = e.created_at`, ids, ats, ns)
	if err != nil {
		return res, fmt.Errorf("read the events an insert met: %w", err)
	}
	type existing struct {
		typ                 string
		client, legacy      *string
		payloadID, data, rf *string
		size                *int32
	}
	found := map[int32]existing{}
	var (
		n  int32
		ex existing
	)
	if _, err := pgx.ForEachRow(rows, []any{&n, &ex.typ, &ex.client, &ex.legacy, &ex.payloadID, &ex.data, &ex.rf, &ex.size}, func() error {
		found[n] = ex
		return nil
	}); err != nil {
		return res, fmt.Errorf("read the events an insert met: %w", err)
	}
	now := time.Now().UTC()
	var again []Event
	var againAt []int
	for k, i := range cands {
		e := &p.events[i]
		ex, ok := found[int32(k)]
		if !ok {
			// It met the unique (deduplication_id, created_at) index, which
			// is not scoped. A stored event of its own scope is the value
			// duplicate the check would have dropped; another scope's (or,
			// for a deduplication id that is not checked, any) is not, and
			// this event is created at its arrival time.
			dup, err := p.repo.scopedDuplicateAt(ctx, e)
			if err != nil {
				return res, err
			}
			if dup {
				continue
			}
			slog.Warn("event deduplication id met another scope's event at the same instant; this one is created at its arrival time instead",
				"id", e.ID, "created_at", e.CreatedAt, "type", e.Type)
			cp := *e
			cp.CreatedAt = now
			again, againAt = append(again, cp), append(againAt, i)
			continue
		}
		same := ex.typ == e.Type && deref(ex.client) == deref(e.ClientID)
		if same {
			stored, err := p.repo.storedData(ctx, e.ID, ex.legacy, ex.payloadID, ex.data, ex.rf, ex.size)
			if err != nil {
				return res, err
			}
			same = sameJSON(stored, eventData(e.Data))
		}
		if same {
			continue
		}
		idCollisions.Inc()
		slog.Error("event id already names another event; this one is created at its arrival time instead",
			"id", e.ID, "created_at", e.CreatedAt, "type", e.Type)
		cp := *e
		cp.CreatedAt = now
		again, againAt = append(again, cp), append(againAt, i)
	}
	if len(again) == 0 {
		return res, nil
	}
	p2, err := p.repo.PrepareIngest(ctx, again)
	if err != nil {
		return res, fmt.Errorf("create the events an id collision displaced: %w", err)
	}
	r2, err := p2.Insert(ctx, p.repo.pool)
	if err != nil {
		return res, fmt.Errorf("create the events an id collision displaced: %w", err)
	}
	res.Inserted += r2.Inserted
	for k, refused := range r2.Refused {
		if refused != nil {
			res.Refused[againAt[k]] = refused
		}
	}
	return res, nil
}

// scopedDuplicateAt reports whether an event of e's deduplication scope
// (DeduplicationKey) is stored with e's deduplication id at e's created_at:
// what the unique (deduplication_id, created_at) index met when it dropped e
// is then a duplicate e's own check would have dropped. False for an event
// whose deduplication id is not checked.
func (r *Repository) scopedDuplicateAt(ctx context.Context, e *Event) (bool, error) {
	k, checked := e.DeduplicationKey()
	if !checked {
		return false, nil
	}
	var dup bool
	err := r.pool.QueryRow(ctx, `SELECT EXISTS (SELECT 1 FROM msg_events
		  WHERE deduplication_id = $1 AND created_at = $2
		    AND COALESCE(client_id, '') = $3 AND split_part(type, ':', 1) = $4)`,
		k.ID, e.CreatedAt, k.ClientID, k.Application).Scan(&dup)
	if err != nil {
		return false, fmt.Errorf("read the event a deduplication id met: %w", err)
	}
	return dup, nil
}

// storedData is the data of a stored event: its legacy data column (JSONB, as
// text), or its msg_payloads row, resolved through the payload store when
// offloaded. Nil when it has none.
func (r *Repository) storedData(ctx context.Context, id string, legacy, payloadID, data, ref *string, size *int32) ([]byte, error) {
	st := payloadstore.FromJoin(payloadID, data, ref, size)
	if st == nil {
		if legacy == nil {
			return nil, nil
		}
		return []byte(*legacy), nil
	}
	if st.Data != nil {
		return []byte(*st.Data), nil
	}
	b, err := payloadstore.ResolveWith(ctx, r.payloads, *st)
	if err != nil {
		return nil, fmt.Errorf("event %s: read the data of the event an insert met: %w", id, err)
	}
	return b, nil
}

// sameJSON reports whether two event data documents are the same: the same
// bytes, or the same JSON value (the legacy shape stores data as JSONB, which
// reorders keys, drops whitespace and writes 1e3 as 1000). Numbers compare by
// their value, exactly.
func sameJSON(a, b []byte) bool {
	if bytes.Equal(a, b) {
		return true
	}
	va, okA := decodeJSON(a)
	vb, okB := decodeJSON(b)
	return okA && okB && reflect.DeepEqual(va, vb)
}

// plainNumbers replaces every number in v by its value written in one way.
func plainNumbers(v any) any {
	switch x := v.(type) {
	case json.Number:
		return plainNumber(x.String())
	case []any:
		for i := range x {
			x[i] = plainNumbers(x[i])
		}
	case map[string]any:
		for k := range x {
			x[k] = plainNumbers(x[k])
		}
	}
	return v
}

// number is a JSON number's value: digits × 10^exp, with no zero at either end
// of the digits. A type of its own, so that no string equals it. The exponent
// is never expanded: 1e999999999 is a few bytes to whoever sends it.
type number struct {
	negative bool
	digits   string
	exp      int64
}

func plainNumber(s string) any {
	mantissa, exponent, _ := strings.Cut(strings.ToLower(s), "e")
	var exp int64
	if exponent != "" {
		var err error
		if exp, err = strconv.ParseInt(exponent, 10, 64); err != nil || exp > math.MaxInt32 || exp < math.MinInt32 {
			return json.Number(s) // no table holds it: only its text can match
		}
	}
	mantissa, negative := strings.CutPrefix(mantissa, "-")
	whole, fraction, _ := strings.Cut(mantissa, ".")
	digits := strings.TrimLeft(whole+fraction, "0")
	if digits == "" {
		return number{} // -0 is 0
	}
	exp -= int64(len(fraction))
	trimmed := strings.TrimRight(digits, "0")
	return number{negative, trimmed, exp + int64(len(digits)-len(trimmed))}
}

func decodeJSON(b []byte) (any, bool) {
	d := json.NewDecoder(bytes.NewReader(b))
	d.UseNumber()
	var v any
	if err := d.Decode(&v); err != nil {
		return nil, false
	}
	return plainNumbers(v), true
}
