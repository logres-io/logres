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
	"slices"
	"sync"
	"time"

	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore/wal/local"
)

type role uint8

const (
	roleFollower role = iota
	roleCandidate
	roleLeader
)

const (
	metaFileName  = "raft_meta.json"
	logFrameType  = msgstore.FrameType(250) // internal Raft log entry carrier inside local WAL
	rpcTimeout    = 2 * time.Second
	maxBatchApply = 256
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

	mu            sync.Mutex
	role          role
	currentTerm   uint64
	votedFor      string
	leaderID      string
	snapshotIndex uint64
	snapshotTerm  uint64
	snapshotLSN   uint64
	// entries holds replicated entries with Index > snapshotIndex in strictly
	// ascending index order (entries[i].Index == snapshotIndex + 1 + i).
	entries     []LogEntry
	commitIndex uint64
	nextIndex   map[string]uint64
	matchIndex  map[string]uint64
	waiters     []commitWaiter
	lastContact time.Time
	closed      bool

	replicateCh chan struct{}
	stopCh      chan struct{}
	doneCh      chan struct{}
	closeOnce   sync.Once
}

var _ msgstore.WALBackend = (*WAL)(nil)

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

	lw, err := local.Open(cfg.Dir, local.Options{SyncMode: cfg.SyncMode})
	if err != nil {
		return nil, fmt.Errorf("raft wal: open local storage: %w", err)
	}

	meta, err := loadMeta(cfg.Dir)
	if err != nil {
		_ = lw.Close()
		return nil, err
	}

	// Recover persisted Raft log entries from local WAL.
	var entries []LogEntry
	if err := lw.Replay(ctx, 0, func(_ uint64, f msgstore.Frame) error {
		if f.Type != logFrameType {
			return nil
		}
		e, derr := decodeEntry(f.Body)
		if derr != nil {
			return derr
		}
		if e.Index <= meta.SnapshotIndex {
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
		tr = NewHTTPTransport(cfg.BindAddr)
	}

	w := &WAL{
		cfg:           cfg,
		localWAL:      lw,
		transport:     tr,
		role:          roleFollower,
		currentTerm:   meta.CurrentTerm,
		votedFor:      meta.VotedFor,
		snapshotIndex: meta.SnapshotIndex,
		snapshotTerm:  meta.SnapshotTerm,
		snapshotLSN:   meta.SnapshotLSN,
		entries:       entries,
		commitIndex:   meta.SnapshotIndex,
		nextIndex:     make(map[string]uint64),
		matchIndex:    make(map[string]uint64),
		lastContact:   time.Now(),
		replicateCh:   make(chan struct{}, 1),
		stopCh:        make(chan struct{}),
		doneCh:        make(chan struct{}),
	}

	if err := tr.Start(w); err != nil {
		_ = lw.Close()
		return nil, err
	}
	go w.runLoop()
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
	if err := w.persistEntryLocked(ctx, entry); err != nil {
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
		w.mu.Unlock()
		return lastLSN, nil
	}

	waitCh := make(chan error, 1)
	w.waiters = append(w.waiters, commitWaiter{index: nextIdx, term: entry.Term, ch: waitCh})
	w.mu.Unlock()

	w.triggerReplicate()

	select {
	case err := <-waitCh:
		if err != nil {
			return 0, err
		}
		return lastLSN, nil
	case <-ctx.Done():
		return 0, ctx.Err()
	case <-w.stopCh:
		return 0, ErrClosed
	}
}

// Replay streams every quorum-committed WAL frame with LSN > afterLSN in order.
func (w *WAL) Replay(_ context.Context, afterLSN uint64, fn func(lsn uint64, f msgstore.Frame) error) error {
	w.mu.Lock()
	var committed []LogEntry
	for _, e := range w.entries {
		if e.Index > w.commitIndex {
			break
		}
		if e.LastLSN() <= afterLSN {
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
		w.entries = append([]LogEntry(nil), w.entries[cut:]...)
		w.snapshotIndex = snapIdx
		w.snapshotTerm = snapTerm
		w.snapshotLSN = snapLSN
		return w.saveMetaLocked()
	}
	if snapLSN > w.snapshotLSN {
		w.snapshotLSN = snapLSN
		return w.saveMetaLocked()
	}
	return nil
}

// LatestSnapshot returns the highest durable local snapshot.
func (w *WAL) LatestSnapshot(ctx context.Context) (uint64, io.ReadCloser, error) {
	return w.localWAL.LatestSnapshot(ctx)
}

// PruneBefore delegates local WAL segment pruning strictly below keepLSN.
func (w *WAL) PruneBefore(ctx context.Context, keepLSN uint64) error {
	return w.localWAL.PruneBefore(ctx, keepLSN)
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
	w.role = roleCandidate
	w.currentTerm++
	w.votedFor = w.cfg.NodeID
	w.leaderID = ""
	w.lastContact = time.Now()
	if err := w.saveMetaLocked(); err != nil {
		slog.Warn("raft wal: save meta on election failed", "node", w.cfg.NodeID, "err", err)
	}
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
				w.stepDownLocked(reply.Term, "")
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
	if err := w.persistEntryLocked(context.Background(), barrier); err == nil {
		w.entries = append(w.entries, barrier)
		w.matchIndex[w.cfg.NodeID] = barrier.Index
		w.nextIndex[w.cfg.NodeID] = barrier.Index + 1
	}
	if w.quorumSize() == 1 {
		w.commitIndex = w.lastLogIndexLocked()
	}
	w.mu.Unlock()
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

		ctx, cancel := context.WithTimeout(context.Background(), rpcTimeout)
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
			w.stepDownLocked(reply.Term, "")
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
	defer w.mu.Unlock()
	if reply.Term > w.currentTerm {
		w.stepDownLocked(reply.Term, "")
		return
	}
	if w.role != roleLeader || w.currentTerm != term {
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
		w.advanceCommitIndexLocked()
		return
	}
	// Roll back nextIndex cleanly using follower conflict hint.
	if reply.ConflictIndex > 0 && reply.ConflictIndex < w.nextIndex[peer.ID] {
		w.nextIndex[peer.ID] = reply.ConflictIndex
	} else if w.nextIndex[peer.ID] > 1 {
		w.nextIndex[peer.ID]--
	}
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
	if args.Term > w.currentTerm {
		w.stepDownLocked(args.Term, "")
	}
	canVote := w.votedFor == "" || w.votedFor == args.CandidateID
	myLastTerm := w.lastLogTermLocked()
	myLastIdx := w.lastLogIndexLocked()
	upToDate := args.LastLogTerm > myLastTerm || (args.LastLogTerm == myLastTerm && args.LastLogIndex >= myLastIdx)

	if canVote && upToDate {
		w.votedFor = args.CandidateID
		w.lastContact = time.Now()
		_ = w.saveMetaLocked()
		return RequestVoteReply{Term: w.currentTerm, VoteGranted: true}
	}
	return RequestVoteReply{Term: w.currentTerm, VoteGranted: false}
}

func (w *WAL) HandleAppendEntries(ctx context.Context, args AppendEntriesArgs) AppendEntriesReply {
	w.mu.Lock()
	defer w.mu.Unlock()
	if w.closed {
		return AppendEntriesReply{Term: w.currentTerm, Success: false}
	}
	if args.Term < w.currentTerm {
		return AppendEntriesReply{Term: w.currentTerm, Success: false}
	}
	if args.Term > w.currentTerm || w.role != roleFollower {
		w.stepDownLocked(args.Term, args.LeaderID)
	} else {
		w.leaderID = args.LeaderID
	}
	w.lastContact = time.Now()

	// Consistency check on PrevLogIndex / PrevLogTerm.
	if args.PrevLogIndex < w.snapshotIndex {
		return AppendEntriesReply{Term: w.currentTerm, Success: false, ConflictIndex: w.snapshotIndex + 1}
	}
	lastIdx := w.lastLogIndexLocked()
	if args.PrevLogIndex > lastIdx {
		return AppendEntriesReply{Term: w.currentTerm, Success: false, ConflictIndex: lastIdx + 1}
	}
	if args.PrevLogIndex > 0 && w.termAtLocked(args.PrevLogIndex) != args.PrevLogTerm {
		conflictTerm := w.termAtLocked(args.PrevLogIndex)
		ci := args.PrevLogIndex
		for ci > w.snapshotIndex+1 && w.termAtLocked(ci-1) == conflictTerm {
			ci--
		}
		return AppendEntriesReply{
			Term:          w.currentTerm,
			Success:       false,
			ConflictIndex: ci,
			ConflictTerm:  conflictTerm,
		}
	}

	// Append / reconcile new entries durably.
	for _, e := range args.Entries {
		if e.Index <= w.snapshotIndex {
			continue
		}
		pos := int(e.Index - w.snapshotIndex - 1)
		if pos < len(w.entries) {
			if w.entries[pos].Term == e.Term {
				continue
			}
			// Truncate conflicting uncommitted suffix.
			w.entries = w.entries[:pos]
		}
		if err := w.persistEntryLocked(ctx, e); err != nil {
			slog.Error("raft wal: follower persist entry failed", "node", w.cfg.NodeID, "index", e.Index, "err", err)
			return AppendEntriesReply{Term: w.currentTerm, Success: false}
		}
		w.entries = append(w.entries, e)
	}

	if args.LeaderCommit > w.commitIndex {
		newCommit := min(args.LeaderCommit, w.lastLogIndexLocked())
		if newCommit > w.commitIndex {
			w.commitIndex = newCommit
		}
	}
	return AppendEntriesReply{Term: w.currentTerm, Success: true}
}

func (w *WAL) HandleInstallSnapshot(ctx context.Context, args InstallSnapshotArgs) InstallSnapshotReply {
	w.mu.Lock()
	defer w.mu.Unlock()
	if w.closed || args.Term < w.currentTerm {
		return InstallSnapshotReply{Term: w.currentTerm}
	}
	if args.Term > w.currentTerm || w.role != roleFollower {
		w.stepDownLocked(args.Term, args.LeaderID)
	} else {
		w.leaderID = args.LeaderID
	}
	w.lastContact = time.Now()

	if args.LastIncludedIndex <= w.snapshotIndex {
		return InstallSnapshotReply{Term: w.currentTerm}
	}
	if err := w.localWAL.WriteSnapshot(ctx, args.LastIncludedLSN, bytes.NewReader(args.Data)); err != nil {
		slog.Error("raft wal: install snapshot write failed", "node", w.cfg.NodeID, "err", err)
		return InstallSnapshotReply{Term: w.currentTerm}
	}
	// Trim any entries covered by the installed snapshot.
	var kept []LogEntry
	for _, e := range w.entries {
		if e.Index > args.LastIncludedIndex {
			kept = append(kept, e)
		}
	}
	w.entries = kept
	w.snapshotIndex = args.LastIncludedIndex
	w.snapshotTerm = args.LastIncludedTerm
	w.snapshotLSN = args.LastIncludedLSN
	if args.LastIncludedIndex > w.commitIndex {
		w.commitIndex = args.LastIncludedIndex
	}
	_ = w.saveMetaLocked()
	return InstallSnapshotReply{Term: w.currentTerm}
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

func (w *WAL) stepDownLocked(newTerm uint64, leaderID string) {
	w.role = roleFollower
	if newTerm > w.currentTerm {
		w.currentTerm = newTerm
		w.votedFor = ""
	}
	w.leaderID = leaderID
	w.lastContact = time.Now()
	w.failWaitersLocked(ErrNotLeader)
	_ = w.saveMetaLocked()
}

func (w *WAL) advanceCommitIndexLocked() {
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
					wt.ch <- nil
				} else {
					wt.ch <- ErrNotLeader
				}
				continue
			}
			rem = append(rem, wt)
		}
		w.waiters = rem
	}
}

func (w *WAL) failWaitersLocked(err error) {
	for _, wt := range w.waiters {
		wt.ch <- err
	}
	w.waiters = nil
}

func (w *WAL) persistEntryLocked(ctx context.Context, e LogEntry) error {
	body, err := encodeEntry(e)
	if err != nil {
		return err
	}
	_, err = w.localWAL.AppendBatch(ctx, []msgstore.Frame{{
		Type: logFrameType,
		Body: body,
	}})
	return err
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
	return os.Rename(tmp, dst) //nolint:gosec // controlled local WAL directory
}
