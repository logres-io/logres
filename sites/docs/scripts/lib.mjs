import { existsSync, readdirSync, readFileSync } from 'node:fs';
import { dirname, join, relative, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

export const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');

/** Resolve the platform repository directory (works inside `sites/docs` or as a sibling checkout). */
export function resolvePlatformDir() {
	if (process.env.FC_PLATFORM_DIR) return resolve(root, process.env.FC_PLATFORM_DIR);
	const containing = resolve(root, '../..');
	if (existsSync(join(containing, 'go.mod'))) return containing;
	for (const candidate of [resolve(root, '../logres'), resolve(root, '../flowcatalyst-go')]) {
		if (existsSync(candidate)) return candidate;
	}
	return containing;
}

/** Resolve the framework (Seroni) repository directory relative to the platform repo or docs root. */
export function resolveFrameworkDir(platformDir = resolvePlatformDir()) {
	if (process.env.FC_FRAMEWORK_DIR) return resolve(root, process.env.FC_FRAMEWORK_DIR);
	const candidates = [
		resolve(platformDir, '../seroni'),
		resolve(platformDir, '../flowcatalyst-framework'),
		resolve(root, '../seroni'),
		resolve(root, '../flowcatalyst-framework'),
	];
	return candidates.find((c) => existsSync(join(c, 'docs/contracts')) && existsSync(join(c, 'go/go.mod'))) ?? candidates[1];
}

/** Recursively list files under `dir` (absolute) with one of the extensions. */
export function walk(dir, exts) {
	return readdirSync(dir, { withFileTypes: true }).flatMap((e) => {
		const p = join(dir, e.name);
		if (e.isDirectory()) return walk(p, exts);
		return exts.some((x) => e.name.endsWith(x)) ? [p] : [];
	});
}

/** Content and component files that make up the published site. */
export function siteFiles() {
	return [
		...walk(join(root, 'src/content'), ['.md', '.mdx']),
		...walk(join(root, 'src/components'), ['.astro', '.vue']),
	];
}

export const rel = (f) => relative(root, f);
export const read = (f) => readFileSync(f, 'utf8');

/** Split `---` front matter from the body. Returns { fm: string, body: string, bodyStart: line number }. */
export function splitFrontMatter(text) {
	const m = /^---\n([\s\S]*?)\n---\n/.exec(text);
	if (!m) return { fm: '', body: text, bodyStart: 1 };
	return { fm: m[1], body: text.slice(m[0].length), bodyStart: m[0].split('\n').length };
}
