// Package storable finds the items of a batch that PostgreSQL will not store.
// A batch is stored in one transaction, so one such item would fail all of
// them, and an outbox would send the same batch again for ever. An ingest route
// refuses the item and stores the others.
package storable

import (
	"context"
	"errors"
	"fmt"
	"strings"
	"unicode/utf8"

	"github.com/jackc/pgx/v5"
	"github.com/jackc/pgx/v5/pgconn"
	"github.com/jackc/pgx/v5/pgxpool"
)

// Text is a value for a character varying(Most) column.
type Text struct {
	Name  string
	Value string
	Most  int
}

// Problem says why the first of values that does not fit its column does not,
// or "".
func Problem(values ...Text) string {
	for _, v := range values {
		if HasNUL(v.Value) {
			return v.Name + " contains a NUL character"
		}
		if TooLong(v.Value, v.Most) {
			return fmt.Sprintf("%s may have at most %d characters", v.Name, v.Most)
		}
	}
	return ""
}

// maxCodePart is the widest application, subdomain and aggregate (the first
// three parts of an event type or a job code) the read tables hold. A row with
// a longer one would be stored, and then stop the projection of every row.
const maxCodePart = 100

// CodeProblem is Problem for the first three parts of code.
func CodeProblem(name, code string) string {
	for i, part := range strings.SplitN(code, ":", 4) {
		if i < 3 && TooLong(part, maxCodePart) {
			return fmt.Sprintf("each part of %s may have at most %d characters", name, maxCodePart)
		}
	}
	return ""
}

// HasNUL reports whether s holds the one character no text or jsonb value may.
func HasNUL(s string) bool { return strings.IndexByte(s, 0) >= 0 }

// TooLong counts characters, as PostgreSQL does, which cuts off spaces beyond
// the width of a column.
func TooLong(s string, most int) bool {
	return len(s) > most && utf8.RuneCountInString(strings.TrimRight(s, " ")) > most
}

// Deref is *s, or "" for nil.
func Deref(s *string) string {
	if s == nil {
		return ""
	}
	return *s
}

// isDataException reports whether PostgreSQL refused a value (SQLSTATE class
// 22), which sending the same again does not change.
func isDataException(err error) bool {
	var pe *pgconn.PgError
	return errors.As(err, &pe) && strings.HasPrefix(pe.Code, "22")
}

// NotJSONB says, after an insert of docs was refused with cause, why PostgreSQL
// cannot keep each of them as JSONB ("" for one it can): a \u0000, half a
// surrogate pair, a number out of range. It is nil when the documents are not
// what was refused, or that cannot be told (before PostgreSQL 16 it cannot be
// asked): cause stands. An ordinary batch never gets here, so it pays nothing.
func NotJSONB(ctx context.Context, pool *pgxpool.Pool, cause error, docs []string) []string {
	if !isDataException(cause) {
		return nil
	}
	rows, err := pool.Query(ctx, `
		SELECT t.n::int - 1, i.message
		  FROM unnest($1::text[]) WITH ORDINALITY AS t(doc, n), pg_input_error_info(t.doc, 'jsonb') i
		 WHERE i.message IS NOT NULL`, docs)
	if err != nil {
		return nil
	}
	why := make([]string, len(docs))
	var (
		n       int
		message string
		found   bool
	)
	if _, err := pgx.ForEachRow(rows, []any{&n, &message}, func() error {
		why[n], found = message, true
		return nil
	}); err != nil || !found {
		return nil
	}
	return why
}
