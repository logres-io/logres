# The dispatch scheduler and the message router in Blood (experiment)

Ports of `internal/platform/scheduler` and `internal/router` to [Blood](https://github.com/anomalyco/blood) 0.0.19,
for the PostgreSQL and SQS queues. Each runs in place of its Go counterpart, with the same environment: start the Go
server with `LOGRES_SCHEDULER_ENABLED=false` or `LOGRES_ROUTER_ENABLED=false`. Neither is deployed anywhere.

Blood's own documentation calls its TLS and cryptography early pre-alpha and unaudited, and says not to use them in
production. Calls to https targets and to AWS, and connections to the database, depend on them.

| Package | What it is |
|---|---|
| `shared/` | Database connections, signed requests to AWS, the leader lock in Redis, settings, metrics. |
| `scheduler/` | Claims dispatch jobs and publishes them to the queue, in order. |
| `router/` | Takes messages from the queues and calls their targets, in order. |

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

Both answer `/metrics`, under the names the Go programs use, and `/health` on `LOGRES_METRICS_PORT`.

## Work on it

```sh
cd blood
blood test && blood check && blood lint
blood build logres.scheduler.main --release -o build/scheduler
blood build logres.router.main --release -o build/router
```

`scheduler/core_tests.blood` runs the ordering rules through 3,000 random interleavings of claims, lanes and failures.
`router/core_tests.blood` runs 600 random queues, half of them like PostgreSQL's and half like SQS, through lost
answers, failing targets and outages, in pretended time: every message must be dealt with, in the order of its group.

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

## Not there

- AWS keys come from the environment or from an ECS task role. Profiles, instance roles and web identity are not read.
- SQS was tested with ElasticMQ, not with AWS. The signatures are the same as the AWS SDK for Go makes.
- The in-process queue (`MSGSTORE`), and NATS.
- The router's `/monitoring` pages and API, its warnings by webhook, and its registration with a load balancer.
- A failed bounds or overflow check ends the whole process, by the language's design. A crash loses no job, but
  something must start the process again.
- The network parts need TLS 1.3 and IPv4.
