package searchkey

import (
	"testing"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/shared/repocommon"
)

func TestQuery_MultiClientValidateAndScope(t *testing.T) {
	q := Query{ClientIDs: []string{"clt_1", "clt_2", "clt_1"}, Key: "order", Value: "A-1"}
	require.NoError(t, q.Validate())
	assert.Equal(t, []string{"clt_1", "clt_2"}, q.EffectiveClientIDs())
	assert.False(t, q.IncludesNoClient())
	assert.Equal(t, []string{"clt_1", "clt_2"}, q.MappedClientIDs())

	scope := []string{"clt_1", "clt_2"}
	assert.NoError(t, q.CheckScope(&scope))

	narrow := []string{"clt_1"}
	assert.Error(t, q.CheckScope(&narrow))

	withNone := Query{ClientIDs: []string{"clt_1", NoClient}, Key: "order", Value: "A-1"}
	assert.True(t, withNone.IncludesNoClient())
	assert.Equal(t, []string{"clt_1", ""}, withNone.MappedClientIDs())
	assert.NoError(t, withNone.CheckScope(&narrow))
}

func TestFilterClientIDs(t *testing.T) {
	t.Run("plain ids", func(t *testing.T) {
		var f repocommon.Filter
		FilterClientIDs(&f, "client_id", []string{"clt_1", "clt_2"})
		assert.Equal(t, " WHERE client_id = ANY($1)", f.Where())
		assert.Equal(t, []any{[]string{"clt_1", "clt_2"}}, f.Args())
	})
	t.Run("only no client", func(t *testing.T) {
		var f repocommon.Filter
		FilterClientIDs(&f, "client_id", []string{NoClient})
		assert.Equal(t, " WHERE client_id IS NULL", f.Where())
		assert.Empty(t, f.Args())
	})
	t.Run("mixed no client and real ids", func(t *testing.T) {
		var f repocommon.Filter
		FilterClientIDs(&f, "client_id", []string{NoClient, "clt_1"})
		assert.Equal(t, " WHERE (client_id IS NULL OR client_id = ANY($1))", f.Where())
		assert.Equal(t, []any{[]string{"clt_1"}}, f.Args())
	})
}
