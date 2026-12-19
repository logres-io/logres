---
title: Status and maturity
description: Current release versions and status across the Logres platform, SDKs, libraries, and frameworks.
sources:
  - "go:docs/releasing.md"
  - "go: git tags (logres, typescript-sdk, laravel-sdk, java-sdk, go-sdk, rust-sdk, ingestor, ingestor-api, clients/fn-go, fn-ts-sdk, field-*)"
  - "go:.github/workflows/"
  - "go:docs/push-gateway-spec.md (Build status)"
  - "notes:spikes/function-runtime-decision-2026-10-25.md"
  - "go:docs/function-stability-contract.md"
  - "go:docs/published/60-functions.md"
  - "go:docs/published/80-ingestion.md"
  - "go:internal/functions/"
  - "go:ingestor/README.md"
  - "go:clients/*/README.md"
  - "go:clients/*/VERSION"
  - "fw:docs/STATUS.md"
  - "fw: git tags (v0.1.x to v0.15.0, go/v0.15.0, go/logres/v0.12.0, go/ui/v0.13.0, go/ui/fwui/v0.7.0, go/fwcli/v0.11.0, rust-v0.7.0)"
---

:::note[Updated 2026-12-15]
Checked against the live release tags and CI workflows. Everything is actively shipping pre-1.0,
with HTTP API compatibility guarded by the [wire contract](/concepts/api-surfaces/). Latest
releases as of **15 December 2026**: platform (`logres/v0.47.1`, `ingestor/v0.8.0`, `ingestor-api/v1.3.1`), SDKs
(`go-sdk v0.14.0`, `typescript-sdk v0.36.0`, `laravel-sdk v0.34.0`, `java-sdk v0.6.0`,
`rust-sdk v0.3.0`), function SDKs (`clients/fn-go v0.6.0`, `fn-ts-sdk v0.8.0`), field libraries (`field-ios v0.6.0`), and the Seroni application frameworks (Java `v0.15.0`,
`go/v0.15.0`, `go/logres/v0.12.0`, `go/ui/v0.13.0`, `go/ui/fwui/v0.7.0`, `go/fwcli/v0.11.0`,
Rust `rust-v0.7.0` across all 32 workspace crates, and TypeScript `@seroni/*` workspace packages).
:::

**Status values**

| Status | Meaning |
|---|---|
| **Built** | Implemented and covered by tests in its repository. |
| **Preview** | Partly built, or built but not yet released for general use. Expect changes. |
| **Parked** | Work stopped by decision. What exists stays in the repository but is not maintained toward a release. |
| **Planned** | Decided or designed, not built. |

## Platform

| Part | Status | Distribution | Notes |
|---|---|---|---|
| `logres-server`: API, identity, messaging pipeline (stream processor, dispatch scheduler, router, outbox processor, scheduled jobs) | **Built** | Container image `ghcr.io/logres-io/logres-server` (multi-arch, tagged with each `logres` release version and `latest`), or build from the platform repository's `Dockerfile` | First published with v0.17.0 |
| Queue backends: SQS FIFO, NATS JetStream, PostgreSQL | **Built** | Part of `logres-server` | The PostgreSQL queue is what `logres` uses |
| High availability (Redis leader election) | **Built** | Part of `logres-server` | `FC_STANDBY_ENABLED` |
| Identity: OAuth 2.0 / OIDC provider, federation, TOTP, email PIN, passkeys | **Built** | Part of `logres-server` | |
| Portal identities and portal apps | **Built** | Part of `logres-server` | |
| Field-worker identity (PINs, badges, device-bound tokens, impersonation) | **Built** | Part of `logres-server` | |
| Console at `/ui` (server-rendered, templ and Datastar) | **Built** | Part of `logres-server` | The only console. The older single-page console was removed; its old URLs redirect to `/ui` |
| Platform configuration and encrypted secrets | **Built** | Part of `logres-server` | |
| External secret references (`aws-sm://`, `aws-ps://`) | **Built** | Part of `logres-server` | AWS only; off unless `FC_SECRET_REFERENCE_ALLOW` is set |
| Definition export and import (JSON) | **Built** | Console | |
| MCP server (read only, 12 tools) | **Built** | Part of `logres-server` and `logres mcp` | |
| `logres` | **Built** | GitHub Releases of `logres-io/logres` (tag `logres/v0.47.1`), install scripts for macOS, Linux and Windows, `logres upgrade` | Linux archives are signed with cosign; macOS and Windows archives are not code-signed |

## Functions

| Part | Status | Distribution | Notes |
|---|---|---|---|
| Function runner, WebAssembly (Go, Rust) and JavaScript (TypeScript) | **Built** | Part of `logres-server` (`FC_FUNCTIONS_ENABLED`) and `logres` | Runs on the wazero engine everywhere today |
| Java functions in the ingestor runtime | **Built** | Ships with the ingestor runtime | Public routes, per-function metrics and a readiness check are not built for Java functions |
| Function trace logs (runner and Java functions) | **Built** | Part of the platform and runtimes | |
| wasmtime engine for deployed runners | **Parked** | | Amended 2026-11-17: deployed runners stay on wazero. If it is taken up, it is a separate Rust-only runner behind the same contract; nothing is built |
| workerd (V8) engine for JavaScript functions that need it | **Planned** | | Added only when a function declares it needs it |
| Function stability contract | **Preview** | Document | Its "in force" statements describe the code today. Its "proposed" items (a describe-document version, a JavaScript-environment number, declaring each function SDK 1.0, the support window, `requires.ops`) are not built and await a decision |

## Ingestion and push

| Part | Status | Distribution | Notes |
|---|---|---|---|
| Ingestion, platform side (definitions, versions, sets, leases, runtime API, console pages) | **Built** | Part of `logres-server`, behind `FC_INGESTION_ENABLED` | |
| Ingestion traces | **Built** | Platform and ingestor runtime | |
| Ingestor runtime (Java 25, Apache Camel) | **Built** | GitHub Release `ingestor/vX.Y.Z` (runtime jar with a SHA-256 checksum) and the container image `ghcr.io/logres-io/ingestor` | v0.8.0; `logres` downloads the released jar unless it finds a locally built one |
| Ingestor API (`ingestor-contract`, `ingestor-extension`, `function-api`: what Java functions and runtime extensions compile against) | **Built** | Git tag `ingestor-api/vX.Y.Z`; nothing is published, a build installs the API from the tag | v1.3.1; released only when the API changes, separately from the runtime |
| Push from a framework service (Go, Java, TypeScript and Rust: `PUSH` outbox rows, topic rules, tickets, the rules-and-keys sync; a service hosts no streams) | **Built** | With the frameworks | Rust workflows publish no progress push |
| Push gateway in `logres-server` | **Preview** | Part of `logres-server` (`FC_PUSH_ENABLED`) | Built: subscribing, streams, ticket verification, authentication (session, bearer, field tokens with their application's topics only, single-use device proofs), revocation, CORS, per-application limits and pause, publishing from applications (outbox `PUSH` rows with instant wake-up, `POST /api/push/batch`), rules and ticket-key sync, the console's Push pages, `PUSH` rows in the Go, TypeScript, PHP, Java and Rust SDKs, the framework services' publishing through it. **Not built yet:** portal users as subscribers, a snapshot cursor from the gateway; not yet deployed or load-tested as a separate service |

## Platform SDKs

| SDK | Status | Distribution | Latest |
|---|---|---|---|
| Go | **Built** | Go module `github.com/logres-io/go-sdk` (on the Go module proxy) | v0.13.0 |
| TypeScript | **Built** | Tags on the public repository `logres-io/typescript-sdk`, built `dist/` included | v0.35.0 |
| PHP / Laravel | **Built** | Tags on the public repository `logres/laravel-sdk` | v0.33.0 |
| Java | **Built** | GitHub Packages (`https://maven.pkg.github.com/logres-io/logres`), artifact `io.logres:logres-sdk`; versions before 0.0.30 exist only as `java-sdk/vX.Y.Z` tags | v0.5.0 |
| Rust | **Preview** | Git tag `rust-sdk/v0.3.0` (not published to crates.io; `publish = false`): `logres-sdk = { git = "https://github.com/logres-io/logres", tag = "rust-sdk/v0.3.0" }` | 0.3.0 |
| Python | **Preview** | Not published; first milestone (an async client) only | untagged |

:::caution
On 2026-11-10 neither `@logres/sdk` (npm) nor `logres/laravel-sdk` (Packagist) could
be found in the public registries. Install them from their GitHub repositories by tag until a
registry release is confirmed.
:::

## Function SDKs

| SDK | Status | Distribution | Latest |
|---|---|---|---|
| Go (`clients/fn-go`) | **Built** | Go module `github.com/logres-io/logres/clients/fn-go`, tags `clients/fn-go/vX.Y.Z` | v0.6.0 |
| TypeScript (`@logres/fn`) | **Built** | Tags on the public repository `logres-io/fn-ts-sdk`; not on npm (the package is still marked private) | v0.8.0 |
| Rust (`logres-fn`) | **Built**, not released | Use from a checkout | 0.0.0, untagged |
| Java (function API, `function-api`) | **Built** | Part of the ingestor API, tag `ingestor-api/vX.Y.Z` (a function build installs it from the tag; not on a registry) | v1.3.1 |

## Field libraries

| Library | Status | Distribution | Latest |
|---|---|---|---|
| `@logres-io/field-js` | **Built** | Install from git: `github:logres-io/field-js#vX.Y.Z` | v0.6.0 |
| `@logres-io/field-react-native` | **Built** | Install from git: `github:logres-io/field-react-native#vX.Y.Z` | v0.7.0 |
| `field-android` (`io.flowcatalyst:field-android`) | **Built** | GitHub Packages (`https://maven.pkg.github.com/logres-io/logres`) | v0.7.0 |
| `clients/field-ios` (Swift package; modules `FlowCatalystFieldCore` and `FlowCatalystField`) | **Preview** | Released as 0.5.0 to `logres-io/field-ios` (Swift Package Manager). Tested in CI (Linux, macOS and an iOS build) and run on the iOS simulator; not run on a physical device | v0.5.0 |

## Application frameworks and UI (Seroni)

| Part | Status | Distribution | Latest |
|---|---|---|---|
| Java framework (`io.logres:seroni-*`) | **Built** (pre-release) | GitHub Packages, `https://maven.pkg.github.com/logres-io/seroni`; import `seroni-bom` or inherit `seroni-app-parent` | `v0.15.0` (12 consolidated Maven modules + `seroni-testing` plain JAR, `seroni-errorprone`, checked-SQL Maven plugin; Vert.x 5; linear `App.create` -> `Boot` API; Error Prone guardrails). Do not use v0.1.0 (partly uploaded) or v0.1.3 (its publish failed) |
| Go framework | **Built** (pre-release) | Go module `seroni.logres.io/go` | `go/v0.15.0`; `seroni.logres.io/go/logres` is `go/logres/v0.12.0` (`go-sdk` v0.14.0); `seroni` CLI (`seroni.logres.io/go/fwcli`) is `go/fwcli/v0.11.0` (supports Go, Java and Rust via `seroni new --lang`) |
| Go server-rendered UI (`go/ui`, `go/ui/fwui`) | **Built** | Go modules `seroni.logres.io/go/ui` and `seroni.logres.io/go/ui/fwui` | `go/ui/v0.13.0`; `go/ui/fwui/v0.7.0` |
| Java server-rendered UI (`seroni-ui`, JTE) | **Built** | With the Java framework (`v0.15.0`) | `v0.15.0` |
| `@seroni/ui`, `@seroni/api-runtime` and `@seroni/push` | **Built** | Not published; link by path from a checkout of the Seroni repository | `@seroni/push` is the push reader core (the field libraries carry copies of it); `@seroni/ui/push` keeps lists and records current over push |
| Rust framework (32 workspace crates `rust/crates/seroni-*`, plus `cargo-seroni`) | **Built** (pre-release) | Git tags `rust-vX.Y.Z` on `https://github.com/logres-io/seroni` (not on crates.io; depend via `git = "https://github.com/logres-io/seroni", tag = "rust-v0.7.0"`) | `rust-v0.7.0` — full peer capability parity alongside Go and Java: foundation, PostgreSQL & migrations, Redis, locks, object stores, write path/outbox, HTTP/OpenAPI, auth & field workers, platform integration (13-category `sync` + `register_sync_on_boot`), push, server-rendered UI & themes, tracing, data protection, MCP, long-running operations, durable workflows, process managers, client lifecycle, metering, mail, doclinks, checked SQL in `seroni new --lang rust`, and all 17 coding-agent skills |
| TypeScript framework (`@seroni/*`) | **Preview** | 17 workspace packages in `ts/` on `https://github.com/logres-io/seroni` (not yet published to npm) | Dual-runtime Bun (`Bun.serve` + `Bun.SQL`) and Node (`uWebSockets.js` + `postgres.js`), Kysely typed SQL, ML-DSA-65/OIDC, `SKIP LOCKED` outbox |

**Still planned or pending platform release** for the frameworks (everything else from the 3 December
2026 rulings — durable timers, tracing, signed and multipart object-store uploads, MCP tools,
long-running operations, client lifecycle, data protection, and the framework halves of metering,
outbound mail and document links — is now built across Go, Java and Rust):

- **Platform halves pending next platform release:** outbound mail delivery and limits, metering
  ledger and usage statements, platform-side trace context pass-through, and application-scoped MCP
  tokens / agent registration.
- **Not yet built in the frameworks:** the React Native app type in `seroni new`, migration management
  (`migrations.md`), and the cache module.

The rule for what belongs to the platform versus the framework is on
[What the framework is](/framework/#platform-or-framework-where-a-capability-lives).

Within the frameworks, a few edges still differ by language (for example, the `platform-config`
admin section is Java-only, while the push host (the gateway's log, relay and hub, and multi-application
hosts) is Go-only, for the gateway; per-client secrets via the `platform` secrets driver are built in Go, Java and
Rust). The framework's own [status page](/framework/status/) tracks this capability by capability.

## Known gaps worth knowing before you adopt

- **MySQL and MariaDB outbox relays are new.** `logres outbox` reads PostgreSQL or MySQL 8.0+ / MariaDB
  10.6+, and `logres-server` reads PostgreSQL, MySQL, MongoDB or SQLite (`FC_OUTBOX_BACKEND`). The MySQL
  path has had far less use than PostgreSQL.
- **The push gateway has not yet run as a separate deployed service**; it is built and tested, with a load and isolation test still to come (see above).

## To be confirmed

These could not be settled from the repositories alone:

- the intended registry channel for the TypeScript and Laravel SDKs (their READMEs show
  `npm install` and `composer require`, but neither package is in the public registry);
- when the Rust SDK, the Rust function SDK, the Python SDK and the UI packages will be published;
- the owner's ruling on the proposed parts of the function stability contract.
