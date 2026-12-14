# Designing a TigerBeetle-Inspired Pluggable Message Store in Pure Go

_Living engineering write-up and article basis for the FlowCatalyst pluggable message store (`feat/message-store`). Updated continuously as each phase lands._

- **Companion specs & guides:** [Design Document](./message-store-design.md) · [Operations Guide](./message-store-operations.md) · [Benchmark Report](./message-store-bench.md)
- **Status:** All planned phases (Slices 1–6 + Live Platform Wiring) complete and verified on `feat/message-store`. **Every new storage, projection, and queue backend is strictly opt-in; existing PostgreSQL (`FC_MSG_STORE=postgres`), SQS FIFO (`FC_DISPATCH_QUEUE_TYPE=SQS`), Postgres queue (default), and NATS queue deployments remain completely untouched.**

---

## 1. The Bottleneck: A 49,000 msg/s Router Behind a 7,500 jobs/s Database

FlowCatalyst is an event-driven webhook and task dispatch platform written in Go. Earlier scaling work pushed the Go message router to **~49,000 messages/second** on 4 CPUs. Yet when we measured the full platform write path under realistic delivery traffic, PostgreSQL hit a write ceiling around **7,200–8,100 full dispatch-job lifecycles per second** — roughly 6× slower than the router sitting right downstream of it.

Why? Not because PostgreSQL is slow, and not because of SQL query tuning. It is pure **write amplification from treating a relational OLTP database as a high-churn state machine**:

1. **Every event is touched three times in PostgreSQL:**
   - `INSERT INTO msg_events` (write table)
   - `UPDATE msg_events SET fanned_out_at = NOW()` (non-HOT update across partitioned indexes)
   - `UPDATE msg_events SET projected_at = NOW()` + `INSERT INTO msg_events_read` (CQRS projection)
2. **Every dispatch job is mutated 4 to 7 times in PostgreSQL:**
   - `INSERT INTO msg_dispatch_jobs` (`PENDING`)
   - `UPDATE ... SET status = 'QUEUED'` (scheduler lane)
   - `UPDATE ... SET status = 'PROCESSING'` (delivery claim)
   - `UPDATE ... SET status = 'COMPLETED'` (or `RETRY`/`FAILED`/`EXPIRED`) + `INSERT INTO msg_dispatch_job_attempts`
   - Plus `stream.DispatchJobProjection` polling `dirty = true` rows and re-upserting `msg_dispatch_jobs_read` on every intermediate state transition.
3. **`BLOCK_ON_ERROR` ordered delivery requires cross-partition queries:**
   - FlowCatalyst supports strict per-message-group FIFO with `BLOCK_ON_ERROR` semantics: if job #1 in group `order-42` fails, job #2 and #3 must wait until an operator resolves job #1.
   - Checking which groups are currently held on every scheduler poll requires partitioned Merge Appends and `LATERAL` probes across `msg_dispatch_jobs`.

Under 2,000 jobs in our benchmark harness, PostgreSQL wrote **8.0–11.4 MB of WAL** (over 4–5 KB of Postgres WAL per job lifecycle) and spent **~975 µs** per `ClaimPending + GroupHolders` scheduling cycle — before a single webhook was even delivered.

Meanwhile, FlowCatalyst already had a **CQRS read model** (`msg_events_read`, `msg_dispatch_jobs_read`, `msg_dispatch_job_attempts`, and facet lookup tables `msg_*_seen`). The admin UI, search filters, and reporting queries already read from those projection tables — *not* from the hot write tables.

That raised an obvious architectural question: **what if the hot write side didn't have to be PostgreSQL at all?**

---

## 2. Navigating the Design Space (and What We Said No To)

Before writing a line of code, we evaluated four serious options against FlowCatalyst's real-world operational constraints:

| Constraint | Why it matters for FlowCatalyst |
|---|---|
| **Zero cloud lock-in** | Must run on AWS, GCP, Azure, MinIO, and bare-metal on-premise with low operational fuss. |
| **PostgreSQL remains default** | Existing deployments and small/medium installs must work out of the box with `FC_MSG_STORE=postgres` (zero migration tax, zero behavior change). |
| **Single static Go binary** | `Dockerfile` builds with `CGO_ENABLED=0`. No Rust/C++ FFI, no sidecar daemons required just to boot on a laptop or on-prem VM. |
| **No lost data, sane crash recovery** | Every acknowledged write must survive process crash; operator actions must never lose audit logs; recovery must be deterministic and automatic. |

### Why not adopt TigerBeetle directly?
TigerBeetle's *architecture* — a single-threaded deterministic state machine fed by a strictly batched, CRC-checksummed write-ahead log — is almost a textbook fit for FlowCatalyst's `dispatchjob.Lifecycle` (20 well-defined state transitions over a bounded working set of live jobs). However, TigerBeetle's binary is a purpose-built double-entry financial ledger (`Account` + `Transfer`), not a general event/job store with arbitrary JSON payloads, `BLOCK_ON_ERROR` group indexes, or variable-length metadata. We wanted TigerBeetle's *principles*, tailored directly to FlowCatalyst's exact domain invariants.

### Why not Rust + SlateDB?
SlateDB (an LSM-tree built directly on object storage) is compelling for cloud-native deployments, and Rust is great for storage engines. But adopting Rust + SlateDB meant:
- Either breaking `CGO_ENABLED=0` via CGo FFI (painful cross-compilation, opaque crash stacks, two build toolchains) or shipping a separate sidecar network service (adding operational overhead for on-premise users).
- Losing the ability to run a simple, zero-dependency local filesystem engine (`file:///var/lib/flowcatalyst/msgstore`) for on-premise deployments and single-binary `fcdev`.

### Why not build around S3 Express One Zone `AppendObject`?
S3 Express One Zone's single-digit-millisecond latency and `AppendObject` API look tempting for a cloud WAL — until you notice that `AppendObject` on directory buckets is AWS-specific. Building the core log format around `AppendObject` would lock FlowCatalyst into AWS S3 Express One Zone.

Instead, standard **conditional `PUT` (`If-None-Match: *`)** is now supported universally across S3 Express One Zone, S3 Standard, Google Cloud Storage, Azure Blob Storage, Cloudflare R2, and MinIO. By abstracting the WAL behind a 4-method `WALBackend` interface, the *exact same pure-Go state machine* runs over:
1. **Local disk (`file://`)** — `fdatasync` / `fsync`, zero infrastructure, ideal for on-premise and single-node deployments.
2. **Any S3-compatible object store (`s3://`)** — conditional-PUT WAL blocks + epoch fencing, fast on S3 Express One Zone and portable to MinIO/GCS/Azure/R2.
3. **Embedded Raft (`raft://`, future)** — 3-node multi-AZ / on-premise HA over local NVMe with zero external consensus cluster.

And **PostgreSQL (`postgres`, default)** stays wired behind the same `EventStore` and `DispatchStore` interfaces via `pgstore`.

---

## 3. Architecture: Three Layers, One State Machine

```mermaid
flowchart LR
    API["HTTP APIs / SDK Ingest\n& Delivery Callback"] --> REPO["event.Repository &\ndispatchjob.Repository"]
    SCHED["Scheduler\n(Poller / Lanes / Stale)"] --> REPO
    UOW["Control-Plane UoW\n(platformsink)"] --> OUTBOX["msg_platform_event_outbox\n(PG Tx)"]
    OUTBOX --> RELAY["outboxrelay.Relay"]

    REPO -->|"FC_MSG_STORE=postgres\n(default)"| PGSTORE["pgstore\n(Existing PG Tables)"]
    REPO -->|"FC_MSG_STORE=file://\nor s3://"| ENG["Pure-Go Engine\n(Single-Writer Group Commit)"]
    RELAY --> ENG

    ENG --> WAL["WALBackend\n(wal/local | wal/objstore)"]
    ENG -->|"CommitObserver"| FO["In-Process engine.FanOut\n(Deterministic TSIDs)"]
    FO -->|"CreateFanOut"| ENG
    ENG -->|"CommitObserver"| PROJ["Coalescing Projector\n(100ms Window)"]
    PROJ --> PGSINK["pgsink.Sink\n(Bulk Upsert + Cursor)"]
    PGSINK --> PGREAD["PostgreSQL Read Tables\n(msg_events_read,\nmsg_dispatch_jobs_read,\nattempts, aud_logs)"]
```

### 3.1 Single-Writer Adaptive Group Commit with Key-Conflict Isolation

Every mutation (`Ingest`, `CreateBatch`, `MarkQueued`, `ClaimForDelivery`, `Complete`, `Fail`, `Retry`, `OperatorCancel`, etc.) enters a single-writer goroutine inside `internal/msgstore/engine`:

1. **Drain & batch:** The writer pops the first queued request and immediately drains all other requests that arrived while the previous WAL sync was in flight (zero artificial idle wait — `SyncInterval=0` by default).
2. **Intra-batch conflict isolation (strict linearizability):** A subtle trap with group commit is what happens when two concurrent goroutines call `ClaimForDelivery` on the *same* `job_id`, or `Ingest` with the *same* `deduplication_id`, and land in the *same* batch. If both validate against pre-batch memory before flushing, both would think they won!
   - We solved this cleanly: every write request declares its conflict key set (`jobIDs`, `dedupIDs`, or `conflictAll` for batch sweeps like `RecoverStaleQueued`). If a queued request overlaps any key already staged in the current batch, the writer flushes and applies the staged prefix *first*, then validates the conflicting request against the updated post-commit state.
   - Verified under `-race` with 32 concurrent workers hammering the same job IDs and deduplication keys (`TestEngineConcurrentGroupCommitLinearizability`).
3. **Deterministic binary WAL frames (`FCW1`):** Every WAL record carries a 24-byte header (`FCW1` magic, frame type, LSN, payload length, CRC32C checksum) and encodes explicit timestamps (`At`) rather than calling `time.Now()` during replay — guaranteeing byte-for-byte deterministic recovery and enabling seeded deterministic simulation testing (`sim_test.go`).
4. **Atomic checkpoints & torn-tail recovery:** Snapshots are zstd-compressed, written to a temp file, `fsync`'d, and atomically renamed alongside directory `fsync`. On startup, `wal/local` truncates an incomplete torn tail on the *final* segment (normal after a sudden power loss mid-write) while failing loud (`ErrCorruptWAL`) if any *non-final* segment has a checksum mismatch.

### 3.2 O(1) `BLOCK_ON_ERROR` Group Indexing

In PostgreSQL, `ClaimPending`, `GroupHolders`, and `GroupHeldBefore` are the most expensive queries on the hot path because they must order pending jobs by `(sequence, created_at, id)` while excluding held subscriptions, held connections, held pools, in-flight IDs, and any `BLOCK_ON_ERROR` group that has an earlier `FAILED` or backed-off sibling.

In `internal/msgstore/engine/group_index.go`, live jobs (only `PENDING`, `QUEUED`, `PROCESSING`, `FAILED`, and recently `COMPLETED` jobs within the retention window) are tracked in a compact in-memory index:
- Payloads are **never** held inside the hot `LiveJob` index (large payloads offload to `payloadstore` segments, keeping RAM footprint small and predictable).
- `failedGroups` maintains the earliest holding position `(sequence, created_at, id)` per message group incrementally on every state transition.
- `GroupHolders` and `GroupHeldBefore` become direct map lookups + tuple comparisons — dropping p50 latency from **~975 µs** in PostgreSQL to **~16 µs** in the Go engine (**52–60× faster**).

### 3.3 Crash Safety Without 2PC

Splitting writes between a custom WAL and PostgreSQL control-plane/read tables introduces three classic consistency hazards. We closed all three without distributed two-phase commit:

1. **Control-plane UoW domain events (`platformsink` -> `msg_platform_event_outbox`):**
   - Admin actions (creating a client, updating a role, editing a subscription) mutate PostgreSQL control-plane tables and write `aud_logs` inside a `pgx.Tx`.
   - When `FC_MSG_STORE != postgres`, `platformsink.Sink` writes the domain event into a tiny unpartitioned `msg_platform_event_outbox` table *inside that same Postgres transaction*.
   - `outboxrelay.Relay` drains rows with `FOR UPDATE SKIP LOCKED` into `EventStore.Ingest` (idempotent on `deduplication_id`) and deletes them. Zero lost control-plane events, zero dual-write split-brain.
2. **Operator dispatch-job actions (D3 `OperatorAuditIntent`):**
   - The `DispatchStore` interface and binary WAL format support carrying an `OperatorAuditIntent` (deterministic `AuditID` + `EventID`) inside the *exact same WAL frame* as a guarded job transition, which `pgsink` replays idempotently into `aud_logs` (`ON CONFLICT (id) DO NOTHING`).
3. **In-process event fan-out (`engine.FanOut`):**
   - When `FC_MSG_STORE != postgres`, PostgreSQL `msg_events` stays empty, so the legacy Postgres-polling `stream.FanOut` is replaced by `engine.FanOut` subscribed directly to the engine's `CommitObserver`.
   - On startup, `engine.FanOut` replays any un-fanned `FrameEventBatch` records strictly after its saved LSN in `msg_store_cursors (name='fanout')`.
   - What if the process crashes *after* `CreateFanOut` commits to the WAL and *before* `msg_store_cursors` updates? Each fanned-out job ID is a **deterministic 13-char Crockford Base32 TSID** whose top 42 bits preserve the event's timestamp and whose bottom 22 bits come from `SHA256(eventID + ":" + subscriptionID)`. Replaying the event produces the exact same job IDs, which `CreateFanOut` deduplicates automatically.

### 3.4 Coalesced Projections & Fail-Closed Health

Instead of writing `msg_dispatch_jobs_read` four times per job (`PENDING` -> `QUEUED` -> `PROCESSING` -> `COMPLETED`), `engine.Projector` buffers committed WAL deltas for a short window (default `100 ms`) and coalesces multiple transitions of the same job ID into **one final row** before handing the batch to `pgsink.Sink`.

`pgsink.Apply` writes the coalesced events, jobs, attempts, facet tables (`msg_event_types_seen`, `msg_dispatch_job_values_seen`), and updates `msg_store_cursors` in a single Postgres transaction. If `pgsink` lags or the engine's WAL encounters an I/O error, `/health/msg-store` and `/ready` fail closed (`503`) — the engine **never** silently spills writes back to PostgreSQL at runtime.

---

## 4. The Benchmark Surprise: `F_FULLFSYNC` vs. `open_datasync`

Before getting to the final numbers, one debugging moment from Slice 4 is worth highlighting because it trips up almost every storage benchmark written on macOS.

On our very first benchmark run against embedded PostgreSQL 18.3 (`fsync=on`, `synchronous_commit=on`) on Apple Silicon macOS:
- **Single-event ingest p50:** PostgreSQL **915 µs** vs. our brand-new Go WAL **8,200 µs** (~9× *slower*!).

How could a minimal binary append-only WAL be 9× slower than PostgreSQL? Two reasons:

1. **Go's `os.File.Sync()` on macOS invokes `fcntl(fd, F_FULLFSYNC)`**, which forces a full physical NVMe cache flush barrier taking **4–8 ms** per call on Apple Silicon APFS. PostgreSQL 18 on macOS defaults to `wal_sync_method=open_datasync` (`O_DSYNC`, equivalent to `unix.Fsync`, taking **~30 µs**). We were comparing a 5 ms physical drive barrier against a 30 µs kernel flush!
2. **An unnecessary idle wait timer:** Our initial `DefaultLocalSyncInterval = 1ms` made the group-commit loop *wait* up to 1 ms after receiving a batch before flushing, adding latency whenever concurrency was low.

We fixed both cleanly:
- Added platform-native sync files (`sync_linux.go` using `unix.Fdatasync` — matching production Linux PostgreSQL's `wal_sync_method=fdatasync` — and `sync_darwin.go` supporting both strict `F_FULLFSYNC` and `unix.Fsync` so macOS benchmarks can measure apples-to-apples).
- Switched `DefaultLocalSyncInterval` to `0` (pure adaptive group commit: flush immediately if idle, coalesce everything that arrived during the previous sync when busy).

The result? Single-event p50 latency dropped from **8.2 ms to 103 µs** (**~80× faster**), and throughput jumped from **3.8k/s to 186k/s**.

---

## 5. Measured Results: PostgreSQL vs. Pure-Go `file://` Store

All benchmarks are reproducible via:
```bash
go test -tags=integration -v -count=2 -run TestBenchmarkPostgresVsFileStore ./internal/msgstore
```
Hardware: Apple Silicon macOS (`darwin/arm64`), local NVMe SSD, Go 1.27 (`CGO_ENABLED=0`), embedded PostgreSQL 18.3 (`fsync=on`, `synchronous_commit=on`, `wal_sync_method=open_datasync`). Two consecutive passes (cold -> warm):

### Summary Comparison

| Workload | PostgreSQL (`pgstore`) | Pure-Go `file://` (`fsync`) | Speedup | PG WAL Written |
|---|---:|---:|---:|---:|
| **W1: Batch Event Ingest** (50×100, 16w) | 83.7k–154.5k ev/s (p50 9.8–13.0 ms) | **256.7k–482.8k ev/s** (p50 **1.19–1.39 ms**) | **3.1×** | 3.84 MB -> **0 MB** |
| **W2: Single-Event Ingest** (2,000×1, 32w) | 22.2k–28.1k ev/s (p50 911–917 µs) | **179.6k–186.3k ev/s** (p50 **102–105 µs**) | **6.6–8.1×** | 1.53 MB -> **0 MB** |
| **W3a: Job Lifecycle — Write Engine Only** (2,000 jobs = 8,000 transitions + attempts, 32w) | 7.2k–8.1k jobs/s (p50 2.45–2.91 ms) | **62.2k–63.9k jobs/s** (~250k trans/s, p50 **393–398 µs**) | **8.4×** | 8.04–11.36 MB -> **0 MB** |
| **W3b: Job Lifecycle + Coalesced PG Read Model (`attempts=on`)** | 7.2k–8.1k jobs/s | **13.6k–13.9k jobs/s** (hot p50 **389–412 µs**) | **1.8×** | 8.04–11.36 MB -> **2.97 MB (-63–74%)** |
| **W3c: Job Lifecycle + Coalesced PG Read Model (`attempts=off`, D4)** | 7.2k–8.1k jobs/s | **17.0k–17.4k jobs/s** (hot p50 **387–397 µs**) | **2.3×** | 8.04–11.36 MB -> **2.13 MB (-74–81%)** |
| **W4: `BLOCK_ON_ERROR` Scheduling** (`ClaimPending(100)` + `GroupHolders(200)` + `GroupHeldBefore`) | 963–974 ops/s (p50 967–985 µs) | **49.8k–58.6k ops/s** (p50 **16–17 µs**) | **52–60×** | N/A (read-only) |

### Key Engineering Insights from the Data

1. **The write path is no longer the bottleneck:** At **~63k full job lifecycles/sec** (~250k durable transitions/sec) and **~186k–483k events/sec** on a single shard, the pure-Go engine already outruns the 4-CPU Go router (~49k msg/s).
2. **Coalescing alone removes 63–81% of PostgreSQL WAL:** Even when PostgreSQL still serves every admin UI query via `msg_events_read` and `msg_dispatch_jobs_read`, coalescing 4 intermediate job transitions into 1 final upsert cuts PG WAL by up to **81%** and moves all PG writes off the hot delivery path (cutting delivery-path p50 latency **6–7×**, from ~2.7 ms to ~400 µs).
3. **Honest ceiling discovery — the next bottleneck is `msg_dispatch_jobs_read` B-trees:** Above ~14k–17k completed jobs/sec sustained, PostgreSQL's B-tree maintenance on `msg_dispatch_jobs_read` becomes the limiting factor. That validates our pluggable `ProjectionSink` seam: the write engine has **4× more headroom** waiting whenever a high-volume deployment plugs in a ClickHouse or Parquet/Iceberg projection sink (or bulk `COPY` staging tables).

---

## 6. Live Platform Integration (Zero-Cycle Wiring)

Wiring a new storage engine into an existing production codebase without breaking invariants or creating import cycles requires care. FlowCatalyst enforces strict static guards:
- `TestOnlyTheLifecycleWritesDispatchJobs`: no non-test file outside `dispatchjob/lifecycle.go` may touch `msg_dispatch_jobs` in SQL.
- `uowseal`: platform write operations must respect the UnitOfWork boundary.
- `idconv`: strongly typed entity IDs everywhere.

We avoided import cycles cleanly by defining minimal consumer-side interfaces (`event.WriteStore`, `dispatchjob.WriteStore`, `scheduler.DispatchStore`, `platformsink.OutboxWriter`) in the platform packages and wiring thin adapters in `internal/server/msgstore_adapters.go` **only when `FC_MSG_STORE != postgres`**.

Our end-to-end integration test (`TestMsgStoreLiveFileEndToEnd`) boots the full HTTP platform (`WirePlatform`), `Scheduler`, in-process `engine.FanOut`, `engine.Projector`, and `outboxrelay.Relay` against embedded PostgreSQL with `FC_MSG_STORE=file://<tmp>`, then proves:
- `POST /api/events` -> `file://` WAL -> `engine.FanOut` -> `file://` `DispatchStore` -> `Scheduler` -> `POST /api/dispatch/process` -> webhook HTTP delivery -> `COMPLETED` -> coalesced `pgsink` -> readable via `GET /api/events/{id}` and `GET /api/dispatch-jobs/{id}`.
- `POST /api/clients` (control-plane UoW) -> `msg_platform_event_outbox` -> `outboxrelay` -> `file://` `EventStore` -> `msg_events_read`.
- PostgreSQL write tables `msg_events` and `msg_dispatch_jobs` remain at **0 rows** throughout the entire run.

---

## 7. Slice 5: Vendor-Neutral Object-Store WAL (`wal/objstore`)

To deploy FlowCatalyst statelessly in the cloud (or on-premise against MinIO) without AWS S3 Express One Zone lock-in, Slice 5 adds `internal/msgstore/wal/objstore` behind the exact same 6-method `msgstore.WALBackend` interface.

### Conditional-PUT Protocol & Split-Brain Fencing (Zero Lock Server)

Rather than relying on AWS-only `AppendObject` or an external ZooKeeper/etcd lease service, `wal/objstore` uses only standard conditional writes supported universally across AWS S3 Express One Zone, AWS S3 Standard, MinIO, Cloudflare R2, Google Cloud Storage, and Azure Blob Storage:

1. **Epoch CAS (`manifest.json`):** On startup, a new leader atomically increments `manifest.json`'s `epoch` using `PutObject` with `If-None-Match: *` (initial creation) or `If-Match: <etag>` (epoch bump).
2. **Sequential Fence Block (`wal/blk-0000000000000000000N.wal`):** After scanning the WAL tail to learn the highest block sequence and LSN, the new leader writes a zero-frame `FCWB` fence block at `nextSeq` with **`If-None-Match: *`**.
   - If a zombie writer from an earlier epoch races to write `nextSeq`, **exactly one** succeeds. If the zombie won, the new leader replays that final committed block and writes its fence block at `nextSeq+1`.
   - Once the fence block lands, the zombie writer's next `AppendBatch` hits `412 PreconditionFailed` / `409 ConditionalRequestConflict` -> `ErrFenced` -> the engine marks `HealthDown` and fails closed.
3. **Hot/Cold Tiering Built In:** Setting `FC_MSG_STORE=s3://archive-bucket/msgstore` alongside `FC_MSG_STORE_WAL=s3://fast--use1-az4--x-s3/msgstore` automatically routes hot WAL blocks to S3 Express One Zone (single-digit ms conditional PUTs) while storing zstd snapshots on Standard S3 (~10× cheaper storage). Setting only `FC_MSG_STORE=s3://...` uses one bucket for both.
4. **Full Conformance Parity:** The exact same pure-Go `engine` passes 100% of `conformance.RunAll` on top of `wal/objstore`, with zero changes to `engine`, `pgsink`, `FanOut`, or `Scheduler`.

### Simulated Object-Store Group-Commit Profile (64 concurrent callers)

Measured via `go test -v -race ./internal/msgstore/wal/objstore -run TestObjStoreGroupCommitLatencyProfile`:

| Profile | Simulated PUT RTT | Coalesced PUTs | Avg Callers / PUT | Single-Event Throughput | p50 Latency | Projected 100-Event Batch Rate |
|---|---:|---:|---:|---:|---:|---:|
| **S3 Express One Zone** | 5 ms | 37 (for 1,280 ops) | 34.6× | **~4,540 ev/s** | **13.4 ms** | **~450,000 ev/s** |
| **S3 Standard / MinIO / R2** | 25 ms | 19 (for 640 ops) | 33.7× | **~1,160 ev/s** | **54.7 ms** | **~116,000 ev/s** |

Group commit cuts S3 PUT request volume (and therefore PUT billing) by **~97%** under 64 concurrent callers while keeping full per-request durability before acknowledging the HTTP caller.

---

## 8. Slice 6: Strictly Opt-In Scale Extensions

Every extension in Slice 6 is strictly **opt-in** — existing PostgreSQL (`FC_MSG_STORE=postgres`), SQS FIFO (`FC_DISPATCH_QUEUE_TYPE=SQS`), Postgres queue (default), and NATS queue backends remain untouched.

### 8.1 Slice 6a — Direct Router Pull (`internal/queue/msgstore`, `FC_DISPATCH_QUEUE_TYPE=MSGSTORE`)

In a co-tenanted FlowCatalyst deployment (single binary running platform + scheduler + router), routing claimed jobs from the scheduler through PostgreSQL's `queue_messages` table or AWS SQS FIFO adds an extra persistence/network hop — and inherits SQS FIFO's 20,000 in-flight message ceiling.

`internal/queue/msgstore` registers a `msgstore://` queue backend (`queue.Consumer` + `queue.Publisher`) directly in the router's queue registry:
- **Zero router core changes:** When opted in via `FC_DISPATCH_QUEUE_TYPE=MSGSTORE`, `dispatch.Settings.QueueURIFor` advertises `msgstore://local` in the standard router-config document, and `scheduler.NewMsgStoreDispatchPublisher` enqueues batches straight into the in-process FIFO broker.
- **Full FIFO & delayed-return fidelity:** Enforces strict per-`MessageGroupID` head-of-line FIFO, stable `BrokerMessageID` across visibility timeouts (preserving the router's duplicate filter), `HonoursDelayedReturn() == true` (a `Nack`/`Defer` holds successors behind the delayed head), and event-driven channel wakeups.
- **Measured throughput:** **1,592,000 msg/s** (10,000 messages published, polled, and acked across 100 FIFO groups in **6.28 ms**, zero JSON marshal/unmarshal overhead, zero SQL).

### 8.2 Slice 6b — Bulk `COPY` PostgreSQL Projection Sink (`FC_MSG_STORE_PROJECTION_MODE=copy`)

In Section 5 we saw that coalesced pipelined `pgx.Batch` upserts lifted end-to-end throughput (write engine + PostgreSQL read tables) to **13–17k jobs/s**, still well below the write engine's **64k jobs/s** ceiling because pgx was executing 1 parameterized `INSERT ... ON CONFLICT` statement per row.

Opting into `FC_MSG_STORE_PROJECTION_MODE=copy` (`pgsink.Options{UseCopy: true}`, default `false`) switches batches of `>= 16` rows to PostgreSQL's binary `COPY` protocol into session-local unlogged temp tables (`CREATE TEMP TABLE ... ON COMMIT DROP`), followed by a single set-based `INSERT ... SELECT ... ON CONFLICT` merge:

| End-to-End Job Lifecycle (2,000 jobs + PG read projection) | Throughput (Pass 1 / Pass 2) | Speedup vs. Postgres | Hot-path p50 | PG WAL Written |
|---|---:|---:|---:|---:|
| `postgres` + `stream.DispatchJobProjection` (default) | 7.3k–8.0k jobs/s | 1.0× | 2.45 ms | 8.0–11.2 MB |
| `file://` + pipelined `pgsink` (`attempts=on`) | 12.9k–13.9k jobs/s | 1.8× | 382–412 µs | 2.97 MB (-63–74%) |
| `file://` + pipelined `pgsink` (`attempts=off`) | 16.7k–17.4k jobs/s | 2.3× | 386–397 µs | 2.12 MB (-74–81%) |
| **`file://` + `pgsink COPY` (`attempts=on`, opt-in)** | **28.7k–33.0k jobs/s** | **3.9–4.1×** | **375–429 µs** | **3.02 MB (-62–73%)** |
| **`file://` + `pgsink COPY` (`attempts=off`, opt-in)** | **30.2k–37.9k jobs/s** | **4.1–4.7×** | **398–415 µs** | **2.16 MB (-73–81%)** |

Eliminating per-row SQL parse/bind overhead **more than doubled** PostgreSQL read-model ingestion — reaching **~30–38k complete job lifecycles/sec** (~950M–1.2B jobs/day on a single node!) while keeping PostgreSQL as the sole query database for the entire admin UI.

### 8.3 Slice 6c — Multi-Node Embedded Raft HA WAL (`internal/msgstore/wal/raft`, `FC_MSG_STORE=raft://...`)

For on-premise or multi-AZ Kubernetes StatefulSet deployments that want **local NVMe speed plus automatic failover** without running an external consensus cluster (etcd/ZooKeeper) or relying on cloud object storage, Slice 6c adds a pure-Go embedded Raft `WALBackend` (`CGO_ENABLED=0`, zero new third-party dependencies):

- **Opt-in URI:** `FC_MSG_STORE=raft:///var/lib/flowcatalyst/raft?id=n1&bind=10.0.0.1:7401&peers=n1=10.0.0.1:7401,n2=10.0.0.2:7401,n3=10.0.0.3:7401`.
- **Quorum-batched replication:** Each Raft log entry wraps an entire coalesced group-commit batch of `msgstore.Frame` records, persisted durably on every peer via `wal/local` (`fdatasync`/`fsync`) alongside atomic `raft_meta.json` (`currentTerm`, `votedFor`, snapshot metadata).
- **Full Raft safety (Figure 2):** Randomized leader elections, §5.4.2 new-term commit barrier, conflict-hint log backtracking, automatic `InstallSnapshot` catch-up for far-behind peers, and committed-only `Replay`. Followers reject direct writes with `ErrNotLeader`.
- **Measured 3-node loopback TCP quorum throughput:** **~37,000 single-events/sec** (640 single-events across 32 concurrent workers committed to 3-node HTTP/TCP Raft quorum in **17 ms**, coalesced into 40 quorum rounds), passing **100% of `conformance.RunAll`** alongside deterministic leader-kill failover, network-partition split-brain, and snapshot-install catch-up tests.

---

## 9. Opt-In Deployment Matrix (Existing Defaults Untouched)

Nothing changes for existing deployments unless an operator explicitly sets one of the opt-in environment variables:

| Deployment Profile | Configuration | Default? | Write Engine | Dispatch Queue | Read Model |
|---|---|---|---|---|---|
| **Standard (existing)** | _(unset)_ or `FC_MSG_STORE=postgres` | **Yes (Default)** | PostgreSQL (`pgstore`) | Postgres / SQS / NATS | PostgreSQL (`stream.*`) |
| **Single-node / On-prem fast** | `FC_MSG_STORE=file:///var/lib/fc/msgstore` | Opt-in | Pure-Go `wal/local` (`fdatasync`) | Existing Postgres / SQS / NATS (or `MSGSTORE`) | Coalesced `pgsink` |
| **Single-node max throughput** | `FC_MSG_STORE=file:///...` + `FC_MSG_STORE_PROJECTION_MODE=copy` + `FC_DISPATCH_QUEUE_TYPE=MSGSTORE` | Opt-in | Pure-Go `wal/local` (~64k jobs/s) | Direct in-process FIFO (~1.59M msg/s) | Bulk `COPY` `pgsink` (~30–38k jobs/s) |
| **Multi-AZ / On-prem HA (3-node)** | `FC_MSG_STORE=raft:///var/lib/fc/raft?id=...&peers=...` | Opt-in | Pure-Go 3-node Raft (~37k single-ev/s) | Existing SQS / NATS / Postgres | Coalesced `pgsink` (batch or `copy`) |
| **Cloud stateless (zero lock-in)** | `FC_MSG_STORE=s3://cold-bucket/fc` (+ optional `FC_MSG_STORE_WAL=s3://fast-express/fc`) | Opt-in | Conditional-PUT `wal/objstore` (S3 / S3 Express / MinIO / R2 / GCS / Azure) | Existing SQS / NATS / Postgres | Coalesced `pgsink` (batch or `copy`) |

---

## 10. Living Progress Log

This section is updated as each phase is designed, implemented, benchmarked, and committed on `feat/message-store`.

| Phase | Scope | Status | Commit(s) |
|---|---|---|---|
| **Design** | Pluggable 3-layer architecture, binary WAL codec, crash recovery, decisions D1–D5 | Done | `014ab17d` |
| **Slice 1** | `EventStore`/`DispatchStore`/`WALBackend`/`ProjectionSink` interfaces, `pgstore` fallback, conformance suite, `/health/msg-store` + fail-closed `/ready` | Done | `276fb564` |
| **Slice 2** | Pure-Go engine, `FCW1` CRC32C codec, `wal/local` (`flock`, segment rotation, zstd snapshots, torn-tail recovery), conflict-isolated group commit, simulation tests | Done | `1ebf2698` |
| **Slice 3** | Migration 193 (`msg_platform_event_outbox`, `msg_store_cursors`), coalesced `pgsink`, `outboxrelay`, `engine.Projector`, `ImportLiveFromPostgres` / `ExportLiveToPostgres` | Done | `628c5d84` |
| **Slice 4** | Platform-native `fdatasync`/`fsync`, adaptive group commit (`SyncInterval=0`), head-to-head benchmarks vs. PostgreSQL 18.3 | Done | `190f645a` |
| **Live Wiring** | Consumer seams on `event`/`dispatchjob`/`scheduler`/`platformsink`/`processmanager`, in-process `engine.FanOut` with deterministic TSIDs, `TestMsgStoreLiveFileEndToEnd` | Done | `65a07183` |
| **Article Basis** | Living engineering article & results write-up (`docs/message-store-article.md`) | Done | `478a094a` |
| **Slice 5** | `wal/objstore`: vendor-neutral conditional-PUT (`If-None-Match: *`) WAL + epoch fencing + tiered hot/cold buckets + S3/MinIO/R2 adapter + `s3://` server wiring + conformance suite | Done | `cc971c87` |
| **Slice 6a** | Opt-in direct router pull queue (`internal/queue/msgstore`, `FC_DISPATCH_QUEUE_TYPE=MSGSTORE`, ~1.59M msg/s in-process FIFO) | Done | `30181c8d` |
| **Slice 6b** | Opt-in bulk `COPY` `ProjectionSink` mode (`pgsink.UseCopy`, `FC_MSG_STORE_PROJECTION_MODE=copy`, **28.7k–37.9k jobs/s** end-to-end with PG read tables) | Done | `47686fa3` |
| **Slice 6c** | Opt-in multi-node embedded Raft HA WAL (`internal/msgstore/wal/raft`, `FC_MSG_STORE=raft://...`, ~37k single-ev/s 3-node TCP quorum, full conformance + failover + partition tests) | Done | `1e9398f4` |
| **Docs & Runbook** | Operations runbook (`docs/message-store-operations.md`), `docs/environment-variables.md`, `docs/architecture.md`, and design-doc default sync | Done | _(committed next)_ |
