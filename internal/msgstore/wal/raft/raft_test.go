package raft_test

import (
	"bytes"
	"context"
	"encoding/json"
	"fmt"
	"io"
	"net"
	"sync"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore/conformance"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore/engine"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore/wal/local"
	"github.com/flowcatalyst/flowcatalyst-go/internal/msgstore/wal/raft"
	"github.com/flowcatalyst/flowcatalyst-go/internal/platform/event"
	"github.com/flowcatalyst/flowcatalyst-go/internal/tsid"
)

func TestParseRaftURI(t *testing.T) {
	cfg, err := raft.ParseRaftURI("raft:///var/lib/fc/raft?id=n1&bind=127.0.0.1:7401&peers=n1=127.0.0.1:7401,n2=127.0.0.1:7402,n3=127.0.0.1:7403")
	require.NoError(t, err)
	assert.Equal(t, "/var/lib/fc/raft", cfg.Dir)
	assert.Equal(t, "n1", cfg.NodeID)
	assert.Equal(t, "127.0.0.1:7401", cfg.BindAddr)
	require.Len(t, cfg.Peers, 3)

	_, err = raft.ParseRaftURI("raft:///var/lib/fc/raft?id=n9&peers=n1=127.0.0.1:7401")
	require.Error(t, err, "peers list must include self id")

	_, err = raft.ParseRaftURI("file:///tmp/x")
	require.Error(t, err)
}

func startMemCluster(t *testing.T) (*raft.MemNetwork, []*raft.WAL) {
	t.Helper()
	ctx := context.Background()
	net := raft.NewMemNetwork()
	peers := []raft.Peer{
		{ID: "n1", Addr: "mem:n1"},
		{ID: "n2", Addr: "mem:n2"},
		{ID: "n3", Addr: "mem:n3"},
	}
	nodes := make([]*raft.WAL, 3)
	for i, p := range peers {
		w, err := raft.Open(ctx, raft.Config{
			NodeID:             p.ID,
			Dir:                t.TempDir(),
			Peers:              peers,
			SyncMode:           local.SyncFsync,
			ElectionTimeoutMin: 40 * time.Millisecond,
			ElectionTimeoutMax: 80 * time.Millisecond,
			HeartbeatInterval:  15 * time.Millisecond,
			Transport:          net.NodeTransport(p.ID),
		})
		require.NoError(t, err)
		nodes[i] = w
	}
	t.Cleanup(func() {
		for _, n := range nodes {
			_ = n.Close()
		}
	})
	return net, nodes
}

func waitForLeader(t *testing.T, nodes []*raft.WAL, excludeIdx int) (int, *raft.WAL) {
	t.Helper()
	deadline := time.Now().Add(3 * time.Second)
	for time.Now().Before(deadline) {
		for i, n := range nodes {
			if i == excludeIdx {
				continue
			}
			if n.IsLeader() {
				return i, n
			}
		}
		time.Sleep(10 * time.Millisecond)
	}
	t.Fatal("timed out waiting for Raft leader election")
	return -1, nil
}

func replayBodies(t *testing.T, w *raft.WAL, afterLSN uint64) []string {
	t.Helper()
	var out []string
	err := w.Replay(context.Background(), afterLSN, func(_ uint64, f msgstore.Frame) error {
		out = append(out, string(f.Body))
		return nil
	})
	require.NoError(t, err)
	return out
}

func TestRaft3NodeElectionReplicationAndFailover(t *testing.T) {
	ctx := context.Background()
	net, nodes := startMemCluster(t)

	lIdx, leader := waitForLeader(t, nodes, -1)
	oldLeaderID := fmt.Sprintf("n%d", lIdx+1)

	// Followers must reject direct appends with ErrNotLeader.
	follower := nodes[(lIdx+1)%3]
	_, err := follower.AppendBatch(ctx, []msgstore.Frame{{Type: msgstore.FrameEventBatch, Body: []byte("nope")}})
	require.ErrorIs(t, err, raft.ErrNotLeader)

	// Append 10 frames across 5 batches on the leader.
	var lastLSN uint64
	for i := range 5 {
		lsn, aerr := leader.AppendBatch(ctx, []msgstore.Frame{
			{Type: msgstore.FrameEventBatch, Body: fmt.Appendf(nil, "a-%d", i*2)},
			{Type: msgstore.FrameEventBatch, Body: fmt.Appendf(nil, "a-%d", i*2+1)},
		})
		require.NoError(t, aerr)
		lastLSN = lsn
	}
	assert.Equal(t, uint64(10), lastLSN)

	// Isolate the leader: remaining 2 nodes must elect a new leader!
	net.Disconnect(oldLeaderID)
	newIdx, newLeader := waitForLeader(t, nodes, lIdx)
	require.NotEqual(t, lIdx, newIdx)

	// Commit 4 more frames on the new leader.
	for i := range 2 {
		lsn, aerr := newLeader.AppendBatch(ctx, []msgstore.Frame{
			{Type: msgstore.FrameEventBatch, Body: fmt.Appendf(nil, "b-%d", i*2)},
			{Type: msgstore.FrameEventBatch, Body: fmt.Appendf(nil, "b-%d", i*2+1)},
		})
		require.NoError(t, aerr)
		lastLSN = lsn
	}
	assert.Equal(t, uint64(14), lastLSN)

	// Reconnect old leader: it must step down and replicate all 14 frames.
	net.Reconnect(oldLeaderID)
	require.Eventually(t, func() bool {
		return !leader.IsLeader() && len(replayBodies(t, leader, 0)) == 14
	}, 3*time.Second, 15*time.Millisecond, "old leader must step down and catch up")

	// All 3 nodes must hold the exact same 14 committed frames.
	want := replayBodies(t, newLeader, 0)
	require.Len(t, want, 14)
	for i, n := range nodes {
		require.Eventually(t, func() bool {
			return len(replayBodies(t, n, 0)) == 14
		}, 3*time.Second, 15*time.Millisecond)
		assert.Equal(t, want, replayBodies(t, n, 0), "node %d diverged", i)
	}
}

func TestRaftIsolatedLeaderCannotCommit(t *testing.T) {
	ctx := context.Background()
	net, nodes := startMemCluster(t)

	lIdx, leader := waitForLeader(t, nodes, -1)
	leaderID := fmt.Sprintf("n%d", lIdx+1)

	_, err := leader.AppendBatch(ctx, []msgstore.Frame{{Type: msgstore.FrameEventBatch, Body: []byte("committed-1")}})
	require.NoError(t, err)

	// Partition leader away from the majority.
	net.Disconnect(leaderID)

	// Isolated leader's append MUST NOT commit (context times out).
	isoCtx, cancel := context.WithTimeout(ctx, 150*time.Millisecond)
	defer cancel()
	_, err = leader.AppendBatch(isoCtx, []msgstore.Frame{{Type: msgstore.FrameEventBatch, Body: []byte("uncommitted-zombie")}})
	require.Error(t, err)

	// Majority elects a new leader and commits a different frame.
	_, newLeader := waitForLeader(t, nodes, lIdx)
	_, err = newLeader.AppendBatch(ctx, []msgstore.Frame{{Type: msgstore.FrameEventBatch, Body: []byte("committed-2")}})
	require.NoError(t, err)

	// Heal partition: old leader discards its uncommitted zombie entry and converges!
	net.Reconnect(leaderID)
	require.Eventually(t, func() bool {
		got := replayBodies(t, leader, 0)
		return len(got) == 2 && got[0] == "committed-1" && got[1] == "committed-2"
	}, 3*time.Second, 15*time.Millisecond)
}

func TestRaftSnapshotInstallCatchUp(t *testing.T) {
	ctx := context.Background()
	net, nodes := startMemCluster(t)

	lIdx, leader := waitForLeader(t, nodes, -1)
	lagIdx := (lIdx + 1) % 3
	lagID := fmt.Sprintf("n%d", lagIdx+1)
	lagNode := nodes[lagIdx]

	// Isolate one follower while leader commits frames 1..6 and snapshots at LSN 6.
	net.Disconnect(lagID)
	for i := range 6 {
		_, err := leader.AppendBatch(ctx, []msgstore.Frame{{Type: msgstore.FrameEventBatch, Body: fmt.Appendf(nil, "ev-%d", i)}})
		require.NoError(t, err)
	}
	require.NoError(t, leader.WriteSnapshot(ctx, 6, bytes.NewReader([]byte("snapshot-at-6"))))

	// Commit frame 7 after snapshot.
	_, err := leader.AppendBatch(ctx, []msgstore.Frame{{Type: msgstore.FrameEventBatch, Body: []byte("ev-after-snap")}})
	require.NoError(t, err)

	// Reconnect lagging follower: it must receive InstallSnapshot + frame 7!
	net.Reconnect(lagID)
	require.Eventually(t, func() bool {
		snapLSN, rc, serr := lagNode.LatestSnapshot(ctx)
		if serr != nil || rc == nil {
			return false
		}
		raw, _ := io.ReadAll(rc)
		_ = rc.Close()
		if snapLSN != 6 || string(raw) != "snapshot-at-6" {
			return false
		}
		after := replayBodies(t, lagNode, snapLSN)
		return len(after) == 1 && after[0] == "ev-after-snap"
	}, 3*time.Second, 20*time.Millisecond, "lagging follower should catch up via InstallSnapshot + tail")
}

func reservePort(t *testing.T) string {
	t.Helper()
	ln, err := (&net.ListenConfig{}).Listen(context.Background(), "tcp", "127.0.0.1:0")
	require.NoError(t, err)
	addr := ln.Addr().String()
	require.NoError(t, ln.Close())
	return addr
}

func TestRaftRealHTTPTransport3NodeCluster(t *testing.T) {
	ctx := context.Background()
	peers := []raft.Peer{
		{ID: "h1", Addr: reservePort(t)},
		{ID: "h2", Addr: reservePort(t)},
		{ID: "h3", Addr: reservePort(t)},
	}
	nodes := make([]*raft.WAL, 3)
	for i, p := range peers {
		w, err := raft.Open(ctx, raft.Config{
			NodeID:             p.ID,
			BindAddr:           p.Addr,
			Dir:                t.TempDir(),
			Peers:              peers,
			SyncMode:           local.SyncFsync,
			ElectionTimeoutMin: 80 * time.Millisecond,
			ElectionTimeoutMax: 160 * time.Millisecond,
			HeartbeatInterval:  25 * time.Millisecond,
		})
		require.NoError(t, err)
		nodes[i] = w
	}
	t.Cleanup(func() {
		for _, n := range nodes {
			_ = n.Close()
		}
	})

	_, leader := waitForLeader(t, nodes, -1)

	cfg := msgstore.DefaultConfig()
	cfg.Store = "raft:///tmp/unused"
	cfg.SyncInterval = 0
	eng, err := engine.Open(ctx, cfg, leader)
	require.NoError(t, err)
	defer func() { _ = eng.Close() }()
	st := eng.Store()

	// Measure 3-node loopback TCP Raft quorum ingest with 32 concurrent callers.
	const workers, perW = 32, 20
	start := time.Now()
	var wg sync.WaitGroup
	for range workers {
		wg.Go(func() {
			now := time.Now().UTC()
			for range perW {
				id := tsid.GenerateUntyped()
				res, ierr := st.Events.Ingest(ctx, []event.Event{{
					ID:              id,
					SpecVersion:     "1.0",
					Type:            "orders:raft:created",
					Source:          "raft-bench",
					Subject:         "ord:" + id,
					Time:            now,
					Data:            json.RawMessage(`{"ok":true}`),
					DeduplicationID: "raft-" + id,
					CreatedAt:       now,
				}})
				require.NoError(t, ierr)
				require.Equal(t, 1, res.Inserted)
			}
		})
	}
	wg.Wait()
	elapsed := time.Since(start)
	total := workers * perW
	t.Logf("3-node HTTP Raft quorum: %d single-events in %v (%.0f ev/s, term=%d, commitIdx=%d)",
		total, elapsed.Round(time.Millisecond), float64(total)/elapsed.Seconds(), leader.Term(), leader.CommitIndex())
}

func TestEngineConformanceOverRaft3Node(t *testing.T) {
	conformance.RunAll(t, func(t *testing.T) *msgstore.Store {
		t.Helper()
		ctx := context.Background()
		_, nodes := startMemCluster(t)
		_, leader := waitForLeader(t, nodes, -1)
		cfg := msgstore.DefaultConfig()
		cfg.Store = "raft:///tmp/conformance"
		cfg.SyncInterval = 0
		eng, err := engine.Open(ctx, cfg, leader)
		require.NoError(t, err)
		t.Cleanup(func() { _ = eng.Close() })
		return eng.Store()
	})
}
