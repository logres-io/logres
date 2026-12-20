package tests

import (
	"context"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/go-sdk/cache/postgrescache"
	"github.com/logres-io/go-sdk/lock/postgreslock"
	"github.com/logres-io/go-sdk/outbox"
	"github.com/logres-io/go-sdk/tests/internal/pgtest"
	"github.com/logres-io/go-sdk/usecase"
	"github.com/logres-io/go-sdk/usecaseop"
	"github.com/logres-io/go-sdk/usecasepgx"
)

// Merged plans write each sub-plan's dispatch jobs immediately after that
// sub-plan's event (before its audit row), inheriting that sub-plan's event
// correlation ID when unset.
func TestPlanMergeOutboxOrderingAndCorrelationInheritance(t *testing.T) {
	pool, sink := setup(t)
	ctx := context.Background()

	ec1 := usecase.NewExecutionContext("prn_1")
	ec1.CorrelationID = "corr-step-1"
	ec2 := usecase.NewExecutionContext("prn_1")
	ec2.CorrelationID = "corr-step-2"

	t1 := &thing{ID: "thg_m1", Name: "first"}
	t2 := &thing{ID: "thg_m2", Name: "second"}
	ev1 := savedEvent(ec1, t1.ID)
	ev2 := savedEvent(ec2, t2.ID)

	j1 := outbox.NewDispatchJob("shop:first", "https://a.example.com/1").WithID("0DJ0000000031")
	j2 := outbox.NewDispatchJob("shop:second", "https://a.example.com/2").WithID("0DJ0000000032")

	compositeOp := usecaseop.Operation[saveThing, thingSaved]{
		Name:      "CompositeSave",
		Authorize: usecaseop.Public[saveThing],
		Execute: func(context.Context, saveThing, usecase.ExecutionContext) (usecaseop.Plan[thingSaved], error) {
			p1 := usecaseop.Save(t1, thingRepo{}, ev1).Dispatch(j1)
			p2 := usecaseop.Save(t2, thingRepo{}, ev2).Dispatch(j2)
			return p1.Merge(p2), nil
		},
	}

	gotEv, err := usecaseop.Run(ctx, usecasepgx.New(pool, sink), compositeOp, saveThing{Name: "both"}, ec1)
	require.NoError(t, err)
	assert.Equal(t, ev1.EventID(), gotEv.EventID())
	assert.Equal(t, 2, countThings(t, pool))

	rows := pgtest.OutboxRows(t, pool)
	require.Equal(t, []string{
		"EVENT", "DISPATCH_JOB", "AUDIT_LOG",
		"EVENT", "DISPATCH_JOB", "AUDIT_LOG",
	}, types(rows))

	assert.Equal(t, ev1.EventID(), rows[0].ID)
	assert.Equal(t, "0DJ0000000031", rows[1].ID)
	assert.Equal(t, "corr-step-1", payloadOf(t, rows[1])["correlationId"])

	assert.Equal(t, ev2.EventID(), rows[3].ID)
	assert.Equal(t, "0DJ0000000032", rows[4].ID)
	assert.Equal(t, "corr-step-2", payloadOf(t, rows[4])["correlationId"])
}

func TestPostgresLockAndCacheSchemaQualifiedDDLAndDBClockTTL(t *testing.T) {
	pool := pgtest.Schema(t)
	ctx := context.Background()

	_, err := pool.Exec(ctx, `CREATE SCHEMA custom_infra`)
	require.NoError(t, err)

	// 1. postgreslock with schema.table + DB-side NOW() + interval TTL.
	const lockTable = "custom_infra.service_locks"
	require.NoError(t, postgreslock.InitSchemaWithTable(ctx, pool, lockTable))
	lp := postgreslock.WithTable(pool, lockTable)

	h1, err := lp.Acquire(ctx, "job:alpha", 30*time.Second)
	require.NoError(t, err)
	require.NotNil(t, h1)

	contended, err := lp.Acquire(ctx, "job:alpha", 30*time.Second)
	require.NoError(t, err)
	assert.Nil(t, contended)

	require.NoError(t, h1.Release(ctx))

	// Short TTL expiry driven by PostgreSQL clock.
	hShort, err := lp.Acquire(ctx, "job:ephemeral", 15*time.Millisecond)
	require.NoError(t, err)
	require.NotNil(t, hShort)
	time.Sleep(30 * time.Millisecond)

	reclaimed, err := lp.Acquire(ctx, "job:ephemeral", 30*time.Second)
	require.NoError(t, err)
	require.NotNil(t, reclaimed)
	require.NoError(t, reclaimed.Release(ctx))

	// 2. postgrescache with schema.table + DB-side NOW() + interval TTL.
	const cacheTable = "custom_infra.service_cache"
	require.NoError(t, postgrescache.InitSchemaWithTable(ctx, pool, cacheTable))
	cp := postgrescache.WithTable(pool, cacheTable)

	require.NoError(t, cp.SetBytes(ctx, "k1", []byte("hello"), 30*time.Second))
	val, ok, err := cp.GetBytes(ctx, "k1")
	require.NoError(t, err)
	require.True(t, ok)
	assert.Equal(t, []byte("hello"), val)

	require.NoError(t, cp.SetBytes(ctx, "k_short", []byte("bye"), 15*time.Millisecond))
	time.Sleep(30 * time.Millisecond)
	_, ok, err = cp.GetBytes(ctx, "k_short")
	require.NoError(t, err)
	assert.False(t, ok)

	reaped, err := cp.ReapExpired(ctx)
	require.NoError(t, err)
	assert.Equal(t, int64(1), reaped)
}
