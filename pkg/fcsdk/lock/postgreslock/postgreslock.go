// Package postgreslock is a table-based distributed lock that
// satisfies lock.Provider. Opt-in: importing this package pulls in
// pgx/v5; the root lock package has no driver dependency.
//
// pg_try_advisory_lock would be faster, but advisory locks have no
// TTL — a crashed holder keeps the lock until its session ends. With
// table-based locks the TTL is explicit and enforced by the upsert's
// WHERE clause: another holder can reclaim an expired row.
//
// Acquire is a single
// INSERT … ON CONFLICT … DO UPDATE … WHERE … RETURNING
// statement — atomic in Postgres, so no race window between checking
// and taking.
package postgreslock

import (
	"context"
	"errors"
	"fmt"
	"regexp"
	"strings"
	"sync"
	"time"

	"github.com/google/uuid"
	"github.com/jackc/pgx/v5"
	"github.com/jackc/pgx/v5/pgxpool"

	"github.com/logres-io/go-sdk/lock"
)

// DefaultTable is the lock table name when New is used.
const DefaultTable = "fc_locks"

// ErrInvalidTable is returned when a custom table name is not a valid
// unqualified or schema-qualified SQL identifier.
var ErrInvalidTable = errors.New("postgreslock: invalid table identifier")

var validTablePattern = regexp.MustCompile(`^[A-Za-z_][A-Za-z0-9_]*(\.[A-Za-z_][A-Za-z0-9_]*)?$`)

func validateTable(table string) error {
	if !validTablePattern.MatchString(table) {
		return fmt.Errorf("%w: %q", ErrInvalidTable, table)
	}
	return nil
}

// Provider is a Postgres-backed implementation of lock.Provider.
//
// Each Acquire mints a unique holder token (random UUID) so Release
// only deletes locks the caller actually owns — protects against
// accidental release of a lock that has since been reclaimed by
// another holder.
type Provider struct {
	pool  *pgxpool.Pool
	table string
}

// New builds a provider against pool using DefaultTable.
func New(pool *pgxpool.Pool) *Provider {
	return &Provider{pool: pool, table: DefaultTable}
}

// WithTable overrides the table name.
func WithTable(pool *pgxpool.Pool, table string) *Provider {
	return &Provider{pool: pool, table: table}
}

// Acquire — see lock.Provider.Acquire.
func (p *Provider) Acquire(ctx context.Context, key string, ttl time.Duration) (lock.Handle, error) {
	if err := validateTable(p.table); err != nil {
		return nil, err
	}
	if err := lock.EnsurePositiveTTL(ttl); err != nil {
		return nil, err
	}
	holder := uuid.NewString()
	ttlMicros := max(ttl.Microseconds(), int64(1))

	// Upsert with WHERE so we only displace an expired holder.
	// Computing expires_at from PostgreSQL NOW() avoids pod-vs-DB clock skew
	// stealing active locks. RETURNING returns our holder iff we actually
	// inserted or updated; the no-op case (existing non-expired row) returns
	// nothing.
	sql := fmt.Sprintf(
		`INSERT INTO %s (key, holder, expires_at) VALUES ($1, $2, NOW() + ($3 * INTERVAL '1 microsecond'))
		 ON CONFLICT (key) DO UPDATE
		    SET holder = EXCLUDED.holder, expires_at = EXCLUDED.expires_at
		    WHERE %s.expires_at <= NOW()
		 RETURNING holder`,
		p.table, p.table)

	var winner string
	err := p.pool.QueryRow(ctx, sql, key, holder, ttlMicros).Scan(&winner)
	if errors.Is(err, pgx.ErrNoRows) {
		return nil, nil // contended
	}
	if err != nil {
		return nil, fmt.Errorf("%w: %w", lock.ErrBackend, err)
	}
	if winner != holder {
		return nil, nil // someone else won (extremely rare race)
	}
	return &handle{pool: p.pool, table: p.table, key: key, holder: holder}, nil
}

// ReapExpired removes rows whose TTL has elapsed without being
// released and returns the number removed. Optional — Acquire
// reclaims expired rows implicitly via the upsert.
func (p *Provider) ReapExpired(ctx context.Context) (int64, error) {
	if err := validateTable(p.table); err != nil {
		return 0, err
	}
	sql := fmt.Sprintf("DELETE FROM %s WHERE expires_at <= NOW()", p.table)
	tag, err := p.pool.Exec(ctx, sql)
	if err != nil {
		return 0, fmt.Errorf("%w: %w", lock.ErrBackend, err)
	}
	return tag.RowsAffected(), nil
}

type handle struct {
	mu       sync.Mutex
	pool     *pgxpool.Pool
	table    string
	key      string
	holder   string
	released bool
}

// Release deletes the row only if we still hold it — protects against
// stale releasers stomping a lock that has been reclaimed. If the delete
// fails due to a transient backend error, released stays false so the
// caller can retry.
func (h *handle) Release(ctx context.Context) error {
	if err := validateTable(h.table); err != nil {
		return err
	}
	h.mu.Lock()
	defer h.mu.Unlock()
	if h.released {
		return nil
	}
	sql := fmt.Sprintf("DELETE FROM %s WHERE key = $1 AND holder = $2", h.table)
	if _, err := h.pool.Exec(ctx, sql, h.key, h.holder); err != nil {
		return fmt.Errorf("%w: %w", lock.ErrBackend, err)
	}
	h.released = true
	return nil
}

// CreateTableSQL is the schema for the lock table — substitute
// {table} for the actual name.
const CreateTableSQL = `
CREATE TABLE IF NOT EXISTS {table} (
    key TEXT PRIMARY KEY,
    holder TEXT NOT NULL,
    expires_at TIMESTAMPTZ NOT NULL
);

CREATE INDEX IF NOT EXISTS {table}_expires_at_idx ON {table} (expires_at);
`

func renderCreateTableSQL(table string) (string, error) {
	if err := validateTable(table); err != nil {
		return "", err
	}
	idxPrefix := table
	if _, unqualified, ok := strings.Cut(table, "."); ok {
		idxPrefix = unqualified
	}
	sql := strings.ReplaceAll(CreateTableSQL, "{table}_expires_at_idx", idxPrefix+"_expires_at_idx")
	return strings.ReplaceAll(sql, "{table}", table), nil
}

// InitSchema creates DefaultTable. Safe to run repeatedly.
func InitSchema(ctx context.Context, pool *pgxpool.Pool) error {
	return InitSchemaWithTable(ctx, pool, DefaultTable)
}

// InitSchemaWithTable creates the lock table with a custom name.
func InitSchemaWithTable(ctx context.Context, pool *pgxpool.Pool, table string) error {
	sql, err := renderCreateTableSQL(table)
	if err != nil {
		return fmt.Errorf("init lock schema: %w", err)
	}
	for stmt := range strings.SplitSeq(sql, ";") {
		trimmed := strings.TrimSpace(stmt)
		if trimmed == "" {
			continue
		}
		if _, err := pool.Exec(ctx, trimmed); err != nil {
			return fmt.Errorf("init lock schema: %w", err)
		}
	}
	return nil
}
