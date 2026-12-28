package audit

import (
	"context"

	"github.com/logres-io/logres/internal/platform/shared/storable"
)

// Problem says why no table can hold the entry's fields, or "". The operation
// data is not looked at (NotStorable).
func (l *Log) Problem() string {
	return storable.Problem(
		storable.Text{Name: "entityType", Value: l.EntityType, Most: 100},
		storable.Text{Name: "entityId", Value: l.EntityID, Most: 100},
		storable.Text{Name: "operation", Value: l.Operation, Most: 100},
		storable.Text{Name: "principalId", Value: storable.Deref(l.PrincipalID), Most: 100},
	)
}

// NotStorable says, after InsertBatch of logs failed with cause (and stored
// nothing), why PostgreSQL cannot keep each entry's operation data, "" for one
// it can. It is nil when no entry's data is to blame.
func (r *Repository) NotStorable(ctx context.Context, logs []*Log, cause error) []string {
	docs := make([]string, len(logs))
	for i, l := range logs {
		if docs[i] = string(l.OperationJSON); docs[i] == "" {
			docs[i] = "null"
		}
	}
	return storable.NotJSONB(ctx, r.pool, cause, docs)
}
