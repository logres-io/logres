package sdk

import (
	"testing"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/platform/dispatchjob"
)

// A job created without a source (absent, null or blank) is stored as
// unknown; a source that is given is kept as sent. Both the batch and the
// singular create build the job through jobFromItem (owner ruling 2026-12-15).
func TestJobFromItem_AMissingSourceIsUnknown(t *testing.T) {
	str := func(s string) *string { return &s }
	for _, c := range []struct {
		name  string
		given *string
		want  string
	}{
		{"absent", nil, dispatchjob.UnknownSource},
		{"empty", str(""), dispatchjob.UnknownSource},
		{"blank", str("  "), dispatchjob.UnknownSource},
		{"given", str("orders"), "orders"},
	} {
		j, err := jobFromItem(BatchItem{Code: "orders:sales:order:export", TargetURL: "https://example.test/hook", Source: c.given})
		require.NoError(t, err, c.name)
		require.NotNil(t, j.Source, c.name)
		assert.Equal(t, c.want, *j.Source, c.name)
	}
	assert.Equal(t, "unknown", dispatchjob.UnknownSource)
}
