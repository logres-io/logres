// @ts-check
import { defineConfig } from 'astro/config';
import starlight from '@astrojs/starlight';
import starlightLinksValidator from 'starlight-links-validator';
import mermaid from 'astro-mermaid';
import vue from '@astrojs/vue';
import { pluginCollapsibleSections } from '@expressive-code/plugin-collapsible-sections';
import { buildSidebar, unplaced } from './src/nav.mjs';

const lost = unplaced();
if (lost.length) throw new Error(`These pages of the site map are in no sidebar (src/nav.mjs): ${lost.join(', ')}`);

// https://astro.build/config
export default defineConfig({
	site: process.env.SITE_URL ?? 'https://docs.logres.io',
	// The framed gallery page is gone: the gallery is a page of its own.
	// Legacy fcdev, fc-server, and flowcatalyst paths redirect to their logres equivalents so old bookmarks keep working.
	redirects: {
		'/framework/ui/gallery': '/ui-kit-gallery/index.html',
		// Standalone mode was removed on 2026-12-18; its page became the page on the platform.
		'/framework/standalone': '/framework/logres-platform/',
		'/start/install-fcdev': '/start/install-logres/',
		'/platform/fcdev': '/platform/logres/',
		'/platform/fc-server': '/platform/logres-server/',
		'/guides/ingestion/fcdev': '/guides/ingestion/logres/',
		'/guides/local/fcdev-everyday': '/guides/local/logres-everyday/',
		'/reference/fcdev-cli': '/reference/logres-cli/',
		'/overview/what-is-flowcatalyst': '/overview/what-is-logres/',
		'/framework/flowcatalyst/module': '/framework/logres/module/',
		'/framework/flowcatalyst/platform-config': '/framework/logres/platform-config/',
		'/framework/flowcatalyst/platform-flags': '/framework/logres/platform-flags/',
		'/framework/flowcatalyst/receivers': '/framework/logres/receivers/',
		'/framework/specs/flowcatalyst': '/framework/specs/logres/',
	},
	integrations: [
		// Must come before Starlight so its remark plugin sees code fences first.
		mermaid({ theme: 'neutral', autoTheme: true }),
		starlight({
			title: 'Logres',
			description: 'Documentation for the Logres platform, SDKs, and the Seroni Go, Java 25, Rust, and TypeScript frameworks.',
			logo: {
				light: './src/assets/logo-light.svg',
				dark: './src/assets/logo-dark.svg',
				replacesTitle: true,
			},
			favicon: '/favicon.svg',
			// The image that chat apps and social sites show for a link to any page.
			head: [
				{ tag: 'meta', attrs: { property: 'og:image', content: 'https://docs.logres.io/og.png' } },
				{ tag: 'meta', attrs: { property: 'og:image:width', content: '1200' } },
				{ tag: 'meta', attrs: { property: 'og:image:height', content: '630' } },
				{ tag: 'meta', attrs: { property: 'og:image:alt', content: 'Logres Docs: Build Multi-Tenant, Event-Driven Business Applications' } },
			],
			social: [
				{ icon: 'external', label: 'logres.io', href: 'https://logres.io' },
				{ icon: 'github', label: 'GitHub', href: 'https://github.com/logres-io' },
			],
			// Edit links are off until the source repository is public.
			// editLink: { baseUrl: 'https://github.com/logres-io/docs/edit/main/' },
			lastUpdated: true,
			customCss: [
				'@fontsource-variable/hanken-grotesk',
				'@fontsource-variable/space-grotesk',
				'@fontsource-variable/jetbrains-mono',
				'./src/styles/custom.css',
				'./src/styles/redesign.css',
			],
			// The navigation is src/nav.mjs: the header and the sidebar of each page come from it.
			routeMiddleware: './src/routeData.ts',
			components: {
				Header: './src/components/overrides/Header.astro',
				Sidebar: './src/components/overrides/Sidebar.astro',
				ThemeSelect: './src/components/overrides/ThemeSelect.astro',
				PageTitle: './src/components/overrides/PageTitle.astro',
				MarkdownContent: './src/components/overrides/MarkdownContent.astro',
			},
			// Code blocks are navy in both themes, with one highlighting theme.
			expressiveCode: {
				// `collapse={1-6}` on a fence folds those lines (imports, boilerplate) behind a
				// "n collapsed lines" bar, so a complete example still reads as its key lines.
				plugins: [pluginCollapsibleSections()],
				themes: ['night-owl'],
				// There is no grammar for Blood yet, and Rust's is close.
				shiki: { langAlias: { blood: 'rust' } },
				useStarlightUiThemeColors: false,
				styleOverrides: {
					borderRadius: '0.625rem',
					borderColor: 'var(--fc-code-line)',
					codeBackground: 'var(--fc-code-bg)',
					codeFontFamily: 'var(--sl-font-mono)',
					codeFontSize: '0.8125rem',
					codeLineHeight: '1.9',
					codePaddingBlock: '0',
					codePaddingInline: '1.25rem',
					collapsibleSections: {
						closedBackgroundColor: 'rgb(255 255 255 / 0.04)',
						closedBorderColor: 'var(--fc-code-line)',
						closedTextColor: 'var(--fc-code-muted)',
						closedFontSize: '0.75rem',
					},
					uiFontFamily: 'var(--sl-font-mono)',
					frames: {
						frameBoxShadowCssValue: 'none',
						editorBackground: 'var(--fc-code-bg)',
						terminalBackground: 'var(--fc-code-bg)',
						editorTabBarBackground: 'var(--fc-code-bg)',
						editorActiveTabBackground: 'var(--fc-code-bg)',
						terminalTitlebarBackground: 'var(--fc-code-bg)',
					},
				},
			},
			plugins: [
				starlightLinksValidator({
					errorOnRelativeLinks: false,
					errorOnInvalidHashes: true,
				}),
			],
			sidebar: buildSidebar(),
		}),
		vue(),
	],
});
