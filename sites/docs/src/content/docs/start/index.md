---
title: "Getting started"
description: "Run Logres locally in 5 minutes and build your first event, sign-in flow, function, and business service."
sources:
  - "go:docs/releasing.md (Published artifacts; Java SDK (GitHub Packages))"
  - "go:README.md (Quick start)"
  - "go:cmd/logres"
---

Run the entire Logres platform on your laptop in five minutes — API, sign-in, event router,
web console, function runner, and embedded PostgreSQL — from a single binary (**`logres`**) with no
Docker and no cloud setup.

Follow these hands-on tutorials to go from an empty terminal to working events, sign-in, functions,
and a full service.

## The path

| Tutorial | You will | Time |
|---|---|---|
| [Install and run logres](/start/install-logres/) | Install the local platform, start it, and sign in to the console. | 5 minutes |
| [Your first event, end to end](/start/first-event/) | Declare an event type and subscription in code, publish through the outbox, and receive a signed webhook. | 20 minutes |
| [Sign users in with Logres](/start/sign-in-users/) | Add OIDC sign-in to your web app with customer roles right in the token. | 20 minutes |
| [Your first function](/start/first-function/) | Scaffold, run, and deploy a serverless function locally. | 15 minutes |
| [Your first service on the framework](/start/first-service/) | Build a complete business service with the application framework (Go, Java, or Rust). | 30 minutes |

Start with the first two in order — after that, jump straight to whatever you want to build next.

## Pick a language

Code samples come in synced tabs for **Go, Java, TypeScript, PHP (Laravel)**, and **Rust**. Pick
your language once and the whole site remembers it.

| SDK | Install |
|---|---|
| Go | `go get github.com/logres-io/go-sdk@v0.13.0` |
| Java | `io.logres:logres-sdk:0.5.0` from GitHub Packages (`https://maven.pkg.github.com/logres-io/logres`) |
| TypeScript | `npm install github:logres-io/typescript-sdk#v0.35.0` (`@logres/sdk`) |
| PHP (Laravel) | Composer VCS from `logres/laravel-sdk` (`^0.33`) |
| Rust | `logres-sdk` `0.3.0` (git dependency on the platform repository, tag `rust-sdk/v0.3.0`) |

See the [SDK overview](/sdks/) for the full feature matrix.

## Three terms to know

- **Application**: your software as Logres knows it — owning its event types, roles,
  subscriptions, and service account.
- **Event**: a business fact ("order placed"), saved once and routed to every matching subscriber.
- **Dispatch job**: one tracked delivery to one endpoint, with retries, ordering, and full history.

Want the big picture first? Start with [What is Logres](/overview/what-is-logres/).
