---
title: "Start a service in Blood"
description: "Create a Seroni service in Blood with seroni new, check it, run it against a Logres platform on your machine, and move it to a newer Seroni."
sources:
  - "fw:go/fwcli/_template/blood-service/README.md"
  - "fw:go/fwcli/_template/blood-service/Makefile"
  - "fw:go/fwcli/_template/blood-service/package.blood"
  - "fw:go/fwcli/_template/blood-service/.env.example"
  - "fw:go/fwcli/blood_test.go"
---

:::caution[Experimental]
Blood is a pre-alpha, and so is this port. Do not run the service in production.
:::

`seroni new` writes a small service that already works: one kind of record with three use cases, a review that the
platform delivers later, sign-in, roles, an OpenAPI document, tests and CI.

```sh
go run seroni.logres.io/go/fwcli/cmd/seroni@latest new ~/src/work-orders \
  --lang blood --app work-orders \
  --title "Work Orders" --aggregate work-order --plural work-orders
cd ~/src/work-orders
make check
```

`make check` compiles the service and runs its tests, as CI does. Use `fwcli` v0.22.5 or later: its Blood skill and
the Seroni commit it pins belong together.

## What you need

| Tool | For |
|---|---|
| [Blood](https://blood-lang.org) 0.0.25 | The version that `package.blood` names |
| Clang 19 or newer, on Linux | Blood builds with it. The `ci.yml` in the project shows the packages for Debian |
| Go | Only to run `seroni new` |
| Docker | `make check` starts a PostgreSQL 18 for the tests. Or set `SERONI_TEST_DATABASE_URL` to one you have |
| [`logres`](/start/install-logres/) | To run the service against a platform on your machine |

## Run it on your machine

A service in Blood always runs with a platform, which signs people in and delivers the events. For example:

```sh
logres start
logres init --framework --code work-orders --name "Work Orders" \
  --app-url http://localhost:8092
make run
```

`logres init --framework` creates the application, its service account, its login client and its database. It writes
their settings to `.env.local`, which git ignores. Then, in a second terminal:

```sh
make sync     # once: event types, roles and the connection
make relay    # keeps running: takes events and jobs from the outbox
```

Without `make relay` nothing reaches the platform on your machine, so look there first when a delivery does not come.

Sign in at `http://localhost:8092/auth/login`. The user needs the role `work-orders:viewer` or `work-orders:editor`.
`http://localhost:8092/api/work-orders` then lists the work orders.

## What is in the project

| File | What it holds |
|---|---|
| `work_orders.blood` | The record, its commands and rules, its SQL and its migration |
| `api.blood` | The routes, and the handler of the review |
| `definitions.blood` | The roles, event types and connection that `sync` sends to the platform |
| `main.blood` | The settings, the start-up, and the commands `serve`, `openapi` and `sync` |
| `work_orders_tests.blood`, `service_tests.blood` | The rules without a database, and the API on PostgreSQL |
| `package.blood`, `package.lock` | The packages, and what each may do |
| `AGENTS.md`, `.agents/skills`, `.claude/skills` | The rules for a coding agent, with the [Blood skill](/framework/coding-agents/) |

## Settings

A setting is declared with its description and its default. For example, the one that says when a review is due:

```blood title="main.blood"
seroni.config.Declared {
    module: "work-orders",
    setting: seroni.config.duration(
        "work-orders.review-after",
        "How long after a work order was opened its review is due.",
    ).or(.Duration(259200000000000)),
},
```

The environment variable is `WORK_ORDERS_REVIEW_AFTER`, for example `3d`. The service reads all settings when it starts and
reports everything that is wrong at once. It reads `.env` and `.env.local` only when `APP_ENV` is `local` or `test`;
a deployment sets environment variables. `.env.example` lists every setting. The
[configuration guide](/framework/core/config/) has the rules.

## What a package may do

Each dependency names a commit and its **capabilities**: what the package may use. For example:

```blood title="package.blood"
Dep {
    name: "seroni.data",
    source: .Git {
        url: "https://github.com/logres-io/seroni.git",
        rev: "cc2cefa7b7f49200755a514f8175dc8b6cc3e38c",
        path: "blood/data",
    },
    caps: [.Clock, .Fs, .Net, .Random],
}
```

A package that needs more than this does not compile. What the packages behind it may do is in `grants`. Read a new
grant before you accept it.

## Move to a newer Seroni

Put the newer commit in every line of `package.blood`, and use the same one for all of Seroni's packages. Then:

```sh
make lock     # says which grants are missing, a few at a time
make check
go run seroni.logres.io/go/fwcli/cmd/seroni@latest skills update
```

The last command updates the skill for coding agents, which can name things that an older commit does not have.

## Deploy a trial

Build one binary with `make build`. The environment sets the same names as `.env` and `.env.local`, with
`HTTP_PUBLIC=true` in a container. For example, each deployment runs:

```sh
./bin/work-orders sync --dry-run    # shows what would be sent
./bin/work-orders sync
./bin/work-orders
```

The platform must sign this application's tokens with RS256. Point the load balancer at `/health/ready`, and what
restarts the process at `/health/live`.
