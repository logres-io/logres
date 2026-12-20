package redislock_test

import (
	"context"
	"errors"
	"net"
	"sync"
	"sync/atomic"
	"testing"
	"time"

	"github.com/redis/go-redis/v9"
	"github.com/stretchr/testify/assert"
	"github.com/stretchr/testify/require"

	"github.com/logres-io/go-sdk/lock"
	"github.com/logres-io/go-sdk/lock/redislock"
)

type mockRedisHook struct {
	failRelease atomic.Bool
	evalCalls   atomic.Int32
}

func (h *mockRedisHook) DialHook(next redis.DialHook) redis.DialHook {
	return func(ctx context.Context, network, addr string) (net.Conn, error) {
		return next(ctx, network, addr)
	}
}

func (h *mockRedisHook) ProcessHook(_ redis.ProcessHook) redis.ProcessHook {
	return func(_ context.Context, cmd redis.Cmder) error {
		switch c := cmd.(type) {
		case *redis.BoolCmd:
			// SetNX
			c.SetVal(true)
			return nil
		default:
			// EvalSha / Eval from releaseScript
			h.evalCalls.Add(1)
			if h.failRelease.Load() {
				err := errors.New("transient redis timeout")
				cmd.SetErr(err)
				return err
			}
			if ic, ok := cmd.(*redis.Cmd); ok {
				ic.SetVal(int64(1))
			}
			return nil
		}
	}
}

func (h *mockRedisHook) ProcessPipelineHook(next redis.ProcessPipelineHook) redis.ProcessPipelineHook {
	return next
}

func TestRedisLockReleaseRetriesOnBackendErrorAndIsThreadSafe(t *testing.T) {
	t.Parallel()

	rdb := redis.NewClient(&redis.Options{Addr: "127.0.0.1:0"})
	t.Cleanup(func() { _ = rdb.Close() })

	hook := &mockRedisHook{}
	rdb.AddHook(hook)

	p := redislock.New(rdb)
	h, err := p.Acquire(context.Background(), "job:sync", 30*time.Second)
	require.NoError(t, err)
	require.NotNil(t, h)

	// 1. Transient failure on Release must NOT mark the handle released.
	hook.failRelease.Store(true)
	err = h.Release(context.Background())
	require.ErrorIs(t, err, lock.ErrBackend)
	assert.Equal(t, int32(1), hook.evalCalls.Load())

	// 2. Subsequent concurrent Release calls succeed and execute the Lua script once.
	hook.failRelease.Store(false)
	var wg sync.WaitGroup
	for range 16 {
		wg.Go(func() {
			assert.NoError(t, h.Release(context.Background()))
		})
	}
	wg.Wait()
	assert.Equal(t, int32(2), hook.evalCalls.Load(), "script should run once on retry, then short-circuit")
}
