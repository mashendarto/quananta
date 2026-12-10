#!/usr/bin/env node
/**
 * Cross-browser + viewport harness (Task 4.2).
 *
 * Runs the public site in the three engines Playwright ships — Chromium
 * (Chrome/Edge), Firefox, WebKit (Safari) — at the six target viewports and
 * checks: page status, console errors, horizontal overflow, landmarks,
 * broken images, the mobile menu, the team <dialog>, and the contact form's
 * client-side validity.
 *
 * Pest covers the three critical user flows per engine (`--browser`); this
 * harness covers the width matrix and interaction primitives that Pest's
 * device presets do not hit exactly (320–1920, incl. 1920).
 *
 * Usage:
 *   npm run build          # harness serves the production assets
 *   node tools/qa/cross-browser.mjs
 *   node tools/qa/cross-browser.mjs --engine=firefox --width=375
 *
 * Exit code 1 on any failed check. Reports land in docs/qa/.
 */

import { spawn } from 'node:child_process';
import { mkdirSync, writeFileSync } from 'node:fs';
import { createServer } from 'node:net';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import { chromium, firefox, webkit } from 'playwright';

const here = dirname(fileURLToPath(import.meta.url));
const appRoot = resolve(here, '../..');
const repoRoot = resolve(appRoot, '..');
const outDir = resolve(repoRoot, 'docs/qa');
const shotDir = resolve(outDir, 'screenshots');

const args = process.argv.slice(2);
const values = (name) => args.filter((arg) => arg.startsWith(`--${name}=`)).map((arg) => arg.slice(name.length + 3));
const flag = (name, fallback) => values(name).at(-1) ?? fallback;

const engines = {
    chromium: { label: 'Chromium (Chrome/Edge engine)', browser: chromium },
    firefox: { label: 'Firefox (Gecko)', browser: firefox },
    webkit: { label: 'WebKit (Safari engine)', browser: webkit },
};
const selectedEngines = (values('engine').length ? values('engine') : Object.keys(engines)).filter((name) => engines[name]);
const viewports = [
    { width: 320, height: 568 },
    { width: 375, height: 812 },
    { width: 768, height: 1024 },
    { width: 1024, height: 1366 },
    { width: 1440, height: 900 },
    { width: 1920, height: 1080 },
].filter((viewport) => !values('width').length || values('width').includes(String(viewport.width)));

const pages = [
    { path: '/', name: 'home' },
    { path: '/about', name: 'about' },
    { path: '/services', name: 'services' },
    { path: '/blog', name: 'blog' },
    { path: '/case-studies', name: 'case-studies' },
    { path: '/team', name: 'team' },
    { path: '/contact', name: 'contact' },
    { path: '/admin/login', name: 'admin-login' },
];

const failures = [];

// Firefox resolves its profile through Core Foundation, which ignores $HOME and
// is blocked from ~/Library on this macOS build. Point it at a writable dir.
const firefoxHome = process.env.CFFIXED_USER_HOME ?? resolve(process.env.TMPDIR ?? '/private/tmp', 'ff-cross-browser-home');
mkdirSync(firefoxHome, { recursive: true });

// ---------------------------------------------------------------------------
// Local server (same gzip fixture as the a11y/perf harnesses)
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

// ---------------------------------------------------------------------------
// Checks
// ---------------------------------------------------------------------------

function record(status, engine, viewport, page, message) {
    if (status === 'fail') {
        failures.push({ engine, width: viewport.width, page, message });
    }
}

async function auditPage({ page, url, engine, viewport, target }) {
    const consoleErrors = [];
    const jsErrors = [];
    const onConsole = (message) => {
        // Firefox reports failed subresource loads as an empty "Error"; that is
        // a network event, not a script exception, and is covered by the
        // broken-image check instead.
        if (message.type() === 'error' && message.text().trim() !== '' && message.text() !== 'Error'
            && !/NS_BINDING_ABORTED|juggler/i.test(message.text())) {
            consoleErrors.push(message.text());
        }
    };
    const onPageError = (error) => {
        // Juggler is Playwright's Firefox bridge, not site code. It aborts a
        // worker when the context closes mid-navigation.
        if (!/NS_BINDING_ABORTED|juggler/i.test(error.message)) jsErrors.push(error.message);
    };
    page.on('console', onConsole);
    page.on('pageerror', onPageError);

    const response = await page.goto(url, { waitUntil: 'load', timeout: 30_000 });
    const status = response?.status() ?? 0;

    record(status >= 200 && status < 400 ? 'pass' : 'fail', engine, viewport, target.name, `HTTP ${status}`);

    const metrics = await page.evaluate(() => {
        const doc = document.documentElement;
        const broken = [...document.images].filter((img) => img.complete && img.naturalWidth === 0);
        const menuButton = document.querySelector('button[aria-controls="mobile-navigation"]');
        const desktopNav = document.querySelector('header nav[aria-label]');

        return {
            overflow: doc.scrollWidth - doc.clientWidth,
            mainLandmarks: document.querySelectorAll('main').length,
            h1: document.querySelectorAll('h1').length,
            brokenImages: broken.map((img) => img.getAttribute('src')).slice(0, 5),
            menuVisible: menuButton ? getComputedStyle(menuButton).display !== 'none' : false,
            desktopNavVisible: desktopNav ? getComputedStyle(desktopNav).display !== 'none' : false,
        };
    });

    record(metrics.overflow <= 1 ? 'pass' : 'fail', engine, viewport, target.name, `horizontal overflow ${metrics.overflow}px`);
    record(metrics.brokenImages.length === 0 ? 'pass' : 'fail', engine, viewport, target.name, `broken images: ${metrics.brokenImages.join(', ')}`);
    record(consoleErrors.length === 0 ? 'pass' : 'fail', engine, viewport, target.name, `console errors: ${consoleErrors.slice(0, 3).join(' | ')}`);
    record(jsErrors.length === 0 ? 'pass' : 'fail', engine, viewport, target.name, `uncaught JS errors: ${jsErrors.slice(0, 3).join(' | ')}`);

    if (target.name !== 'admin-login') {
        record(metrics.mainLandmarks === 1 ? 'pass' : 'fail', engine, viewport, target.name, `${metrics.mainLandmarks} <main> landmark(s)`);
        record(metrics.h1 === 1 ? 'pass' : 'fail', engine, viewport, target.name, `${metrics.h1} <h1>`);

        // The header switch is the only responsive control that must flip.
        if (viewport.width < 1024) {
            record(metrics.menuVisible ? 'pass' : 'fail', engine, viewport, target.name, 'mobile menu button hidden');
        } else {
            record(metrics.desktopNavVisible ? 'pass' : 'fail', engine, viewport, target.name, 'desktop nav hidden');
        }
    }

    page.off('console', onConsole);
    page.off('pageerror', onPageError);

    return { status, ...metrics, consoleErrors, jsErrors };
}

async function mobileMenu({ page, engine }) {
    const toggle = page.locator('button[aria-controls="mobile-navigation"]');

    if (!(await toggle.isVisible())) {
        failures.push({ engine, width: 375, page: 'nav', message: 'menu button not visible' });
        return;
    }

    await toggle.click();
    await page.waitForTimeout(300);
    const visible = await page.locator('#mobile-navigation a').first().isVisible();
    record(visible ? 'pass' : 'fail', engine, { width: 375 }, 'nav', 'menu did not open');

    await toggle.click();
    await page.waitForTimeout(300);
    const closed = !(await page.locator('#mobile-navigation').first().isVisible());
    record(closed ? 'pass' : 'fail', engine, { width: 375 }, 'nav', 'menu did not close');
}

async function teamDialog({ page, engine }) {
    const trigger = page.locator('button[aria-haspopup="dialog"]').first();

    if (!(await trigger.count())) {
        failures.push({ engine, width: 375, page: 'team', message: 'no team profile trigger' });
        return;
    }

    await trigger.click();
    await page.waitForTimeout(300);
    const open = await page.locator('dialog[open]').count();
    record(open === 1 ? 'pass' : 'fail', engine, { width: 375 }, 'team', `${open} open dialogs`);
    await page.screenshot({ path: resolve(shotDir, `${engine}-team-dialog-375.jpg`), type: 'jpeg', quality: 80 });
    await page.keyboard.press('Escape');
}

async function contactForm({ page, engine }) {
    const fields = { name: 'Rina Uji', email: 'rina@example.test', message: 'Pesan uji lintas browser untuk validasi klien.' };

    for (const [name, value] of Object.entries(fields)) {
        await page.fill(`[name="${name}"]`, value);
    }

    const validity = await page.evaluate(() => {
        const form = document.querySelector('form[action*="/contact"], form[method="post"]');

        return {
            valid: form.checkValidity(),
            required: [...form.querySelectorAll('[required]')].map((field) => field.name),
            submitVisible: Boolean(form.querySelector('button[type="submit"]')),
        };
    });

    record(validity.valid ? 'pass' : 'fail', engine, { width: 375 }, 'contact', 'form invalid with filled fields');
    record(validity.required.includes('name') && validity.required.includes('email') && validity.required.includes('message') ? 'pass' : 'fail', engine, { width: 375 }, 'contact', `required fields: ${validity.required.join(',')}`);
    record(validity.submitVisible ? 'pass' : 'fail', engine, { width: 375 }, 'contact', 'submit button missing');
}

// ---------------------------------------------------------------------------
// Main
// ---------------------------------------------------------------------------

const server = await startServer();
mkdirSync(shotDir, { recursive: true });

const results = [];

try {
    for (const engineName of selectedEngines) {
        const engine = engines[engineName];
        const launchOptions = engineName === 'firefox'
            ? { env: { ...process.env, CFFIXED_USER_HOME: firefoxHome } }
            : {};
        const browser = await engine.browser.launch(launchOptions);

        for (const viewport of viewports) {
            const context = await browser.newContext({ viewport });
            const page = await context.newPage();
            const row = { engine: engineName, width: viewport.width, pages: {} };

            for (const target of pages) {
                row.pages[target.name] = await auditPage({
                    page,
                    url: `${server.url}${target.path}`,
                    engine: engineName,
                    viewport,
                    target,
                });
            }

            if (viewport.width === 375) {
                await page.goto(`${server.url}/`, { waitUntil: 'load' });
                await mobileMenu({ page, engine: engineName });
                await page.goto(`${server.url}/team`, { waitUntil: 'load' });
                await teamDialog({ page, engine: engineName });
                await page.goto(`${server.url}/contact`, { waitUntil: 'load' });
                await contactForm({ page, engine: engineName });
            }

            if (viewport.width === 375 || viewport.width === 1440) {
                await page.goto(`${server.url}/`, { waitUntil: 'load' });
                await page.screenshot({ path: resolve(shotDir, `${engineName}-home-${viewport.width}.jpg`), type: 'jpeg', quality: 78, fullPage: true });
            }

            results.push(row);
            await context.close();
            console.log(`${engineName} ${viewport.width}x${viewport.height} done`);
        }

        await browser.close();
    }
} finally {
    server.stop();
}

const total = results.length * pages.length;
const summary = {
    generatedAt: new Date().toISOString(),
    engines: selectedEngines.map((name) => engines[name].label),
    viewports: viewports.map((viewport) => viewport.width),
    pages: pages.map((page) => page.path),
    pageRuns: total,
    failures,
};

writeFileSync(resolve(outDir, 'cross-browser-latest.json'), JSON.stringify({ summary, results }, null, 2));

const rows = results.map((row) => {
    const failed = failures.filter((failure) => failure.engine === row.engine && failure.width === row.width);
    const cell = failed.length === 0 ? 'PASS' : `FAIL (${failed.length})`;

    return `| ${engines[row.engine].label} | ${row.width} | ${row.pages.home.status} | ${cell} |`;
});

const report = `# Cross-Browser & Viewport Check (latest)

Generated: ${summary.generatedAt}

Engines: ${summary.engines.join(', ')}
Viewports: ${summary.viewports.join(', ')} px
Pages: ${summary.pages.join(', ')}
Runs: ${summary.pageRuns} page loads (+ interactions at 375 px)

| Engine | Width | Home status | Checks |
|---|---:|---:|---|
${rows.join('\n')}

## Checks per page

HTTP status, console errors, uncaught JS errors, horizontal overflow, one
\`<main>\` and one \`<h1>\` (public pages only), broken images, and the
responsive header control (menu button < 1024 px, desktop nav >= 1024 px).

Interactions at 375 px: mobile menu opens/closes, team profile \`<dialog>\`
opens, contact form becomes valid when filled and keeps its required fields.

## Failures

${failures.length === 0 ? 'None.' : failures.map((failure) => `- ${failure.engine} @ ${failure.width}px / ${failure.page}: ${failure.message}`).join('\n')}

## Screenshots

\`docs/qa/screenshots/\` — homepage at 375 and 1440 px per engine, plus the team
dialog at 375 px.

## Limits

- Engines are Playwright builds, not the vendor binaries: Chromium covers
  Chrome and Edge, WebKit covers Safari. No real Edge or iOS device was used.
- "Latest 2 versions" of each browser is not reproducible locally; the run
  pins whatever Playwright ships.
- Firefox on this macOS build needs \`CFFIXED_USER_HOME\` pointing at a writable
  directory; the harness sets it when missing.
- The server is the local PHP built-in server with the gzip fixture, not a
  production web server.
`;

writeFileSync(resolve(outDir, 'cross-browser-latest.md'), report);

console.log(`\n${total} page loads, ${failures.length} failure(s)`);
if (failures.length) {
    for (const failure of failures) console.error(`FAIL ${failure.engine} @ ${failure.width}px ${failure.page}: ${failure.message}`);
    process.exit(1);
}
