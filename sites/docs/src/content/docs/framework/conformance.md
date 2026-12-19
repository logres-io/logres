---
title: "Conformance"
description: "How the Go, Java, TypeScript and Rust frameworks are kept behaving the same: shared test files of inputs and expected outputs that every implementation's tests read. What that lets a team do (move a service between languages, run mixed replicas), what is covered and where it stops."
sources:
  - "fw:conformance/README.md"
  - "fw:go/internal/conformance"
  - "fw:go/internal/conformance/shared-files.txt"
  - "fw:go/Makefile (go-sync-shared)"
---

Seroni exists in four languages: Go, Java, TypeScript and Rust. They are not four different
frameworks with a family likeness. They are meant to be **interchangeable**: a service written in
one language can take over another's database, and the platform cannot tell which language wrote a
row. This page explains how the framework makes that true, and what it lets you do. It is written
for someone evaluating the framework; you do not need it to build a service.

## Why the languages would drift apart

Four codebases written from one written specification do not stay the same on their own. Each
author reads a sentence a little differently. A column ends up `NULL` in one language and an empty
string in another, a SQL statement gains a space, an error comes back with a different code. Nobody
notices until months later, when a consumer of an event chokes on the difference, or when two
replicas in different languages both believe they hold the same lock.

So the framework does not rely on the written specification alone. It keeps **conformance test
files**, which the framework's own code and documents call **vectors**. A vector is a file of cases:
each case is an input and the exact output expected for it. The test suites of Go, Java, TypeScript
and Rust all read the same files and compare their own output with the expected one. "The same rows,
the same ids, the same configuration rules" is then a test that fails in CI, not a promise in a
document.

No language is "the reference framework". The written specifications and the committed vectors are
the authority, and each implementation is held to them.

## What it means for a team using the framework

- **You can move a service between languages without a data migration.** The outbox rows, the
  migration history in `fw_schema_history`, the lock tables, the ids and the per-client settings
  rows are checked to be the same, so the new implementation reads and writes the old one's database
  as it is.
- **You can run replicas in different languages side by side during a move.** They send the same
  lock statements to PostgreSQL and the same scripts to Redis, so they exclude each other correctly.
  They verify the platform's signed deliveries by the same rules, so a delivery accepted by one is
  accepted by another. You can move one replica at a time.
- **The rest of the system does not notice.** The platform and the consumers of your events see the
  same outbox rows. API clients see the same error responses and, for the applications that check
  it, the same OpenAPI document. Operators set the same environment variables, because configuration
  names and parsing are part of the vectors.

## Where it stops

- **A capability one language does not have yet** has nothing to compare in that language.
  [Framework status](/framework/status/) lists what each language has.
- **Not every vector has a reader in every language yet.** Each vector file says which
  implementations compare against it; where one does not, the file says so. The table
  [below](#what-the-vectors-cover) gives the areas, and the
  [conformance vectors reference](/reference/conformance-vectors/) lists every file.
- **Wording that is not part of the contract.** Where the text of an error message is not fixed by
  the specification, the vector records sample text without comparing it, so messages may be worded
  differently between languages. The error code and status are still compared.

## How it works

The written specification comes first. The vectors turn its rules into cases, and each language's
tests compare against the vectors in CI. A mismatch fails the build until either the implementation
or the specification (and with it the vector) is corrected.

```mermaid
flowchart LR
  C[Written specification] --> V[(conformance/ files:<br/>JSON, SQL, Lua)]
  V -- compares --> GT[Go tests in CI]
  V -- compares --> JT[Java tests in CI]
  V -- compares --> TT[TypeScript tests in CI<br/>Bun & Node]
  V -- compares --> RT[Rust tests in CI]
```

The diagram shows one set of files read by four test suites. The files live in the `conformance/`
directory at the root of the framework repository.

## What the vectors cover

| Directory | Covers |
|---|---|
| `tsid/` | Ids (TSIDs): decoding, the canonical text form, prefixes, the millisecond layout |
| `config/` | Configuration: environment variable names, value parsing, whole scenarios (sources in order, every problem reported, collisions) |
| `commands/` | The `list` and `config-schema` commands: the exact text and JSON they print |
| `sql/locks/`, `lua/locks/`, `migrations/` | The lock statements and scripts, and the `fw_schema_history` rows a migration set writes |
| `sql/outbox/`, `outbox/` | The outbox `INSERT` and the rows stored for events, dispatch jobs (with durable timers), audit entries, usage and `PUSH` rows |
| `usecase/` | The use-case runner: the order of phases, the result, events, audit rows, stored rows, conflicts and joined runs |
| `workflows/` | The record a durable workflow run leaves |
| `process/` | A process manager's diagram and graph |
| `settings/` | Per-client settings |
| `flags/` | Feature-flag key rules and evaluation |
| `partitions/` | Partition names and bounds per interval and key |
| `secrets/` | The `env` secret store: which variable holds which secret |
| `protect/` | Data protection: sealed text, equality-index values, key rings |
| `ratelimit/` | Rate-limit decisions and the rate-limit middleware (the `429` response and headers) |
| `httpclient/` | The HTTP client's circuit breaker and the requests it writes |
| `receivers/`, `flowcatalyst/` | The signature check on platform deliveries, the dispatch and scheduled-job endpoints, the context a handler receives, the requests the definition sync sends |
| `http/`, `openapi/` | Error responses, the SPA fallback, OpenAPI documents |
| `auth/`, `field/` | Sign-in failure navigation, token spelling; field access tokens and DPoP proofs |
| `admin/` | Navigation, configuration and platform-read sections of the admin shell |
| `push/` | Topics, tickets, the stream's exact bytes, replay and reset |
| `i18n/`, `ui-theme/` | Catalog lookup, plurals, locale resolution; design-token values and client themes |
| `objectstore/`, `document-links/` | Object-store key rules; document link secrets and parsing |
| `mail/`, `mcp/`, `filesign/` | Outbound mail messages; MCP resource URIs; which file signatures are trusted |
| `client-lifecycle/` | Client lifecycle transitions and the gate's answers |
| `measure/` | Money and units: the ISO 4217 and unit tables, decimal arithmetic, every rounding mode, money allocation, unit conversions, packaging, pricing, error codes |

## For framework contributors

The rest of this page is for people who change the framework itself. An application built on the
framework never writes or updates vectors.

### How a vector is compared

| What | Compared as |
|---|---|
| JSON values (payloads, rows) | Parsed values: key order and whitespace are free, values are exact. A JSON document carried inside a string (an event's `data`, an audit row's `operationData`) is parsed and compared the same way |
| Text files under `sql/` and `lua/` | Exact bytes, whitespace included, because they are the statements and scripts every implementation sends to the server. They have no trailing newline |
| OpenAPI documents under `openapi/` | Exact bytes, so a client generated from one implementation's document matches another's |
| Generated values (times, ids) | Pinned: vectors use fixed clocks and fixed ids. Where a value cannot be pinned, the vector says how it is checked |
| An error's wording that the contract does not fix | Recorded (for example as `messageJava`) and not compared |
| An allowed difference | Recorded in the vector with its reason, so every difference between implementations is deliberate and visible |

Newer vectors open with `description` (the setup and how to read each `expect`) and `howToRun`
(what a runner in another language does with a case).

### Where vectors come from

Several older vector suites are regenerated from the Java test suite in update mode, from the root
of the framework repository:

```sh
(cd java && ./mvnw -q verify -Dconformance.update=true)
git diff conformance/     # review against the specification, then commit
```

Other vectors are written directly from the specification (push, partitions, the circuit breaker,
feature-flag evaluation, several written by a short script independent of any implementation) or
generated by Go or platform tools (`field/`, `outbox-push.json`). Whichever way a file is produced,
the change is reviewed in `git diff conformance/` against the written specification before it is
committed.

Go cannot embed a file from outside its own module, so the SQL statements, Lua scripts and
migrations it sends are kept as copies inside the Go packages. The list is
`go/internal/conformance/shared-files.txt`. Refresh the copies with:

```sh
make -C go go-sync-shared
```

A test compares each copy with the shared file.

### Adding a vector

1. Settle the rule in the written [specification](/framework/specs/core/) first.
2. Add the input and expected output to `conformance/` (by hand, or with a generator or an
   update-mode test), review `git diff conformance/` against the specification, and commit it.
3. Make each implementation that has the capability pass against the committed vector.

### Common mistakes

| Mistake | What goes wrong | Instead |
|---|---|---|
| Updating a vector without checking the specification | A generator or update-mode run writes whatever the code produces now, bugs included | Review `git diff conformance/` against the specification before committing |
| Working around a wrong vector in one language | The languages drift apart again, now with a test that hides it | Fix the vector and every implementation together |
| Editing a Go copy of a shared SQL statement or script | The copy is refreshed from the shared file and compared with it, so the edit fails or is lost | Change the shared file |

The normative description of each area is its [specification](/framework/specs/core/). The list of
vector files is in the [conformance vectors reference](/reference/conformance-vectors/), and the
history is recorded in [ADR 0049](/decisions/0049-conformance-java-writes-others-compare/).
