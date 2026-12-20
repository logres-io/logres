// Package raft implements an opt-in, pure-Go embedded Raft consensus WALBackend
// (msgstore.WALBackend) for zero-infrastructure 3-node multi-AZ and on-premise
// high availability over local disk (docs/message-store-design.md Slice 6a).
//
// Strictly opt-in via FC_MSG_STORE=raft:///abs/dir?id=n1&bind=...&peers=... —
// PostgreSQL remains the untouched default.
package raft

import (
	"bytes"
	"crypto/hkdf"
	"crypto/sha256"
	"crypto/tls"
	"encoding/binary"
	"encoding/hex"
	"errors"
	"fmt"
	"net/url"
	"strings"
	"time"

	"github.com/logres-io/logres/internal/envutil"
	"github.com/logres-io/logres/internal/msgstore"
	"github.com/logres-io/logres/internal/msgstore/wal/local"
)

const (
	// RaftRPCAuthHKDFInfo is the domain-separated HKDF-SHA256 info string used
	// when deriving a Raft RPC bearer token from LOGRES_APP_KEY.
	RaftRPCAuthHKDFInfo = "logres/msgstore/raft-rpc/v1"

	// DefaultQuorumTimeout bounds how long AppendBatch waits for a majority of
	// peers to acknowledge an entry when the caller's context has no deadline.
	DefaultQuorumTimeout = 10 * time.Second
)

var (
	// ErrNotLeader is returned by AppendBatch when this node is not the active
	// Raft leader (or loses leadership before a quorum acknowledges the entry).
	ErrNotLeader = errors.New("raft wal: node is not leader")
	// ErrQuorumTimeout is returned when a majority fails to acknowledge an entry
	// before QuorumTimeout elapses.
	ErrQuorumTimeout = errors.New("raft wal: timed out waiting for quorum")
	// ErrClosed is returned after Close has been called.
	ErrClosed = errors.New("raft wal: closed")
)

// DeriveAuthTokenFromAppKey derives a 32-byte (64-hex-char) Raft RPC bearer
// token from appKey using HKDF-SHA256 with info "logres/msgstore/raft-rpc/v1".
func DeriveAuthTokenFromAppKey(appKey []byte) string {
	if len(appKey) == 0 {
		return ""
	}
	derived, err := hkdf.Key(sha256.New, appKey, nil, RaftRPCAuthHKDFInfo, 32)
	if err != nil {
		return ""
	}
	return hex.EncodeToString(derived)
}

func resolveAuthTokenFromEnv() string {
	if s := strings.TrimSpace(envutil.Get("FC_MSG_STORE_RAFT_SECRET")); s != "" {
		return s
	}
	if appKey := strings.TrimSpace(envutil.Get("FLOWCATALYST_APP_KEY")); appKey != "" {
		return DeriveAuthTokenFromAppKey([]byte(appKey))
	}
	return ""
}

// Peer identifies one voting member of the Raft cluster.
type Peer struct {
	ID   string
	Addr string
}

// Config configures one Raft WAL node.
type Config struct {
	// NodeID uniquely identifies this node in Peers.
	NodeID string
	// BindAddr is the TCP host:port this node listens on for Raft RPCs when
	// Transport is nil (defaults to the Peer.Addr matching NodeID).
	BindAddr string
	// Dir is the local filesystem directory holding durable WAL segments,
	// snapshots, and raft_meta.json.
	Dir string
	// Peers lists every voting member of the cluster (including NodeID).
	Peers []Peer
	// SyncMode controls local WAL durability on each peer (default SyncDefault).
	SyncMode local.SyncMode
	// ElectionTimeoutMin / Max bound randomized follower election timers.
	ElectionTimeoutMin time.Duration
	ElectionTimeoutMax time.Duration
	// HeartbeatInterval controls leader heartbeat cadence.
	HeartbeatInterval time.Duration
	// QuorumTimeout bounds how long AppendBatch waits for quorum when the
	// caller's context carries no deadline (default DefaultQuorumTimeout = 10s).
	QuorumTimeout time.Duration
	// AuthToken authenticates Raft peer RPCs via Authorization: Bearer <token>.
	// Required whenever BindAddr is non-loopback. When empty, Open and
	// ParseRaftURI check FC_MSG_STORE_RAFT_SECRET (or LOGRES_MSG_STORE_RAFT_SECRET)
	// and fall back to DeriveAuthTokenFromAppKey(LOGRES_APP_KEY / FLOWCATALYST_APP_KEY).
	AuthToken string
	// TLSConfig optionally enables server-side TLS on the inbound HTTPTransport listener.
	TLSConfig *tls.Config
	// ClientTLSConfig optionally configures outbound client TLS on HTTPTransport.
	ClientTLSConfig *tls.Config
	// Transport optionally overrides the default HTTP/TCP transport (used by
	// deterministic in-memory partition/failover tests).
	Transport Transport
}

func (c Config) withDefaults() Config {
	if c.ElectionTimeoutMin <= 0 {
		c.ElectionTimeoutMin = 150 * time.Millisecond
	}
	if c.ElectionTimeoutMax <= c.ElectionTimeoutMin {
		c.ElectionTimeoutMax = c.ElectionTimeoutMin * 2
	}
	if c.HeartbeatInterval <= 0 {
		c.HeartbeatInterval = max(c.ElectionTimeoutMin/3, 10*time.Millisecond)
	}
	if c.QuorumTimeout <= 0 {
		c.QuorumTimeout = DefaultQuorumTimeout
	}
	if c.BindAddr == "" {
		for _, p := range c.Peers {
			if p.ID == c.NodeID {
				c.BindAddr = p.Addr
				break
			}
		}
	}
	if c.AuthToken == "" {
		c.AuthToken = resolveAuthTokenFromEnv()
	}
	return c
}

// ParseRaftURI parses:
//
//	raft:///abs/data/dir?id=node1&bind=127.0.0.1:7401&peers=node1=127.0.0.1:7401,node2=127.0.0.1:7402,node3=127.0.0.1:7403
func ParseRaftURI(raw string) (Config, error) {
	if !strings.HasPrefix(raw, "raft://") {
		return Config{}, fmt.Errorf("raft wal: unsupported URI %q", raw)
	}
	u, err := url.Parse(raw)
	if err != nil {
		return Config{}, fmt.Errorf("raft wal: parse URI: %w", err)
	}
	dir := u.Path
	if dir == "" || !strings.HasPrefix(dir, "/") {
		return Config{}, fmt.Errorf("raft wal: URI %q requires an absolute data directory (raft:///abs/path?...)", raw)
	}
	q := u.Query()
	nodeID := strings.TrimSpace(q.Get("id"))
	if nodeID == "" {
		return Config{}, fmt.Errorf("raft wal: URI %q missing required query parameter id", raw)
	}
	bind := strings.TrimSpace(q.Get("bind"))
	peersRaw := strings.TrimSpace(q.Get("peers"))
	if peersRaw == "" {
		return Config{}, fmt.Errorf("raft wal: URI %q missing required query parameter peers", raw)
	}
	var peers []Peer
	seenSelf := false
	for part := range strings.SplitSeq(peersRaw, ",") {
		part = strings.TrimSpace(part)
		if part == "" {
			continue
		}
		pid, addr, ok := strings.Cut(part, "=")
		pid, addr = strings.TrimSpace(pid), strings.TrimSpace(addr)
		if !ok || pid == "" || addr == "" {
			return Config{}, fmt.Errorf("raft wal: invalid peer entry %q (want id=host:port)", part)
		}
		if pid == nodeID {
			seenSelf = true
		}
		peers = append(peers, Peer{ID: pid, Addr: addr})
	}
	if !seenSelf {
		return Config{}, fmt.Errorf("raft wal: peers list must include self id %q", nodeID)
	}
	return Config{
		NodeID:    nodeID,
		BindAddr:  bind,
		Dir:       dir,
		Peers:     peers,
		AuthToken: resolveAuthTokenFromEnv(),
	}, nil
}

// ── Replicated log entry ──────────────────────────────────────────────────

// LogEntry is one consensus-replicated WAL batch.
type LogEntry struct {
	Index    uint64           `json:"index"`
	Term     uint64           `json:"term"`
	FirstLSN uint64           `json:"first_lsn"`
	Frames   []msgstore.Frame `json:"frames,omitempty"`

	// localLSN records the node-local wal/local LSN assigned when this entry
	// was persisted to local disk, keeping PruneBefore in local WAL coordinates.
	localLSN uint64
}

// LastLSN returns the highest message-store LSN carried by this entry.
func (e LogEntry) LastLSN() uint64 {
	if len(e.Frames) == 0 {
		return e.FirstLSN
	}
	return e.FirstLSN + uint64(len(e.Frames)) - 1
}

// encodeEntry encodes one LogEntry into a compact binary payload stored inside
// each node's local WAL file.
func encodeEntry(e LogEntry) ([]byte, error) {
	var buf bytes.Buffer
	var hdr [28]byte
	binary.LittleEndian.PutUint64(hdr[0:8], e.Index)
	binary.LittleEndian.PutUint64(hdr[8:16], e.Term)
	binary.LittleEndian.PutUint64(hdr[16:24], e.FirstLSN)
	binary.LittleEndian.PutUint32(hdr[24:28], uint32(len(e.Frames))) //nolint:gosec // bounded batch size
	buf.Write(hdr[:])
	for _, f := range e.Frames {
		var fh [7]byte
		fh[0] = byte(f.Type)
		binary.LittleEndian.PutUint16(fh[1:3], f.Flags)
		binary.LittleEndian.PutUint32(fh[3:7], uint32(len(f.Body))) //nolint:gosec // bounded frame size
		buf.Write(fh[:])
		buf.Write(f.Body)
	}
	return buf.Bytes(), nil
}

func decodeEntry(raw []byte) (LogEntry, error) {
	if len(raw) < 28 {
		return LogEntry{}, fmt.Errorf("raft wal: short log entry (%d bytes)", len(raw))
	}
	e := LogEntry{
		Index:    binary.LittleEndian.Uint64(raw[0:8]),
		Term:     binary.LittleEndian.Uint64(raw[8:16]),
		FirstLSN: binary.LittleEndian.Uint64(raw[16:24]),
	}
	count := int(binary.LittleEndian.Uint32(raw[24:28]))
	off := 28
	e.Frames = make([]msgstore.Frame, 0, count)
	for i := range count {
		if off+7 > len(raw) {
			return LogEntry{}, fmt.Errorf("raft wal: truncated frame header %d/%d", i, count)
		}
		ft := msgstore.FrameType(raw[off])
		flags := binary.LittleEndian.Uint16(raw[off+1 : off+3])
		blen := int(binary.LittleEndian.Uint32(raw[off+3 : off+7]))
		off += 7
		if off+blen > len(raw) {
			return LogEntry{}, fmt.Errorf("raft wal: truncated frame body %d/%d", i, count)
		}
		body := make([]byte, blen)
		copy(body, raw[off:off+blen])
		off += blen
		e.Frames = append(e.Frames, msgstore.Frame{Type: ft, Flags: flags, Body: body})
	}
	return e, nil
}

// ── Raft RPC payloads (Ongaro & Ousterhout Figure 2) ─────────────────────

type RequestVoteArgs struct {
	Term         uint64 `json:"term"`
	CandidateID  string `json:"candidate_id"`
	LastLogIndex uint64 `json:"last_log_index"`
	LastLogTerm  uint64 `json:"last_log_term"`
}

type RequestVoteReply struct {
	Term        uint64 `json:"term"`
	VoteGranted bool   `json:"vote_granted"`
}

type AppendEntriesArgs struct {
	Term         uint64     `json:"term"`
	LeaderID     string     `json:"leader_id"`
	PrevLogIndex uint64     `json:"prev_log_index"`
	PrevLogTerm  uint64     `json:"prev_log_term"`
	Entries      []LogEntry `json:"entries,omitempty"`
	LeaderCommit uint64     `json:"leader_commit"`
}

type AppendEntriesReply struct {
	Term          uint64 `json:"term"`
	Success       bool   `json:"success"`
	ConflictIndex uint64 `json:"conflict_index,omitempty"`
	ConflictTerm  uint64 `json:"conflict_term,omitempty"`
}

type InstallSnapshotArgs struct {
	Term              uint64 `json:"term"`
	LeaderID          string `json:"leader_id"`
	LastIncludedIndex uint64 `json:"last_included_index"`
	LastIncludedTerm  uint64 `json:"last_included_term"`
	LastIncludedLSN   uint64 `json:"last_included_lsn"`
	Data              []byte `json:"data"`
}

type InstallSnapshotReply struct {
	Term uint64 `json:"term"`
}
