# Parts of the platform in Blood (experiment)

**The Go platform is what runs and what is released.** This folder is a port that is only being worked on: programs in
[Blood](https://github.com/anomalyco/blood) (0.0.25) that do what a part of the Go platform does. Nothing here is
released or deployed, and nothing in Go depends on it. Each program can run in place of its Go counterpart, with the
same environment, which is how the two are compared: start the Go server with `LOGRES_SCHEDULER_ENABLED=false` or
`LOGRES_ROUTER_ENABLED=false`. The stream processor is the exception: it does only a part
of the Go one's work (below).

When you change the Go code of a ported part, you need not change the port. The `blood` workflow then shows whether the
two still do the same; it is not part of the platform's own CI.

Blood's own documentation calls its TLS and cryptography early pre-alpha and unaudited, and says not to use them in
production. Calls to https targets and to AWS, and connections to the database, depend on them.

| Package | What it is |
|---|---|
| `shared/` | Database connections, HTTP calls that one task makes without waiting, requests to AWS (signed by [blood-aws](https://github.com/adonm/blood-aws)), the leader lock in Redis, settings, metrics. |
| `scheduler/` | Claims dispatch jobs and publishes them to the queue, in order. |
| `router/` | Takes messages from the queues and calls their targets, in order. |
| `outbox/` | Takes what applications wrote to `outbox_messages` and sends it to the platform, in order. |
| `stream/` | Turns events into dispatch jobs, keeps the tables that the lists of events and jobs read, and makes and drops the monthly partitions. |
| `ingest/` | Takes events in over HTTP (`POST /api/events` and `/api/events/batch`) and stores each once. |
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
| `loop.blood` | One task that owns the core: it decides, and never waits for a single call. |
| `callers.blood`, `calls.blood` | The HTTP calls: with more than one processor on a task for each, with its own connections, else in the loop. The calls themselves are in `shared/calls.blood`. |
| `work.blood`, `sqs.blood` | The queue in PostgreSQL, on a few tasks, and in SQS. |
| `side.blood`, `configuration.blood` | Names, keys, the configuration, reports to the platform. |

| File in `outbox/` | What it is |
|---|---|
| `core.blood` | Everything it decides: what goes together in a request, holds, blocks, what is put back. No I/O. |
| `payload.blood`, `answers.blood` | A row as the platform takes it; what an answer means. |
| `loop.blood` | One task that owns the core and every request. |
| `store.blood` | The table, on a few tasks. The SQL is the Go poller's. |
| `election.blood` | One poller for each outbox, by a lock in its database; the wake-up when something is to be pushed. |

| File in `stream/` | What it is |
|---|---|
| `matching.blood` | Which subscription receives which event; group names and job ids. No I/O. |
| `work.blood`, `sql.blood` | The fan-out and the two lists, each turn one transaction. |
| `replay_plan.blood` | What a replay reads, when it starts, and how long it waits after a failure. No I/O. |
| `replay.blood`, `replay_sql.blood` | The replays that operators request, each step one transaction. |
| `partition_plan.blood` | Which monthly partitions a table has, and when one is past its time. No I/O. |
| `partitions.blood` | The pass that makes and drops them. |
| `loops.blood` | A loop for each kind, on the leader; metrics and health. |

| File in `ingest/` | What it is |
|---|---|
| `document.blood`, `request.blood` | Reads a request, and finds everything that is wrong with it. No I/O. |
| `token.blood` | Who sends it: the platform's token, and what it lets its holder do. No I/O. |
| `keys.blood` | The signing keys and the partitions, read again in the background. |
| `intake.blood`, `pages.blood` | From a request to events, and to the answer; the routes. |
| `store.blood` | Stores events in one round trip, and tells one that was sent again from a new one. |

| File in `raft/` | What it is |
|---|---|
| `core.blood` | The rules of Raft. Requests, answers and time go in, records and requests come out. No I/O. |
| `journal.blood` | The file of a node: numbered batches with a checksum, each flushed once. No I/O. |
| `node.blood`, `pages.blood`, `main.blood` | The node: its lock, its tasks, and what it answers. |
| `wire.blood`, `settings.blood` | The JSON, token and `LOGRES_MSG_STORE=raft://...` of the Go version. |

The scheduler, the router, the outbox poller, the stream processor and the ingest server answer `/metrics` and `/health` on
`LOGRES_METRICS_PORT`; the first two under the names the Go programs use.

## Work on it

```sh
cd blood
blood test && blood check && blood lint
blood build logres.scheduler.main --release -o build/scheduler
blood build logres.router.main --release -o build/router
blood build logres.outbox.main --release -o build/outbox
blood build logres.stream.main --release -o build/stream
blood build logres.ingest.main --release -o build/ingest
blood build logres.raft.main --release -o build/raft
```

`scheduler/core_tests.blood` runs the ordering rules through 3,000 random interleavings of claims, lanes and failures.
`router/core_tests.blood` runs 600 random queues, half of them like PostgreSQL's and half like SQS, through lost
answers, failing targets and outages, in pretended time: every message must be dealt with, in the order of its group.

`outbox/core_tests.blood` runs 800 random outboxes against a table and a platform that both fail, with lost answers and
changes of the leader: no row may arrive before an earlier one of its group, and none may be left without a reason.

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
every group and every job row. `compare/router/` does so with the routers, against a target that fails now and then, and
`compare/outbox/` with the outbox pollers, against such a platform. `compare/stream/` lets the stream processors work while
events arrive and jobs change and replays are requested and old partitions wait to be dropped, and kills the Blood one again and again on a third copy.
`compare/mail/` gives both mail senders stand-ins for SendGrid, SES, an SMTP server (`-mode smtp`, `implicit`, and `line`, where
every conversation goes wrong in another way) and a name server, and compares what these were asked and what is stored; it also signs every SES request again with the AWS SDK. 
`compare/ingest/` sends about 230 requests, most of them odd, to the real Go server and to the Blood one, and compares every
answer and every row. Without `-blood` it prints what Go answers; with `-load 10s` it measures both. They drop and make databases (`cmp_*`) on the server they are given:

```sh
go run ./blood/compare -url postgres://postgres:pw@127.0.0.1:5432/postgres -blood blood/build/scheduler
go build -o /tmp/logres-server ./cmd/logres-server
go run ./blood/compare/router -url postgres://postgres:pw@127.0.0.1:5432/postgres -go /tmp/logres-server -blood blood/build/router
go build -o /tmp/logres ./cmd/logres
go run ./blood/compare/outbox -url postgres://postgres:pw@127.0.0.1:5432/postgres -go /tmp/logres -blood blood/build/outbox
go run ./blood/compare/stream -url postgres://postgres:pw@127.0.0.1:5432/postgres -blood blood/build/stream
go run ./blood/compare/mail -url postgres://postgres:pw@127.0.0.1:5432/postgres -blood blood/build/stream
go run ./blood/compare/ingest -url postgres://postgres:pw@127.0.0.1:5432/postgres -go /tmp/logres-server -blood blood/build/ingest
```

Add `-sqs http://127.0.0.1:9324` to the first to publish to an SQS stand-in, such as ElasticMQ, and compare what is on
its queues.

With `-takeover` the comparison of the outbox pollers lets a Go and a Blood poller work on one outbox: each leads once and is killed, and leads
once and is frozen, and the other must finish in order.

`docker build -f blood/Dockerfile --target router -t logres-router-blood blood` makes a Linux image; the other targets
are `scheduler`, `outbox`, `stream` and `ingest`.

## Different from the Go scheduler

- One lock covers the ordering state, so taking a generation and reading what is in flight is one step.
- It does not claim until the queue names have loaded once. The Go one would use the platform's default names.
- It also logs its counters every 30 seconds.
- `LOGRES_SCHEDULER_STALE_SCAN_SECONDS` sets how often stale jobs are looked for.
- On SQS, a job that has no queue also stops the later jobs of its group in the same batch.

## Different from the Go router

- Targets are called over HTTP/1.1. The Go router uses HTTP/2 where it can, and nothing else for plain `http://`.
- After a poll of a PostgreSQL queue whose answer was lost, its messages are made visible again at once.
- Without `LOGRES_CONFIG_URL` it polls nothing. A new configuration is found by asking, not by a nudge.
- `LOGRES_ROUTER_CALLERS` sets how many tasks make the HTTP calls. By default as many as there are processors, up to 16, and
  with one processor none: the loop then makes them itself.
- `LOGRES_ROUTER_DB_WORKERS` (8) sets how many tasks, each with a connection, serve the PostgreSQL queues.

## Different from the Go outbox poller

It takes the settings `LOGRES_OUTBOX_*` of `logres outbox`, and the same lock, so either can stand by for the other.

- What became of a request is written in one transaction, and tried again while the database is away.
- When it stops, requests under way have three seconds to be answered.
- `/health` is on `LOGRES_METRICS_PORT` and only says whether it is well; `LOGRES_OUTBOX_HEALTH_ADDR` is not read.
- A statement may take 30 seconds, in Go 10. JSON may nest 256 deep, in Go 10,000.

Not there: MySQL and MariaDB, `.env` files, `create-table` and `create-index` as commands, and pausing or unblocking a
group from outside: set the row's `status` back to 0, or remove it, and start the poller again.

## Different from the Go stream processor

It takes the settings `LOGRES_STREAM_*` and the same leader lock in Redis.

- The payload of an event goes to its jobs inside the database, and all jobs of a turn are one statement.
- The searchable keys are read in the statement that uses them, so there is no copy in memory to keep up to date.
- A turn is taken back when this process lost the lead before its end, so that a job never becomes visible after a later one.
- A turn fails when a job's id is taken. In Go that job is left out.
- A replay counts the events that it skips for their age in one statement for all types, within 5 seconds. Go gives each type 5 seconds.
- A replay is looked for every second when there is none; Go looks every 3 seconds.
- A month of usage is closed under `LOGRES_USAGE_STATEMENT_GRACE_DAYS` and `LOGRES_USAGE_CLOSE_INTERVAL`, as in Go. An interval that
  cannot be read (only whole numbers, such as `10m` or `1h30m`) stops the start; Go then takes the default.
- When the database goes away during a pass over usage, the pass ends, and the next one goes on where it was. Go tries every client.
- The files of a payload store in a folder (`file://`) are not removed when they are past their time. It warns when it starts.

- It hears of new mail on a connection that it asks ten times a second.
- A mail that cannot be decided is logged and tried again, and the others go on. In Go it ends the pass.
- `LOGRES_MAIL_*` that cannot be read stops the start; Go then takes the default. No more than 64 mails are sent at once.

- SES is asked again, up to three times, only when it answers that it is too busy or has an error. The AWS SDK of the Go server
  also asks again when the connection breaks, and then a mail may go out twice.
- The AWS keys for SES are looked for at the start, which fails without them.
- The record that proves whose a domain is is looked up over UDP, at the servers in `/etc/resolv.conf` or at
  `LOGRES_MAIL_NAME_SERVER` (an address with a port). An answer of more than 1232 bytes is not taken, and the domain stays unverified.
- Up to 8 domains are checked at the same time, and one that was verified or removed meanwhile is left as it is.

- SMTP goes over TLS 1.3 only, which is all that Blood has. The Go server also takes 1.2. With a server that has only that, a mail
  fails with `SMTP_TLS` and is tried again.
- `LOGRES_MAIL_SMTP_CA_FILE` names a file with the authorities (PEM) whose word is taken for the certificate of the SMTP server, in
  place of those of the system. The Go server does not have it.

The mail providers were tested with stand-ins for SendGrid, SES and an SMTP server, not yet with real ones.

What providers report later (delivered, bounced, complained) is taken by the Go server, as is all that is asked over HTTP. Do not run both on one database without the lock in Redis: two
fan-outs at the same time break the order.

## The Raft log

A node takes `LOGRES_MSG_STORE` as the Go server does, and serves clients on `LOGRES_RAFT_API_PORT` (7400):
`POST /log` keeps the body and answers once a majority has it, `GET /log?after=LSN` gives what is agreed, and
`GET /status` tells who leads. 421 names the leader. 504 means that the outcome is not known: look before sending again.

Different from the Go version:

- What clients send at the same time is flushed once, and so is what a follower gets in one request. Go flushes every entry.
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

## Different from the Go event ingest

- It has only the two routes that applications send events to. Put it behind something that sends those two to it, and all others
  to the Go server.
- It takes the platform's API tokens that are signed with RS256 or EdDSA. Opaque tokens (`fc_at_...`), the session cookie, and
  ML-DSA-65 are refused.
- An event type that goes straight to the queue in Go is stored and fanned out like any other.
- It keeps every payload in the database, and does not start when payloads are to go to a payload store.
- `LOGRES_INGEST_TASKS` (16) sets how many requests it works on at once; each has a connection to the database. A client stays with
  the task that took its connection, and waits when that is busy with another's request.
- A body that is not UTF-8 is refused. Go puts U+FFFD where the bad bytes are.
- Details of a refused request name the place and what is wrong, not the value. A body over the larger limit gets a 413 without details.
- An event that is sent again under its id is the same one also when its data has a number such as `1e3`. Go, when it keeps
  data in the event's row, compares it with what PostgreSQL made of it, `1000`, and stores it twice.
