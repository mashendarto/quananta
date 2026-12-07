#!/usr/bin/env node
/**
 * Accessibility harness for the public site.
 *
 * Two checks that Lighthouse does not do for us:
 *
 *  1. axe-core with its full rule set. Lighthouse runs axe too, but only a
 *     subset of rules, and it reports a category score rather than the rule
 *     ids and nodes.
 *  2. A real Tab walk. It presses Tab like a keyboard user and checks that the
 *     element receiving focus actually shows a focus indicator. A control with
 *     `focus:outline-none` and no ring replacement is invisible to a keyboard
 *     user and invisible to axe, so this is the only automated way to catch it.
 *
 * Usage:
 *   node tools/a11y/run.mjs                # every URL in /sitemap.xml
 *   node tools/a11y/run.mjs --path=/team   # one page (repeatable)
 *   node tools/a11y/run.mjs --no-tab       # axe only
 *   node tools/a11y/run.mjs --no-server    # audit a running instance
 *
 * Exit code is 0 when nothing is found, 1 when axe reports a violation or the
 * Tab walk finds a control without a visible indicator.
 */

import { spawn } from 'node:child_process';
import { mkdirSync, readFileSync, writeFileSync, existsSync } from 'node:fs';
import { createServer } from 'node:net';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import puppeteer from 'puppeteer-core';
import * as chromeLauncher from 'chrome-launcher';

const here = dirname(fileURLToPath(import.meta.url));
const appRoot = resolve(here, '../..');
const repoRoot = resolve(appRoot, '..');
const outDir = resolve(repoRoot, 'docs/a11y');

const args = process.argv.slice(2);
const values = (name) => args.filter((arg) => arg.startsWith(`--${name}=`)).map((arg) => arg.slice(name.length + 3));
const flag = (name, fallback) => values(name).at(-1) ?? fallback;
const bool = (name) => args.includes(`--${name}`);

const explicitPaths = values('path');
const useServer = !bool('no-server');
const withTab = !bool('no-tab');
const baseUrl = process.env.A11Y_BASE_URL ?? flag('base-url', 'http://127.0.0.1');
const axeSource = readFileSync(resolve(here, 'node_modules/axe-core/axe.min.js'), 'utf8');

// ---------------------------------------------------------------------------
// Local server (same gzip fixture the perf harness uses)
// ---------------------------------------------------------------------------

function freePort() {
    return new Promise((ok, fail) => {
        const server = createServer();
        server.on('error', fail);
        server.listen(0, '127.0.0.1', () => {
            const { port } = server.address();
            server.close(() => ok(port));
        });
    });
}

async function waitForServer(url, timeoutMs = 30_000) {
    const deadline = Date.now() + timeoutMs;

    while (Date.now() < deadline) {
        try {
            const response = await fetch(url, { redirect: 'manual' });
            if (response.status < 500) return;
        } catch {
            // not listening yet
        }
        await new Promise((ok) => setTimeout(ok, 250));
    }

    throw new Error(`Server at ${url} did not answer within ${timeoutMs} ms`);
}

async function startServer() {
    const port = await freePort();
    const url = `http://127.0.0.1:${port}`;

    // The router lives with the perf harness: one gzip fixture, not two.
    const child = spawn(
        'php',
        ['-S', `127.0.0.1:${port}`, '-t', 'public', 'tools/perf/router.php'],
        {
            cwd: appRoot,
            stdio: ['ignore', 'pipe', 'pipe'],
            // Absolute asset URLs are built from APP_URL; if it does not match
            // the audit origin, CSP img-src 'self' blocks the images and axe
            // would judge a page that no visitor ever sees.
            env: { ...process.env, APP_URL: url, ASSET_URL: url },
        }
    );

    let log = '';
    child.stdout.on('data', (chunk) => (log += chunk));
    child.stderr.on('data', (chunk) => (log += chunk));

    try {
        await waitForServer(url);
    } catch (error) {
        child.kill('SIGTERM');
        throw new Error(`${error.message}\n\nphp -S output:\n${log}`);
    }

    return { url, stop: () => child.kill('SIGTERM') };
}

// ---------------------------------------------------------------------------
// URL list
// ---------------------------------------------------------------------------

async function sitemapPaths(base) {
    const response = await fetch(`${base}/sitemap.xml`);
    const xml = await response.text();

    const locs = [...xml.matchAll(/<loc>([^<]+)<\/loc>/g)].map((match) => match[1]);

    return [...new Set(locs)].map((loc) => {
        const url = new URL(loc);

        return `${url.pathname}${url.search}`;
    });
}

// ---------------------------------------------------------------------------
// Checks
// ---------------------------------------------------------------------------

async function runAxe(page) {
    await page.evaluate(axeSource);

    return page.evaluate(async () => {
        const results = await window.axe.run(document, {
            resultTypes: ['violations'],
            // axe's own colour maths disagrees with Lighthouse's in a few
            // gradient cases; colour is already guarded by the Lighthouse
            // budget and by ContrastAndHeadingTest, so it is not re-litigated
            // here.
            rules: { 'color-contrast': { enabled: false } },
        });

        return results.violations.map((violation) => ({
            id: violation.id,
            impact: violation.impact,
            help: violation.help,
            nodes: violation.nodes.map((node) => ({
                target: node.target.join(' '),
                summary: (node.failureSummary ?? '').replace(/\s+/g, ' ').trim(),
            })),
        }));
    });
}

/**
 * Tabs through the page and reports focus stops with no visible indicator.
 *
 * Heuristic: a focused element is "visible" when it has an outline that is not
 * `none` with non-zero width, or a box-shadow. That is what `focus:ring` and the
 * browser default both produce, and what `focus:outline-none` removes. It cannot
 * judge the contrast of the ring, only its presence.
 */
async function tabWalk(page, limit = 80) {
    await page.evaluate(() => {
        window.__a11yStops = [];
        document.addEventListener(
            'focusin',
            (event) => {
                const element = event.target;
                const style = getComputedStyle(element);
                const outlineWidth = parseFloat(style.outlineWidth) || 0;
                const hasOutline = style.outlineStyle !== 'none' && outlineWidth > 0;
                const hasShadow = style.boxShadow !== 'none' && !style.boxShadow.includes('rgba(0, 0, 0, 0) 0px 0px 0px 0px');

                window.__a11yStops.push({
                    tag: element.tagName.toLowerCase(),
                    id: element.id || null,
                    text: (element.innerText ?? element.value ?? '').replace(/\s+/g, ' ').trim().slice(0, 60),
                    label: element.getAttribute('aria-label'),
                    visible: hasOutline || hasShadow,
                });
            },
            true
        );
    });

    for (let i = 0; i < limit; i += 1) {
        await page.keyboard.press('Tab');
    }

    return page.evaluate(() => window.__a11yStops);
}

// ---------------------------------------------------------------------------
// Main
// ---------------------------------------------------------------------------

const manifest = resolve(appRoot, 'public/build/manifest.json');
if (!existsSync(manifest)) {
    console.error('public/build/manifest.json is missing — run `npm run build` first.');
    process.exit(1);
}

const server = useServer ? await startServer() : null;
const target = server?.url ?? baseUrl;

const paths = explicitPaths.length > 0 ? explicitPaths : await sitemapPaths(target);

const chrome = await chromeLauncher.launch({
    chromeFlags: [
        '--headless=new',
        '--no-first-run',
        '--no-default-browser-check',
        '--disable-gpu',
        '--disable-dev-shm-usage',
        ...(process.env.CI ? ['--no-sandbox', '--disable-setuid-sandbox'] : []),
    ],
});

const browser = await puppeteer.connect({ browserURL: `http://127.0.0.1:${chrome.port}` });

const pages = [];

try {
    for (const path of paths) {
        const page = await browser.newPage();
        await page.setViewport({ width: 412, height: 823, deviceScaleFactor: 1 });

        try {
            await page.goto(`${target}${path}`, { waitUntil: 'load', timeout: 30_000 });

            const violations = await runAxe(page);
            const stops = withTab ? await tabWalk(page) : [];
            const unreachable = stops.filter((stop) => !stop.visible);

            pages.push({ path, violations, stops: stops.length, unreachable });

            const status = violations.length > 0 || unreachable.length > 0 ? 'FAIL' : 'ok';
            console.log(
                `${status.padEnd(5)} ${path.padEnd(34)} axe ${String(violations.length).padStart(2)} ` +
                    `tab ${String(stops.length).padStart(2)} no-focus ${unreachable.length}`
            );
        } finally {
            await page.close();
        }
    }
} finally {
    await browser.disconnect();
    await chrome.kill();
    server?.stop();
}

const totalViolations = pages.reduce((sum, page) => sum + page.violations.length, 0);
const totalUnreachable = pages.reduce((sum, page) => sum + page.unreachable.length, 0);

mkdirSync(outDir, { recursive: true });

const report = {
    stamp: new Date().toISOString().replace(/\.\d+Z$/, 'Z'),
    baseUrl: target,
    axe: JSON.parse(readFileSync(resolve(here, 'node_modules/axe-core/package.json'), 'utf8')).version,
    pagesAudited: pages.length,
    totalViolations,
    totalUnreachable,
    pages,
};

writeFileSync(resolve(outDir, 'latest.json'), `${JSON.stringify(report, null, 2)}\n`);

const markdown = [
    '# Accessibility audit',
    '',
    `Run: ${report.stamp}`,
    '',
    `| | |`,
    `|---|---|`,
    `| Base URL | \`${target}\` |`,
    `| axe-core | ${report.axe} |`,
    `| Pages | ${report.pagesAudited} (from /sitemap.xml) |`,
    `| Rules | full axe rule set, colour-contrast excluded (guarded by the Lighthouse budget) |`,
    '',
    '## Summary',
    '',
    `- axe violations: **${totalViolations}**`,
    `- Focus stops without a visible indicator: **${totalUnreachable}**`,
    '',
];

const byRule = new Map();

for (const page of pages) {
    for (const violation of page.violations) {
        const entry = byRule.get(violation.id) ?? { ...violation, paths: [] };
        entry.paths.push(page.path);
        byRule.set(violation.id, entry);
    }
}

if (byRule.size > 0) {
    markdown.push('## axe violations', '');

    for (const violation of byRule.values()) {
        markdown.push(
            `### \`${violation.id}\` — ${violation.impact}`,
            '',
            violation.help,
            '',
            `Pages: ${[...new Set(violation.paths)].map((path) => `\`${path}\``).join(', ')}`,
            ''
        );

        for (const node of violation.nodes.slice(0, 5)) {
            markdown.push(`- \`${node.target}\` — ${node.summary}`);
        }

        markdown.push('');
    }
}

if (totalUnreachable > 0) {
    markdown.push('## Focus stops without a visible indicator', '');

    for (const page of pages) {
        for (const stop of page.unreachable) {
            markdown.push(
                `- \`${page.path}\` — \`${stop.tag}${stop.id ? `#${stop.id}` : ''}\` ` +
                    `"${stop.text || stop.label || ''}"`
            );
        }
    }

    markdown.push('');
}

if (totalViolations === 0 && totalUnreachable === 0) {
    markdown.push('**Result: no axe violations and every focus stop shows an indicator.**', '');
}

writeFileSync(resolve(outDir, 'latest.md'), markdown.join('\n'));

console.log(`\nReport written to docs/a11y/latest.md`);
console.log(`${totalViolations} axe violation(s), ${totalUnreachable} focus stop(s) without indicator`);

if (totalViolations > 0 || totalUnreachable > 0) {
    process.exit(1);
}
