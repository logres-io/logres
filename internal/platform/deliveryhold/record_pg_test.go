//go:build integration

package deliveryhold_test

import (
	"context"
	"testing"

	"github.com/jackc/pgx/v5"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/go-sdk/usecasepgx"
	"github.com/logres-io/logres/internal/platform/connection"
	"github.com/logres-io/logres/internal/platform/dispatchpool"
	"github.com/logres-io/logres/internal/platform/subscription"
	"github.com/logres-io/logres/internal/testpg"
)

func TestMain(m *testing.M) { testpg.RunMain(m) }

// Saving a subscription, connection or pool that delivers nothing starts one
// hold however often it is saved; saving it ACTIVE again, or deleting it, ends
// that hold.
func TestSavingAStatusRecordsTheHold(t *testing.T) {
	ctx := context.Background()
	pool := testpg.Pool(t)

	conn := connection.New("hold-conn", "Hold", "")
	sub := subscription.New("hold:sub:a:b", "Hold", "https://acme.test/hook")
	dp := dispatchpool.New("hold-pool", "Hold")
	subs, conns, pools := subscription.NewRepository(pool), connection.NewRepository(pool), dispatchpool.NewRepository(pool)

	for name, c := range map[string]struct {
		id           string
		hold, resume func()
		save, remove func(*usecasepgx.DbTx) error
	}{
		"SUBSCRIPTION": {
			sub.ID, func() { sub.Status = subscription.StatusPaused }, func() { sub.Status = subscription.StatusActive },
			func(tx *usecasepgx.DbTx) error { return subs.Persist(ctx, sub, tx) },
			func(tx *usecasepgx.DbTx) error { return subs.Delete(ctx, sub, tx) },
		},
		"CONNECTION": {
			conn.ID, func() { conn.Status = connection.StatusPaused }, func() { conn.Status = connection.StatusActive },
			func(tx *usecasepgx.DbTx) error { return conns.Persist(ctx, conn, tx) },
			func(tx *usecasepgx.DbTx) error { return conns.Delete(ctx, conn, tx) },
		},
		"POOL": {
			dp.ID, func() { dp.Status = dispatchpool.StatusSuspended }, func() { dp.Status = dispatchpool.StatusActive },
			func(tx *usecasepgx.DbTx) error { return pools.Persist(ctx, dp, tx) },
			func(tx *usecasepgx.DbTx) error { return pools.Delete(ctx, dp, tx) },
		},
	} {
		t.Run(name, func(t *testing.T) {
			run := func(f func(*usecasepgx.DbTx) error) {
				t.Helper()
				require.NoError(t, pgx.BeginFunc(ctx, pool, func(tx pgx.Tx) error { return f(usecasepgx.WrapTxForBootstrap(tx)) }))
			}
			holds := func(ended, open int) {
				t.Helper()
				var e, o int
				require.NoError(t, pool.QueryRow(ctx,
					`SELECT count(ended_at), count(*) - count(ended_at) FROM msg_delivery_holds WHERE kind = $1 AND target_id = $2`,
					name, c.id).Scan(&e, &o))
				assert.Equal(t, [2]int{ended, open}, [2]int{e, o}, "ended and open holds")
			}
			run(c.save)
			holds(0, 0)
			c.hold()
			run(c.save)
			run(c.save)
			holds(0, 1)
			c.resume()
			run(c.save)
			holds(1, 0)
			c.hold()
			run(c.save)
			holds(1, 1)
			run(c.remove)
			holds(2, 0)
		})
	}
}
