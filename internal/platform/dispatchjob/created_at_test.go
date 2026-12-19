package dispatchjob

import (
	"context"
	"strings"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/tsid"
)

func TestIDTime(t *testing.T) {
	at := time.Date(2026, 12, 19, 10, 15, 2, 481_000_000, time.UTC)
	raw := tsid.FromLong(at.UnixMilli()<<22 | 0xABC<<10 | 0x155)

	got, ok := IDTime(raw)
	require.True(t, ok)
	assert.Equal(t, at, got, "the top 42 bits are Unix-epoch milliseconds")

	got, ok = IDTime("djb_" + raw)
	require.True(t, ok, "a typed id is read by its last 13 characters")
	assert.Equal(t, at, got)

	lower, ok := IDTime(strings.ToLower(raw))
	require.True(t, ok, "Crockford base-32 ignores case")
	assert.Equal(t, at, lower)

	minted := tsid.GenerateUntyped()
	got, ok = IDTime(minted)
	require.True(t, ok, "a platform-minted id is a TSID")
	assert.WithinDuration(t, time.Now(), got, 5*time.Second)

	for _, id := range []string{
		"",
		"short",
		raw + "0",        // 14 characters
		"G" + raw[1:],    // first character above F: no 64-bit TSID has one
		"0123456789ABU",  // U is not Crockford base-32
		"order-12345678", // an SDK's own id
		"djb_short",
	} {
		_, ok := IDTime(id)
		assert.False(t, ok, "%q is not a TSID", id)
	}
}

func TestCreatedAtWindowCovers(t *testing.T) {
	day := func(m time.Month) *time.Time { d := time.Date(2026, m, 1, 0, 0, 0, 0, time.UTC); return &d }
	w := &createdAtWindow{
		loaded: time.Now(),
		ranges: map[string][]timeRange{
			"msg_dispatch_jobs": {{lo: day(11), hi: day(12)}, {lo: day(12), hi: nil}},
			"msg_payloads":      {{lo: day(10), hi: day(12)}},
		},
	}
	in := w.holds
	assert.True(t, in(time.Date(2026, 11, 15, 0, 0, 0, 0, time.UTC)), "every table holds it")
	assert.True(t, in(*day(11)), "the lower bound is inclusive")
	assert.False(t, in(*day(12)), "msg_payloads ends at December")
	assert.False(t, in(time.Date(2026, 10, 15, 0, 0, 0, 0, time.UTC)), "msg_dispatch_jobs starts at November")
	assert.True(t, timeRange{}.holds(time.Unix(0, 0)), "a DEFAULT partition holds everything")

	var none *createdAtWindow
	_, err := none.covers(context.Background(), nil, time.Now())
	assert.Error(t, err, "no window: the job falls back to its arrival time")
}

func TestStampCreatedAt_NoDatabaseFallsBack(t *testing.T) {
	r := &Repository{window: &createdAtWindow{}}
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
