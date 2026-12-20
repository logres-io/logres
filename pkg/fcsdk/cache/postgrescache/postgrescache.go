// Package postgrescache is a pgx-backed cache that satisfies
// cache.Cache. Opt-in: importing this package pulls in pgx/v5; the
// root cache package has no driver dependency.
//
// Stores values as BYTEA in a table (default name: fc_cache). Reads
// filter on expires_at > NOW() so an expired row is invisible even
// before it's reaped; writes upsert on the primary key so callers can
// refresh the TTL by writing again.
//
// Call InitSchema once at startup (or fold the SQL into your own
// migrations) before the first Get / Set.
package postgrescache

import (
	"context"
	"errors"
	"fmt"
	"regexp"
	"strings"
	"time"

	"github.com/jackc/pgx/v5"
	"github.com/jackc/pgx/v5/pgxpool"

	"github.com/logres-io/go-sdk/cache"
)

// DefaultTable is the cache table name when New is used.
const DefaultTable = "fc_cache"

// ErrInvalidTable is returned when a custom table name is not a valid
// unqualified or schema-qualified SQL identifier.
var ErrInvalidTable = errors.New("postgrescache: invalid table identifier")

var validTablePattern = regexp.MustCompile(`^[A-Za-z_][A-Za-z0-9_]*(\.[A-Za-z_][A-Za-z0-9_]*)?$`)

func validateTable(table string) error {
	if !validTablePattern.MatchString(table) {
		return fmt.Errorf("%w: %q", ErrInvalidTable, table)
	}
	return nil
}

// Cache is a Postgres-backed implementation of cache.Cache.
type Cache struct {
	pool  *pgxpool.Pool
	table string
}

// New builds a cache against pool using DefaultTable.
func New(pool *pgxpool.Pool) *Cache {
	return &Cache{pool: pool, table: DefaultTable}
}

// WithTable overrides the table name (for multi-tenant deployments
// that need separate cache tables per service).
func WithTable(pool *pgxpool.Pool, table string) *Cache {
	return &Cache{pool: pool, table: table}
}

// GetBytes — see cache.Cache.GetBytes.
func (c *Cache) GetBytes(ctx context.Context, key string) ([]byte, bool, error) {
	if err := validateTable(c.table); err != nil {
		return nil, false, err
	}
	sql := fmt.Sprintf("SELECT value FROM %s WHERE key = $1 AND expires_at > NOW()", c.table)
	var value []byte
	err := c.pool.QueryRow(ctx, sql, key).Scan(&value)
	if errors.Is(err, pgx.ErrNoRows) {
		return nil, false, nil
	}
	if err != nil {
		return nil, false, fmt.Errorf("%w: %w", cache.ErrBackend, err)
	}
	return value, true, nil
}

// SetBytes — see cache.Cache.SetBytes.
func (c *Cache) SetBytes(ctx context.Context, key string, value []byte, ttl time.Duration) error {
	if err := validateTable(c.table); err != nil {
		return err
	}
	if err := cache.EnsurePositiveTTL(ttl); err != nil {
		return err
	}
	ttlMicros := max(ttl.Microseconds(), int64(1))
	sql := fmt.Sprintf(
		"INSERT INTO %s (key, value, expires_at) VALUES ($1, $2, NOW() + ($3 * INTERVAL '1 microsecond')) "+
			"ON CONFLICT (key) DO UPDATE SET value = EXCLUDED.value, expires_at = EXCLUDED.expires_at",
		c.table,
	)
	if _, err := c.pool.Exec(ctx, sql, key, value, ttlMicros); err != nil {
		return fmt.Errorf("%w: %w", cache.ErrBackend, err)
	}
	return nil
}

// Delete — see cache.Cache.Delete.
func (c *Cache) Delete(ctx context.Context, key string) error {
	if err := validateTable(c.table); err != nil {
		return err
	}
	sql := fmt.Sprintf("DELETE FROM %s WHERE key = $1", c.table)
	if _, err := c.pool.Exec(ctx, sql, key); err != nil {
		return fmt.Errorf("%w: %w", cache.ErrBackend, err)
	}
	return nil
}

// ReapExpired removes rows whose TTL has elapsed and returns the
// number removed. Cheap thanks to the index on expires_at.
func (c *Cache) ReapExpired(ctx context.Context) (int64, error) {
	if err := validateTable(c.table); err != nil {
		return 0, err
	}
	sql := fmt.Sprintf("DELETE FROM %s WHERE expires_at <= NOW()", c.table)
	tag, err := c.pool.Exec(ctx, sql)
	if err != nil {
		return 0, fmt.Errorf("%w: %w", cache.ErrBackend, err)
	}
	return tag.RowsAffected(), nil
}

// CreateTableSQL is the schema for the cache table — substitute {table}
// for the actual name. Indexed on expires_at to make reaping cheap.
const CreateTableSQL = `
CREATE TABLE IF NOT EXISTS {table} (
    key TEXT PRIMARY KEY,
    value BYTEA NOT NULL,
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

// InitSchemaWithTable creates the cache table with a custom name.
func InitSchemaWithTable(ctx context.Context, pool *pgxpool.Pool, table string) error {
	sql, err := renderCreateTableSQL(table)
	if err != nil {
		return fmt.Errorf("init cache schema: %w", err)
	}
	for stmt := range strings.SplitSeq(sql, ";") {
		trimmed := strings.TrimSpace(stmt)
		if trimmed == "" {
			continue
		}
		if _, err := pool.Exec(ctx, trimmed); err != nil {
			return fmt.Errorf("init cache schema: %w", err)
		}
	}
	return nil
}
