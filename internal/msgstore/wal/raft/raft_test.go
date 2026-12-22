package raft_test

import (
	"bytes"
	"context"
	"crypto/ecdsa"
	"crypto/elliptic"
	"crypto/rand"
	"crypto/tls"
	"crypto/x509"
	"crypto/x509/pkix"
	"encoding/json"
	"fmt"
	"io"
	"math/big"
	"net"
	"net/http"
	"os"
	"path/filepath"
	"strings"
	"sync"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/common"
	"github.com/logres-io/logres/internal/msgstore"
	"github.com/logres-io/logres/internal/msgstore/conformance"
	"github.com/logres-io/logres/internal/msgstore/engine"
	"github.com/logres-io/logres/internal/msgstore/wal/local"
	"github.com/logres-io/logres/internal/msgstore/wal/raft"
	"github.com/logres-io/logres/internal/platform/dispatchjob"
	"github.com/logres-io/logres/internal/platform/event"
	"github.com/logres-io/logres/internal/tsid"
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
			NodeID:   p.ID,
			Dir:      t.TempDir(),
			Peers:    peers,
			SyncMode: local.SyncFsync,
			// Every append is fsynced, so a loaded machine can stall a node for
			// hundreds of milliseconds: a shorter timeout deposes a healthy leader.
			ElectionTimeoutMin: 500 * time.Millisecond,
			ElectionTimeoutMax: 1000 * time.Millisecond,
			HeartbeatInterval:  30 * time.Millisecond,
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
	deadline := time.Now().Add(15 * time.Second)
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
			NodeID:   p.ID,
			BindAddr: p.Addr,
			Dir:      t.TempDir(),
			Peers:    peers,
			SyncMode: local.SyncFsync,
			// As in startMemCluster: the callers below load the machine themselves.
			ElectionTimeoutMin: 500 * time.Millisecond,
			ElectionTimeoutMax: 1000 * time.Millisecond,
			HeartbeatInterval:  30 * time.Millisecond,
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

func TestRaftAuthDerivationListenGuardAndTransportSecurity(t *testing.T) {
	// 1. HKDF derivation & env resolution.
	assert.Empty(t, raft.DeriveAuthTokenFromAppKey(nil))
	tokA := raft.DeriveAuthTokenFromAppKey([]byte("app-key-alpha"))
	tokA2 := raft.DeriveAuthTokenFromAppKey([]byte("app-key-alpha"))
	tokB := raft.DeriveAuthTokenFromAppKey([]byte("app-key-beta"))
	assert.Len(t, tokA, 64)
	assert.Equal(t, tokA, tokA2)
	assert.NotEqual(t, tokA, tokB)

	t.Setenv("LOGRES_MSG_STORE_RAFT_SECRET", "")
	t.Setenv("FC_MSG_STORE_RAFT_SECRET", "")
	t.Setenv("LOGRES_APP_KEY", "app-key-alpha")
	parsed, err := raft.ParseRaftURI("raft:///var/lib/fc/raft?id=n1&peers=n1=10.0.0.1:7401")
	require.NoError(t, err)
	assert.Equal(t, tokA, parsed.AuthToken)

	t.Setenv("FC_MSG_STORE_RAFT_SECRET", "explicit-raft-secret")
	parsed2, err := raft.ParseRaftURI("raft:///var/lib/fc/raft?id=n1&peers=n1=10.0.0.1:7401")
	require.NoError(t, err)
	assert.Equal(t, "explicit-raft-secret", parsed2.AuthToken)
	t.Setenv("FC_MSG_STORE_RAFT_SECRET", "")
	t.Setenv("LOGRES_APP_KEY", "")
	t.Setenv("FLOWCATALYST_APP_KEY", "")

	// 2. CheckListenAddr refuses non-loopback without token, allows loopback without token.
	require.NoError(t, raft.CheckListenAddr("127.0.0.1:7401", ""))
	require.NoError(t, raft.CheckListenAddr("[::1]:7401", ""))
	require.NoError(t, raft.CheckListenAddr("localhost:7401", ""))
	require.Error(t, raft.CheckListenAddr("0.0.0.0:7401", ""))
	require.Error(t, raft.CheckListenAddr(":7401", ""))
	require.Error(t, raft.CheckListenAddr("10.0.0.5:7401", ""))
	require.NoError(t, raft.CheckListenAddr("0.0.0.0:7401", "secret-token"))

	// 3. HTTPTransport constant-time Bearer enforcement + MaxBytesReader + TLS.
	srvTLS, cliTLS := selfSignedLoopbackTLS(t)
	tr := raft.NewHTTPTransport("127.0.0.1:0")
	tr.AuthToken = "cluster-secret-v1"
	tr.TLSConfig = srvTLS
	tr.ClientTLSConfig = cliTLS

	stub := &stubRPCHandler{}
	require.NoError(t, tr.Start(stub))
	defer func() { _ = tr.Close() }()
	addr := tr.Addr()

	// Unauthenticated / wrong-token request MUST get 401.
	badClient := &http.Client{Transport: &http.Transport{TLSClientConfig: cliTLS}}
	reqNoAuth, err := http.NewRequestWithContext(context.Background(), http.MethodPost, "https://"+addr+"/raft/vote", strings.NewReader(`{}`))
	require.NoError(t, err)
	respNoAuth, err := badClient.Do(reqNoAuth)
	require.NoError(t, err)
	_ = respNoAuth.Body.Close()
	assert.Equal(t, http.StatusUnauthorized, respNoAuth.StatusCode)

	reqWrongAuth, err := http.NewRequestWithContext(context.Background(), http.MethodPost, "https://"+addr+"/raft/vote", strings.NewReader(`{}`))
	require.NoError(t, err)
	reqWrongAuth.Header.Set("Authorization", "Bearer wrong-secret")
	respWrong, err := badClient.Do(reqWrongAuth)
	require.NoError(t, err)
	_ = respWrong.Body.Close()
	assert.Equal(t, http.StatusUnauthorized, respWrong.StatusCode)

	// Oversized /raft/vote payload (> 64 KiB) MUST get 413 Request Entity Too Large.
	bigVote := `{"candidate_id":"` + strings.Repeat("x", 70<<10) + `"}`
	reqBig, err := http.NewRequestWithContext(context.Background(), http.MethodPost, "https://"+addr+"/raft/vote", strings.NewReader(bigVote))
	require.NoError(t, err)
	reqBig.Header.Set("Authorization", "Bearer cluster-secret-v1")
	respBig, err := badClient.Do(reqBig)
	require.NoError(t, err)
	_ = respBig.Body.Close()
	assert.Equal(t, http.StatusRequestEntityTooLarge, respBig.StatusCode)

	// Authenticated outbound client call over TLS succeeds.
	voteReply, err := tr.RequestVote(context.Background(), raft.Peer{ID: "n1", Addr: addr}, raft.RequestVoteArgs{
		Term: 7, CandidateID: "n2",
	})
	require.NoError(t, err)
	assert.Equal(t, uint64(7), voteReply.Term)
	assert.True(t, voteReply.VoteGranted)
}

type stubRPCHandler struct{}

func (stubRPCHandler) HandleRequestVote(_ context.Context, args raft.RequestVoteArgs) raft.RequestVoteReply {
	return raft.RequestVoteReply{Term: args.Term, VoteGranted: true}
}

func (stubRPCHandler) HandleAppendEntries(_ context.Context, args raft.AppendEntriesArgs) raft.AppendEntriesReply {
	return raft.AppendEntriesReply{Term: args.Term, Success: true}
}

func (stubRPCHandler) HandleInstallSnapshot(_ context.Context, args raft.InstallSnapshotArgs) raft.InstallSnapshotReply {
	return raft.InstallSnapshotReply{Term: args.Term}
}

func selfSignedLoopbackTLS(t *testing.T) (serverCfg, clientCfg *tls.Config) {
	t.Helper()
	priv, err := ecdsa.GenerateKey(elliptic.P256(), rand.Reader)
	require.NoError(t, err)
	tmpl := &x509.Certificate{
		SerialNumber: big.NewInt(1),
		Subject:      pkix.Name{CommonName: "127.0.0.1"},
		NotBefore:    time.Now().Add(-time.Hour),
		NotAfter:     time.Now().Add(time.Hour),
		KeyUsage:     x509.KeyUsageDigitalSignature | x509.KeyUsageKeyEncipherment,
		ExtKeyUsage:  []x509.ExtKeyUsage{x509.ExtKeyUsageServerAuth, x509.ExtKeyUsageClientAuth},
		IPAddresses:  []net.IP{net.ParseIP("127.0.0.1")},
	}
	der, err := x509.CreateCertificate(rand.Reader, tmpl, tmpl, &priv.PublicKey, priv)
	require.NoError(t, err)
	cert := tls.Certificate{Certificate: [][]byte{der}, PrivateKey: priv}
	parsedCert, err := x509.ParseCertificate(der)
	require.NoError(t, err)
	roots := x509.NewCertPool()
	roots.AddCert(parsedCert)
	return &tls.Config{
		MinVersion:   tls.VersionTLS12,
		Certificates: []tls.Certificate{cert},
	}, &tls.Config{
		MinVersion: tls.VersionTLS12,
		RootCAs:    roots,
	}
}

func TestRaftPruneBeforeCoordinateSafetyAcrossReopen(t *testing.T) {
	ctx := context.Background()
	dir := t.TempDir()

	// Single-node Raft cluster so we can test PruneBefore + disk recovery deterministically.
	net := raft.NewMemNetwork()
	peers := []raft.Peer{{ID: "n1", Addr: "mem:n1"}}
	openNode := func() *raft.WAL {
		w, err := raft.Open(ctx, raft.Config{
			NodeID:             "n1",
			Dir:                dir,
			Peers:              peers,
			SyncMode:           local.SyncFsync,
			ElectionTimeoutMin: 20 * time.Millisecond,
			ElectionTimeoutMax: 40 * time.Millisecond,
			HeartbeatInterval:  10 * time.Millisecond,
			Transport:          net.NodeTransport("n1"),
		})
		require.NoError(t, err)
		return w
	}

	w := openNode()
	_, _ = waitForLeader(t, []*raft.WAL{w}, -1)

	// Append 10 batches of 20 frames each -> message-store LSNs 1..200, while
	// local WAL LSNs are only ~1..11!
	for b := range 10 {
		frames := make([]msgstore.Frame, 20)
		for j := range 20 {
			frames[j] = msgstore.Frame{
				Type: msgstore.FrameEventBatch,
				Body: fmt.Appendf(nil, "f-%d", b*20+j+1),
			}
		}
		_, err := w.AppendBatch(ctx, frames)
		require.NoError(t, err)
	}

	// Snapshot at message-store LSN 60 (covering batches 1..3), then PruneBefore(60).
	// Unsnapshotted batches 4..10 (message-store LSNs 61..200, local WAL LSNs 5..11 < 60!)
	// MUST NOT be deleted!
	require.NoError(t, w.WriteSnapshot(ctx, 60, bytes.NewReader([]byte("snap-60"))))
	require.NoError(t, w.PruneBefore(ctx, 60))
	require.NoError(t, w.Close())

	// Reopen node from disk, win election, and verify frames 61..200 survived intact!
	w2 := openNode()
	defer func() { _ = w2.Close() }()
	_, _ = waitForLeader(t, []*raft.WAL{w2}, -1)

	got := replayBodies(t, w2, 60)
	require.Len(t, got, 140)
	assert.Equal(t, "f-61", got[0])
	assert.Equal(t, "f-200", got[139])
}

func TestRaftSaveMetaFailureDeniesUnpersistedVote(t *testing.T) {
	if os.Geteuid() == 0 {
		t.Skip("chmod 0500 does not block root")
	}
	ctx := context.Background()
	dir := t.TempDir()
	net := raft.NewMemNetwork()
	// 3-node config where peers n2/n3 are offline so n1 stays follower/candidate.
	peers := []raft.Peer{
		{ID: "n1", Addr: "mem:n1"},
		{ID: "n2", Addr: "mem:n2"},
		{ID: "n3", Addr: "mem:n3"},
	}
	w, err := raft.Open(ctx, raft.Config{
		NodeID:             "n1",
		Dir:                dir,
		Peers:              peers,
		ElectionTimeoutMin: 10 * time.Second, // suppress spontaneous elections
		ElectionTimeoutMax: 20 * time.Second,
		HeartbeatInterval:  1 * time.Second,
		Transport:          net.NodeTransport("n1"),
	})
	require.NoError(t, err)
	defer func() {
		_ = os.Chmod(dir, 0o750)
		_ = w.Close()
	}()

	// Make dir read-only so saveMeta cannot create raft_meta.json.tmp.
	require.NoError(t, os.Chmod(dir, 0o500))
	reply := w.HandleRequestVote(ctx, raft.RequestVoteArgs{
		Term:         5,
		CandidateID:  "n2",
		LastLogIndex: 10,
		LastLogTerm:  4,
	})
	assert.False(t, reply.VoteGranted, "must refuse vote when raft_meta.json cannot be persisted")
	assert.Equal(t, uint64(0), w.Term(), "in-memory term must not diverge from durable meta on save error")

	// Restore permissions: vote succeeds and persists raft_meta.json.
	require.NoError(t, os.Chmod(dir, 0o750))
	reply2 := w.HandleRequestVote(ctx, raft.RequestVoteArgs{
		Term:         5,
		CandidateID:  "n2",
		LastLogIndex: 10,
		LastLogTerm:  4,
	})
	assert.True(t, reply2.VoteGranted)
	assert.Equal(t, uint64(5), w.Term())
	_, statErr := os.Stat(filepath.Join(dir, "raft_meta.json"))
	require.NoError(t, statErr)
}

func TestRaftQuorumTimeoutMarksEngineUnhealthy(t *testing.T) {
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
			QuorumTimeout:      120 * time.Millisecond,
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

	lIdx, leader := waitForLeader(t, nodes, -1)
	cfg := msgstore.DefaultConfig()
	cfg.Store = "raft:///tmp/quorum-timeout"
	cfg.SyncInterval = 0
	eng, err := engine.Open(ctx, cfg, leader)
	require.NoError(t, err)
	defer func() { _ = eng.Close() }()
	require.True(t, eng.Healthy())

	// Partition leader from all peers and write with NO caller deadline.
	net.Disconnect(fmt.Sprintf("n%d", lIdx+1))
	start := time.Now()
	_, err = eng.Store().Events.Ingest(context.Background(), []event.Event{{
		ID:              tsid.GenerateUntyped(),
		Type:            "raft:quorum:lost",
		Source:          "test",
		DeduplicationID: "quorum-lost-1",
		CreatedAt:       time.Now().UTC(),
	}})
	require.ErrorIs(t, err, raft.ErrQuorumTimeout)
	assert.Less(t, time.Since(start), 2*time.Second)
	assert.False(t, eng.Healthy(), "lost quorum must mark Engine unhealthy")
	assert.Equal(t, msgstore.HealthDown, eng.Health(ctx).Status)
}

func TestRaft3NodeFollowerEngineHotSyncSnapshotAndFailover(t *testing.T) {
	ctx := context.Background()
	net, nodes := startMemCluster(t)
	engines := make([]*engine.Engine, len(nodes))
	for i, w := range nodes {
		cfg := msgstore.DefaultConfig()
		cfg.Store = "raft:///tmp/hot-failover"
		cfg.SyncInterval = 0
		eng, err := engine.Open(ctx, cfg, w)
		require.NoError(t, err)
		engines[i] = eng
	}
	t.Cleanup(func() {
		for _, e := range engines {
			_ = e.Close()
		}
	})

	lIdx, _ := waitForLeader(t, nodes, -1)
	leaderEng := engines[lIdx]
	leaderSt := leaderEng.Store()

	now := time.Now().UTC().Truncate(time.Millisecond)
	evID := tsid.GenerateUntyped()
	dedupKey := "failover-dedup-" + evID
	res, err := leaderSt.Events.Ingest(ctx, []event.Event{{
		ID:              evID,
		SpecVersion:     "1.0",
		Type:            "orders:raft:failover",
		Source:          "test",
		Time:            now,
		Data:            json.RawMessage(`{"step":"before-failover"}`),
		DeduplicationID: dedupKey,
		CreatedAt:       now,
	}})
	require.NoError(t, err)
	require.Equal(t, 1, res.Inserted)

	grp := "raft-grp-" + tsid.GenerateUntyped()
	j1ID := tsid.GenerateUntyped()
	j2ID := tsid.GenerateUntyped()
	rows, err := leaderSt.Jobs.CreateBatch(ctx, []dispatchjob.DispatchJob{
		{
			ID: j1ID, Kind: dispatchjob.KindEvent, Code: "orders:raft:failover",
			TargetURL: "https://example.invalid", Protocol: dispatchjob.ProtocolHTTPWebhook,
			Mode: common.DispatchBlockOnError, MessageGroup: &grp, Sequence: 10, CreatedAt: now,
		},
		{
			ID: j2ID, Kind: dispatchjob.KindEvent, Code: "orders:raft:failover",
			TargetURL: "https://example.invalid", Protocol: dispatchjob.ProtocolHTTPWebhook,
			Mode: common.DispatchBlockOnError, MessageGroup: &grp, Sequence: 20, CreatedAt: now,
		},
	})
	require.NoError(t, err)
	errMsg := "head-failed"
	ok, err := leaderSt.Jobs.Fail(ctx, j1ID, rows[0].CreatedAt, &errMsg, 12, nil)
	require.NoError(t, err)
	require.True(t, ok)

	// Verify both follower Engines apply the committed frames in real time!
	for i, fe := range engines {
		if i == lIdx {
			continue
		}
		require.Eventually(t, func() bool {
			ev, ferr := fe.Store().Events.FindRawByID(ctx, evID)
			if ferr != nil || ev == nil {
				return false
			}
			held, herr := fe.Store().Jobs.GroupHeldBefore(ctx, grp, msgstore.JobPosition{
				Sequence: 20, CreatedAt: rows[1].CreatedAt, ID: j2ID,
			})
			return herr == nil && held
		}, 3*time.Second, 15*time.Millisecond, "follower engine %d must mirror committed state", i)
	}

	// Disconnect one follower, write more events + SnapshotNow on leader, then reconnect
	// so the lagging follower Engine catches up via ApplyReplicatedSnapshot + tail frames!
	lagIdx := (lIdx + 1) % 3
	net.Disconnect(fmt.Sprintf("n%d", lagIdx+1))

	snapEvID := tsid.GenerateUntyped()
	_, err = leaderSt.Events.Ingest(ctx, []event.Event{{
		ID:              snapEvID,
		Type:            "orders:raft:in-snap",
		Source:          "test",
		Time:            now,
		Data:            json.RawMessage(`{"inSnap":true}`),
		DeduplicationID: "snap-" + snapEvID,
		CreatedAt:       now,
	}})
	require.NoError(t, err)
	require.NoError(t, leaderEng.SnapshotNow(ctx))

	tailEvID := tsid.GenerateUntyped()
	_, err = leaderSt.Events.Ingest(ctx, []event.Event{{
		ID:              tailEvID,
		Type:            "orders:raft:post-snap",
		Source:          "test",
		Time:            now,
		Data:            json.RawMessage(`{"postSnap":true}`),
		DeduplicationID: "tail-" + tailEvID,
		CreatedAt:       now,
	}})
	require.NoError(t, err)

	net.Reconnect(fmt.Sprintf("n%d", lagIdx+1))
	require.Eventually(t, func() bool {
		evSnap, _ := engines[lagIdx].Store().Events.FindRawByID(ctx, snapEvID)
		evTail, _ := engines[lagIdx].Store().Events.FindRawByID(ctx, tailEvID)
		return evSnap != nil && evTail != nil
	}, 3*time.Second, 15*time.Millisecond, "lagging follower Engine must apply replicated snapshot + tail")

	// Partition old leader -> new leader elected -> its Engine immediately enforces
	// pre-failover dedup and BLOCK_ON_ERROR holds without restart!
	net.Disconnect(fmt.Sprintf("n%d", lIdx+1))
	newIdx, _ := waitForLeader(t, nodes, lIdx)
	newLeaderSt := engines[newIdx].Store()

	dupRes, err := newLeaderSt.Events.Ingest(ctx, []event.Event{{
		ID:              tsid.GenerateUntyped(),
		Type:            "orders:raft:failover",
		Source:          "test",
		Time:            now,
		Data:            json.RawMessage(`{"dup":true}`),
		DeduplicationID: dedupKey,
		CreatedAt:       now,
	}})
	require.NoError(t, err)
	assert.Equal(t, 0, dupRes.Inserted, "dedup window must survive leader failover seamlessly")

	heldAfterFailover, err := newLeaderSt.Jobs.GroupHeldBefore(ctx, grp, msgstore.JobPosition{
		Sequence: 20, CreatedAt: rows[1].CreatedAt, ID: j2ID,
	})
	require.NoError(t, err)
	assert.True(t, heldAfterFailover, "BLOCK_ON_ERROR group hold must survive leader failover seamlessly")
}
