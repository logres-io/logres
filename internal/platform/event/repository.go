package event

import (
	"context"
	"encoding/json"
	"errors"
	"fmt"
	"hash/fnv"
	"log/slog"
	"slices"
	"strings"
	"time"

	"github.com/jackc/pgx/v5"
	"github.com/jackc/pgx/v5/pgxpool"

	"github.com/logres-io/logres/internal/platform/searchkey"
	"github.com/logres-io/logres/internal/platform/shared/idtime"
	"github.com/logres-io/logres/internal/platform/shared/payloadstore"
	"github.com/logres-io/logres/internal/platform/shared/repocommon"
)

// WriteStore is the optional pluggable write-side backend (FC_MSG_STORE !=
// postgres) wired at startup via UseWriteStore. When nil, Repository uses
// PostgreSQL msg_events directly.
type WriteStore interface {
	Ingest(ctx context.Context, events []Event) (IngestResult, error)
	FindRawByID(ctx context.Context, id string) (*Event, error)
	FindByDeduplicationID(ctx context.Context, key DeduplicationKey) (*Event, error)
	IDsByDeduplicationID(ctx context.Context, keys []DeduplicationKey) (map[DeduplicationKey]string, error)
}

// Repository owns the msg_events (write) + msg_events_read (read)
// tables. Writes happen via the UoW sink (platformsink.Sink); this
// repository exposes batch-ingest (from consumer apps via SDK outbox)
// and the read API.
type Repository struct {
	pool *pgxpool.Pool
	// payloads resolves the data of an event of the new shape whose payload
	// was offloaded, for the reads of one event. nil: such data is
	// unavailable (payloadstore.ErrStoreNotConfigured); every other event
	// reads as without it.
	payloads *payloadstore.Service
	// store, when non-nil, handles write-side event ingestion and raw/dedup
	// lookups (FC_MSG_STORE != postgres). Read-table queries still hit PG.
	store WriteStore
	// window caches the partition bounds StampCreatedAt checks an event id's
	// time against (created_at.go).
	window *idtime.Window
	// dedupWindow is how far back a deduplication id is checked
	// (UseDeduplicationWindow); zero: DefaultDeduplicationWindow.
	dedupWindow time.Duration
}

// NewRepository wires a repo.
func NewRepository(pool *pgxpool.Pool) *Repository {
	return &Repository{pool: pool, window: idtime.NewWindow(createdAtTables...)}
}

// UseWriteStore attaches a pluggable write-side EventStore. Called once at
// startup before serving traffic; nil leaves PostgreSQL as the write backend.
func (r *Repository) UseWriteStore(s WriteStore) *Repository {
	r.store = s
	return r
}

// UsePayloads gives the repository the payload service the reads of one event
// resolve offloaded data through (docs/payload-offload-design.md). Called once
// at startup, before the repository serves anything; returns r.
func (r *Repository) UsePayloads(s *payloadstore.Service) *Repository {
	r.payloads = s
	return r
}

// Payloads is the repository's payload service: what decides the largest
// payload accepted and the request caps derived from it
// (payloadstore.Service.MaxPayloadBytes). Nil for a nil repository or one
// given none, which the service's methods answer with the defaults.
func (r *Repository) Payloads() *payloadstore.Service {
	if r == nil {
		return nil
	}
	return r.payloads
}

// The shape of the event reads (docs/payload-offload-design.md, section 10,
// step 1). An event row of the legacy shape (payload_id NULL) has its data in
// its own data column; one of the new shape has it in the msg_payloads row its
// payload_id names, under the event's own created_at. Every read selects its
// rows first, in a subquery with its own filters, order and limit, and only
// then joins each row to its payload row by primary key (withPayload), so the
// join cannot change how the rows are found and costs one primary-key probe
// per row returned. A list never calls the payload store: data held in the
// database comes back as stored, offloaded data is left out (DataOffloaded).
// A read of one event resolves it (resolveData).
const (
	// readCols are msg_events_read's columns, in scanRow's order.
	readCols = `id, spec_version, type, source, subject, time, data,
		deduplication_id, client_id, message_group, correlation_id,
		causation_id, created_at, application, subdomain, aggregate,
		projected_at, payload_id`
	// readColsWithoutData are readCols and withPayload's three columns for a
	// list that shows no data (FilterParams.WithoutData): the data column and
	// the payload reference are not read, and no payload row is joined.
	readColsWithoutData = `id, spec_version, type, source, subject, time, NULL::text,
		deduplication_id, client_id, message_group, correlation_id,
		causation_id, created_at, application, subdomain, aggregate,
		projected_at, NULL::text, NULL::text, NULL::text, NULL::int4`
	// rawCols are msg_events' columns, in scanRawRow's order.
	rawCols = `id, spec_version, type, source, subject, time, data,
		deduplication_id, client_id, message_group, correlation_id,
		causation_id, context_data, created_at, payload_id`
	// payloadJoin joins the rows of the subquery (alias e) to their payload
	// rows. LATERAL keeps it a probe per row whatever the planner thinks of
	// the tables' sizes; a legacy row skips it.
	payloadJoin = `
		  LEFT JOIN LATERAL (SELECT p.data, p.ref, p.size FROM msg_payloads p
		                      WHERE e.payload_id IS NOT NULL AND p.id = e.payload_id AND p.created_at = e.created_at) p ON TRUE`
)

// withPayload wraps inner, a SELECT of readCols or rawCols, so each of its rows
// is followed by its payload row's data, ref and size; order is the outer
// ORDER BY (the inner one's, on alias e), or "".
func withPayload(inner, order string) string {
	return `SELECT e.*, p.data, p.ref, p.size FROM (` + inner + `) e` + payloadJoin + order
}

// setData fills the event's data from what a read selected: the legacy data
// column, or the joined payload row of an event of the new shape (whose data
// column is not used). Data held in the payload row is the producer's bytes.
func (e *Event) setData(legacy []byte, payloadID, data, ref *string, size *int32) {
	if st := payloadstore.FromJoin(payloadID, data, ref, size); st != nil {
		e.StoredData = st
		e.DataSize = st.Size
		switch {
		case st.Data != nil:
			e.Data = json.RawMessage(*st.Data)
		case st.Offloaded():
			e.DataOffloaded = true
		}
		return
	}
	if len(legacy) > 0 {
		e.Data = json.RawMessage(legacy)
		e.DataSize = len(legacy)
	}
}

// resolveData produces the data of one event of the new shape whose payload
// row did not hold it (offloaded, or the row is gone): read from the payload
// store through its cache. When that fails the event keeps no data and is
// marked DataUnavailable; the failure is logged at error, never the data.
// Nothing is called for any other event.
func (r *Repository) resolveData(ctx context.Context, e *Event) {
	if e == nil || e.StoredData == nil || e.StoredData.Data != nil {
		return
	}
	b, err := payloadstore.ResolveWith(ctx, r.payloads, *e.StoredData)
	e.DataOffloaded = false
	if err != nil {
		e.DataUnavailable = true
		slog.ErrorContext(ctx, "event data unavailable", "event_id", e.ID, "payload_id", e.StoredData.ID, "err", err)
		return
	}
	e.Data = json.RawMessage(b)
}

// InsertBatch writes a batch of events to msg_events. Used by the callers of
// one event (POST /api/events, the function control plane's emit). See Ingest
// for the deduplication.
//
// It is Ingest for a caller that does not report per event: the events that
// can be stored are, and the first event refused (see Ingest) is returned as
// the error, wrapping the payloadstore sentinel that says why. A caller of
// one event maps that error; a caller of several that must answer per event
// uses Ingest.
func (r *Repository) InsertBatch(ctx context.Context, events []Event) (int, error) {
	res, err := r.Ingest(ctx, events)
	if err != nil {
		return res.Inserted, err
	}
	for _, refused := range res.Refused {
		if refused != nil {
			return res.Inserted, refused
		}
	}
	return res.Inserted, nil
}

// IngestResult is what Ingest did with a batch.
type IngestResult struct {
	// Inserted is the number of events stored (a dropped duplicate is not
	// counted).
	Inserted int
	// Refused is, in the order of the events given, why an event was not
	// stored: nil for one that was stored or dropped as a duplicate.
	// ErrNotStorable (permanent) when PostgreSQL cannot keep its data. The
	// payload table's writes (FC_PAYLOAD_TABLE_WRITES) refuse with an error wrapping payloadstore.ErrTooLarge
	// or payloadstore.ErrNotText (permanent) or
	// payloadstore.ErrStoreUnavailable (retryable).
	Refused []error
}

// Ingest writes a batch of events to msg_events, reporting per event.
//
// Deduplication (owner ruling 2026-12-19), two rules:
//
//   - An event's id is the event. The caller stamps created_at from a TSID id
//     first (StampCreatedAt), so an event sent again meets its own primary
//     key (id, created_at) and the bare ON CONFLICT DO NOTHING makes nothing.
//     A different event under the same (id, created_at) is not lost: it is
//     created at its arrival time (CreateCollided).
//   - A deduplication id is opt-in value deduplication. One that is empty or
//     only restates the id (Event.ValueDeduplicationID) is not checked. Any
//     other is checked in the statement that inserts the event, in its scope
//     (DeduplicationKey: the event's client and application): the row is
//     inserted only when no event of the same client and application with
//     that deduplication id was stored with created_at in the last
//     DeduplicationWindow(), so Postgres opens only those partitions. Before
//     the checks the transaction takes a pg_advisory_xact_lock per checked
//     key (hashed, in sorted order, so two batches sharing keys wait on each
//     other rather than deadlock): a concurrent request with the same key
//     waits for this one to commit and then sees its row. Within one batch the
//     statements run in order, so the earlier event with a deduplication id
//     wins.
//
// A dropped duplicate is not counted in Inserted and is not refused: the
// sender is answered as for a stored event. The unique index on
// (deduplication_id, created_at) is not scoped: an empty deduplication id is
// stored as NULL, which it never matches, and an event it drops for another
// scope's row (the same deduplication id at the same instant) is created at
// its arrival time (CreateCollided).
//
// The shape written (docs/payload-offload-design.md, section 10) follows the
// payload service's switch (payloadstore.Service.TableWrites):
//
//   - off (or no payload service): the data in msg_events.data, as JSONB,
//     exactly as before.
//   - on: the data of each event is prepared by the payload service
//     (payloadstore.Service.Prepare: the bytes as received, offloaded above
//     the threshold, the store written before anything is inserted and never
//     inside a transaction), and the event row is written with payload_id and
//     a NULL data in the same statement as its payload row, which is inserted
//     only when the event row was (so a dropped duplicate leaves no payload
//     row; an offloaded object of a duplicate is left to the store's
//     expiry). An event the payload service refuses is reported in Refused
//     and the rest are stored. An event with no data is given the data "{}",
//     as the legacy shape stores it, so what its subscribers receive does not
//     change.
//
// An event whose data PostgreSQL cannot keep (ErrNotStorable) is refused on
// its own and the others are stored. The caller checks the other fields
// (Event.Problem).
func (r *Repository) Ingest(ctx context.Context, events []Event) (IngestResult, error) {
	res, err := r.ingest(ctx, events)
	if refused := r.NotStorable(ctx, events, err); refused != nil {
		return r.ingestOthers(ctx, events, refused)
	}
	return res, err
}

func (r *Repository) ingest(ctx context.Context, events []Event) (IngestResult, error) {
	p, err := r.PrepareIngest(ctx, events)
	if err != nil {
		return IngestResult{Refused: make([]error, len(events))}, err
	}
	res, err := p.Insert(ctx, r.pool)
	if err != nil {
		return res, err
	}
	return p.CreateCollided(ctx, res)
}

// PreparedIngest is a batch of events PrepareIngest has checked and prepared:
// the statements that insert them, not yet sent. Insert sends them, once;
// CreateCollided then stores what an id collision displaced.
type PreparedIngest struct {
	res   IngestResult
	batch *pgx.Batch
	// locked: the batch begins with the statement that takes the advisory
	// locks of its checked deduplication ids.
	locked bool
	// stmts holds, per queued insert statement, the position of its event.
	stmts []int
	// events are the events given (created_at set), in their order; outcome
	// is, per event, what its insert did.
	events  []Event
	outcome []outcome
	repo    *Repository
	// store + storeEvents are used when Repository.store != nil.
	store       WriteStore
	storeEvents []Event
	storeIdx    []int
}

// outcome is what an event's insert did.
type outcome uint8

const (
	// outcomeInserted: the row was inserted. (The zero value: not sent,
	// because refused or Insert has not run.)
	outcomeInserted outcome = iota + 1
	// outcomeValueDuplicate: an event with its deduplication id was stored
	// within the deduplication window (or earlier in the batch); nothing inserted.
	outcomeValueDuplicate
	// outcomeMet: the insert met an existing row on (id, created_at) or
	// (deduplication_id, created_at); CreateCollided tells which.
	outcomeMet
)

// BatchSender is what Insert sends the statements through: the pool, or a
// transaction of the caller's.
type BatchSender interface {
	SendBatch(ctx context.Context, b *pgx.Batch) pgx.BatchResults
}

// txBeginner is a BatchSender that can open a transaction (the pool).
type txBeginner interface {
	Begin(ctx context.Context) (pgx.Tx, error)
}

// PrepareIngest is Ingest up to the insert: the payloads' preparation (the
// payload store written, outside any transaction) and the statements. Insert
// then stores the events, in a transaction of the caller's when it needs them
// stored with something it checks there (the ingestion runtime API holds the
// ingestion's lease row while it inserts). The events' created_at is used as
// given (StampCreatedAt sets it); an event with none is given the current
// time.
func (r *Repository) PrepareIngest(ctx context.Context, events []Event) (*PreparedIngest, error) {
	p := &PreparedIngest{res: IngestResult{Refused: make([]error, len(events))}, batch: &pgx.Batch{}, repo: r}
	if len(events) == 0 {
		return p, nil
	}
	if r.store != nil {
		p.store = r.store
		storeEvs := make([]Event, 0, len(events))
		storeIdx := make([]int, 0, len(events))
		var prepared []payloadstore.Prepared
		if r.payloads.TableWrites() {
			items := make([]payloadstore.Item, len(events))
			for i := range events {
				e := &events[i]
				items[i] = payloadstore.Item{ClientID: deref(e.ClientID), CreatedAt: e.CreatedAt, Data: []byte(eventData(e.Data))}
			}
			prepared = r.payloads.Prepare(ctx, items)
		}
		for i := range events {
			ev := events[i]
			if prepared != nil {
				pp := prepared[i]
				if pp.Err != nil {
					p.res.Refused[i] = fmt.Errorf("event %s: %w", ev.ID, pp.Err)
					continue
				}
				st := payloadstore.Stored{ID: pp.Row.ID, Size: int(pp.Row.Size)}
				if pp.Row.Data != nil {
					s := string(pp.Row.Data)
					st.Data = &s
				} else if pp.Row.Ref != nil {
					refStr := pp.Row.Ref.String()
					st.Ref = &refStr
					ev.DataOffloaded = true
					ev.Data = nil
				}
				ev.StoredData = &st
				ev.DataSize = st.Size
			}
			storeEvs = append(storeEvs, ev)
			storeIdx = append(storeIdx, i)
		}
		p.storeEvents = storeEvs
		p.storeIdx = storeIdx
		return p, nil
	}
	now := time.Now().UTC()
	p.events = slices.Clone(events)
	p.outcome = make([]outcome, len(events))
	for i := range p.events {
		if p.events[i].CreatedAt.IsZero() {
			p.events[i].CreatedAt = now
		}
	}
	var prepared []payloadstore.Prepared
	if r.payloads.TableWrites() {
		items := make([]payloadstore.Item, len(p.events))
		for i := range p.events {
			e := &p.events[i]
			items[i] = payloadstore.Item{ClientID: deref(e.ClientID), CreatedAt: e.CreatedAt, Data: []byte(eventData(e.Data))}
		}
		// The store is written here, before the insert and outside any
		// transaction.
		prepared = r.payloads.Prepare(ctx, items)
	}
	if keys := lockKeys(p.events); len(keys) > 0 {
		p.batch.Queue(lockDeduplicationIDsSQL, keys)
		p.locked = true
	}
	since := r.deduplicationSince(0)
	for i := range p.events {
		e := &p.events[i]
		ctxJSON, err := json.Marshal(e.Context)
		if err != nil {
			return nil, fmt.Errorf("marshal context: %w", err)
		}
		t := e.Time
		if t.IsZero() {
			t = e.CreatedAt
		}
		args := []any{
			e.ID, e.SpecVersion, e.Type, e.Source, e.Subject, t,
			e.CorrelationID, e.CausationID, nullIfBlank(e.DeduplicationID), e.MessageGroup,
			e.ClientID, ctxJSON, e.CreatedAt,
		}
		newShape := prepared != nil
		if newShape {
			pp := prepared[i]
			if pp.Err != nil {
				p.res.Refused[i] = fmt.Errorf("event %s: %w", e.ID, pp.Err)
				continue
			}
			args = append(args, pp.Row.InsertArgs()...)
		} else {
			args = append(args, rawJSON(e.Data))
		}
		checked := e.ValueDeduplicationID() != ""
		if checked {
			args = append(args, since)
		}
		p.batch.Queue(insertEventSQL[shapeOf(newShape, checked)], args...)
		p.stmts = append(p.stmts, i)
	}
	return p, nil
}

// Insert sends the prepared statements through db (the pool, or the caller's
// transaction) and answers what Ingest answers: the events stored, and those
// the payload service refused. When the batch checks deduplication ids and db
// is the pool, it opens a transaction of its own for the advisory locks; a
// caller's transaction holds them until it ends.
func (p *PreparedIngest) Insert(ctx context.Context, db BatchSender) (IngestResult, error) {
	res := p.res
	if p.store != nil {
		if len(p.storeEvents) == 0 {
			return res, nil
		}
		sres, err := p.store.Ingest(ctx, p.storeEvents)
		res.Inserted += sres.Inserted
		for k, refused := range sres.Refused {
			if refused != nil && k < len(p.storeIdx) {
				res.Refused[p.storeIdx[k]] = refused
			}
		}
		return res, err
	}
	if len(p.stmts) == 0 {
		return res, nil
	}
	if _, inTx := db.(pgx.Tx); p.locked && !inTx {
		if b, ok := db.(txBeginner); ok {
			var out IngestResult
			err := pgx.BeginFunc(ctx, b, func(tx pgx.Tx) error {
				var err error
				out, err = p.send(ctx, tx, res)
				return err
			})
			return out, err
		}
	}
	return p.send(ctx, db, res)
}

// send sends the batch through db and reads each statement's answer into res
// and the events' outcomes.
func (p *PreparedIngest) send(ctx context.Context, db BatchSender, res IngestResult) (IngestResult, error) {
	br := db.SendBatch(ctx, p.batch)
	defer br.Close()
	if p.locked {
		if _, err := br.Exec(); err != nil {
			return res, fmt.Errorf("lock deduplication ids: %w", err)
		}
	}
	for _, i := range p.stmts {
		var (
			n   int
			dup bool
		)
		if err := br.QueryRow().Scan(&n, &dup); err != nil {
			return res, err
		}
		switch {
		case n > 0:
			res.Inserted += n
			p.outcome[i] = outcomeInserted
		case dup:
			p.outcome[i] = outcomeValueDuplicate
		default:
			p.outcome[i] = outcomeMet
		}
	}
	return res, nil
}

// lockDeduplicationIDsSQL takes, in the order given, a transaction-scoped
// advisory lock per key ($1: lockKeys' sorted hashes).
const lockDeduplicationIDsSQL = `SELECT pg_advisory_xact_lock(t.k)
  FROM unnest($1::bigint[]) WITH ORDINALITY AS t(k, n) ORDER BY t.n`

// lockKeys are the advisory lock keys of the events' checked deduplication
// ids: each a 64-bit FNV-1a hash of the id in its scope (DeduplicationKey)
// under a namespace of its own, distinct and sorted. Two keys sharing a hash
// share a lock, which costs a wait, never a wrong answer.
func lockKeys(events []Event) []int64 {
	seen := map[int64]struct{}{}
	var keys []int64
	for i := range events {
		dk, checked := events[i].DeduplicationKey()
		if !checked {
			continue
		}
		h := fnv.New64a()
		_, _ = h.Write([]byte("logres:msg_events:deduplication_id:"))
		_, _ = h.Write([]byte(dk.String()))
		k := int64(h.Sum64()) //nolint:gosec // G115: a lock key, any 64 bits do
		if _, dup := seen[k]; dup {
			continue
		}
		seen[k] = struct{}{}
		keys = append(keys, k)
	}
	slices.Sort(keys)
	return keys
}

// The insert statements, by shape (legacy data column or payload row) and by
// whether the deduplication id is checked: shapeOf's index. Each answers the
// rows inserted (0 or 1) and whether a stored event already has the
// deduplication id. The event's columns are $1 to $13 (eventInsertCols); the
// legacy shape's data is $14, the new shape's payloadstore.Row.InsertArgs $14
// to $18 (id, created_at, data, ref, size: the payload row is inserted only
// when the event row was, under the event's created_at, $13 and $15 being the
// same instant). A checked statement's last parameter is the lower created_at
// bound of the check (Repository.DeduplicationWindow), so Postgres opens only the
// partitions it spans. Every value in the SELECT list is cast: an INSERT ...
// SELECT does not take its parameters' types from the target columns.
var insertEventSQL = func() (out [4]string) {
	for _, newShape := range []bool{false, true} {
		for _, checked := range []bool{false, true} {
			out[shapeOf(newShape, checked)] = buildInsertEventSQL(newShape, checked)
		}
	}
	return out
}()

func shapeOf(newShape, checked bool) int {
	i := 0
	if newShape {
		i += 2
	}
	if checked {
		i++
	}
	return i
}

const (
	eventInsertCols = `id, spec_version, type, source, subject, time,
		      correlation_id, causation_id, deduplication_id, message_group,
		      client_id, context_data, created_at`
	eventInsertVals = `$1::varchar, $2::varchar, $3::varchar, $4::varchar, $5::varchar, $6::timestamptz,
		       $7::varchar, $8::varchar, $9::varchar, $10::varchar,
		       $11::varchar, $12::jsonb, $13::timestamptz`
)

func buildInsertEventSQL(newShape, checked bool) string {
	cols, vals, sinceArg := eventInsertCols+`, data`, eventInsertVals+`, $14::jsonb`, 15
	if newShape {
		cols, vals, sinceArg = eventInsertCols+`, payload_id`, eventInsertVals+`, $14::varchar`, 19
	}
	dup := `false`
	if checked {
		dup = fmt.Sprintf(`EXISTS (SELECT 1 FROM msg_events x
		                WHERE x.deduplication_id = $9::varchar AND x.created_at >= $%d::timestamptz
		                  AND `+deduplicationScope+`)`, sinceArg)
	}
	q := `WITH d AS (SELECT ` + dup + ` AS dup),
	e AS (
		INSERT INTO msg_events (` + cols + `)
		SELECT ` + vals + ` FROM d WHERE NOT d.dup
		ON CONFLICT DO NOTHING
		RETURNING 1)`
	if newShape {
		q += `,
	p AS (
		INSERT INTO msg_payloads (id, created_at, data, ref, size)
		SELECT $14::varchar, $15::timestamptz, $16::text, $17::text, $18::integer FROM e)`
	}
	return q + `
	SELECT (SELECT count(*)::int FROM e), (SELECT dup FROM d)`
}

// deduplicationScope restricts a check to the event's scope (DeduplicationKey):
// the stored event x has the inserted event's client ($11, none matching
// none) and application (the first segment of its type, $3).
const deduplicationScope = `COALESCE(x.client_id, '') = COALESCE($11::varchar, '')
		                  AND split_part(x.type, ':', 1) = split_part($3::varchar, ':', 1)`

// nullIfBlank is s, or nil (NULL) when it is blank: an event without a
// deduplication id stores none, so the unique (deduplication_id, created_at)
// index never sets two of them against each other.
func nullIfBlank(s string) any {
	if strings.TrimSpace(s) == "" {
		return nil
	}
	return s
}

// eventData is the data an event is stored with: its own, or "{}" when it has
// none (as rawJSON stores the legacy shape).
func eventData(rm json.RawMessage) []byte {
	if len(rm) == 0 {
		return []byte("{}")
	}
	return rm
}

func deref(s *string) string {
	if s == nil {
		return ""
	}
	return *s
}

// DefaultDeduplicationWindow is how far back a deduplication id is checked
// unless the deployment sets another (LOGRES_EVENT_DEDUPLICATION_WINDOW,
// UseDeduplicationWindow). Only a deduplication id that is not empty and does
// not restate the event id is checked (Event.ValueDeduplicationID): an event
// is a duplicate of one of its scope stored within the window, and a new
// event of one stored before it. msg_events is partitioned by created_at, so
// the check, and the reads that answer which event a duplicate is, open only
// the partitions of the window: a longer window costs more for each event
// that sets a deduplication id.
//
// 24 hours (owner ruling 2026-12-19). Retries of an application's outbox need
// no window: they carry the event's id. A polled ingestion's re-read of a
// payload whose commit failed is caught while it keeps failing for less than
// a day. Not covered by default: an HTTP ingest resend under the same
// Idempotency-Key later than the window (the ingestion's job keys are kept 7
// days, ingestion.JobKeysRetention), and a function's emit from an event a
// subscription replay redelivers from further back than the window
// (FC_SUBSCRIPTION_REPLAY_MAX_DAYS, default 7): both are stored as new events
// unless the window is raised.
const DefaultDeduplicationWindow = 24 * time.Hour

// The bounds of a deployment's deduplication window: a window outside them
// refuses to start (ValidateDeduplicationWindow).
const (
	MinDeduplicationWindow = time.Minute
	MaxDeduplicationWindow = 30 * 24 * time.Hour
)

// ValidateDeduplicationWindow refuses a window outside
// [MinDeduplicationWindow, MaxDeduplicationWindow].
func ValidateDeduplicationWindow(d time.Duration) error {
	if d < MinDeduplicationWindow || d > MaxDeduplicationWindow {
		return fmt.Errorf("the event deduplication window must be between %s and %s, not %s",
			MinDeduplicationWindow, MaxDeduplicationWindow, d)
	}
	return nil
}

// UseDeduplicationWindow sets how far back the repository checks a
// deduplication id (the deployment's LOGRES_EVENT_DEDUPLICATION_WINDOW,
// already validated). Called once at startup, before the repository serves
// anything; zero keeps DefaultDeduplicationWindow. Returns r.
func (r *Repository) UseDeduplicationWindow(d time.Duration) *Repository {
	r.dedupWindow = d
	return r
}

// DeduplicationWindow is how far back the repository checks a deduplication
// id.
func (r *Repository) DeduplicationWindow() time.Duration {
	if r == nil || r.dedupWindow <= 0 {
		return DefaultDeduplicationWindow
	}
	return r.dedupWindow
}

// deduplicationLookupSlack widens the window for the reads that find the
// stored event of a duplicate (FindByDeduplicationID, IDsByDeduplicationID):
// they run just after the insert that found the duplicate, and must still see
// an event that was at the window's edge then.
const deduplicationLookupSlack = time.Hour

// deduplicationSince is the lower created_at bound of a deduplication check or
// read.
func (r *Repository) deduplicationSince(slack time.Duration) time.Time {
	return time.Now().UTC().Add(-r.DeduplicationWindow() - slack)
}

// FindByID loads an event from the read table. `context` isn't denormalised
// into msg_events_read (only msg_events carries it) — Context comes back
// as an empty slice. Use the dedicated raw endpoint if you need it.
//
// A read of one event: offloaded data is resolved from the payload store
// (DataUnavailable when that fails; the event is still returned).
func (r *Repository) FindByID(ctx context.Context, id string) (*Event, error) {
	e, err := r.fetchOne(ctx, withPayload(`SELECT `+readCols+` FROM msg_events_read WHERE id = $1`, ""), id)
	if err != nil {
		return nil, err
	}
	r.resolveData(ctx, e)
	return e, nil
}

// Tenant scoping for a caller confined to a set of clients (non-anchor).
// Visible: an event of one of the caller's clients, or a client-less event of
// an ordinary application. NOT visible: a client-less event of the platform
// itself — the control-plane events the platform writes about its own
// operation (user created, role changed, ...), which carry no client and are
// about every tenant. They are told apart by their type: the platform's own
// application code is "platform", the first segment of the type, which the
// projection stores in msg_events_read.application and msg_events carries only
// in type. Both predicates ride on the rows the client/created_at conditions
// already select; neither needs a new column or index.
const (
	// readScopeClause scopes msg_events_read; one placeholder: the client ids.
	readScopeClause = "(client_id = ANY($%d) OR (client_id IS NULL AND application IS DISTINCT FROM 'platform'))"
	// rawScopeClause scopes msg_events (no application column).
	rawScopeClause = "(client_id = ANY($%d) OR (client_id IS NULL AND split_part(type, ':', 1) <> 'platform'))"
)

// FilterParams is the query DTO for list endpoints. `PrincipalID` is
// not yet wired (no backing column on msg_events_read).
//
// The plural slice fields back the SPA's CSV multi-filters
// (clientIds/applications/subdomains/aggregates/types). When set they
// build `col = ANY($n)` conditions; the singular fields stay for the SDK
// callers and build `col = $n`.
type FilterParams struct {
	Type          *string
	Source        *string
	Subject       *string
	ClientID      *string
	PrincipalID   *string
	CorrelationID *string
	// MessageGroup narrows to one ordered group (exact match), or a prefix
	// when it ends with * (e.g. "orders:*"). Backed by
	// idx_msg_events_read_message_group_created.
	MessageGroup *string
	Since        *time.Time
	Until        *time.Time
	Limit        int
	Offset       int

	// CSV multi-filters from the SPA.
	ClientIDs    []string
	Applications []string
	Subdomains   []string
	Aggregates   []string
	Types        []string

	// AccessibleClientIDs: a non-nil pointer scopes results to events whose
	// client_id is in the set plus client-less events of ordinary
	// applications (the platform's own client-less control-plane events are
	// excluded); nil means no access scoping (anchor).
	// Mirrors scheduledjob.FilterParams — enforced in SQL so the caller's
	// clientId/clientIds filters can only ever narrow within the
	// principal's tenants, never reach across them.
	AccessibleClientIDs *[]string

	// AccessibleApplications: a non-nil pointer scopes results to events whose
	// application (the first segment of the type) is one of the codes; nil
	// means no application scoping. Set for a caller confined to its own
	// applications (F20). Applied in SQL, so no caller filter can widen it.
	AccessibleApplications *[]string

	// Cursor keeps only events after it in the list's order (created_at,
	// then id, newest first) — the keyset cursor of a paged list (the /ui
	// events page's "Older").
	Cursor *ListCursor

	// WithoutData leaves every event's data out of the read: the data column
	// is not selected and no payload row is joined, so the events come back
	// with no Data, DataSize or StoredData. For a list that shows none of it
	// (the /ui events table): the data is the bulk of a row and a payload
	// probe per row is the bulk of the list's reads.
	WithoutData bool

	// byKeyHits restricts the list to these events, by primary key: the matches
	// of a key search (FindByKey). Unexported so only a key search sets it.
	byKeyHits []searchkey.Hit
}

// ListCursor is a position in the list's (created_at, id) order: the last
// row of the page before.
type ListCursor struct {
	CreatedAt time.Time
	ID        string
}

// FindWithFilters returns events from the read table matching non-nil
// filters, ordered most-recent first. Data held in the database is returned;
// offloaded data is left out (DataOffloaded) and the payload store is never
// called. With p.WithoutData no data is read at all.
func (r *Repository) FindWithFilters(ctx context.Context, p FilterParams) ([]Event, error) {
	q, args := ListSQL(p)
	rows, err := r.pool.Query(ctx, q, args...)
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var out []Event
	for rows.Next() {
		e, err := scanRow(rows)
		if err != nil {
			return nil, err
		}
		out = append(out, *e)
	}
	return out, rows.Err()
}

// ListSQL renders FindWithFilters' statement for p: the page of
// msg_events_read (filters, order, limit) in a subquery, then each of its rows
// joined to its payload row (withPayload); with p.WithoutData, the page alone.
// Exported for plan tests.
func ListSQL(p FilterParams) (string, []any) {
	var f repocommon.Filter
	f.EqPtr("type", p.Type)
	f.Any("type", p.Types)
	f.EqPtr("source", p.Source)
	f.EqPtr("subject", p.Subject)
	f.EqPtr("client_id", p.ClientID)
	searchkey.FilterClientIDs(&f, "client_id", p.ClientIDs)
	if p.AccessibleClientIDs != nil {
		f.Clause(readScopeClause, *p.AccessibleClientIDs)
	}
	if p.AccessibleApplications != nil {
		f.Clause("application = ANY($%d)", *p.AccessibleApplications)
	}
	f.Any("application", p.Applications)
	f.Any("subdomain", p.Subdomains)
	f.Any("aggregate", p.Aggregates)
	// PrincipalID filter dropped — no backing column on msg_events_read.
	f.EqPtr("correlation_id", p.CorrelationID)
	f.PatternPtr("message_group", p.MessageGroup)
	if p.Since != nil {
		f.Clause("created_at >= $%d", *p.Since)
	}
	if p.Until != nil {
		f.Clause("created_at <= $%d", *p.Until)
	}
	if p.Cursor != nil {
		// The plain range first, so the created_at index and partition
		// pruning apply; the OR breaks ties at the same instant by id.
		at, id := f.Arg(p.Cursor.CreatedAt), f.Arg(p.Cursor.ID)
		f.Cond(fmt.Sprintf("created_at <= $%d AND (created_at < $%d OR id < $%d)", at, at, id))
	}
	if p.byKeyHits != nil {
		ids := make([]string, len(p.byKeyHits))
		ats := make([]time.Time, len(p.byKeyHits))
		for i, h := range p.byKeyHits {
			ids[i], ats[i] = h.ID, h.CreatedAt
		}
		i, a := f.Arg(ids), f.Arg(ats)
		f.Cond(fmt.Sprintf("(id, created_at) IN (SELECT k.i, k.c FROM unnest($%d::text[], $%d::timestamptz[]) AS k(i, c))", i, a))
	}
	// id breaks ties at the same instant, so the order is total and a
	// keyset cursor neither skips nor repeats a row.
	cols := readCols
	if p.WithoutData {
		cols = readColsWithoutData
	}
	q := `SELECT ` + cols + ` FROM msg_events_read` + f.Where() + " ORDER BY created_at DESC, id DESC"
	// A size above the cap is clamped to it; no size is the default 100.
	limit := min(p.Limit, 1000)
	if limit <= 0 {
		limit = 100
	}
	q += fmt.Sprintf(" LIMIT $%d", f.Arg(limit))
	if p.Offset > 0 {
		q += fmt.Sprintf(" OFFSET $%d", f.Arg(p.Offset))
	}
	if p.WithoutData {
		return q, f.Args()
	}
	// The page first, then its payload rows; the store is never called.
	return withPayload(q, " ORDER BY e.created_at DESC, e.id DESC"), f.Args()
}

// FindRecentRaw returns the most-recent `limit` rows from the write-side
// msg_events table, including context_data. Powers the debug raw-event
// view (GET /bff/debug/events) which needs the un-projected envelope —
// the read table drops context_data. Ordered most-recent first. Offloaded
// data is left out (DataOffloaded); the payload store is never called.
//
// accessibleClientIDs scopes the rows exactly as FilterParams.AccessibleClientIDs
// scopes the list (nil: every row, for an anchor).
func (r *Repository) FindRecentRaw(ctx context.Context, limit int, accessibleClientIDs *[]string) ([]Event, error) {
	limit = min(limit, 1000)
	if limit <= 0 {
		limit = 100
	}
	var f repocommon.Filter
	if accessibleClientIDs != nil {
		f.Clause(rawScopeClause, *accessibleClientIDs)
	}
	rows, err := r.pool.Query(ctx,
		withPayload(`SELECT `+rawCols+` FROM msg_events`+f.Where()+
			fmt.Sprintf(` ORDER BY created_at DESC LIMIT $%d`, f.Arg(limit)), ` ORDER BY e.created_at DESC`),
		f.Args()...)
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	var out []Event
	for rows.Next() {
		e, err := scanRawRow(rows)
		if err != nil {
			return nil, err
		}
		out = append(out, *e)
	}
	return out, rows.Err()
}

// FindRawByID loads one write-side msg_events row, including
// context_data — the detail counterpart of FindRecentRaw (GET
// /bff/debug/events/{id}). Unlike FindByID (the read-table lookup, which
// drops context_data) this is what the debug detail route needs so its
// response is the exact same shape as one row of the debug list.
//
// Unscoped: for callers that are not serving a tenant read (the function
// control plane reading back its own emit). A read on behalf of a caller uses
// FindRawByIDScoped.
// Returns (nil, nil) when no such row exists.
func (r *Repository) FindRawByID(ctx context.Context, id string) (*Event, error) {
	return r.FindRawByIDScoped(ctx, id, nil)
}

// FindRawByIDScoped is FindRawByID confined as FindRecentRaw is: with a non-nil
// accessibleClientIDs a row outside the scope is (nil, nil), the same answer as
// a missing id. A read of one event: offloaded data is resolved from the
// payload store (DataUnavailable when that fails; the event is still
// returned).
func (r *Repository) FindRawByIDScoped(ctx context.Context, id string, accessibleClientIDs *[]string) (*Event, error) {
	if r.store != nil {
		e, err := r.store.FindRawByID(ctx, id)
		if err != nil {
			return nil, err
		}
		if e != nil {
			if !eventAccessible(e, accessibleClientIDs) {
				return nil, nil
			}
			r.resolveData(ctx, e)
			return e, nil
		}
		if r.pool == nil {
			return nil, nil
		}
	}
	f := repocommon.Filter{}
	f.Eq("id", id)
	if accessibleClientIDs != nil {
		f.Clause(rawScopeClause, *accessibleClientIDs)
	}
	e, err := r.fetchOneRaw(ctx, withPayload(`SELECT `+rawCols+` FROM msg_events`+f.Where(), ""), f.Args()...)
	if err != nil {
		return nil, err
	}
	r.resolveData(ctx, e)
	return e, nil
}

// eventAccessible mirrors rawScopeClause for in-memory raw event lookups.
func eventAccessible(e *Event, accessibleClientIDs *[]string) bool {
	if accessibleClientIDs == nil {
		return true
	}
	if e.ClientID != nil {
		return slices.Contains(*accessibleClientIDs, *e.ClientID)
	}
	app, _, _ := strings.Cut(e.Type, ":")
	return app != "platform"
}

// fetchOneRaw reads the first msg_events row sql selects (rawCols, joined by
// withPayload); (nil, nil) when there is none.
func (r *Repository) fetchOneRaw(ctx context.Context, sql string, args ...any) (*Event, error) {
	rows, err := r.pool.Query(ctx, sql, args...)
	if err != nil {
		return nil, fmt.Errorf("event repo: %w", err)
	}
	defer rows.Close()
	if !rows.Next() {
		return nil, rows.Err()
	}
	e, err := scanRawRow(rows)
	if err != nil {
		if errors.Is(err, pgx.ErrNoRows) {
			return nil, nil
		}
		return nil, err
	}
	return e, rows.Err()
}

// scanRawRow scans a write-side msg_events row, including context_data, and
// its joined payload row (rawCols, then withPayload's three columns).
func scanRawRow(rows pgx.Rows) (*Event, error) {
	var e Event
	var dataBytes, ctxBytes []byte
	var subject, dedupID *string
	var payloadID, pData, pRef *string
	var pSize *int32
	if err := rows.Scan(&e.ID, &e.SpecVersion, &e.Type, &e.Source, &subject,
		&e.Time, &dataBytes, &dedupID, &e.ClientID, &e.MessageGroup,
		&e.CorrelationID, &e.CausationID, &ctxBytes, &e.CreatedAt,
		&payloadID, &pData, &pRef, &pSize); err != nil {
		return nil, err
	}
	if subject != nil {
		e.Subject = *subject
	}
	if dedupID != nil {
		e.DeduplicationID = *dedupID
	}
	e.setData(dataBytes, payloadID, pData, pRef, pSize)
	e.Context = []ContextEntry{}
	if len(ctxBytes) > 0 {
		_ = json.Unmarshal(ctxBytes, &e.Context)
		if e.Context == nil {
			e.Context = []ContextEntry{}
		}
	}
	return &e, nil
}

// ContextByID returns an event's context data from the write-side msg_events
// table (msg_events_read has no context column): empty when the row has none
// or is no longer there (pruned partitions). The detail view fills it in
// after reading the projection.
func (r *Repository) ContextByID(ctx context.Context, id string) ([]ContextEntry, error) {
	if r.store != nil {
		e, err := r.store.FindRawByID(ctx, id)
		if err != nil {
			return nil, err
		}
		if e != nil {
			if e.Context == nil {
				return []ContextEntry{}, nil
			}
			return e.Context, nil
		}
		if r.pool == nil {
			return []ContextEntry{}, nil
		}
	}
	var raw []byte
	err := r.pool.QueryRow(ctx, `SELECT context_data FROM msg_events WHERE id = $1 LIMIT 1`, id).Scan(&raw)
	if errors.Is(err, pgx.ErrNoRows) {
		return []ContextEntry{}, nil
	}
	if err != nil {
		return nil, fmt.Errorf("event repo: context_by_id: %w", err)
	}
	out := []ContextEntry{}
	if len(raw) > 0 {
		_ = json.Unmarshal(raw, &out)
		if out == nil {
			out = []ContextEntry{}
		}
	}
	return out, nil
}

// FindByDeduplicationID returns the most recently stored msg_events row
// carrying the deduplication id in its scope (key: the client and
// application), or nil if none exists. Used by callers that need to report
// back an idempotent write's existing id — the function control plane's emit
// endpoint (docs/function-runner-plan.md §8.3) ingests through InsertBatch,
// this repository's own dedup path, and then looks the row back up here to
// answer with the id either way, so a retried emit with the same dedupId is
// idempotent the same way POST /api/events is.
//
// Its caller needs the id only, so offloaded data is not resolved (the
// payload store is never called; DataOffloaded says it was left out).
func (r *Repository) FindByDeduplicationID(ctx context.Context, key DeduplicationKey) (*Event, error) {
	if key.ID == "" {
		return nil, nil
	}
	if r.store != nil {
		return r.store.FindByDeduplicationID(ctx, key)
	}
	return r.fetchOneRaw(ctx, withPayload(`SELECT `+rawCols+` FROM msg_events
		  WHERE deduplication_id = $1 AND created_at >= $2
		    AND COALESCE(client_id, '') = $3 AND split_part(type, ':', 1) = $4
		  ORDER BY created_at DESC LIMIT 1`, ""), key.ID, r.deduplicationSince(deduplicationLookupSlack), key.ClientID, key.Application)
}

// IDsByDeduplicationID maps each of keys that has a msg_events row in its
// scope stored within the deduplication window to the id of the newest such row. A
// key with no row is absent from the map. One query, for a caller that must
// answer, after InsertBatch, which event each of a batch's records is (its
// own, or one an earlier request stored). Ordering DESC matches
// FindByDeduplicationID and ensures an event stored just outside
// the window (inside deduplicationLookupSlack) cannot shadow a
// freshly inserted event.
func (r *Repository) IDsByDeduplicationID(ctx context.Context, keys []DeduplicationKey) (map[DeduplicationKey]string, error) {
	out := make(map[DeduplicationKey]string, len(keys))
	if len(keys) == 0 {
		return out, nil
	}
	if r.store != nil {
		return r.store.IDsByDeduplicationID(ctx, keys)
	}
	apps, clients, dedups := make([]string, len(keys)), make([]string, len(keys)), make([]string, len(keys))
	for i, k := range keys {
		apps[i], clients[i], dedups[i] = k.Application, k.ClientID, k.ID
	}
	rows, err := r.pool.Query(ctx,
		`SELECT t.n, e.id
		   FROM unnest($1::text[], $2::text[], $3::text[]) WITH ORDINALITY AS t(a, c, d, n)
		  CROSS JOIN LATERAL (
		        SELECT x.id FROM msg_events x
		         WHERE x.deduplication_id = t.d AND x.created_at >= $4
		           AND COALESCE(x.client_id, '') = t.c AND split_part(x.type, ':', 1) = t.a
		         ORDER BY x.created_at DESC LIMIT 1) e`,
		apps, clients, dedups, r.deduplicationSince(deduplicationLookupSlack))
	if err != nil {
		return nil, fmt.Errorf("event repo: %w", err)
	}
	defer rows.Close()
	for rows.Next() {
		var (
			n  int64
			id string
		)
		if err := rows.Scan(&n, &id); err != nil {
			return nil, fmt.Errorf("event repo: %w", err)
		}
		out[keys[n-1]] = id
	}
	return out, rows.Err()
}

// distinctExprs are the columns DistinctValues answers for, each as the
// expression over msg_event_types_seen that yields it: the type itself, or a
// segment of it, derived exactly as the projection derives the read table's
// application, subdomain and aggregate columns (internal/stream/events.go).
var distinctExprs = map[string]string{
	"type":        "type",
	"application": "split_part(type, ':', 1)",
	"subdomain":   "NULLIF(split_part(type, ':', 2), '')",
	"aggregate":   "NULLIF(split_part(type, ':', 3), '')",
	"client_id":   "NULLIF(client_id, '')",
}

// seenScopeClause scopes msg_event_types_seen as readScopeClause scopes
// msg_events_read (client_id is ” there for an event with no client, and the
// application is the first segment of the type); one placeholder: the client
// ids.
const seenScopeClause = "(client_id = ANY($%d) OR (client_id = '' AND split_part(type, ':', 1) <> 'platform'))"

// DistinctValues lists up to `limit` distinct non-null values for the given
// column (a key of distinctExprs), of the events a caller with
// accessibleClientIDs can see (nil: every event, for an anchor). Used to
// populate the frontend's filter-options dropdowns (event types, applications,
// subdomains, aggregates). The column name is hardcoded by the caller — no
// untrusted SQL.
//
// Read from msg_event_types_seen, the (type, client) pairs the projection
// records as it writes msg_events_read (migration 177): a few hundred rows,
// whatever the event volume. msg_events_read is never read for this; a
// DISTINCT over it read every retained partition and no index of it answers
// "the types this client has events of".
func (r *Repository) DistinctValues(ctx context.Context, column string, limit int, accessibleClientIDs *[]string) ([]string, error) {
	expr, ok := distinctExprs[column]
	if !ok {
		return nil, fmt.Errorf("event repo: column %q not allowed for DistinctValues", column)
	}
	q, args := DistinctSQL(expr, limit, accessibleClientIDs)
	rows, err := r.pool.Query(ctx, q, args...)
	if err != nil {
		return nil, err
	}
	defer rows.Close()
	out := []string{}
	for rows.Next() {
		var v string
		if err := rows.Scan(&v); err != nil {
			return nil, err
		}
		out = append(out, v)
	}
	return out, rows.Err()
}

// DistinctSQL renders DistinctValues' statement for one of distinctExprs'
// expressions. Exported for plan tests.
func DistinctSQL(expr string, limit int, accessibleClientIDs *[]string) (string, []any) {
	limit = min(limit, 1000)
	if limit <= 0 {
		limit = 200
	}
	// SECURITY: tenant scoping as the list's (FilterParams.AccessibleClientIDs):
	// a non-nil set keeps the caller's own tenants plus client-less events of
	// ordinary applications, so a client user never sees another tenant's
	// values nor the platform's control-plane events'.
	scope, args := "", []any{limit}
	if accessibleClientIDs != nil {
		scope = " AND " + fmt.Sprintf(seenScopeClause, 2)
		args = append(args, *accessibleClientIDs)
	}
	return fmt.Sprintf(`SELECT DISTINCT %s FROM msg_event_types_seen
	                     WHERE %s IS NOT NULL%s ORDER BY 1 LIMIT $1`, expr, expr, scope), args
}

func (r *Repository) fetchOne(ctx context.Context, sql string, args ...any) (*Event, error) {
	rows, err := r.pool.Query(ctx, sql, args...)
	if err != nil {
		return nil, fmt.Errorf("event repo: %w", err)
	}
	defer rows.Close()
	if !rows.Next() {
		return nil, nil
	}
	e, err := scanRow(rows)
	if err != nil {
		if errors.Is(err, pgx.ErrNoRows) {
			return nil, nil
		}
		return nil, err
	}
	return e, rows.Err()
}

// scanRow scans a msg_events_read row and its joined payload row (readCols,
// then withPayload's three columns).
func scanRow(rows pgx.Rows) (*Event, error) {
	var e Event
	var dataBytes []byte
	// spec_version is nullable in the schema (like subject/dedup): scan via
	// a pointer so one NULL row can't 500 the whole list query.
	var specVersion, subject, dedupID *string
	var payloadID, pData, pRef *string
	var pSize *int32
	if err := rows.Scan(&e.ID, &specVersion, &e.Type, &e.Source, &subject,
		&e.Time, &dataBytes, &dedupID, &e.ClientID, &e.MessageGroup,
		&e.CorrelationID, &e.CausationID, &e.CreatedAt,
		&e.Application, &e.Subdomain, &e.Aggregate, &e.ProjectedAt,
		&payloadID, &pData, &pRef, &pSize); err != nil {
		return nil, err
	}
	if specVersion != nil {
		e.SpecVersion = *specVersion
	}
	if subject != nil {
		e.Subject = *subject
	}
	if dedupID != nil {
		e.DeduplicationID = *dedupID
	}
	e.setData(dataBytes, payloadID, pData, pRef, pSize)
	e.Context = []ContextEntry{}
	return &e, nil
}

func rawJSON(rm json.RawMessage) any {
	if len(rm) == 0 {
		return []byte("{}")
	}
	return []byte(rm)
}

// IsPlatformControlPlane reports whether a client-less event read from
// msg_events_read is one the platform wrote about its own operation: its
// application (the first segment of the type) is the platform's own. Mirrors
// the readScopeClause exclusion for by-id reads.
func IsPlatformControlPlane(e *Event) bool {
	return e != nil && e.ClientID == nil && e.Application != nil && *e.Application == "platform"
}
