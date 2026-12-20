package objstore

import (
	"bytes"
	"context"
	"crypto/sha256"
	"encoding/binary"
	"encoding/json"
	"errors"
	"fmt"
	"io"
	"strconv"
	"strings"
	"sync"
	"time"

	"github.com/logres-io/logres/internal/msgstore"
	"github.com/logres-io/logres/internal/tsid"
)

const (
	manifestKey    = "manifest.json"
	walPrefix      = "wal/blk-"
	walSuffix      = ".wal"
	snapshotPrefix = "snapshots/snap-"
	snapshotSuffix = ".zst"

	// blockHeaderSize is the fixed 24-byte header at the start of every WAL
	// block object: magic(4) | epoch(8) | firstLSN(8) | frameCount(4).
	blockHeaderSize = 24
	manifestRetries = 16
)

var blockMagic = [4]byte{'F', 'C', 'W', 'B'}

// Options configures an object-store WAL instance.
type Options struct {
	// WriterID identifies this process in manifest.json (defaults to a fresh TSID).
	WriterID string
}

type manifestDoc struct {
	Version           int       `json:"version"`
	Epoch             uint64    `json:"epoch"`
	WriterID          string    `json:"writer_id"`
	LatestSnapshotLSN uint64    `json:"latest_snapshot_lsn"`
	UpdatedAt         time.Time `json:"updated_at"`
}

type blockInfo struct {
	seq      uint64
	epoch    uint64
	firstLSN uint64
	lastLSN  uint64
}

// WAL implements msgstore.WALBackend over conditional-PUT object storage.
//
// walBucket holds manifest.json and hot WAL block objects (e.g. S3 Express One
// Zone, S3 Standard, MinIO, R2, GCS, Azure). coldBucket holds snapshots and
// defaults to walBucket when nil (tiered hot/cold when FC_MSG_STORE_WAL is
// configured alongside FC_MSG_STORE).
type WAL struct {
	mu           sync.Mutex
	walBucket    Bucket
	coldBucket   Bucket
	writerID     string
	epoch        uint64
	manifestETag string
	latestSnap   uint64
	nextSeq      uint64
	lastLSN      uint64
	blocks       map[uint64]blockInfo
	fenced       bool
	closed       bool
}

var _ msgstore.WALBackend = (*WAL)(nil)

// Open claims leadership on walBucket by atomically advancing manifest.json's
// epoch (via If-None-Match / If-Match CAS), scans existing WAL blocks to learn
// the tail LSN and sequence, and writes a zero-frame fence block via
// If-None-Match: * so any zombie writer from an earlier epoch is immediately
// fenced on its next AppendBatch.
func Open(ctx context.Context, walBucket, coldBucket Bucket, opts Options) (*WAL, error) {
	if walBucket == nil {
		return nil, errors.New("objstore: walBucket must not be nil")
	}
	if coldBucket == nil {
		coldBucket = walBucket
	}
	writerID := opts.WriterID
	if writerID == "" {
		writerID = tsid.GenerateUntyped()
	}

	w := &WAL{
		walBucket:  walBucket,
		coldBucket: coldBucket,
		writerID:   writerID,
		blocks:     make(map[uint64]blockInfo),
	}
	if err := w.claimEpoch(ctx); err != nil {
		return nil, err
	}
	if err := w.scanAndFence(ctx); err != nil {
		return nil, err
	}
	return w, nil
}

// Epoch returns the active writer epoch claimed by this WAL instance.
func (w *WAL) Epoch() uint64 {
	w.mu.Lock()
	defer w.mu.Unlock()
	return w.epoch
}

// Fenced reports whether another writer has superseded this WAL's epoch.
func (w *WAL) Fenced() bool {
	w.mu.Lock()
	defer w.mu.Unlock()
	return w.fenced
}

func (w *WAL) claimEpoch(ctx context.Context) error {
	for range manifestRetries {
		raw, etag, err := w.walBucket.Get(ctx, manifestKey)
		switch {
		case errors.Is(err, ErrNotFound):
			doc := manifestDoc{
				Version:   1,
				Epoch:     1,
				WriterID:  w.writerID,
				UpdatedAt: time.Now().UTC(),
			}
			b, merr := json.Marshal(doc)
			if merr != nil {
				return merr
			}
			newETag, perr := w.walBucket.PutIfAbsent(ctx, manifestKey, b)
			if errors.Is(perr, ErrPreconditionFailed) {
				continue
			}
			if perr != nil {
				return fmt.Errorf("objstore: create manifest: %w", perr)
			}
			w.epoch = doc.Epoch
			w.manifestETag = newETag
			w.latestSnap = 0
			return nil

		case err != nil:
			return fmt.Errorf("objstore: get manifest: %w", err)

		default:
			var prev manifestDoc
			if uerr := json.Unmarshal(raw, &prev); uerr != nil {
				return fmt.Errorf("%w: decode manifest: %w", msgstore.ErrCorruptWAL, uerr)
			}
			next := manifestDoc{
				Version:           1,
				Epoch:             prev.Epoch + 1,
				WriterID:          w.writerID,
				LatestSnapshotLSN: prev.LatestSnapshotLSN,
				UpdatedAt:         time.Now().UTC(),
			}
			b, merr := json.Marshal(next)
			if merr != nil {
				return merr
			}
			newETag, perr := w.walBucket.PutIfMatch(ctx, manifestKey, etag, b)
			if errors.Is(perr, ErrPreconditionFailed) {
				continue
			}
			if perr != nil {
				return fmt.Errorf("objstore: bump manifest epoch: %w", perr)
			}
			w.epoch = next.Epoch
			w.manifestETag = newETag
			w.latestSnap = next.LatestSnapshotLSN
			return nil
		}
	}
	return errors.New("objstore: exhausted CAS retries claiming manifest epoch")
}

// scanAndFence scans existing WAL blocks to discover lastLSN and nextSeq, then
// writes a zero-frame fence block at nextSeq via PutIfAbsent. If a zombie
// writer races and wins nextSeq, we read its block, advance, and retry until
// our fence block lands — closing the split-brain window completely.
func (w *WAL) scanAndFence(ctx context.Context) error {
	// Discover highest snapshot LSN so LSN never regresses even after full WAL prune.
	snaps, err := w.coldBucket.List(ctx, snapshotPrefix)
	if err != nil {
		return fmt.Errorf("objstore: list snapshots: %w", err)
	}
	for _, s := range snaps {
		if lsn, ok := parseSnapshotKey(s.Key); ok && lsn > w.latestSnap {
			w.latestSnap = lsn
		}
	}
	w.lastLSN = w.latestSnap

	objs, err := w.walBucket.List(ctx, walPrefix)
	if err != nil {
		return fmt.Errorf("objstore: list wal blocks: %w", err)
	}
	var maxSeq uint64
	for _, o := range objs {
		seq, ok := parseBlockKey(o.Key)
		if !ok {
			continue
		}
		if seq > maxSeq {
			maxSeq = seq
		}
		info, rerr := w.inspectBlock(ctx, o.Key, seq)
		if rerr != nil {
			return rerr
		}
		w.blocks[seq] = info
		if info.lastLSN > w.lastLSN {
			w.lastLSN = info.lastLSN
		}
	}
	w.nextSeq = maxSeq + 1

	// Write a zero-frame fence block at w.nextSeq.
	for range manifestRetries {
		fenceBytes, err := encodeBlock(w.epoch, w.lastLSN, nil)
		if err != nil {
			return err
		}
		key := blockKey(w.nextSeq)
		_, perr := w.walBucket.PutIfAbsent(ctx, key, fenceBytes)
		if errors.Is(perr, ErrPreconditionFailed) {
			// Check if an SDK retry already wrote our own identical fence block.
			if ok, verr := w.matchesExistingBlock(ctx, key, w.epoch, fenceBytes); verr == nil && ok {
				w.blocks[w.nextSeq] = blockInfo{seq: w.nextSeq, epoch: w.epoch, firstLSN: w.lastLSN, lastLSN: w.lastLSN}
				w.nextSeq++
				return nil
			}
			// Another writer won this slot; inspect it to keep lastLSN accurate
			// and verify our manifest epoch wasn't superseded.
			info, rerr := w.inspectBlock(ctx, key, w.nextSeq)
			if rerr != nil {
				return rerr
			}
			if info.epoch > w.epoch {
				w.fenced = true
				return fmt.Errorf("%w: observed epoch %d > local %d", ErrFenced, info.epoch, w.epoch)
			}
			w.blocks[w.nextSeq] = info
			if info.lastLSN > w.lastLSN {
				w.lastLSN = info.lastLSN
			}
			w.nextSeq++
			continue
		}
		if perr != nil {
			return fmt.Errorf("objstore: write fence block: %w", perr)
		}
		w.blocks[w.nextSeq] = blockInfo{seq: w.nextSeq, epoch: w.epoch, firstLSN: w.lastLSN, lastLSN: w.lastLSN}
		w.nextSeq++
		return nil
	}
	return errors.New("objstore: exhausted retries writing fence block")
}

type decodedBlock struct {
	epoch    uint64
	firstLSN uint64
	lastLSN  uint64
	frames   []lsnFrame
}

type lsnFrame struct {
	lsn   uint64
	frame msgstore.Frame
}

func (w *WAL) inspectBlock(ctx context.Context, key string, seq uint64) (blockInfo, error) {
	raw, _, err := w.walBucket.Get(ctx, key)
	if err != nil {
		return blockInfo{}, fmt.Errorf("objstore: get %s: %w", key, err)
	}
	blk, err := decodeBlock(raw)
	if err != nil {
		return blockInfo{}, fmt.Errorf("%w: block %d (%s): %w", msgstore.ErrCorruptWAL, seq, key, err)
	}
	return blockInfo{
		seq:      seq,
		epoch:    blk.epoch,
		firstLSN: blk.firstLSN,
		lastLSN:  blk.lastLSN,
	}, nil
}

func (w *WAL) matchesExistingBlock(ctx context.Context, key string, wantEpoch uint64, wantPayload []byte) (bool, error) {
	raw, _, err := w.walBucket.Get(ctx, key)
	if err != nil {
		return false, err
	}
	blk, err := decodeBlock(raw)
	if err != nil {
		return false, err
	}
	if blk.epoch != wantEpoch || len(raw) != len(wantPayload) {
		return false, nil
	}
	return sha256.Sum256(raw) == sha256.Sum256(wantPayload), nil
}

// AppendBatch encodes frames into one immutable WAL block object and writes it
// conditionally via If-None-Match: *. Returns ErrFenced if another writer has
// taken over the sequence. If an HTTP/SDK retry observes ErrPreconditionFailed
// after our own first attempt already landed, matching epoch + SHA-256 digest
// treats the write as idempotent success rather than self-fencing.
func (w *WAL) AppendBatch(ctx context.Context, frames []msgstore.Frame) (uint64, error) {
	w.mu.Lock()
	defer w.mu.Unlock()
	if w.closed {
		return 0, errors.New("objstore: wal is closed")
	}
	if w.fenced {
		return 0, ErrFenced
	}
	if len(frames) == 0 {
		return w.lastLSN, nil
	}

	firstLSN := w.lastLSN + 1
	seq := w.nextSeq
	payload, err := encodeBlock(w.epoch, firstLSN, frames)
	if err != nil {
		return 0, err
	}
	lastLSN := firstLSN + uint64(len(frames)) - 1
	key := blockKey(seq)

	_, err = w.walBucket.PutIfAbsent(ctx, key, payload)
	if errors.Is(err, ErrPreconditionFailed) {
		same, verr := w.matchesExistingBlock(ctx, key, w.epoch, payload)
		if verr != nil && !errors.Is(verr, ErrNotFound) {
			return 0, fmt.Errorf("objstore: verify existing block %d: %w", seq, verr)
		}
		if !same {
			w.fenced = true
			return 0, fmt.Errorf("%w: block %d already exists", ErrFenced, seq)
		}
	} else if err != nil {
		return 0, fmt.Errorf("objstore: append block %d: %w", seq, err)
	}

	w.blocks[seq] = blockInfo{seq: seq, epoch: w.epoch, firstLSN: firstLSN, lastLSN: lastLSN}
	w.nextSeq = seq + 1
	w.lastLSN = lastLSN
	return lastLSN, nil
}

// Replay streams every durable WAL frame with LSN > afterLSN in order.
func (w *WAL) Replay(ctx context.Context, afterLSN uint64, fn func(lsn uint64, f msgstore.Frame) error) error {
	objs, err := w.walBucket.List(ctx, walPrefix)
	if err != nil {
		return fmt.Errorf("objstore: replay list: %w", err)
	}
	for _, o := range objs {
		seq, ok := parseBlockKey(o.Key)
		if !ok {
			continue
		}
		// Fast skip if we already cached this block's LSN range in RAM.
		w.mu.Lock()
		cached, hasCached := w.blocks[seq]
		w.mu.Unlock()
		if hasCached && cached.lastLSN <= afterLSN {
			continue
		}

		raw, _, err := w.walBucket.Get(ctx, o.Key)
		if err != nil {
			return fmt.Errorf("objstore: replay get %s: %w", o.Key, err)
		}
		blk, err := decodeBlock(raw)
		if err != nil {
			return fmt.Errorf("%w: replay %s: %w", msgstore.ErrCorruptWAL, o.Key, err)
		}
		for _, lf := range blk.frames {
			if lf.lsn <= afterLSN {
				continue
			}
			if err := fn(lf.lsn, lf.frame); err != nil {
				return err
			}
		}
	}
	return nil
}

// WriteSnapshot persists a snapshot object on coldBucket and advances
// manifest.json's latest_snapshot_lsn via conditional If-Match (catching
// fencing even on snapshot writes). Skips coldBucket upload immediately if
// this writer has already been fenced.
func (w *WAL) WriteSnapshot(ctx context.Context, snapLSN uint64, r io.Reader) error {
	w.mu.Lock()
	closed := w.closed
	fenced := w.fenced
	w.mu.Unlock()
	if closed {
		return errors.New("objstore: wal is closed")
	}
	if fenced {
		return ErrFenced
	}

	data, err := io.ReadAll(r)
	if err != nil {
		return fmt.Errorf("objstore: read snapshot body: %w", err)
	}
	key := snapshotKey(snapLSN)
	if _, err := w.coldBucket.Put(ctx, key, data); err != nil {
		return fmt.Errorf("objstore: write snapshot %s: %w", key, err)
	}

	w.mu.Lock()
	defer w.mu.Unlock()
	if w.fenced {
		return ErrFenced
	}
	if snapLSN > w.latestSnap {
		doc := manifestDoc{
			Version:           1,
			Epoch:             w.epoch,
			WriterID:          w.writerID,
			LatestSnapshotLSN: snapLSN,
			UpdatedAt:         time.Now().UTC(),
		}
		b, merr := json.Marshal(doc)
		if merr != nil {
			return merr
		}
		newETag, perr := w.walBucket.PutIfMatch(ctx, manifestKey, w.manifestETag, b)
		if errors.Is(perr, ErrPreconditionFailed) {
			if curRaw, curETag, gerr := w.walBucket.Get(ctx, manifestKey); gerr == nil {
				var cur manifestDoc
				if json.Unmarshal(curRaw, &cur) == nil && cur.Epoch == w.epoch && cur.WriterID == w.writerID && cur.LatestSnapshotLSN == snapLSN {
					w.manifestETag = curETag
					w.latestSnap = snapLSN
					return nil
				}
			}
			w.fenced = true
			return fmt.Errorf("%w: manifest modified during snapshot update", ErrFenced)
		}
		if perr != nil {
			return fmt.Errorf("objstore: update manifest snapshot lsn: %w", perr)
		}
		w.manifestETag = newETag
		w.latestSnap = snapLSN
	}
	return nil
}

// LatestSnapshot returns the highest durable snapshot from coldBucket, or
// (0, nil, nil) if none exists.
func (w *WAL) LatestSnapshot(ctx context.Context) (uint64, io.ReadCloser, error) {
	objs, err := w.coldBucket.List(ctx, snapshotPrefix)
	if err != nil {
		return 0, nil, fmt.Errorf("objstore: list snapshots: %w", err)
	}
	var (
		bestLSN uint64
		bestKey string
	)
	for _, o := range objs {
		if lsn, ok := parseSnapshotKey(o.Key); ok && lsn >= bestLSN {
			bestLSN = lsn
			bestKey = o.Key
		}
	}
	if bestKey == "" {
		return 0, nil, nil
	}
	raw, _, err := w.coldBucket.Get(ctx, bestKey)
	if err != nil {
		return 0, nil, fmt.Errorf("objstore: get snapshot %s: %w", bestKey, err)
	}
	return bestLSN, io.NopCloser(bytes.NewReader(raw)), nil
}

// PruneBefore deletes WAL blocks whose lastLSN < keepLSN and snapshots strictly
// older than keepLSN (never deleting the snapshot at or above keepLSN).
func (w *WAL) PruneBefore(ctx context.Context, keepLSN uint64) error {
	objs, err := w.walBucket.List(ctx, walPrefix)
	if err != nil {
		return fmt.Errorf("objstore: prune list wal: %w", err)
	}
	for _, o := range objs {
		seq, ok := parseBlockKey(o.Key)
		if !ok {
			continue
		}
		w.mu.Lock()
		info, cached := w.blocks[seq]
		w.mu.Unlock()
		if !cached {
			ins, ierr := w.inspectBlock(ctx, o.Key, seq)
			if ierr != nil {
				return ierr
			}
			info = ins
		}
		if info.lastLSN < keepLSN {
			if err := w.walBucket.Delete(ctx, o.Key); err != nil {
				return fmt.Errorf("objstore: prune delete %s: %w", o.Key, err)
			}
			w.mu.Lock()
			delete(w.blocks, seq)
			w.mu.Unlock()
		}
	}

	snaps, err := w.coldBucket.List(ctx, snapshotPrefix)
	if err != nil {
		return fmt.Errorf("objstore: prune list snapshots: %w", err)
	}
	for _, s := range snaps {
		if lsn, ok := parseSnapshotKey(s.Key); ok && lsn < keepLSN {
			if err := w.coldBucket.Delete(ctx, s.Key); err != nil {
				return fmt.Errorf("objstore: prune snapshot %s: %w", s.Key, err)
			}
		}
	}
	return nil
}

// Close marks the WAL closed.
func (w *WAL) Close() error {
	w.mu.Lock()
	defer w.mu.Unlock()
	w.closed = true
	return nil
}

// ── Binary block encoding & key formatting ────────────────────────────────

func blockKey(seq uint64) string {
	return fmt.Sprintf("%s%020d%s", walPrefix, seq, walSuffix)
}

func parseBlockKey(key string) (uint64, bool) {
	if !strings.HasPrefix(key, walPrefix) || !strings.HasSuffix(key, walSuffix) {
		return 0, false
	}
	mid := strings.TrimSuffix(strings.TrimPrefix(key, walPrefix), walSuffix)
	seq, err := strconv.ParseUint(mid, 10, 64)
	if err != nil {
		return 0, false
	}
	return seq, true
}

func snapshotKey(lsn uint64) string {
	return fmt.Sprintf("%s%020d%s", snapshotPrefix, lsn, snapshotSuffix)
}

func parseSnapshotKey(key string) (uint64, bool) {
	if !strings.HasPrefix(key, snapshotPrefix) || !strings.HasSuffix(key, snapshotSuffix) {
		return 0, false
	}
	mid := strings.TrimSuffix(strings.TrimPrefix(key, snapshotPrefix), snapshotSuffix)
	lsn, err := strconv.ParseUint(mid, 10, 64)
	if err != nil {
		return 0, false
	}
	return lsn, true
}

func encodeBlock(epoch, firstLSN uint64, frames []msgstore.Frame) ([]byte, error) {
	dst := make([]byte, blockHeaderSize)
	copy(dst[0:4], blockMagic[:])
	binary.LittleEndian.PutUint64(dst[4:12], epoch)
	binary.LittleEndian.PutUint64(dst[12:20], firstLSN)
	binary.LittleEndian.PutUint32(dst[20:24], uint32(len(frames))) //nolint:gosec // bounded batch size

	lsn := firstLSN
	for _, f := range frames {
		var err error
		dst, err = msgstore.EncodeFrame(dst, lsn, f)
		if err != nil {
			return nil, err
		}
		lsn++
	}
	return dst, nil
}

func decodeBlock(raw []byte) (decodedBlock, error) {
	var out decodedBlock
	if len(raw) < blockHeaderSize {
		return out, fmt.Errorf("short block header (%d bytes)", len(raw))
	}
	if !bytes.Equal(raw[0:4], blockMagic[:]) {
		return out, fmt.Errorf("bad block magic %q", raw[0:4])
	}
	out.epoch = binary.LittleEndian.Uint64(raw[4:12])
	out.firstLSN = binary.LittleEndian.Uint64(raw[12:20])
	count := int(binary.LittleEndian.Uint32(raw[20:24]))
	out.lastLSN = out.firstLSN

	r := bytes.NewReader(raw[blockHeaderSize:])
	out.frames = make([]lsnFrame, 0, count)
	for i := range count {
		lsn, frame, _, err := msgstore.ReadFrame(r)
		if err != nil {
			return out, fmt.Errorf("frame %d/%d: %w", i, count, err)
		}
		out.frames = append(out.frames, lsnFrame{lsn: lsn, frame: frame})
		if lsn > out.lastLSN {
			out.lastLSN = lsn
		}
	}
	if r.Len() != 0 {
		return out, fmt.Errorf("trailing %d bytes after %d frames", r.Len(), count)
	}
	return out, nil
}
