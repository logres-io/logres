package standby

import (
	"bufio"
	"context"
	"errors"
	"fmt"
	"io"
	"net"
	"strconv"
	"strings"
	"sync"
	"sync/atomic"
	"testing"
	"time"

	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/logres/internal/common"
)

type fakeRedisEntry struct {
	val       string
	expiresAt time.Time
}

// fakeRedisServer is a minimal in-process RESP2 server supporting the commands
// go-redis/v9 sends during handshake and standby.Election Lua scripts.
type fakeRedisServer struct {
	ln   net.Listener
	addr string

	mu        sync.Mutex
	now       func() time.Time
	store     map[string]fakeRedisEntry
	stallEval atomic.Bool
	stallCh   chan struct{}
	onEval    func(script string, keys, args []string)
}

func newFakeRedisServer(t *testing.T, clock func() time.Time) *fakeRedisServer {
	t.Helper()
	var lc net.ListenConfig
	ln, err := lc.Listen(context.Background(), "tcp", "127.0.0.1:0")
	require.NoError(t, err)
	if clock == nil {
		clock = time.Now
	}
	s := &fakeRedisServer{
		ln:      ln,
		addr:    ln.Addr().String(),
		now:     clock,
		store:   make(map[string]fakeRedisEntry),
		stallCh: make(chan struct{}),
	}
	t.Cleanup(func() {
		s.unstall()
		_ = ln.Close()
	})
	go s.acceptLoop()
	return s
}

func (s *fakeRedisServer) url() string {
	return "redis://" + s.addr + "/0"
}

func (s *fakeRedisServer) unstall() {
	s.mu.Lock()
	defer s.mu.Unlock()
	select {
	case <-s.stallCh:
	default:
		close(s.stallCh)
	}
}

func (s *fakeRedisServer) acceptLoop() {
	for {
		conn, err := s.ln.Accept()
		if err != nil {
			return
		}
		go s.serveConn(conn)
	}
}

func (s *fakeRedisServer) serveConn(conn net.Conn) {
	defer func() { _ = conn.Close() }()
	r := bufio.NewReader(conn)
	for {
		cmd, err := readRESPArray(r)
		if err != nil {
			return
		}
		if len(cmd) == 0 {
			continue
		}
		op := strings.ToUpper(cmd[0])
		switch op {
		case "PING":
			_, _ = io.WriteString(conn, "+PONG\r\n")
		case "QUIT":
			_, _ = io.WriteString(conn, "+OK\r\n")
			return
		case "HELLO":
			// Force go-redis/v9 onto RESP2 cleanly.
			_, _ = io.WriteString(conn, "-ERR unknown command 'HELLO'\r\n")
		case "CLIENT", "SELECT":
			_, _ = io.WriteString(conn, "+OK\r\n")
		case "EVALSHA":
			// Force fallback to EVAL so we have the full Lua script text.
			_, _ = io.WriteString(conn, "-NOSCRIPT No matching script. Please use EVAL.\r\n")
		case "EVAL":
			if s.stallEval.Load() {
				<-s.stallCh
				return
			}
			res, evalErr := s.handleEval(cmd[1:])
			if evalErr != nil {
				_, _ = fmt.Fprintf(conn, "-ERR %s\r\n", evalErr.Error())
				continue
			}
			_, _ = fmt.Fprintf(conn, ":%d\r\n", res)
		default:
			_, _ = fmt.Fprintf(conn, "-ERR unsupported command %q\r\n", op)
		}
	}
}

func (s *fakeRedisServer) handleEval(args []string) (int64, error) {
	if len(args) < 2 {
		return 0, errors.New("eval requires script and numkeys")
	}
	script := args[0]
	numKeys, err := strconv.Atoi(args[1])
	if err != nil || len(args) < 2+numKeys {
		return 0, errors.New("invalid numkeys")
	}
	keys := args[2 : 2+numKeys]
	argv := args[2+numKeys:]

	s.mu.Lock()
	hook := s.onEval
	s.mu.Unlock()
	if hook != nil {
		hook(script, keys, argv)
	}

	s.mu.Lock()
	defer s.mu.Unlock()

	now := s.now()
	key := keys[0]
	entry, ok := s.store[key]
	if ok && !now.Before(entry.expiresAt) {
		delete(s.store, key)
		ok = false
	}

	switch {
	case strings.Contains(script, "PEXPIRE"):
		if len(argv) < 2 {
			return 0, errors.New("acquireOrRenew expects id and ttl_ms")
		}
		id := argv[0]
		ms, parseErr := strconv.ParseInt(argv[1], 10, 64)
		if parseErr != nil {
			return 0, parseErr
		}
		ttl := time.Duration(ms) * time.Millisecond
		if !ok {
			s.store[key] = fakeRedisEntry{val: id, expiresAt: now.Add(ttl)}
			return 1, nil
		}
		if entry.val == id {
			entry.expiresAt = now.Add(ttl)
			s.store[key] = entry
			return 1, nil
		}
		return 0, nil

	case strings.Contains(script, "DEL"):
		if len(argv) < 1 {
			return 0, errors.New("releaseIfMine expects id")
		}
		if ok && entry.val == argv[0] {
			delete(s.store, key)
			return 1, nil
		}
		return 0, nil

	default:
		return 0, errors.New("unknown script")
	}
}

func readRESPArray(r *bufio.Reader) ([]string, error) {
	line, err := r.ReadString('\n')
	if err != nil {
		return nil, err
	}
	line = strings.TrimSuffix(strings.TrimSuffix(line, "\n"), "\r")
	if line == "" || line[0] != '*' {
		return nil, fmt.Errorf("expected array header, got %q", line)
	}
	n, err := strconv.Atoi(line[1:])
	if err != nil {
		return nil, err
	}
	out := make([]string, 0, n)
	for range n {
		szLine, err := r.ReadString('\n')
		if err != nil {
			return nil, err
		}
		szLine = strings.TrimSuffix(strings.TrimSuffix(szLine, "\n"), "\r")
		if szLine == "" || szLine[0] != '$' {
			return nil, fmt.Errorf("expected bulk length, got %q", szLine)
		}
		sz, err := strconv.Atoi(szLine[1:])
		if err != nil {
			return nil, err
		}
		buf := make([]byte, sz+2)
		if _, err := io.ReadFull(r, buf); err != nil {
			return nil, err
		}
		out = append(out, string(buf[:sz]))
	}
	return out, nil
}

type manualClock struct {
	mu sync.Mutex
	t  time.Time
}

func newManualClock(t0 time.Time) *manualClock {
	return &manualClock{t: t0}
}

func (c *manualClock) Now() time.Time {
	c.mu.Lock()
	defer c.mu.Unlock()
	return c.t
}

func (c *manualClock) Advance(d time.Duration) {
	c.mu.Lock()
	c.t = c.t.Add(d)
	c.mu.Unlock()
}

func TestElection_DisabledAssumesLeaderAndBumpsTerm(t *testing.T) {
	el, err := New(common.LeaderElectionConfig{
		Enabled:  false,
		RedisURL: "redis://127.0.0.1:6379/0",
	})
	require.NoError(t, err)
	sub := el.Subscribe()

	require.NoError(t, el.Start(context.Background()))
	assert.True(t, el.IsLeader())
	assert.Equal(t, uint64(1), el.Term())

	ev := <-sub
	assert.True(t, ev.IsLeader)
	assert.Equal(t, uint64(1), ev.Term)

	require.NoError(t, el.Stop(context.Background()))
	assert.False(t, el.IsLeader())
}

func TestElection_AtomicAcquireRenewContentionAndTerms(t *testing.T) {
	clk := newManualClock(time.Date(2026, 12, 20, 12, 0, 0, 0, time.UTC))
	srv := newFakeRedisServer(t, clk.Now)

	elA, err := New(common.LeaderElectionConfig{
		Enabled:        true,
		RedisURL:       srv.url(),
		LockKey:        "fc:test:leader",
		LockTTLSeconds: 10,
		InstanceID:     "node-a",
	})
	require.NoError(t, err)
	elA.now = clk.Now
	t.Cleanup(func() { _ = elA.client.Close() })

	elB, err := New(common.LeaderElectionConfig{
		Enabled:        true,
		RedisURL:       srv.url(),
		LockKey:        "fc:test:leader",
		LockTTLSeconds: 10,
		InstanceID:     "node-b",
	})
	require.NoError(t, err)
	elB.now = clk.Now
	t.Cleanup(func() { _ = elB.client.Close() })

	ctx := context.Background()

	// Node A acquires first -> Term = 1.
	elA.tryAcquire(ctx)
	assert.True(t, elA.IsLeader())
	assert.Equal(t, uint64(1), elA.Term())

	// Node B contends while Node A holds lock -> denied, Term = 0.
	elB.tryAcquire(ctx)
	assert.False(t, elB.IsLeader())
	assert.Equal(t, uint64(0), elB.Term())

	// Advance 4s (< 10s - 1s safetyMargin = 9s) and renew Node A -> stays Term = 1.
	clk.Advance(4 * time.Second)
	assert.True(t, elA.IsLeader())
	elA.tryAcquire(ctx)
	assert.True(t, elA.IsLeader())
	assert.Equal(t, uint64(1), elA.Term())

	// Advance 9s (reaching local lease deadline 9s after last renew, before 10s Redis TTL!).
	// IsLeader() must lock-free demote via monotonic local lease deadline BEFORE Redis expires!
	clk.Advance(9 * time.Second)
	assert.False(t, elA.IsLeader(), "local lease must expire at ttl - safetyMargin before Redis key expires")

	// Advance 2s more (total 11s > 10s Redis TTL): Node B now acquires -> Node B Term = 1.
	clk.Advance(2 * time.Second)
	elB.tryAcquire(ctx)
	assert.True(t, elB.IsLeader())
	assert.Equal(t, uint64(1), elB.Term())

	// Node A attempts acquire while Node B owns lock -> stays false, Term remains 1.
	elA.tryAcquire(ctx)
	assert.False(t, elA.IsLeader())
	assert.Equal(t, uint64(1), elA.Term())

	// Node B releases lock; Node A re-acquires -> Node A Term increments to 2!
	require.NoError(t, elB.release(ctx))
	elB.setLeader(false)

	elA.tryAcquire(ctx)
	assert.True(t, elA.IsLeader())
	assert.Equal(t, uint64(2), elA.Term())
}

func TestElection_SlowRPCExceedingEffectiveLeaseDoesNotClaimLeadership(t *testing.T) {
	clk := newManualClock(time.Date(2026, 12, 20, 12, 0, 0, 0, time.UTC))
	srv := newFakeRedisServer(t, clk.Now)

	// Simulate an RPC that succeeds in Redis right before returning, but takes
	// longer than ttl - safetyMargin to return to the caller.
	srv.mu.Lock()
	srv.onEval = func(_ string, _, _ []string) {
		clk.Advance(2800 * time.Millisecond) // > 3s - 300ms = 2700ms
	}
	srv.mu.Unlock()

	el, err := New(common.LeaderElectionConfig{
		Enabled:        true,
		RedisURL:       srv.url(),
		LockKey:        "fc:test:slow",
		LockTTLSeconds: 3,
		InstanceID:     "node-slow",
	})
	require.NoError(t, err)
	el.now = clk.Now
	t.Cleanup(func() { _ = el.client.Close() })

	el.tryAcquire(context.Background())
	assert.False(t, el.IsLeader(), "must not expose leadership when RPC latency consumed the local lease window")
	assert.Equal(t, uint64(0), el.Term())
}

func TestElection_StopDemotesLocalLeaderBeforeRedisRelease(t *testing.T) {
	srv := newFakeRedisServer(t, time.Now)

	el, err := New(common.LeaderElectionConfig{
		Enabled:                  true,
		RedisURL:                 srv.url(),
		LockKey:                  "fc:test:stop-order",
		LockTTLSeconds:           15,
		HeartbeatIntervalSeconds: 5,
		InstanceID:               "node-stop",
	})
	require.NoError(t, err)
	sub := el.Subscribe()

	ctx := context.Background()
	require.NoError(t, el.Start(ctx))

	// Wait for initial leadership acquisition event.
	select {
	case ev := <-sub:
		require.True(t, ev.IsLeader)
		require.Equal(t, uint64(1), ev.Term)
	case <-time.After(3 * time.Second):
		t.Fatal("timed out waiting for initial leadership")
	}
	require.True(t, el.IsLeader())

	var leaderDuringRelease atomic.Bool
	var releaseCalled atomic.Bool
	var subSawDemoteBeforeRelease atomic.Bool

	srv.mu.Lock()
	srv.onEval = func(script string, _, _ []string) {
		if strings.Contains(script, "DEL") {
			releaseCalled.Store(true)
			leaderDuringRelease.Store(el.IsLeader())
			select {
			case ev := <-sub:
				if !ev.IsLeader {
					subSawDemoteBeforeRelease.Store(true)
				}
			default:
			}
		}
	}
	srv.mu.Unlock()

	require.NoError(t, el.Stop(ctx))
	assert.True(t, releaseCalled.Load(), "Stop must invoke releaseIfMine in Redis")
	assert.False(t, leaderDuringRelease.Load(), "setLeader(false) must run BEFORE releasing the Redis lock")
	assert.True(t, subSawDemoteBeforeRelease.Load(), "subscriber must be notified of demotion BEFORE Redis DEL executes")
}

func TestElection_BoundedRedisRPCTimeout(t *testing.T) {
	srv := newFakeRedisServer(t, time.Now)

	el, err := New(common.LeaderElectionConfig{
		Enabled:        true,
		RedisURL:       srv.url(),
		LockKey:        "fc:test:timeout",
		LockTTLSeconds: 2, // max(1s, 2s/3) == 1s RPC timeout
		InstanceID:     "node-timeout",
	})
	require.NoError(t, err)
	t.Cleanup(func() { _ = el.client.Close() })

	// First acquire succeeds.
	el.tryAcquire(context.Background())
	require.True(t, el.IsLeader())

	// Stall subsequent EVAL calls on the server; even with an unbounded
	// context.Background(), tryAcquire must return within ~1s and demote.
	srv.stallEval.Store(true)
	start := time.Now()
	el.tryAcquire(context.Background())
	elapsed := time.Since(start)

	assert.False(t, el.IsLeader(), "hung Redis renewal must demote leadership")
	assert.Less(t, elapsed, 3*time.Second, "Redis RPC must be bounded by max(1s, ttl/3)")
}
