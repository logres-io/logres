// Package repocommon holds shared repository-layer helpers: the
// ErrNoRows→nil single-row convention and the positional-argument
// filter builder used by the hand-rolled dynamic list queries
// (see docs/sqlc.md for why those stay hand-written).
package repocommon

import (
	"context"
	"errors"
	"fmt"
	"strings"
	"unicode"

	"github.com/jackc/pgx/v5"
)

// RowQuerier is the single-row read a pool (or transaction) offers.
type RowQuerier interface {
	QueryRow(ctx context.Context, sql string, args ...any) pgx.Row
}

// ClientIdentifier is the identifier of the client with this id, or nil for
// no client (a platform-wide resource) or an id that names no client.
// Client-scoped pools, connections and subscriptions store it beside the
// client id: the SPA shows it as their scope, and the router's queue and
// pool names are built from it.
func ClientIdentifier(ctx context.Context, db RowQuerier, clientID *string) (*string, error) {
	if clientID == nil || *clientID == "" {
		return nil, nil
	}
	var identifier string
	err := db.QueryRow(ctx, `SELECT identifier FROM tnt_clients WHERE id = $1`, *clientID).Scan(&identifier)
	if errors.Is(err, pgx.ErrNoRows) {
		return nil, nil
	}
	if err != nil {
		return nil, fmt.Errorf("client identifier: %w", err)
	}
	return &identifier, nil
}

// One adapts a single-row sqlc lookup to the repo convention: a missing
// row is (nil, nil), not an error; other errors wrap as "<label>: %w".
// The label keeps each repo's existing error text intact.
func One[R any](row R, err error, label string) (*R, error) {
	if errors.Is(err, pgx.ErrNoRows) {
		return nil, nil
	}
	if err != nil {
		return nil, fmt.Errorf("%s: %w", label, err)
	}
	return &row, nil
}

// Filter accumulates positional WHERE conditions and their arguments
// for a hand-rolled dynamic query. The zero value is ready to use.
type Filter struct {
	conds []string
	args  []any
}

// Eq appends `col = $n`.
func (f *Filter) Eq(col string, v any) {
	f.args = append(f.args, v)
	f.conds = append(f.conds, fmt.Sprintf("%s = $%d", col, len(f.args)))
}

// EqPtr appends `col = $n` when v is non-nil; nil means "no filter".
func (f *Filter) EqPtr(col string, v *string) {
	if v == nil {
		return
	}
	f.Eq(col, *v)
}

// NextPrefix returns the smallest valid UTF-8 string strictly greater than
// every string starting with prefix under Unicode code-point order (matching
// PostgreSQL text_pattern_ops / varchar_pattern_ops). ok is false only when
// prefix is empty or consists solely of unicode.MaxRune.
func NextPrefix(prefix string) (string, bool) {
	runes := []rune(prefix)
	for i := len(runes) - 1; i >= 0; i-- {
		if runes[i] < unicode.MaxRune {
			next := runes[i] + 1
			// Skip the UTF-16 surrogate range (U+D800..U+DFFF), which is not
			// valid UTF-8 and would be rejected by PostgreSQL.
			if next >= 0xD800 && next <= 0xDFFF {
				next = 0xE000
			}
			runes[i] = next
			return string(runes[:i+1]), true
		}
	}
	return "", false
}

var likeEscaper = strings.NewReplacer(`\`, `\\`, `%`, `\%`, `_`, `\_`)

// PrefixExpr builds a B-tree indexable prefix condition over a
// text_pattern_ops / varchar_pattern_ops column and appends its positional
// arguments to f.
//
// Explicit pattern range bounds (`~>=~` / `~<~`) guarantee the index is usable
// in both custom and generic prepared-statement plans (where parameterized
// `LIKE $n` alone cannot derive index bounds). Pairing the bounds with the
// equivalent `LIKE <escaped>% ESCAPE '\'` predicate also feeds PostgreSQL's
// `likesel` selectivity estimator so selective prefixes are not misestimated as
// wide range scans and routed onto a `created_at` index scan.
func (f *Filter) PrefixExpr(col, prefix string) string {
	lo := f.Arg(prefix)
	like := f.Arg(likeEscaper.Replace(prefix) + "%")
	if hi, ok := NextPrefix(prefix); ok {
		hiArg := f.Arg(hi)
		return fmt.Sprintf(`(%s ~>=~ $%d AND %s ~<~ $%d AND %s LIKE $%d ESCAPE '\')`, col, lo, col, hiArg, col, like)
	}
	return fmt.Sprintf(`(%s ~>=~ $%d AND %s LIKE $%d ESCAPE '\')`, col, lo, col, like)
}

// PatternPtr appends an exact match (`col = $n`) when *v does not end with *,
// a non-null check (`col IS NOT NULL`) for bare "*", or a text_pattern_ops
// prefix range (`col ~>=~ $a AND col ~<~ $b`) for "<prefix>*". Nil means no
// filter.
func (f *Filter) PatternPtr(col string, v *string) {
	if v == nil {
		return
	}
	prefix, isPrefix := strings.CutSuffix(*v, "*")
	if !isPrefix {
		f.Eq(col, *v)
		return
	}
	if prefix == "" {
		f.Cond(col + " IS NOT NULL")
		return
	}
	f.Cond(f.PrefixExpr(col, prefix))
}

// Any appends `col = ANY($n)` when vs is non-empty, and the plain equality
// `col = $n` when vs is a single value.
//
// The two mean the same, but the planner reads them differently: an equality
// on the leading column of an index that ends in the list's sort (type, then
// created_at) lets it read that value's rows already in order and stop at the
// LIMIT, where `= ANY` of one value makes it walk the table in sort order and
// filter, which is the whole table for a rare or absent value (measured on
// msg_events_read: 84,473 blocks against 20).
func (f *Filter) Any(col string, vs []string) {
	if len(vs) == 0 {
		return
	}
	if len(vs) == 1 {
		f.Eq(col, vs[0])
		return
	}
	f.args = append(f.args, vs)
	f.conds = append(f.conds, fmt.Sprintf("%s = ANY($%d)", col, len(f.args)))
}

// Clause appends a custom condition; format receives the new argument's
// positional index, e.g. f.Clause("created_at >= $%d", since) or
// f.Clause("(client_id IS NULL OR client_id = ANY($%d))", ids).
func (f *Filter) Clause(format string, v any) {
	f.args = append(f.args, v)
	f.conds = append(f.conds, fmt.Sprintf(format, len(f.args)))
}

// Cond appends a parameter-free condition, e.g. "client_id IS NOT NULL".
func (f *Filter) Cond(cond string) {
	f.conds = append(f.conds, cond)
}

// Arg appends a bare argument outside the WHERE clause (LIMIT/OFFSET)
// and returns its positional index.
func (f *Filter) Arg(v any) int {
	f.args = append(f.args, v)
	return len(f.args)
}

// Where renders "" when no conditions were added, otherwise
// " WHERE c1 AND c2 …" (leading space included, so call sites
// concatenate it directly onto the base query).
func (f *Filter) Where() string {
	if len(f.conds) == 0 {
		return ""
	}
	return " WHERE " + strings.Join(f.conds, " AND ")
}

// Args returns the accumulated positional arguments.
func (f *Filter) Args() []any { return f.args }
