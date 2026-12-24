package raft

import (
	"context"
	"testing"
	"time"

	"github.com/logres-io/logres/internal/msgstore"
)

// A follower holds entries 1-300 of term 1. Entries 281-300 never reached a
// quorum: the next leader has its own from 281 on, committed. The follower's
// conflict hint sends that leader back to index 1, so its first batch (256
// entries, all matching) ends before the stale tail, and names commit index 300.
func TestFollowerCommitsOnlyWhatTheLeaderSent(t *testing.T) {
	ctx := context.Background()
	w, err := Open(ctx, Config{
		NodeID: "n1", Dir: t.TempDir(),
		Peers:              []Peer{{ID: "n1"}, {ID: "n2"}, {ID: "n3"}},
		Transport:          NewMemNetwork().NodeTransport("n1"),
		ElectionTimeoutMin: time.Hour, ElectionTimeoutMax: 2 * time.Hour,
	})
	if err != nil {
		t.Fatal(err)
	}
	defer func() { _ = w.Close() }()
	batch := func(term, from, to uint64) []LogEntry {
		var out []LogEntry
		for i := from; i <= to; i++ {
			out = append(out, LogEntry{Index: i, Term: term, FirstLSN: i, Frames: []msgstore.Frame{{Type: 1, Body: []byte{byte(term)}}}})
		}
		return out
	}
	if r := w.HandleAppendEntries(ctx, AppendEntriesArgs{Term: 1, LeaderID: "n2", Entries: batch(1, 1, 300)}); !r.Success {
		t.Fatal("first leader's entries refused")
	}
	r := w.HandleAppendEntries(ctx, AppendEntriesArgs{Term: 2, LeaderID: "n3", PrevLogIndex: 300, PrevLogTerm: 2, LeaderCommit: 300})
	if r.Success {
		t.Fatal("conflicting prev entry accepted")
	}
	t.Logf("conflict hint: index %d term %d", r.ConflictIndex, r.ConflictTerm)
	if r := w.HandleAppendEntries(ctx, AppendEntriesArgs{Term: 2, LeaderID: "n3", Entries: batch(1, r.ConflictIndex, maxBatchApply), LeaderCommit: 300}); !r.Success {
		t.Fatal("matching batch refused")
	}
	var stale int
	_ = w.Replay(ctx, 280, func(uint64, msgstore.Frame) error { stale++; return nil })
	if got := w.CommitIndex(); got > maxBatchApply || stale > 0 {
		t.Fatalf("commit index %d after a batch that ended at %d; %d stale frames replay as committed", got, maxBatchApply, stale)
	}
}
