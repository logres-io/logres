# Working rules for `logres` (`flowcatalyst-go`)

Read `CONVENTIONS.md` first — it is the binding contract for aggregates, `usecaseop`, `sqlc`, migrations (`internal/migrate/sql/`), typed IDs (`internal/ids/`), huma HTTP handlers, `api/openapi.lock.json`, and `uowseal`/`idconv` static analyzers.

## Brand, Dual-Prefix & Subtree-Split Guardrails

- **Module & binaries:** Go module `github.com/logres-io/logres`; binaries `cmd/logres` (`logres` CLI) and `cmd/logres-server` (`logres-server`); container images `ghcr.io/logres-io/{logres,logres-server,ingestor}`.
- **Dual env vars (`internal/envutil`):** Always read platform env vars via `envutil.Get`/`Or`/`Int`/`Bool`/`Lookup` so canonical `LOGRES_*` takes precedence and legacy `FC_*` / `FLOWCATALYST_*` continue to work with a one-time deprecation warning.
- **Dual webhook headers & field tokens:** Outbound webhooks dual-emit `X-Logres-{Signature,Timestamp,Client,Invocation}` alongside legacy `X-FlowCatalyst-*`; all SDK verifiers dual-read `X-Logres-*` → `X-FlowCatalyst-*`. Field-worker verifiers accept both `logres-field+jwt` and `fc-field+jwt`. Keep existing SQL table names unchanged.
- **Web & docs sites (`sites/web/`, `sites/docs/`):** Marketing (`logres.io`, `seroni.logres.io`) and Starlight docs (`docs.logres.io`) live under `sites/` and publish via `splitsh-lite` workflows (`.github/workflows/split-web.yml`, `.github/workflows/split-seroni-web.yml`, `.github/workflows/split-docs.yml`) to `logres-io/logres-web`, `logres-io/seroni-web`, and `logres-io/docs`. Internal operator/architecture docs remain in `docs/`.

## Key Architectural Rules

- **Use cases, commands & transactions (`internal/platform/*/operations/`, `pkg/fcsdk/usecaseop`):**
  - Keep transactions **out of reusable use cases**. Author reusable business operations as `usecaseop.Operation[C, E]` returning a `usecaseop.Plan[E]` (never opening or committing a transaction).
  - When **modifying existing platform use cases or adding new ones**, follow the composable-plan pattern:
    - Single-operation commands run directly via `usecaseop.Run(ctx, uow, op, cmd, ec)`.
    - Composite commands that do mapping/enrichment and invoke multiple use cases in one atomic transaction plan each sub-operation via `usecaseop.PlanOf(ctx, subOp, subCmd, ec)` (outer command owns coarse `Authorize`; use `usecaseop.PlanAuthorizedOf` if sub-authorization must also run), inspect intermediate results via `plan.Event()`, combine plans with `plan1.Merge(plan2, ...)`, and let `usecaseop.Run` commit everything in one transaction.
    - Reserve `usecaseop.TxOperation` / `usecaseop.RunTx` for commands that genuinely require mid-transaction SQL reads of uncommitted writes or custom non-event return structs; even inside a `TxOperation`, reuse standard `Operation`s via `usecaseop.PlanOf` + `usecaseop.ApplyScoped` rather than duplicating persistence logic.
- **Feature flags (`internal/platform/featureflag/`, `pkg/fcsdk/flags`, `clients/*/flags`):**
  - Value types are **strictly `BOOL` and closed `ENUM` ONLY** (never free-form string/int flags — prevent configuration creep).
  - Never overwrite runtime state (`killed`, `default_override`, `rules`, `ffg_client_overrides`) on code sync (`POST /api/applications/{appCode}/flags/sync`); omitted keys are marked `in_code = FALSE` ("Orphaned").
  - Every flag/override write MUST bump `ffg_app_revisions` and emit `SELECT pg_notify('fc_flags_changed', application_id)` inside the same committing transaction.
  - Delegated client overrides honour `X-On-Behalf-Of` only from service accounts, enforce `governance == CLIENT_MANAGED`, `locked == false`, and active client enablement in `app_client_configs`.
  - Keep `api/openapi.lock.json` and `tools/dump-spec/testdata/sdk-classification.golden` in sync (`make api-diff`), and regenerate downstream clients (`make sdk-generate`) when adding endpoints.
- **Unbounded tables & cleanup:**
  - Range-partition unbounded operational/audit/event/log tables on their timestamp and drop expired partitions rather than running unbounded `DELETE` sweeps.
- **Relational columns vs. JSONB:**
  - Promote fields used in `WHERE`, `ORDER BY`, joins, or tenant/app scoping to real indexed relational columns; keep `JSONB` for cohesive rule/payload documents only.
- **Synthetic (test / smoke) users (`iam_principals.synthetic`, `docs/synthetic-users.md`):**
  - Use `synthetic: true` (with `generatePassword: true` or via `fcdev synthetic-user create` / `/ui/users`) for non-human smoke/QA accounts on a dedicated owned non-SSO subdomain — never build custom `/smoke-login` bypasses or use unowned third-party domains.
  - Platform use cases enforce zero outbound email (invite, welcome, reset, forgot-password), forbid `ANCHOR` scope, forbid platform roles / `platform:*` permissions, and forbid `allApplications: true`; minted ID and access tokens emit `"synthetic": true` (omitted when false).
  - Generated passwords are 32 random URL-safe chars stored hashed only and returned once (`PopGeneratedPassword`, never logged or persisted in plaintext).
- **Verification before committing:**
  - `go test -race ./...` (plus `-tags=integration` for Postgres suites), `make analyze` (`uowseal` + `idconv`), `make vet`, `make api-diff`, and pinned `golangci-lint`.

## Internal Notes & Handoffs (`../flowcatalyst-notes`)

- **Do NOT commit handoffs, working plans, punch-lists, spikes, security-scan logs, or client-specific notes into `docs/`.** This repository is public (Apache-2.0); `docs/` is reserved for living architecture, operator, contributor, and feature documentation (and `docs/published/` for embedded platform docs).
- Write internal/working documents to the private sibling repository **`../flowcatalyst-notes`** (GitHub: `flowcatalyst/flowcatalyst-notes`, private):
  - `../flowcatalyst-notes/handoffs/` — cross-implementation handoff notes (Go ↔ Java/Rust/SPA/SDKs)
  - `../flowcatalyst-notes/client-specific/` — consulting-client or customer-specific rollout notes, comparisons, and audits
  - `../flowcatalyst-notes/plans-archive/` — working implementation plans, owner-ruling TODOs, bug-fix ledgers, and point-in-time security scan reports
  - `../flowcatalyst-notes/spikes/` — point-in-time spikes, benchmarks, and language comparisons
- **No client or customer names in public docs or examples:** never reference real customer/consulting-client organisations, internal mono-repos, or private deploy repos in `docs/`, comments, or fixtures — use neutral placeholders (e.g. `acme`).
