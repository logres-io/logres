// Page-shape check for the framework guide pages (WRITING.md, "Code first"):
//
// 1. code-late: the first code block comes within MAX_LEAD lines of text from the top of the page
//    (front matter, imports and blank lines do not count).
// 2. prose-tabs: every tab of a <LangTabs> block opens with a code block, so the block renders as
//    code tabs (the language strip is the top of the code frame) and not as a prose section.
// 3. code-share: for a reader of each language, code is at least MIN_SHARE of the page's
//    characters (a reference point: the Laravel middleware guide is about a third code). Table
//    rows do not count: a table is looked up, not read, so facts belong in tables, not cut.
// 4. wordy-section: no section (## or ###) has more than MAX_SECTION_WORDS words of text without
//    a code block or a table.
//
// 5. code-wide: no line of code is wider than MAX_CODE_COLS (a tab counts four), so code fits the
//    text column without a sideways scroll and clear of the Copy button.
//
// 3 and 4 do not apply to overview pages (OVERVIEW).
//
// A ratchet: pages not yet converted are listed in shape-baseline.json and are allowed to fail.
// A page that fails and is not listed fails the check; a listed page that now passes fails it too,
// until it is taken off the list, so a converted page cannot slip back.
//
//   node scripts/check-shape.mjs            check
//   node scripts/check-shape.mjs --report   list every page with its problems, check nothing
import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { root, walk } from './lib.mjs';

const MAX_LEAD = 70;
const MIN_SHARE = 0.2;
const MAX_SECTION_WORDS = 160;
const MAX_CODE_COLS = 84;
const LANGS = ['Go', 'Java', 'TypeScript', 'Rust'];
const DIR = join(root, 'src/content/docs/framework');
// Reference, status and meta pages have no example to lead with (reference/ is the generated
// API reference: its signatures are as the source has them, whatever their width).
// The component catalogue is a list with live previews (KitDemo), not a guide.
const SKIP = [/^specs\//, /^reference\//, /-reference\.mdx?$/, /^(status|coding-agents|conformance|benchmarks|principles|logres-platform)\.mdx?$/, /^ui\/components\.mdx?$/];

// Pages that introduce a whole area: they lead with code but are mostly a map of other pages.
const OVERVIEW = [/^index\.mdx?$/, /^ui\/overview\.mdx?$/, /^blood\/index\.mdx?$/];

const rel = (f) => f.slice(DIR.length + 1);

/** The page as a reader of one language sees it: of each <LangTabs> block, only that tab (or the first). */
function view(body, lang) {
	return body.replace(/<LangTabs>([\s\S]*?)<\/LangTabs>/g, (_, inner) => {
		const tabs = [...inner.matchAll(/<TabItem\s+label="([^"]+)"[^>]*>([\s\S]*?)<\/TabItem>/g)];
		const chosen = tabs.find((t) => t[1] === lang) ?? tabs[0];
		return chosen ? chosen[2] : '';
	});
}

const fences = /^\s*```[^\n]*\n[\s\S]*?^\s*```\s*$/gm;
// A fence of plain text (```text, or no language) is prose in a box: a list of rules or values
// set out as code counts as text, not code, and does not give a section its example. A diagram
// is neither.
const fenceLang = (b) => (b.match(/^\s*```(\w*)/) ?? [])[1] ?? '';
const isProseFence = (b) => ['', 'text', 'txt', 'plain', 'plaintext'].includes(fenceLang(b));
const isCode = (b) => !isProseFence(b) && fenceLang(b) !== 'mermaid';
const textOf = (s) =>
	s
		.replace(fences, '')
		.replace(/^import .*$/gm, '')
		.replace(/<[^>]+>/g, ' ');
const words = (s) => textOf(s).split(/\s+/).filter(Boolean).length;
const baselineFile = join(root, 'scripts/shape-baseline.json');
const baseline = new Set(JSON.parse(readFileSync(baselineFile, 'utf8')));

function problems(text, overview) {
	const found = [];
	const body = text.replace(/^---\n[\s\S]*?\n---\n/, '');
	let lead = 0;
	for (const line of body.split('\n')) {
		if (/^\s*(```|<LangTabs|<Tabs)/.test(line)) break;
		if (!line.trim() || /^import /.test(line)) continue;
		lead++;
	}
	if (lead > MAX_LEAD) found.push(`code-late (${lead} lines of text before the first code block; at most ${MAX_LEAD})`);

	let prose = 0;
	for (const m of body.matchAll(/<LangTabs>([\s\S]*?)<\/LangTabs>/g)) {
		const opens = [...m[1].matchAll(/<TabItem[^>]*>\s*\n([\s\S]*?)(?=\n)/g)].map((t) => t[1].trim());
		if (opens.some((first) => !first.startsWith('```'))) prose++;
	}
	if (prose) found.push(`prose-tabs (${prose} <LangTabs> block${prose > 1 ? 's' : ''} with a tab that opens with text)`);

	let wide = 0;
	for (const m of body.matchAll(fences)) {
		if (/^\s*```mermaid/.test(m[0])) continue;
		wide += m[0].split('\n').slice(1, -1).filter((l) => l.replace(/\t/g, '    ').length > MAX_CODE_COLS).length;
	}
	if (wide) found.push(`code-wide (${wide} line${wide > 1 ? 's' : ''} of code wider than ${MAX_CODE_COLS} columns)`);
	if (overview) return found;

	const present = LANGS.filter((l) => body.includes(`<TabItem label="${l}"`));
	let worst = null;
	for (const lang of present.length ? present : ['Go']) {
		const v = view(body, lang);
		const blocks = [...v.matchAll(fences)].map((m) => m[0]);
		const code = blocks.filter(isCode).reduce((n, b) => n + b.length, 0);
		const prose = blocks.filter(isProseFence).reduce((n, b) => n + b.replace(/\s+/g, ' ').length, 0);
		// Tables are looked up, not read through: their rows do not count against the share.
		const text = textOf(v.replace(/^\s*\|.*\|\s*$/gm, '')).replace(/\s+/g, ' ').length + prose;
		const share = code / (code + text || 1);
		if (!worst || share < worst.share) worst = { lang, share };
	}
	if (worst.share < MIN_SHARE) {
		found.push(`code-share (${Math.round(worst.share * 100)}% code for a ${worst.lang} reader; at least ${MIN_SHARE * 100}%)`);
	}

	const v = view(body, present[0] ?? 'Go');
	const wordy = v
		.split(/^(?=#{2,3} )/m)
		.filter((sec) => /^#{2,3} /.test(sec))
		.filter((sec) => ![...sec.matchAll(fences)].some((m) => isCode(m[0]) || fenceLang(m[0]) === 'mermaid') && !/^\|[-| :]+\|\s*$/m.test(sec) && words(sec) > MAX_SECTION_WORDS)
		.map((sec) => sec.split('\n')[0].replace(/^#+ /, ''));
	if (wordy.length) found.push(`wordy-section (no code or table in: ${wordy.join(' / ')})`);
	return found;
}

const results = walk(DIR, ['.md', '.mdx'])
	.map((f) => ({ page: rel(f), found: problems(readFileSync(f, 'utf8'), OVERVIEW.some((re) => re.test(rel(f)))) }))
	.filter((r) => !SKIP.some((re) => re.test(r.page)))
	.sort((a, b) => a.page.localeCompare(b.page));

if (process.argv.includes('--report')) {
	for (const r of results) if (r.found.length) console.log(`${r.page}: ${r.found.join('; ')}`);
	process.exit(0);
}

const errors = [];
// Not baselined: a <Why> that starts a line is a block in MDX, so its pill sits alone on a line.
for (const f of walk(DIR, ['.mdx'])) {
	readFileSync(f, 'utf8').split('\n').forEach((line, i) => {
		if (/^\s*<Why[\s/>]/.test(line)) errors.push(`${rel(f)}:${i + 1}: <Why> starts a line; put it after the sentence it explains`);
	});
}
for (const r of results) {
	if (r.found.length && !baseline.has(r.page)) errors.push(`${r.page}: ${r.found.join('; ')}`);
	if (!r.found.length && baseline.has(r.page)) errors.push(`${r.page} now passes: take it off scripts/shape-baseline.json`);
}
for (const page of baseline) {
	if (!results.some((r) => r.page === page)) errors.push(`${page} is in scripts/shape-baseline.json but is not a checked page`);
}
if (errors.length) {
	console.error(`check-shape: ${errors.length} problem(s) (see WRITING.md, "Code first"):\n${errors.join('\n')}`);
	process.exit(1);
}
console.log(`check-shape: ok (${results.length - baseline.size} pages code first, ${baseline.size} still to convert)`);
