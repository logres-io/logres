package server

import (
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/envutil"
	"github.com/logres-io/logres/internal/msgstore"
	"github.com/logres-io/logres/internal/platform/event"
)

func TestParseMsgStoreConfig(t *testing.T) {
	t.Parallel()

	env := func(m map[string]string) func(string) string {
		return func(k string) string { return m[k] }
	}

	t.Run("defaults", func(t *testing.T) {
		t.Parallel()
		c, err := parseMsgStoreConfig(env(nil), 0)
		require.NoError(t, err)
		assert.Equal(t, msgstore.DefaultConfig(), c)
		require.NoError(t, c.Validate())
	})

	t.Run("the dedup window defaults to the event window", func(t *testing.T) {
		t.Parallel()
		c, err := parseMsgStoreConfig(env(nil), 90*time.Minute)
		require.NoError(t, err)
		assert.Equal(t, 90*time.Minute, c.DedupWindow)
		assert.Equal(t, event.DefaultDeduplicationWindow, msgstore.DefaultConfig().DedupWindow)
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
		}), 2*time.Hour)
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
		}), 0)
		require.Error(t, err)
	})
}

// LOGRES_EVENT_DEDUPLICATION_WINDOW (legacy FC_EVENT_DEDUPLICATION_WINDOW) is
// a Go duration between a minute and 30 days; unset is 24 hours, and a value
// that does not parse or is out of bounds refuses to start.
func TestParseEventDeduplicationWindow(t *testing.T) {
	for _, tc := range []struct {
		name, canonical, legacy string
		want                    time.Duration
		wantErr                 string
	}{
		{name: "default", want: 24 * time.Hour},
		{name: "override", canonical: "2h", want: 2 * time.Hour},
		{name: "legacy name", legacy: "45m", want: 45 * time.Minute},
		{name: "canonical wins", canonical: "3h", legacy: "45m", want: 3 * time.Hour},
		{name: "lowest", canonical: "1m", want: time.Minute},
		{name: "highest", canonical: "720h", want: 720 * time.Hour},
		{name: "too short", canonical: "30s", want: 24 * time.Hour, wantErr: "between 1m0s and 720h0m0s"},
		{name: "too long", canonical: "721h", want: 24 * time.Hour, wantErr: "between 1m0s and 720h0m0s"},
		{name: "not a duration", legacy: "7", want: 24 * time.Hour, wantErr: "is not a duration"},
	} {
		t.Run(tc.name, func(t *testing.T) {
			t.Setenv("LOGRES_EVENT_DEDUPLICATION_WINDOW", tc.canonical)
			t.Setenv("FC_EVENT_DEDUPLICATION_WINDOW", tc.legacy)
			envutil.ResetLegacyWarnings()
			got, err := parseEventDeduplicationWindow(envutil.Get)
			assert.Equal(t, tc.want, got)
			if tc.wantErr == "" {
				require.NoError(t, err)
				return
			}
			require.Error(t, err)
			assert.Contains(t, err.Error(), "LOGRES_EVENT_DEDUPLICATION_WINDOW")
			assert.Contains(t, err.Error(), tc.wantErr)
		})
	}
}

// LoadEnv keeps an out-of-bounds window as a start-up error (buildServices
// refuses it: TestBuildServices_EventDeduplicationWindow), with the default
// in its place.
func TestLoadEnv_KeepsABadEventDeduplicationWindowAsAnError(t *testing.T) {
	t.Setenv("LOGRES_EVENT_DEDUPLICATION_WINDOW", "10s")
	cfg := LoadEnv()
	require.Error(t, cfg.eventDedupWindowErr)
	assert.Equal(t, event.DefaultDeduplicationWindow, cfg.EventDeduplicationWindow)
	assert.Equal(t, event.DefaultDeduplicationWindow, cfg.MsgStore.DedupWindow)
}
