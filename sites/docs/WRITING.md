# Writing these docs

This is the style guide for the documentation. The site is Astro Starlight: pages are Markdown, or MDX when a page uses components.

## Page front matter

```md
---
title: Publish events with the outbox
description: One sentence that says what the reader gets. It is used for search and link previews.
sources:
  - go:pkg/fcsdk/outbox
  - go:docs/wire-contract.md
---
```

- `title` and `description` are required in practice.
- `sources` is optional but recommended. List the files, specifications or code paths the facts on the page come from. Prefix with `go:` (platform repository) or `fw:` (framework repository) where that helps. It is metadata for maintainers and is not shown to readers.
- Stub pages carry a `:::note[Planned]` aside. Remove it when you write the page.

## Language tabs

Samples in more than one language use synced tabs. Picking a language once selects it on every page. Use the `LangTabs` component, which is `<Tabs syncKey="lang">`. The tab labels must be exactly **Go, Java, TypeScript, PHP, Rust, Python**. Tabs appear in that order, so Go is the first tab wherever a page has a Go sample. A page leaves out languages it has no sample for. `pnpm check` fails on a tab out of order.

````mdx
import { TabItem } from '@astrojs/starlight/components';
import LangTabs from '../../../components/LangTabs.astro';

<LangTabs>
  <TabItem label="Go">
    ```go
    client.Outbox().Add(ctx, event)
    ```
  </TabItem>
  <TabItem label="TypeScript">
    ```ts
    await client.outbox.add(event);
    ```
  </TabItem>
</LangTabs>
````

The calls above are illustrative, not the real API.

The framework pages use the same `lang` key (Go, Java, TypeScript, Rust), so the choice carries over between SDK pages and framework pages.

On a framework page the reader chooses the language once, in the header, or by clicking a tab in any code block; the choice applies to every block on every page. A block whose tabs all open with a code block is drawn as **code tabs**: the language strip is the top of the code frame. A block whose tabs open with text hides its strip, so the section reads as one language. Write code tabs (see [Code first](#code-first)). Either way, do not write "select the Java tab" on a framework page, and keep prose outside the tabs true for all supported languages. Do not list supported languages (e.g. "in Go and Java" or "in Go, Java and Rust") in shared prose or intros; the reader has already selected a language in the header.

Blood is experimental and has no tabs: its pages are in `src/content/docs/framework/blood/`. Take their samples from the
starter of `seroni new --lang blood` or from `blood/examples/orders`, and compile them as you show them. A `title` that begins
with `orders/` names a file of that example.

For a section or aside that applies only to one language (or a subset of languages), wrap it in `<LangOnly lang="TypeScript">` (or a space-separated list such as `<LangOnly lang="Go Rust">`) so readers viewing another language do not see it in the page or table of contents.

### Cloud tabs

Operations pages use a second synced family, `CloudTabs` (`syncKey="cloud"`), with labels **AWS, Google Cloud, Generic**.

```mdx
<CloudTabs>
  <TabItem label="AWS">Use SQS FIFO queues and Secrets Manager.</TabItem>
  <TabItem label="Google Cloud">Use NATS JetStream and a mounted secrets file.</TabItem>
  <TabItem label="Generic">Use the Postgres-backed queue and environment variables.</TabItem>
</CloudTabs>
```

`pnpm check` fails if a `LangTabs` or `CloudTabs` block uses any other label.

## Code first

The framework guide pages lead with code. Text gives the context and the reason, in short
sentences; the examples carry the rest. A page must read like a reference you work from, not a
book, an article or an essay. The model page is
[Write path](src/content/docs/framework/core/write-path.mdx).

**Page shape.** Two or three sentences say what the capability is for. Then a complete, real
example (from an example application, not invented), as code tabs. Then the sections.

**Section shape.** The same rhythm every time:

1. one to three sentences: what it is and when you need it;
2. "For example," and the code;
3. one or two sentences on the key line, or what the code does not show;
4. where it helps, a second, smaller example (one to six lines) for a variation;
5. a link to the page that covers the neighbouring topic, instead of explaining it here.

Give the reason in a clause ("so a loaded order cannot be inserted by mistake"), not a paragraph.
A list of rules or mistakes is a table. Write to the reader ("you"), and prefer several small
examples to one long one plus prose.

**Code tabs.** In a `<LangTabs>` block, every tab opens with its code block. A sentence or two of
language-specific notes may follow the code inside the tab.

**`<Why />`** (`src/components/Why.astro`) answers "why is it done this way?" without arguing it on
every page. It is a "why?" pill after a sentence; pointing at it shows a card that goes when the
pointer leaves. With no content it gives the design arc, [code that reads top to
bottom](src/content/docs/framework/principles.md), and links to it: use that whenever the answer is
"because nothing is hidden" (no ORM, no container, no interceptor, no thread-local, results as
values). Give it a `title` and one to three sentences of its own when the reason is specific, and an
`href` when the reason has a fuller home. Write it on the same line as the end of the sentence it
explains, with inline text only: a `<Why>` that starts a line becomes a block of its own
(`pnpm check` refuses it).

**`<Deep summary="...">`** (`src/components/Deep.astro`) folds text away. Use it rarely: if a
paragraph is worth writing, it is usually worth showing, and if it is not, cut it. It suits an
optional aside a reader may skip whole, such as a migration note. Leave a blank line after the
opening tag, and never put a heading inside.

**Showing code.** On a fence:

- `title="orders/usecases.go"` names the file the example comes from;
- `{30-34}` highlights the lines that matter, and the sentence after the code points at them;
- `collapse={1-12}` folds lines (imports, boilerplate) behind an "n collapsed lines" bar, so an
  example can stay complete and still read as its key lines.

Prefer a complete example with folded imports over a fragment with `// ...`.

**Reference pages.** Exhaustive material (every builder, every failure case, full signatures)
goes on a `-reference` page beside the guide, linked from the section it belongs to.

**The check.** `pnpm check` runs `scripts/check-shape.mjs` on framework pages outside `specs/`
(reference and meta pages excepted):

- the first code block comes within 70 lines of text, which leaves room for the plain-words
  opening and a short "when to use it";
- every `<LangTabs>` tab opens with code;
- no line of code is wider than 84 columns (a tab counts four), so code fits the column without
  a sideways scroll and clear of the Copy button: break long signatures and calls the way the
  language's formatter allows, and put a long comment on the line above;
- for a reader of each language, code is at least 20% of the page (overview pages excepted).
  Table rows do not count against it. Do not move an explanation into a table to pass the check:
  a table is for lookups, and reasoning belongs in sentences. A ```text or
  unlabelled fence counts as text, so a list put in a code box does not help; a diagram is
  neither;
- no section has more than 160 words of text without a code block or a table (overview pages
  excepted).

Pages not converted yet are listed in `scripts/shape-baseline.json`. Take a page off the list when
you convert it (the check fails until you do), and never add one.

## Asides

Use Starlight asides for status and warnings:

```md
:::note[Preview]
This SDK is not published yet.
:::

:::caution
Do not re-serialise the body before verifying the signature.
:::
```

Use `note` for status ("planned", "preview", "parked"), `tip` for shortcuts, `caution` for things that go wrong, and `danger` for security and data loss.

## Diagrams

Write diagrams as Mermaid code fences. They render client-side and follow the light and dark theme.

````md
```mermaid
flowchart LR
  App[Application] -->|writes| Outbox[(Outbox)]
  Outbox --> Platform[Platform]
  Platform --> Consumer[Consumer webhook]
```
````

Keep diagrams small. Say in the text what the diagram shows, because search does not index diagram text.

Every diagram gets a button (top right, or a click on the diagram) that opens it in a dialog the size of the
window, where the reader can zoom and drag it. That helps with a diagram the column makes small; it is not a
reason to draw a large one.

## Interactive components

Vue components live in `src/components/`. Use them only where they add real value, mount them with `client:visible`, and always give the page a static fallback (a table or code block) so it works without JavaScript and stays searchable. The TSID decoder on `reference/identifiers` is the reference example.

## Generic examples only

Pages are written for any team adopting Logres. Do not name customers, customer applications or customer infrastructure. Use generic names: "an order service", "a warehouse application", "a customer ERP". `pnpm check` fails the build if a name from the private deny-list appears in the content (see "Private names" in `README.md`). If a word is a legitimate false positive (for example "mercury" as an English word), add an entry to `scripts/name-allowlist.json` or put `<!-- name-check-allow: mercury -->` on the same line.

## Writing for people as well as for agents

Pages are read by developers who are new to Logres and by coding agents. Both need the same
thing: not only *what* the API is, but *why* it exists, *when* to use it (and when to use something
else), and *what goes wrong*. A page that lists types and options and stops there is a reference card,
and it leaves the reader to guess the judgement calls. Write the judgement down.

### The shape of a capability page

Not every page needs every part, but a framework or SDK capability page should cover these, roughly in
this order:

1. **The problem, in plain words.** Open with one or two paragraphs that say what goes wrong without
   this capability, using a concrete situation ("a service runs as three replicas, so a nightly export
   runs three times"). Do not open with type names, and do not add a meta "This page explains..."
   filler sentence when the opening paragraph and headings already introduce the topic.
2. **When to use it, and when not to.** List the situations it is for. Then list the near misses: the
   things it looks like it is for but is not, and what to use instead, with the reason. A table of
   *You want to / Use instead / Why* works well.
3. **How it works.** The mental model a reader needs to predict its behaviour: the moving parts, what
   happens on failure, what is guaranteed and what is not. A small Mermaid diagram helps when there is a
   sequence or a flow; say in the text what it shows.
4. **Setting it up and using it.** The language tabs. Before each block, say in a sentence
   what the step is for and when you need it. After it, say what to do with the result.
5. **Choosing between options.** Wherever there are drivers, modes or settings, say which one is the
   default choice and when to pick another, with the trade-off.
6. **Common mistakes** (or caveats). Specific, from the code, the specification or the tests: what
   people get wrong and what happens when they do. Not generic advice.
7. **Testing**, **Not built** and the link to the specification, as today.

### Style

- Write full sentences. Introduce a term before using it, in words, then use the code name:
  "a **lease** (the time a holder keeps the lock without renewing it)".
- Explain internal vocabulary or leave it out. Readers do not know what an "owner ruling", a "vector",
  "byte for byte" or a milestone name means; say what it means for them ("a Java replica and a Go replica
  share one budget, so you can migrate one replica at a time").
- Dates of decisions belong in the specifications and the decision records, not in reader pages.
- Keep the facts exact: real type names, defaults, limits and error names, verified against the code.
  Adding explanation never means rounding off a number or inventing an API. An illustration that is not
  a framework API (plain SQL showing a pattern, for example) says so.
- Each section should make sense on its own, because search results and agents often land in the middle
  of a page. Prefer descriptive headings ("Choosing a lease length") to labels ("Leases").
- Prefer a few sentences of reasoning to another table. Tables are for lookups (options, limits, error
  codes), not for explanations.

## The docs repository

The site is the `logres-io/docs` repository: Astro 7 with Starlight, Pagefind search, Mermaid and a few Vue
components. Use `pnpm`. It only reads the platform and framework repositories, which sit next to it on disk
(`FC_PLATFORM_DIR` points at the platform checkout, default `../flowcatalyst-go`).

| Path | What it is |
|---|---|
| `src/content/docs/` | The pages, in ten sections: `overview`, `start`, `concepts`, `platform`, `guides`, `sdks`, `framework`, `reference`, `operations`, `decisions` |
| `src/site-map.mjs` | The page tree: every page is an entry here. It drives the stub scaffolder and `llms.txt` |
| `src/nav.mjs` | The navigation, built from the site map: the products in the header (Platform, Ingestion & Functions, Frameworks, SDKs), each product's second row, and the sidebar a page shows. The build fails on a page of the site map that is in no sidebar |
| `src/routeData.ts` | Keeps only the current sidebar on each page, and the previous and next links inside it |
| `src/components/` | `LangTabs.astro`, `CloudTabs.astro` (synced tabs) and Vue components such as `TsidDecoder.vue` |
| `src/components/overrides/` | The site's own header, sidebar, theme switch and page title, in place of Starlight's |
| `src/styles/redesign.css` | Type, colour, the header, the sidebar, the page column and code blocks. `custom.css` keeps the diagram and widget styles |
| `scripts/` | `generate.mjs` and `generate/*.mjs` (generators), `check-*.mjs` (checks), `scaffold-stubs.mjs` |
| `sources.lock.json` | The platform commit the generated pages were produced from |

| Command | What it does |
|---|---|
| `pnpm dev` | Dev server at `http://localhost:4321` (an agent uses `astro dev --background`, see `AGENTS.md`) |
| `pnpm build` | Production build into `dist/`, with the Pagefind index and validation of every internal link and anchor |
| `pnpm generate` | Regenerate the generated reference pages from the platform repository |
| `pnpm generate:check` | Fail if regeneration would change a committed generated file (for CI) |
| `pnpm check:content` | Only the content checks (names, tabs, front matter), without a build |
| `pnpm check` | Content checks, then the build |
| `pnpm scaffold` | Create stub pages for entries in `src/site-map.mjs` that have no file. Never overwrites |

### Adding or changing a page

1. A page exists as an entry in `src/site-map.mjs` (`slug`, `title`, `purpose`, `sources`, and `ext: 'mdx'` when the
   page uses components such as tabs). `pnpm scaffold` creates a stub with a `:::note[Planned]` aside.
2. Write the page from the sources, **verifying every claim against the code** (endpoints, defaults, status values,
   permissions, method names). If an older document disagrees with the code, follow the code. If something is planned or
   not built, say so plainly.
3. Keep the front matter: `title`, `description` and `sources` (what you actually used, with the `go:` or `fw:` prefix).
   Remove the Planned note.
4. A page with tabs or components must be `.mdx`. Renaming a `.md` page to `.mdx` keeps the slug, but check
   `src/site-map.mjs` still resolves it.
5. Link to existing pages rather than repeating them. Run `pnpm check:content`, and `pnpm build` before you merge.

### Where facts come from

Hand-written pages cite their sources in `sources:`. The two source repositories are `go:` (the platform, the Go SDK
and the other SDKs under `clients/`) and `fw:` (the application framework). The code is the authority: wire formats come
from the OpenAPI lockfile and `docs/wire-contract.md` in the platform, checked against the code.

Install instructions follow how things are actually published: the SDKs and field libraries are installed from git tags
or split repositories, not from public registries. Do not write `npm install`, `composer require` or a Maven Central
coordinate for a package that is not published there. See the Packages and versions page (`reference/packages`).

### Generators

Generated files are committed, and the commit they came from is recorded in `sources.lock.json`. The generators:

| Script | Writes | From |
|---|---|---|
| `scripts/generate/env.mjs` | `reference/environment.md` | The platform's `docs/environment-variables.md`, transformed (repository-relative links dropped, generalisation rules applied) |
| `scripts/generate/openapi.mjs` | `reference/http-api/index.mdx` and one page per tag, plus `public/openapi/platform.json` for the interactive explorer | `api/openapi.lock.json` |
| `scripts/generate/permissions.mjs` | `reference/permissions.mdx` (a filterable table, server-rendered so it is complete without JavaScript) and `reference/roles.md` | `seed/permissions.go` and `seed/roles.go`, read with a small Go tokenizer |
| `scripts/generate/metrics.mjs`, `scripts/generate/mcp.mjs` | `reference/metrics.md`, `reference/mcp-tools.md` | The Go files that register Prometheus metrics and MCP tools |
| `scripts/generate/events.mjs`, `scripts/generate/fcdev.mjs` | `reference/platform-events.md`, `reference/logres-cli.md` | A small Go program (in `scripts/generate/go/`) run with `go run -overlay` against the platform checkout; needs a Go toolchain on `PATH` |
| `scripts/generate/api-go.mjs` | `framework/reference/go/` (the Go API reference: an index and one page per package) and `src/data/api-go.json` (read by `src/nav.mjs` for the Reference sidebar and by `src/components/CompleteApi.astro` for the "Complete API" box at the end of a Guide page) | The Go source and `Example` functions of the framework's public packages, read by a Go program (`scripts/generate/go/dump-api.go.txt`, standard library only) run from a temporary directory; needs a Go toolchain on `PATH`. It prints doc-comment and example coverage on every run |

A generator is skipped with a message when its source files are missing; the committed output is then left as it is.
`scripts/generate/lib/generalise.mjs` replaces customer names in generated text, using the private names list; generation refuses to run without it. Never edit a generated file by hand:
change the generator or the source.

### Checks

`pnpm check` runs:

1. `scripts/check-names.mjs`: fails if a customer name from the private deny-list (`scripts/names.mjs`) appears in
   content or components. It is skipped, with a notice, when no list is available. Matching is by whole word and case-insensitive, except for two short terms that are
   case-sensitive because they collide with ordinary words. Never add a customer name to the allow-list to get past
   the check: rewrite the example. A genuine false positive goes in `scripts/name-allowlist.json` or on its line as
   `name-check-allow: <term>`.
2. `scripts/check-tabs.mjs`: language tabs use only Go, Java, TypeScript, PHP, Rust and Python, in that order; cloud tabs only AWS,
   Google Cloud and Generic.
3. `scripts/check-frontmatter.mjs`: `title` and `description` are required; `sources:` is recommended.
4. `pnpm build`, which includes `starlight-links-validator`: a broken internal link or anchor fails the build.

## Generated pages

Pages under `reference/` marked generated are written by `pnpm generate` from the source repositories and must not be edited by hand. The generated file starts with a header that names the repository and commit. Change the generator or the source instead.
