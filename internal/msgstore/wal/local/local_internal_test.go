package local

import (
	"bytes"
	"context"
	"errors"
	"os"
	"testing"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/msgstore"
)

func TestLocalWALAppendRollbackOnSyncFailureAndFencing(t *testing.T) {
	t.Parallel()
	ctx := context.Background()
	dir := t.TempDir()

	w, err := Open(dir, Options{})
	require.NoError(t, err)
	defer func() { _ = w.Close() }()

	lsn1, err := w.AppendBatch(ctx, []msgstore.Frame{{Type: msgstore.FrameEventBatch, Body: []byte("ok-1")}})
	require.NoError(t, err)
	assert.Equal(t, uint64(1), lsn1)

	// 1. Simulate transient fsync error where rollback Truncate + sync succeeds:
	//    must NOT advance LSN, must NOT fence, and next AppendBatch must write LSN 2 cleanly.
	failOnce := true
	w.syncHook = func(f *os.File, mode SyncMode) error {
		if failOnce {
			failOnce = false
			return errors.New("injected fsync failure")
		}
		return syncData(f, mode)
	}
	_, err = w.AppendBatch(ctx, []msgstore.Frame{{Type: msgstore.FrameEventBatch, Body: []byte("rolled-back")}})
	require.ErrorIs(t, err, msgstore.ErrStoreUnavailable)
	assert.False(t, w.Fenced(), "cleanly truncated segment must remain unfenced")

	w.syncHook = nil
	lsn2, err := w.AppendBatch(ctx, []msgstore.Frame{{Type: msgstore.FrameEventBatch, Body: []byte("ok-2")}})
	require.NoError(t, err)
	assert.Equal(t, uint64(2), lsn2)

	// Replay must see strictly monotonic LSNs [1, 2] with bodies ["ok-1", "ok-2"] — zero duplicate LSNs!
	var gotLSNs []uint64
	var gotBodies []string
	require.NoError(t, w.Replay(ctx, 0, func(lsn uint64, f msgstore.Frame) error {
		gotLSNs = append(gotLSNs, lsn)
		gotBodies = append(gotBodies, string(f.Body))
		return nil
	}))
	assert.Equal(t, []uint64{1, 2}, gotLSNs)
	assert.Equal(t, []string{"ok-1", "ok-2"}, gotBodies)

	// 2. Simulate persistent fsync error where post-truncate sync ALSO fails -> self-fences!
	w.syncHook = func(*os.File, SyncMode) error {
		return errors.New("persistent disk failure")
	}
	_, err = w.AppendBatch(ctx, []msgstore.Frame{{Type: msgstore.FrameEventBatch, Body: []byte("bad-3")}})
	require.ErrorIs(t, err, msgstore.ErrStoreUnavailable)
	assert.True(t, w.Fenced(), "failed rollback sync must fence the WAL")

	w.syncHook = nil
	_, err = w.AppendBatch(ctx, []msgstore.Frame{{Type: msgstore.FrameEventBatch, Body: []byte("blocked")}})
	require.ErrorIs(t, err, msgstore.ErrStoreUnavailable)
	err = w.WriteSnapshot(ctx, 2, bytes.NewReader([]byte("blocked-snap")))
	require.ErrorIs(t, err, msgstore.ErrStoreUnavailable)
}
