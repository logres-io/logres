package dispatchjob

import (
	"context"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/shared/idtime"
	"github.com/logres-io/logres/internal/tsid"
)

// IDTime is idtime.Of (tested there); a job id reads as its TSID's time.
func TestIDTime(t *testing.T) {
	at := time.Date(2026, 12, 19, 10, 15, 2, 481_000_000, time.UTC)
	got, ok := IDTime(tsid.FromLong(at.UnixMilli() << 22))
	require.True(t, ok)
	assert.Equal(t, at, got)
	_, ok = IDTime("order-1")
	assert.False(t, ok)
}

func TestStampCreatedAt_NoDatabaseFallsBack(t *testing.T) {
	r := &Repository{window: idtime.NewWindow(createdAtTables...)}
	at := time.Now().Add(-time.Hour).Truncate(time.Millisecond).UTC()
	preset := time.Date(2026, 1, 2, 3, 4, 5, 0, time.UTC)
	jobs := []DispatchJob{
		{ID: tsid.FromLong(at.UnixMilli() << 22)},
		{ID: "order-1"},
		{ID: tsid.GenerateUntyped(), CreatedAt: preset},
	}
	r.StampCreatedAt(context.Background(), jobs)
	assert.True(t, jobs[0].CreatedAt.IsZero(), "partitions unknown: arrival time")
	assert.True(t, jobs[1].CreatedAt.IsZero(), "not a TSID: arrival time")
	assert.Equal(t, preset, jobs[2].CreatedAt, "a job with a created_at keeps it")

	var nilRepo *Repository
	nilRepo.StampCreatedAt(context.Background(), jobs) // no panic
}
