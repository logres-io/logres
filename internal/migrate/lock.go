package migrate

import (
	"context"
	"fmt"
	"log/slog"
	"time"

	"github.com/jackc/pgx/v5"
	"github.com/jackc/pgx/v5/pgxpool"
)

// lockName names the session advisory lock that serialises Run across the
// processes migrating one database (advisory locks are per database).
const lockName = "logres:migrate"

// lockPollInterval is how often a waiting process asks for the lock again;
// lockLogInterval is how often it says it is still waiting.
const (
	lockPollInterval = 500 * time.Millisecond
	lockLogInterval  = 10 * time.Second
)

// acquireLock takes the migration lock, waiting until it is free or ctx ends,
// and returns the function that releases it.
//
// The lock lives on a connection of its own, outside the pool: a pool limited
// to one connection still migrates, and the pool cannot recycle the connection
// that holds it. Postgres releases it when that connection closes, so a process
// that dies leaves nothing behind.
//
// The wait polls pg_try_advisory_lock instead of blocking in pg_advisory_lock:
// a blocked statement keeps a snapshot open, which a migration that waits for
// older snapshots (CREATE INDEX CONCURRENTLY) would deadlock against.
func acquireLock(ctx context.Context, pool *pgxpool.Pool) (release func(), err error) {
	cfg := pool.Config()
	connCfg := cfg.ConnConfig.Copy()
	// The same hook the pool runs: it injects rotated database credentials.
	if cfg.BeforeConnect != nil {
		if err := cfg.BeforeConnect(ctx, connCfg); err != nil {
			return nil, fmt.Errorf("prepare migration lock connection: %w", err)
		}
	}
	conn, err := pgx.ConnectConfig(ctx, connCfg)
	if err != nil {
		return nil, fmt.Errorf("open migration lock connection: %w", err)
	}
	release = func() {
		// Closing the session releases the lock. Not ctx: it may have ended.
		closeCtx, cancel := context.WithTimeout(context.Background(), 5*time.Second)
		defer cancel()
		_ = conn.Close(closeCtx)
	}
	// The connection sits idle while migrations run; a server-side idle timeout
	// would close it and free the lock early.
	if _, err := conn.Exec(ctx, `SELECT set_config('idle_session_timeout', '0', false)
	      FROM pg_settings WHERE name = 'idle_session_timeout'`); err != nil {
		release()
		return nil, fmt.Errorf("prepare migration lock connection: %w", err)
	}

	start := time.Now()
	var lastLog time.Time
	tick := time.NewTicker(lockPollInterval)
	defer tick.Stop()
	for {
		var got bool
		if err := conn.QueryRow(ctx,
			`SELECT pg_try_advisory_lock(hashtextextended($1, 0))`, lockName).Scan(&got); err != nil {
			release()
			return nil, fmt.Errorf("take migration lock: %w", err)
		}
		if got {
			if !lastLog.IsZero() {
				slog.Info("migrate: migration lock acquired", "waited", time.Since(start).Round(time.Second))
			}
			return release, nil
		}
		if time.Since(lastLog) >= lockLogInterval {
			slog.Info("migrate: another process is migrating this database; waiting for it",
				"waited", time.Since(start).Round(time.Second))
			lastLog = time.Now()
		}
		select {
		case <-ctx.Done():
			release()
			return nil, fmt.Errorf("waiting for the migration lock: %w", ctx.Err())
		case <-tick.C:
		}
	}
}
