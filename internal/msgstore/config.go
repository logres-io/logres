package msgstore

import (
	"fmt"
	"strings"
	"time"

	"github.com/logres-io/logres/internal/platform/event"
)

// Kind identifies the configured message-store backend.
type Kind string

const (
	// KindPostgres uses the existing PostgreSQL msg_events and msg_dispatch_jobs
	// tables directly (the default).
	KindPostgres Kind = "postgres"
	// KindFile runs the pure-Go engine backed by a local filesystem directory
	// (file:///abs/path).
	KindFile Kind = "file"
	// KindObjStore runs the pure-Go engine backed by an object store
	// (s3://, gcs://, az://).
	KindObjStore Kind = "objstore"
	// KindRaft runs the pure-Go engine backed by an opt-in multi-node embedded
	// Raft consensus WAL over local disk (raft:///abs/dir?id=...&peers=...).
	KindRaft Kind = "raft"
	// KindRemote connects to a dedicated store leader over HTTP/2 or gRPC
	// (http://, https://) in split-pod deployments.
	KindRemote Kind = "remote"
)

// Default configuration bounds and values (docs/message-store-design.md §9.1).
const (
	// DefaultLocalSyncInterval is 0: local WAL uses natural adaptive group
	// commit (draining every concurrent caller queued while the previous
	// fdatasync ran, with zero artificial idle sleep).
	DefaultLocalSyncInterval     = time.Duration(0)
	DefaultObjStoreSyncInterval  = 25 * time.Millisecond
	DefaultSnapshotInterval      = 60 * time.Second
	DefaultDedupWindow           = event.DefaultDeduplicationWindow // the event check's default; the server passes the deployment's
	DefaultRetentionDays         = 90
	DefaultMaxLiveJobs           = 2_000_000
	DefaultProjectionFlushWindow = 200 * time.Millisecond
	MaxSyncInterval              = 5 * time.Second
	MaxProjectionFlushWindow     = 10 * time.Second
)

// Config holds the parsed FC_MSG_STORE* settings.
type Config struct {
	// Store is the raw FC_MSG_STORE URI or "postgres" (empty defaults to "postgres").
	Store string
	// WAL is the optional separate low-latency WAL store URI (FC_MSG_STORE_WAL),
	// e.g. an S3 Express One Zone directory bucket alongside a Standard S3 Store.
	WAL string
	// SyncInterval bounds the group-commit batching window. Zero selects the
	// backend's default (1 ms for file://, 25 ms for object stores).
	SyncInterval time.Duration
	// SnapshotInterval bounds time between periodic job-FSM checkpoints.
	SnapshotInterval time.Duration
	// DedupWindow controls how far back event deduplication_ids are remembered.
	DedupWindow time.Duration
	// RetentionDays controls immutable event segment retention.
	RetentionDays int
	// MaxLiveJobs bounds concurrently live + holding jobs in RAM.
	MaxLiveJobs int
	// ProjectionFlush bounds the coalescing window for bulk projections into
	// PostgreSQL read tables.
	ProjectionFlush time.Duration
	// RecordSuccessAttempts controls whether successful delivery attempts are
	// persisted into msg_dispatch_job_attempts (default true).
	RecordSuccessAttempts bool
	// ProjectionCopy enables opt-in PostgreSQL binary COPY staging tables in
	// pgsink (FC_MSG_STORE_PROJECTION_MODE=copy). Default false keeps pipelined
	// batch upserts unchanged.
	ProjectionCopy bool
}

// DefaultConfig returns the standard defaults (PostgreSQL backend).
func DefaultConfig() Config {
	return Config{
		Store:                 string(KindPostgres),
		SnapshotInterval:      DefaultSnapshotInterval,
		DedupWindow:           DefaultDedupWindow,
		RetentionDays:         DefaultRetentionDays,
		MaxLiveJobs:           DefaultMaxLiveJobs,
		ProjectionFlush:       DefaultProjectionFlushWindow,
		RecordSuccessAttempts: true,
	}
}

// KindOf parses c.Store into a backend Kind and its normalized target string
// (directory path for file://, full URI for objstore/remote, empty for postgres).
func (c Config) KindOf() (Kind, string, error) {
	raw := strings.TrimSpace(c.Store)
	if raw == "" || strings.EqualFold(raw, string(KindPostgres)) {
		return KindPostgres, "", nil
	}
	switch {
	case strings.HasPrefix(raw, "file://"):
		path := strings.TrimPrefix(raw, "file://")
		if path == "" || !strings.HasPrefix(path, "/") {
			return "", "", fmt.Errorf("FC_MSG_STORE=%q: file:// store requires an absolute path (file:///abs/path)", raw)
		}
		return KindFile, path, nil
	case strings.HasPrefix(raw, "s3://"), strings.HasPrefix(raw, "gcs://"), strings.HasPrefix(raw, "az://"):
		rest := raw[strings.Index(raw, "://")+3:]
		if rest == "" || strings.HasPrefix(rest, "/") {
			return "", "", fmt.Errorf("FC_MSG_STORE=%q: object store URI must name a bucket", raw)
		}
		return KindObjStore, raw, nil
	case strings.HasPrefix(raw, "raft://"):
		rest := strings.TrimPrefix(raw, "raft://")
		if rest == "" || !strings.HasPrefix(rest, "/") {
			return "", "", fmt.Errorf("FC_MSG_STORE=%q: raft:// store requires an absolute data directory (raft:///abs/path?id=...&peers=...)", raw)
		}
		return KindRaft, raw, nil
	case strings.HasPrefix(raw, "http://"), strings.HasPrefix(raw, "https://"):
		rest := raw[strings.Index(raw, "://")+3:]
		if rest == "" {
			return "", "", fmt.Errorf("FC_MSG_STORE=%q: remote store URI must name a host", raw)
		}
		return KindRemote, raw, nil
	default:
		return "", "", fmt.Errorf("FC_MSG_STORE=%q: unsupported scheme (expected postgres, file://, s3://, gcs://, az://, or http(s)://)", raw)
	}
}

// EffectiveSyncInterval returns SyncInterval if explicitly set, or the
// backend-appropriate default.
func (c Config) EffectiveSyncInterval() time.Duration {
	if c.SyncInterval > 0 {
		return c.SyncInterval
	}
	kind, _, _ := c.KindOf()
	if kind == KindObjStore {
		return DefaultObjStoreSyncInterval
	}
	return DefaultLocalSyncInterval
}

// WithDefaults returns a copy of c with any unset (zero) fields populated
// from DefaultConfig so a zero-value Config{} is valid and uses PostgreSQL.
func (c Config) WithDefaults() Config {
	d := DefaultConfig()
	if strings.TrimSpace(c.Store) == "" {
		c.Store = d.Store
	}
	if c.SnapshotInterval == 0 {
		c.SnapshotInterval = d.SnapshotInterval
	}
	if c.DedupWindow == 0 {
		c.DedupWindow = d.DedupWindow
	}
	if c.RetentionDays == 0 {
		c.RetentionDays = d.RetentionDays
	}
	if c.MaxLiveJobs == 0 {
		c.MaxLiveJobs = d.MaxLiveJobs
	}
	if c.ProjectionFlush == 0 {
		c.ProjectionFlush = d.ProjectionFlush
	}
	return c
}

// Validate checks every field's range and cross-field constraints. A zero
// value is valid (meaning PostgreSQL with default settings); negative values
// or values outside supported bounds are rejected.
func (c Config) Validate() error {
	kind, _, err := c.KindOf()
	if err != nil {
		return err
	}
	if wal := strings.TrimSpace(c.WAL); wal != "" {
		if kind != KindObjStore {
			return fmt.Errorf("FC_MSG_STORE_WAL=%q is only valid when FC_MSG_STORE is an object store (got %s)", wal, kind)
		}
		walKind, _, walErr := (Config{Store: wal}).KindOf()
		if walErr != nil || walKind != KindObjStore {
			return fmt.Errorf("FC_MSG_STORE_WAL=%q must be an object store URI (s3://, gcs://, az://)", wal)
		}
	}
	if c.SyncInterval < 0 || c.SyncInterval > MaxSyncInterval {
		return fmt.Errorf("FC_MSG_STORE_SYNC_INTERVAL_MS (%s) must be between 0 and %s", c.SyncInterval, MaxSyncInterval)
	}
	if c.SnapshotInterval < 0 {
		return fmt.Errorf("FC_MSG_STORE_SNAPSHOT_INTERVAL (%s) must be positive", c.SnapshotInterval)
	}
	if c.DedupWindow < 0 {
		return fmt.Errorf("FC_MSG_STORE_DEDUP_WINDOW (%s) must be positive", c.DedupWindow)
	}
	if c.RetentionDays < 0 {
		return fmt.Errorf("FC_MSG_STORE_RETENTION_DAYS (%d) must be positive", c.RetentionDays)
	}
	if c.MaxLiveJobs < 0 {
		return fmt.Errorf("FC_MSG_STORE_MAX_LIVE_JOBS (%d) must be positive", c.MaxLiveJobs)
	}
	if c.ProjectionFlush < 0 || c.ProjectionFlush > MaxProjectionFlushWindow {
		return fmt.Errorf("FC_MSG_STORE_PROJECTION_FLUSH_MS (%s) must be between 1ms and %s", c.ProjectionFlush, MaxProjectionFlushWindow)
	}
	return nil
}
