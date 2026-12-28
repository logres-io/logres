package event

import (
	"context"
	"errors"
	"fmt"
	"strings"
	"unicode/utf8"

	"github.com/jackc/pgx/v5"
	"github.com/jackc/pgx/v5/pgconn"
)

// ErrNotStorable is why Ingest refuses an event whose data PostgreSQL cannot
// keep as JSONB: a \u0000, half a surrogate pair, a number out of range. It is
// permanent: the same event is refused again.
var ErrNotStorable = errors.New("the data cannot be stored")

// maxTypeSegment is the widest application, subdomain and aggregate (the first
// three segments of the type) msg_events_read holds. A longer one would be
// stored, and then stop the projection of every event.
const maxTypeSegment = 100

// Problem says why no table can hold the event's fields, or "". A caller that
// stores several events checks each, because one that PostgreSQL refuses fails
// the statement batch they are all in. The data is not looked at (Ingest).
func (e *Event) Problem() string {
	columns := []struct {
		name  string
		value string
		most  int
	}{
		{"id", e.ID, 13},
		{"specVersion", e.SpecVersion, 20},
		{"type", e.Type, 200},
		{"source", e.Source, 500},
		{"subject", e.Subject, 500},
		{"deduplicationId", e.DeduplicationID, 200},
		{"clientId", deref(e.ClientID), 17},
		{"messageGroup", deref(e.MessageGroup), 200},
		{"correlationId", deref(e.CorrelationID), 100},
		{"causationId", deref(e.CausationID), 100},
	}
	for _, c := range columns {
		if strings.ContainsRune(c.value, 0) {
			return c.name + " contains a NUL character"
		}
		if tooLong(c.value, c.most) {
			return fmt.Sprintf("%s may have at most %d characters", c.name, c.most)
		}
	}
	for i, segment := range strings.SplitN(e.Type, ":", 4) {
		if i < 3 && tooLong(segment, maxTypeSegment) {
			return fmt.Sprintf("each part of type may have at most %d characters", maxTypeSegment)
		}
	}
	for i, c := range e.Context {
		if strings.ContainsRune(c.Key, 0) || strings.ContainsRune(c.Value, 0) {
			return fmt.Sprintf("contextData[%d] contains a NUL character", i)
		}
	}
	return ""
}

// tooLong counts characters, as PostgreSQL does, which cuts off spaces beyond
// the width of a column.
func tooLong(s string, most int) bool {
	return len(s) > most && utf8.RuneCountInString(strings.TrimRight(s, " ")) > most
}

// isDataException reports whether PostgreSQL refused a value (SQLSTATE class
// 22), which sending the same again does not change.
func isDataException(err error) bool {
	var pe *pgconn.PgError
	return errors.As(err, &pe) && strings.HasPrefix(pe.Code, "22")
}

// notStorable asks PostgreSQL which events' data it cannot keep as JSONB: per
// event nil or an error wrapping ErrNotStorable. It runs only after an insert
// was refused, so it costs an ordinary batch nothing.
func (r *Repository) notStorable(ctx context.Context, events []Event) (refused []error, found bool, err error) {
	docs := make([]string, len(events))
	for i := range events {
		docs[i] = string(eventData(events[i].Data))
	}
	rows, err := r.pool.Query(ctx, `
		SELECT t.n::int - 1, i.message
		  FROM unnest($1::text[]) WITH ORDINALITY AS t(doc, n), pg_input_error_info(t.doc, 'jsonb') i
		 WHERE i.message IS NOT NULL`, docs)
	if err != nil {
		return nil, false, err
	}
	refused = make([]error, len(events))
	var (
		n   int
		why string
	)
	_, err = pgx.ForEachRow(rows, []any{&n, &why}, func() error {
		refused[n] = fmt.Errorf("%w: %s", ErrNotStorable, why)
		found = true
		return nil
	})
	return refused, found, err
}

// ingestStorable is Ingest after an insert of the batch was refused with
// cause: the events whose data cannot be stored are refused, the others
// stored. Nothing of the first attempt was: a batch is one transaction.
func (r *Repository) ingestStorable(ctx context.Context, events []Event, cause error) (IngestResult, error) {
	res := IngestResult{Refused: make([]error, len(events))}
	refused, found, err := r.notStorable(ctx, events)
	if err != nil || !found {
		// Before PostgreSQL 16 it cannot be asked; and what it refused may
		// not have been the data.
		return res, cause
	}
	var rest []Event
	var at []int
	for i := range events {
		if refused[i] == nil {
			rest, at = append(rest, events[i]), append(at, i)
		}
	}
	res.Refused = refused
	if len(rest) == 0 {
		return res, nil
	}
	stored, err := r.ingest(ctx, rest)
	res.Inserted = stored.Inserted
	for k, why := range stored.Refused {
		if why != nil {
			res.Refused[at[k]] = why
		}
	}
	return res, err
}
