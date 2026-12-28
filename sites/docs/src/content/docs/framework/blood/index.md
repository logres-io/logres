---
title: "Seroni on Blood"
description: "The experimental port of Seroni to the Blood language: what it is, what already works, how it differs from Go, Java, TypeScript and Rust, and when to try it."
sources:
  - "fw:blood/README.md"
  - "fw:blood/skills/seroni-blood/SKILL.md"
  - "fw:go/fwcli/_template/blood-service/sample_items.blood"
  - "fw:blood/workspace.blood"
---

:::caution[Experimental]
Blood is a pre-alpha language, and this port is an experiment on it (Blood 0.0.25). Do not run it in
production. For a service people depend on, choose Go, Java, TypeScript or Rust.
:::

[Blood](https://blood-lang.org) is a compiled language in which a function says in its signature what it may
reach: the network, the clock, the database. Seroni runs on it with the same rules as in the other languages.
A change to business data is validated, authorised and decided by your code, then committed with its event and
its audit record in one transaction.

That fits the framework's main idea well. In Blood a use case **cannot** reach the database or the clock, and the
compiler enforces it. For example, this is the decision to close a work order:

```blood title="work_orders.blood" {5-7}
fn execute(
    cmd: Self, cx: seroni.Context, record: WorkOrder,
) -> seroni.data.Decision fails { seroni.Error } {
    if record.status == "CLOSED" { return .NoChange }
    .Commit(seroni.data.Plan.new(said(CLOSED, record))
        .update("WorkOrder", cmd.id, cx.client,
            change(record, cx.client, "CLOSED", false)))
}
```

It returns a plan: the event and the statement to run. The framework runs them, so you can test the rule without a
database.

## Where to start

| You want to | Read |
|---|---|
| Create a service and run it | [Start a service in Blood](/framework/blood/getting-started/) |
| Write a command and its rules | [Use cases in Blood](/framework/blood/use-cases/) |
| Add routes, permissions and limits | [HTTP in Blood](/framework/blood/http/) |
| Receive events, run jobs and workflows | [The platform from Blood](/framework/blood/platform/) |
| Render pages | [Pages in Blood](/framework/blood/pages/) |
| Store files, secrets, settings and personal data | [Data and settings in Blood](/framework/blood/data/) |
| Know what is missing | [Known gaps](/framework/blood/known-gaps-reference/) |

The other pages of this guide explain each capability in depth. Their code tabs have no Blood, but the ideas, the
tables and the settings are the same.

## What works today

Every package lives in the `blood/` folder of the [Seroni repository](https://github.com/logres-io/seroni).

| Area | Built |
|---|---|
| Foundation | Settings from the environment and `.env` files, request context, health checks, metrics, traces |
| Data | [Use cases](/framework/core/write-path/), the outbox, migrations, checked SQL, [locks](/framework/core/locks/), [partitioned tables](/framework/core/partitions/), PostgreSQL and Redis |
| Web | Routes with OpenAPI, sign-in and sessions, [field workers](/framework/web/field-workers/), rate limits, idempotency keys, CORS, compression, [calls to other services](/framework/web/http-client/), [MCP tools](/framework/web/mcp-tools/) |
| Platform | Signed deliveries, scheduled jobs, `sync`, [push](/framework/web/push/), mail, metering, [workflows](/framework/core/workflows/), [process managers](/framework/core/process-managers/), [long-running operations](/framework/core/long-running-operations/), [client lifecycle](/framework/core/client-lifecycle/) |
| Pages | The server-rendered kit, themes, texts in several languages, live updates, operators' pages for workflows and platform configuration |
| Protection | [Encrypted personal data](/framework/core/data-protection/), [client secrets](/framework/core/secrets/), [signed files](/framework/core/file-signing/), links to documents in mails |

The port reads the same [conformance tests](/framework/conformance/) as the other languages and writes the same
database tables. A service in Blood can share locks and rate-limit budgets with one in Go.

## How it differs from the other languages

| In Blood | What it means for you |
|---|---|
| A use case is pure | `load` returns statements and `execute` returns a plan. Only the runner touches the database. `execute` cannot read anything more |
| What a function needs is in its signature | Code that makes an id says `needs { seroni.Ids }`, and a test provides ids that it knows |
| A package has only the powers you grant it | `package.blood` lists them, so a package that starts to use the network needs your approval |
| A body's rules are its type | The attributes on its fields make the OpenAPI schema and check the request |
| A panic ends the process | Nothing can catch one. Check what a caller sent before you index or add, and run more than one instance |
| Tokens are signed with RS256 only | The platform must sign this application's tokens with RS256, because Blood has no ML-DSA yet |

## When to try it

Use it to evaluate the language, for an internal tool that may stop, or to see how Seroni's rules look when a
compiler enforces them. Do not use it where an outage or a lost request matters: the language still changes between
versions, and its cryptography and TLS have not been audited.

There are no numbered releases of the Blood packages yet. A project names one commit of the Seroni repository, and
[moves to a newer one](/framework/blood/getting-started/#move-to-a-newer-seroni) when you decide.
