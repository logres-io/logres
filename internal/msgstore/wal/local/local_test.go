package local_test

import (
	"bytes"
	"context"
	"io"
	"os"
	"path/filepath"
	"testing"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore/wal/local"
)

func TestLocalWALAppendReplayRotatePrune(t *testing.T) {
	t.Parallel()
	ctx := context.Background()
	dir := t.TempDir()

	// Tiny segment cap forces segment rotation across batches.
	w, err := local.Open(dir, local.Options{MaxSegmentBytes: 128})
	require.NoError(t, err)

	lsn1, err := w.AppendBatch(ctx, []msgstore.Frame{
		{Type: msgstore.FrameEventBatch, Body: bytes.Repeat([]byte("a"), 80)},
		{Type: msgstore.FrameJobCreate, Body: bytes.Repeat([]byte("b"), 80)},
	})
	require.NoError(t, err)
	assert.Equal(t, uint64(2), lsn1)

	lsn2, err := w.AppendBatch(ctx, []msgstore.Frame{
		{Type: msgstore.FrameJobTransition, Body: bytes.Repeat([]byte("c"), 80)},
	})
	require.NoError(t, err)
	assert.Equal(t, uint64(3), lsn2)
	require.NoError(t, w.Close())

	// Reopen and replay everything.
	w2, err := local.Open(dir, local.Options{MaxSegmentBytes: 128})
	require.NoError(t, err)
	defer func() { _ = w2.Close() }()

	var gotLSNs []uint64
	err = w2.Replay(ctx, 0, func(lsn uint64, f msgstore.Frame) error {
		gotLSNs = append(gotLSNs, lsn)
		assert.Len(t, f.Body, 80)
		return nil
	})
	require.NoError(t, err)
	assert.Equal(t, []uint64{1, 2, 3}, gotLSNs)

	// Append after replay continues monotonically at LSN 4.
	lsn3, err := w2.AppendBatch(ctx, []msgstore.Frame{
		{Type: msgstore.FrameJobTransition, Body: []byte("d")},
	})
	require.NoError(t, err)
	assert.Equal(t, uint64(4), lsn3)

	// Snapshot at LSN 3 + prune older segments removes segment 1 (maxLSN 2 < 3).
	require.NoError(t, w2.WriteSnapshot(ctx, 3, bytes.NewReader([]byte("snap-payload-3"))))
	snapLSN, rc, err := w2.LatestSnapshot(ctx)
	require.NoError(t, err)
	assert.Equal(t, uint64(3), snapLSN)
	snapBytes, err := io.ReadAll(rc)
	require.NoError(t, err)
	require.NoError(t, rc.Close())
	assert.Equal(t, "snap-payload-3", string(snapBytes))

	require.NoError(t, w2.PruneBefore(ctx, 3))
	_, statErr := os.Stat(filepath.Join(dir, "wal", "wal-0000000001.log"))
	assert.True(t, os.IsNotExist(statErr), "closed segment below keepLSN must be pruned")
}

func TestLocalWALExclusiveLock(t *testing.T) {
	t.Parallel()
	dir := t.TempDir()

	w1, err := local.Open(dir, local.Options{})
	require.NoError(t, err)
	defer func() { _ = w1.Close() }()

	_, err = local.Open(dir, local.Options{})
	require.Error(t, err, "second open on same directory must fail flock")
}

func TestLocalWALTornTailRecoveryAndMidCorruption(t *testing.T) {
	t.Parallel()
	ctx := context.Background()

	t.Run("truncates torn tail on final segment", func(t *testing.T) {
		t.Parallel()
		dir := t.TempDir()

		w, err := local.Open(dir, local.Options{})
		require.NoError(t, err)
		_, err = w.AppendBatch(ctx, []msgstore.Frame{
			{Type: msgstore.FrameJobCreate, Body: []byte("good-1")},
			{Type: msgstore.FrameJobTransition, Body: []byte("good-2")},
		})
		require.NoError(t, err)
		require.NoError(t, w.Close())

		// Append partial garbage simulating a power cut mid-frame.
		segPath := filepath.Join(dir, "wal", "wal-0000000001.log")
		f, err := os.OpenFile(segPath, os.O_WRONLY|os.O_APPEND, 0o600)
		require.NoError(t, err)
		_, err = f.Write([]byte("FCW1\x01\x02partial-torn-bytes"))
		require.NoError(t, err)
		require.NoError(t, f.Close())

		w2, err := local.Open(dir, local.Options{})
		require.NoError(t, err)
		defer func() { _ = w2.Close() }()

		var bodies []string
		err = w2.Replay(ctx, 0, func(_ uint64, fr msgstore.Frame) error {
			bodies = append(bodies, string(fr.Body))
			return nil
		})
		require.NoError(t, err)
		assert.Equal(t, []string{"good-1", "good-2"}, bodies)

		// Subsequent append succeeds cleanly on the truncated file.
		lsn, err := w2.AppendBatch(ctx, []msgstore.Frame{{Type: msgstore.FrameJobTransition, Body: []byte("good-3")}})
		require.NoError(t, err)
		assert.Equal(t, uint64(3), lsn)
	})

	t.Run("fails loudly on corruption in non-final segment", func(t *testing.T) {
		t.Parallel()
		dir := t.TempDir()

		w, err := local.Open(dir, local.Options{MaxSegmentBytes: 64})
		require.NoError(t, err)
		_, err = w.AppendBatch(ctx, []msgstore.Frame{{Type: msgstore.FrameJobCreate, Body: bytes.Repeat([]byte("x"), 50)}})
		require.NoError(t, err)
		_, err = w.AppendBatch(ctx, []msgstore.Frame{{Type: msgstore.FrameJobCreate, Body: bytes.Repeat([]byte("y"), 50)}})
		require.NoError(t, err)
		require.NoError(t, w.Close())

		// Corrupt a byte in segment 1 (closed, non-final segment).
		seg1 := filepath.Join(dir, "wal", "wal-0000000001.log")
		b, err := os.ReadFile(seg1)
		require.NoError(t, err)
		b[len(b)-1] ^= 0xFF
		require.NoError(t, os.WriteFile(seg1, b, 0o600))

		w2, err := local.Open(dir, local.Options{MaxSegmentBytes: 64})
		require.NoError(t, err)
		defer func() { _ = w2.Close() }()

		err = w2.Replay(ctx, 0, nil)
		assert.ErrorIs(t, err, msgstore.ErrCorruptWAL)
	})
}
