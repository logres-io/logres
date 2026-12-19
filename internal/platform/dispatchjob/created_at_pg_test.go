//go:build integration

package dispatchjob_test

import (
	"context"
	"strings"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/dispatchjob"
	"github.com/logres-io/logres/internal/testpg"
	"github.com/logres-io/logres/internal/tsid"
)

// counterValue reads a counter of dispatchjob.MetricsRegistry (summed over its
// labels).
func counterValue(t *testing.T, name string) float64 {
	t.Helper()
	families, err := dispatchjob.MetricsRegistry.Gather()
	require.NoError(t, err)
	var v float64
	for _, f := range families {
		if f.GetName() != name {
			continue
		}
		for _, m := range f.GetMetric() {
			v += m.GetCounter().GetValue()
		}
	}
	return v
}

// StampCreatedAt reads the partitions from the catalog: a TSID minted now is
// held by them and gives the job its time; one from two years ago is not.
func TestStampCreatedAt_ReadsThePartitions(t *testing.T) {
	ctx := context.Background()
	repo := dispatchjob.NewRepository(testpg.Pool(t))
	now := tsid.GenerateUntyped()
	old := tsid.FromLong(time.Now().AddDate(-2, 0, 0).UnixMilli() << 22)
	jobs := []dispatchjob.DispatchJob{{ID: now}, {ID: old}}

	before := counterValue(t, "fc_dispatch_job_id_time_fallback_total")
	repo.StampCreatedAt(ctx, jobs)
	at, ok := dispatchjob.IDTime(now)
	require.True(t, ok)
	assert.Equal(t, at, jobs[0].CreatedAt)
	assert.True(t, jobs[1].CreatedAt.IsZero(), "no partition holds it: arrival time")
	assert.Equal(t, before+1, counterValue(t, "fc_dispatch_job_id_time_fallback_total"))
}

// Two producers minting the same TSID in the same millisecond: the second job
// meets the first's (id, created_at); it differs, so it is created at its
// arrival time instead, and counted.
func TestInsertBatchKeyed_IDCollisionIsCounted(t *testing.T) {
	ctx := context.Background()
	repo := dispatchjob.NewRepository(testpg.Pool(t))
	code := "djcollide:" + strings.ToLower(tsid.GenerateUntyped()) + ":job"
	id := tsid.GenerateUntyped()

	first := []dispatchjob.DispatchJob{newJob(nil)}
	first[0].ID, first[0].Code = id, code
	repo.StampCreatedAt(ctx, first)
	_, err := repo.InsertBatchKeyed(ctx, first)
	require.NoError(t, err)

	before := counterValue(t, "fc_dispatch_job_id_collision_total")
	resend := []dispatchjob.DispatchJob{newJob(nil)}
	resend[0].ID, resend[0].Code = id, code
	repo.StampCreatedAt(ctx, resend)
	ids, err := repo.InsertBatchKeyed(ctx, resend)
	require.NoError(t, err)
	assert.Equal(t, []string{id}, ids)
	assert.Equal(t, before, counterValue(t, "fc_dispatch_job_id_collision_total"), "the same job sent again is no collision")

	other := []dispatchjob.DispatchJob{newJob(nil)}
	other[0].ID, other[0].Code = id, code+":other"
	repo.StampCreatedAt(ctx, other)
	ids, err = repo.InsertBatchKeyed(ctx, other)
	require.NoError(t, err)
	assert.Equal(t, []string{id}, ids)
	assert.Equal(t, before+1, counterValue(t, "fc_dispatch_job_id_collision_total"), "another job under the same id")

	var n int
	require.NoError(t, testpg.Pool(t).QueryRow(ctx, `SELECT count(*) FROM msg_dispatch_jobs WHERE id = $1`, id).Scan(&n))
	assert.Equal(t, 2, n, "the other job is created, not lost")
}
