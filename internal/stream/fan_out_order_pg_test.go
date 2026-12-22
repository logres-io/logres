//go:build integration

package stream

import (
	"context"
	"slices"
	"testing"
	"time"

	"github.com/jackc/pgx/v5"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/testpg"
)

// Events of one millisecond are fanned out in id order: the job ids minted here
// are the scheduler's tie-break within a group. The events are stored in the
// opposite order, which is the order an unordered claim tends to return.
func TestFanOut_OrdersEventsOfOneMillisecondByID(t *testing.T) {
	ctx := context.Background()
	pool := testpg.ScratchDB(t, "fanout_order")

	insertActiveSubscription(t, pool, "sub_fo_ord", "fo-ord", "fanout:ord:evt", nil)
	at := time.Now().UTC().Truncate(time.Millisecond)
	ids := []string{"evt_fo_ord_1", "evt_fo_ord_2", "evt_fo_ord_3", "evt_fo_ord_4", "evt_fo_ord_5"}
	for _, id := range slices.Backward(ids) {
		_, err := pool.Exec(ctx,
			`INSERT INTO msg_events (id, type, source, time, created_at)
			 VALUES ($1, 'fanout:ord:evt', 'test://fanout', $2, $2)`, id, at)
		require.NoError(t, err)
	}

	n, err := NewFanOut(pool).step(ctx, 10)
	require.NoError(t, err)
	require.Equal(t, len(ids), n)

	rows, err := pool.Query(ctx, `SELECT event_id FROM msg_dispatch_jobs ORDER BY id`)
	require.NoError(t, err)
	got, err := pgx.CollectRows(rows, pgx.RowTo[string])
	require.NoError(t, err)
	assert.Equal(t, ids, got)
}
