package server

import (
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore"
)

func TestParseMsgStoreConfig(t *testing.T) {
	t.Parallel()

	env := func(m map[string]string) func(string) string {
		return func(k string) string { return m[k] }
	}

	t.Run("defaults", func(t *testing.T) {
		t.Parallel()
		c, err := parseMsgStoreConfig(env(nil))
		require.NoError(t, err)
		assert.Equal(t, msgstore.DefaultConfig(), c)
		require.NoError(t, c.Validate())
	})

	t.Run("parses all fields", func(t *testing.T) {
		t.Parallel()
		c, err := parseMsgStoreConfig(env(map[string]string{
			"FC_MSG_STORE":                         " s3://cold-bucket/fc ",
			"FC_MSG_STORE_WAL":                     " s3://hot-bucket--use1-az4--x-s3/wal ",
			"FC_MSG_STORE_SYNC_INTERVAL_MS":        "5",
			"FC_MSG_STORE_SNAPSHOT_INTERVAL":       "30s",
			"FC_MSG_STORE_DEDUP_WINDOW":            "72h",
			"FC_MSG_STORE_RETENTION_DAYS":          "30",
			"FC_MSG_STORE_MAX_LIVE_JOBS":           "500000",
			"FC_MSG_STORE_PROJECTION_FLUSH_MS":     "100",
			"FC_MSG_STORE_RECORD_SUCCESS_ATTEMPTS": "false",
		}))
		require.NoError(t, err)
		assert.Equal(t, "s3://cold-bucket/fc", c.Store)
		assert.Equal(t, "s3://hot-bucket--use1-az4--x-s3/wal", c.WAL)
		assert.Equal(t, 5*time.Millisecond, c.SyncInterval)
		assert.Equal(t, 30*time.Second, c.SnapshotInterval)
		assert.Equal(t, 72*time.Hour, c.DedupWindow)
		assert.Equal(t, 30, c.RetentionDays)
		assert.Equal(t, 500_000, c.MaxLiveJobs)
		assert.Equal(t, 100*time.Millisecond, c.ProjectionFlush)
		assert.False(t, c.RecordSuccessAttempts)
		require.NoError(t, c.Validate())
	})

	t.Run("rejects malformed values", func(t *testing.T) {
		t.Parallel()
		_, err := parseMsgStoreConfig(env(map[string]string{
			"FC_MSG_STORE_SYNC_INTERVAL_MS":        "-1",
			"FC_MSG_STORE_SNAPSHOT_INTERVAL":       "notaduration",
			"FC_MSG_STORE_DEDUP_WINDOW":            "0s",
			"FC_MSG_STORE_RETENTION_DAYS":          "0",
			"FC_MSG_STORE_MAX_LIVE_JOBS":           "abc",
			"FC_MSG_STORE_PROJECTION_FLUSH_MS":     "0",
			"FC_MSG_STORE_RECORD_SUCCESS_ATTEMPTS": "maybe",
		}))
		require.Error(t, err)
	})
}
