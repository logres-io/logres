# Message store: a pluggable high-throughput event & dispatch-job engine

Status: approved design on branch `feat/message-store` (2026-12-13).
All decisions (D1–D5) are locked in (owner, 2026-12-13). Building in vertical slices (Section 11).

---

## 1. Summary

FlowCatalyst currently stores both the hot write-side messaging tables (`msg_events`,
`msg_dispatch_jobs`, `msg_dispatch_job_attempts`) and the denormalised CQRS read tables
(`msg_events_read`, `msg_dispatch_jobs_read`) in PostgreSQL.

This proposal introduces a **pluggable message store** (`internal/msgstore`) with:

1. **PostgreSQL as the default backend (`FC_MSG_STORE=postgres`).** Existing deployments, `fcdev`,
   and small installations keep zero extra configuration and identical behaviour.
2. **A pure-Go (`CGO_ENABLED=0`) high-throughput engine** for high-volume deployments, inspired by
   TigerBeetle's deterministic state-machine + batched WAL architecture:
   - An **append-only segmented event log** with an in-memory rolling deduplication index.
   - A **deterministic in-memory dispatch-job state machine** holding only *live* (`PENDING`,
     `QUEUED`, `PROCESSING`) and *group-holding* (`FAILED`/`ERROR` under `BLOCK_ON_ERROR`) jobs,
     persisted via a group-committed binary WAL and atomic periodic snapshots.
   - **Coalesced bulk projections** tailing the WAL into the existing PostgreSQL read tables
     (`msg_events_read`, `msg_dispatch_jobs_read`, `msg_dispatch_job_attempts`, search keys, and
     filter-option lookups) behind a pluggable sink interface.
3. **A vendor-neutral durability layer (`WALBackend` / `SegmentStore`)** with no AWS S3 lock-in:
   - **`file://` (Slice 2):** local filesystem segments + `fdatasync` group-commit WAL + `flock`
     fencing — zero-fuss single-node on-premise deployment in the existing single static binary.
   - **Object store (Slice 5):** immutable group-committed WAL objects with standard conditional
     `PUT` (`If-None-Match: *`) + cold segment tiering — works identically on **S3 Express One Zone**
     (2–5 ms WAL flush), **S3 Standard**, **GCS**, **Azure Blob**, and on-premise S3-compatible
     stores (**MinIO**, **Ceph RGW**, **Garage**), without depending on AWS-only `AppendObject`.
   - **Embedded Raft (Slice 6, optional):** 3-node pure-Go `etcd/raft` over local disk for
     zero-infrastructure multi-node on-premise HA (no external MinIO, broker, or KV cluster).

**Hard non-goals:**
- No rewrite to Rust and no CGo (`Dockerfile` stays `CGO_ENABLED=0` static multi-arch cross-compile).
- No automatic *runtime* failover from the custom store to PostgreSQL (Section 3.3 explains why
  failing closed with `503` is required for `BLOCK_ON_ERROR` ordering and deduplication).
- No wire-contract or OpenAPI change; console UI, SDKs, and consumer outbox processors are
  unaffected.

---

## 2. Why

The message router is not the throughput ceiling. Per `docs/router-scaling-results.md`, the Go
router sustains **18.4k msg/s on 1 CPU** and **49.0k msg/s on 4 CPUs** (with Rust at 85.3k msg/s).

The ceiling on the durable path is PostgreSQL write amplification, MVCC bloat, and multi-index
maintenance. Today, a single durable event with 1 matching subscription and 1 successful delivery
causes the following PostgreSQL work:

| Stage | Code | Write / Read work on PostgreSQL |
|---|---|---|
| Event ingest | `internal/platform/event/repository.go` | One statement per event: advisory locks per checked deduplication key, the scoped deduplication check, `INSERT msg_events` + `INSERT msg_payloads` (PK + `deduplication_id` unique + `unprojected` + `unfanned` + `client_id` + `created_at` indexes) |
| Event projection | `internal/stream/events.go` | `FOR UPDATE SKIP LOCKED` on `msg_events` → `INSERT msg_events_read` (+ `msg_event_types_seen`, `msg_event_search_keys`) → **non-HOT `UPDATE msg_events SET projected_at = NOW()`** |
| Fan-out | `internal/stream/fan_out.go` | `FOR UPDATE SKIP LOCKED` on `msg_events` → **non-HOT `UPDATE msg_events SET fanned_out_at = NOW()`** → `INSERT msg_dispatch_jobs` (PK + `idx_dispatch_jobs_status_group` + `idx_msg_dispatch_jobs_dirty_v2` + secondary indexes) |
| Scheduler claim | `internal/platform/scheduler/poller.go`, `dispatchjob/claim.go`, `dispatchjob/group_hold.go` | Merge Append across partitions on `idx_dispatch_jobs_status_group` + `GroupHoldersSQL` LATERAL probes → publish to broker → **`UPDATE msg_dispatch_jobs SET status = 'QUEUED'`** |
| Delivery callback | `internal/platform/dispatchjob/processing/processing.go` | `FindByID` + `GroupHeldBeforeSQL` → **`UPDATE status = 'PROCESSING'`** → HTTP webhook → `INSERT msg_dispatch_job_attempts` + **`UPDATE status = 'COMPLETED'`** |
| Job projection | `internal/stream/dispatch_jobs.go` | Claims dirty rows **on every status change** → `UPSERT msg_dispatch_jobs_read` (+ `msg_dispatch_job_values_seen`, `msg_dispatch_job_search_keys`) → **`UPDATE msg_dispatch_jobs SET projected_at = updated_at`** |

Per event with 1 subscription, PostgreSQL executes:
- **1 `INSERT` + 2 non-HOT `UPDATE`s** on `msg_events` (3 tuple versions + WAL + vacuum churn).
- **1 `INSERT` + 3–6+ `UPDATE`s** on `msg_dispatch_jobs` (rewriting multi-column B-trees on every
  status transition and every dirty projection stamp).
- **1 `INSERT`** on `msg_dispatch_job_attempts` (even on first-try successes, up to 64 KiB body).
- **1 `INSERT` + 1–4 `UPSERT`s** on `msg_events_read` / `msg_dispatch_jobs_read` across 8–10+
  B-tree indexes each.

`docs/payload-offload-design.md` solved payload duplication (`msg_payloads` + S3/file segment
offload), and `internal/platform/streamdispatch` provides a zero-DB `STREAM` mode for events that
do not need durability or `BLOCK_ON_ERROR`. What remains is the **durable, ordered, replayable**
write path at 150M–1.5B+ events/month — and the exact same architecture works equally well on a
single on-premise server with a local SSD.

Two properties of the existing codebase make this unusually clean to build:
1. **CQRS read/write separation already exists.** Ad-hoc filtering, faceting, and searchable keys
   run exclusively against `msg_events_read` and `msg_dispatch_jobs_read`.
2. **`dispatchjob.Lifecycle` (`internal/platform/dispatchjob/lifecycle.go`) is already the sole
   writer of `msg_dispatch_jobs`** (enforced statically by `lifecycle_enforce_test.go`), with
   exactly 20 well-defined transitions.

---

## 3. Core Architecture & Rules

### 3.1 Topology

```text
                    ┌─────────────────────────────────────────────────────┐
                    │                fc-server (Pure Go)                  │
                    │                                                     │
  Ingest APIs ─────►│  EventStore ──► Event Log + Dedup Index             │
  platformsink ────►│       │                                             │
  (PG outbox)       │       ├──► In-Process Fan-Out ──► DispatchStore     │
                    │       │                           (In-Memory FSM +  │
  Delivery CB ─────►│       │                            Group-Commit WAL)│
  Operator UoW ────►│       │                                 │           │
  Scheduler ───────►│       │                           ┌─────┴──────┐    │
                    │       │                           │            │    │
                    │       ▼                           ▼            ▼    │
                    │  Coalesced Projection Feeder   Broker      (Phase 2 │
                    │       │                       (SQS/NATS/    Direct  │
                    │       ▼                        PG Queue)    Router) │
                    │  PostgreSQL Read Tables                             │
                    │  (msg_events_read, msg_dispatch_jobs_read,          │
                    │   msg_dispatch_job_attempts, search_keys, *_seen)   │
                    └─────────────────────────────────────────────────────┘
                                         │
                                         ▼
                     Pluggable Durability Backend (WALBackend / SegmentStore)
                     ├── postgres (default: existing PG tables, no engine)
                     ├── file:///var/lib/flowcatalyst/store   (on-prem single node)
                     ├── s3:// | gcs:// | az:// | minio       (cloud / S3 Express WAL + cold S3)
                     └── raft://...                           (Phase 2: 3-node on-prem HA)
```

### 3.2 Payloads stay out of the state machine

The engine **never stores payload bytes inside `LiveJob` structs in RAM**.
- When `FC_MSG_STORE` uses the custom engine, payloads live in `payloadstore` (`file://` or `s3://`
  segments, or inline for small payloads in the event log segment referenced by `(segmentID, offset,
  length)`).
- Each `LiveJob` in RAM holds only a compact `PayloadRef` (~24–80 bytes).
- Memory footprint per live job stays **~280–360 bytes**, so **1,000,000 concurrently live jobs
  occupy ~300–360 MB of RAM**.

### 3.3 Postgres is a configuration default, NOT a runtime failover

- **Configuration default:** When `FC_MSG_STORE` is empty or `postgres`, `internal/server` wires
  `pgstore`, which delegates directly to today's `event.Repository`, `dispatchjob.Lifecycle`,
  `stream.EventProjection`, `stream.FanOut`, and `stream.DispatchJobProjection`.
- **Fail closed at runtime:** When the custom engine is configured and its WAL backend is
  unavailable (disk full, I/O error, object store unreachable, Raft quorum lost), ingest and
  transitions return **`503 Service Unavailable`** (and `/ready` reports degraded/unready).
- **Why no runtime spillover to PostgreSQL:** Unlike `payloadstore` (where immutable blobs can
  safely fall back inline into `msg_payloads`), spilling live events or jobs into PostgreSQL while
  active state lives in the custom store would split a `message_group` across two write authorities,
  breaking `BLOCK_ON_ERROR` ordering, `GroupHeldBefore`, `deduplication_id` uniqueness, and lease
  ownership. Consumer `internal/outbox` processors already handle `503` by holding their groups and
  retrying without data loss.

### 3.4 Hot active working set vs. cold history

The dispatch-job state machine holds **only**:
1. Jobs in **live statuses**: `PENDING`, `QUEUED`, `PROCESSING`.
2. Jobs in **group-holding terminal statuses**: `FAILED` / `ERROR` on a `BLOCK_ON_ERROR` job with a
   non-empty `message_group` (these must remain indexed so `GroupHolders` / `GroupHeldBefore`
   continue to block successors until an operator cancels, completes, or requeues the head).
3. A **bounded recent-settled ring** of non-holding terminal jobs (`COMPLETED`, `CANCELLED`,
   `EXPIRED`, non-blocking `FAILED`) held only until the projection cursor commits them to
   `msg_dispatch_jobs_read` (plus a short grace window, e.g., 60 s, to answer late duplicate
   callbacks with `200 {ack: true}` in RAM without hitting PostgreSQL).

Once projected and past the grace window, non-holding terminal jobs are **evicted from RAM**.
- Historical `FindByID` (detail API, late callback) falls back to `msg_dispatch_jobs_read` +
  `msg_dispatch_job_attempts` + `payloadstore`.
- Operator `Redrive` (`COMPLETED → PENDING`) or `Requeue` on an evicted `CANCELLED`/`EXPIRED`/
  non-blocking `FAILED` job loads the record from `msg_dispatch_jobs_read`, resets its fields per
  `resetForRetry()`, and **re-hydrates** it into the live state machine via a `TRedrive`/`TRequeue`
  WAL frame.

---

## 4. Package Layout & Go Interfaces

All new code lives under `internal/msgstore/` (plus thin adapters in `internal/platform/event`,
`internal/platform/dispatchjob`, `internal/platform/scheduler`, and `internal/stream`):

```text
internal/msgstore/
├── interfaces.go          # EventStore, DispatchStore, ProjectionSink, WALBackend, SegmentStore
├── codec.go               # Versioned binary WAL & snapshot framing + CRC32C
├── metrics.go             # Prometheus counters, gauges, histograms
├── pgstore/               # Default adapter wrapping existing Postgres repos & Lifecycle
│   ├── event_store.go
│   └── dispatch_store.go
├── engine/                # Pure-Go deterministic storage engine
│   ├── engine.go          # Lifecycle (Open, Close, Health), group-commit coordinator
│   ├── event_log.go       # Segmented event log, sparse index, rolling dedup table, ScanRange
│   ├── job_fsm.go         # In-memory dispatch job state machine (all 20 Lifecycle transitions)
│   ├── group_index.go     # Per-group ordered index + O(1) earliest-holder tracking
│   ├── timer_heap.go      # Min-heap for scheduled_for, not_before, stale-lease sweeps
│   ├── snapshot.go        # Atomic checkpoint writer + crash-recovery loader
│   ├── fan_out.go         # Log-tailing fan-out directly into DispatchStore
│   ├── projector.go       # Coalescing WAL tailer → ProjectionSink
│   └── sim_test.go        # Deterministic simulation & crash/torn-write test harness
├── wal/
│   ├── local/             # file:// WAL + flock + fdatasync + date-partitioned segments
│   ├── objstore/          # Conditional-PUT WAL + cold segment tiering (S3/Express/GCS/Azure/MinIO)
│   └── raft/              # (Phase 2) 3-node pure-Go etcd/raft over local disk
├── pgsink/                # Coalesced COPY/upsert ProjectionSink into Postgres msg_*_read tables
├── remote/                # (Split-topology) gRPC/HTTP client+server for API/scheduler pods
└── conformance/           # Shared test suite run identically against pgstore and engine
```

### 4.1 `EventStore` interface

```go
type EventStore interface {
    // Ingest stores a batch of events, dropping the same event sent again
    // (its (id, created_at)) and an event whose checked deduplication id is
    // stored in its scope (client + application) within the dedup window.
    // Returns per-event refusals matching
    // event.IngestResult semantics.
    Ingest(ctx context.Context, events []event.Event) (event.IngestResult, error)

    // FindRawByID returns one event from the write store (or nil if absent/expired).
    FindRawByID(ctx context.Context, id string, createdAt *time.Time) (*event.Event, error)

    // ScanRange streams events in (created_at, id) order within [from, to],
    // filtered by optional clientID and eventType predicates. Used by
    // stream.ReplayWorker.
    ScanRange(ctx context.Context, filter ScanFilter, fn func(event.Event) error) error

    // Health reports store readiness and lag.
    Health(ctx context.Context) StoreHealth
    Close() error
}
```

### 4.2 `DispatchStore` interface

Mirrors every operation of `dispatchjob.Lifecycle`, `dispatchjob.ClaimPending`,
`dispatchjob.GroupHolders`, `dispatchjob.GroupHeldBefore`, and `processing.Handler`:

```go
type DispatchStore interface {
    // Creation
    CreateBatch(ctx context.Context, jobs []dispatchjob.DispatchJob) ([]dispatchjob.JobRow, error)
    CreateFanOut(ctx context.Context, jobs []dispatchjob.FanOutJob) ([]dispatchjob.JobRow, error)

    // Reads & scheduling
    FindByID(ctx context.Context, id string) (*dispatchjob.DispatchJob, error)
    ClaimPending(ctx context.Context, req ClaimRequest) ([]dispatchjob.ClaimedJob, error)
    GroupHolders(ctx context.Context, lastByGroup map[string]JobPosition) (map[string]JobPosition, error)
    GroupHeldBefore(ctx context.Context, group string, pos JobPosition) (bool, error)
    PendingBacklog(ctx context.Context) (count int64, oldest time.Duration, err error)

    // Scheduler & delivery transitions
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

    // Recovery & settled hook
    RecoverStaleQueued(ctx context.Context, cutoff time.Time) (int64, error)
    RecoverStaleProcessing(ctx context.Context, cutoff time.Time) (int64, error)
    SettleAcked(ctx context.Context, ids []string, reason string) ([]string, error)
    SweepStranded(ctx context.Context, liveBefore time.Time, reason string) ([]string, error)

    // Operator actions
    Requeue(ctx context.Context, id string, createdAt time.Time) (bool, error)
    RequeueInFlight(ctx context.Context, id string, createdAt time.Time) (bool, error)
    Redrive(ctx context.Context, job dispatchjob.DispatchJob) (bool, error)
    OperatorCancel(ctx context.Context, id string, createdAt time.Time) (bool, error)
    OperatorComplete(ctx context.Context, id string, createdAt time.Time) (bool, error)
    EditPayload(ctx context.Context, id string, createdAt time.Time, ref payloadstore.Stored, contentType *string) (bool, error)

    Health(ctx context.Context) StoreHealth
    Close() error
}
```

Notice how `Complete`, `Fail`, `Retry`, and `Defer` accept the optional `*dispatchjob.Attempt`
directly — replacing `Lifecycle.Alongside` so the attempt record and the job status transition land
in **one single atomic WAL frame** (and are written to `msg_dispatch_job_attempts` by the coalesced
projector).

### 4.3 `WALBackend` interface (the durability seam)

```go
type WALBackend interface {
    // AppendBatch durably commits one coalesced batch of binary frames and
    // returns the monotonic LSN assigned to the batch.
    AppendBatch(ctx context.Context, frames []Frame) (lsn uint64, err error)

    // Replay invokes fn for every durable frame with LSN > afterLSN in order.
    Replay(ctx context.Context, afterLSN uint64, fn func(lsn uint64, f Frame) error) error

    // WriteSnapshot atomically persists a checkpoint at snapLSN.
    WriteSnapshot(ctx context.Context, snapLSN uint64, r io.Reader) error

    // LatestSnapshot returns the highest durable snapshot (lsn == 0 if none).
    LatestSnapshot(ctx context.Context) (lsn uint64, rc io.ReadCloser, err error)

    // PruneBefore deletes WAL files/objects strictly below keepLSN.
    PruneBefore(ctx context.Context, keepLSN uint64) error

    Close() error
}
```

This 5-method contract is the **entire** seam between the deterministic engine and local disk,
object storage, or Raft.

---

## 5. On-Disk Layout, Binary Format & Group Commit

### 5.1 Local filesystem layout (`wal/local`, `file://`)

```text
<store-root>/
├── LOCK                           # flock(LOCK_EX | LOCK_NB); prevents dual-open
├── MANIFEST                       # JSON/binary pointer: format_version, latest_snap_lsn, active_wal_id
├── events/
│   ├── 2026-12-13/
│   │   ├── seg-000001.log         # immutable once rolled (default 64 MiB or 1h)
│   │   └── seg-000001.idx         # sparse index: every 4096 events → (created_at_ns, file_offset)
│   └── dedup.snap                 # atomic checkpoint of active dedup hashes + expiry timestamps
├── jobs/
│   ├── wal-000042.log             # active append-only WAL (rolled every 64 MiB)
│   └── snap-000041.bin            # atomic zstd-compressed snapshot of live + holding jobs
└── cursors/
    └── projections.json           # persisted (event_seg/offset, job_wal_lsn) committed to PG read tables
```

### 5.2 Binary WAL frame format

Every record in `seg-*.log` and `wal-*.log` uses a fixed 24-byte header followed by the body:

```text
Offset  Size  Field
0       4     Magic ("FCW1" = 0x46435731)
4       1     Version (1)
5       1     FrameType (EventBatch, JobCreate, JobTransition, JobEditPayload, Attempt, CursorMark)
6       2     Flags (bit 0 = zstd compressed)
8       8     LSN (uint64, little-endian, strictly monotonic)
16      4     BodyLen (uint32, max 16 MiB)
20      4     CRC32C (Castagnoli checksum over bytes [4..20) + body)
24      N     Body (compact binary encoding — no reflection, no JSON on hot path)
```

**Crash safety on `file://`:**
- During `Replay`, any trailing bytes whose magic/length/CRC32C fail validation at EOF are logged as
  a torn tail write and cleanly truncated (`os.Truncate`) before accepting new writes.
- A corrupt frame *not* at EOF is a fatal disk corruption error — the store refuses to boot rather
  than silently skipping committed transitions.
- Snapshots and `MANIFEST` updates follow the POSIX durability sequence: write `*.tmp` → `fsync`
  file → `os.Rename` → `fsync` parent directory.

### 5.3 Group-commit loop (how we hit 50k–200k+ ops/sec)

A single fsync on NVMe takes ~0.2–1 ms; a single S3 Express PUT takes ~2–5 ms. Committing one
operation per fsync caps throughput at 200–5,000 ops/s. Instead, each shard runs a **single-writer
group-commit loop** (the same principle as TigerBeetle / SQLite WAL / Kafka):

1. Callers (HTTP ingest handlers, fan-out, scheduler mark-queued, delivery callbacks) submit typed
   commands into a bounded lock-free/channel queue with a per-request completion channel.
2. The single writer goroutine drains all ready commands up to `MaxBatchOps` (default `512`) or
   `SyncInterval` (default `1 ms` on `file://`, `5 ms` on S3 Express, `25 ms` on S3 Standard):
   - Applies each command deterministically against the in-memory state machine (validating every
     `Transition.From` status guard, `updated_at` optimistic version on `MarkQueued`, lease expiry
     on `ReclaimStaleDelivery`, etc. — **zero locks** on the hot state!).
   - Encodes only the **accepted** mutations into a single batch of binary `Frame`s.
   - Calls `WALBackend.AppendBatch(ctx, frames)` once for the whole batch.
   - If `AppendBatch` succeeds, commits the state visibility (or rolls back the in-memory delta on
     WAL error) and wakes all waiting callers with their exact result (`moved`, `JobRow`, `lsn`).

> **Atomicity note:** To guarantee a caller never observes uncommitted state on WAL write failure,
> the writer either (a) validates & encodes against current state, calls `AppendBatch`, and applies
> the pre-validated deterministic delta to RAM immediately after `AppendBatch` returns `nil`, or
> (b) keeps an undo log for the current batch. Option (a) is ~50 lines of Go and makes partial-batch
> corruption impossible!

### 5.4 Object-store WAL (`wal/objstore` — zero AWS lock-in)

When backed by an object store (`s3://`, `s3-express://`, `gcs://`, `az://`, MinIO, Ceph RGW,
Garage):

- **No `AppendObject` dependency.** Each group-commit batch writes one immutable sequential object:
  `wal/<shard>/<epoch:010d>/<lsn:020d>.wal` using **conditional PUT (`If-None-Match: *`)**.
- **Split-brain fencing:** A new leader increments `<epoch>` by writing
  `manifest/<shard>/<epoch:010d>.json` with `If-None-Match: *`. If an old zombie leader tries to
  write a WAL object or manifest under a stale epoch (or collides on an LSN), conditional PUT fails
  with `412 Precondition Failed` and the old leader immediately steps down.
- **Two-tier option (AWS S3 Express One Zone + S3 Standard):**
  - `FC_MSG_STORE_WAL` points at the low-latency directory bucket (e.g., `s3://my-bucket--use1-az4--x-s3/fc-wal`)
    holding only the last few minutes of WAL objects (minimising Express's ~$0.16/GB-mo storage cost
    while getting 2–5 ms commit latency and ~50% lower PUT cost).
  - `FC_MSG_STORE` points at a multi-AZ Standard S3 bucket (`s3://my-cold-bucket/fc-store`) where
    a background compactor merges every ~30–60 s of WAL objects into immutable multi-AZ event
    segments and job snapshots, then deletes the compacted Express WAL objects.
  - **Single-AZ failure disclosure:** If the Express AZ permanently fails during the ~30 s window
    before tiering, those un-tiered seconds are at risk unless dual-AZ Express writes are enabled.
    Using Standard S3 / GCS / Azure / MinIO directly for both WAL and segments gives multi-AZ RPO=0
    out of the box at ~20–50 ms commit latency (still 20k–50k+ ops/sec via group commit).

---

## 6. In-Memory Dispatch Job State Machine

### 6.1 Data structures

All live state for a shard lives behind the single-writer goroutine (reads either take a lightweight
`RWMutex` snapshot or run through the writer loop in nanoseconds):

| Structure | Key / Ordering | Purpose & Complexity |
|---|---|---|
| `jobs` | `map[string]*LiveJob` | O(1) lookup for `FindByID`, `ClaimForDelivery`, `SettleAcked`, `Complete`, `OperatorCancel` (replaces cross-partition `id = ANY(...)` scans!) |
| `groups` | `map[string]*GroupState` | Per `message_group` sorted set (B-tree, `google/btree` or small sorted slice) ordered by `(sequence, created_at, id)` |
| `GroupState.earliestHolder` | `*LiveJob` (cached pointer) | Updated incrementally whenever a job enters/leaves `FAILED`/`ERROR` or `PENDING` with `scheduled_for > now`. Makes **`GroupHolders` and `GroupHeldBefore` O(1)**! |
| `ready` | B-tree / radix of eligible `PENDING` jobs | Ordered by `(message_group NULLS LAST, sequence, created_at, id)` matching `ClaimPendingSQL` verbatim. `ClaimPending` scans only due, non-held entries and stops at `LIMIT`. |
| `timers` | Min-heap by wakeup timestamp | Wakes delayed retries (`scheduled_for > now`), moving them from `delayed` into `ready` (and updating `GroupState.earliestHolder` the instant their backoff expires!). Also drives `RecoverStaleQueued` / `RecoverStaleProcessing` sweeps in O(k) instead of scanning all partitions. |
| `recentSettled` | Fixed ring buffer (e.g., 64k entries) | Answers duplicate delivery callbacks in RAM until the projector commits to `msg_dispatch_jobs_read`. |

### 6.2 `LiveJob` memory budget & deep-backlog guard

```go
type LiveJob struct {
    ID               string       // 13-byte TSID
    CreatedAt        int64        // UnixNano UTC
    UpdatedAt        int64        // UnixNano UTC (optimistic version for MarkQueued)
    ScheduledFor     int64        // 0 = immediately eligible
    NotBefore        int64        // 0 = none
    ExpiresAt        int64        // 0 = none
    LastAttemptAt    int64        // 0 = never (lease clock for ReclaimStaleDelivery)
    QueuedAt         int64
    CompletedAt      int64
    DurationMillis   int64
    Sequence         int32
    TimeoutSeconds   uint32
    MaxRetries       uint32
    AttemptCount     int32
    Status           uint8        // enum: PENDING, QUEUED, PROCESSING, FAILED, ...
    Mode             uint8        // IMMEDIATE, NEXT_ON_ERROR, BLOCK_ON_ERROR
    Kind             uint8        // EVENT, TASK
    RetryStrategy    uint8        // immediate, fixed, exponential
    DataOnly         bool
    QueuePriority    uint8        // DEFAULT, HIGH_PRIORITY
    // Interned strings (subscription/pool/client/target/code are low-cardinality!)
    ClientID         internID
    SubscriptionID   internID
    DispatchPoolID   internID
    ConnectionID     internID
    ServiceAccountID internID
    Code             internID
    TargetURL        internID
    // Per-job variable fields
    MessageGroup     string       // "<subID>:<eventGroup>"
    EventID          string
    CorrelationID    string
    PayloadRef       string       // payloadstore ID or inline segment ref
    PayloadSize      int32
    LastError        string       // truncated to 512 B in RAM; full text in WAL/projection
}
```

By **interning low-cardinality strings** (`ClientID`, `SubscriptionID`, `DispatchPoolID`,
`ConnectionID`, `ServiceAccountID`, `Code`, `TargetURL`), each `LiveJob` is ~240–320 bytes:
- **100,000 live jobs:** ~30 MB RAM
- **1,000,000 live jobs:** ~300 MB RAM
- **Deep backlog guard (`FC_MSG_STORE_MAX_LIVE_JOBS`, default `2,000,000`):** If a subscriber is down
  for days and live jobs exceed the configured cap, ingest either (a) spills cold tail jobs of deep
  groups to a local Pebble/disk overflow store keeping only the head of each group in RAM, or (b)
  applies backpressure (`503`) before risking OOM. (Slice 2 implements the hard cap + gauge + alert;
  overflow spill is an optional follow-up if needed.)

### 6.3 Exact parity with `dispatchjob.Lifecycle`

Every invariant in `internal/platform/dispatchjob/lifecycle.go` is preserved identically:
- `MarkQueued` checks `job.Status == PENDING && job.UpdatedAt == claim.UpdatedAt` (optimistic
  version guard).
- `ClaimForDelivery` checks `Status ∈ {PENDING, QUEUED}`, stamps `LastAttemptAt = UpdatedAt = now`.
- `ReclaimStaleDelivery` checks `Status == PROCESSING && max(LastAttemptAt, UpdatedAt) < claimedBefore`.
- `AwaitNotBefore` only stamps `UpdatedAt` when `Status == QUEUED` (never moves a `PENDING` job's
  `UpdatedAt`, so it never breaks an in-flight `MarkQueued`).
- `GroupHolders` / `GroupHeldBefore` use positional `(sequence, created_at, id) < candidate`
  matching `group_hold.go` exactly — a backed-off `PENDING` job with `scheduled_for > now` holds
  later siblings and unblocks itself the instant `scheduled_for <= now`.
- `SweepStranded` walks only groups where `earliestHolder != nil && earliestHolder.Status ∈ {FAILED, ERROR}`
  and resets any `QUEUED` or stale `PROCESSING` (`updated_at < liveBefore`) successor back to
  `PENDING` — **microseconds instead of a self-join across `msg_dispatch_jobs`**.

---

## 7. Event Log, Deduplication, Fan-Out, Replays & Coalesced Projections

### 7.1 Event deduplication

The rules (owner ruling 2026-12-19, `docs/wire-contract.md` "Event ids" and "Event deduplication
ids") are the same in both stores:
- An event's id is the event. The caller stamps `created_at` from a TSID id
  (`event.Repository.StampCreatedAt`), so a resend has the same `(id, created_at)` and is dropped:
  `msg_events`' primary key on Postgres, `byID` in the engine.
- A deduplication id is opt-in value deduplication. Empty, the event's own id or `{type}-{id}` is
  not checked (`event.Event.ValueDeduplicationID`). Any other is checked in its scope, the event's
  client and application (`event.DeduplicationKey`): the same value from another client or
  application is another event.

On Postgres, `event.Repository.Ingest` checks inside each event's insert statement (no lookup
before it), under a transaction-scoped advisory lock per key. In the custom engine (as built, the
index is keyed by `event.DeduplicationKey.String()`, newest event per key; the design below is the
target):
- An in-memory **rolling dedup index** maps `xxh3_128(deduplication key) → created_at_unix_sec` (24
  bytes/entry; **10M distinct events in the dedup window ≈ ~240 MB RAM**, sharded into hourly buckets
  so expired hours drop in O(1) without scanning!).
- Configurable window (`FC_MSG_STORE_DEDUP_WINDOW`, default `168h`, matching
  `event.DeduplicationWindow`: ingestion re-reads, HTTP ingest resends and replayed function emits
  come later than hours; outbox resends no longer need it, the id covers them).
- Checkpointed periodically to `events/dedup.snap` and rebuilt by replaying event segments newer
  than the snapshot on startup.

### 7.2 In-process fan-out

Instead of `stream.FanOut` polling `msg_events WHERE fanned_out_at IS NULL FOR UPDATE SKIP LOCKED`
and updating every event row:
- A log-tailing goroutine reads new batches directly from the event log cursor (using the same
  5 s cached subscription set and `buildJobs` matching rules in `internal/stream/fan_out.go`: client
  match, event-type pattern match, `platformevents.ApplicationMayReceive`, per-subscription
  `<subID>:<eventGroup>`, `delaySeconds → not_before`, `maxAgeSeconds → expires_at`).
- Inserts the raised jobs directly into `DispatchStore.CreateFanOut`, and advances the fan-out
  cursor atomically in the WAL.
- **Zero `UPDATE`s on events.** Events are strictly write-once, immutable.

### 7.3 Coalesced projections into PostgreSQL (`pgsink`)

`msg_events_read`, `msg_dispatch_jobs_read`, `msg_dispatch_job_attempts`, `msg_event_types_seen`,
`msg_dispatch_job_values_seen`, and `msg_*_search_keys` continue to live in PostgreSQL and serve the
console UI and read APIs unchanged.

However, feeding them from the WAL stream unlocks a **major write reduction on PostgreSQL itself**:
- The projection feeder tails both logs in micro-batches (default: **200 ms** or **1,000 records**,
  whichever comes first).
- Within each batch, **job transitions are coalesced by `job.ID`**: if a job is created `PENDING`,
  marked `QUEUED`, claimed `PROCESSING`, and settles `COMPLETED` within 200 ms, the projector sends
  **one `INSERT ... ON CONFLICT DO UPDATE` (`COMPLETED`)** instead of 4 separate dirty sweeps +
  4 `UPDATE msg_dispatch_jobs SET projected_at = updated_at` write-backs!
- Event inserts use `pgx.CopyFrom` (bulk `COPY`) into `msg_events_read` (with `ON CONFLICT DO NOTHING`
  via staging temp table or `UNNEST` bulk insert so replays are idempotent).
- **Attempt recording knob (`FC_MSG_STORE_RECORD_SUCCESS_ATTEMPTS`, default `true` for full
  parity, configurable `false` at extreme scale):** allows large deployments to persist only failed
  attempts to `msg_dispatch_job_attempts` (already noted in `docs/payload-offload-design.md` §14).
- **Future-proof sink interface:** `ProjectionSink` is an interface so a 1.5B-events/month
  deployment can later add a ClickHouse or Parquet/Iceberg sink without touching the write engine.

### 7.4 Subscription replays (`internal/stream/replay.go`)

`ReplayWorker` currently pages through `msg_events` in `(created_at, id)` order for `[from_at, to_at]`.
- Behind `EventStore.ScanRange`, the engine opens the immutable `events/YYYY-MM-DD/seg-*.log` files
  overlapping `[from_at, to_at]`, seeks using the sparse `.idx` file, and streams matching events in
  exact `(created_at, id)` order.
- Deduplication against already-created jobs for that subscription checks `msg_dispatch_jobs_read`
  (plus live jobs in `DispatchStore` for the recent window not yet projected).

---

## 8. Handling Tricky Platform Seams

Every non-obvious coupling found in the codebase has an explicit, safe design:

| Seam | Current Postgres coupling | Design with custom `msgstore` |
|---|---|---|
| **`platformsink.Sink`** (`internal/platform/shared/platformsink/sink.go`) | Admin use cases (`usecaseop.Run`) insert into `msg_events` inside the same `pgx.Tx` as aggregate mutations + `aud_logs`. | Add a small unpartitioned table **`msg_platform_event_outbox`** (migration). When `FC_MSG_STORE != postgres`, `platformsink.Sink` inserts into this outbox table inside `tx` (preserving 100% UoW atomicity). A lightweight background relay drains rows into `EventStore.Ingest` (idempotent by `deduplication_id`) and deletes them. Volume is low (admin/control-plane traffic only). |
| **Ingestion runtime lease** (`internal/platform/ingestion/runtimeapi/events.go`) | Calls `PrepareIngest` then `prepared.Insert(ctx, tx)` inside `WithRuntimeLease` while holding a Postgres row lock on the lease. | Keep `WithRuntimeLease` holding the Postgres lease lock; inside its callback, call `EventStore.Ingest(ctx, events)`. If the lease was lost, `WithRuntimeLease` rejects before invoking the callback. If `tx.Commit()` ever fails after `Ingest`, the events already carry deterministic `eventDedupID(i.ID, *rec.ExternalID)` so retries are idempotent. |
| **Operator use cases** (`internal/platform/dispatchjob/operator_persist.go`) | Cancel / BulkCancel / Complete / Requeue / Redrive / EditPayload run inside `usecasepgx.UnitOfWork` so the job mutation, domain event, and `aud_logs` row commit atomically. | **Atomic WAL frame with audit/event intent (D3, zero data loss):** `DispatchStore` records the guarded transition **and** an `OperatorAuditIntent` (deterministic `audit_id` + `event_id` + `aud_logs`/domain-event fields) in **one atomic WAL frame**. If the status guard refuses the transition, nothing is written and `ErrTransitionRefused` is returned. Once the WAL frame commits, a synchronous best-effort write inserts the `aud_logs` row (`ON CONFLICT (id) DO NOTHING`) and emits the domain event immediately for UI responsiveness; if the process crashes in between, the WAL projector (`pgsink`) replays the intent idempotently on recovery so no audit record or domain event is ever lost. |
| **Split `fc-server` topologies** (`FC_API_ENABLED`, `FC_SCHEDULER_ENABLED`, `FC_STREAM_PROCESSOR_ENABLED`) | All pods connect directly to the same PostgreSQL primary. | **Unified single node (`fcdev`, on-prem single node):** API, scheduler, fan-out, projector, and router all share one in-process `*engine.Engine` pointer (zero network hop!). **Multi-pod split topology:** one store leader (or sharded store service) owns the engine and exposes a thin internal RPC surface (`internal/msgstore/remote`) implementing the exact same `EventStore` and `DispatchStore` interfaces over HTTP/2 or gRPC with `FC_MSG_STORE_AUTH_TOKEN`. |
| **Message Router (`internal/router`)** | Scheduler publishes pointers to SQS/NATS/PG → Router polls → POSTs `/api/dispatch/process`. | **Phase 1 (Slices 1–5):** Zero changes to `internal/router`. The scheduler still publishes to SQS/NATS/PG and `/api/dispatch/process` calls `DispatchStore`. **Phase 2 (Slice 6, optional):** Add `internal/queue/msgstore` implementing `queue.Consumer` directly over `DispatchStore` — eliminating the external broker hop, removing SQS FIFO's 20,000 in-flight ceiling (`docs/router-architecture.md` §3a), and letting the router pull straight from the in-memory per-group queues. |

---

## 9. Configuration, Observability & Cutover

### 9.1 Environment variables (`internal/server/envcfg.go`)

> See [`message-store-operations.md`](./message-store-operations.md) for deployment profiles, IAM policies, and troubleshooting, and [`environment-variables.md`](./environment-variables.md) for the complete server variable table.

| Variable | Default | Meaning |
|---|---|---|
| `FC_MSG_STORE` | `postgres` | `postgres` (default, existing tables), `file:///abs/path` (local engine), `s3://bucket/prefix` (conditional-PUT object-store engine), or `raft:///abs/dir?id=...&bind=...&peers=...` (embedded multi-node Raft HA WAL). |
| `FC_MSG_STORE_WAL` | empty | Optional separate low-latency WAL store URL (e.g., an S3 Express One Zone directory bucket) when `FC_MSG_STORE` is a Standard S3/GCS/Azure bucket. |
| `FC_MSG_STORE_SYNC_INTERVAL_MS` | `0` (`file://`/`raft://`), `25` (`s3://`) | Group-commit batching window in milliseconds (`0` = adaptive group commit with zero idle sleep). |
| `FC_MSG_STORE_SNAPSHOT_INTERVAL` | `60s` | Periodic job-FSM checkpoint interval. |
| `FC_MSG_STORE_DEDUP_WINDOW` | `168h` (7 days) | Rolling in-memory event `deduplication_id` retention window (matches `event.DeduplicationWindow`). |
| `FC_MSG_STORE_RETENTION_DAYS` | `90` | How many days of immutable event segments to retain before deletion / lifecycle expiry. |
| `FC_MSG_STORE_MAX_LIVE_JOBS` | `2000000` | Memory safety cap on concurrently live + holding jobs in RAM (`503` above cap). |
| `FC_MSG_STORE_PROJECTION_FLUSH_MS` | `200` | Coalescing window for bulk projections into PostgreSQL `msg_*_read`. |
| `FC_MSG_STORE_PROJECTION_MODE` | `batch` | PostgreSQL projection write mode: `batch` (default pipelined `pgx.Batch`) or opt-in `copy` (binary `COPY` temp staging tables + set-based merge). |
| `FC_MSG_STORE_RECORD_SUCCESS_ATTEMPTS` | `true` | Set `false` at very high volume to record only failed delivery attempts in `msg_dispatch_job_attempts`. |
| `FC_DISPATCH_QUEUE_TYPE` | `""` (Postgres) | Existing `SQS` / Postgres queue defaults stay untouched; opt-in `MSGSTORE` uses in-process `msgstore://local` FIFO queues (`internal/queue/msgstore`) for co-tenanted single-process deployments. |

### 9.2 Metrics & health

- **Health:** `GET /health/msg-store` reports backend kind, LSN, live job count, projection lag
  (records & age), disk/WAL errors, and status (`UP` / `DEGRADED` / `DOWN`). Unlike `payloadstore`,
  a `DOWN` message store **does** fail `/ready` so load balancers stop routing traffic.
- **Prometheus metrics:**
  - `fc_msgstore_wal_append_seconds` (histogram), `fc_msgstore_wal_batch_size` (histogram),
    `fc_msgstore_wal_bytes_total`
  - `fc_msgstore_live_jobs` (gauge by status), `fc_msgstore_held_groups` (gauge),
    `fc_msgstore_dedup_entries` (gauge)
  - `fc_msgstore_projection_lag_lsn` (gauge), `fc_msgstore_projection_coalesce_ratio` (histogram)
  - `fc_msgstore_snapshot_seconds` (histogram), `fc_msgstore_snapshot_bytes` (gauge)

### 9.3 Cutover & rollback between `postgres` and `file://` / object store

Because both backends project into the **same** `msg_events_read` and `msg_dispatch_jobs_read`
tables:

- **Postgres → Custom store (clean cutover):**
  1. Quiesce ingest briefly (or drain active Postgres jobs) and run a one-shot bootstrap command
     (`fc-server msgstore import-live`) that copies only the live + holding rows (`status IN
     ('PENDING','QUEUED','PROCESSING','FAILED','ERROR')`) from `msg_dispatch_jobs` into the store's
     initial snapshot.
  2. Switch `FC_MSG_STORE` and start `fc-server`. Historical events and settled jobs remain readable
     in `msg_events_read` / `msg_dispatch_jobs_read`.
- **Custom store → Postgres (rollback):**
  1. Run `fc-server msgstore export-live` to write the live + holding snapshot back into PostgreSQL
     `msg_dispatch_jobs` (idempotent `ON CONFLICT DO NOTHING`) and ensure the projection cursor has
     drained.
  2. Set `FC_MSG_STORE=postgres` and restart.

---

## 10. Verification & Correctness Strategy

Borrowing TigerBeetle's highest-leverage engineering practice, correctness is verified at two levels
before any production traffic touches the engine:

1. **Shared conformance suite (`internal/msgstore/conformance`):**
   - Runs the exact same behavioural assertions against **both** `pgstore` (embedded Postgres via
     `internal/testpg`) and `engine` (with `wal/local` and in-memory `WALBackend`).
   - Covers all 20 transitions (`lifecycle_table_pg_test.go`), optimistic `MarkQueued` races,
     `BLOCK_ON_ERROR` positional holds (both `FAILED` and backed-off `PENDING`), `ClaimForDelivery`
     lease takeover, `AwaitNotBefore`, `SweepStranded`, `SettleAcked`, `EditPayload`, `Redrive`,
     deduplication, and subscription replay ordering.
2. **Deterministic simulation & fault-injection harness (`internal/msgstore/engine/sim_test.go`):**
   - Seeded PRNG drives thousands of randomised concurrent interleavings of ingest, fan-out,
     scheduler claims, delivery successes/failures/timeouts, operator cancels/requeues, and
     **simulated crashes** (mid-WAL torn writes, crash before/after snapshot rename, duplicate
     delivery callbacks after restart).
   - Asserts invariants after every step and every restart:
     - No `BLOCK_ON_ERROR` job ever delivers ahead of an earlier `FAILED` or backed-off sibling.
     - State after `snapshot + WAL replay` is **byte-for-byte equal** to state before crash.
     - Every committed event reaches every matching subscription at least once and projects to
       `msg_events_read` / `msg_dispatch_jobs_read`.

---

## 11. Build Plan (Vertical Slices)

Each slice compiles cleanly with `CGO_ENABLED=0`, passes `make pre-push`, and preserves 100%
existing behaviour when `FC_MSG_STORE=postgres`:

| Slice | Scope | Deliverable / Exit criteria |
|---|---|---|
| **1** | Interfaces + `pgstore` adapter | Extract `EventStore` and `DispatchStore` in `internal/msgstore`; wire `pgstore` into `event`, `dispatchjob`, `scheduler`, `processing`, and `internal/server`. Zero behaviour change; all existing unit + `_pg_test.go` pass; conformance suite green against `pgstore`. |
| **2** | Pure-Go `engine` + `wal/local` (`file://`) | Binary codec + CRC32C, group-commit loop, event log + sparse `.idx` + rolling dedup, `job_fsm` + `group_index` + `timer_heap`, atomic snapshots, crash recovery. Full conformance suite + deterministic simulation harness green on `file://`. |
| **3** | Platform integration & coalesced projections | `msg_platform_event_outbox` migration + relay for `platformsink`, `pgsink` coalesced bulk projector, `ReplayWorker` over `ScanRange`, `FC_MSG_STORE` env config + health + metrics + `import-live`/`export-live` CLI helpers. End-to-end tests with `fcdev` and `fc-server`. |
| **4** | Benchmarks & soak testing | Head-to-head throughput, p99 latency, RAM, and Postgres CPU/WAL benchmarks (`postgres` vs `file://` engine) alongside the existing router benchmark rig. Document results in `docs/message-store-bench.md`. |
| **5** | Vendor-neutral `wal/objstore` | Conditional-PUT (`If-None-Match: *`) WAL + epoch fencing + cold segment compactor. Verified against local MinIO, S3 Standard, and S3 Express One Zone (with optional two-tier `FC_MSG_STORE_WAL`). |
| **6** | *(Optional)* HA & direct router pull | (a) `wal/raft` (3-node pure-Go `etcd/raft` for zero-infra on-prem HA); (b) `internal/msgstore/remote` for multi-pod split topologies; (c) `internal/queue/msgstore` direct router consumer bypassing SQS/NATS/PG queue. |

---

## 12. Decisions (owner, 2026-12-13)

| # | Question | Status | Decision |
|---|---|---|---|
| D1 | **Payload storage when `FC_MSG_STORE=file://`** | Decided | Reuse `payloadstore`'s `file://` segments (`internal/platform/shared/payloadstore`), keeping `LiveJob` payload-free in RAM. |
| D2 | **Event deduplication window on custom store** | Decided | Bounded rolling in-memory index of checked deduplication keys (client + application + id; `FC_MSG_STORE_DEDUP_WINDOW`, default `168h`, as `event.DeduplicationWindow`), sharded by hour and checkpointed to `dedup.snap`. |
| D3 | **Operator action crash window** (Section 8) | Decided | Write the guarded job transition **and** an `OperatorAuditIntent` (deterministic `audit_id` + `event_id`) in **one atomic WAL frame**; do a synchronous best-effort write to `aud_logs` / `EventStore` for immediate UI visibility, with `pgsink` replaying the intent idempotently (`ON CONFLICT DO NOTHING` / dedup) on crash recovery. Zero lost audit rows or domain events, no 2PC. |
| D4 | **Default attempt recording on custom store** | Decided | `FC_MSG_STORE_RECORD_SUCCESS_ATTEMPTS=true` by default for full console parity, with opt-out flag (`false`) for 1B+/mo deployments. |
| D5 | **Slice 5 vs Slice 6 priority** | Decided | Build Slices 1–4 (`file://` local engine + benchmarks) first, then pick Slice 5 (`wal/objstore`) vs. Slice 6 (`wal/raft` / direct router pull) from measured results. |
