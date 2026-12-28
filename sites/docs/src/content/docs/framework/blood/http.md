---
title: "HTTP in Blood"
description: "Routes in Blood with permissions, checked bodies and an OpenAPI document, the handler, sign-in and sessions, limits, idempotency keys, calls to other services and health checks."
sources:
  - "fw:blood/http"
  - "fw:blood/auth"
  - "fw:blood/httpclient"
  - "fw:blood/README.md"
  - "fw:go/fwcli/_template/blood-service/api.blood"
  - "fw:blood/examples/orders/courier.blood"
  - "fw:blood/examples/orders/export.blood"
---

A route says its address, who may call it, what it takes and what it answers. From that one description Seroni checks
the request and writes the OpenAPI document, so the two cannot drift apart.

## Routes

Routes of one domain form a group. For example, the API of the work orders:

```blood title="api.blood" {2,11,14}
fn routes() -> Vec<seroni.http.Route> {
    let all = seroni.http.group("/api/work-orders", .Permission(READ))
        .tag("work-orders")
    let one = all.group("/{id}")
        .error(404, "WORK_ORDER_NOT_FOUND", "there is no such work order")
    [
        all.get("listWorkOrders", "")
            .describe("List work orders, the newest first")
            .query(seroni.http.int32("limit").or("100"))
            .answers(200, seroni.http.model<WorkOrderList>()),
        all.post("openWorkOrder", "", .Permission(MANAGE))
            .describe("Open a work order")
            .takes(seroni.http.model<NewWorkOrder>())
            .answers(201, seroni.http.model<WorkOrderView>()).once(),
        one.get("getWorkOrder", "").describe("Read a work order")
            .answers(200, seroni.http.model<WorkOrderView>()),
        one.post("closeWorkOrder", "/close", .Permission(MANAGE))
            .describe("Close a work order")
            .answers(200, seroni.http.model<WorkOrderView>()),
    ]
}
```

A read takes the group's permission. A write must name its own, or it does not compile. A route that answers `204` ends
with `.answers_nothing()`.

After a change of a route run `make openapi` and commit `web/openapi.json`; a test compares the two.

## The body and its rules

The rules are attributes on the fields. For example, a title that is needed and has at most 200 characters:

```blood title="api.blood"
@derive(std.Json, seroni.http.Described)
priv struct NewWorkOrder {
    @seroni.http.Described(not_blank: true, max_length: 200) title: str = ""
}
```

Give a required field a default. A missing title is then refused by its rule, with its name in the answer. Without a default
the caller only learns that the JSON is wrong (`INVALID_JSON`).

## The handler

One function handles the routes of an API. It takes the client from the caller, never from the request. For example,
opening a work order:

```blood title="api.blood"
"openWorkOrder" => {
    let body: NewWorkOrder = call.json()?
    let id = seroni.new_id("itm")
    let due = std.time.Timestamp {
        ns: std.sys.Clock.wall().ns + review.after_ns,
    }
    let _ = seroni.data.run<(), OpenWorkOrder>(
        mut lease.conn, cx,
        OpenWorkOrder {
            id: id.clone(), title: body.title.clone(),
            review_at: due, review_target: review.target.clone(),
        },
        seroni.data.ConflictPolicy.fail_fast(),
    )?
    http.Response.json(201, view_of(read(mut lease.conn, id, cx)?))
        .with_header("Location", "/api/work-orders/$id")
}
```

A failure becomes the same error answer as in the other languages, with a code and a message.

## Who is calling

| Caller | How |
|---|---|
| A person in a browser | `seroni.auth.WithSignIn` adds the [sign-in](/framework/web/sessions-and-login/). Sessions are kept in PostgreSQL, in memory, or in the cookie |
| A program with a token | The platform's access tokens, signed with RS256 |
| A field worker | `seroni.auth.WithFieldWorkers`, with a [device-bound token](/framework/web/field-workers/) |

What a role may do is written once and used by both the sign-in and `sync`. For example:

```blood title="definitions.blood"
fn grants() -> Map<str, Vec<str>> {
    let table: Map<str, Vec<str>> = Map.new()
    table.insert("work-orders:viewer", [READ])
    table.insert("work-orders:editor", [READ, MANAGE])
    table
}
```

A bearer token names permissions only when its caller asked for them, by name or with `scope=*`. `ByRole(grants())` adds what
the caller's roles give, so other tokens work too.

A cookie session cannot be revoked, because nothing is kept on the server. Use the database store when that matters.

## Limits

`.rate(..)` limits how often a route may be called, and `.once()` makes a write safe to repeat with an
`Idempotency-Key`. For example, placing an order:

```blood title="orders/api.blood" {6-10}
orders.post("placeOrder", "", .Permission(PLACE)).describe("Place an order")
    .takes(seroni.http.model<NewOrder>())
    .answers(201, seroni.http.model<OrderView>())
    .error(429, "QUOTA_EXCEEDED",
        "the client has placed as many orders as it may in this window")
    .rate(seroni.http.Limit {
        name: "place-order",
        policy: seroni.http.per_minute(300).with_burst(50),
        by: .Client,
    }).once(),
```

With several instances provide `seroni.redis.Limits`, or each instance counts for itself. `http.workers` handlers run at
once. So that slow work does not take them all, limit how many of its requests run at the same time:

```blood title="orders/export.blood"
seroni.http.AtOnce {
    name: "exports", most: 2, routes: ["exportOrders"],
    each: .Some(seroni.http.Each { by: .Client, most: 1 }),
}
```

What is too much is answered at once with `503 OVERLOADED`, or `429 CONCURRENCY_LIMITED` for a caller who has their share.

## Calling another service

Name the service once at the start, with its address, its time limit and its login. Then call it by name. For example, asking
a courier where a parcel is:

```blood title="orders/courier.blood"
let parcel = seroni.httpclient.receive<AtCourier>(
    cx, "courier",
    seroni.httpclient.get("/parcels/{id}").param("id", id),
) catch { e => {
    if e.why is .Status { status: 404, .. } {
        fail seroni.not_found(
            "PARCEL_UNKNOWN", "the courier does not have this parcel yet",
        )
    }
    fail e.refused()
} }
```

Reads are sent up to three times when the service does not answer. A `POST` is repeated only when it has an
`idempotency_key`. After many failures a circuit breaker stops the calls for a while. Give the database connection back
before you call: the answer can take seconds.

## Health and metrics

You write no health route. The server answers `/health/live` and `/health/ready`, and you say what to check. For example:

```blood title="main.blood"
provide {
    seroni.Health.Unchecked,
    seroni.data.DatabaseCheck(pool),
    seroni.logres.PlatformCheck,
    seroni.logres.OutboxCheck(
        pool, seroni.logres.settings.stale_ms_of(values),
    ),
}
```

An outage of the platform makes the service `DEGRADED`, not unready. Set `HTTP_METRICS_ENABLED=true` for `/metrics`; the
names are those of the other languages, so one dashboard serves all. Traces go to an OpenTelemetry collector with
`TRACING_EXPORTER=otlp`, which a new project does not set up yet: the orders example shows how.
