package searchkey

import (
	"context"
	"fmt"
	"slices"
	"time"

	"github.com/jackc/pgx/v5"

	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/logres/internal/platform/shared/repocommon"
)

// NoClient, as a Query's ClientID, searches the records that have no client:
// the platform's own events and jobs, which carry keys like any other. The
// choice is explicit: an empty ClientID is still refused.
const NoClient = "none"

// Query is a search of the key tables: records of one or more clients (or, with
// NoClient, of none) whose declared key has this value. A key search needs
// that choice, and may cover the whole retention (Since and Until only narrow
// it).
type Query struct {
	// ClientID is a single client's id, or NoClient.
	ClientID string
	// ClientIDs selects one or more clients (or NoClient). When non-empty it
	// takes precedence over ClientID.
	ClientIDs []string
	Key       string
	Value     string
	// Since keeps matches created at or after it; Until keeps those before it.
	Since, Until *time.Time
	// Limit caps the matches; zero or more than MaxMatches is MaxMatches.
	Limit int
}

// Hit is one record a key row points at: its id and created_at, which with the
// id is the primary key of its read table.
type Hit struct {
	ID        string
	CreatedAt time.Time
}

// EffectiveClientIDs returns the deduplicated non-empty client ids targeted by
// q (ClientIDs when set, else ClientID).
func (q Query) EffectiveClientIDs() []string {
	if len(q.ClientIDs) > 0 {
		out := make([]string, 0, len(q.ClientIDs))
		for _, id := range q.ClientIDs {
			if id != "" && !slices.Contains(out, id) {
				out = append(out, id)
			}
		}
		return out
	}
	if q.ClientID != "" {
		return []string{q.ClientID}
	}
	return nil
}

// IncludesNoClient reports whether q targets client-less records (NoClient).
func (q Query) IncludesNoClient() bool {
	return slices.Contains(q.EffectiveClientIDs(), NoClient)
}

// Validate refuses a search with no client, key or value.
func (q Query) Validate() error {
	switch {
	case len(q.EffectiveClientIDs()) == 0:
		return usecase.Validation("CLIENT_REQUIRED", "a key search needs a client")
	case q.Key == "":
		return usecase.Validation("KEY_REQUIRED", "a key search needs a key")
	case q.Value == "":
		return usecase.Validation("VALUE_REQUIRED", "a key search needs a value")
	}
	return nil
}

// CheckScope refuses any client outside accessibleClientIDs (nil: no scoping,
// an anchor). It is a refusal, not an empty list, so a caller cannot tell a
// client it may not see from one with no matches. NoClient is open to every
// caller here: which client-less records a scoped caller may see is the read
// tables' own rule, applied when the matches are read.
func (q Query) CheckScope(accessibleClientIDs *[]string) error {
	if accessibleClientIDs == nil {
		return nil
	}
	for _, id := range q.EffectiveClientIDs() {
		if id == NoClient {
			continue
		}
		if !slices.Contains(*accessibleClientIDs, id) {
			return usecase.Authorization("SCOPE_FORBIDDEN", "no access to this client")
		}
	}
	return nil
}

// EffectiveLimit returns the clamped query limit: MaxMatches when Limit is
// non-positive or exceeds MaxMatches.
func (q Query) EffectiveLimit() int {
	if q.Limit <= 0 || q.Limit > MaxMatches {
		return MaxMatches
	}
	return q.Limit
}

// Querier is what Hits reads through: a pool or a transaction.
type Querier interface {
	Query(ctx context.Context, sql string, args ...any) (pgx.Rows, error)
}

// MappedClientIDs translates EffectiveClientIDs to the values stored in the key
// tables (NoClient becomes the empty string).
func (q Query) MappedClientIDs() []string {
	ids := q.EffectiveClientIDs()
	out := make([]string, len(ids))
	for i, id := range ids {
		if id == NoClient {
			out[i] = ""
		} else {
			out[i] = id
		}
	}
	return out
}

// FilterClientIDs adds a WHERE condition matching column against ids, treating
// NoClient as column IS NULL. When NoClient is absent it delegates to f.Any so
// existing queries are unchanged.
func FilterClientIDs(f *repocommon.Filter, column string, ids []string) {
	if len(ids) == 0 {
		return
	}
	if !slices.Contains(ids, NoClient) {
		f.Any(column, ids)
		return
	}
	real := make([]string, 0, len(ids))
	for _, id := range ids {
		if id != NoClient && id != "" {
			real = append(real, id)
		}
	}
	if len(real) == 0 {
		f.Cond(column + " IS NULL")
		return
	}
	f.Clause("("+column+" IS NULL OR "+column+" = ANY($%d))", real)
}

// Hits reads the matches of q from table (msg_event_search_keys with idCol event_id,
// or msg_dispatch_job_search_keys with job_id), newest first. capped reports that
// there were more than the limit, so the page can say it shows the newest
// ones. The index (client_id, key, value, created_at DESC, id) answers it.
func (q Query) Hits(ctx context.Context, db Querier, table, idCol string) ([]Hit, bool, error) {
	if err := q.Validate(); err != nil {
		return nil, false, err
	}
	var f repocommon.Filter
	// The key tables store a record with no client as the empty string.
	clients := q.MappedClientIDs()
	if len(clients) == 1 {
		f.Eq("client_id", clients[0])
	} else {
		f.Any("client_id", clients)
	}
	f.Eq("key", q.Key)
	f.Eq("value", q.Value)
	if q.Since != nil {
		f.Clause("created_at >= $%d", *q.Since)
	}
	if q.Until != nil {
		f.Clause("created_at < $%d", *q.Until)
	}
	limit := q.EffectiveLimit()
	sql := fmt.Sprintf(`SELECT %s, created_at FROM %s`, idCol, table) + f.Where() +
		fmt.Sprintf(` ORDER BY created_at DESC, %s DESC LIMIT $%d`, idCol, f.Arg(limit+1))
	rows, err := db.Query(ctx, sql, f.Args()...)
	if err != nil {
		return nil, false, fmt.Errorf("key search: %w", err)
	}
	hits, err := pgx.CollectRows(rows, func(r pgx.CollectableRow) (Hit, error) {
		var h Hit
		err := r.Scan(&h.ID, &h.CreatedAt)
		return h, err
	})
	if err != nil {
		return nil, false, fmt.Errorf("key search: %w", err)
	}
	if len(hits) > limit {
		return hits[:limit], true, nil
	}
	return hits, false, nil
}
