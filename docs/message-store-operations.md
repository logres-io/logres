# Message Store Operations Guide

Operator runbook for deploying, tuning, monitoring, cutting over, and troubleshooting FlowCatalyst's **opt-in** pluggable message store (`internal/msgstore`) and direct router queue (`internal/queue/msgstore`).

- **Architecture & invariants:** [`message-store-design.md`](./message-store-design.md)
- **Engineering deep dive & benchmarks:** [`message-store-article.md`](./message-store-article.md) · [`message-store-bench.md`](./message-store-bench.md)
- **Complete variable reference:** [`environment-variables.md`](./environment-variables.md)

> **Opt-in guarantee:** Leaving `FC_MSG_STORE` unset (or set to `postgres`) and leaving `FC_DISPATCH_QUEUE_TYPE` unset (or `SQS`) keeps 100% of existing PostgreSQL write tables, stream projectors, and Postgres/SQS/NATS queues untouched.

---

## 1. Runtime Architecture Overview

When `FC_MSG_STORE` is set to a non-PostgreSQL backend (`file://`, `s3://`, or `raft://`):

```mermaid
flowchart LR
    API["Platform API\n(/api/events, /api/dispatch/*)"] --> ENG["Pure-Go Engine\n(Single-Writer Group Commit)"]
    SCHED["Dispatch Scheduler"] --> ENG
    UOW["Control-Plane UoW\n(platformsink)"] --> OUTBOX["msg_platform_event_outbox\n(PG Tx)"]
    OUTBOX --> RELAY["outboxrelay.Relay"] --> ENG

    ENG --> WAL["WALBackend\n(file:// | s3:// | raft://)"]
    ENG --> FO["In-Process engine.FanOut\n(msg_store_cursors: fanout)"] --> ENG
    ENG --> PROJ["Coalescing engine.Projector"] --> PGSINK["pgsink\n(batch or COPY mode)"]
    PGSINK --> PGREAD["PostgreSQL Read Model\n(msg_events_read,\nmsg_dispatch_jobs_read,\nmsg_dispatch_job_attempts,\naud_logs, msg_store_cursors)"]
```

What changes automatically at boot when `FC_MSG_STORE != postgres`:
1. **Write path:** `event.Repository`, `dispatchjob.Repository`, `scheduler.Scheduler`, `dispatchjob.RunReaper`, and `processmanager.PlatformDispatchSink` route write-side operations to the engine. PostgreSQL `msg_events` and `msg_dispatch_jobs` receive **zero writes**.
2. **Control-plane UoW events:** `platformsink.Sink` writes domain events into `msg_platform_event_outbox` inside the PostgreSQL UnitOfWork transaction; `outboxrelay.Relay` drains them into `EventStore.Ingest` and deletes them.
3. **Stream processor:** `engine.Projector` (coalesced bulk upserts into `msg_*_read`) and `engine.FanOut` (direct from committed WAL event batches, using deterministic 13-char TSIDs) take over from the Postgres-polling `stream.EventProjection`, `stream.DispatchJobProjection`, and `stream.FanOut` loops. `PartitionManager`, `ReplayWorker`, `UsageCloser`, and `MailSender` continue running normally.
4. **Fail-closed safety:** If the WAL encounters a fatal error or fencing conflict, `/health/msg-store` and `/ready` immediately return `503 Service Unavailable`. Writes **never** silently fall back to PostgreSQL at runtime.

---

## 2. Opt-In Deployment Profiles

### Profile A — Default PostgreSQL (no changes)

No environment changes required:
```bash
# Default (may be omitted)
FC_MSG_STORE=postgres
```
Existing PostgreSQL write tables, `stream.*` projectors, and Postgres/SQS/NATS dispatch queues run identically to prior releases.

---

### Profile B — Single-Node / On-Premise Local Disk (`file://`)

Best for single-node VMs, Docker Compose, bare-metal on-premise installs, and local high-throughput servers. Requires a persistent local SSD/NVMe volume with `flock` support (**do not put `file://` WAL directories on NFS/SMB**).

```bash
# Durable pure-Go WAL + zstd snapshots on local NVMe (uses fdatasync on Linux)
FC_MSG_STORE=file:///var/lib/flowcatalyst/msgstore

# Optional: offload large payloads (> 5 KiB) to local payload segments
FC_PAYLOAD_TABLE_WRITES=true
FC_PAYLOAD_STORE=file:///var/lib/flowcatalyst/payloads

# Optional (Slice 6b): enable binary COPY projection sink (~30-38k jobs/s end-to-end)
FC_MSG_STORE_PROJECTION_MODE=copy

# Optional (Slice 6a): ONLY for co-tenanted platform+scheduler+router in ONE process
# Eliminates Postgres queue_messages / SQS hop entirely (~1.59M msg/s in-process FIFO)
FC_DISPATCH_QUEUE_TYPE=MSGSTORE
```

**Operational requirements for `file://`:**
- Only **one** `fc-server` process may open a given `file://` directory at a time (`flock` enforces exclusivity and refuses a second writer at startup).
- Mount the directory on local SSD/NVMe (ext4, XFS, or APFS).
- Keep `FC_MSG_STORE_PROJECTION_FLUSH_MS=200` (default) for steady coalescing, or lower to `50` if UI freshness matters more than PostgreSQL write amplification.

---

### Profile C — Cloud Stateless / Object Storage (`s3://`)

Best for stateless ECS/EKS/Kubernetes pods with zero attached persistent disks and zero cloud vendor lock-in. Uses standard conditional PUTs (`If-None-Match: *` and `If-Match: <etag>`), supported across AWS S3 Express One Zone, AWS S3 Standard, MinIO, Cloudflare R2, Google Cloud Storage (S3-compat), and Azure Blob Storage.

#### Standard S3 (single bucket)
```bash
FC_MSG_STORE=s3://my-flowcatalyst-bucket/prod/msgstore
FC_MSG_STORE_SYNC_INTERVAL_MS=25
FC_MSG_STORE_PROJECTION_MODE=copy
# Existing queue choice stays untouched (e.g. SQS FIFO in production):
FC_DISPATCH_QUEUE_TYPE=SQS
```

#### Two-tier AWS S3 Express One Zone (hot WAL) + S3 Standard (cold snapshots)
```bash
# Cold tier: Standard multi-AZ S3 for snapshots
FC_MSG_STORE=s3://my-flowcatalyst-archive/prod/msgstore
# Hot tier: S3 Express One Zone directory bucket for single-digit ms conditional-PUT WAL blocks
FC_MSG_STORE_WAL=s3://my-fc-wal--use1-az4--x-s3/prod/wal
# Lower sync window to take advantage of ~5 ms Express PUT latency
FC_MSG_STORE_SYNC_INTERVAL_MS=5
FC_MSG_STORE_PROJECTION_MODE=copy
```

#### On-premise MinIO or Cloudflare R2
```bash
FC_MSG_STORE=s3://flowcatalyst-msgstore/prod
AWS_ENDPOINT_URL_S3=https://minio.internal:9000
AWS_REGION=us-east-1
AWS_ACCESS_KEY_ID=...
AWS_SECRET_ACCESS_KEY=...
```
When `AWS_ENDPOINT_URL_S3` or `AWS_ENDPOINT_URL` is set, `wal/objstore` automatically enables path-style S3 addressing.

#### Minimum IAM Policy (AWS S3 / S3 Express)
The task/pod role requires these permissions on the configured bucket(s) and prefix:
- `s3:GetObject`
- `s3:PutObject` (with conditional headers `If-None-Match` and `If-Match`)
- `s3:DeleteObject` (for `PruneBefore` cleanup of compacted WAL blocks & old snapshots)
- `s3:ListBucket` (scoped to the prefix)

> **Single-writer fencing:** `wal/objstore` enforces single-writer exclusivity via `manifest.json` epoch CAS + sequential zero-frame fence blocks. If a rolling deploy starts a new pod before the old pod exits, the new pod fences the old pod cleanly (`ErrFenced`); the old pod marks `/health/msg-store` and `/ready` `503` and stops accepting writes.

---

### Profile D — 3-Node Multi-AZ / On-Premise HA (`raft://`)

Best for multi-AZ Kubernetes StatefulSets or 3-VM on-premise clusters that want local NVMe throughput (~37k single-events/s on loopback quorum) plus automatic leader failover with zero external etcd/ZooKeeper dependency.

```bash
# Node 1
FC_MSG_STORE="raft:///var/lib/flowcatalyst/raft?id=n1&bind=10.0.1.11:7401&peers=n1=10.0.1.11:7401,n2=10.0.2.12:7401,n3=10.0.3.13:7401"

# Node 2
FC_MSG_STORE="raft:///var/lib/flowcatalyst/raft?id=n2&bind=10.0.2.12:7401&peers=n1=10.0.1.11:7401,n2=10.0.2.12:7401,n3=10.0.3.13:7401"

# Node 3
FC_MSG_STORE="raft:///var/lib/flowcatalyst/raft?id=n3&bind=10.0.3.13:7401&peers=n1=10.0.1.11:7401,n2=10.0.2.12:7401,n3=10.0.3.13:7401"
```

**Operational requirements for `raft://`:**
- Run an **odd number of voting nodes** (3 nodes tolerate 1 failure; 5 nodes tolerate 2 failures).
- Allow TCP traffic on the configured Raft bind port (e.g. `7401`) exclusively between cluster peers (private VPC/subnet or mTLS service mesh — Raft RPCs are unauthenticated internal cluster traffic).
- Each node stores its own `raft_meta.json`, `wal-*.log` segments, and snapshots under its local persistent volume (`Dir`).
- Direct writes must be routed to the active Raft leader; follower nodes return `ErrNotLeader`.

---

## 3. Cutover & Rollback Procedures

### Enabling a Custom Message Store (PostgreSQL → `file://` / `s3://` / `raft://`)
1. **Apply database migrations first** (migration `193_msgstore_support.sql` creates `msg_platform_event_outbox` and `msg_store_cursors`). This is safe to run while still on `FC_MSG_STORE=postgres`.
2. **Drain or pause ingress** briefly for a clean cutover window (or import live jobs using `msgstore.ImportLiveFromPostgres`, which copies all `PENDING`, `QUEUED`, `PROCESSING`, and holding `FAILED` `BLOCK_ON_ERROR` jobs — preserving group holds intact).
3. **Set `FC_MSG_STORE`** (and optional `FC_MSG_STORE_PROJECTION_MODE=copy` / `FC_DISPATCH_QUEUE_TYPE=MSGSTORE`) and start `fc-server`.
4. **Verify health:** Confirm `GET /health/msg-store` returns `200 OK` with `"status": "up"` and advancing `lsn` and `projectedLsn`.
5. Historical events and settled jobs written prior to cutover remain readable in `msg_events_read`, `msg_dispatch_jobs_read`, and `msg_dispatch_job_attempts`.

### Rolling Back to PostgreSQL (`file://` / `s3://` / `raft://` → `postgres`)
1. **Pause ingress** and let `engine.Projector` finish flushing (`projectedLsn == lsn` on `GET /health/msg-store`).
2. **Export any remaining live/holding jobs** back to PostgreSQL via `msgstore.ExportLiveToPostgres` (idempotent on `(id, created_at)`).
3. **Set `FC_MSG_STORE=postgres`** (or unset it) and revert `FC_DISPATCH_QUEUE_TYPE` if you opted into `MSGSTORE`.
4. **Restart `fc-server`.** The legacy PostgreSQL write path and `stream.*` projectors resume seamlessly.

---

## 4. Health Checks & Monitoring

### Health Endpoints

| Endpoint | Listener | Behaviour |
|---|---|---|
| `GET /health/msg-store` | API port (`FC_API_PORT`, default `8080`) | Returns `200 OK` when `status` is `"up"` or `"degraded"`; returns **`503 Service Unavailable`** when `status` is `"down"`. |
| `GET /ready` | Metrics port (`FC_METRICS_PORT`, default `9090`) | Includes `msg_store` health; returns **`503`** whenever `msg_store` reports `"down"` (fail-closed). |

Example `GET /health/msg-store` response:
```json
{
  "status": "up",
  "kind": "file",
  "lsn": 482190,
  "projectedLsn": 482190,
  "liveJobs": 1420,
  "heldGroups": 3
}
```

### Prometheus Metrics (`GET /metrics` on `FC_METRICS_PORT`)

| Metric | Type | Description | Recommended Alert |
|---|---|---|---|
| `fc_msgstore_wal_append_seconds` | Histogram | Durable WAL `AppendBatch` commit duration | `p99 > 50ms` (`file://`) or `p99 > 250ms` (`s3://`) for 5m |
| `fc_msgstore_wal_batch_size` | Histogram | Frames coalesced per group-commit batch | Informational (tracks batching efficiency) |
| `fc_msgstore_wal_bytes_total` | Counter | Total framed WAL bytes written | Rate drop to 0 while ingest traffic active |
| `fc_msgstore_live_jobs{status}` | Gauge | Live + holding dispatch jobs in RAM by status | Sum > 80% of `FC_MSG_STORE_MAX_LIVE_JOBS` |
| `fc_msgstore_held_groups` | Gauge | Message groups held by `FAILED` or backed-off `BLOCK_ON_ERROR` jobs | Sustained growth indicates blocked downstream subscribers |
| `fc_msgstore_dedup_entries` | Gauge | Event deduplication keys held in rolling window | Informational (tracks RAM usage) |
| `fc_msgstore_snapshot_seconds` | Histogram | Duration of atomic zstd checkpoint writes | `p99 > 10s` |
| `fc_msgstore_snapshot_bytes` | Gauge | Latest durable snapshot size in bytes | Rapid unbounded growth |

---

## 5. Troubleshooting Runbook

### `503` on `/health/msg-store` with `objstore: writer fenced by newer epoch` (`ErrFenced`)
- **Cause:** Another process opened the same `s3://` bucket/prefix and advanced `manifest.json`'s epoch (typically an overlapping rolling deployment or duplicate replica).
- **Action:** This is the expected split-brain safeguard. Terminate the fenced pod; ensure only one active writer owns a given `s3://` prefix (or use `StandbyEnabled` / Deployment `Recreate` / single-replica StatefulSet). No data is lost.

### Startup fails with `msgstore: corrupt WAL` (`ErrCorruptWAL`)
- **Cause:** A CRC32C checksum mismatch or truncated header was detected in a closed (non-tail) WAL segment (`file://`), an object-store WAL block (`s3://`), or a persisted Raft log entry (`raft://`). Note: an incomplete frame at the very tail of the *final* `file://` segment after a power cut is truncated automatically and does not trigger this error.
- **Action:** Do **not** delete individual segments blindly. Inspect storage health (disk SMART/dmesg or bucket integrity). On `raft://`, wipe the corrupted follower's directory and restart it so the leader re-seeds it via `InstallSnapshot`. On single-node `file://`, restore the directory from the most recent filesystem snapshot/backup.

### Writes fail with `raft wal: node is not leader` (`ErrNotLeader`)
- **Cause:** Requests reached a Raft follower or a leader lost quorum during a network partition.
- **Action:** Check peer connectivity on the Raft TCP port across all nodes and verify at least `N/2 + 1` nodes are healthy. Route write traffic to the elected leader.

### Projection Lag (`lsn - projectedLsn` growing steadily)
- **Cause:** Sustained job completion rate exceeds PostgreSQL read-table ingestion speed in default pipelined batch mode (~13–17k jobs/s).
- **Action (in order of lowest impact):**
  1. Enable **`FC_MSG_STORE_PROJECTION_MODE=copy`** (doubles PostgreSQL projection throughput to ~29–38k jobs/s with identical schema and read queries).
  2. Raise `FC_MSG_STORE_PROJECTION_FLUSH_MS` (e.g. `500`) to increase coalescing ratio.
  3. At extreme volume (> 30k jobs/s), set `FC_MSG_STORE_RECORD_SUCCESS_ATTEMPTS=false` (retains all failed attempts while skipping success attempt rows, cutting PG WAL an additional ~30%).

### Memory Backpressure (`FC_MSG_STORE_MAX_LIVE_JOBS` reached)
- **Cause:** Live (`PENDING` / `QUEUED` / `PROCESSING`) + holding (`FAILED` `BLOCK_ON_ERROR`) jobs in RAM exceeded `FC_MSG_STORE_MAX_LIVE_JOBS` (default `2,000,000`).
- **Action:** Check `fc_msgstore_live_jobs{status}` and `fc_msgstore_held_groups`. Resolve or cancel stalled `BLOCK_ON_ERROR` groups, scale subscriber consumers, or raise `FC_MSG_STORE_MAX_LIVE_JOBS` if the host has sufficient RAM (~1–1.5 KB per live job without payload).

### Backup & Recovery
- **`file://`:** Snapshot the local directory (`wal-*.log` + `snap-*.zst`) using filesystem/EBS snapshots. Because checkpoints are atomic (`tmp` + `fsync` + `rename`) and WAL frames are CRC32C-framed, point-in-time volume snapshots recover cleanly.
- **`s3://`:** Enable bucket versioning on the cold snapshot bucket (`FC_MSG_STORE`). `PruneBefore` only deletes WAL blocks and snapshots strictly below the latest checkpoint LSN.
- **`raft://`:** Back up snapshots from any healthy node (or rely on 3-node multi-AZ replication for single-node failure recovery).
