//go:build integration

package audit_test

import (
	"context"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/audit"
	"github.com/logres-io/logres/internal/testpg"
)

func TestMain(m *testing.M) { testpg.RunMain(m) }

func mkLog(id string) *audit.Log {
	return &audit.Log{
		ID: id, EntityType: "BatchTest", EntityID: "ent-1", Operation: "CREATE",
		OperationJSON: []byte(`{"k":"v"}`), PerformedAt: time.Now().UTC(),
	}
}

// TestInsertBatch_SingleRoundTripAndAllOrNothing pins the batched audit
// insert: rows land together, and a mid-batch failure (duplicate PK) rolls
// the whole batch back — previously each row auto-committed individually,
// so a failure left a partial prefix behind.
func TestInsertBatch_SingleRoundTripAndAllOrNothing(t *testing.T) {
	ctx := context.Background()
	pool := testpg.Pool(t)
	repo := audit.NewRepository(pool)

	require.NoError(t, repo.InsertBatch(ctx, []*audit.Log{
		mkLog("audbatchtest00001"), mkLog("audbatchtest00002"),
	}))

	count := func() int {
		var n int
		require.NoError(t, pool.QueryRow(ctx,
			`SELECT COUNT(*) FROM aud_logs WHERE entity_type = 'BatchTest'`).Scan(&n))
		return n
	}
	require.Equal(t, 2, count())

	// Duplicate PK mid-batch: nothing from this batch may land.
	err := repo.InsertBatch(ctx, []*audit.Log{
		mkLog("audbatchtest00003"),
		mkLog("audbatchtest00001"), // PK collision
	})
	require.Error(t, err)
	assert.Equal(t, 2, count(), "failed batch must be all-or-nothing")

	// Empty batch is a no-op.
	require.NoError(t, repo.InsertBatch(ctx, nil))
}

// TestFindWithCursor_EntityPrincipalAndInvolving pins the entity-id,
// acting-principal and "involving" (entity OR principal) filters, newest first.
func TestFindWithCursor_EntityPrincipalAndInvolving(t *testing.T) {
	ctx := context.Background()
	pool := testpg.Pool(t)
	repo := audit.NewRepository(pool)

	base := time.Now().UTC().Add(-time.Hour)
	user, admin := "prn_involvtest01", "prn_involvtest02"
	mk := func(id, entityID string, principal *string, minutes int) *audit.Log {
		return &audit.Log{
			ID: id, EntityType: "InvolvingTest", EntityID: entityID, Operation: "Op",
			PrincipalID: principal, PerformedAt: base.Add(time.Duration(minutes) * time.Minute),
		}
	}
	require.NoError(t, repo.InsertBatch(ctx, []*audit.Log{
		mk("audinvolvtest0001", user, &admin, 1),             // admin changed the user
		mk("audinvolvtest0002", "rol_involvtest", &user, 2),  // the user changed a role
		mk("audinvolvtest0003", "rol_involvtest", &admin, 3), // unrelated to the user
		mk("audinvolvtest0004", user, &user, 4),              // the user changed themself
	}))
	ids := func(p audit.CursorFilterParams) []string {
		t.Helper()
		p.Limit = 50
		rows, err := repo.FindWithCursor(ctx, p)
		require.NoError(t, err)
		var out []string
		for _, r := range rows {
			if r.EntityType == "InvolvingTest" {
				out = append(out, r.ID)
			}
		}
		return out
	}

	assert.Equal(t, []string{"audinvolvtest0004", "audinvolvtest0001"}, ids(audit.CursorFilterParams{EntityID: &user}))
	assert.Equal(t, []string{"audinvolvtest0004", "audinvolvtest0002"}, ids(audit.CursorFilterParams{PrincipalID: &user}))
	assert.Equal(t, []string{"audinvolvtest0004", "audinvolvtest0002", "audinvolvtest0001"}, ids(audit.CursorFilterParams{Involving: &user}))
	// Involving still combines with the other filters.
	op := "Nope"
	assert.Empty(t, ids(audit.CursorFilterParams{Involving: &user, Operation: &op}))
}
