package msgstore_test

import (
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore"
)

func TestConfigKindOfAndValidate(t *testing.T) {
	t.Parallel()

	t.Run("default is postgres", func(t *testing.T) {
		t.Parallel()
		c := msgstore.DefaultConfig()
		require.NoError(t, c.Validate())
		kind, target, err := c.KindOf()
		require.NoError(t, err)
		assert.Equal(t, msgstore.KindPostgres, kind)
		assert.Empty(t, target)
	})

	t.Run("empty string is postgres", func(t *testing.T) {
		t.Parallel()
		c := msgstore.DefaultConfig()
		c.Store = "  "
		kind, _, err := c.KindOf()
		require.NoError(t, err)
		assert.Equal(t, msgstore.KindPostgres, kind)
		require.NoError(t, c.Validate())
	})

	t.Run("file absolute path valid", func(t *testing.T) {
		t.Parallel()
		c := msgstore.DefaultConfig()
		c.Store = "file:///var/lib/flowcatalyst/store"
		kind, target, err := c.KindOf()
		require.NoError(t, err)
		assert.Equal(t, msgstore.KindFile, kind)
		assert.Equal(t, "/var/lib/flowcatalyst/store", target)
		assert.Equal(t, msgstore.DefaultLocalSyncInterval, c.EffectiveSyncInterval())
		require.NoError(t, c.Validate())
	})

	t.Run("file relative path rejected", func(t *testing.T) {
		t.Parallel()
		c := msgstore.DefaultConfig()
		c.Store = "file://relative/path"
		require.Error(t, c.Validate())
	})

	t.Run("objstore with optional express wal valid", func(t *testing.T) {
		t.Parallel()
		c := msgstore.DefaultConfig()
		c.Store = "s3://cold-bucket/fc-store"
		c.WAL = "s3://hot-bucket--use1-az4--x-s3/fc-wal"
		kind, target, err := c.KindOf()
		require.NoError(t, err)
		assert.Equal(t, msgstore.KindObjStore, kind)
		assert.Equal(t, "s3://cold-bucket/fc-store", target)
		assert.Equal(t, msgstore.DefaultObjStoreSyncInterval, c.EffectiveSyncInterval())
		require.NoError(t, c.Validate())
	})

	t.Run("wal rejected with non-objstore", func(t *testing.T) {
		t.Parallel()
		c := msgstore.DefaultConfig()
		c.Store = "file:///var/lib/fc"
		c.WAL = "s3://hot-bucket/wal"
		require.Error(t, c.Validate())
	})

	t.Run("unknown scheme rejected", func(t *testing.T) {
		t.Parallel()
		c := msgstore.DefaultConfig()
		c.Store = "redis://localhost:6379"
		require.Error(t, c.Validate())
	})

	t.Run("zero value is valid and defaults to postgres", func(t *testing.T) {
		t.Parallel()
		var c msgstore.Config
		require.NoError(t, c.Validate())
		d := c.WithDefaults()
		assert.Equal(t, string(msgstore.KindPostgres), d.Store)
		assert.Equal(t, msgstore.DefaultMaxLiveJobs, d.MaxLiveJobs)
	})

	t.Run("invalid bounds rejected", func(t *testing.T) {
		t.Parallel()
		c := msgstore.DefaultConfig()
		c.MaxLiveJobs = -1
		require.Error(t, c.Validate())

		c = msgstore.DefaultConfig()
		c.SyncInterval = 10 * time.Second
		require.Error(t, c.Validate())

		c = msgstore.DefaultConfig()
		c.ProjectionFlush = -time.Millisecond
		require.Error(t, c.Validate())
	})
}

func TestJobPositionBefore(t *testing.T) {
	t.Parallel()
	t0 := time.Date(2026, 12, 13, 12, 0, 0, 0, time.UTC)
	t1 := t0.Add(time.Second)

	a := msgstore.JobPosition{Sequence: 1, CreatedAt: t0, ID: "0001"}
	b := msgstore.JobPosition{Sequence: 2, CreatedAt: t0, ID: "0000"}
	c := msgstore.JobPosition{Sequence: 1, CreatedAt: t1, ID: "0000"}
	d := msgstore.JobPosition{Sequence: 1, CreatedAt: t0, ID: "0002"}

	assert.True(t, a.Before(b), "lower sequence wins")
	assert.False(t, b.Before(a))
	assert.True(t, a.Before(c), "earlier created_at wins on equal sequence")
	assert.True(t, a.Before(d), "smaller id wins on equal sequence and created_at")
	assert.False(t, a.Before(a), "not before self")
}
