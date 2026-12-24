---
name: verify
description: Verify Logres console and API changes in a real browser, against a throwaway instance
---

# Verify Logres UI/API changes

The console is server-rendered (`internal/ui`, templ + Datastar) and served by the binary under `/ui`. There is no
separate frontend build: rebuild and restart to see a change. After editing a `.templ` file run `make ui-generate` first.

A change with no page and no HTTP behaviour (a library, a script) is verified by its own tests or by running it; skip the
browser part.

## Launch a throwaway instance

An instance on :8080 (embedded PostgreSQL on :15432) is probably the owner's. Do not stop it, and do not test against it.
Start another one from the changed code, with its own `HOME`, so that it cannot touch the owner's credentials or
database:

```bash
go build -o "$SCRATCH/logres" ./cmd/logres
mkdir -p "$SCRATCH/home"
env -i PATH="$PATH" HOME="$SCRATCH/home" TMPDIR="$SCRATCH/home" "$SCRATCH/logres" start \
  --api-port 18081 --metrics-port 19091 \
  --embedded-db-port 25433 --embedded-db-path "$SCRATCH/home/pg" --pid-file "$SCRATCH/home/pid" \
  --functions=false --ingestor=false --push=false
```

- Check that the ports are free first (`lsof -nP -iTCP:18081 -sTCP:LISTEN`).
- It is up when `GET /health` answers 200, about 8 seconds on a new database.
- Leave out the `=false` flag of a subsystem you are testing, and give it a free port (`--functions-port`,
  `--ingestor-port`).
- Stop it by its own process id with SIGTERM. Never `pkill` by name.

A platform with an application and service accounts in place is `scripts/e2e-platform.sh` (`docs/e2e-platform.md`).

## Sign in

`admin@flowcatalyst.local` / `DevPassword123!`, created on a new embedded database. Two steps: fill
`input[type=email]`, Enter, wait for `input[type=password]`, fill, Enter. It lands on `/ui/dashboard`.
Without a session every page redirects to `/ui/auth/login?redirect=…`.

For API calls with the session cookie, unsafe methods also need `Sec-Fetch-Site: same-origin`, or the answer is
`403 CROSS_ORIGIN_REQUEST`. A page's own `fetch` sends it. A bearer token does not need it.

## Drive

There is no Playwright in the repository. Install `playwright-core` in the session scratchpad and use system Chrome:
`chromium.launch({ channel: "chrome", headless: true })`. Print `console` errors and warnings, and take screenshots.

| What | Selector |
|---|---|
| list toolbar, filter popover | `.fc-table-toolbar`, `.fc-filter-popover` |
| rows, and the link that opens one | `table tbody tr`, `table tbody tr a` |
| detail panel | `aside.fc-drawer` (`#et-drawer` on event types) |
| confirmation or form dialog | `dialog.fc-dialog[open]` |
| messages | `#flash-stack` |
| sidebar groups | `#fc-nav-btn-messaging`, `#fc-nav-btn-identity-access`, … |

Worth driving when a list or its detail changed:

- A row's link opens the drawer and changes the URL to `/ui/<module>/<id>`; that URL opened directly shows the same.
  Escape closes it and restores the list's URL.
- A filter changes the table, the URL and the badge together, and leaves the search box alone.
- A form that the server refuses shows its message on the field; a changed form asks before it is discarded.
- A narrow screen (390 wide) and the dark theme, when markup or styles changed.

Datastar applies a body only when the status is 200, so an expected error is a 200 with a message in it. A non-200 shows
the general message: look at the server's log.

`docs/ui/README.md` has the conventions and what was verified page by page.

## Report

Say what you drove and saw, and what you did not. Remove the scratch home when you are done.
