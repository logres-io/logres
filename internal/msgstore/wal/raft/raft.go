package raft

import (
	"bytes"
	"context"
	"crypto/rand"
	"encoding/binary"
	"encoding/json"
	"errors"
	"fmt"
	"io"
	"log/slog"
	"os"
	"path/filepath"
	"runtime"
	"slices"
	"sync"
	"time"

	"github.com/logres-io/logres/internal/msgstore"
	"github.com/logres-io/logres/internal/msgstore/wal/local"
)

type role uint8

const (
	roleFollower role = iota
	roleCandidate
	roleLeader
)

const (
	metaFileName       = "raft_meta.json"
	logFrameType       = msgstore.FrameType(250) // internal Raft log entry carrier inside local WAL
	rpcTimeout         = 2 * time.Second
	snapshotRPCTimeout = 30 * time.Second
	maxBatchApply      = 256
)

type persistedMeta struct {
	CurrentTerm   uint64 `json:"current_term"`
	VotedFor      string `json:"voted_for"`
	SnapshotIndex uint64 `json:"snapshot_index"`
	SnapshotTerm  uint64 `json:"snapshot_term"`
	SnapshotLSN   uint64 `json:"snapshot_lsn"`
}

type commitWaiter struct {
	index uint64
	term  uint64
	ch    chan error
}

// WAL implements msgstore.WALBackend using embedded Raft consensus persisted on
// each node's local filesystem via wal/local.
type WAL struct {
	cfg       Config
	localWAL  *local.WAL
	transport Transport

	mu               sync.Mutex
	role             role
	currentTerm      uint64
	votedFor         string
	leaderID         string
	snapshotIndex    uint64
	snapshotTerm     uint64
	snapshotLSN      uint64
	snapshotLocalLSN uint64
	// retained holds already-snapshotted entries (Index <= snapshotIndex) not
	// yet pruned via PruneBefore so Replay and PruneBefore preserve exact
	// message-store LSN -> local WAL LSN coordinates.
	retained []LogEntry
	// entries holds replicated entries with Index > snapshotIndex in strictly
	// ascending index order (entries[i].Index == snapshotIndex + 1 + i).
	entries          []LogEntry
	commitIndex      uint64
	leaderBarrierIdx uint64
	leaderHandled    map[uint64]struct{}
	nextIndex        map[string]uint64
	matchIndex       map[string]uint64
	waiters          []commitWaiter
	lastContact      time.Time
	closed           bool

	applier    msgstore.ReplicationApplier
	appliedLSN uint64
	applyMu    sync.Mutex

	// Sent non-blockingly by writers/RPC handlers; never closed.
	replicateCh chan struct{}
	// Sent non-blockingly when commitIndex or snapshotLSN advances; never closed.
	applyCh chan struct{}
	// Closed by Close(); receivers must not close.
	stopCh chan struct{}
	// Closed by runLoop on exit; receivers must not close.
	doneCh chan struct{}
	// Closed by applyLoop on exit; receivers must not close.
	applyDoneCh chan struct{}
	closeOnce   sync.Once
}

var (
	_ msgstore.WALBackend    = (*WAL)(nil)
	_ msgstore.ReplicatedWAL = (*WAL)(nil)
)

// Open initializes persistent Raft state in cfg.Dir, starts the RPC transport
// and consensus loop, and returns a WALBackend ready for engine.Open.
func Open(ctx context.Context, cfg Config) (*WAL, error) {
	cfg = cfg.withDefaults()
	if cfg.NodeID == "" {
		return nil, errors.New("raft wal: NodeID is required")
	}
	if cfg.Dir == "" {
		return nil, errors.New("raft wal: Dir is required")
	}
	if len(cfg.Peers) == 0 {
		return nil, errors.New("raft wal: at least one peer is required")
	}
	if cfg.Transport == nil {
		if err := CheckListenAddr(cfg.BindAddr, cfg.AuthToken); err != nil {
			return nil, err
		}
	}

	lw, err := local.Open(cfg.Dir, local.Options{SyncMode: cfg.SyncMode})
	if err != nil {
		return nil, fmt.Errorf("raft wal: open local storage: %w", err)
	}

	meta, err := loadMeta(cfg.Dir)
	if err != nil {
		_ = lw.Close()
		return nil, err
	}

	// Recover persisted Raft log entries from local WAL, recording each entry's
	// node-local WAL LSN so PruneBefore maps message-store LSNs accurately.
	var (
		retained         []LogEntry
		entries          []LogEntry
		snapshotLocalLSN uint64
	)
	if err := lw.Replay(ctx, 0, func(localLSN uint64, f msgstore.Frame) error {
		if f.Type != logFrameType {
			return nil
		}
		e, derr := decodeEntry(f.Body)
		if derr != nil {
			return derr
		}
		e.localLSN = localLSN
		if e.Index <= meta.SnapshotIndex {
			if localLSN > snapshotLocalLSN {
				snapshotLocalLSN = localLSN
			}
			for len(retained) > 0 && retained[len(retained)-1].Index >= e.Index {
				retained = retained[:len(retained)-1]
			}
			retained = append(retained, e)
			return nil
		}
		// If a follower previously truncated a conflicting suffix and rewrote
		// an index, later records in the local WAL supersede earlier ones.
		pos := int(e.Index - meta.SnapshotIndex - 1)
		switch {
		case pos < len(entries):
			entries = append(entries[:pos], e)
		case pos == len(entries):
			entries = append(entries, e)
		default:
			return fmt.Errorf("%w: non-contiguous raft index %d (expected <= %d)",
				msgstore.ErrCorruptWAL, e.Index, meta.SnapshotIndex+uint64(len(entries))+1)
		}
		return nil
	}); err != nil {
		_ = lw.Close()
		return nil, fmt.Errorf("raft wal: recover log: %w", err)
	}

	tr := cfg.Transport
	if tr == nil {
		ht := NewHTTPTransport(cfg.BindAddr)
		ht.AuthToken = cfg.AuthToken
		ht.TLSConfig = cfg.TLSConfig
		ht.ClientTLSConfig = cfg.ClientTLSConfig
		tr = ht
	}

	w := &WAL{
		cfg:              cfg,
		localWAL:         lw,
		transport:        tr,
		role:             roleFollower,
		currentTerm:      meta.CurrentTerm,
		votedFor:         meta.VotedFor,
		snapshotIndex:    meta.SnapshotIndex,
		snapshotTerm:     meta.SnapshotTerm,
		snapshotLSN:      meta.SnapshotLSN,
		snapshotLocalLSN: snapshotLocalLSN,
		retained:         retained,
		entries:          entries,
		commitIndex:      meta.SnapshotIndex,
		leaderHandled:    make(map[uint64]struct{}),
		nextIndex:        make(map[string]uint64),
		matchIndex:       make(map[string]uint64),
		lastContact:      time.Now(),
		appliedLSN:       meta.SnapshotLSN,
		replicateCh:      make(chan struct{}, 1),
		applyCh:          make(chan struct{}, 1),
		stopCh:           make(chan struct{}),
		doneCh:           make(chan struct{}),
		applyDoneCh:      make(chan struct{}),
	}

	if err := tr.Start(w); err != nil {
		_ = lw.Close()
		return nil, err
	}
	go w.runLoop()
	go w.applyLoop()
	return w, nil
}

// IsLeader reports whether this node currently holds Raft leadership.
func (w *WAL) IsLeader() bool {
	w.mu.Lock()
	defer w.mu.Unlock()
	return w.role == roleLeader && !w.closed
}

// LeaderID returns the currently known leader's NodeID (empty during election).
func (w *WAL) LeaderID() string {
	w.mu.Lock()
	defer w.mu.Unlock()
	return w.leaderID
}

// Term returns this node's current Raft term.
func (w *WAL) Term() uint64 {
	w.mu.Lock()
	defer w.mu.Unlock()
	return w.currentTerm
}

// CommitIndex returns the highest Raft log index committed by quorum.
func (w *WAL) CommitIndex() uint64 {
	w.mu.Lock()
	defer w.mu.Unlock()
	return w.commitIndex
}

// ── WALBackend implementation ─────────────────────────────────────────────

// AppendBatch durably replicates frames to a Raft quorum and returns the last
// committed message-store LSN. Returns ErrNotLeader if this node is not leader.
func (w *WAL) AppendBatch(ctx context.Context, frames []msgstore.Frame) (uint64, error) {
	if len(frames) == 0 {
		w.mu.Lock()
		lsn := w.lastCommittedLSNLocked()
		w.mu.Unlock()
		return lsn, nil
	}

	w.mu.Lock()
	if w.closed {
		w.mu.Unlock()
		return 0, ErrClosed
	}
	if w.role != roleLeader {
		lid := w.leaderID
		w.mu.Unlock()
		return 0, fmt.Errorf("%w (leader=%q)", ErrNotLeader, lid)
	}

	nextIdx := w.lastLogIndexLocked() + 1
	firstLSN := w.lastLogLSNLocked() + 1
	entry := LogEntry{
		Index:    nextIdx,
		Term:     w.currentTerm,
		FirstLSN: firstLSN,
		Frames:   frames,
	}
	if err := w.persistEntryLocked(ctx, &entry); err != nil {
		w.mu.Unlock()
		return 0, err
	}
	w.entries = append(w.entries, entry)
	w.matchIndex[w.cfg.NodeID] = nextIdx
	w.nextIndex[w.cfg.NodeID] = nextIdx + 1
	lastLSN := entry.LastLSN()

	// Single-node cluster commits immediately after local WAL sync.
	if w.quorumSize() == 1 {
		w.commitIndex = nextIdx
		w.leaderHandled[nextIdx] = struct{}{}
		w.mu.Unlock()
		w.triggerApply()
		return lastLSN, nil
	}

	waitCh := make(chan error, 1)
	w.waiters = append(w.waiters, commitWaiter{index: nextIdx, term: entry.Term, ch: waitCh})
	quorumTimeout := w.cfg.QuorumTimeout
	w.mu.Unlock()

	w.triggerReplicate()

	waitCtx := ctx
	usedQuorumDeadline := false
	if _, hasDeadline := ctx.Deadline(); !hasDeadline && quorumTimeout > 0 {
		var cancel context.CancelFunc
		waitCtx, cancel = context.WithTimeout(ctx, quorumTimeout)
		defer cancel()
		usedQuorumDeadline = true
	}

	select {
	case err := <-waitCh: // quorum commit or step-down
		if err != nil {
			return 0, err
		}
		return lastLSN, nil
	case <-waitCtx.Done(): // caller cancellation or quorum wait timeout
		w.mu.Lock()
		select {
		case err := <-waitCh: // committed in the same instant as cancellation
			w.mu.Unlock()
			if err != nil {
				return 0, err
			}
			return lastLSN, nil
		default:
			w.removeWaiterLocked(waitCh)
			w.mu.Unlock()
		}
		if usedQuorumDeadline && ctx.Err() == nil {
			return 0, fmt.Errorf("%w: %w", ErrQuorumTimeout, waitCtx.Err())
		}
		return 0, waitCtx.Err()
	case <-w.stopCh: // shutdown
		return 0, ErrClosed
	}
}

// Replay streams every quorum-committed WAL frame with LSN > afterLSN in order.
func (w *WAL) Replay(_ context.Context, afterLSN uint64, fn func(lsn uint64, f msgstore.Frame) error) error {
	w.mu.Lock()
	var committed []LogEntry
	for _, e := range w.retained {
		if len(e.Frames) == 0 || e.LastLSN() <= afterLSN {
			continue
		}
		committed = append(committed, e)
	}
	for _, e := range w.entries {
		if e.Index > w.commitIndex {
			break
		}
		if len(e.Frames) == 0 || e.LastLSN() <= afterLSN {
			continue
		}
		committed = append(committed, e)
	}
	w.mu.Unlock()

	for _, e := range committed {
		lsn := e.FirstLSN
		for _, f := range e.Frames {
			if lsn > afterLSN {
				if err := fn(lsn, f); err != nil {
					return err
				}
			}
			lsn++
		}
	}
	return nil
}

// WriteSnapshot persists a zstd snapshot at snapLSN and records the matching
// Raft snapshot index/term in raft_meta.json.
func (w *WAL) WriteSnapshot(ctx context.Context, snapLSN uint64, r io.Reader) error {
	if err := w.localWAL.WriteSnapshot(ctx, snapLSN, r); err != nil {
		return err
	}
	w.mu.Lock()
	defer w.mu.Unlock()
	var snapIdx, snapTerm uint64
	for _, e := range w.entries {
		if e.Index <= w.commitIndex && e.LastLSN() <= snapLSN {
			snapIdx = e.Index
			snapTerm = e.Term
		}
	}
	if snapIdx > w.snapshotIndex {
		cut := int(snapIdx - w.snapshotIndex)
		prevIdx, prevTerm, prevLSN, prevLocal := w.snapshotIndex, w.snapshotTerm, w.snapshotLSN, w.snapshotLocalLSN
		compacted := w.entries[:cut]
		for _, e := range compacted {
			if e.localLSN > w.snapshotLocalLSN {
				w.snapshotLocalLSN = e.localLSN
			}
		}
		w.snapshotIndex = snapIdx
		w.snapshotTerm = snapTerm
		w.snapshotLSN = snapLSN
		if err := w.saveMetaLocked(); err != nil {
			w.snapshotIndex, w.snapshotTerm, w.snapshotLSN, w.snapshotLocalLSN = prevIdx, prevTerm, prevLSN, prevLocal
			return err
		}
		w.retained = append(w.retained, compacted...)
		w.entries = append([]LogEntry(nil), w.entries[cut:]...)
		return nil
	}
	if snapLSN > w.snapshotLSN {
		prevLSN := w.snapshotLSN
		w.snapshotLSN = snapLSN
		if err := w.saveMetaLocked(); err != nil {
			w.snapshotLSN = prevLSN
			return err
		}
	}
	return nil
}

// LatestSnapshot returns the highest durable local snapshot.
func (w *WAL) LatestSnapshot(ctx context.Context) (uint64, io.ReadCloser, error) {
	return w.localWAL.LatestSnapshot(ctx)
}

// PruneBefore maps message-store keepLSN onto the underlying local WAL LSN of
// the earliest retained or unsnapshotted Raft entry so unsnapshotted Raft log
// segments are never deleted.
func (w *WAL) PruneBefore(ctx context.Context, keepLSN uint64) error {
	if keepLSN == 0 {
		return nil
	}
	w.mu.Lock()
	// Retire already-snapshotted retained entries whose frames are strictly
	// below keepLSN.
	keptRetained := w.retained[:0]
	for _, e := range w.retained {
		if len(e.Frames) == 0 || e.LastLSN() < keepLSN {
			if e.localLSN > w.snapshotLocalLSN {
				w.snapshotLocalLSN = e.localLSN
			}
			delete(w.leaderHandled, e.Index)
			continue
		}
		keptRetained = append(keptRetained, e)
	}
	w.retained = keptRetained

	var localKeepLSN uint64
	for _, e := range w.retained {
		if e.localLSN > 0 && (localKeepLSN == 0 || e.localLSN < localKeepLSN) {
			localKeepLSN = e.localLSN
		}
	}
	for _, e := range w.entries {
		if e.localLSN > 0 && (localKeepLSN == 0 || e.localLSN < localKeepLSN) {
			localKeepLSN = e.localLSN
		}
	}
	if localKeepLSN == 0 && w.snapshotLocalLSN > 0 {
		localKeepLSN = w.snapshotLocalLSN + 1
	}
	w.mu.Unlock()

	if localKeepLSN <= 1 {
		return nil
	}
	return w.localWAL.PruneBefore(ctx, localKeepLSN)
}

// SetReplicationApplier registers an in-memory Engine to receive committed
// frames and snapshots replicated onto this Raft node strictly after afterLSN.
func (w *WAL) SetReplicationApplier(afterLSN uint64, applier msgstore.ReplicationApplier) {
	w.mu.Lock()
	w.applier = applier
	if afterLSN > w.appliedLSN {
		w.appliedLSN = afterLSN
	}
	w.mu.Unlock()
	w.triggerApply()
}

// SyncCommitted ensures this node currently holds Raft leadership, waits for
// the leader's current-term barrier entry to commit (Raft §5.4.2), and drains
// any unapplied committed entries/snapshots into the registered Engine before a
// new write batch prepares against RAM.
func (w *WAL) SyncCommitted(ctx context.Context) error {
	w.mu.Lock()
	if w.closed {
		w.mu.Unlock()
		return ErrClosed
	}
	if w.role != roleLeader {
		lid := w.leaderID
		w.mu.Unlock()
		_ = w.drainCommitted()
		return fmt.Errorf("%w (leader=%q)", ErrNotLeader, lid)
	}
	var (
		waitCh        chan error
		quorumTimeout = w.cfg.QuorumTimeout
	)
	if w.leaderBarrierIdx > w.commitIndex && w.quorumSize() > 1 {
		waitCh = make(chan error, 1)
		w.waiters = append(w.waiters, commitWaiter{
			index: w.leaderBarrierIdx,
			term:  w.currentTerm,
			ch:    waitCh,
		})
	}
	w.mu.Unlock()

	if waitCh != nil {
		w.triggerReplicate()
		waitCtx := ctx
		usedQuorumDeadline := false
		if _, hasDeadline := ctx.Deadline(); !hasDeadline && quorumTimeout > 0 {
			var cancel context.CancelFunc
			waitCtx, cancel = context.WithTimeout(ctx, quorumTimeout)
			defer cancel()
			usedQuorumDeadline = true
		}
		select {
		case err := <-waitCh: // barrier committed or stepped down
			if err != nil {
				return err
			}
		case <-waitCtx.Done(): // timeout or caller cancelled
			w.mu.Lock()
			select {
			case err := <-waitCh: // raced with commit
				w.mu.Unlock()
				if err != nil {
					return err
				}
			default:
				w.removeWaiterLocked(waitCh)
				w.mu.Unlock()
				if usedQuorumDeadline && ctx.Err() == nil {
					return fmt.Errorf("%w: %w", ErrQuorumTimeout, waitCtx.Err())
				}
				return waitCtx.Err()
			}
		case <-w.stopCh: // shutdown
			return ErrClosed
		}
	}
	return w.drainCommitted()
}

func (w *WAL) triggerApply() {
	select {
	case w.applyCh <- struct{}{}: // wake applyLoop
	default: // already signalled
	}
}

func (w *WAL) applyLoop() {
	defer close(w.applyDoneCh)
	for {
		select {
		case <-w.stopCh: // shutdown
			return
		case <-w.applyCh: // committed index or installed snapshot advanced
			if err := w.drainCommitted(); err != nil {
				slog.Error("raft wal: apply replicated state failed", "node", w.cfg.NodeID, "err", err)
			}
		}
	}
}

func (w *WAL) drainCommitted() error {
	w.applyMu.Lock()
	defer w.applyMu.Unlock()

	for {
		w.mu.Lock()
		if w.closed || w.applier == nil {
			w.mu.Unlock()
			return nil
		}
		applier := w.applier
		appliedLSN := w.appliedLSN
		snapLSN := w.snapshotLSN
		commitIdx := w.commitIndex

		needSnap := false
		if snapLSN > appliedLSN {
			var firstAvailLSN uint64
			for _, e := range w.retained {
				if len(e.Frames) > 0 {
					firstAvailLSN = e.FirstLSN
					break
				}
			}
			if firstAvailLSN == 0 {
				for _, e := range w.entries {
					if len(e.Frames) > 0 {
						firstAvailLSN = e.FirstLSN
						break
					}
				}
			}
			if firstAvailLSN == 0 || firstAvailLSN > appliedLSN+1 {
				needSnap = true
			}
		}
		if needSnap {
			w.mu.Unlock()
			diskLSN, rc, err := w.localWAL.LatestSnapshot(context.Background())
			if err != nil {
				return err
			}
			if rc != nil {
				data, rerr := io.ReadAll(rc)
				_ = rc.Close()
				if rerr != nil {
					return rerr
				}
				if diskLSN > appliedLSN {
					if err := applier.ApplyReplicatedSnapshot(diskLSN, data); err != nil {
						return err
					}
					w.mu.Lock()
					if diskLSN > w.appliedLSN {
						w.appliedLSN = diskLSN
					}
					w.mu.Unlock()
					continue
				}
			}
			w.mu.Lock()
		}

		var toApply []LogEntry
		maxHandledLSN := w.appliedLSN
		collect := func(list []LogEntry) {
			for _, e := range list {
				if e.Index > commitIdx {
					break
				}
				if len(e.Frames) == 0 {
					delete(w.leaderHandled, e.Index)
					continue
				}
				if e.LastLSN() <= maxHandledLSN {
					delete(w.leaderHandled, e.Index)
					continue
				}
				if _, handled := w.leaderHandled[e.Index]; handled {
					delete(w.leaderHandled, e.Index)
					maxHandledLSN = e.LastLSN()
					continue
				}
				toApply = append(toApply, e)
				if len(toApply) >= 64 {
					return
				}
			}
		}
		collect(w.retained)
		if len(toApply) < 64 {
			collect(w.entries)
		}
		if maxHandledLSN > w.appliedLSN {
			w.appliedLSN = maxHandledLSN
		}
		if len(toApply) == 0 {
			w.mu.Unlock()
			return nil
		}
		w.mu.Unlock()

		for _, e := range toApply {
			if err := applier.ApplyReplicatedFrames(e.FirstLSN, e.Frames); err != nil {
				return err
			}
			w.mu.Lock()
			if e.LastLSN() > w.appliedLSN {
				w.appliedLSN = e.LastLSN()
			}
			w.mu.Unlock()
		}
	}
}

// Close shuts down consensus goroutines, RPC transport, and local WAL.
func (w *WAL) Close() error {
	var firstErr error
	w.closeOnce.Do(func() {
		w.mu.Lock()
		w.closed = true
		w.failWaitersLocked(ErrClosed)
		w.mu.Unlock()
		close(w.stopCh)
		<-w.doneCh
		<-w.applyDoneCh
		if err := w.transport.Close(); err != nil && firstErr == nil {
			firstErr = err
		}
		if err := w.localWAL.Close(); err != nil && firstErr == nil {
			firstErr = err
		}
	})
	return firstErr
}

// ── Consensus main loop ──────────────────────────────────────────────────

func (w *WAL) runLoop() {
	defer close(w.doneCh)

	electionTimer := time.NewTimer(w.randElectionTimeout())
	defer electionTimer.Stop()
	hbTicker := time.NewTicker(w.cfg.HeartbeatInterval)
	defer hbTicker.Stop()

	for {
		select {
		case <-w.stopCh:
			return

		case <-electionTimer.C:
			w.mu.Lock()
			needElection := w.role != roleLeader && time.Since(w.lastContact) >= w.cfg.ElectionTimeoutMin
			w.mu.Unlock()
			if needElection {
				w.startElection()
			}
			resetTimer(electionTimer, w.randElectionTimeout())

		case <-hbTicker.C:
			w.mu.Lock()
			isLeader := w.role == roleLeader
			w.mu.Unlock()
			if isLeader {
				w.broadcastAppendEntries()
			}

		case <-w.replicateCh:
			w.mu.Lock()
			isLeader := w.role == roleLeader
			w.mu.Unlock()
			if isLeader {
				w.broadcastAppendEntries()
			}
		}
	}
}

func (w *WAL) triggerReplicate() {
	select {
	case w.replicateCh <- struct{}{}:
	default:
	}
}

func (w *WAL) startElection() {
	w.mu.Lock()
	if w.closed {
		w.mu.Unlock()
		return
	}
	prevRole := w.role
	prevTerm := w.currentTerm
	prevVotedFor := w.votedFor
	prevLeader := w.leaderID

	w.role = roleCandidate
	w.currentTerm++
	w.votedFor = w.cfg.NodeID
	w.leaderID = ""
	if err := w.saveMetaLocked(); err != nil {
		w.role = prevRole
		w.currentTerm = prevTerm
		w.votedFor = prevVotedFor
		w.leaderID = prevLeader
		w.mu.Unlock()
		slog.Error("raft wal: save meta on election failed; aborting election", "node", w.cfg.NodeID, "err", err)
		return
	}
	w.lastContact = time.Now()
	term := w.currentTerm
	lastIdx := w.lastLogIndexLocked()
	lastTerm := w.lastLogTermLocked()
	peers := append([]Peer(nil), w.cfg.Peers...)
	quorum := w.quorumSize()
	w.mu.Unlock()

	if quorum == 1 {
		w.becomeLeader(term)
		return
	}

	args := RequestVoteArgs{
		Term:         term,
		CandidateID:  w.cfg.NodeID,
		LastLogIndex: lastIdx,
		LastLogTerm:  lastTerm,
	}

	var votesMu sync.Mutex
	votes := 1 // self vote
	for _, peer := range peers {
		if peer.ID == w.cfg.NodeID {
			continue
		}
		go func(p Peer) {
			ctx, cancel := context.WithTimeout(context.Background(), rpcTimeout)
			defer cancel()
			reply, err := w.transport.RequestVote(ctx, p, args)
			if err != nil {
				return
			}
			w.mu.Lock()
			if reply.Term > w.currentTerm {
				_ = w.stepDownLocked(reply.Term, "")
				w.mu.Unlock()
				return
			}
			if w.role != roleCandidate || w.currentTerm != term {
				w.mu.Unlock()
				return
			}
			w.mu.Unlock()

			if reply.VoteGranted {
				votesMu.Lock()
				votes++
				won := votes == quorum
				votesMu.Unlock()
				if won {
					w.becomeLeader(term)
				}
			}
		}(peer)
	}
}

func (w *WAL) becomeLeader(term uint64) {
	w.mu.Lock()
	if w.closed || w.currentTerm != term || (w.role != roleCandidate && w.quorumSize() > 1) {
		w.mu.Unlock()
		return
	}
	w.role = roleLeader
	w.leaderID = w.cfg.NodeID
	nextIdx := w.lastLogIndexLocked() + 1
	for _, p := range w.cfg.Peers {
		w.nextIndex[p.ID] = nextIdx
		w.matchIndex[p.ID] = 0
	}
	w.matchIndex[w.cfg.NodeID] = w.lastLogIndexLocked()
	// Raft §5.4.2: append a zero-frame barrier entry in the new term so any
	// previously replicated entries from earlier terms commit as soon as a
	// quorum acknowledges this term's barrier.
	barrier := LogEntry{
		Index:    nextIdx,
		Term:     term,
		FirstLSN: w.lastLogLSNLocked(),
	}
	if err := w.persistEntryLocked(context.Background(), &barrier); err == nil {
		w.entries = append(w.entries, barrier)
		w.matchIndex[w.cfg.NodeID] = barrier.Index
		w.nextIndex[w.cfg.NodeID] = barrier.Index + 1
		w.leaderBarrierIdx = barrier.Index
	} else {
		w.leaderBarrierIdx = w.lastLogIndexLocked()
	}
	singleNode := w.quorumSize() == 1
	if singleNode {
		w.commitIndex = w.lastLogIndexLocked()
	}
	w.mu.Unlock()
	if singleNode {
		w.triggerApply()
	}
	w.broadcastAppendEntries()
}

func (w *WAL) broadcastAppendEntries() {
	w.mu.Lock()
	if w.closed || w.role != roleLeader {
		w.mu.Unlock()
		return
	}
	peers := append([]Peer(nil), w.cfg.Peers...)
	term := w.currentTerm
	w.mu.Unlock()

	for _, peer := range peers {
		if peer.ID == w.cfg.NodeID {
			continue
		}
		go w.replicateToPeer(peer, term)
	}
}

func (w *WAL) replicateToPeer(peer Peer, term uint64) {
	w.mu.Lock()
	if w.closed || w.role != roleLeader || w.currentTerm != term {
		w.mu.Unlock()
		return
	}
	nextIdx := w.nextIndex[peer.ID]
	if nextIdx <= w.snapshotIndex {
		// Follower is behind our compacted snapshot: stream InstallSnapshot.
		snapIdx := w.snapshotIndex
		snapTerm := w.snapshotTerm
		snapLSN := w.snapshotLSN
		w.mu.Unlock()

		ctx, cancel := context.WithTimeout(context.Background(), snapshotRPCTimeout)
		defer cancel()
		_, rc, err := w.localWAL.LatestSnapshot(ctx)
		if err != nil || rc == nil {
			return
		}
		data, rerr := io.ReadAll(rc)
		_ = rc.Close()
		if rerr != nil {
			return
		}
		reply, err := w.transport.InstallSnapshot(ctx, peer, InstallSnapshotArgs{
			Term:              term,
			LeaderID:          w.cfg.NodeID,
			LastIncludedIndex: snapIdx,
			LastIncludedTerm:  snapTerm,
			LastIncludedLSN:   snapLSN,
			Data:              data,
		})
		if err != nil {
			return
		}
		w.mu.Lock()
		defer w.mu.Unlock()
		if reply.Term > w.currentTerm {
			_ = w.stepDownLocked(reply.Term, "")
			return
		}
		if w.role == roleLeader && w.currentTerm == term {
			if snapIdx > w.matchIndex[peer.ID] {
				w.matchIndex[peer.ID] = snapIdx
			}
			if snapIdx+1 > w.nextIndex[peer.ID] {
				w.nextIndex[peer.ID] = snapIdx + 1
			}
		}
		return
	}

	prevIdx := nextIdx - 1
	prevTerm := w.termAtLocked(prevIdx)
	var ents []LogEntry
	startPos := int(nextIdx - w.snapshotIndex - 1)
	if startPos >= 0 && startPos < len(w.entries) {
		end := min(startPos+maxBatchApply, len(w.entries))
		ents = append([]LogEntry(nil), w.entries[startPos:end]...)
	}
	args := AppendEntriesArgs{
		Term:         term,
		LeaderID:     w.cfg.NodeID,
		PrevLogIndex: prevIdx,
		PrevLogTerm:  prevTerm,
		Entries:      ents,
		LeaderCommit: w.commitIndex,
	}
	w.mu.Unlock()

	ctx, cancel := context.WithTimeout(context.Background(), rpcTimeout)
	defer cancel()
	reply, err := w.transport.AppendEntries(ctx, peer, args)
	if err != nil {
		return
	}

	w.mu.Lock()
	if reply.Term > w.currentTerm {
		_ = w.stepDownLocked(reply.Term, "")
		w.mu.Unlock()
		return
	}
	if w.role != roleLeader || w.currentTerm != term {
		w.mu.Unlock()
		return
	}
	if reply.Success {
		matched := prevIdx + uint64(len(ents))
		if matched > w.matchIndex[peer.ID] {
			w.matchIndex[peer.ID] = matched
		}
		if matched+1 > w.nextIndex[peer.ID] {
			w.nextIndex[peer.ID] = matched + 1
		}
		committed := w.advanceCommitIndexLocked()
		w.mu.Unlock()
		if committed {
			w.triggerApply()
		}
		return
	}
	// Roll back nextIndex cleanly using follower conflict hint.
	if reply.ConflictIndex > 0 && reply.ConflictIndex < w.nextIndex[peer.ID] {
		w.nextIndex[peer.ID] = reply.ConflictIndex
	} else if w.nextIndex[peer.ID] > 1 {
		w.nextIndex[peer.ID]--
	}
	w.mu.Unlock()
}

// ── Inbound RPC handlers ─────────────────────────────────────────────────

func (w *WAL) HandleRequestVote(_ context.Context, args RequestVoteArgs) RequestVoteReply {
	w.mu.Lock()
	defer w.mu.Unlock()
	if w.closed {
		return RequestVoteReply{Term: w.currentTerm, VoteGranted: false}
	}
	if args.Term < w.currentTerm {
		return RequestVoteReply{Term: w.currentTerm, VoteGranted: false}
	}

	nextTerm := w.currentTerm
	nextVotedFor := w.votedFor
	if args.Term > w.currentTerm {
		w.role = roleFollower
		w.leaderID = ""
		w.failWaitersLocked(ErrNotLeader)
		nextTerm = args.Term
		nextVotedFor = ""
	}

	canVote := nextVotedFor == "" || nextVotedFor == args.CandidateID
	myLastTerm := w.lastLogTermLocked()
	myLastIdx := w.lastLogIndexLocked()
	upToDate := args.LastLogTerm > myLastTerm || (args.LastLogTerm == myLastTerm && args.LastLogIndex >= myLastIdx)
	grant := canVote && upToDate
	if grant {
		nextVotedFor = args.CandidateID
	}

	if nextTerm != w.currentTerm || nextVotedFor != w.votedFor {
		prevTerm, prevVoted := w.currentTerm, w.votedFor
		w.currentTerm = nextTerm
		w.votedFor = nextVotedFor
		if err := w.saveMetaLocked(); err != nil {
			w.currentTerm = prevTerm
			w.votedFor = prevVoted
			slog.Error("raft wal: save meta on request vote failed; denying vote",
				"node", w.cfg.NodeID, "candidate", args.CandidateID, "term", args.Term, "err", err)
			return RequestVoteReply{Term: w.currentTerm, VoteGranted: false}
		}
	}
	if grant {
		w.lastContact = time.Now()
	}
	return RequestVoteReply{Term: w.currentTerm, VoteGranted: grant}
}

func (w *WAL) HandleAppendEntries(ctx context.Context, args AppendEntriesArgs) AppendEntriesReply {
	w.mu.Lock()
	if w.closed {
		term := w.currentTerm
		w.mu.Unlock()
		return AppendEntriesReply{Term: term, Success: false}
	}
	if args.Term < w.currentTerm {
		term := w.currentTerm
		w.mu.Unlock()
		return AppendEntriesReply{Term: term, Success: false}
	}
	if args.Term > w.currentTerm || w.role != roleFollower {
		if err := w.stepDownLocked(args.Term, args.LeaderID); err != nil {
			term := w.currentTerm
			w.mu.Unlock()
			return AppendEntriesReply{Term: term, Success: false}
		}
	} else {
		w.leaderID = args.LeaderID
	}
	w.lastContact = time.Now()

	// Consistency check on PrevLogIndex / PrevLogTerm.
	if args.PrevLogIndex < w.snapshotIndex {
		reply := AppendEntriesReply{Term: w.currentTerm, Success: false, ConflictIndex: w.snapshotIndex + 1}
		w.mu.Unlock()
		return reply
	}
	lastIdx := w.lastLogIndexLocked()
	if args.PrevLogIndex > lastIdx {
		reply := AppendEntriesReply{Term: w.currentTerm, Success: false, ConflictIndex: lastIdx + 1}
		w.mu.Unlock()
		return reply
	}
	if args.PrevLogIndex > 0 && w.termAtLocked(args.PrevLogIndex) != args.PrevLogTerm {
		conflictTerm := w.termAtLocked(args.PrevLogIndex)
		ci := args.PrevLogIndex
		for ci > w.snapshotIndex+1 && w.termAtLocked(ci-1) == conflictTerm {
			ci--
		}
		reply := AppendEntriesReply{
			Term:          w.currentTerm,
			Success:       false,
			ConflictIndex: ci,
			ConflictTerm:  conflictTerm,
		}
		w.mu.Unlock()
		return reply
	}

	// Append / reconcile new entries durably.
	for i := range args.Entries {
		e := args.Entries[i]
		if e.Index <= w.snapshotIndex {
			continue
		}
		pos := int(e.Index - w.snapshotIndex - 1)
		if pos < len(w.entries) {
			if w.entries[pos].Term == e.Term {
				continue
			}
			// Truncate conflicting uncommitted suffix.
			for _, dropped := range w.entries[pos:] {
				delete(w.leaderHandled, dropped.Index)
			}
			w.entries = w.entries[:pos]
		}
		if err := w.persistEntryLocked(ctx, &e); err != nil {
			slog.Error("raft wal: follower persist entry failed", "node", w.cfg.NodeID, "index", e.Index, "err", err)
			term := w.currentTerm
			w.mu.Unlock()
			return AppendEntriesReply{Term: term, Success: false}
		}
		w.entries = append(w.entries, e)
	}

	advanced := false
	if args.LeaderCommit > w.commitIndex {
		// Only as far as this request reached: entries after it may be a failed
		// leader's, which the current one has not replaced yet.
		newCommit := min(args.LeaderCommit, args.PrevLogIndex+uint64(len(args.Entries)))
		if newCommit > w.commitIndex {
			w.commitIndex = newCommit
			advanced = true
		}
	}
	term := w.currentTerm
	w.mu.Unlock()
	if advanced {
		w.triggerApply()
	}
	return AppendEntriesReply{Term: term, Success: true}
}

func (w *WAL) HandleInstallSnapshot(ctx context.Context, args InstallSnapshotArgs) InstallSnapshotReply {
	w.mu.Lock()
	if w.closed || args.Term < w.currentTerm {
		term := w.currentTerm
		w.mu.Unlock()
		return InstallSnapshotReply{Term: term}
	}
	if args.Term > w.currentTerm || w.role != roleFollower {
		if err := w.stepDownLocked(args.Term, args.LeaderID); err != nil {
			term := w.currentTerm
			w.mu.Unlock()
			return InstallSnapshotReply{Term: term}
		}
	} else {
		w.leaderID = args.LeaderID
	}
	w.lastContact = time.Now()

	if args.LastIncludedIndex <= w.snapshotIndex {
		term := w.currentTerm
		w.mu.Unlock()
		return InstallSnapshotReply{Term: term}
	}
	if err := w.localWAL.WriteSnapshot(ctx, args.LastIncludedLSN, bytes.NewReader(args.Data)); err != nil {
		slog.Error("raft wal: install snapshot write failed", "node", w.cfg.NodeID, "err", err)
		term := w.currentTerm
		w.mu.Unlock()
		return InstallSnapshotReply{Term: term}
	}

	prevIdx, prevTerm, prevLSN := w.snapshotIndex, w.snapshotTerm, w.snapshotLSN
	w.snapshotIndex = args.LastIncludedIndex
	w.snapshotTerm = args.LastIncludedTerm
	w.snapshotLSN = args.LastIncludedLSN
	if err := w.saveMetaLocked(); err != nil {
		w.snapshotIndex, w.snapshotTerm, w.snapshotLSN = prevIdx, prevTerm, prevLSN
		slog.Error("raft wal: save meta on install snapshot failed", "node", w.cfg.NodeID, "err", err)
		term := w.currentTerm
		w.mu.Unlock()
		return InstallSnapshotReply{Term: term}
	}

	// Trim any entries covered by the installed snapshot.
	var maxCompactedLocal uint64
	for _, e := range w.retained {
		if e.localLSN > maxCompactedLocal {
			maxCompactedLocal = e.localLSN
		}
	}
	w.retained = nil
	var kept []LogEntry
	for _, e := range w.entries {
		if e.Index > args.LastIncludedIndex {
			kept = append(kept, e)
		} else {
			if e.localLSN > maxCompactedLocal {
				maxCompactedLocal = e.localLSN
			}
			delete(w.leaderHandled, e.Index)
		}
	}
	if maxCompactedLocal > w.snapshotLocalLSN {
		w.snapshotLocalLSN = maxCompactedLocal
	}
	w.entries = kept
	if args.LastIncludedIndex > w.commitIndex {
		w.commitIndex = args.LastIncludedIndex
	}
	term := w.currentTerm
	w.mu.Unlock()
	w.triggerApply()
	return InstallSnapshotReply{Term: term}
}

// ── Internal state helpers (caller holds w.mu) ───────────────────────────

func (w *WAL) quorumSize() int {
	return len(w.cfg.Peers)/2 + 1
}

func (w *WAL) lastLogIndexLocked() uint64 {
	if len(w.entries) == 0 {
		return w.snapshotIndex
	}
	return w.entries[len(w.entries)-1].Index
}

func (w *WAL) lastLogTermLocked() uint64 {
	if len(w.entries) == 0 {
		return w.snapshotTerm
	}
	return w.entries[len(w.entries)-1].Term
}

func (w *WAL) lastLogLSNLocked() uint64 {
	if len(w.entries) == 0 {
		return w.snapshotLSN
	}
	return w.entries[len(w.entries)-1].LastLSN()
}

func (w *WAL) lastCommittedLSNLocked() uint64 {
	lsn := w.snapshotLSN
	for _, e := range w.entries {
		if e.Index > w.commitIndex {
			break
		}
		if e.LastLSN() > lsn {
			lsn = e.LastLSN()
		}
	}
	return lsn
}

func (w *WAL) termAtLocked(index uint64) uint64 {
	if index == 0 {
		return 0
	}
	if index == w.snapshotIndex {
		return w.snapshotTerm
	}
	if index < w.snapshotIndex {
		return 0
	}
	pos := int(index - w.snapshotIndex - 1)
	if pos < 0 || pos >= len(w.entries) {
		return 0
	}
	return w.entries[pos].Term
}

func (w *WAL) stepDownLocked(newTerm uint64, leaderID string) error {
	w.role = roleFollower
	w.lastContact = time.Now()
	w.failWaitersLocked(ErrNotLeader)
	if newTerm > w.currentTerm {
		prevTerm := w.currentTerm
		prevVoted := w.votedFor
		prevLeader := w.leaderID
		w.currentTerm = newTerm
		w.votedFor = ""
		w.leaderID = leaderID
		if err := w.saveMetaLocked(); err != nil {
			w.currentTerm = prevTerm
			w.votedFor = prevVoted
			w.leaderID = prevLeader
			slog.Error("raft wal: save meta on step down failed", "node", w.cfg.NodeID, "term", newTerm, "err", err)
			return err
		}
		return nil
	}
	w.leaderID = leaderID
	return nil
}

func (w *WAL) advanceCommitIndexLocked() bool {
	matches := make([]uint64, 0, len(w.cfg.Peers))
	for _, p := range w.cfg.Peers {
		matches = append(matches, w.matchIndex[p.ID])
	}
	slices.Sort(matches)
	// Quorum index is the median (or lower-upper majority element).
	quorumIdx := matches[len(matches)-w.quorumSize()]
	if quorumIdx > w.commitIndex && w.termAtLocked(quorumIdx) == w.currentTerm {
		w.commitIndex = quorumIdx
		rem := w.waiters[:0]
		for _, wt := range w.waiters {
			if wt.index <= w.commitIndex {
				if wt.term == w.termAtLocked(wt.index) {
					w.leaderHandled[wt.index] = struct{}{}
					wt.ch <- nil
				} else {
					wt.ch <- ErrNotLeader
				}
				continue
			}
			rem = append(rem, wt)
		}
		w.waiters = rem
		return true
	}
	return false
}

func (w *WAL) removeWaiterLocked(ch chan error) {
	for i := range w.waiters {
		if w.waiters[i].ch == ch {
			w.waiters = slices.Delete(w.waiters, i, i+1)
			return
		}
	}
}

func (w *WAL) failWaitersLocked(err error) {
	for _, wt := range w.waiters {
		wt.ch <- err
	}
	w.waiters = nil
}

func (w *WAL) persistEntryLocked(ctx context.Context, e *LogEntry) error {
	body, err := encodeEntry(*e)
	if err != nil {
		return err
	}
	localLSN, err := w.localWAL.AppendBatch(ctx, []msgstore.Frame{{
		Type: logFrameType,
		Body: body,
	}})
	if err != nil {
		return err
	}
	e.localLSN = localLSN
	return nil
}

func (w *WAL) saveMetaLocked() error {
	return saveMeta(w.cfg.Dir, persistedMeta{
		CurrentTerm:   w.currentTerm,
		VotedFor:      w.votedFor,
		SnapshotIndex: w.snapshotIndex,
		SnapshotTerm:  w.snapshotTerm,
		SnapshotLSN:   w.snapshotLSN,
	})
}

func (w *WAL) randElectionTimeout() time.Duration {
	span := w.cfg.ElectionTimeoutMax - w.cfg.ElectionTimeoutMin
	if span <= 0 {
		return w.cfg.ElectionTimeoutMin
	}
	var b [8]byte
	_, _ = rand.Read(b[:])
	off := binary.LittleEndian.Uint64(b[:]) % uint64(span)
	return w.cfg.ElectionTimeoutMin + time.Duration(off) //nolint:gosec // bounded by span
}

func resetTimer(t *time.Timer, d time.Duration) {
	if !t.Stop() {
		select {
		case <-t.C:
		default:
		}
	}
	t.Reset(d)
}

func loadMeta(dir string) (persistedMeta, error) {
	p := filepath.Join(dir, metaFileName)
	raw, err := os.ReadFile(p) //nolint:gosec // controlled local WAL directory
	if errors.Is(err, os.ErrNotExist) {
		return persistedMeta{}, nil
	}
	if err != nil {
		return persistedMeta{}, fmt.Errorf("raft wal: read meta: %w", err)
	}
	var m persistedMeta
	if err := json.Unmarshal(raw, &m); err != nil {
		return persistedMeta{}, fmt.Errorf("%w: decode raft meta: %w", msgstore.ErrCorruptWAL, err)
	}
	return m, nil
}

func saveMeta(dir string, m persistedMeta) error {
	raw, err := json.Marshal(m)
	if err != nil {
		return err
	}
	tmp := filepath.Join(dir, metaFileName+".tmp")
	dst := filepath.Join(dir, metaFileName)
	f, err := os.OpenFile(tmp, os.O_CREATE|os.O_WRONLY|os.O_TRUNC, 0o600) //nolint:gosec // controlled local WAL directory
	if err != nil {
		return fmt.Errorf("raft wal: open tmp meta: %w", err)
	}
	if _, err := f.Write(raw); err != nil {
		_ = f.Close()
		return err
	}
	if err := f.Sync(); err != nil {
		_ = f.Close()
		return err
	}
	if err := f.Close(); err != nil {
		return err
	}
	if err := os.Rename(tmp, dst); err != nil { //nolint:gosec // controlled local WAL directory
		return err
	}
	return syncDir(dir)
}

func syncDir(dir string) error {
	if runtime.GOOS == "windows" {
		return nil
	}
	d, err := os.Open(dir) //nolint:gosec // controlled local WAL directory
	if err != nil {
		return err
	}
	syncErr := d.Sync()
	closeErr := d.Close()
	if syncErr != nil {
		return syncErr
	}
	return closeErr
}
