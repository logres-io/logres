package postgrescache

import (
	"context"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"
)

func TestValidateAndRenderCreateTableSQL(t *testing.T) {
	t.Parallel()

	ddl, err := renderCreateTableSQL(DefaultTable)
	require.NoError(t, err)
	assert.Contains(t, ddl, "CREATE TABLE IF NOT EXISTS fc_cache (")
	assert.Contains(t, ddl, "CREATE INDEX IF NOT EXISTS fc_cache_expires_at_idx ON fc_cache (expires_at);")

	// Schema-qualified table strips "schema." prefix from the index identifier.
	schemaDDL, err := renderCreateTableSQL("app_cache.kv_entries")
	require.NoError(t, err)
	assert.Contains(t, schemaDDL, "CREATE TABLE IF NOT EXISTS app_cache.kv_entries (")
	assert.Contains(t, schemaDDL, "CREATE INDEX IF NOT EXISTS kv_entries_expires_at_idx ON app_cache.kv_entries (expires_at);")
	assert.NotContains(t, schemaDDL, "INDEX IF NOT EXISTS app_cache.")

	invalidNames := []string{
		"",
		"9cache",
		"fc-cache",
		"a.b.c",
		"schema.",
		".table",
		"fc_cache; DROP TABLE fc_cache;--",
		`public."fc_cache"`,
		"fc cache",
	}
	for _, bad := range invalidNames {
		_, err := renderCreateTableSQL(bad)
		require.ErrorIs(t, err, ErrInvalidTable, "table=%q", bad)

		require.ErrorIs(t, InitSchemaWithTable(context.Background(), nil, bad), ErrInvalidTable, "InitSchemaWithTable(%q)", bad)

		c := WithTable(nil, bad)
		_, _, err = c.GetBytes(context.Background(), "k")
		require.ErrorIs(t, err, ErrInvalidTable, "GetBytes(%q)", bad)

		err = c.SetBytes(context.Background(), "k", []byte("v"), time.Second)
		require.ErrorIs(t, err, ErrInvalidTable, "SetBytes(%q)", bad)

		err = c.Delete(context.Background(), "k")
		require.ErrorIs(t, err, ErrInvalidTable, "Delete(%q)", bad)

		_, err = c.ReapExpired(context.Background())
		require.ErrorIs(t, err, ErrInvalidTable, "ReapExpired(%q)", bad)
	}
}
