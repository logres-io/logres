# The dispatch scheduler in Blood (experiment)

A port of `internal/platform/scheduler` to [Blood](https://github.com/anomalyco/blood) 0.0.19, for the PostgreSQL
queue. It runs in place of the Go scheduler: start the Go server with `LOGRES_SCHEDULER_ENABLED=false`, and this with
the same environment. It is not deployed anywhere.

| File in `scheduler/` | What it is |
|---|---|
| `core.blood` | The ordering rules, as plain functions on one state. No I/O. |
| `engine.blood` | The poller and the lanes, on threads. |
| `store.blood`, `sql.blood` | The job table and the queue. The SQL is the Go platform's, word for word. |
| `naming.blood` | Queue names, pool codes, the message and its token. |
| `parker.blood`, `housekeeping.blood` | Parking behind a pause, stale recovery, the backlog report. |
| `election.blood` | One leader, by the same Redis lock as the Go scheduler. |

## Work on it

```sh
cd blood
blood test && blood check && blood lint
blood build logres.scheduler.main --release -o build/scheduler
```

`core_tests.blood` runs the ordering rules through 3,000 random interleavings of claims, lanes and failures.

`compare/` runs the Go and the Blood scheduler on two copies of one database, and compares every message, the order in
every group and every job row. It drops and makes the databases `cmp_*` on the server it is given:

```sh
go run ./blood/compare -url postgres://postgres:pw@127.0.0.1:5432/postgres -blood blood/build/scheduler
```

## Different from the Go scheduler

- One lock covers the ordering state, so taking a generation and reading what is in flight is one step.
- It does not claim until the queue names have loaded once. The Go one would use the platform's default names.
- It logs its counters every 30 seconds. There is no metrics endpoint.
- `LOGRES_SCHEDULER_STALE_SCAN_SECONDS` sets how often stale jobs are looked for. `DB_HOST` and its companions, and
  `LOGRES_SCHEDULER_DB_MAX_CONNECTIONS`, are not read.

## Not there

- SQS: Blood has no AWS request signing yet, so it refuses to start for any queue but `postgres`.
- A failed bounds or overflow check ends the whole process, by the language's design. A crash loses no job, but
  something must start the process again.
- The PostgreSQL driver needs TLS 1.3 and IPv4.
