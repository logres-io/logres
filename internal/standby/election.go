// Package standby implements Redis-backed leader election.
//
// One process acquires or renews the lock via an atomic Lua script; while it
// holds the lock, it periodically refreshes the TTL and tracks a conservative
// monotonic local lease deadline. If the leader crashes, stalls, or is
// partitioned, its local lease expires before the Redis TTL elapses and
// another instance acquires the lock without dual-leader overlap.
//
// Consumers query IsLeader() (atomic, lock-free), Term() (monotonic leadership
// epoch incremented on each false -> true transition), or subscribe to a
// channel of LeadershipChange events.
package standby

import (
	"context"
	"errors"
	"fmt"
	"sync"
	"sync/atomic"
	"time"

	"github.com/redis/go-redis/v9"

	"github.com/logres-io/logres/internal/common"
)

// LeadershipChange is emitted on transitions.
type LeadershipChange struct {
	IsLeader bool
	Term     uint64
	At       time.Time
}

// Election is a single instance of the leader-election state machine.
type Election struct {
	cfg    common.LeaderElectionConfig
	client *redis.Client
	now    func() time.Time

	stateMu    sync.Mutex
	isLeader   atomic.Bool
	leaseUntil atomic.Pointer[time.Time]
	term       atomic.Uint64

	stopOnce sync.Once
	stopCh   chan struct{} // closed by Stop via stopOnce to signal loop exit
	doneCh   chan struct{} // closed by loop on exit (or Start when disabled)

	subsMu sync.RWMutex
	subs   []chan LeadershipChange
}

// New constructs an Election. The caller is responsible for calling
// Start to spawn the heartbeat goroutine and Stop on shutdown.
func New(cfg common.LeaderElectionConfig) (*Election, error) {
	opts, err := redis.ParseURL(cfg.RedisURL)
	if err != nil {
		return nil, fmt.Errorf("parse redis url: %w", err)
	}
	opts.ContextTimeoutEnabled = true
	return &Election{
		cfg:    cfg,
		client: redis.NewClient(opts),
		now:    time.Now,
		stopCh: make(chan struct{}),
		doneCh: make(chan struct{}),
	}, nil
}

func (e *Election) clock() time.Time {
	if e.now != nil {
		return e.now()
	}
	return time.Now()
}

func (e *Election) lockTTL() time.Duration {
	if e.cfg.LockTTLSeconds == 0 {
		return 30 * time.Second
	}
	return time.Duration(e.cfg.LockTTLSeconds) * time.Second
}

func leaseSafetyMargin(ttl time.Duration) time.Duration {
	return min(2*time.Second, ttl/10)
}

func (e *Election) rpcContext(parent context.Context) (context.Context, context.CancelFunc) {
	ttl := e.lockTTL()
	return context.WithTimeout(parent, max(time.Second, ttl/3))
}

// IsLeader reports whether this instance currently holds a valid leadership
// lease. Safe to call lock-free from any goroutine.
func (e *Election) IsLeader() bool {
	if !e.isLeader.Load() {
		return false
	}
	if !e.cfg.Enabled {
		return true
	}
	deadline := e.leaseUntil.Load()
	if deadline == nil {
		return false
	}
	return e.clock().Before(*deadline)
}

// Term returns the current leadership epoch, incremented by 1 on every
// false -> true leadership transition. Safe to call from any goroutine.
func (e *Election) Term() uint64 { return e.term.Load() }

// Subscribe returns a channel that receives LeadershipChange events.
// Buffer size 1; older events are dropped if the receiver lags.
func (e *Election) Subscribe() <-chan LeadershipChange {
	ch := make(chan LeadershipChange, 1)
	e.subsMu.Lock()
	e.subs = append(e.subs, ch)
	e.subsMu.Unlock()
	return ch
}

// Start spawns the lease loop. Returns immediately. The loop runs
// until Stop is called or ctx is canceled.
func (e *Election) Start(ctx context.Context) error {
	if !e.cfg.Enabled {
		// Disabled: assume leader (single-instance mode).
		e.setLeader(true)
		close(e.doneCh)
		return nil
	}
	rpcCtx, cancel := e.rpcContext(ctx)
	err := e.client.Ping(rpcCtx).Err()
	cancel()
	if err != nil {
		return fmt.Errorf("redis ping: %w", err)
	}
	go e.loop(ctx)
	return nil
}

// Stop demotes local leadership, releases the Redis lock (if held), and closes
// the Redis client. Blocks until the loop returns or ctx is cancelled.
func (e *Election) Stop(ctx context.Context) error {
	e.stopOnce.Do(func() { close(e.stopCh) })
	select {
	case <-e.doneCh: // loop exited cleanly
	case <-ctx.Done(): // caller deadline expired waiting for loop exit
		e.setLeader(false)
		return ctx.Err()
	}
	wasLeader := e.isLeader.Load()
	// Demote local state BEFORE releasing the Redis key so consumers stop
	// acting as leader before another node can acquire the key.
	e.setLeader(false)
	if wasLeader && e.cfg.Enabled {
		_ = e.release(ctx)
	}
	return e.client.Close()
}

func (e *Election) loop(ctx context.Context) {
	defer close(e.doneCh)
	tickInterval := time.Duration(e.cfg.HeartbeatIntervalSeconds) * time.Second
	if tickInterval <= 0 {
		tickInterval = 10 * time.Second
	}
	ticker := time.NewTicker(tickInterval)
	defer ticker.Stop()

	e.tryAcquire(ctx)

	for {
		select {
		case <-ctx.Done(): // parent context cancelled
			e.setLeader(false)
			return
		case <-e.stopCh: // Stop called
			return
		case <-ticker.C: // periodic heartbeat / acquisition attempt
			e.tryAcquire(ctx)
		}
	}
}

// tryAcquire atomically acquires or refreshes the lock via Lua and computes
// the local monotonic lease deadline from a timestamp captured BEFORE the RPC.
func (e *Election) tryAcquire(ctx context.Context) {
	ttl := e.lockTTL()
	safetyMargin := leaseSafetyMargin(ttl)
	before := e.clock()

	if prev := e.leaseUntil.Load(); prev != nil && !before.Before(*prev) {
		// Previous local lease already elapsed before this renewal started;
		// demote first so subscribers observe the gap and re-acquisition bumps Term.
		e.setLeader(false)
	}

	rpcCtx, cancel := e.rpcContext(ctx)
	res, err := acquireOrRenew.Run(
		rpcCtx,
		e.client,
		[]string{e.cfg.LockKey},
		e.cfg.InstanceID,
		ttl.Milliseconds(),
	).Int()
	cancel()
	if err != nil && !errors.Is(err, redis.Nil) {
		e.setLeader(false)
		return
	}
	if res != 1 {
		e.setLeader(false)
		return
	}

	deadline := before.Add(ttl - safetyMargin)
	if !e.clock().Before(deadline) {
		// The RPC took longer than the effective local lease window.
		e.setLeader(false)
		return
	}
	e.leaseUntil.Store(&deadline)
	e.setLeader(true)
}

func (e *Election) release(ctx context.Context) error {
	rpcCtx, cancel := e.rpcContext(ctx)
	defer cancel()
	_, err := releaseIfMine.Run(rpcCtx, e.client,
		[]string{e.cfg.LockKey}, e.cfg.InstanceID).Result()
	if errors.Is(err, redis.Nil) {
		return nil
	}
	return err
}

func (e *Election) setLeader(now bool) {
	e.stateMu.Lock()
	prev := e.isLeader.Load()
	if prev == now {
		e.stateMu.Unlock()
		return
	}
	var term uint64
	if now {
		term = e.term.Add(1)
		e.isLeader.Store(true)
	} else {
		e.isLeader.Store(false)
		e.leaseUntil.Store(nil)
		term = e.term.Load()
	}
	e.stateMu.Unlock()

	change := LeadershipChange{IsLeader: now, Term: term, At: e.clock()}
	e.subsMu.RLock()
	for _, ch := range e.subs {
		select {
		case ch <- change:
		default:
			// Drop if receiver hasn't drained; they'll see the next change.
		}
	}
	e.subsMu.RUnlock()
}

var acquireOrRenew = redis.NewScript(`
local cur = redis.call("GET", KEYS[1])
if not cur then
  redis.call("SET", KEYS[1], ARGV[1], "PX", ARGV[2])
  return 1
end
if cur == ARGV[1] then
  return redis.call("PEXPIRE", KEYS[1], ARGV[2])
end
return 0
`)

var releaseIfMine = redis.NewScript(`
if redis.call("GET", KEYS[1]) == ARGV[1] then
  return redis.call("DEL", KEYS[1])
end
return 0
`)
