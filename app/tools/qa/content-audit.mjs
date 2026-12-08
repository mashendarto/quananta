#!/usr/bin/env node
/**
 * Content review crawler (Task 4.3).
 *
 * Crawls the public site in both locales, then reports for every page:
 * HTTP status, <title>/meta description length, <h1> count, broken or
 * placeholder-sized images, internal links, word count, and copy that still
 * looks like demo data (e.g. "Contoh", "lorem", test phone numbers).
 *
 * It is an evidence collector, not a truth checker: it cannot tell whether
 * "Rp 2T+" or a named partner bank is accurate. Those claims are listed for
 * human review in docs/qa/content-review.md.
 *
 * Usage:
 *   npm run build
 *   node tools/qa/content-audit.mjs
 *
 * Exit code 1 on hard failures (HTTP error, missing title/meta, broken image,
 * wrong <h1> count). Warnings (tiny images, demo copy) do not fail the run.
 */

import { spawn } from 'node:child_process';
import { mkdirSync, writeFileSync } from 'node:fs';
import { createServer } from 'node:net';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import { chromium } from 'playwright';

const here = dirname(fileURLToPath(import.meta.url));
const appRoot = resolve(here, '../..');
const repoRoot = resolve(appRoot, '..');
const outDir = resolve(repoRoot, 'docs/qa');

const DEMO_COPY = /\b(contoh|lorem ipsum|dummy|test-01|1234-5678|example\.(com|test)|TODO|FIXME)\b/i;
const MAX_PAGES = 80;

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
    const child = spawn('php', ['-S', `127.0.0.1:${port}`, '-t', 'public', 'tools/perf/router.php'], {
        cwd: appRoot,
        stdio: ['ignore', 'pipe', 'pipe'],
        env: { ...process.env, APP_URL: url, ASSET_URL: url },
    });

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

function isCrawlable(url) {
    return url.origin === origin
        && !/^\/admin(\/|$)/.test(url.pathname)
        && !/^\/logout(\/|$)/.test(url.pathname)
        && !/\.(xml|json|jpe?g|png|webp|gif|svg|pdf|zip|css|js)$/i.test(url.pathname);
}

const hardFailures = [];
const warnings = [];
let origin = '';

const server = await startServer();
origin = server.url;

const browser = await chromium.launch();
const context = await browser.newContext({ viewport: { width: 1440, height: 900 } });
const page = await context.newPage();

const queue = ['/', '/en'];
const seen = new Set();
const rows = [];

try {
    while (queue.length && rows.length < MAX_PAGES) {
        const path = queue.shift();
        const url = new URL(path, server.url).href;
        const key = new URL(url).pathname + new URL(url).search;

        if (seen.has(key)) continue;
        seen.add(key);

        const consoleErrors = [];
        const onConsole = (message) => {
            if (message.type() !== 'error') return;
            const text = message.text();
            if (text.trim() === '' || text === 'Error') return;
            consoleErrors.push(text);
        };
        page.on('console', onConsole);

        let response;
        try {
            response = await page.goto(url, { waitUntil: 'load', timeout: 30_000 });
        } catch (error) {
            hardFailures.push({ url, message: `navigation failed: ${error.message.split('\n')[0]}` });
            page.off('console', onConsole);
            continue;
        }

        const status = response?.status() ?? 0;

        if (status < 200 || status >= 400) {
            hardFailures.push({ url, message: `HTTP ${status}` });
        }

        // Lazy images are below the fold on several pages; force them to load
        // before judging naturalWidth so "not fetched yet" is not reported as
        // a broken image.
        await page.evaluate(async () => {
            await Promise.all([...document.images].map(async (img) => {
                img.loading = 'eager';
                try {
                    await img.decode();
                } catch {
                    // Decode failures are reported below via naturalWidth === 0.
                }
            }));
        });

        const audit = await page.evaluate(() => {
            const meta = document.querySelector('meta[name="description"]')?.content ?? '';
            const images = [...document.images].map((img) => ({
                src: img.currentSrc || img.getAttribute('src') || '',
                naturalWidth: img.naturalWidth,
                complete: img.complete,
            }));
            const links = [...document.querySelectorAll('a[href]')].map((anchor) => anchor.href);

            return {
                lang: document.documentElement.lang ?? '',
                title: document.title.trim(),
                description: meta.trim(),
                h1: document.querySelectorAll('h1').length,
                text: document.body.innerText,
                wordCount: document.body.innerText.trim().split(/\s+/).filter(Boolean).length,
                images,
                links,
            };
        });

        const brokenImages = audit.images.filter((image) => image.complete && image.naturalWidth === 0).map((image) => image.src);
        const tinyImages = audit.images.filter((image) => image.complete && image.naturalWidth > 0 && image.naturalWidth < 32).map((image) => image.src);
        const demoMatches = [...new Set((audit.text.match(new RegExp(DEMO_COPY, 'gi')) ?? []).map((match) => match.trim()))];

        if (!audit.title) hardFailures.push({ url, message: 'missing <title>' });
        if (!audit.description) hardFailures.push({ url, message: 'missing meta description' });
        if (audit.h1 !== 1) hardFailures.push({ url, message: `${audit.h1} <h1> element(s)` });
        if (brokenImages.length) hardFailures.push({ url, message: `broken images: ${brokenImages.join(', ')}` });
        if (tinyImages.length) warnings.push({ url, message: `placeholder-sized images: ${tinyImages.join(', ')}` });
        if (demoMatches.length) warnings.push({ url, message: `demo copy: ${demoMatches.join(', ')}` });
        if (consoleErrors.length) warnings.push({ url, message: `console errors: ${consoleErrors.slice(0, 3).join(' | ')}` });

        rows.push({
            url: new URL(url).pathname,
            status,
            lang: audit.lang,
            title: audit.title,
            titleLength: audit.title.length,
            description: audit.description,
            descriptionLength: audit.description.length,
            h1: audit.h1,
            images: audit.images.length,
            tinyImages: tinyImages.length,
            brokenImages: brokenImages.length,
            words: audit.wordCount,
            demoMatches,
        });

        for (const link of audit.links) {
            let parsed;

            try {
                parsed = new URL(link);
            } catch {
                continue;
            }

            if (!isCrawlable(parsed)) continue;

            const nextKey = parsed.pathname + parsed.search;
            if (!seen.has(nextKey)) queue.push(parsed.pathname + parsed.search);
        }

        page.off('console', onConsole);
    }

    // Duplicate metadata across pages makes search results ambiguous.
    const titleGroups = groupBy(rows, (row) => row.title);
    for (const [title, group] of titleGroups) {
        if (title && group.length > 1) warnings.push({ url: group.map((row) => row.url).join(', '), message: `duplicate <title>: ${title}` });
    }

    const descriptionGroups = groupBy(rows, (row) => row.description);
    for (const [description, group] of descriptionGroups) {
        if (description && group.length > 1) warnings.push({ url: group.map((row) => row.url).join(', '), message: 'duplicate meta description' });
    }

    function groupBy(items, key) {
        const groups = new Map();
        for (const item of items) {
            const value = key(item);
            groups.set(value, [...(groups.get(value) ?? []), item]);
        }
        return groups;
    }
} finally {
    await browser.close();
    server.stop();
}

mkdirSync(outDir, { recursive: true });

// Strip the ephemeral local origin so the committed report stays readable.
const stripOrigin = (value) => (typeof value === 'string' ? value.split(server.url).join('') : value);
for (const failure of hardFailures) {
    failure.url = stripOrigin(failure.url);
    failure.message = stripOrigin(failure.message);
}
for (const warning of warnings) {
    warning.url = stripOrigin(warning.url);
    warning.message = stripOrigin(warning.message);
}

const generatedAt = new Date().toISOString();
const summary = {
    generatedAt,
    pages: rows.length,
    hardFailures: hardFailures.length,
    warnings: warnings.length,
};

writeFileSync(resolve(outDir, 'content-audit-latest.json'), JSON.stringify({ summary, rows, hardFailures, warnings }, null, 2));

const table = [
    '| Page | Status | Title | Meta | `<h1>` | Images | Tiny | Words |',
    '|---|---:|---:|---:|---:|---:|---:|---:|',
    ...rows.map((row) => `| \`${row.url}\` | ${row.status} | ${row.titleLength} | ${row.descriptionLength} | ${row.h1} | ${row.images} | ${row.tinyImages} | ${row.words} |`),
];

const report = `# Content Audit (latest)

Generated: ${generatedAt}

Crawled: ${rows.length} pages (ID + EN), Chromium at 1440 px.
Hard failures: ${hardFailures.length}. Warnings: ${warnings.length}.

${table.join('\n')}

## Warnings

${warnings.length === 0 ? 'None.' : warnings.map((warning) => `- \`${warning.url}\` — ${warning.message}`).join('\n')}

## Hard failures

${hardFailures.length === 0 ? 'None.' : hardFailures.map((failure) => `- \`${failure.url}\` — ${failure.message}`).join('\n')}

## What this does not cover

- Truth of marketing claims (figures, named banks, certifications, client names).
- Whether copy matches the business owner's intent or tone.
- Search ranking and keyword performance.
- Real SMTP delivery: the contact flow is tested separately.
`;

writeFileSync(resolve(outDir, 'content-audit-latest.md'), report);

console.log(`${rows.length} pages crawled, ${hardFailures.length} hard failure(s), ${warnings.length} warning(s)`);
for (const failure of hardFailures) console.error(`FAIL ${failure.url}: ${failure.message}`);
for (const warning of warnings) console.warn(`WARN ${warning.url}: ${warning.message}`);

if (hardFailures.length) process.exit(1);
