// Generator: the complete API of the framework's Go implementation, one page per package.
//
// Reads (framework repository, read only):
//   go/, go/logres, go/ui, go/ui/fwui   every public package of these four modules: the source,
//                                       and the Example functions of its _test.go files
//
// Writes:
//   src/content/docs/framework/reference/go/index.md       every package, grouped as the Guide is
//   src/content/docs/framework/reference/go/<package>.md   one page per package (slug: the import
//                                                          path below seroni.logres.io/go/)
//   src/data/api-go.json                                   the index the navigation (src/nav.mjs) and
//                                                          the "Complete API" box of a Guide page
//                                                          (src/components/CompleteApi.astro) read
//
// How: a Go program (go/dump-api.go.txt, standard library only) is run from a temporary
// directory with the checkout as an argument. It parses each package, lets go/doc group the
// declarations and attach the examples, and prints JSON; this file only lays the pages out.
// It needs a Go toolchain; without one the generator is skipped.
//
// A page is Markdown with raw HTML, not MDX: Go signatures and doc comments are full of `{`,
// `<` and `[T any]`, which MDX would parse. Each symbol is a closed <details class="fc-deep
// fc-api"> box (the visual language of Deep.astro) whose id is the symbol's name (`Define`,
// `Runner.Run`), so a link to it opens it (overrides/MarkdownContent.astro). Headings stay
// outside the boxes: the table of contents lists the sections and the types, never a closed box.
//
// Coverage (symbols, doc comments, examples) is printed on every run; set
// FC_API_COVERAGE_FILE=<path> to also write the table to a file.
import { readFileSync, writeFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { loadNames } from '../names.mjs';
import { goRunStandalone } from './lib/goRun.mjs';

export const id = 'api-go';
export const repo = 'framework';
export const needsGo = true;
export const sources = ['go'];
export const prune = ['src/content/docs/framework/reference/go'];

const MODULES = ['go', 'go/logres', 'go/ui', 'go/ui/fwui'];
const ROOT_IMPORT = 'seroni.logres.io/go/';
const BASE = '/framework/reference/go/';
const OUT_DIR = 'src/content/docs/framework/reference/go';
const DATA_FILE = 'src/data/api-go.json';

const here = dirname(fileURLToPath(import.meta.url));

// ---- Groups: the Guide's own (src/site-map.mjs). A package not named here is Core. -----------

const WEB = ['httpfw', 'httpclient', 'ratelimit', 'mcp', 'auth', 'admin', 'push'];
const under = (slug, roots) => roots.some((r) => slug === r || slug.startsWith(`${r}/`));
const isTestSupport = (slug) => slug === 'fwtest' || slug === 'logres/fakeplatform' || /test$/.test(slug.split('/').pop());
const GROUPS = [
	{ label: 'Core', blurb: 'Modules, configuration, data, the write path, events and everything a service runs on.' },
	{ label: 'Web', blurb: 'HTTP serving and calling, typed operations, sessions and login, rate limits, MCP and push.' },
	{ label: 'Logres integration', blurb: 'The connection to the Logres platform.' },
	{ label: 'UI', blurb: 'The server-rendered UI kit.' },
	{ label: 'Testing support', blurb: 'Packages an application imports in its tests.' },
];
function groupOf(slug) {
	if (isTestSupport(slug)) return 'Testing support';
	if (under(slug, ['logres'])) return 'Logres integration';
	if (under(slug, ['ui'])) return 'UI';
	if (under(slug, WEB)) return 'Web';
	return 'Core';
}

// ---- Text helpers ----------------------------------------------------------------------------

/** Text inside raw HTML. */
const esc = (s) => String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
const yaml = (s) => JSON.stringify(s);

function fence(lang, code) {
	let f = '```';
	while (code.includes(f)) f += '`';
	return `${f}${lang}\n${code.replace(/\s+$/, '')}\n${f}\n`;
}

function clip(s, max) {
	if (s.length <= max) return s;
	const cut = s.slice(0, max);
	return `${cut.slice(0, Math.max(cut.lastIndexOf(' '), max - 40)).replace(/[\s,;:.]+$/, '')}...`;
}

const plural = (n, one, many = `${one}s`) => `${n} ${n === 1 ? one : many}`;

// ---- The model: every symbol of a package, in the order of the page --------------------------

/**
 * Flatten a package to its symbols. A constant or a variable is one symbol per name (a group
 * `const ( A; B )` is one entry with two symbols); a function, a type and a method are one each.
 */
function symbolsOf(pkg) {
	const out = [];
	const values = (list, depth) => {
		for (const v of list) {
			for (const n of v.names) {
				out.push({
					id: n.name,
					line: n.line,
					depth,
					documented: n.documented,
					own: v.examples.some((e) => e.owner === n.name),
					used: n.usedIn.length > 0,
					deprecated: !!v.deprecated,
				});
			}
		}
	};
	const func = (f, depth) =>
		out.push({ id: f.id, line: f.line, depth, documented: f.doc !== '', own: f.examples.length > 0, used: f.usedIn.length > 0, deprecated: !!f.deprecated });
	values(pkg.consts, 0);
	values(pkg.vars, 0);
	pkg.funcs.forEach((f) => func(f, 0));
	for (const t of pkg.types) {
		func(t, 0);
		values(t.consts, 1);
		values(t.vars, 1);
		t.funcs.forEach((f) => func(f, 1));
		t.methods.forEach((f) => func(f, 1));
	}
	return out;
}

function coverageOf(symbols) {
	const n = symbols.length;
	const documented = symbols.filter((s) => s.documented).length;
	const own = symbols.filter((s) => s.own).length;
	const usedOnly = symbols.filter((s) => !s.own && s.used).length;
	return { n, documented, own, usedOnly, either: own + usedOnly };
}

// ---- Page pieces -----------------------------------------------------------------------------

const tag = (text, cls = '') => `<span class="fc-api-tag${cls ? ` ${cls}` : ''}">${text}</span>`;

function tagsFor(sym) {
	return [
		sym.deprecated ? tag('deprecated', 'fc-api-tag-warn') : '',
		sym.documented ? '' : tag('no doc', 'fc-api-tag-warn'),
		sym.own ? tag('example') : sym.used ? tag('in an example', 'fc-api-tag-used') : '',
	].join('');
}

/** One example: where it is, what it says, the code, the output. */
function exampleBlock(ex, { heading = true } = {}) {
	const parts = [];
	if (heading) {
		const suffix = ex.suffix ? ` (${esc(ex.suffix.replace(/_/g, ' '))})` : '';
		parts.push(`<p class="fc-api-example" id="${esc(ex.id)}"><strong>Example${suffix}</strong> <span class="fc-api-src"><code>${esc(ex.func)}</code> in <code>${esc(ex.file)}</code></span></p>\n`);
	}
	if (ex.doc) parts.push(ex.doc);
	parts.push(fence('go', ex.code || '// (empty)'));
	if (ex.hasOutput) {
		parts.push(`${ex.unordered ? 'Output (in any order):' : 'Output:'}\n`);
		parts.push(fence('text', ex.output === '' ? '(no output)' : ex.output));
	}
	return parts.join('\n');
}

const refLinks = (refs) => refs.map((r) => `<a href="#${esc(r.id)}">${esc(r.label)}</a>`).join(', ');

/** A closed box. `ids` are extra anchors that land on it (the other names of a const group). */
function box({ id: boxId, ids = [], line, tags = '', body, cls = '' }) {
	const anchors = ids.map((x) => `<span id="${esc(x)}"></span>`).join('');
	return [
		`<details class="fc-deep fc-api${cls ? ` ${cls}` : ''}" id="${esc(boxId)}">`,
		`<summary><span class="fc-deep-label fc-api-sig">${anchors}<code>${esc(line)}</code>${tags}</span></summary>`,
		'<div class="fc-deep-body">',
		'',
		body.trim(),
		'',
		'</div>',
		'</details>',
		'',
	].join('\n');
}

function declaredIn(file, extra = '') {
	return `<p class="fc-api-src">${extra}Declared in <code>${esc(file)}</code></p>\n`;
}

function funcEntry(f, sym) {
	const body = [fence('go', f.decl)];
	body.push(f.doc || '*No documentation comment.*\n');
	for (const ex of f.examples) body.push(exampleBlock(ex));
	if (f.usedIn.length) body.push(`<p class="fc-api-used">Also used in: ${refLinks(f.usedIn)}</p>\n`);
	body.push(declaredIn(f.file, f.promoted ? `Promoted from the embedded type <code>${esc(f.promoted)}</code>. ` : ''));
	return box({ id: f.id, line: f.line, tags: tagsFor(sym), body: body.join('\n') });
}

function valueEntry(v, symById) {
	const names = v.names.map((n) => n.name);
	const syms = names.map((n) => symById.get(n));
	const line = names.length === 1 ? v.names[0].line : `${v.kind} ( ${names.length > 6 ? `${names.slice(0, 6).join(', ')}, ... ${names.length} names` : names.join(', ')} )`;
	const body = [fence('go', v.decl)];
	const undocumented = v.names.filter((n) => !n.documented).map((n) => n.name);
	if (v.doc) body.push(v.doc);
	if (undocumented.length === names.length) body.push('*No documentation comment.*\n');
	else if (undocumented.length) body.push(`<p class="fc-api-nodoc"><em>No documentation comment on:</em> ${undocumented.map((n) => `<code>${esc(n)}</code>`).join(', ')}</p>\n`);
	for (const ex of v.examples) body.push(exampleBlock(ex));
	const used = v.names.filter((n) => n.usedIn.length);
	if (names.length === 1 && used.length) body.push(`<p class="fc-api-used">Also used in: ${refLinks(used[0].usedIn)}</p>\n`);
	else if (used.length) {
		body.push(`<p class="fc-api-used">Also used in:</p>\n<ul class="fc-api-used">\n${used.map((n) => `<li><code>${esc(n.name)}</code>: ${refLinks(n.usedIn)}</li>`).join('\n')}\n</ul>\n`);
	}
	body.push(declaredIn(v.file));
	const tags = [
		syms.some((s) => s.deprecated) ? tag('deprecated', 'fc-api-tag-warn') : '',
		undocumented.length ? tag(undocumented.length === names.length ? 'no doc' : `${undocumented.length} without doc`, 'fc-api-tag-warn') : '',
		syms.some((s) => s.own) ? tag('example') : syms.some((s) => s.used) ? tag('in an example', 'fc-api-tag-used') : '',
	].join('');
	return box({ id: names[0], ids: names.slice(1), line, tags, body: body.join('\n') });
}

function typeEntry(t, symById) {
	const body = [fence('go', t.decl)];
	body.push(t.doc || '*No documentation comment.*\n');
	for (const ex of t.examples) body.push(exampleBlock(ex));
	if (t.usedIn.length) body.push(`<p class="fc-api-used">Also used in: ${refLinks(t.usedIn)}</p>\n`);
	body.push(declaredIn(t.file));
	const out = [`### type ${t.name}\n`, box({ id: t.id, line: t.line, tags: tagsFor(symById.get(t.id)), body: body.join('\n') })];
	const members = [
		...t.consts.map((v) => valueEntry(v, symById)),
		...t.vars.map((v) => valueEntry(v, symById)),
		...t.funcs.map((f) => funcEntry(f, symById.get(f.id))),
		...t.methods.map((f) => funcEntry(f, symById.get(f.id))),
	];
	if (members.length) out.push('<div class="fc-api-members">\n', ...members, '</div>\n');
	return out.join('\n');
}

/** The index: one line per symbol, a type's members nested under it. */
function indexList(symbols) {
	const li = (s) => `<a href="#${esc(s.id)}"><code>${esc(s.line)}</code></a>${tagsFor(s)}`;
	const lines = ['<ul class="fc-api-index">'];
	let open = false; // a nested list is open under the current type
	symbols.forEach((s, i) => {
		const next = symbols[i + 1];
		if (s.depth === 0) {
			if (next?.depth === 1) {
				lines.push(`<li>${li(s)}`, '<ul>');
				open = true;
			} else lines.push(`<li>${li(s)}</li>`);
			return;
		}
		lines.push(`<li>${li(s)}</li>`);
		if (open && next?.depth !== 1) {
			lines.push('</ul>', '</li>');
			open = false;
		}
	});
	lines.push('</ul>', '');
	return lines.join('\n');
}

function packagePage(pkg, symbols) {
	const symById = new Map(symbols.map((s) => [s.id, s]));
	const cov = coverageOf(symbols);
	const title = pkg.slug;
	const synopsis = pkg.synopsis.replace(/\s+/g, ' ').trim();
	const description = synopsis
		? clip(`Go API of package ${pkg.name}. ${synopsis}`, 300)
		: `Go API of package ${pkg.name} (${pkg.importPath}): every exported constant, variable, function, type and method.`;

	const out = [];
	out.push(`---\ntitle: ${yaml(title)}\ndescription: ${yaml(description)}\nsources:\n  - ${yaml(`fw:${pkg.dir}`)}\ngenerated: true\n---\n`);
	out.push(`<!-- Generated by scripts/generate/api-go.mjs from the Go source of the framework repository (${pkg.dir}). Do not edit: change the doc comments or the examples in the source, or the generator, and run pnpm generate. -->\n`);
	out.push(
		`<p class="fc-api-note">Generated from the Go source in <code>${esc(pkg.dir)}</code>. ${plural(cov.n, 'exported symbol')}: ${cov.documented} with a doc comment, ${cov.own} with an example of ${cov.own === 1 ? 'its' : 'their'} own, ${cov.usedOnly} more used in another symbol's example. <a href="${BASE}">All packages</a></p>\n`,
	);
	out.push(fence('go', `import "${pkg.importPath}"`));
	if (pkg.deprecated) out.push(':::caution[Deprecated]\nThis package is deprecated: see its documentation below.\n:::\n');
	out.push(pkg.doc || '*No package documentation comment.*\n');

	for (const ex of pkg.examples) {
		out.push(box({ id: ex.id, line: `Example: ${ex.label}`, body: `<p class="fc-api-src"><code>${esc(ex.func)}</code> in <code>${esc(ex.file)}</code></p>\n\n${exampleBlock(ex, { heading: false })}`, cls: 'fc-api-pkg-example' }));
	}
	for (const ex of pkg.orphans) {
		out.push(
			box({
				id: ex.id,
				line: `Example: ${ex.func}`,
				tags: tag('matches no symbol', 'fc-api-tag-warn'),
				body: `<p class="fc-api-src"><code>${esc(ex.func)}</code> in <code>${esc(ex.file)}</code>. Its name matches no exported symbol of the package, so it is shown here.</p>\n\n${exampleBlock(ex, { heading: false })}`,
				cls: 'fc-api-pkg-example',
			}),
		);
	}

	if (!symbols.length) {
		out.push('This package exports no symbols.\n');
		return out.join('\n');
	}

	out.push('## Index\n');
	out.push(
		'<p class="fc-api-controls"><button type="button" data-fc-api-all="open">Expand all</button><button type="button" data-fc-api-all="close">Collapse all</button><span>Every entry below opens to its declaration, its documentation and its examples.</span></p>\n',
	);
	out.push(indexList(symbols));

	if (pkg.consts.length) out.push('## Constants\n', ...pkg.consts.map((v) => valueEntry(v, symById)));
	if (pkg.vars.length) out.push('## Variables\n', ...pkg.vars.map((v) => valueEntry(v, symById)));
	if (pkg.funcs.length) out.push('## Functions\n', ...pkg.funcs.map((f) => funcEntry(f, symById.get(f.id))));
	if (pkg.types.length) out.push('## Types\n', ...pkg.types.map((t) => typeEntry(t, symById)));
	return `${out.join('\n').trimEnd()}\n`;
}

function indexPage(pkgs, covs, total) {
	const out = [];
	out.push(
		`---\ntitle: "Go API reference"\ndescription: "The complete exported API of the Seroni Go packages: every constant, variable, function, type and method with its declaration, its doc comment and its examples, generated from the source."\nsources:\n${MODULES.map((m) => `  - ${yaml(`fw:${m}`)}`).join('\n')}\ngenerated: true\n---\n`,
	);
	out.push('<!-- Generated by scripts/generate/api-go.mjs from the Go source of the framework repository. Do not edit: change the source or the generator and run pnpm generate. -->\n');
	out.push(
		`This is the API of the Go implementation, whichever language is selected in the header: the other languages have no generated reference yet. It is generated from the Go source, so it is complete: ${plural(pkgs.length, 'package')}, ${total.n} exported symbols.\n`,
	);
	out.push(
		'Each package page lists every exported symbol with its one-line signature. An entry opens to the full declaration, the doc comment and the examples; a symbol without a doc comment says so. The [Guide](/framework/) explains when to use what; a Guide page ends with the **Complete API** of the packages it covers, which links here.\n',
	);
	out.push(
		`A symbol counts as having an example when an \`Example\` function is named after it, or when another example of its package uses it: ${total.documented} of the ${total.n} symbols have a doc comment, ${total.own} an example of their own, and ${total.usedOnly} more are used in another symbol's example.\n`,
	);
	out.push(fence('go', `// Every import path is ${ROOT_IMPORT}<package>.\nimport "${ROOT_IMPORT}usecase"`));
	for (const g of GROUPS) {
		const members = pkgs.filter((p) => groupOf(p.slug) === g.label);
		if (!members.length) continue;
		out.push(`## ${g.label}\n`, `${g.blurb}\n`);
		// Raw HTML, for the class: a package name must not wrap in its narrow column.
		out.push('<table class="fc-api-packages">', '<thead><tr><th>Package</th><th>What it is</th><th>Symbols</th><th>With an example</th></tr></thead>', '<tbody>');
		for (const p of members) {
			const synopsis = p.synopsis.replace(/\s+/g, ' ').trim();
			const c = covs.get(p.slug);
			out.push(
				`<tr><td><a href="${BASE}${p.slug}/"><code>${esc(p.slug)}</code></a></td><td>${synopsis ? esc(clip(synopsis, 260)) : '<em>No package documentation comment.</em>'}</td><td>${c.n}</td><td>${c.either}</td></tr>`,
			);
		}
		out.push('</tbody>', '</table>', '');
	}
	return `${out.join('\n').trimEnd()}\n`;
}

// ---- Coverage --------------------------------------------------------------------------------

function coverageTable(pkgs, covs, total) {
	const rows = [['package', 'symbols', 'doc comment', 'own example', 'used in another example', 'has an example']];
	const row = (name, c) => [name, c.n, c.documented, c.own, c.usedOnly, c.either].map(String);
	for (const p of pkgs) rows.push(row(p.slug, covs.get(p.slug)));
	rows.push(row('TOTAL', total));
	const widths = rows[0].map((_, i) => Math.max(...rows.map((r) => r[i].length)));
	const line = (r) => r.map((c, i) => (i === 0 ? c.padEnd(widths[i]) : c.padStart(widths[i]))).join('  ').trimEnd();
	const pct = (a) => (total.n ? `${((100 * a) / total.n).toFixed(1)}%` : 'n/a');
	return [
		`api-go coverage: ${pkgs.length} packages, ${total.n} exported symbols`,
		'(a symbol "has an example" when an Example function is named after it, or another example of its package uses it)',
		'',
		line(rows[0]),
		line(widths.map((w) => '-'.repeat(w))),
		...rows.slice(1, -1).map(line),
		line(widths.map((w) => '-'.repeat(w))),
		line(rows.at(-1)),
		'',
		`doc comment: ${total.documented}/${total.n} (${pct(total.documented)})   own example: ${total.own} (${pct(total.own)})   used in another example: ${total.usedOnly} (${pct(total.usedOnly)})   has an example: ${total.either} (${pct(total.either)})`,
		'',
	].join('\n');
}

// ---- Private names ---------------------------------------------------------------------------

/**
 * scripts/generate.mjs replaces a private name in every generated file, so none reaches the
 * site. A name in the framework's source is still a leak there: say where it is.
 */
function privateNameHits(pkgs) {
	const names = loadNames();
	if (!names) return [];
	const res = names.deny.map((d) => new RegExp(`\\b${d.term}\\b`, d.caseSensitive ? '' : 'i'));
	const hits = new Set();
	const scan = (where, ...texts) => {
		if (texts.some((t) => t && res.some((re) => re.test(t)))) hits.add(where);
	};
	const examples = (list) => list.forEach((e) => scan(`${e.pos} (${e.func})`, e.doc, e.code, e.output));
	for (const p of pkgs) {
		scan(`${p.dir} (package comment of ${p.name})`, p.doc, p.importPath);
		examples(p.examples);
		examples(p.orphans);
		const values = (list) =>
			list.forEach((v) => {
				scan(`${v.pos} (${v.names.map((n) => n.name).join(', ')})`, v.doc, v.decl);
				examples(v.examples);
			});
		const funcs = (list) =>
			list.forEach((f) => {
				scan(`${f.pos} (${f.id})`, f.doc, f.decl);
				examples(f.examples);
			});
		values(p.consts);
		values(p.vars);
		funcs(p.funcs);
		for (const t of p.types) {
			funcs([t]);
			values(t.consts);
			values(t.vars);
			funcs(t.funcs);
			funcs(t.methods);
		}
	}
	return [...hits];
}

// ---- generate --------------------------------------------------------------------------------

export function generate({ frameworkDir }) {
	const program = readFileSync(join(here, 'go/dump-api.go.txt'), 'utf8');
	const dump = JSON.parse(goRunStandalone(program, ['-root', frameworkDir, '-base', BASE, '-strip', ROOT_IMPORT, ...MODULES]));
	const pkgs = dump.packages;

	for (const w of dump.warnings) console.warn(`generate: api-go: ${w}`);
	for (const s of dump.skipped.filter((x) => /module of its own/.test(x.reason))) console.log(`generate: api-go: left out ${s.dir}: ${s.reason}`);
	for (const hit of privateNameHits(pkgs)) {
		console.warn(`generate: api-go: a private name is in the framework source at ${hit}; it is replaced in the generated page, fix it in the source`);
	}

	const symbols = new Map(pkgs.map((p) => [p.slug, symbolsOf(p)]));
	const covs = new Map(pkgs.map((p) => [p.slug, coverageOf(symbols.get(p.slug))]));
	const total = coverageOf([...symbols.values()].flat());

	const table = coverageTable(pkgs, covs, total);
	console.log(table);
	if (process.env.FC_API_COVERAGE_FILE && !process.argv.includes('--check')) writeFileSync(process.env.FC_API_COVERAGE_FILE, table);

	const data = {
		base: BASE,
		groups: GROUPS.map((g) => ({ label: g.label, packages: pkgs.filter((p) => groupOf(p.slug) === g.label).map((p) => p.slug) })).filter((g) => g.packages.length),
		packages: Object.fromEntries(
			pkgs.map((p) => [
				p.slug,
				{
					importPath: p.importPath,
					name: p.name,
					dir: p.dir,
					synopsis: p.synopsis.replace(/\s+/g, ' ').trim(),
					symbols: symbols.get(p.slug).map((s) => ({ id: s.id, line: s.line, ...(s.depth ? { depth: s.depth } : {}) })),
				},
			]),
		),
	};

	return [
		{ path: `${OUT_DIR}/index.md`, content: indexPage(pkgs, covs, total) },
		...pkgs.map((p) => ({ path: `${OUT_DIR}/${p.slug}.md`, content: packagePage(p, symbols.get(p.slug)) })),
		{ path: DATA_FILE, content: `${JSON.stringify(data, null, '\t')}\n` },
	];
}
