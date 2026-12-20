// Package msgstore defines the pluggable write-side storage contract for
// FlowCatalyst's messaging subsystem (events and dispatch jobs), along with
// the WAL and projection sink abstractions that back the pure-Go engine
// (docs/message-store-design.md).
//
// PostgreSQL (internal/msgstore/pgstore) is the default backend: when
// FC_MSG_STORE is unset or "postgres", the platform runs against msg_events
// and msg_dispatch_jobs directly with zero behaviour change.
package msgstore

import (
	"context"
	"errors"
	"io"
	"time"

	"github.com/logres-io/logres/internal/platform/dispatchjob"
	"github.com/logres-io/logres/internal/platform/event"
	"github.com/logres-io/logres/internal/platform/shared/payloadstore"
)

// Sentinel errors returned by store implementations.
var (
	// ErrUnsupportedBackend is returned when FC_MSG_STORE names a backend kind
	// that is recognised in configuration but not yet implemented or wired.
	ErrUnsupportedBackend = errors.New("msgstore: backend not supported")
	// ErrStoreUnavailable indicates the backing WAL or storage engine cannot
	// durably accept writes right now; callers fail closed with 503.
	ErrStoreUnavailable = errors.New("msgstore: store unavailable")
	// ErrCapacityExceeded indicates live+holding jobs reached MaxLiveJobs;
	// callers fail closed with 503 to apply backpressure.
	ErrCapacityExceeded = errors.New("msgstore: live job capacity exceeded")
)

// HealthStatus classifies a message store's live health.
type HealthStatus string

const (
	HealthUp       HealthStatus = "UP"
	HealthDegraded HealthStatus = "DEGRADED"
	HealthDown     HealthStatus = "DOWN"
)

// StoreHealth is the structured health snapshot reported by GET /health/msg-store
// and checked by /ready. It never exposes secret credentials or full storage
// paths/bucket names.
type StoreHealth struct {
	Status       HealthStatus `json:"status"`
	Kind         Kind         `json:"kind"`
	LSN          uint64       `json:"lsn,omitempty"`
	LiveJobs     int64        `json:"liveJobs,omitempty"`
	HeldGroups   int64        `json:"heldGroups,omitempty"`
	ProjectedLSN uint64       `json:"projectedLsn,omitempty"`
	Error        string       `json:"error,omitempty"`
}

// JobPosition totally orders jobs within a message group, matching the
// (sequence, created_at, id) delivery order enforced by the scheduler and
// delivery callback (internal/platform/dispatchjob/group_hold.go).
type JobPosition struct {
	Sequence  int32
	CreatedAt time.Time
	ID        string
}

// Before reports whether p precedes other in delivery order.
func (p JobPosition) Before(other JobPosition) bool {
	if p.Sequence != other.Sequence {
		return p.Sequence < other.Sequence
	}
	if !p.CreatedAt.Equal(other.CreatedAt) {
		return p.CreatedAt.Before(other.CreatedAt)
	}
	return p.ID < other.ID
}

// ClaimRequest describes one scheduler claim of due PENDING jobs.
type ClaimRequest struct {
	Limit      int
	HeldSubs   []string
	HeldGroups []string
	InFlight   []string
	HeldConns  []string
	HeldPools  []string
}

// ClaimVersion identifies one claimed PENDING job and the optimistic version
// (UpdatedAt) observed when the scheduler claimed it.
type ClaimVersion struct {
	ID        string
	CreatedAt time.Time
	UpdatedAt time.Time
}

// ScanFilter bounds EventStore.ScanRange (used by stream.ReplayWorker).
type ScanFilter struct {
	From       time.Time
	To         time.Time
	ClientID   *string
	EventTypes []string // empty = all types
}

// OperatorAuditIntent carries the audit-log and domain-event intent attached
// to a human-initiated dispatch-job transition (D3 in
// docs/message-store-design.md). On the custom engine, it is persisted inside
// the same atomic WAL frame as the job transition so a crash between store
// commit and Postgres commit cannot lose audit or event records. On pgstore,
// the existing UnitOfWork Postgres transaction already provides atomicity and
// intent is ignored.
type OperatorAuditIntent struct {
	AuditID       string
	EntityID      string
	JobID         string
	EventID       string
	EventType     string
	Operation     string
	PrincipalID   string
	ClientID      *string
	ExecutionID   string
	CorrelationID string
	CausationID   string
	PayloadJSON   []byte
	OccurredAt    time.Time
}

// PayloadEdit describes a replacement payload for DispatchStore.EditPayload.
// When Row is non-nil, the new-shape payload table row is written; otherwise
// Inline holds the legacy payload column value.
type PayloadEdit struct {
	Row         *payloadstore.Row
	Inline      string
	ContentType *string
}

// EventStore is the write-side event store contract.
type EventStore interface {
	// Ingest writes a batch of events, deduplicating by deduplication_id
	// within the deduplication window. Returns per-event refusals matching
	// event.IngestResult semantics.
	Ingest(ctx context.Context, events []event.Event) (event.IngestResult, error)

	// FindRawByID loads one write-side event including context_data. Returns
	// (nil, nil) when absent.
	FindRawByID(ctx context.Context, id string) (*event.Event, error)

	// FindRawByIDScoped loads one write-side event scoped to accessibleClientIDs
	// (nil = unscoped anchor). Out-of-scope events return (nil, nil).
	FindRawByIDScoped(ctx context.Context, id string, accessibleClientIDs *[]string) (*event.Event, error)

	// FindByDeduplicationID returns the newest stored event matching the
	// checked deduplication id in its scope (the client and application)
	// within the dedup window, or (nil, nil) when absent.
	FindByDeduplicationID(ctx context.Context, key event.DeduplicationKey) (*event.Event, error)

	// IDsByDeduplicationID maps each key stored within the dedup window to
	// the ID of the newest matching event.
	IDsByDeduplicationID(ctx context.Context, keys []event.DeduplicationKey) (map[event.DeduplicationKey]string, error)

	// ScanRange streams events in (created_at, id) order matching filter.
	// Returning a non-nil error from fn stops the scan and returns that error.
	ScanRange(ctx context.Context, filter ScanFilter, fn func(event.Event) error) error

	// Health reports the event store's live health.
	Health(ctx context.Context) StoreHealth

	// Close releases resources held by the store.
	Close() error
}

// DispatchStore is the write-side dispatch-job state machine contract. It
// exposes every transition owned by dispatchjob.Lifecycle plus the read,
// claim, and group-hold operations required by the scheduler, delivery
// callback, reaper, settled hook, and operator use cases.
type DispatchStore interface {
	// Creation (enters PENDING).
	CreateBatch(ctx context.Context, jobs []dispatchjob.DispatchJob) ([]dispatchjob.JobRow, error)
	CreateFanOut(ctx context.Context, jobs []dispatchjob.FanOutJob) ([]dispatchjob.JobRow, error)

	// Reads & scheduling.
	FindByID(ctx context.Context, id string) (*dispatchjob.DispatchJob, error)
	FindByIDs(ctx context.Context, ids []string) ([]dispatchjob.DispatchJob, error)
	AttemptsByJob(ctx context.Context, jobID string) ([]dispatchjob.Attempt, error)
	ClaimPending(ctx context.Context, req ClaimRequest) ([]dispatchjob.ClaimedJob, error)
	GroupHolders(ctx context.Context, lastByGroup map[string]JobPosition) (map[string]JobPosition, error)
	GroupHeldBefore(ctx context.Context, group string, pos JobPosition) (bool, error)
	PendingBacklog(ctx context.Context) (count int64, oldest time.Duration, err error)

	// Scheduler & delivery transitions. When attempt is non-nil on Complete,
	// Fail, Retry, or Defer, the attempt is recorded atomically with the
	// transition (or via Lifecycle.Alongside on pgstore).
	MarkQueued(ctx context.Context, claims []ClaimVersion) (int64, error)
	ClaimForDelivery(ctx context.Context, id string, createdAt time.Time) (bool, error)
	ReclaimStaleDelivery(ctx context.Context, id string, createdAt, claimedBefore time.Time) (bool, error)
	Complete(ctx context.Context, id string, createdAt time.Time, durationMillis int64, attempt *dispatchjob.Attempt) (bool, error)
	Fail(ctx context.Context, id string, createdAt time.Time, lastError *string, durationMillis int64, attempt *dispatchjob.Attempt) (bool, error)
	FailUndelivered(ctx context.Context, id string, createdAt time.Time, reason string) (bool, error)
	Expire(ctx context.Context, id string, createdAt time.Time, reason string) (bool, error)
	AwaitNotBefore(ctx context.Context, id string, createdAt time.Time) (bool, error)
	Retry(ctx context.Context, id string, createdAt, scheduledFor time.Time, lastError *string, attempt *dispatchjob.Attempt) (bool, error)
	Defer(ctx context.Context, id string, createdAt, scheduledFor time.Time, attempt *dispatchjob.Attempt) (bool, error)
	Hold(ctx context.Context, id string, createdAt, scheduledFor time.Time) (bool, error)

	// Recovery & settled hook.
	RecoverStaleQueued(ctx context.Context, cutoff time.Time) (int64, error)
	RecoverStaleProcessing(ctx context.Context, cutoff time.Time) (int64, error)
	SettleAcked(ctx context.Context, ids []string, reason string) ([]string, error)
	SweepStranded(ctx context.Context, liveBefore time.Time, reason string) ([]string, error)

	// Operator actions.
	Requeue(ctx context.Context, id string, createdAt time.Time, intent *OperatorAuditIntent) (bool, error)
	RequeueInFlight(ctx context.Context, id string, createdAt time.Time, intent *OperatorAuditIntent) (bool, error)
	Redrive(ctx context.Context, job dispatchjob.DispatchJob, intent *OperatorAuditIntent) (bool, error)
	OperatorCancel(ctx context.Context, id string, createdAt time.Time, intent *OperatorAuditIntent) (bool, error)
	OperatorComplete(ctx context.Context, id string, createdAt time.Time, intent *OperatorAuditIntent) (bool, error)
	EditPayload(ctx context.Context, id string, createdAt time.Time, edit PayloadEdit, intent *OperatorAuditIntent) (bool, error)

	// Health reports the dispatch store's live health.
	Health(ctx context.Context) StoreHealth

	// Close releases resources held by the store.
	Close() error
}

// Store pairs the wired EventStore and DispatchStore under one lifecycle handle.
type Store struct {
	Kind   Kind
	Events EventStore
	Jobs   DispatchStore
}

// Health returns a combined health snapshot for the message store.
func (s *Store) Health(ctx context.Context) StoreHealth {
	if s == nil {
		return StoreHealth{Status: HealthDown, Error: "message store not initialized"}
	}
	eh := StoreHealth{Status: HealthUp, Kind: s.Kind}
	if s.Events != nil {
		eh = s.Events.Health(ctx)
	}
	jh := StoreHealth{Status: HealthUp, Kind: s.Kind}
	if s.Jobs != nil {
		jh = s.Jobs.Health(ctx)
	}
	out := jh
	if out.Kind == "" {
		out.Kind = s.Kind
	}
	if eh.Status == HealthDown || jh.Status == HealthDown {
		out.Status = HealthDown
	} else if eh.Status == HealthDegraded || jh.Status == HealthDegraded {
		out.Status = HealthDegraded
	}
	if out.Error == "" && eh.Error != "" {
		out.Error = eh.Error
	}
	return out
}

// Close closes both underlying stores, returning the first non-nil error.
func (s *Store) Close() error {
	if s == nil {
		return nil
	}
	var first error
	if s.Jobs != nil {
		if err := s.Jobs.Close(); err != nil && first == nil {
			first = err
		}
	}
	if s.Events != nil {
		if err := s.Events.Close(); err != nil && first == nil {
			first = err
		}
	}
	return first
}

// FrameType identifies the payload encoded inside a binary WAL frame.
type FrameType uint8

const (
	FrameEventBatch    FrameType = 1
	FrameJobCreate     FrameType = 2
	FrameJobTransition FrameType = 3
	FrameJobEdit       FrameType = 4
	FrameAttempt       FrameType = 5
	FrameCursorMark    FrameType = 6
)

// Frame is one binary record persisted by WALBackend.
type Frame struct {
	Type  FrameType
	Flags uint16
	Body  []byte
}

// WALBackend is the pluggable durability seam for the pure-Go storage engine:
// implemented by local filesystem (file://), conditional-PUT object storage
// (S3 / S3 Express / GCS / Azure / MinIO), and optional Raft (Slice 6).
type WALBackend interface {
	// AppendBatch durably commits one coalesced batch of binary frames and
	// returns the monotonic LSN assigned to the last frame in the batch.
	AppendBatch(ctx context.Context, frames []Frame) (lsn uint64, err error)

	// Replay invokes fn for every durable frame with LSN > afterLSN in order.
	Replay(ctx context.Context, afterLSN uint64, fn func(lsn uint64, f Frame) error) error

	// WriteSnapshot atomically persists a checkpoint at snapLSN.
	WriteSnapshot(ctx context.Context, snapLSN uint64, r io.Reader) error

	// LatestSnapshot returns the highest durable snapshot (lsn == 0, rc == nil
	// when no snapshot exists yet).
	LatestSnapshot(ctx context.Context) (lsn uint64, rc io.ReadCloser, err error)

	// PruneBefore deletes WAL files/objects strictly below keepLSN.
	PruneBefore(ctx context.Context, keepLSN uint64) error

	// Close releases file handles, locks, or network clients.
	Close() error
}

// ProjectionBatch is one coalesced batch of records produced by the WAL
// projector for a ProjectionSink (Postgres msg_*_read today, or ClickHouse /
// Parquet in future).
type ProjectionBatch struct {
	LSN          uint64
	Events       []event.Event
	Jobs         []dispatchjob.DispatchJob
	Attempts     []JobAttempt
	AuditIntents []OperatorAuditIntent
}

// JobAttempt pairs a recorded delivery attempt with its owning dispatch job.
type JobAttempt struct {
	JobID   string
	Attempt dispatchjob.Attempt
}

// ProjectionSink persists coalesced batches into the CQRS read model.
type ProjectionSink interface {
	Apply(ctx context.Context, batch ProjectionBatch) error
	LastProjectedLSN(ctx context.Context) (uint64, error)
}

// ReplicationApplier is implemented by storage engines (such as engine.Engine)
// that maintain in-memory state and want to apply committed WAL frames and
// snapshots replicated onto consensus followers so standby nodes stay hot for
// immediate failover.
type ReplicationApplier interface {
	ApplyReplicatedFrames(firstLSN uint64, frames []Frame) error
	ApplyReplicatedSnapshot(snapLSN uint64, snap []byte) error
}

// ReplicatedWAL is optionally implemented by consensus WAL backends (such as
// raft.WAL). engine.Open detects and registers itself automatically so follower
// engines stay synchronized in real time and newly elected leaders catch up any
// prior-term committed entries before preparing writes.
type ReplicatedWAL interface {
	WALBackend
	SetReplicationApplier(afterLSN uint64, applier ReplicationApplier)
	SyncCommitted(ctx context.Context) error
}

// LiveJobsExporter is optionally implemented by DispatchStore backends (such as
// engine.Engine) so ExportLiveToPostgres can export future-scheduled PENDING,
// reset QUEUED/PROCESSING, and group-holding FAILED jobs in addition to due
// PENDING jobs.
type LiveJobsExporter interface {
	LiveAndHoldingJobs(ctx context.Context) ([]dispatchjob.DispatchJob, error)
}
