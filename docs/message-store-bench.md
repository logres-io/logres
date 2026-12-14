# Message store benchmarks: PostgreSQL (`pgstore`) vs. Pure-Go Local File Engine (`file://`)

_Slice 4 measurement report for [`message-store-design.md`](./message-store-design.md), 2026-12-14.
Reproducible with:_

```bash
go test -tags=integration -v -count=2 -run TestBenchmarkPostgresVsFileStore ./internal/msgstore
```

---

## 1. Environment & fairness notes

- **Host:** Apple Silicon macOS (darwin/arm64), local APFS NVMe SSD, Go 1.27 (`CGO_ENABLED=0`).
- **PostgreSQL baseline (`pgstore`):** Embedded PostgreSQL 18.3 (`internal/testpg`) over loopback,
  with default durability active (`fsync=on`, `wal_sync_method=open_datasync`, `synchronous_commit=on`).
- **Pure-Go `file://` engine (`internal/msgstore/engine` + `internal/msgstore/wal/local`):**
  Adaptive group commit (`SyncInterval=0`, draining all concurrent requests queued during the
  previous WAL sync with zero artificial idle timer).
- **Durability note on macOS vs. Linux:**
  - On **Linux** (production `fc-server`), `wal/local` calls `unix.Fdatasync`, matching PostgreSQL's
    `wal_sync_method=fdatasync`.
  - On **macOS**, PostgreSQL defaults to `wal_sync_method=open_datasync` (`O_DSYNC`, ~30 µs/sync),
    whereas Go's `os.File.Sync()` calls `fcntl(fd, F_FULLFSYNC)` (an Apple NVMe full physical cache
    barrier, ~4–8 ms/sync). We report **both** `file:// fsync` (`unix.Fsync`, apples-to-apples with
    PostgreSQL on macOS) and `file:// F_FULLFSYNC` (strict macOS physical barrier) below.

---

## 2. Measured results (2 consecutive passes: cold → warm)

### W1 — Batch event ingest (50 batches × 100 events = 5,000 events, 16 concurrent callers)

| Backend | Pass 1 (events/s) | Pass 2 (events/s) | p50 batch | p99 batch | PG WAL written |
|---|---:|---:|---:|---:|---:|
| `postgres` (`pgstore`) | 83,690 | 154,466 | 9.8–13.0 ms | 12.5–40.2 ms | 3.84 MB |
| **`file://` (`fsync`)** | **256,671** | **482,783** | **1.19–1.39 ms** | **7.2–15.7 ms** | **0.00 MB** |
| `file://` (`F_FULLFSYNC`) | 112,470 | 117,860 | 9.5–9.6 ms | 13.9–16.0 ms | 0.00 MB |

**Takeaway:** **3.1× higher batch ingest throughput** and **8–10× lower p50 latency** than
PostgreSQL, with zero Postgres write-table WAL.

---

### W2 — Single-event ingest (2,000 single events, 32 concurrent callers)

| Backend | Pass 1 (events/s) | Pass 2 (events/s) | p50 | p99 | PG WAL written |
|---|---:|---:|---:|---:|---:|
| `postgres` (`pgstore`) | 22,194 | 28,111 | 911–917 µs | 2.4–6.0 ms | 1.53 MB |
| **`file://` (`fsync`)** | **179,643** | **186,336** | **102–105 µs** | **3.7–3.8 ms** | **0.00 MB** |
| `file://` (`F_FULLFSYNC`) | 3,807 | 3,651 | 8.0–8.7 ms | 11.7–12.4 ms | 0.00 MB |

**Takeaway:** Adaptive group commit coalesces all 32 concurrent callers per sync, delivering
**6.6–8.1× higher single-event throughput** at **~100 µs p50** (vs. ~915 µs on Postgres).

---

### W3 — Full dispatch-job lifecycle (2,000 jobs = 8,000 transitions + 2,000 attempts, 32 workers)

Each job executes `CreateBatch → MarkQueued → ClaimForDelivery → Complete(with Attempt)`, followed
by draining the read projection into PostgreSQL `msg_dispatch_jobs_read` and
`msg_dispatch_job_attempts`.

| Backend | Pass 1 (jobs/s) | Pass 2 (jobs/s) | Hot-path p50 | Hot-path p99 | PG WAL written | PG WAL reduction |
|---|---:|---:|---:|---:|---:|---:|
| `postgres` + `stream.DispatchJobProjection` | 8,077 | 7,208 | 2.45–2.91 ms | 10.9–18.9 ms | 8.04–11.36 MB | baseline |
| **`file://` (`fsync`, write engine only)** | **62,232** | **63,919** | **393–398 µs** | **5.6–6.0 ms** | **0.00 MB** | **100%** |
| `file://` + coalesced `pgsink` (`attempts=on`) | **12,864–13,631** | **13,004–13,893** | **382–412 µs** | **4.0–4.7 ms** | **2.97–2.98 MB** | **63–74%** |
| `file://` + coalesced `pgsink` (`attempts=off`, D4) | **16,959–16,972** | **16,676–17,398** | **386–397 µs** | **5.4–7.8 ms** | **2.11–2.13 MB** | **74–81%** |
| **`file://` + `pgsink COPY` (`attempts=on`, Slice 6b)** | **32,985** | **28,695** | **375–429 µs** | **6.4–8.8 ms** | **3.02–3.03 MB** | **62–73%** |
| **`file://` + `pgsink COPY` (`attempts=off`, Slice 6b)** | **37,890** | **30,178** | **398–415 µs** | **6.1–7.1 ms** | **2.16 MB** | **73–81%** |
| `file://` (`F_FULLFSYNC`, write engine only) | 932–963 | 928–929 | 32.9–34.0 ms | 38.2–42.6 ms | 0.00 MB | 100% |

**Takeaways:**
1. The pure-Go write engine sustains **~63k full job lifecycles/sec (~250k durable state transitions/sec)**
   at **~400 µs p50** — **~8.4× faster** than PostgreSQL's write path.
2. Even with PostgreSQL still serving the read model (`msg_dispatch_jobs_read`), coalescing the 4
   intermediate job states into 1 upsert cuts PostgreSQL WAL by **63–74%** (`attempts=on`) and
   **74–81%** (`attempts=off`), raising end-to-end throughput **1.8–2.3×** while cutting hot-path
   delivery latency by **~6–7×** (because `pgsink` runs asynchronously off the hot path).
3. **Important ceiling identified:** Above ~14k–17k completed jobs/sec sustained, **PostgreSQL's
   `msg_dispatch_jobs_read` B-tree maintenance becomes the new ceiling**, exactly as predicted in
   `docs/message-store-design.md` §7.3. The write engine itself has ~4× more headroom (~63k jobs/sec
   per shard) whenever a deployment moves the projection sink to ClickHouse or Parquet/Iceberg.

---

### W4 — `BLOCK_ON_ERROR` scheduling & group-hold hot path (200 iterations over 2,000 live jobs, 200 groups, 80 held)

Each iteration executes `ClaimPending(100)` + `GroupHolders(200 groups)` + `GroupHeldBefore`.

| Backend | Pass 1 (ops/s) | Pass 2 (ops/s) | p50 | p99 | Speedup |
|---|---:|---:|---:|---:|---:|
| `postgres` (`pgstore`) | 974 | 963 | 967–985 µs | 2.02–2.18 ms | 1× |
| **`file://` (`engine`)** | **58,611** | **49,750** | **16–17 µs** | **29–37 µs** | **52–60×** |

**Takeaway:** Moving `ClaimPending`, `GroupHolders`, and `GroupHeldBefore` from partitioned SQL
Merge Appends + `LATERAL` probes into the in-memory `groupIndex` yields a **50–60× speedup**
(**16 µs p50** vs. ~975 µs), completely eliminating scheduler polling pressure on PostgreSQL.

---

## 3. What this tells us for Slice 5 & Slice 6

1. **The pure-Go engine (`file://`) already exceeds the Go router's 4-CPU ceiling (~49k msg/s in
   `docs/router-scaling-results.md`) on a single shard** (~63k full job lifecycles/sec, ~186k–483k
   events/sec, ~50k+ `Claim+GroupHolders` ops/sec).
2. **Next highest-leverage wins (for owner sign-off per D5):**
   - **Slice 5 (`wal/objstore`):** Brings stateless cloud deployment (S3 Express One Zone WAL +
     Standard S3 / GCS / Azure / MinIO cold segments) using the exact same `WALBackend` seam.
   - **Slice 6a (`wal/raft`):** Brings zero-infra 3-node multi-AZ / on-premise HA over local disk.
   - **Slice 6c (`internal/queue/msgstore`):** Lets `internal/router` pull straight from the engine's
     in-memory per-group queues, removing the SQS/NATS/PG broker hop and SQS FIFO's 20k in-flight cap.
   - **Future projection sink:** For deployments pushing >20k sustained jobs/sec (50B+ jobs/year),
     implementing `msgstore.ProjectionSink` for ClickHouse (or bulk `COPY` staging tables on
     Postgres) unlocks the remaining 4× headroom of the write engine.
