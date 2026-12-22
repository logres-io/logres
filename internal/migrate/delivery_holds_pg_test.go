//go:build integration

package migrate_test

import (
	"context"
	"testing"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/migrate"
)

// Migration 205 starts a hold for what is held already, and moves only the
// subscriptions on the old default age to the new one.
func TestMigration205_DeliveryHoldsAndDefaultAge(t *testing.T) {
	ctx := context.Background()
	p := emptyDB(t, "mig205_holds")
	require.NoError(t, migrate.UpTo(ctx, p, 204))
	_, err := p.Exec(ctx, `
		INSERT INTO msg_subscriptions (id, code, name, target, status, mode, source, max_age_seconds)
		VALUES ('sub_default', 'a', 'a', 'https://acme.test', 'PAUSED', 'IMMEDIATE', 'UI', 86400),
		       ('sub_chosen',  'b', 'b', 'https://acme.test', 'ACTIVE', 'IMMEDIATE', 'UI', 3600)`)
	require.NoError(t, err)

	require.NoError(t, migrate.Run(ctx, p))

	ages := map[string]int{}
	rows, err := p.Query(ctx, `SELECT id, max_age_seconds FROM msg_subscriptions WHERE id IN ('sub_default', 'sub_chosen')`)
	require.NoError(t, err)
	for rows.Next() {
		var id string
		var age int
		require.NoError(t, rows.Scan(&id, &age))
		ages[id] = age
	}
	require.NoError(t, rows.Err())
	assert.Equal(t, map[string]int{"sub_default": 259200, "sub_chosen": 3600}, ages)

	var held []string
	require.NoError(t, p.QueryRow(ctx,
		`SELECT array_agg(target_id::text) FROM msg_delivery_holds WHERE kind = 'SUBSCRIPTION' AND ended_at IS NULL`).Scan(&held))
	assert.Equal(t, []string{"sub_default"}, held)
}
