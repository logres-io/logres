// Package local implements msgstore.WALBackend on a local filesystem directory
// (file:///abs/path) using CRC32C-framed append-only WAL segments, atomic
// rename+fsync snapshots, and an exclusive flock lockfile.
package local

import (
	"bufio"
	"context"
	"errors"
	"fmt"
	"io"
	"log/slog"
	"os"
	"path/filepath"
	"sort"
	"strconv"
	"strings"
	"sync"
	"time"

	"github.com/logres-io/logres/internal/msgstore"
)

// DefaultMaxSegmentBytes rolls to a new WAL file once the active segment
// reaches 64 MiB.
const DefaultMaxSegmentBytes int64 = 64 << 20

// SyncMode controls how WAL writes are flushed to stable storage.
type SyncMode uint8

const (
	// SyncDefault uses fdatasync on Linux and F_FULLFSYNC (os.File.Sync) on macOS.
	SyncDefault SyncMode = iota
	// SyncFsync uses fdatasync on Linux and POSIX fsync on macOS (matching
	// PostgreSQL's default wal_sync_method = fsync on Darwin).
	SyncFsync
)

// Options tunes the local WAL backend.
type Options struct {
	// MaxSegmentBytes triggers WAL segment rotation (default 64 MiB).
	MaxSegmentBytes int64
	// SyncMode selects the durability syscall (default SyncDefault).
	SyncMode SyncMode
	// NoSync skips fsync on AppendBatch (tests/benchmarks only; never set in production).
	NoSync bool
}

type walSegMeta struct {
	id     uint64
	path   string
	maxLSN uint64
}

// WAL implements msgstore.WALBackend on a local directory.
type WAL struct {
	mu      sync.Mutex
	root    string
	walDir  string
	snapDir string
	opts    Options

	lockFile   *os.File
	activeFile *os.File
	activeID   uint64
	activeSize int64
	lastLSN    uint64
	segments   []walSegMeta
	scratch    []byte
	fenced     bool
	closed     bool

	// syncHook optionally overrides syncData in whitebox tests to simulate
	// transient or fatal fsync errors.
	syncHook func(f *os.File, mode SyncMode) error
}

var _ msgstore.WALBackend = (*WAL)(nil)

// Open initializes (or reopens) a local WAL directory and acquires an
// exclusive flock so two processes can never write the same store directory.
func Open(dir string, opts Options) (*WAL, error) {
	if strings.TrimSpace(dir) == "" {
		return nil, errors.New("wal/local: directory path must not be empty")
	}
	if opts.MaxSegmentBytes <= 0 {
		opts.MaxSegmentBytes = DefaultMaxSegmentBytes
	}
	walDir := filepath.Join(dir, "wal")
	snapDir := filepath.Join(dir, "snapshots")
	for _, d := range []string{dir, walDir, snapDir} {
		if err := os.MkdirAll(d, 0o750); err != nil {
			return nil, fmt.Errorf("wal/local: mkdir %s: %w", d, err)
		}
	}

	lf, err := os.OpenFile(filepath.Join(dir, "LOCK"), os.O_CREATE|os.O_RDWR, 0o600)
	if err != nil {
		return nil, fmt.Errorf("wal/local: open LOCK: %w", err)
	}
	if err := lockFile(lf); err != nil {
		_ = lf.Close()
		return nil, err
	}

	// Clean up any leftover *.tmp snapshots from a previous crash.
	cleanTempFiles(snapDir)

	w := &WAL{
		root:     dir,
		walDir:   walDir,
		snapDir:  snapDir,
		opts:     opts,
		lockFile: lf,
		scratch:  make([]byte, 0, 64<<10),
	}
	segs, err := w.scanSegments()
	if err != nil {
		_ = w.Close()
		return nil, err
	}
	w.segments = segs
	return w, nil
}

func (w *WAL) scanSegments() ([]walSegMeta, error) {
	entries, err := os.ReadDir(w.walDir)
	if err != nil {
		return nil, fmt.Errorf("wal/local: readdir %s: %w", w.walDir, err)
	}
	var segs []walSegMeta
	for _, e := range entries {
		if e.IsDir() {
			continue
		}
		id, ok := parseWALName(e.Name())
		if !ok {
			continue
		}
		segs = append(segs, walSegMeta{
			id:   id,
			path: filepath.Join(w.walDir, e.Name()),
		})
	}
	sort.Slice(segs, func(i, j int) bool { return segs[i].id < segs[j].id })
	return segs, nil
}

func parseWALName(name string) (uint64, bool) {
	if !strings.HasPrefix(name, "wal-") || !strings.HasSuffix(name, ".log") {
		return 0, false
	}
	raw := strings.TrimSuffix(strings.TrimPrefix(name, "wal-"), ".log")
	id, err := strconv.ParseUint(raw, 10, 64)
	if err != nil {
		return 0, false
	}
	return id, true
}

func walFileName(id uint64) string {
	return fmt.Sprintf("wal-%010d.log", id)
}

func parseSnapName(name string) (uint64, bool) {
	if !strings.HasPrefix(name, "snap-") || !strings.HasSuffix(name, ".bin") {
		return 0, false
	}
	raw := strings.TrimSuffix(strings.TrimPrefix(name, "snap-"), ".bin")
	lsn, err := strconv.ParseUint(raw, 10, 64)
	if err != nil {
		return 0, false
	}
	return lsn, true
}

func snapFileName(lsn uint64) string {
	return fmt.Sprintf("snap-%020d.bin", lsn)
}

func cleanTempFiles(dir string) {
	entries, err := os.ReadDir(dir)
	if err != nil {
		return
	}
	for _, e := range entries {
		if !e.IsDir() && strings.HasSuffix(e.Name(), ".tmp") {
			_ = os.Remove(filepath.Join(dir, e.Name()))
		}
	}
}

// Replay scans every WAL segment in order, truncating a torn tail frame on
// the final segment (power-cut recovery) and returning ErrCorruptWAL if any
// earlier segment has corruption. Invokes fn for every frame with LSN > afterLSN.
func (w *WAL) Replay(ctx context.Context, afterLSN uint64, fn func(lsn uint64, f msgstore.Frame) error) error {
	w.mu.Lock()
	defer w.mu.Unlock()
	if w.closed {
		return msgstore.ErrStoreUnavailable
	}
	if w.activeFile != nil {
		_ = w.activeFile.Close()
		w.activeFile = nil
	}

	segs, err := w.scanSegments()
	if err != nil {
		return err
	}
	w.segments = segs
	if afterLSN > w.lastLSN {
		w.lastLSN = afterLSN
	}

	var prevLSN uint64
	for idx := range w.segments {
		isLast := idx == len(w.segments)-1
		seg := &w.segments[idx]

		f, err := os.OpenFile(seg.path, os.O_RDWR, 0o600)
		if err != nil {
			return fmt.Errorf("wal/local: open segment %s: %w", seg.path, err)
		}
		br := bufio.NewReaderSize(f, 256<<10)
		var goodOffset int64
		for {
			if err := ctx.Err(); err != nil {
				_ = f.Close()
				return err
			}
			lsn, frame, n, rerr := msgstore.ReadFrame(br)
			if errors.Is(rerr, io.EOF) {
				break
			}
			if rerr != nil {
				if isLast && errors.Is(rerr, msgstore.ErrTornFrame) {
					slog.Warn("wal/local: truncating torn tail frame after unclean shutdown",
						"segment", filepath.Base(seg.path), "truncate_offset", goodOffset, "err", rerr)
					if terr := f.Truncate(goodOffset); terr != nil {
						_ = f.Close()
						return fmt.Errorf("wal/local: truncate torn tail %s: %w", seg.path, terr)
					}
					if !w.opts.NoSync {
						if serr := f.Sync(); serr != nil {
							_ = f.Close()
							return fmt.Errorf("wal/local: sync truncated tail %s: %w", seg.path, serr)
						}
					}
					break
				}
				_ = f.Close()
				return fmt.Errorf("%w: segment %s at offset %d: %w", msgstore.ErrCorruptWAL, filepath.Base(seg.path), goodOffset, rerr)
			}
			if lsn == 0 || lsn <= prevLSN {
				_ = f.Close()
				return fmt.Errorf("%w: non-monotonic LSN %d after %d in %s", msgstore.ErrCorruptWAL, lsn, prevLSN, filepath.Base(seg.path))
			}
			prevLSN = lsn
			goodOffset += n
			seg.maxLSN = lsn
			if lsn > w.lastLSN {
				w.lastLSN = lsn
			}
			if lsn > afterLSN && fn != nil {
				if err := fn(lsn, frame); err != nil {
					_ = f.Close()
					return err
				}
			}
		}
		if err := f.Close(); err != nil {
			return fmt.Errorf("wal/local: close segment %s: %w", seg.path, err)
		}
	}
	return nil
}

func (w *WAL) ensureActiveLocked() error {
	if w.activeFile != nil && w.activeSize < w.opts.MaxSegmentBytes {
		return nil
	}
	if w.activeFile != nil {
		if err := w.activeFile.Close(); err != nil {
			return fmt.Errorf("wal/local: close rotated segment: %w", err)
		}
		w.activeFile = nil
	}
	// Reuse the last segment if it is below MaxSegmentBytes; otherwise open next ID.
	if len(w.segments) > 0 && w.activeID == 0 {
		last := w.segments[len(w.segments)-1]
		st, err := os.Stat(last.path)
		if err == nil && st.Size() < w.opts.MaxSegmentBytes {
			f, err := os.OpenFile(last.path, os.O_WRONLY|os.O_APPEND, 0o600)
			if err != nil {
				return fmt.Errorf("wal/local: reopen active segment %s: %w", last.path, err)
			}
			w.activeFile = f
			w.activeID = last.id
			w.activeSize = st.Size()
			return nil
		}
		w.activeID = last.id
	}
	nextID := w.activeID + 1
	path := filepath.Join(w.walDir, walFileName(nextID))
	f, err := os.OpenFile(path, os.O_CREATE|os.O_WRONLY|os.O_APPEND, 0o600)
	if err != nil {
		return fmt.Errorf("wal/local: create segment %s: %w", path, err)
	}
	if !w.opts.NoSync {
		if err := syncDir(w.walDir); err != nil {
			_ = f.Close()
			return fmt.Errorf("wal/local: sync wal dir: %w", err)
		}
	}
	w.activeFile = f
	w.activeID = nextID
	w.activeSize = 0
	w.segments = append(w.segments, walSegMeta{id: nextID, path: path})
	return nil
}

// Fenced reports whether the WAL self-fenced after an unrecoverable rollback
// failure during AppendBatch.
func (w *WAL) Fenced() bool {
	w.mu.Lock()
	defer w.mu.Unlock()
	return w.fenced
}

func (w *WAL) syncFileLocked(f *os.File) error {
	if w.syncHook != nil {
		return w.syncHook(f, w.opts.SyncMode)
	}
	return syncData(f, w.opts.SyncMode)
}

func (w *WAL) rollbackWriteLocked() {
	if w.activeFile == nil {
		w.fenced = true
		return
	}
	if terr := w.activeFile.Truncate(w.activeSize); terr != nil {
		w.fenced = true
		return
	}
	if !w.opts.NoSync {
		if serr := w.syncFileLocked(w.activeFile); serr != nil {
			w.fenced = true
		}
	}
}

// AppendBatch durably commits frames in one contiguous write + fsync and
// returns the monotonic LSN assigned to the last frame.
func (w *WAL) AppendBatch(ctx context.Context, frames []msgstore.Frame) (uint64, error) {
	if err := ctx.Err(); err != nil {
		return 0, err
	}
	if len(frames) == 0 {
		w.mu.Lock()
		closedOrFenced := w.closed || w.fenced
		lsn := w.lastLSN
		w.mu.Unlock()
		if closedOrFenced {
			return 0, msgstore.ErrStoreUnavailable
		}
		return lsn, nil
	}

	start := time.Now()
	w.mu.Lock()
	defer w.mu.Unlock()

	if w.closed || w.fenced {
		return 0, msgstore.ErrStoreUnavailable
	}
	if err := w.ensureActiveLocked(); err != nil {
		return 0, fmt.Errorf("%w: %w", msgstore.ErrStoreUnavailable, err)
	}

	w.scratch = w.scratch[:0]
	nextLSN := w.lastLSN
	for _, f := range frames {
		nextLSN++
		var err error
		w.scratch, err = msgstore.EncodeFrame(w.scratch, nextLSN, f)
		if err != nil {
			return 0, err
		}
	}

	n, err := w.activeFile.Write(w.scratch)
	if err != nil {
		// Truncate any partial write back to activeSize so duplicate LSNs can
		// never persist; fence if rollback fails.
		w.rollbackWriteLocked()
		return 0, fmt.Errorf("%w: write wal: %w", msgstore.ErrStoreUnavailable, err)
	}
	if !w.opts.NoSync {
		if err := w.syncFileLocked(w.activeFile); err != nil {
			// Roll back the unsynced bytes so a subsequent retry never writes
			// duplicate LSNs into the segment; fence if truncate/sync fails.
			w.rollbackWriteLocked()
			return 0, fmt.Errorf("%w: sync wal: %w", msgstore.ErrStoreUnavailable, err)
		}
	}

	w.lastLSN = nextLSN
	w.activeSize += int64(n)
	if len(w.segments) > 0 {
		w.segments[len(w.segments)-1].maxLSN = nextLSN
	}

	msgstore.WALAppendDuration.Observe(time.Since(start).Seconds())
	msgstore.WALBatchSize.Observe(float64(len(frames)))
	msgstore.WALBytesTotal.Add(float64(n))
	return nextLSN, nil
}

// WriteSnapshot atomically persists a snapshot at snapLSN using write-tmp →
// fsync → rename → fsync-dir, then removes older snapshots.
func (w *WAL) WriteSnapshot(ctx context.Context, snapLSN uint64, r io.Reader) error {
	if err := ctx.Err(); err != nil {
		return err
	}
	w.mu.Lock()
	closedOrFenced := w.closed || w.fenced
	w.mu.Unlock()
	if closedOrFenced {
		return msgstore.ErrStoreUnavailable
	}
	start := time.Now()

	finalPath := filepath.Join(w.snapDir, snapFileName(snapLSN))
	tmpPath := finalPath + ".tmp"

	f, err := os.OpenFile(tmpPath, os.O_CREATE|os.O_WRONLY|os.O_TRUNC, 0o600)
	if err != nil {
		return fmt.Errorf("wal/local: create temp snapshot: %w", err)
	}
	written, err := io.Copy(f, r)
	if err != nil {
		_ = f.Close()
		_ = os.Remove(tmpPath)
		return fmt.Errorf("wal/local: write snapshot: %w", err)
	}
	if !w.opts.NoSync {
		if err := f.Sync(); err != nil {
			_ = f.Close()
			_ = os.Remove(tmpPath)
			return fmt.Errorf("wal/local: sync snapshot: %w", err)
		}
	}
	if err := f.Close(); err != nil {
		_ = os.Remove(tmpPath)
		return fmt.Errorf("wal/local: close snapshot: %w", err)
	}
	if err := os.Rename(tmpPath, finalPath); err != nil {
		_ = os.Remove(tmpPath)
		return fmt.Errorf("wal/local: rename snapshot: %w", err)
	}
	if !w.opts.NoSync {
		if err := syncDir(w.snapDir); err != nil {
			return fmt.Errorf("wal/local: sync snapshots dir: %w", err)
		}
	}

	w.mu.Lock()
	if snapLSN > w.lastLSN {
		w.lastLSN = snapLSN
	}
	w.mu.Unlock()

	// Best-effort cleanup of older snapshots.
	entries, err := os.ReadDir(w.snapDir)
	if err == nil {
		for _, e := range entries {
			if e.IsDir() {
				continue
			}
			if lsn, ok := parseSnapName(e.Name()); ok && lsn < snapLSN {
				_ = os.Remove(filepath.Join(w.snapDir, e.Name()))
			}
		}
	}

	msgstore.SnapshotDuration.Observe(time.Since(start).Seconds())
	msgstore.SnapshotBytesGauge.Set(float64(written))
	return nil
}

// LatestSnapshot opens the highest durable snapshot file (lsn == 0, rc == nil
// when none exists).
func (w *WAL) LatestSnapshot(_ context.Context) (uint64, io.ReadCloser, error) {
	entries, err := os.ReadDir(w.snapDir)
	if err != nil {
		return 0, nil, fmt.Errorf("wal/local: readdir snapshots: %w", err)
	}
	var bestLSN uint64
	var bestPath string
	for _, e := range entries {
		if e.IsDir() {
			continue
		}
		if lsn, ok := parseSnapName(e.Name()); ok && lsn > bestLSN {
			bestLSN = lsn
			bestPath = filepath.Join(w.snapDir, e.Name())
		}
	}
	if bestPath == "" {
		return 0, nil, nil
	}
	f, err := os.Open(bestPath)
	if err != nil {
		return 0, nil, fmt.Errorf("wal/local: open snapshot %s: %w", bestPath, err)
	}
	w.mu.Lock()
	if bestLSN > w.lastLSN {
		w.lastLSN = bestLSN
	}
	w.mu.Unlock()
	return bestLSN, f, nil
}

// PruneBefore deletes closed WAL segments whose maxLSN is strictly less than
// keepLSN. The currently active segment is never deleted.
func (w *WAL) PruneBefore(_ context.Context, keepLSN uint64) error {
	w.mu.Lock()
	defer w.mu.Unlock()

	var kept []walSegMeta
	removedAny := false
	for _, seg := range w.segments {
		if seg.id == w.activeID || seg.maxLSN == 0 || seg.maxLSN >= keepLSN {
			kept = append(kept, seg)
			continue
		}
		if err := os.Remove(seg.path); err != nil && !errors.Is(err, os.ErrNotExist) {
			return fmt.Errorf("wal/local: prune %s: %w", seg.path, err)
		}
		removedAny = true
	}
	w.segments = kept
	if removedAny && !w.opts.NoSync {
		_ = syncDir(w.walDir)
	}
	return nil
}

// Close closes the active WAL file and releases the exclusive directory lock.
func (w *WAL) Close() error {
	w.mu.Lock()
	defer w.mu.Unlock()
	if w.closed {
		return nil
	}
	w.closed = true
	var first error
	if w.activeFile != nil {
		if err := w.activeFile.Close(); err != nil && first == nil {
			first = err
		}
		w.activeFile = nil
	}
	if w.lockFile != nil {
		unlockFile(w.lockFile)
		if err := w.lockFile.Close(); err != nil && first == nil {
			first = err
		}
		w.lockFile = nil
	}
	return first
}
