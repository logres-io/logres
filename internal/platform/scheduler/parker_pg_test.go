//go:build integration

package scheduler

import (
	"testing"
	"time"

	"github.com/prometheus/client_golang/prometheus"
	dto "github.com/prometheus/client_model/go"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/testpg"
)

func gaugeValue(t *testing.T, g prometheus.Gauge) float64 {
	t.Helper()
	var m dto.Metric
	require.NoError(t, g.Write(&m))
	return m.GetGauge().GetValue()
}

// The loop parks a backlog behind a pause once it reaches the threshold, only on the
// leader and only every parkInterval, and releases it on the next tick after the resume.
func TestParkerTick(t *testing.T) {
	ctx := t.Context()
	pool := testpg.ScratchDB(t, "parkertick")
	exec := func(sql string, args ...any) {
		t.Helper()
		_, err := pool.Exec(ctx, sql, args...)
		require.NoError(t, err)
	}
	parked := func() (n int) {
		t.Helper()
		require.NoError(t, pool.QueryRow(ctx, `SELECT count(*) FROM msg_dispatch_jobs WHERE parked AND status = 'PENDING'`).Scan(&n))
		return n
	}
	seed := func(from, to int) {
		t.Helper()
		exec(`INSERT INTO msg_dispatch_jobs (id, code, target_url, status, message_group, subscription_id, created_at, updated_at)
			SELECT 'pt' || lpad(n::text, 11, '0'), 'c', 'http://x', 'PENDING', 'g' || n % 3, 'sub_ptick', NOW(), NOW()
			  FROM generate_series($1::int, $2::int) n`, from, to)
	}
	exec(`INSERT INTO msg_subscriptions (id, code, name, target, status) VALUES ('sub_ptick', 'p:t', 'x', 'http://x', 'PAUSED')`)
	leader := false
	p := newParker(pool, 10)
	p.IsLeader = func() bool { return leader }

	seed(1, 9)
	leader = true
	p.tick(ctx)
	assert.Zero(t, parked(), "below the threshold nothing is written")

	seed(10, 25)
	p.tick(ctx)
	assert.Zero(t, parked(), "it looked less than parkInterval ago")

	leader, p.lastPark = false, time.Time{}
	p.tick(ctx)
	assert.Zero(t, parked(), "not the leader")

	leader = true
	p.tick(ctx)
	assert.Equal(t, 20, parked(), "full batches of the threshold; the rest stay")
	assert.InDelta(t, 20, gaugeValue(t, schedMetrics.parkedJobs), 0)

	exec(`UPDATE msg_subscriptions SET status = 'ACTIVE' WHERE id = 'sub_ptick'`)
	leader = false
	p.tick(ctx)
	assert.Equal(t, 20, parked(), "not the leader")
	leader = true
	p.tick(ctx)
	assert.Zero(t, parked())
	assert.InDelta(t, 0, gaugeValue(t, schedMetrics.parkedJobs), 0)
}
