# The dispatch scheduler, the message router and a Raft log in Blood (experiment)

Ports of `internal/platform/scheduler` and `internal/router` to [Blood](https://github.com/anomalyco/blood) 0.0.19,
for the PostgreSQL and SQS queues. Each runs in place of its Go counterpart, with the same environment: start the Go
server with `LOGRES_SCHEDULER_ENABLED=false` or `LOGRES_ROUTER_ENABLED=false`. Neither is deployed anywhere.

Blood's own documentation calls its TLS and cryptography early pre-alpha and unaudited, and says not to use them in
production. Calls to https targets and to AWS, and connections to the database, depend on them.

| Package | What it is |
|---|---|
| `shared/` | Database connections, requests to AWS (signed by [blood-aws](https://github.com/adonm/blood-aws)), the leader lock in Redis, settings, metrics. |
| `scheduler/` | Claims dispatch jobs and publishes them to the queue, in order. |
| `router/` | Takes messages from the queues and calls their targets, in order. |
| `raft/` | A replicated log on three or more nodes, after `internal/msgstore/wal/raft`. |

| File in `scheduler/` | What it is |
|---|---|
| `core.blood` | The ordering rules, as plain functions on one state. No I/O. |
| `engine.blood` | The poller and the lanes, on threads. |
| `store.blood`, `sql.blood` | The job table and the queue. The SQL is the Go platform's, word for word. |
| `naming.blood` | Queue names, pool codes, the message and its token. |
| `sqs.blood` | The queue in SQS. |
| `parker.blood`, `housekeeping.blood` | Parking behind a pause, stale recovery, the backlog report. |

| File in `router/` | What it is |
|---|---|
| `core.blood` | Everything it decides: pools, groups, retries, returns. Messages, answers and time go in, steps come out. No I/O. |
| `limits.blood`, `message.blood` | The breaker and the rate of a pool; the message, and what an answer means. |
| `loop.blood`, `calls.blood` | One task that owns the core and every HTTP call, and never waits for a single one. |
| `work.blood`, `sqs.blood` | The queue in PostgreSQL, on a few tasks, and in SQS. |
| `side.blood`, `configuration.blood` | Names, keys, the configuration, reports to the platform. |

| File in `raft/` | What it is |
|---|---|
| `core.blood` | The rules of Raft. Requests, answers and time go in, records and requests come out. No I/O. |
| `journal.blood` | The file of a node: numbered batches with a checksum, each flushed once. No I/O. |
| `node.blood`, `pages.blood`, `main.blood` | The node: its lock, its tasks, and what it answers. |
| `wire.blood`, `settings.blood` | The JSON, token and `LOGRES_MSG_STORE=raft://...` of the Go version. |

The scheduler and the router answer `/metrics`, under the names the Go programs use, and `/health` on `LOGRES_METRICS_PORT`.

## Work on it

```sh
cd blood
blood test && blood check && blood lint
blood build logres.scheduler.main --release -o build/scheduler
blood build logres.router.main --release -o build/router
blood build logres.raft.main --release -o build/raft
```

`scheduler/core_tests.blood` runs the ordering rules through 3,000 random interleavings of claims, lanes and failures.
`router/core_tests.blood` runs 600 random queues, half of them like PostgreSQL's and half like SQS, through lost
answers, failing targets and outages, in pretended time: every message must be dealt with, in the order of its group.

`raft/core_tests.blood` runs clusters of three and five in pretended time while messages are lost, late and repeated, the
network splits, and power fails in the middle of a write. No confirmed entry may be lost, and no two nodes may agree on
different ones. For a longer run: `blood test raft --release -k 'told is kept' --seeds 0:200`.

`compare/raft/kill.py` does it with real processes: it kills and freezes nodes while clients write, and then compares
every log. `compare/raft/gonode` is the Go version behind the same client API, for clusters of both:

```sh
go build -o /tmp/gonode ./blood/compare/raft/gonode
python3 blood/compare/raft/kill.py blood/build/raft /tmp/gonode blood/build/raft
```

`compare/` runs the Go and the Blood scheduler on two copies of one database, and compares every message, the order in
every group and every job row. `compare/router/` does so with the routers, against a target that fails now and then.
Both drop and make databases (`cmp_*`) on the server they are given:

```sh
go run ./blood/compare -url postgres://postgres:pw@127.0.0.1:5432/postgres -blood blood/build/scheduler
go build -o /tmp/logres-server ./cmd/logres-server
go run ./blood/compare/router -url postgres://postgres:pw@127.0.0.1:5432/postgres -go /tmp/logres-server -blood blood/build/router
```

Add `-sqs http://127.0.0.1:9324` to the first to publish to an SQS stand-in, such as ElasticMQ, and compare what is on
its queues.

`docker build -f blood/Dockerfile --target router -t logres-router-blood blood` makes a Linux image; the other target
is `scheduler`.

## Different from the Go scheduler

- One lock covers the ordering state, so taking a generation and reading what is in flight is one step.
- It does not claim until the queue names have loaded once. The Go one would use the platform's default names.
- It also logs its counters every 30 seconds.
- `LOGRES_SCHEDULER_STALE_SCAN_SECONDS` sets how often stale jobs are looked for.
- On SQS, a job that has no queue also stops the later jobs of its group in the same batch.

## Different from the Go router

- Targets are called over HTTP/1.1. The Go router uses HTTP/2 where it can, and nothing else for plain `http://`.
- A pool's capacity counts every message in hand. The Go one leaves out the first message of each group, so many small
  groups can fill a pool without limit.
- When messages of a group go back to a PostgreSQL queue, what else arrives for the group goes back too, until the queue
  has them and every poll from before is in. In the Go router a later message can overtake them there.
- After a poll of a PostgreSQL queue whose answer was lost, its messages are made visible again at once.
- Without `LOGRES_CONFIG_URL` it polls nothing. A new configuration is found by asking, not by a nudge.
- `LOGRES_ROUTER_DB_WORKERS` (8) sets how many tasks, each with a connection, serve the PostgreSQL queues.

## The Raft log

A node takes `LOGRES_MSG_STORE` as the Go server does, and serves clients on `LOGRES_RAFT_API_PORT` (7400):
`POST /log` keeps the body and answers once a majority has it, `GET /log?after=LSN` gives what is agreed, and
`GET /status` tells who leads. 421 names the leader. 504 means that the outcome is not known: look before sending again.

Different from the Go version:

- What clients send at the same time is flushed once, and so is what a follower gets in one request. Go flushes every entry.
- A follower agrees only as far as the request it got reached. In the Go version it can take over entries of a failed leader.
- A leader that reaches no majority stops leading, instead of keeping clients waiting.
- A node that cannot write ends. A file that is damaged before its end is refused.

Not there: snapshots, so the log only grows, is read whole at the start and is kept in memory; changing the members of a
running cluster; TLS between the members; the message store that uses the log in the Go server.

## Not there

- AWS keys come from the environment or from an ECS task role. Profiles, instance roles and web identity are not read.
- SQS was tested with ElasticMQ, and with Moto, which checks the signatures, but not with AWS. The signatures are the same
  as the AWS SDK for Go makes. `blood-aws` is young, and so is the cryptography of Blood that it uses.
- The in-process queue (`MSGSTORE`), and NATS.
- The router's `/monitoring` pages and API, its warnings by webhook, and its registration with a load balancer.
- A failed bounds or overflow check ends the whole process, by the language's design. A crash loses no job, but
  something must start the process again.
- The network parts need TLS 1.3 and IPv4.
