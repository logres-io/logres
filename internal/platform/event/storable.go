package event

import (
	"context"
	"errors"
	"fmt"

	"github.com/logres-io/logres/internal/platform/shared/storable"
)

// ErrNotStorable is why Ingest refuses an event whose data PostgreSQL cannot
// keep as JSONB: a \u0000, half a surrogate pair, a number out of range. It is
// permanent: the same event is refused again.
var ErrNotStorable = errors.New("the data cannot be stored")

// Problem says why no table can hold the event's fields, or "". A caller that
// stores several events checks each, because one that PostgreSQL refuses fails
// the statement batch they are all in. The data is not looked at (Ingest).
func (e *Event) Problem() string {
	if p := storable.Problem(
		storable.Text{Name: "id", Value: e.ID, Most: 13},
		storable.Text{Name: "specVersion", Value: e.SpecVersion, Most: 20},
		storable.Text{Name: "type", Value: e.Type, Most: 200},
		storable.Text{Name: "source", Value: e.Source, Most: 500},
		storable.Text{Name: "subject", Value: e.Subject, Most: 500},
		storable.Text{Name: "deduplicationId", Value: e.DeduplicationID, Most: 200},
		storable.Text{Name: "clientId", Value: deref(e.ClientID), Most: 17},
		storable.Text{Name: "messageGroup", Value: deref(e.MessageGroup), Most: 200},
		storable.Text{Name: "correlationId", Value: deref(e.CorrelationID), Most: 100},
		storable.Text{Name: "causationId", Value: deref(e.CausationID), Most: 100},
	); p != "" {
		return p
	}
	if p := storable.CodeProblem("type", e.Type); p != "" {
		return p
	}
	for i, c := range e.Context {
		if storable.HasNUL(c.Key) || storable.HasNUL(c.Value) {
			return fmt.Sprintf("contextData[%d] contains a NUL character", i)
		}
	}
	return ""
}

// NotStorable is, after an insert of events failed with cause, per event nil
// or an error wrapping ErrNotStorable. It is nil when no event's data is to
// blame. The insert stored nothing (a batch is one transaction), so the caller
// may store the others.
func (r *Repository) NotStorable(ctx context.Context, events []Event, cause error) []error {
	if cause == nil || r.store != nil {
		return nil
	}
	docs := make([]string, len(events))
	for i := range events {
		docs[i] = string(eventData(events[i].Data))
	}
	why := storable.NotJSONB(ctx, r.pool, cause, docs)
	if why == nil {
		return nil
	}
	refused := make([]error, len(events))
	for i, w := range why {
		if w != "" {
			refused[i] = fmt.Errorf("%w: %s", ErrNotStorable, w)
		}
	}
	return refused
}

// ingestOthers is Ingest of the events that are not refused.
func (r *Repository) ingestOthers(ctx context.Context, events []Event, refused []error) (IngestResult, error) {
	res := IngestResult{Refused: refused}
	var rest []Event
	var at []int
	for i := range events {
		if refused[i] == nil {
			rest, at = append(rest, events[i]), append(at, i)
		}
	}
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
