---
title: "Browser end-to-end kit"
description: "Testing a single-page application in a real browser against its real backend: Playwright, a test sign-in provider, the strict content security policy monitor, control endpoints and axe."
sources:
  - "fw:seroni-testing/src/main/java/io/logres/seroni/auth/E2eLauncher.java"
  - "fw:ui/packages/ui/src/e2e"
  - "fw:examples/orders-demo/src/test/java/io/logres/seroni/examples/ordersdemo/OrdersE2e.java"
  - "fw:go/examples/orders-demo/e2e"
  - "fw:go/examples/orders-demo/ordersweb/e2e.go"
  - "fw:go/Makefile"
  - "fw:ui/apps/orders/e2e"
  - "fw:ui/apps/orders/playwright.config.ts"
  - "fw:ui/apps/tickets/playwright.config.ts"
  - "fw:ui/apps/gallery/playwright.config.ts"
---

Some failures only happen when a real browser talks to the real backend: the sign-in round trip, a strict Content Security Policy (CSP) that blocks an inline script, an accessibility problem in the rendered page. The kit runs Playwright against the application itself, on an embedded PostgreSQL and a test sign-in provider, with the strict CSP on.

For example, this is a whole spec. Every test gets the CSP monitor as `csp`, and the page is checked with axe:

```ts title="ui/apps/orders/e2e/axe.spec.ts"
import { axeViolations } from "@seroni/ui/e2e";
import { expect, freshData, openPage, test } from "./fixtures.ts";

test("the list is accessible", async ({ page, csp }) => {
  await freshData();
  await openPage(page, "/orders", "Orders");
  expect(await axeViolations(page)).toEqual([]);
  await csp.expectClean();
});
```

`csp.expectClean()` fails on a CSP violation, a console message about the policy, a request to another origin or an uncaught page error.

The kit has two halves. Nothing here touches a developer's database or port 8080.

| Half | Where | What it gives |
|---|---|---|
| Java | `E2eLauncher` in `seroni-testing` (test-scoped JAR) | the test OIDC provider with your client registered, the standard control endpoints, the `READY` handshake, orderly shutdown |
| TypeScript | `@seroni/ui/e2e` (`ui/packages/ui/src/e2e`) | `defineE2eConfig`, the CSP monitor (`test`), the control client, `openPage`, `fetchJson`, `axeViolations` |

:::caution[SPA-focused kit]
The TypeScript half is consumed from a framework checkout through a `link:` dependency; only the Java half is published. The steps below use a Java backend and a Nuxt UI SPA. [On the Go framework](#on-the-go-framework) shows the Go backend.
:::

## When to write a browser test, and when not to

Write a browser test for what only a browser shows: a journey (sign in, open the list, change a record, sign out), the CSP, and axe. Keep the suite to a few journeys. Business rules, permissions and client isolation belong in the faster use-case and HTTP tests on [Testing](/framework/testing/testing/), because a browser test that repeats them is slow and fails for unrelated reasons.

Playwright starts the backend through the launcher, then each test resets the data and chooses who signs in through the **control endpoints**, a small HTTP server on a second port that only tests use.

```mermaid
flowchart LR
  PW[Playwright test] -->|reset, sign-in-as| CTL[Control port]
  PW -->|drives Chromium| APP[Application port]
  CTL --> L[Launcher]
  L --> APP
  L --> OIDC[Test sign-in provider]
  L --> PG[(PostgreSQL)]
  APP -->|sign-in redirect| OIDC
```

## Adding it to an application: five steps

### 1. The package script

Add `@playwright/test` and `@axe-core/playwright` as dev dependencies (the peer dependencies of `@seroni/ui`), then this script:

```json title="package.json"
"e2e": "vite build && node node_modules/@seroni/ui/src/e2e/cli.ts playwright test"
```

`vite build` writes the SPA into the module's `web/dist`, and Maven copies it into the classes, so the backend serves the build you just made. Run Playwright through the kit's `cli.ts`, not your own `playwright` binary: with the kit linked, two copies of `@playwright/test` in one process fail with `did not expect test.beforeEach() to be called here`. Every Playwright subcommand works the same way, for example `cli.ts playwright show-trace trace.zip`; in code, use `runPlaywright(args)` or `playwrightCliPath()`.

The orders and tickets apps are workspace members and use plain `vite build && playwright test`; an application outside the workspace needs the form above.

### 2. The configuration

For example, `playwright.config.ts`:

```ts title="ui/apps/orders/playwright.config.ts"
import { defineE2eConfig } from "@seroni/ui/e2e";

export default defineE2eConfig({
  port: 4392,
  control: 4393,
  backend: {
    module: "examples/orders-demo",
    mainClass: "io.logres.seroni.examples.ordersdemo.OrdersE2e",
  },
});
```

The two ports are yours, free of 8080 and 15432 and of the other applications':

| Ports | Taken by |
|---|---|
| 4391 | the gallery |
| 4392, 4393 | orders (the Java and Go orders suites share them, so run one, then the other) |
| 4394, 4395 | tickets |
| 4396, 4397 | another application on the kit |
| 5173 to 5176 | Vite's dev servers |

`defineE2eConfig` sets the following:

| Setting | Value |
|---|---|
| Workers | one (the tests share one database) |
| Timeout | 30 s per test (`timeout` changes it) |
| Browser, trace | Chromium; trace kept on failure |
| Web server | builds with `./mvnw test-compile` (`MAVEN_ARGS=-o` for offline), runs the launcher, waits up to five minutes for `GET /control/ready` |
| Environment | the control port in `FC_E2E_CONTROL_PORT`, for the fixtures |

### 3. The launcher

For example, a class with `main` in the application's test sources, with `seroni-testing` on the test classpath. This is `OrdersE2e`, shortened:

```java title="OrdersE2e.java" {1-2,7-9,11-14}
E2eLauncher e2e = E2eLauncher.start(args, "orders-web");
PostgresFixture pg = e2e.own(PostgresFixture.start());
FakePlatform platform = e2e.own(DemoPlatform.start());
e2e.signInAs(E2eLauncher.person("orders-demo:clerk", "Ada Lovelace"));

Map<String, String> env = e2e.environment();
env.put("DATABASE_INSTANCES_MAIN_URL", pg.jdbcUrl());
// ... the application's own entries
AppOptions options = AppOptions.builder()
    .configDirectory(Path.of("config")).environment(env).build();
e2e.own(OrdersWeb.start(options));

e2e.endSessions(() -> pg.execute("DELETE FROM fw_session"))
    .control("/control/reset", q -> {
      pg.execute("TRUNCATE order_lines, orders, outbox_messages CASCADE");
      return "ok";
    })
    .serve();
```

The calls do the following:

| Call | What it does |
|---|---|
| `start(args, clientId)` | reads `<app-port> <control-port> [<public-origin>]`, starts the provider, registers the client with the redirect `<origin>/auth/callback`; sign-out lands on the SPA's `/signed-out` |
| `start(args, clientId, clock)` | the provider follows a clock your suite moves (the tickets suite does) |
| `environment()` | a fresh map: `APP_ENV=test`, `HTTP_HOST`, `HTTP_PORT`, `AUTH_ISSUER`, `AUTH_CLIENT_ID`, `AUTH_CLIENT_SECRET` (blank), `AUTH_PUBLIC_BASE_URL`; add the database and platform |
| `own(resource)` | closes it on shutdown, last first, then the provider |
| `control(path, handler)` | registers `/control/<path>`; the handler gets the decoded query and returns the `200` body; an exception becomes a `500` with its message, which the TypeScript client puts in its error; any method is accepted |
| `serve()` | starts the control server, prints `READY`, waits; the JVM's shutdown hook closes everything |

The third `start` argument is the origin the browser sees when something else fronts the backend (the Vite dev server). The blank `AUTH_CLIENT_SECRET` keeps the run independent of the developer's machine: `APP_ENV=test` still reads `config/secrets.local.yaml`, and a real `auth.client-secret` there would make the client confidential and fail every sign-in with `LOGIN_FAILED`. An environment variable beats every file, and a blank secret means a public client ([Sessions and login](/framework/web/sessions-and-login/)). If you build the environment without `environment()`, set `AUTH_CLIENT_SECRET` to the empty string yourself.

### 4. The fixtures

For example, `e2e/fixtures.ts` re-exports what the specs use and adds your roles and helpers:

```ts title="e2e/fixtures.ts"
import {
  control, expect, fetchJson, openPage, signInAs as signIn, test,
} from "@seroni/ui/e2e";

export { control, expect, fetchJson, openPage, test };
export const CLERK = "orders-demo:clerk";

export async function signInAs(...roles: string[]): Promise<void> {
  await signIn({ roles });
}

export async function freshData(): Promise<void> {
  await control("/control/reset");
  await signInAs(CLERK);
}
```

### 5. The specs

The spec at the top of this page is one. Run the suite with `pnpm e2e`, and add a spec per journey. Start each from `freshData()`, so no test depends on another's data.

## The standard control endpoints

`E2eLauncher` serves these for every application, and `@seroni/ui/e2e` has the client for each:

| Endpoint | Effect | TypeScript |
|---|---|---|
| `/control/ready` | `200 ready`; the web server's probe | (used by `defineE2eConfig`) |
| `/control/sign-in-as?roles=a,b&name=&client=&sub=` | the next sign-in is that person; with neither `client` nor `sub`, a person of no client (`person(roles, name)`), otherwise one client's user (`person(roles, name, client, sub)`) | `signInAs({ roles, name, client, sub })`, `switchTo(page, who)` |
| `/control/provider-down?value=true` | the provider answers 503 | `providerDown(true)` |
| `/control/authorize-error?value=access_denied` | the provider refuses the next sign-ins (empty value: normal) | `authorizeError(code)` |
| `/control/end-sessions` | registered by `endSessions(action)`: delete every session, as an expiry would | `endSessions()` |

Everything else (truncate and seed, moving a clock, playing the platform's part) is yours: register it with `control(...)` and call it with `control(path)`.

```ts
await control("/control/platform-reads?value=403"); // a POST
const ready = await control("/control/ready", "GET"); // a read
```

## The CSP monitor

`test` is Playwright's `test` with an automatic `csp` fixture, installed before any page script runs. A request to another origin is a failure, except the top-level navigation to the loopback sign-in provider that the round trip needs. For an application with no backend (the gallery), `createTest()` builds the strict variant, in which no request may leave the origin:

```ts
import { createTest } from "@seroni/ui/e2e";

export const test = createTest();
```

## On the Go framework

The TypeScript half is the same. The backend half is a subcommand of the application: the Go orders demo runs the embedded PostgreSQL 18, the Go test identity provider `authtest.Provider`, the standard control endpoints and the orders' own.

```bash
orders-demo e2e <app-port> <control-port> [--dist <dir>] [<public-origin>]
```

Its configuration (`go/examples/orders-demo/e2e/playwright.config.ts`) is `defineE2eConfig` with the web server replaced by that command, which sets `AUTH_CLIENT_SECRET` to the empty string for the reason in step 3.

```bash title="from the seroni checkout"
make -C go e2e-orders
```

That builds the SPA and the launcher, then runs the shared orders suite against it. Read the first caution below before you run it.

:::caution[`make -C go e2e-orders` names a path that does not exist]
The target runs `node_modules/@flowcatalyst/ui/src/e2e/cli.ts`, but the package is `@seroni/ui`. Until the Makefile is fixed, run the Makefile's steps yourself with `@seroni/ui` in that path.
:::

See also [Testing](/framework/testing/testing/).

## What is tested, and what is not

| Covered by | What |
|---|---|
| `E2eLauncherTest` | the endpoints over a real socket, the claims, closing order |
| `ui/packages/ui/test/e2e-kit.test.ts` | the configuration, the control client, the monitor's classifier, the Maven and Java commands |
| the orders and tickets suites | the integration proof, running on the kit |

Not covered: browsers other than Chromium, a real platform, more than one worker, and npm publishing of `@seroni/ui/e2e`.

## Common mistakes

| Mistake | What goes wrong | Instead |
|---|---|---|
| Running your own `playwright` binary | two copies of `@playwright/test`; `did not expect test.beforeEach() to be called here` | run it through the kit's `cli.ts`, as in step 1 |
| A real `auth.client-secret` in `config/secrets.local.yaml` | the test client turns confidential; every sign-in fails with `LOGIN_FAILED` | build the environment with `environment()`, or set `AUTH_CLIENT_SECRET` to the empty string |
| Running the Java and Go orders suites together | they share ports 4392 and 4393 | run one, then the other; for your own application pick a free pair, never 8080 or 15432 |
| Tests that depend on each other's data | one worker and one database, so order matters | start each test from your reset endpoint (`freshData()`) |
| Repeating business-rule tests in the browser | slow, and they fail for unrelated reasons | write them as use-case tests; see [When to write a browser test](#when-to-write-a-browser-test-and-when-not-to) |
