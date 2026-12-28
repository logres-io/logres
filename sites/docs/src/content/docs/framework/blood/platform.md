---
title: "The platform from Blood"
description: "What a Blood service does with the Logres platform: the definitions it syncs, deliveries that run once, scheduled jobs, workflows, long-running operations, push, mail and clients."
sources:
  - "fw:blood/logres"
  - "fw:blood/logres-workflows"
  - "fw:blood/workflow"
  - "fw:blood/longrun"
  - "fw:blood/README.md"
  - "fw:go/fwcli/_template/blood-service/definitions.blood"
  - "fw:go/fwcli/_template/blood-service/api.blood"
  - "fw:blood/examples/orders/summary.blood"
  - "fw:blood/examples/orders/chase.blood"
  - "fw:blood/examples/orders/archive.blood"
---

The [Logres platform](/framework/logres-platform/) signs people in, delivers events and jobs, and wakes workflows. A Blood
service tells the platform what it is with `sync`, and receives signed deliveries from it.

## What the platform must know

One value holds the service's roles, event types and connections. For example:

```blood title="definitions.blood" {7-17}
fn definitions() -> seroni.logres.Definitions {
    seroni.logres.Definitions {
        roles: [
            role("viewer", "Viewer", "Reads work orders"),
            role("editor", "Editor", "Opens and closes work orders"),
        ],
        event_types: [
            seroni.logres.EventTypeDef {
                code: OPENED, name: "Work order opened",
            },
            seroni.logres.EventTypeDef {
                code: CLOSED, name: "Work order closed",
            },
            seroni.logres.EventTypeDef {
                code: FLAGGED, name: "Work order flagged",
            },
        ],
        connections: [
            seroni.logres.ConnectionDef { code: "self", name: "Work Orders" },
        ],
    }
}
```

Run `sync` at every deployment. The platform refuses an event whose type it does not know. `sync` deletes nothing there.
Subscriptions, scheduled jobs, mail types, meters and process diagrams go in the same value.

## Receiving events and jobs

A layer of `seroni.logres.Handlers` names what it takes and handles one delivery at a time. The framework has checked the
signature already. For example, the review of a work order:

```blood title="api.blood" {6-10,14}
let due: ReviewDue = d.json()?
let lease = seroni.data.take(pool) catch { e =>
    fail seroni.internal("DATABASE", "$e")
}
defer seroni.data.give(pool, move lease)
let ran = try seroni.logres.run_once<WorkOrder, FlagWorkOrder>(
    mut lease.conn, "flag-work-order", d, cx,
    FlagWorkOrder { id: due.workOrderId.clone() },
    seroni.data.ConflictPolicy.retry(TRIES, 20),
)
match ran {
    .Ok(_) => .Done
    // It will not be there next time either.
    .Err(e) if e.kind == .NotFound => fail seroni.logres.reject(e.message)
    .Err(e) => fail e.clone()
}
```

`run_once` records the delivery in the transaction of its work, because the platform may send it more than once.

| Answer | What the platform does |
|---|---|
| `.Done` | Finishes the job |
| `.Later` | Sends it again later |
| `fail seroni.logres.reject(..)` | Stops: it can never succeed |
| Any other failure | Tries again |

A handler has 25 seconds (`logres.receivers.dispatch-timeout`). After that every wait for the database or another service
fails. A long loop asks `std.tasks.scope_cancelled()`.

## Scheduled jobs

Declare the job in the definitions and handle it in a layer of `seroni.logres.JobHandlers`. For example, a nightly
summary:

```blood title="orders/definitions.blood"
seroni.logres.ScheduledJobDef {
    code: SUMMARY, name: "Orders summary",
    crons: ["0 0 3 * * *"], tracks_completion: true,
}
```

Add `WithJobs`, and start the server with `serve_with_jobs`. The service answers the platform at once and runs the job under
a lock, so two instances do not run it together. A firing waits in memory: if the process is killed first, it does not run.

## Workflows

Use a [workflow](/framework/core/workflows/) for work that waits for people, other services or days. Its states are data, and
its progress is in your database. For example, an order that waits two days for its parcel:

```blood title="orders/chase.blood" {3,5}
states: [
    seroni.workflow.State {
        name: "await-parcel", stage: "parcel", kind: .Wait,
        label: "Waiting for the parcel",
        terminal: true, timeout_to: "report-late",
    },
    seroni.workflow.State {
        name: "report-late", stage: "late",
        label: "Report the late order", terminal: true,
    },
],
```

A layer of `seroni.workflow.States` says what each state does. This one waits for news of the parcel:

```blood title="orders/chase.blood"
fn wait(
    s: seroni.workflow.Step,
) -> seroni.workflow.Wait fails { seroni.workflow.Failed, seroni.Error } {
    let chased = s.json<Chase>()?
    seroni.workflow.wait_for("parcel:${chased.orderId}")
        .within(TWO_DAYS_MS, "report-late")
}
```

A use case starts a run or answers a wait with `.step(..)` on its plan, so both happen in its transaction. The service
refuses to start when a state cannot be reached or leads nowhere. Operators follow and repair runs at `/admin/workflows`.

For a flow over the events of several systems use a [process manager](/framework/core/process-managers/): the orders example
has one in `delivery.blood`.

## Long-running operations

Use one when a person starts work that takes longer than a request, such as an export. The route starts it and answers `202`
with the address of the run. For example:

```blood title="orders/api.blood" {6}
let run = seroni.longrun.new_run()
let _ = seroni.data.run<(), ArchiveOrders>(
    mut lease.conn, cx, ArchiveOrders { run: run.clone() },
    seroni.data.ConflictPolicy.fail_fast(),
)?
seroni.longrun.accepted(runs, mut lease.conn, cx, run)?
```

The work goes in steps of about a second. Each step ends with `go_on(checkpoint, done, total)`, `done(result)` or
`stop(code, message)`. A step may run twice, so write only through its transaction, and give files a name that
follows from the run and the step.

## Push and mail

A plan can tell open pages that something changed, and send a mail. For example, a push that says which order changed:

```blood title="orders/order.blood"
seroni.data.Push.new(
    "orders:order:$id", "order.updated",
    OrderChanged { orderId: id.clone(), version },
)
```

Send what changed, not the record: whoever may listen to the topic sees it. Each topic needs a rule in the definitions.
[Push](/framework/web/push/) explains topics and tickets.

A mail names its type, which the definitions declare too:

```blood title="orders/order.blood"
seroni.mail.Message {
    kind: CONFIRMATION,
    to: [seroni.mail.Address { address: email.clone() }],
    subject: "Your order ${cmd.id}",
    text: "Thank you, ${cmd.customer}. We have your order for ${cmd.quantity}.",
    reference: .Some("order:${cmd.id}"),
}
```

With `MAIL_DRIVER=platform`, the default outside `local` and `test`, the mail is stored with the change and none is lost. An
administrator must first give the application a sender on the platform.

## Clients that arrive and leave

Logres decides which clients a service serves. With `seroni.clients` in place, requests and deliveries for a suspended client
are held back without a check in your code. What your service does when a client arrives, leaves or asks for its data is a
**hook**. A new project does not have this yet; `clients.blood` in the orders example shows it. Add it before a client can
leave. [Client lifecycle](/framework/core/client-lifecycle/) has the rules, including the export and the purge.

## Tools for AI agents

Routes that you choose become tools that an agent can call over MCP. For example:

```blood title="orders/tools.blood"
seroni.mcp.tool("getOrder", "get_order",
    "Read one order by its id: customer, quantity and status."),
```

A tool that changes something ends with `.writes()` or `.destructive()`. A call runs the route itself, with its permission and
its limits. The endpoint is off until `MCP_ENABLED=true`. See [MCP tools](/framework/web/mcp-tools/).
