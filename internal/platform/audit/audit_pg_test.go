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

func TestEffectiveRetentionYears_EnforcesSevenYearMinimumAndNeverDropsByDefault(t *testing.T) {
	now := time.Date(2030, 6, 15, 12, 0, 0, 0, time.UTC)

	assert.Zero(t, audit.EffectiveRetentionYears(0))
	assert.Zero(t, audit.EffectiveRetentionYears(-5))
	_, ok := audit.EffectiveCutoff(now, 0)
	assert.False(t, ok, "default retention <= 0 never drops audit partitions")

	// Configured < 7 years is clamped to 7 years.
	assert.Equal(t, audit.MinAuditRetentionYears, audit.EffectiveRetentionYears(1))
	assert.Equal(t, audit.MinAuditRetentionYears, audit.EffectiveRetentionYears(6))
	cutoff, ok := audit.EffectiveCutoff(now, 3)
	require.True(t, ok)
	assert.Equal(t, time.Date(2023, 6, 15, 12, 0, 0, 0, time.UTC), cutoff)

	// Configured >= 7 years is honoured as-is.
	assert.Equal(t, 10, audit.EffectiveRetentionYears(10))
	cutoff10, ok := audit.EffectiveCutoff(now, 10)
	require.True(t, ok)
	assert.Equal(t, time.Date(2020, 6, 15, 12, 0, 0, 0, time.UTC), cutoff10)
}

func TestYearlyPartitions_EnsureAndDropOlderThan(t *testing.T) {
	ctx := context.Background()
	pool := testpg.ScratchDB(t, "aud_part_maint")
	repo := audit.NewRepository(pool)

	// Create historical 2018 and 2022 partitions plus a future year.
	require.NoError(t, repo.EnsureYearlyPartition(ctx, time.Date(2018, 5, 1, 0, 0, 0, 0, time.UTC)))
	require.NoError(t, repo.EnsureYearlyPartition(ctx, time.Date(2022, 5, 1, 0, 0, 0, 0, time.UTC)))
	// Idempotent second call.
	require.NoError(t, repo.EnsureYearlyPartition(ctx, time.Date(2018, 11, 1, 0, 0, 0, 0, time.UTC)))

	require.NoError(t, repo.InsertBatch(ctx, []*audit.Log{
		{
			ID: "aud_2018_row00001", EntityType: "PartitionTest", EntityID: "e1",
			Operation: "CREATE", PerformedAt: time.Date(2018, 7, 1, 0, 0, 0, 0, time.UTC),
		},
		{
			ID: "aud_2022_row00001", EntityType: "PartitionTest", EntityID: "e2",
			Operation: "CREATE", PerformedAt: time.Date(2022, 7, 1, 0, 0, 0, 0, time.UTC),
		},
	}))

	// Cutoff at 2020-01-01 drops aud_logs_2018 (exclusive end 2019-01-01 <= 2020-01-01)
	// while keeping aud_logs_2022, current-year partitions, and aud_logs_default.
	dropped, err := repo.DropPartitionsOlderThan(ctx, time.Date(2020, 1, 1, 0, 0, 0, 0, time.UTC))
	require.NoError(t, err)
	assert.Contains(t, dropped, "aud_logs_2018")
	assert.NotContains(t, dropped, "aud_logs_2022")
	assert.NotContains(t, dropped, "aud_logs_default")

	var defExists bool
	require.NoError(t, pool.QueryRow(ctx,
		`SELECT EXISTS (SELECT 1 FROM pg_class WHERE relname = 'aud_logs_default' AND relnamespace = current_schema()::regnamespace)`).Scan(&defExists))
	assert.True(t, defExists, "DEFAULT partition is never dropped")

	found2018, err := repo.FindByID(ctx, "aud_2018_row00001")
	require.NoError(t, err)
	assert.Nil(t, found2018)

	found2022, err := repo.FindByID(ctx, "aud_2022_row00001")
	require.NoError(t, err)
	require.NotNil(t, found2022)
}
