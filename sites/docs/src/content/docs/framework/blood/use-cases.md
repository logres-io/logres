---
title: "Use cases in Blood"
description: "Write a command in Blood: its checks, what it loads, the plan it returns with the event, the job and the audit record, how it runs, and how to test it without a database."
sources:
  - "fw:blood/data"
  - "fw:go/fwcli/_template/blood-service/sample_items.blood"
  - "fw:go/fwcli/_template/blood-service/sample_items_tests.blood"
  - "fw:go/fwcli/_template/blood-service/service_tests.blood"
---

A **use case** is one business operation, such as closing a work order. Every change to business data is one, so that
the change, its event and its audit record are committed together or not at all. The
[write path](/framework/core/write-path/) explains the idea. This page shows it in Blood.

## A command

A command is a struct with the data of the request. For example, the command that closes a work order says its name,
who may run it, and what to load:

```blood title="work_orders.blood" {8,11}
pub struct CloseWorkOrder { pub id: str }
impl seroni.data.Command for CloseWorkOrder {
    fn name(cmd: Self) -> str { "close-work-order" }
    fn validate(cmd: Self) fails { seroni.Error } {}
    fn authorize(
        cmd: Self, cx: seroni.Context,
    ) fails { seroni.Error } {
        cx.require(MANAGE)?
    }
    fn load(cmd: Self, cx: seroni.Context) -> Vec<seroni.data.Statement> {
        [find(cmd.id, cx.client)]
    }
    fn audit_data(cmd: Self) -> Option<str> { .None }
}
```

`load` returns statements and does not run them. The framework runs them in the transaction and gives the rows to
`loaded`, which turns them into your record.

A command that only the platform's deliveries may run asks `cx.require_service()?` instead of a permission.

## The decision

`execute` gets the loaded record and returns a `Decision`: `.NoChange`, or `.Commit` with a plan. For example, opening a
work order inserts a row, reports an event and asks for a review three days later:

```blood title="work_orders.blood" {8-14}
fn execute(
    cmd: Self, cx: seroni.Context, record: (),
) -> seroni.data.Decision fails { seroni.Error } {
    let s = WorkOrder {
        id: cmd.id.clone(), version: 1, title: cmd.title.trim(),
        status: "OPEN", flagged: false,
    }
    // A durable timer: the platform keeps it, so it also comes when this
    // service was restarted meanwhile.
    let review = seroni.data.DispatchJob.new(
        REVIEW, cmd.review_target, ReviewDue { workOrderId: cmd.id.clone() },
    )
    review.scheduled_for = .Some(cmd.review_at)
    review.connection_code = .Some("self")
    .Commit(seroni.data.Plan.new(said(OPENED, s))
        .insert("WorkOrder", s.id, cx.client,
            seroni.data.Statement.new(
                r"INSERT INTO work_orders
                    (id, client_id, version, title, status, flagged)
                    VALUES ($1, $2, 1, $3, $4, false)",
            )
                .bind(s.id).bind(cx.client).bind(s.title).bind(s.status))
        .dispatch(review))
}
```

A plan always starts with an event. It can carry more than rows and jobs:

| Add to the plan | To |
|---|---|
| `.insert`, `.update` | Change a record, with its audit row |
| `.dispatch(job)` | Send a dispatch job, now or at `scheduled_for` |
| `.mail(message)` | Send a mail with the change |
| `.push(push)` | Tell open pages that something changed |
| `.step(step)` | Start a workflow or a long run, or record usage |

:::tip
When there is nothing to do, return `.NoChange`, not an error. The platform may deliver an event twice, and an error
would make it try again.
:::

## Rules for the SQL

Every statement names the client, and every update names the version that was read:

```blood title="work_orders.blood" {7}
priv fn change(
    s: WorkOrder, client: str, status: str, flagged: bool,
) -> seroni.data.Statement {
    seroni.data.Statement.new(
        r"UPDATE work_orders
            SET version = version + 1, status = $1, flagged = $2
            WHERE id = $3 AND client_id = $4 AND version = $5",
    )
        .bind(status).bind(flagged).bind(s.id).bind(client).bind(s.version)
}
```

So one client can never reach another's rows, and two people who edit at once cannot overwrite each other.

## Run it

The caller makes the id of a new record, so running the command again cannot make a second one. For example, in a route:

```blood title="api.blood" {4}
let id = call.param("id")?
let _ = seroni.data.run<WorkOrder, CloseWorkOrder>(
    mut lease.conn, cx, CloseWorkOrder { id: id.clone() },
    seroni.data.ConflictPolicy.retry(TRIES, 20),
)?
```

The last argument says what happens when somebody else changed the record first. `retry(3, 20)` runs the use case again on
what is there now, at most three times. `fail_fast()` gives the caller the conflict.

## Test the rules without a database

Because a use case only returns data, a test calls it directly. For example:

```blood title="work_orders_tests.blood"
test "closing guards the version, and a closed one stays as it is" {
    let cmd = work_orders.CloseWorkOrder { id: "itm_1" }
    let .Commit(plan) = seroni.data.UseCase.execute(
        cmd, editor(), an_item("OPEN"),
    )? else { assert false; return }
    assert plan.writes[0].statement.params[4] == .Some("3")
    assert seroni.data.UseCase.execute(
        cmd, editor(), an_item("CLOSED"),
    )? is .NoChange
}
```

## Have PostgreSQL check the SQL

One test gives every statement in the project to PostgreSQL, which checks it against the migrated tables and runs none:

```blood title="service_tests.blood"
let read = seroni.data.check_sql(mut lease.conn, ".")?
for p in read.problems { std.sys.Stdio.eprintln(p) }
```

`problems` names each table, column and type that is not there, with file and line. Write a statement as one text in
`Statement.new(..)`, so that the check can read it. A statement put together at run time is listed in `unread` and needs a
test that runs it. The check does not know which type your code reads a column as: `row.i64(1)?` on a text column fails
only when it runs.

## Migrations

A migration is a value with a file name and its SQL. The service applies new ones when it starts, unless
`DATABASE_INSTANCES_MAIN_MIGRATE` is `false`. Never change one that ran somewhere; add the next one. For example, the start
of the first:

```sql title="V0001__create_work_orders.sql"
CREATE TABLE work_orders (
    id         text        PRIMARY KEY,
    client_id  text        NOT NULL,
    version    bigint      NOT NULL,
    title      text        NOT NULL,
    status     text        NOT NULL CHECK (status IN ('OPEN', 'CLOSED'))
);
```
