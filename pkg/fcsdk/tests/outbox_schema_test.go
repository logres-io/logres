package tests

import (
	"context"
	"testing"

	"github.com/jackc/pgx/v5/pgxpool"
	"github.com/jackc/pgx/v5/stdlib"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/go-sdk/outboxpgx"
	"github.com/logres-io/go-sdk/outboxsql"
	"github.com/logres-io/go-sdk/tests/internal/pgtest"
)

// ageIndex reports whether outbox_messages has a valid idx_outbox_messages_pending_age.
func ageIndex(t *testing.T, p *pgxpool.Pool) bool {
	t.Helper()
	var valid bool
	err := p.QueryRow(context.Background(), `
SELECT COALESCE(bool_and(i.indisvalid), false) FROM pg_index i JOIN pg_class c ON c.oid = i.indexrelid
 WHERE i.indrelid = to_regclass('outbox_messages') AND c.relname = 'idx_outbox_messages_pending_age'`).Scan(&valid)
	require.NoError(t, err)
	return valid
}

// InitSchema builds the oldest-first claim index with a new table and leaves an existing table
// alone (a build on a large table is the operator's call); both Go helpers.
func TestInitSchemaBuildsTheAgeIndexWithANewTable(t *testing.T) {
	ctx := context.Background()
	p := pgtest.Schema(t) // the table, made by outboxpgx.InitSchema
	assert.True(t, ageIndex(t, p), "outboxpgx: a new table gets it")

	_, err := p.Exec(ctx, `DROP INDEX idx_outbox_messages_pending_age`)
	require.NoError(t, err)
	require.NoError(t, outboxpgx.InitSchema(ctx, p))
	assert.False(t, ageIndex(t, p), "outboxpgx: an existing table is left alone")

	_, err = p.Exec(ctx, `DROP TABLE outbox_messages`)
	require.NoError(t, err)
	db := stdlib.OpenDBFromPool(p)
	defer func() { _ = db.Close() }()
	require.NoError(t, outboxsql.InitSchema(ctx, db, outboxsql.DialectPostgres))
	assert.True(t, ageIndex(t, p), "outboxsql: a new table gets it")
	require.NoError(t, outboxsql.InitSchema(ctx, db, outboxsql.DialectPostgres), "a second run")
	assert.True(t, ageIndex(t, p))
}
