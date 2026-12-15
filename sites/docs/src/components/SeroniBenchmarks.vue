<script setup>
import { computed, ref } from 'vue';
import data from '../data/seroni-benchmarks.json';

const activeArch = ref(data.defaultArch || 'arm64');
const activeTier = ref('4');
const routeId = ref('post');
const scalingRouteId = ref('post');

const fmt = (n) => Number(n).toLocaleString('en-US');

const archList = computed(() => data.archs || []);
const archMeta = computed(
	() =>
		archList.value.find((a) => a.id === activeArch.value) ||
		archList.value[0] || { id: 'amd64', label: 'x86_64 (Xeon)', short: 'x86_64', chip: 'Intel Xeon Sapphire Rapids' },
);
const activeByTier = computed(() => (data.byArch && data.byArch[activeArch.value]) || data.byTier || {});
const tierMeta = computed(() => data.tiers.find((t) => t.id === activeTier.value) || data.tiers[0]);
const activeRoute = computed(() => data.routes.find((r) => r.id === routeId.value) || data.routes[0]);
const scalingRoute = computed(() => data.routes.find((r) => r.id === scalingRouteId.value) || data.routes[0]);

const tierRows = computed(() => activeByTier.value[activeTier.value] || []);

const throughputRows = computed(() => {
	const rId = activeRoute.value.id;
	const rows = tierRows.value.map((app) => {
		const m = app.metrics[rId];
		return { app, m, val: m.rps };
	});
	rows.sort((a, b) => b.val - a.val);
	const maxVal = Math.max(...rows.map((x) => x.val), 1);
	return rows.map((x) => ({ ...x, pct: Math.max(4, (x.val / maxVal) * 100) }));
});

const memoryRows = computed(() => {
	const rows = tierRows.value.slice().sort((a, b) => a.peakMb - b.peakMb);
	const maxMb = Math.max(...rows.map((r) => r.peakMb), 1);
	return rows.map((r) => ({
		...r,
		idlePct: Math.max(2, (r.idleMb / maxMb) * 100),
		peakPct: Math.max(4, (r.peakMb / maxMb) * 100),
	}));
});

const startupRows = computed(() => {
	const rows = tierRows.value.slice().sort((a, b) => a.startupMs - b.startupMs);
	const maxMs = Math.max(...rows.map((r) => r.startupMs), 1);
	return rows.map((r) => ({
		...r,
		pct: Math.max(4, (r.startupMs / maxMs) * 100),
	}));
});

const scalingRows = computed(() => {
	const rId = scalingRoute.value.id;
	const by4 = activeByTier.value['4'] || [];
	const by2 = activeByTier.value['2'] || [];
	const by1 = activeByTier.value['1'] || [];
	const rows = by4.map((a4) => {
		const a2 = by2.find((x) => x.id === a4.id);
		const a1 = by1.find((x) => x.id === a4.id);
		return {
			app: a4,
			v1: a1.metrics[rId].rps,
			v2: a2.metrics[rId].rps,
			v4: a4.metrics[rId].rps,
		};
	});
	rows.sort((a, b) => b.v4 - a.v4);
	const maxVal = Math.max(...rows.flatMap((r) => [r.v1, r.v2, r.v4]), 1);
	return rows.map((r) => ({
		...r,
		p1: Math.max(3, (r.v1 / maxVal) * 100),
		p2: Math.max(3, (r.v2 / maxVal) * 100),
		p4: Math.max(3, (r.v4 / maxVal) * 100),
		ratio: (r.v4 / Math.max(r.v1, 1)).toFixed(2),
	}));
});

function colorClass(id) {
	if (id === 'seroni-java') return 'tb-java';
	if (id === 'seroni-java-native') return 'tb-java-native';
	if (id === 'seroni-go') return 'tb-go';
	if (id === 'seroni-rust') return 'tb-rust';
	if (id === 'seroni-ts-bun') return 'tb-ts-bun';
	return 'tb-ts-node';
}
</script>

<template>
	<div class="tb-root not-content">
		<!-- Throughput Card -->
		<section class="tb-card">
			<div class="tb-header">
				<div>
					<div class="tb-kicker">Linux Container · {{ archMeta.chip }} · Pinned to {{ tierMeta.label }} (CPUs {{ tierMeta.cpus }}) · PostgreSQL 18.7 (Local NVMe)</div>
					<h3 class="tb-title">{{ activeRoute.label }}</h3>
					<p class="tb-desc">{{ activeRoute.desc }}</p>
				</div>
				<div class="tb-controls">
					<div v-if="archList.length > 1" class="tb-seg" role="group" aria-label="CPU Architecture">
						<button
							v-for="a in archList"
							:key="a.id"
							type="button"
							:class="['tb-btn', { active: activeArch === a.id }]"
							@click="activeArch = a.id"
						>
							{{ a.label }}
						</button>
					</div>
					<div class="tb-seg" role="group" aria-label="Pinned Linux CPUs">
						<button
							v-for="t in data.tiers"
							:key="t.id"
							type="button"
							:class="['tb-btn', { active: activeTier === t.id }]"
							@click="activeTier = t.id"
						>
							{{ t.label }}
						</button>
					</div>
				</div>
			</div>

			<div class="tb-pills" role="tablist">
				<button
					v-for="rt in data.routes"
					:key="rt.id"
					type="button"
					role="tab"
					:aria-selected="routeId === rt.id"
					:class="['tb-pill', { active: routeId === rt.id }]"
					@click="routeId = rt.id"
				>
					{{ rt.short }}
				</button>
			</div>

			<div class="tb-bars">
				<div
					v-for="row in throughputRows"
					:key="row.app.id"
					class="tb-row"
					:title="`${row.app.name} (${tierMeta.label}): ${fmt(row.val)} req/s · p50 ${row.m.p50} · p99 ${row.m.p99} · ${row.m.memMb} MB`"
				>
					<div class="tb-label">
						<span class="tb-name">{{ row.app.short }}</span>
						<span class="tb-sub">{{ row.m.p50 }} p50 · {{ row.m.p99 }} p99 · {{ row.m.memMb }} MB · {{ row.m.cores }}c</span>
					</div>
					<div class="tb-track">
						<div :class="['tb-bar', colorClass(row.app.id)]" :style="{ width: `${row.pct.toFixed(1)}%` }"></div>
					</div>
					<div class="tb-val">
						<strong>{{ fmt(row.val) }}</strong>
						<span>req/s</span>
					</div>
				</div>
			</div>

			<div class="tb-footer">
				<div class="tb-legend">
					<span class="tb-leg"><span class="tb-dot tb-java"></span>Seroni Java JVM (Vert.x io_uring)</span>
					<span class="tb-leg"><span class="tb-dot tb-java-native"></span>Seroni Java Native PGO</span>
					<span class="tb-leg"><span class="tb-dot tb-go"></span>Seroni Go (net/http + pgxpool)</span>
					<span class="tb-leg"><span class="tb-dot tb-rust"></span>Seroni Rust (hyper + sqlx)</span>
					<span class="tb-leg"><span class="tb-dot tb-ts-bun"></span>Seroni TS (Bun AOT, multi-core)</span>
					<span class="tb-leg"><span class="tb-dot tb-ts-node"></span>Seroni TS (Node uWS, multi-core)</span>
				</div>
				<span class="tb-foot">Higher is better · 0 errors</span>
			</div>
		</section>

		<!-- Memory & Startup Side-by-Side -->
		<div class="tb-grid-2">
			<section class="tb-card">
				<div class="tb-header">
					<div>
						<div class="tb-kicker">Physical Memory · {{ tierMeta.label }} · Lower Is Better</div>
						<h3 class="tb-title">Idle vs Peak Footprint</h3>
					</div>
				</div>
				<div class="tb-bars">
					<div v-for="r in memoryRows" :key="r.id" class="tb-row tb-row-compact">
						<div class="tb-label">
							<span class="tb-name">{{ r.short }}</span>
							<span class="tb-sub">{{ r.badge }}</span>
						</div>
						<div class="tb-dual">
							<div class="tb-track tb-thin" :title="`Idle: ${r.idleMb} MB`">
								<div :class="['tb-bar tb-idle', colorClass(r.id)]" :style="{ width: `${r.idlePct.toFixed(1)}%` }"></div>
							</div>
							<div class="tb-track" :title="`Peak: ${r.peakMb} MB`">
								<div :class="['tb-bar', colorClass(r.id)]" :style="{ width: `${r.peakPct.toFixed(1)}%` }"></div>
							</div>
						</div>
						<div class="tb-val">
							<strong>{{ r.idleMb }} / {{ r.peakMb }}</strong>
							<span>MB idle/peak</span>
						</div>
					</div>
				</div>
				<div class="tb-footer">
					<span class="tb-foot">Top bar: idle · Bottom bar: peak under load (Linux PSS)</span>
				</div>
			</section>

			<section class="tb-card">
				<div class="tb-header">
					<div>
						<div class="tb-kicker">Cold Start-Up · {{ tierMeta.label }} · Lower Is Better</div>
						<h3 class="tb-title">Time to First HTTP 200</h3>
					</div>
				</div>
				<div class="tb-bars">
					<div v-for="r in startupRows" :key="r.id" class="tb-row tb-row-compact">
						<div class="tb-label">
							<span class="tb-name">{{ r.short }}</span>
							<span class="tb-sub">{{ r.badge }}</span>
						</div>
						<div class="tb-track">
							<div :class="['tb-bar', colorClass(r.id)]" :style="{ width: `${r.pct.toFixed(1)}%` }"></div>
						</div>
						<div class="tb-val">
							<strong>{{ r.startupMs }}</strong>
							<span>ms to 200</span>
						</div>
					</div>
				</div>
				<div class="tb-footer">
					<span class="tb-foot">Median warm-disk container start to first 200 OK</span>
				</div>
			</section>
		</div>

		<!-- Multi-Core Scaling -->
		<section class="tb-card">
			<div class="tb-header">
				<div>
					<div class="tb-kicker">Multi-Core Scaling · {{ archMeta.chip }} · 1 → 2 → 4 CPUs</div>
					<h3 class="tb-title">Core Scaling ({{ scalingRoute.short }})</h3>
				</div>
				<div class="tb-controls">
					<div v-if="archList.length > 1" class="tb-seg" role="group" aria-label="CPU Architecture">
						<button
							v-for="a in archList"
							:key="a.id"
							type="button"
							:class="['tb-btn', { active: activeArch === a.id }]"
							@click="activeArch = a.id"
						>
							{{ a.label }}
						</button>
					</div>
					<div class="tb-seg" role="group" aria-label="Scaling route">
						<button type="button" :class="['tb-btn', { active: scalingRouteId === 'post' }]" @click="scalingRouteId = 'post'">1-Row PG</button>
						<button type="button" :class="['tb-btn', { active: scalingRouteId === 'posts' }]" @click="scalingRouteId = 'posts'">15-Row PG</button>
						<button type="button" :class="['tb-btn', { active: scalingRouteId === 'comment' }]" @click="scalingRouteId = 'comment'">Write Tx</button>
						<button type="button" :class="['tb-btn', { active: scalingRouteId === 'json' }]" @click="scalingRouteId = 'json'">Plain JSON</button>
					</div>
				</div>
			</div>
			<div class="tb-bars">
				<div v-for="r in scalingRows" :key="r.app.id" class="tb-row">
					<div class="tb-label">
						<span class="tb-name">{{ r.app.short }}</span>
						<span class="tb-sub">1c {{ fmt(r.v1) }} · 2c {{ fmt(r.v2) }} · 4c {{ fmt(r.v4) }}</span>
					</div>
					<div class="tb-triple">
						<div class="tb-track tb-thin" :title="`1 CPU: ${fmt(r.v1)} req/s`">
							<div :class="['tb-bar tb-t1', colorClass(r.app.id)]" :style="{ width: `${r.p1.toFixed(1)}%` }"></div>
						</div>
						<div class="tb-track tb-thin" :title="`2 CPUs: ${fmt(r.v2)} req/s`">
							<div :class="['tb-bar tb-t2', colorClass(r.app.id)]" :style="{ width: `${r.p2.toFixed(1)}%` }"></div>
						</div>
						<div class="tb-track tb-thin" :title="`4 CPUs: ${fmt(r.v4)} req/s`">
							<div :class="['tb-bar', colorClass(r.app.id)]" :style="{ width: `${r.p4.toFixed(1)}%` }"></div>
						</div>
					</div>
					<div class="tb-val">
						<strong>{{ r.ratio }}×</strong>
						<span>4c vs 1c</span>
					</div>
				</div>
			</div>
			<div class="tb-footer">
				<span class="tb-foot">Bars from top to bottom: 1 CPU · 2 CPUs · 4 CPUs</span>
			</div>
		</section>

		<!-- Summary Table -->
		<section class="tb-card">
			<div class="tb-header">
				<div>
					<div class="tb-kicker">Complete Verified Numbers · {{ archMeta.chip }} · {{ tierMeta.label }} (CPUs {{ tierMeta.cpus }})</div>
					<h3 class="tb-title">Seroni Implementations — {{ archMeta.short }} · {{ tierMeta.label }}</h3>
				</div>
				<div class="tb-controls">
					<div v-if="archList.length > 1" class="tb-seg" role="group" aria-label="CPU Architecture">
						<button
							v-for="a in archList"
							:key="a.id"
							type="button"
							:class="['tb-btn', { active: activeArch === a.id }]"
							@click="activeArch = a.id"
						>
							{{ a.label }}
						</button>
					</div>
					<div class="tb-seg" role="group" aria-label="Pinned Linux CPUs">
						<button
							v-for="t in data.tiers"
							:key="t.id"
							type="button"
							:class="['tb-btn', { active: activeTier === t.id }]"
							@click="activeTier = t.id"
						>
							{{ t.label }}
						</button>
					</div>
				</div>
			</div>
			<div class="tb-table-wrap">
				<table class="tb-table">
					<thead>
						<tr>
							<th>Implementation</th>
							<th class="num">Startup</th>
							<th class="num">Idle / Peak</th>
							<th class="num">GET /api/text</th>
							<th class="num">GET /api/json</th>
							<th class="num">GET /api/posts/{id}</th>
							<th class="num">GET /api/posts?page</th>
							<th class="num">POST comments</th>
						</tr>
					</thead>
					<tbody>
						<tr v-for="r in tierRows" :key="r.id">
							<td><strong>{{ r.name }}</strong></td>
							<td class="num">{{ r.startupMs }} ms</td>
							<td class="num">{{ r.idleMb }} / {{ r.peakMb }} MB</td>
							<td class="num">{{ fmt(r.metrics.text.rps) }}/s</td>
							<td class="num">{{ fmt(r.metrics.json.rps) }}/s</td>
							<td class="num">{{ fmt(r.metrics.post.rps) }}/s</td>
							<td class="num">{{ fmt(r.metrics.posts.rps) }}/s</td>
							<td class="num">{{ fmt(r.metrics.comment.rps) }}/s</td>
						</tr>
					</tbody>
				</table>
			</div>
		</section>
	</div>
</template>

<style scoped>
.tb-root {
	display: flex;
	flex-direction: column;
	gap: 1.25rem;
	margin-block: 1.5rem;
}
.tb-card {
	border: 1px solid var(--sl-color-hairline);
	border-radius: 0.75rem;
	background: #ffffff;
	padding: 1.25rem;
}
:root[data-theme='dark'] .tb-card {
	background: var(--sl-color-bg-nav);
}
.tb-header {
	display: flex;
	justify-content: space-between;
	align-items: flex-start;
	flex-wrap: wrap;
	gap: 0.75rem;
	margin-bottom: 1rem;
}
.tb-kicker {
	font-family: var(--sl-font-mono);
	font-size: 0.72rem;
	text-transform: uppercase;
	letter-spacing: 0.04em;
	color: var(--sl-color-gray-3);
	margin-bottom: 0.2rem;
}
.tb-title {
	margin: 0;
	font-size: 1.1rem;
	font-weight: 700;
	color: var(--sl-color-white);
}
.tb-desc {
	margin: 0.2rem 0 0;
	font-size: 0.85rem;
	color: var(--sl-color-gray-2);
}
.tb-controls {
	display: flex;
	flex-wrap: wrap;
	gap: 0.5rem;
	align-items: center;
}
.tb-seg {
	display: inline-flex;
	border: 1px solid var(--sl-color-hairline);
	border-radius: 0.5rem;
	padding: 2px;
	background: #f4f4f5;
}
:root[data-theme='dark'] .tb-seg {
	background: var(--sl-color-bg);
}
.tb-btn {
	border: none;
	background: transparent;
	color: var(--sl-color-gray-2);
	font-size: 0.78rem;
	font-weight: 600;
	padding: 0.32rem 0.65rem;
	border-radius: 0.375rem;
	cursor: pointer;
	transition: background 0.15s ease, color 0.15s ease;
}
.tb-btn:hover {
	color: var(--sl-color-white);
}
.tb-btn.active {
	background: var(--sl-color-accent);
	color: var(--sl-color-text-invert);
}
.tb-pills {
	display: flex;
	flex-wrap: wrap;
	gap: 0.4rem;
	margin-bottom: 1rem;
}
.tb-pill {
	border: 1px solid var(--sl-color-hairline);
	background: #ffffff;
	color: var(--sl-color-gray-2);
	font-size: 0.78rem;
	font-weight: 600;
	padding: 0.3rem 0.7rem;
	border-radius: 999px;
	cursor: pointer;
}
:root[data-theme='dark'] .tb-pill {
	background: var(--sl-color-bg);
}
.tb-pill.active {
	border-color: var(--sl-color-accent);
	background: color-mix(in srgb, var(--sl-color-accent) 14%, transparent);
	color: var(--sl-color-white);
}
.tb-bars {
	display: flex;
	flex-direction: column;
	gap: 0.8rem;
}
.tb-row {
	display: grid;
	grid-template-columns: 185px 1fr 95px;
	align-items: center;
	gap: 0.75rem;
}
.tb-row-compact {
	grid-template-columns: 130px 1fr 86px;
}
.tb-label {
	display: flex;
	flex-direction: column;
	min-width: 0;
}
.tb-name {
	font-size: 0.88rem;
	font-weight: 700;
	color: var(--sl-color-white);
}
.tb-sub {
	font-family: var(--sl-font-mono);
	font-size: 0.7rem;
	color: var(--sl-color-gray-3);
}
.tb-track {
	height: 14px;
	border-radius: 999px;
	background: #f1f5f9;
	overflow: hidden;
}
:root[data-theme='dark'] .tb-track {
	background: var(--sl-color-bg);
}
.tb-track.tb-thin {
	height: 7px;
}
.tb-dual,
.tb-triple {
	display: flex;
	flex-direction: column;
	gap: 4px;
}
.tb-bar {
	height: 100%;
	border-radius: 999px;
	transition: width 0.25s ease;
}
.tb-bar.tb-idle {
	opacity: 0.42;
}
.tb-bar.tb-t1 {
	opacity: 0.36;
}
.tb-bar.tb-t2 {
	opacity: 0.68;
}
.tb-java {
	background: #4f46e5;
}
.tb-java-native {
	background: #7c3aed;
}
.tb-go {
	background: #059669;
}
.tb-rust {
	background: #ea580c;
}
.tb-ts-bun {
	background: #d97706;
}
.tb-ts-node {
	background: #0284c7;
}
:root[data-theme='dark'] .tb-java {
	background: #818cf8;
}
:root[data-theme='dark'] .tb-java-native {
	background: #a78bfa;
}
:root[data-theme='dark'] .tb-go {
	background: #34d399;
}
:root[data-theme='dark'] .tb-rust {
	background: #fb923c;
}
:root[data-theme='dark'] .tb-ts-bun {
	background: #fbbf24;
}
:root[data-theme='dark'] .tb-ts-node {
	background: #38bdf8;
}
.tb-val {
	text-align: right;
	font-family: var(--sl-font-mono);
	line-height: 1.2;
}
.tb-val strong {
	display: block;
	font-size: 0.85rem;
	color: var(--sl-color-white);
}
.tb-val span {
	font-size: 0.68rem;
	color: var(--sl-color-gray-3);
}
.tb-footer {
	display: flex;
	justify-content: space-between;
	align-items: center;
	flex-wrap: wrap;
	gap: 0.75rem;
	margin-top: 1rem;
	padding-top: 0.75rem;
	border-top: 1px solid var(--sl-color-hairline);
}
.tb-legend {
	display: flex;
	flex-wrap: wrap;
	gap: 0.85rem;
	font-size: 0.76rem;
	color: var(--sl-color-gray-2);
}
.tb-leg {
	display: inline-flex;
	align-items: center;
	gap: 0.4rem;
}
.tb-dot {
	width: 10px;
	height: 10px;
	border-radius: 3px;
	display: inline-block;
}
.tb-foot {
	font-family: var(--sl-font-mono);
	font-size: 0.72rem;
	color: var(--sl-color-gray-3);
}
.tb-grid-2 {
	display: grid;
	grid-template-columns: repeat(2, minmax(0, 1fr));
	gap: 1.25rem;
}
.tb-table-wrap {
	overflow-x: auto;
}
.tb-table {
	width: 100%;
	border-collapse: collapse;
	font-size: 0.82rem;
}
.tb-table th,
.tb-table td {
	padding: 0.55rem 0.65rem;
	border-bottom: 1px solid var(--sl-color-hairline);
	text-align: left;
	white-space: nowrap;
}
.tb-table th {
	font-size: 0.74rem;
	color: var(--sl-color-gray-3);
	font-weight: 600;
}
.tb-table .num {
	text-align: right;
	font-family: var(--sl-font-mono);
}
@media (max-width: 820px) {
	.tb-grid-2 {
		grid-template-columns: 1fr;
	}
	.tb-row {
		grid-template-columns: 135px 1fr 80px;
	}
}
</style>
