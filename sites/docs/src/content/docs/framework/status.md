---
title: "Framework status"
description: "What is released, how to get it, what is built in each implementation, and the known gaps."
sources:
  - "fw:docs/STATUS.md"
  - "fw:docs/handover.md"
  - "fw:docs/implementation-plan.md"
  - "fw:.github/workflows/publish.yml"
  - "fw:scripts/release-go.sh"
  - "fw:scripts/release-rust.sh"
  - "fw:docs/contracts/go-build.md"
  - "fw:docs/contracts/rust-build.md"
  - "fw:scripts/release-ts.sh"
  - "fw:ts/packages"
  - "fw: git tags v0.1.0 to v0.21.0, ts-v0.1.0 to ts-v0.5.0, rust-v0.9.0 to rust-v0.13.0, go/v0.18.0 to go/v0.22.0, go/logres/v0.17.0, go/logres/v0.18.0, go/ui/v0.14.1, go/ui/fwui/v0.12.0, go/ui/fwui/v0.12.1, go/fwcli/v0.14.0, go/fwcli/v0.15.0 to go/fwcli/v0.15.3, go/fwcli/v0.16.0, go/fwcli/v0.17.1, go/v0.1.0 to go/v0.8.1, go/logres/v0.1.0 to go/logres/v0.6.0, go/ui/v0.1.0 to go/ui/v0.10.0, go/ui/fwui/v0.1.0 to go/ui/fwui/v0.4.0, go/fwcli/v0.1.0 to go/fwcli/v0.5.0, rust-v0.1.0"
  - "fw:rust/Cargo.toml"
---

This page summarises the latest released versions of the Go, Java, Rust and TypeScript frameworks, which
capabilities are built in each peer implementation, and the current known limits.

## Released

| Artifact | Latest release | Where it is published |
|---|---|---|
| Java framework (12 consolidated Maven modules, `seroni-bom`, optional `seroni-app-parent`, `seroni-testing`, `seroni-errorprone`, checked-SQL Maven plugin) | **v0.21.0** | Maven Central (group `io.logres`; with `io.logres:logres-sdk` 0.9.1), and GitHub Packages (`https://maven.pkg.github.com/logres-io/seroni`) |
| Go core module (`seroni.logres.io/go`) | **go/v0.22.0** | Go module proxy |
| Go server-rendered UI (`seroni.logres.io/go/ui`) | **go/ui/v0.14.1** | Go module proxy |
| Go platform integration (`seroni.logres.io/go/logres`) | **go/logres/v0.18.0** | Go module proxy |
| Go server-rendered UI wiring (`seroni.logres.io/go/ui/fwui`) | **go/ui/fwui/v0.12.1** | Go module proxy |
| `seroni`, the application template and skills CLI (`seroni.logres.io/go/fwcli`) | **go/fwcli/v0.17.1** | Go module proxy (`go run seroni.logres.io/go/fwcli/cmd/seroni@latest new [--lang go\|java\|rust\|ts]`) |
| Rust framework crates (32 workspace crates `rust/crates/seroni-*`, plus `cargo-seroni`) | **rust-v0.13.0** | Git tags `rust-vX.Y.Z` on `https://github.com/logres-io/seroni` (not on crates.io) |
| TypeScript framework (43 `@seroni/*` packages, one version for all) | **ts-v0.5.0** | One tarball per package on the GitHub release of the tag `ts-vX.Y.Z` (on no npm registry) |

Use Java `v0.1.1` or later (**do not use `v0.1.0`**: its upload is incomplete). From `v0.4.0`, Java
uses 12 consolidated Maven modules, Vert.x 5 on virtual threads (Jetty removed), the linear
`App.create` -> `Boot` -> `Running<T>` API, `seroni-testing` as a plain test JAR, and embedded
PostgreSQL 18 (zero Docker required). Java and Go are tagged separately and are not feature-identical
(see below). Java artifacts are on Maven Central from v0.20.0 (earlier versions are on GitHub Packages
only and need a token with `read:packages`); see [Getting started](/framework/getting-started/).

**Not published to registries:**

- The Nuxt UI packages (`@seroni/ui`, `@seroni/api-runtime`, `@seroni/push`): link
  by path from a checkout of the framework repository.
- Rust framework crates (`rust/crates/seroni-*`): released by git tag (**`rust-v0.13.0`**) on
  `https://github.com/logres-io/seroni` rather than crates.io (`publish = false` stays on
  every crate by design; depend via `git = "https://github.com/logres-io/seroni", tag = "rust-v0.13.0"`,
  or use `[patch."https://github.com/logres-io/seroni"]` for a local checkout). See
  [the Rust build contract](/framework/specs/rust-build/).
- TypeScript (`@seroni/*`): released by git tag (**`ts-v0.1.0`**) as one tarball per package on the
  GitHub release, not on npm. A service names each package by its tarball's URL, for example
  `"@seroni/core": "https://github.com/logres-io/seroni/releases/download/ts-v0.1.0/seroni-core-0.1.0.tgz"`;
  `seroni new --lang ts` writes those dependencies. Since `ts-v0.2.0` the release has the server-rendered
  UI packages too (`@seroni/views`, `@seroni/kit`, `@seroni/i18n`, `@seroni/theme`, `@seroni/ui`,
  `@seroni/admin-ui`).

## What is built

No language is "the reference framework": the written contracts and shared conformance vectors are the
authority, and **Go, Java, TypeScript and Rust are equal peer implementations** held to them. Go currently
has the most use internally (and the platform's `/ui` console is built on `go/ui`). Rust spans 32 workspace
crates. TypeScript spans 43 `@seroni/*` workspace packages in `ts/packages/*` (plus `examples/orders-demo`
and the server-rendered `examples/orders-demo-ui`) and runs on both Bun (`Bun.serve` + `Bun.SQL`) and Node
(`uWebSockets.js` + `postgres.js`), with container-aware multi-core HTTP clustering (`serveCluster` /
`runCluster`), isolated background workers (`runIsolatedWorker` / `BackgroundWorker`) and a bounded
`CpuWorkerPool` (`createCpuPool`) for CPU-bound offload.

**Experimental:** there is a port to the pre-alpha language Blood, without numbered releases. Do not use it in
production. [Seroni on Blood](/framework/blood/) says what works, and its
[known gaps](/framework/blood/known-gaps-reference/) what does not.

**Experimental:** TypeScript applications can also be compiled to a native binary with
[Perry](https://perryts.com), on the Node adapters with `node:http`. This is for evaluation, not a
supported target: with Perry 0.5.1665, one application with JSON routes, validation, health checks,
metrics and PostgreSQL reads gave the same answers as on Node. Other features are untested. Bundle
first, because Perry does not compile Kysely directly:

```sh
bun build src/main.ts --target=node --conditions=node --outdir dist --external uWebSockets.js
npx @perryts/perry@0.5.1665 compile dist/main.js -o dist/myapp
```

| Area | Go (`go/v0.22.0`) | Java (`v0.21.0`) | TypeScript (`ts-v0.5.0`) | Rust (`rust-v0.13.0`, 32 crates) |
|---|---|---|---|---|
| Linear Declare -> Build lifecycle, configuration, secrets, `Context`, health, background loops, metrics | Built (`go/fw`, `go/config`, `go/secrets`) | Built (`seroni-core`) | Built (`@seroni/core`, `@seroni/secrets`, `@seroni/runtime` workers/clustering) | Built (`seroni-core`, `seroni-secrets`) |
| Compile-time guardrails | Built (`seronivet`: 9 `go vet` analyzers incl. `auditdata` & `versioncheck` + NilAway) | Built (`seroni-errorprone`: 6 Error Prone checkers incl. `AuditDataCheck` + `@CheckReturnValue` + NullAway via `seroni-app-parent`) | Strict erasable ESM TS (`strict`, `exactOptionalPropertyTypes`, branded types, sealed `Valid`/`Authorized`/`Committed`/`AuditSpec` tokens) | Built (`deny(unsafe_code)` + strict Clippy lints + typestate `Valid`/`Authorized`/`Committed`) |
| PostgreSQL, Redis, migrations | Built (`pool.login-timeout` is Java only) | Built (`seroni-data`) | Built (`@seroni/db`, `@seroni/redis`, `@seroni/runtime-bun` `Bun.SQL`, `@seroni/runtime-node` `postgres.js`) | Built (`seroni-db` on `sqlx`, `seroni-redis`) |
| Locks (memory, database, Redis) and funnels | Built | Built (`seroni-core`, `seroni-data`) | Built (`@seroni/locks`: memory, PostgreSQL, Redis, `lockGate`, funnels) | Built (`seroni-locks`: memory, `postgres`, `redis`) |
| Object stores (memory, folder for `local` and `test` only, S3) | Built (with signed URLs, streaming, listing, multipart) | Built (`seroni-core`, `seroni-http`, `seroni-objectstore-s3`; with signed URLs, streaming, listing, multipart) | Built (`@seroni/objectstore`: memory, folder, S3, signed URLs, routes) | Built (`seroni-objectstore`: memory, folder, S3; signed URLs, streaming, listing, multipart, `routes`) |
| Write path: use cases, optimistic locking, events and audit rows into the outbox, load phase, joining a caller's transaction | Built | Built (`seroni-data`) | Built (`@seroni/usecase`: `UseCaseRunner`, `run`/`runDecision`/`runJoined`, `OutboxWriter`) | Built (`seroni-usecase`: `UseCases`, `Plan`, `OutboxModule`, `OutboxWriter`, `DispatchJob`, `ModuleStep`) |
| Checked SQL | Built (`sqlfw` tool, `sqlc` + optional `go-jet`) | Built (`seroni-sql`, `seroni-sql-maven-plugin`; Zonky embedded PostgreSQL 18, no Docker) | Built (`@seroni/db` Kysely typed SQL via `createKysely`/`execKysely`) | Built (`sqlx` compile-time macros + `.sqlx/` + `cargo seroni sql prepare\|check` + `PgTimestamptz`/`PgDate`) |
| Per-client settings | Built | Built (`seroni-data`) | Built (`@seroni/client-settings`) | Built (`seroni-client-settings`) |
| [Feature flags](/framework/core/feature-flags/) (memory, database, Redis, platform) | Built | Built (`seroni-core`, `seroni-data`, `seroni-http`, `seroni-logres`) | Built (`@seroni/flags`: memory, PostgreSQL, Redis, platform) | Built (`seroni-flags`, `seroni-admin`, `seroni-logres`) |
| [Durable timers](/framework/core/events-and-outbox/#durable-timers): a dispatch job held until `scheduledFor` and bounded by `expiresAt` | Built | Built (`seroni-data`) | Built (`@seroni/usecase`: `createDispatchJob` with `scheduledFor`/`expiresAt`) | Built (`seroni-usecase`: `scheduled_for`, `expires_at`) |
| [Tracing and logging](/framework/core/tracing-and-logging/): spans, OTLP exporter, log fields, `tracing-capture` flag | Built (platform trace pass-through pending) | Built (`seroni-core`, optional `seroni-logging-logback`; without push trace context, log settings, or profiling) | Built (`@seroni/trace`: spans, W3C `traceparent`, OTLP exporter, log fields; `jsonLogger`/`textLogger` in `@seroni/core`) | Built (`seroni-trace`: W3C `traceparent`, task-local spans, `OtlpHttpExporter`, `log_fields`, `TRACING_CAPTURE_KEY`) |
| [MCP tools for agents](/framework/web/mcp-tools/): typed operations as tools over bearer auth with rate limiting | Built | Built (`seroni-http`) | Built (`@seroni/mcp`) | Built (`seroni-mcp`: `McpTool::for_operation`, `McpServer`, RFC 8707) |
| [Long-running operations](/framework/core/long-running-operations/): run record, bounded resumable steps, `202` and read/cancel routes, progress pushes, end event, repair loop, UI progress component | Built (`go/longrun`, `go/logres`, `go/ui/fwui`) | Built (`seroni-data`, `seroni-logres`, `seroni-ui`) | Built (`@seroni/longrun`, `@seroni/logres`, `@seroni/ui` `LongRuns`, `@seroni/kit` long-run component) | Built (`seroni-longrun`, `seroni-ui` long-run component) |
| [Durable workflows](/framework/core/workflows/): explicit state machines (`TxState`, `ExternalState`, `WaitState`), typed signals, timeouts & loops, deterministic Mermaid diagrams synced as platform `Process` definitions, repair loop, admin UI & live milestone stepper | Built (`go/workflow`, `go/workflow/workflowadmin`, `go/logres`, `go/ui/fwui`, `adminui`, `seronivet` `workflowdet`) | Built (`seroni-data`, `seroni-logres` — supports both standard services and standalone **JVM Functions** via `Workflows.forFunction` + `WorkflowSink.direct`) | Built (`@seroni/workflow`, `@seroni/logres`, `@seroni/admin` and `@seroni/admin-ui` workflows section, `@seroni/ui` `Workflows`) | Built (`seroni-workflow`) |
| [Process Managers](/framework/core/process-managers/): event-driven state machines, dynamic multi-key correlation, out-of-order `DEFER_IF_MISSING`, join barriers, Scenarios with per-client flow overrides & safe draining, deterministic Mermaid `stateDiagram-v2` + choreography | Built (`go/process`, `go/logres` `ProcessManagerClient` + `DeclareProcessManagers`; platform coordinator & Console Runs/Scenarios in `flowcatalyst-go`) | Built (`seroni-logres` `ProcessManagerSpec`, `ProcessDecision`, `toDescribeEntryJson` for JVM Functions on the ingestor runner) | Built (`@seroni/process`) | Built (`seroni-process`) |
| [Data protection](/framework/core/data-protection/): field-level encryption with a key per client, unloggable value type, blind index, key rotation, cryptographic erasure | Built (`go/protect`) | Built (`seroni-core`) | Built (`@seroni/protect`) | Built (`seroni-protect`: `ProtectedField`, `ProtectedValue`, `Protector`) |
| Metering, outbound mail, document links, [client lifecycle](/framework/core/client-lifecycle/) | Built (`go/metering`, `go/mail`, `go/doclinks`, `go/clientlifecycle`, `go/logres`) | Built (`seroni-data`, `seroni-logres`) | Built (`@seroni/metering`, `@seroni/mail`, `@seroni/doclinks`, `@seroni/client-lifecycle`) | Built (`seroni-metering`, `seroni-mail`, `seroni-doclinks`, `seroni-client-lifecycle`) |
| Money, currency and units of measure | Built (`go/measure`) | Built (`seroni-core`) | Built (`@seroni/measure`) | Built (`seroni-measure`) |
| HTTP server, typed operations and OpenAPI 3.1, SPA serving, rate limiting, concurrency limits, HTTP client + circuit breakers | Built | Built (`seroni-http`, Vert.x 5 + virtual threads; `RedisRateLimiter` in `seroni-data`) | Built (`@seroni/http` with concurrency limits, `@seroni/schema`, `@seroni/openapi` with the `openapi` command, `@seroni/ratelimit`, `@seroni/httpclient`, `@seroni/runtime`) | Built (`seroni-http` on Axum, `seroni-openapi-derive`, `seroni-ratelimit`, `seroni-httpclient`) |
| Sessions and login (backend-for-frontend, platform OIDC), admin shell and pages | Built | Built (`seroni-http`, `seroni-data`) | Built (`@seroni/auth`: JWT/JWKS, ML-DSA-65, PKCE, cookie/DB/Redis sessions, `authRoutes`; `@seroni/admin`, `@seroni/admin-ui`) | Built (`seroni-auth`, `seroni-admin`, `seroni-logres`) |
| Field-worker authentication (DPoP) | Built | Built (`seroni-http`, `seroni-data`) | Built (`@seroni/auth`: `FieldTokens`, ES256 DPoP proofs, replay stores) | Built (`seroni-auth`: RFC 9449 ES256 DPoP) |
| Push to clients: `PUSH` outbox rows delivered by the platform's push gateway, topic rules, tickets, the rules-and-keys sync (a service hosts no streams) | Built | Built (`seroni-data`) | Built (`@seroni/push-server`) | Built (`seroni-push`) |
| Push host (log, relay, hub, `postgres` and `redis` drivers, multi-application) | Built in Go, for the platform's gateway only | **Not built** | **Not built** | **Not built** |
| Platform integration: definition sync, dispatch and scheduled-job receivers; a delivery's [context data](/framework/logres/receivers/#context-data) (2026-12-10) | Built (`go/logres`) | Built (`seroni-logres`) | Built (`@seroni/logres`: `PlatformClient.sync`, `Receivers`, `onDispatchNamed`, `runDispatchOnce`, `contextData`/`contextValue`) | Built (`seroni-logres`: 13-category `sync`, `SyncCommand`, `register_sync_on_boot`, receivers) |
| Per-client secrets from the platform (`platform` secrets driver) | Built (`go/logres`) | Built (`seroni-logres`) | Built (`@seroni/logres` `platformSecretStore`) | Built (`seroni-logres`) |
| `platform-config` admin section and page | Not built | Built | The operations only (`platformConfigAdmin` in `@seroni/admin`), no section or page | Not built |
| Partitioned tables (range partitions created ahead, retention, health check) and operators-only admin section | Built (`go/partitions`) | Built (`seroni-data`) | Built (`@seroni/partitions`, `@seroni/admin`) | Built (`seroni-partitions`, `seroni-admin`) |
| Operators-only admin sections and operators-only admin area | Built | Built | Built (`@seroni/admin`, `@seroni/admin-ui`) | Built (`seroni-admin`) |
| Client-managed roles in definitions | Built | Built | Built (`@seroni/logres`) | Built (`seroni-logres`) |
| Application's own copy of the server-rendered kit (`look.Look`) | Built | **Not built** | Built (the `Look` interface of `@seroni/views`; `kitLook` is the kit's) | **Not built** |
| Server-rendered UI (templ / JTE / Rust `seroni-ui` and Datastar) with design tokens & per-client themes | Built (`go/ui`, `go/ui/fwui`), optional | Built (`seroni-ui`), optional | Built (`@seroni/views` with `h()` and Datastar, `@seroni/kit`, `@seroni/theme`, `@seroni/ui`, `@seroni/admin-ui`), optional | Built (`seroni-ui`: 100 components / 382 fixtures, Datastar SSE, 164 design tokens & themes, `PushLive`), optional |
| i18n for server-rendered pages | Built (`go/ui/i18n`) | Built (`seroni-ui`) | Built (`@seroni/i18n`) | Built (`seroni-i18n`) |
| Service scaffolding (`seroni new`) and coding-agent skills | Built (`seroni new`; 18 skills) | Built (`seroni new --lang java`; 18 skills) | Built (`seroni new --lang ts`, from `go/fwcli/v0.14.0`) | Built (`seroni new --lang rust`; 18 skills) |
| Test fixtures & browser end-to-end kit | Built (`go/fwtest`; zero Docker) | Built (`seroni-testing` plain JAR; zero Docker) | Built (`@seroni/testing`: `FakeClock`, `deterministicIds`, `acquireTestPostgres`/`createIsolatedDatabase`, `acquireTestRedis`, `TestClient`) | Built (`seroni-test`: per-test PostgreSQL 18 + Redis via URL or Testcontainers) |

Server-rendered pages (templ on Go, JTE on Java, typed `h()` on TypeScript, `seroni-ui` on Rust, all with
Datastar) are the default
front end; the shared Nuxt UI package is the second option. Either is a choice an application makes.
See [Framework UI](/framework/ui/overview/).

## In progress and open

- **Push through the gateway.** A service in every language writes `PUSH` rows and the platform's gateway
  holds the streams. The push host (log, relay, hub, multi-application) lives only in the Go module, for
  the gateway. Long-running operations and workflows publish their progress pushes the same way in every
  language. See [Push](/framework/web/push/).
- **Rust distribution and remaining parity items.** All 32 Rust crates (`rust/crates/seroni-*`) and
  `cargo-seroni` are released by git tag (`rust-v0.13.0`, consumed via
  `git = "https://github.com/logres-io/seroni", tag = "rust-v0.13.0"`, not crates.io).
  Remaining Rust differences: pre-built server-rendered admin page builders (`adminui`) and the
  `PlatformFlags` driver remains Go/Java-only for now.
- **TypeScript distribution.** The `@seroni/*` packages are tested in CI on both Bun and Node 24 against
  PostgreSQL 18, Redis and the shared conformance vectors. `ts-v0.5.0` has 43 packages, the server-rendered
  UI packages among them. The one TypeScript difference left
  is the `platform-config` admin page (the operations are built).
- **Per-client secrets from the platform** have not been run against a real platform. The admin section for them is Java only.
- **Not verified against a real platform and real browsers in every combination.** The tickets
  trial service ran against a local platform in Go. A second replica and browsers other than
  Chromium have not been exercised for the end-to-end kit.
- **Sessions keep no platform token.** A signed-in person's roles and permissions are those at
  sign-in; a role change or deactivation takes effect at the next sign-in, at most the absolute
  session timeout (default 8 hours) later. A revalidation option is planned.
- **The platform must be reachable at the issuer URL.** `auth.issuer` is both the browser-facing URL
  and the one the application calls; a separate internal URL is not supported.
- **Platform halves of newer capabilities.** The framework's halves of metering, outbound mail, and
  document links are built in Go (`go/v0.8.1`, `go/logres/v0.6.0`), Java (`v0.7.0`), and Rust
  (`rust-v0.1.0`: `seroni-metering`, `seroni-mail`, `seroni-doclinks`); the platform's halves are built in the
  platform repository and ship with the next platform release.
- **Cache** is not started.

## Things to know

- Receivers are at-least-once. A dispatch handler can run twice for one job; make it idempotent
  (`DispatchDelivery.once` helps). See [Receivers](/framework/logres/receivers/).
- The framework does not deliver the outbox. The platform's outbox processor does.
- PostgreSQL only. Redis is standalone only, and the Redis lock driver is not Redlock.
- Configuration is read once at start-up. There are no external config stores and no hot reload.
- The HTTP layer has no TLS termination, HTTP/2, WebSockets or multipart. Response compression is off
  until switched on in code (brotli and gzip; gzip only in Java). CORS is off
  unless `http.cors.allowed-origins` is set, and never allows credentials.
- Sessions over plain HTTP are allowed only when `APP_ENV` is `local` or `test`; start-up fails
  otherwise.
- Checked SQL needs no Docker in Java (`seroni-sql-maven-plugin` uses Zonky embedded PostgreSQL 18
  automatically) or Go (`sqlfw` uses embedded PostgreSQL 18 with `sqlc`).
- Definition validation is stricter than the platform's: lowercase segments and six-field cron.

## Where the specifications and the code differ

The [specifications](/framework/specs/core/) are written before the code and can lag it. The pages
of this section were checked against the code. The known differences are recorded in the
framework repository's status notes, chiefly: Java `v0.4.0` replaced the older `AppBuilder`/`Module`
graph with linear `App.create`/`Declarer`/`Boot`/`Running<T>` assembly and consolidated its Maven
artifacts into 12 modules on Vert.x 5; the Java push module follows the Go build's contract text with
Java's names; `Datastar.stream` takes a callback in the Java code; and a few server-rendered UI
details settled in the build. Where a capability page and a specification differ, the page is right.
