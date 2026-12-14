package raft

import (
	"bytes"
	"context"
	"encoding/json"
	"errors"
	"fmt"
	"io"
	"net"
	"net/http"
	"sync"
	"time"
)

// RPCHandler is implemented by a Raft node to serve inbound peer RPCs.
type RPCHandler interface {
	HandleRequestVote(ctx context.Context, args RequestVoteArgs) RequestVoteReply
	HandleAppendEntries(ctx context.Context, args AppendEntriesArgs) AppendEntriesReply
	HandleInstallSnapshot(ctx context.Context, args InstallSnapshotArgs) InstallSnapshotReply
}

// Transport exchanges Raft RPCs between peers.
type Transport interface {
	Start(handler RPCHandler) error
	RequestVote(ctx context.Context, peer Peer, args RequestVoteArgs) (RequestVoteReply, error)
	AppendEntries(ctx context.Context, peer Peer, args AppendEntriesArgs) (AppendEntriesReply, error)
	InstallSnapshot(ctx context.Context, peer Peer, args InstallSnapshotArgs) (InstallSnapshotReply, error)
	Close() error
}

// ── HTTP/TCP Transport (production clusters) ─────────────────────────────

// HTTPTransport serves Raft RPCs over persistent HTTP/1.1 keep-alive TCP
// connections using stdlib net/http (zero external dependencies, CGO_ENABLED=0).
type HTTPTransport struct {
	bindAddr string
	client   *http.Client

	mu     sync.Mutex
	ln     net.Listener
	srv    *http.Server
	closed bool
}

// NewHTTPTransport creates a TCP/HTTP Raft transport bound to bindAddr.
func NewHTTPTransport(bindAddr string) *HTTPTransport {
	return &HTTPTransport{
		bindAddr: bindAddr,
		client: &http.Client{
			Timeout: 5 * time.Second,
			Transport: &http.Transport{
				MaxIdleConnsPerHost: 16,
				IdleConnTimeout:     60 * time.Second,
			},
		},
	}
}

// Addr returns the bound listener address (useful when bindAddr uses port 0).
func (t *HTTPTransport) Addr() string {
	t.mu.Lock()
	defer t.mu.Unlock()
	if t.ln != nil {
		return t.ln.Addr().String()
	}
	return t.bindAddr
}

func (t *HTTPTransport) Start(handler RPCHandler) error {
	ln, err := (&net.ListenConfig{}).Listen(context.Background(), "tcp", t.bindAddr)
	if err != nil {
		return fmt.Errorf("raft http transport listen %s: %w", t.bindAddr, err)
	}
	mux := http.NewServeMux()
	mux.HandleFunc("/raft/vote", func(w http.ResponseWriter, r *http.Request) {
		var args RequestVoteArgs
		if err := json.NewDecoder(r.Body).Decode(&args); err != nil {
			http.Error(w, err.Error(), http.StatusBadRequest)
			return
		}
		reply := handler.HandleRequestVote(r.Context(), args)
		w.Header().Set("Content-Type", "application/json")
		_ = json.NewEncoder(w).Encode(reply)
	})
	mux.HandleFunc("/raft/append", func(w http.ResponseWriter, r *http.Request) {
		var args AppendEntriesArgs
		if err := json.NewDecoder(r.Body).Decode(&args); err != nil {
			http.Error(w, err.Error(), http.StatusBadRequest)
			return
		}
		reply := handler.HandleAppendEntries(r.Context(), args)
		w.Header().Set("Content-Type", "application/json")
		_ = json.NewEncoder(w).Encode(reply)
	})
	mux.HandleFunc("/raft/snapshot", func(w http.ResponseWriter, r *http.Request) {
		var args InstallSnapshotArgs
		if err := json.NewDecoder(r.Body).Decode(&args); err != nil {
			http.Error(w, err.Error(), http.StatusBadRequest)
			return
		}
		reply := handler.HandleInstallSnapshot(r.Context(), args)
		w.Header().Set("Content-Type", "application/json")
		_ = json.NewEncoder(w).Encode(reply)
	})
	srv := &http.Server{
		Handler:           mux,
		ReadHeaderTimeout: 5 * time.Second,
	}
	t.mu.Lock()
	t.ln = ln
	t.srv = srv
	t.mu.Unlock()
	go func() {
		_ = srv.Serve(ln)
	}()
	return nil
}

func (t *HTTPTransport) postJSON(ctx context.Context, addr, path string, reqBody, respBody any) error {
	raw, err := json.Marshal(reqBody)
	if err != nil {
		return err
	}
	req, err := http.NewRequestWithContext(ctx, http.MethodPost, "http://"+addr+path, bytes.NewReader(raw))
	if err != nil {
		return err
	}
	req.Header.Set("Content-Type", "application/json")
	resp, err := t.client.Do(req)
	if err != nil {
		return err
	}
	defer func() {
		_, _ = io.Copy(io.Discard, resp.Body)
		_ = resp.Body.Close()
	}()
	if resp.StatusCode != http.StatusOK {
		return fmt.Errorf("raft rpc %s%s: status %d", addr, path, resp.StatusCode)
	}
	return json.NewDecoder(resp.Body).Decode(respBody)
}

func (t *HTTPTransport) RequestVote(ctx context.Context, peer Peer, args RequestVoteArgs) (RequestVoteReply, error) {
	var reply RequestVoteReply
	err := t.postJSON(ctx, peer.Addr, "/raft/vote", args, &reply)
	return reply, err
}

func (t *HTTPTransport) AppendEntries(ctx context.Context, peer Peer, args AppendEntriesArgs) (AppendEntriesReply, error) {
	var reply AppendEntriesReply
	err := t.postJSON(ctx, peer.Addr, "/raft/append", args, &reply)
	return reply, err
}

func (t *HTTPTransport) InstallSnapshot(ctx context.Context, peer Peer, args InstallSnapshotArgs) (InstallSnapshotReply, error) {
	var reply InstallSnapshotReply
	err := t.postJSON(ctx, peer.Addr, "/raft/snapshot", args, &reply)
	return reply, err
}

func (t *HTTPTransport) Close() error {
	t.mu.Lock()
	if t.closed {
		t.mu.Unlock()
		return nil
	}
	t.closed = true
	srv := t.srv
	t.mu.Unlock()
	if srv != nil {
		ctx, cancel := context.WithTimeout(context.Background(), 2*time.Second)
		defer cancel()
		_ = srv.Shutdown(ctx)
	}
	t.client.CloseIdleConnections()
	return nil
}

// ── In-memory deterministic network transport (tests & simulation) ────────

// MemNetwork connects MemNodeTransports with programmable network partitions.
type MemNetwork struct {
	mu           sync.RWMutex
	handlers     map[string]RPCHandler
	disconnected map[string]bool
	blockedPairs map[string]bool // "from->to"
}

// NewMemNetwork creates an empty simulated cluster network.
func NewMemNetwork() *MemNetwork {
	return &MemNetwork{
		handlers:     make(map[string]RPCHandler),
		disconnected: make(map[string]bool),
		blockedPairs: make(map[string]bool),
	}
}

// NodeTransport returns a Transport bound to nodeID on this MemNetwork.
func (n *MemNetwork) NodeTransport(nodeID string) *MemNodeTransport {
	return &MemNodeTransport{net: n, nodeID: nodeID}
}

// Disconnect isolates nodeID from all peers (both inbound and outbound).
func (n *MemNetwork) Disconnect(nodeID string) {
	n.mu.Lock()
	n.disconnected[nodeID] = true
	n.mu.Unlock()
}

// Reconnect restores connectivity for nodeID.
func (n *MemNetwork) Reconnect(nodeID string) {
	n.mu.Lock()
	delete(n.disconnected, nodeID)
	n.mu.Unlock()
}

func (n *MemNetwork) canReach(from, to string) (RPCHandler, error) {
	n.mu.RLock()
	defer n.mu.RUnlock()
	if n.disconnected[from] || n.disconnected[to] || n.blockedPairs[from+"->"+to] {
		return nil, errors.New("raft memnet: peer unreachable")
	}
	h, ok := n.handlers[to]
	if !ok || h == nil {
		return nil, errors.New("raft memnet: peer not registered")
	}
	return h, nil
}

// MemNodeTransport is one node's handle on a MemNetwork.
type MemNodeTransport struct {
	net    *MemNetwork
	nodeID string
}

func (t *MemNodeTransport) Start(handler RPCHandler) error {
	t.net.mu.Lock()
	t.net.handlers[t.nodeID] = handler
	t.net.mu.Unlock()
	return nil
}

func (t *MemNodeTransport) RequestVote(ctx context.Context, peer Peer, args RequestVoteArgs) (RequestVoteReply, error) {
	h, err := t.net.canReach(t.nodeID, peer.ID)
	if err != nil {
		return RequestVoteReply{}, err
	}
	return h.HandleRequestVote(ctx, args), nil
}

func (t *MemNodeTransport) AppendEntries(ctx context.Context, peer Peer, args AppendEntriesArgs) (AppendEntriesReply, error) {
	h, err := t.net.canReach(t.nodeID, peer.ID)
	if err != nil {
		return AppendEntriesReply{}, err
	}
	return h.HandleAppendEntries(ctx, args), nil
}

func (t *MemNodeTransport) InstallSnapshot(ctx context.Context, peer Peer, args InstallSnapshotArgs) (InstallSnapshotReply, error) {
	h, err := t.net.canReach(t.nodeID, peer.ID)
	if err != nil {
		return InstallSnapshotReply{}, err
	}
	return h.HandleInstallSnapshot(ctx, args), nil
}

func (t *MemNodeTransport) Close() error {
	t.net.mu.Lock()
	delete(t.net.handlers, t.nodeID)
	t.net.mu.Unlock()
	return nil
}
