/**
 * Gate 2 Home QA — captures the ported Home page at every breakpoint.
 *
 * Run against the local server (the app lives outside this workspace):
 *   node design/qa/home-v1/capture.mjs
 *
 * Writes full-page screenshots plus report.json with the measurements the
 * checklist in design/stitch/home/v1/PORTING-NOTES.md calls for: section
 * order, paddings, metric-label line counts, overflow, and heading breaks.
 */
import { createRequire } from 'node:module';
import { existsSync, mkdirSync, readFileSync, writeFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';

// Resolved from the app's own package.json so Playwright is the version the
// build uses. Set APP_DIR when the application lives somewhere else.
const appDir = process.env.APP_DIR || '/Users/mashendarto/WebApp/Quananta/app';
const require = createRequire(`${appDir}/package.json`);
const { chromium } = require('playwright');

const base = process.env.BASE_URL || 'http://127.0.0.1:8123';
// Evidence lives next to this script (design/qa/home-v1), like chrome-v1.
const out = process.env.OUT_DIR || fileURLToPath(new URL('.', import.meta.url));
mkdirSync(out, { recursive: true });

const widths = [360, 390, 768, 1024, 1280, 1440];
const browser = await chromium.launch();
const report = { capturedAt: new Date().toISOString(), base, widths: {}, dark: {} };

async function settle(page) {
    await page.evaluate(() => document.fonts.ready);
    // Full-page screenshots do not scroll, so lazy images below the fold would
    // stay unloaded and render as blank boxes. Walk the page once, then return
    // to the top and wait for every image to decode.
    await page.evaluate(async () => {
        const step = Math.round(window.innerHeight * 0.8);

        // Promote lazy images for the capture only; the original attribute is
        // kept on the element so the report can still assert eager/lazy.
        document.querySelectorAll('img[loading="lazy"]').forEach((img) => {
            img.dataset.origLoading = img.loading;
            img.loading = 'eager';
        });

        for (let y = 0; y < document.documentElement.scrollHeight; y += step) {
            window.scrollTo(0, y);
            await new Promise((r) => setTimeout(r, 120));
        }

        // Wait for anything now loading, but never block on an image the
        // browser decided not to fetch (lazy images can be deferred again
        // once the viewport returns to the top).
        await Promise.race([
            Promise.all(
                [...document.images].map((img) =>
                    img.complete
                        ? Promise.resolve()
                        : new Promise((r) => {
                              img.addEventListener('load', r, { once: true });
                              img.addEventListener('error', r, { once: true });
                          })
                )
            ),
            new Promise((r) => setTimeout(r, 3000)),
        ]);

        window.scrollTo(0, 0);
    });
    await page.waitForTimeout(400);
}

// Counts rendered text lines with a Range instead of element height, so a
// generous line-height or padding does not read as a wrap.
const lineCount = `(el) => {
    const range = document.createRange();
    range.selectNodeContents(el);
    return new Set([...range.getClientRects()].map((rect) => Math.round(rect.top))).size;
}`;

for (const width of widths) {
    const ctx = await browser.newContext({ viewport: { width, height: 900 }, deviceScaleFactor: 1 });
    const page = await ctx.newPage();
    const errors = [];
    page.on('console', (m) => {
        if (m.type() === 'error') errors.push(m.text().slice(0, 200));
    });
    page.on('pageerror', (e) => errors.push('pageerror: ' + String(e).slice(0, 200)));

    await page.goto(base + '/', { waitUntil: 'networkidle' });
    await settle(page);

    const metrics = await page.evaluate((lineCountSrc) => {
        const lines = eval(lineCountSrc);
        const sections = [...document.querySelectorAll('main [data-section]')];
        const padTop = (el) => parseFloat(getComputedStyle(el).paddingTop);

        const metricLabels = [...document.querySelectorAll('[data-section="hero"] .grid-cols-3 p:last-child')].map(
            (el) => ({ text: el.textContent.trim(), lines: lines(el), size: getComputedStyle(el).fontSize })
        );

        const hero = document.querySelector('[data-section="hero"]');
        const heroImage = hero?.querySelector('img');
        const h1 = hero?.querySelector('h1');
        const ctaH2 = document.querySelector('[data-section="cta-band"] h2');

        return {
            sections: sections.map((s) => s.dataset.section),
            sectionPaddingTop: Object.fromEntries(sections.map((s) => [s.dataset.section, padTop(s)])),
            documentHeight: document.documentElement.scrollHeight,
            overflow: document.documentElement.scrollWidth > window.innerWidth + 1,
            scrollWidth: document.documentElement.scrollWidth,
            h1Lines: h1 ? lines(h1) : null,
            h1Text: h1?.textContent.replace(/\s+/g, ' ').trim(),
            ctaH2Lines: ctaH2 ? lines(ctaH2) : null,
            ctaH2Width: ctaH2 ? Math.round(ctaH2.getBoundingClientRect().width) : null,
            heroImage: heroImage
                ? {
                      width: Math.round(heroImage.getBoundingClientRect().width),
                      height: Math.round(heroImage.getBoundingClientRect().height),
                      ratio: +(heroImage.getBoundingClientRect().width / heroImage.getBoundingClientRect().height).toFixed(3),
                      priority: heroImage.getAttribute('fetchpriority'),
                      natural: `${heroImage.naturalWidth}x${heroImage.naturalHeight}`,
                  }
                : null,
            metricLabels,
            cards: {
                services: document.querySelectorAll('[data-section="services"] article').length,
                caseStudies: document.querySelectorAll('[data-section="case-studies"] article').length,
                team: document.querySelectorAll('[data-section="team"] article').length,
                insights: document.querySelectorAll('[data-section="insights"] article').length,
            },
            lazyImages: [...document.querySelectorAll('[data-section] img')].map((img) => ({
                src: img.getAttribute('src').split('/').pop(),
                loading: img.dataset.origLoading ?? img.getAttribute('loading'),
                width: img.getAttribute('width'),
                height: img.getAttribute('height'),
                loaded: img.complete && img.naturalWidth > 0,
            })),
        };
    }, lineCount);

    report.widths[width] = { ...metrics, consoleErrors: errors };

    // Sticky elements would land mid-page in a full-page shot: the header is
    // position:sticky, and the methodology heading is sticky by design.
    await page.addStyleTag({
        content:
            'header { position: static !important; } [data-section="methodology"] .desk\\:sticky { position: static !important; }',
    });

    // Full-page capture expands the viewport; force every raster to be decoded
    // first or far-down images paint as blank boxes in the tall screenshot.
    await page.evaluate(() =>
        Promise.all([...document.images].map((img) => img.decode().catch(() => {})))
    );
    await page.screenshot({ path: `${out}/home-${width}.jpg`, fullPage: true, type: 'jpeg', quality: 72 });
    await ctx.close();
}

// Dark mode flips the palette, and Lighthouse only audits light mode. Run axe
// colour-contrast in both schemes so the ≥4.5:1 requirement is measured, not
// assumed.
const axePath = `${appDir}/tools/a11y/node_modules/axe-core/axe.min.js`;
report.contrast = {};
if (existsSync(axePath)) {
    const axeSource = readFileSync(axePath, 'utf8');
    for (const scheme of ['light', 'dark']) {
        const ctx = await browser.newContext({
            viewport: { width: 1440, height: 900 },
            colorScheme: scheme,
        });
        const page = await ctx.newPage();
        await page.goto(base + '/', { waitUntil: 'networkidle' });
        await settle(page);
        await page.evaluate(axeSource);
        const result = await page.evaluate(() =>
            axe.run(document, { runOnly: ['color-contrast'] })
        );
        report.contrast[scheme] = result.violations.map((v) => ({
            id: v.id,
            nodes: v.nodes.map((n) => n.target.join(' ')),
        }));
        await ctx.close();
    }
}

// Dark mode at the two reference widths.
for (const width of [1440, 390]) {
    const ctx = await browser.newContext({
        viewport: { width, height: 900 },
        deviceScaleFactor: 1,
        colorScheme: 'dark',
    });
    const page = await ctx.newPage();
    await page.goto(base + '/', { waitUntil: 'networkidle' });
    await settle(page);
    const bg = await page.evaluate(() => ({
        body: getComputedStyle(document.body).backgroundColor,
        method: getComputedStyle(document.querySelector('[data-section="methodology"]')).backgroundColor,
        services: getComputedStyle(document.querySelector('[data-section="services"]')).backgroundColor,
        insights: getComputedStyle(document.querySelector('[data-section="insights"]')).backgroundColor,
        overflow: document.documentElement.scrollWidth > window.innerWidth + 1,
    }));
    report.dark[width] = bg;
    await page.addStyleTag({
        content: 'header { position: static !important; } [data-section="methodology"] .desk\\:sticky { position: static !important; }',
    });
    await page.evaluate(() =>
        Promise.all([...document.images].map((img) => img.decode().catch(() => {})))
    );
    await page.screenshot({ path: `${out}/home-${width}-dark.jpg`, fullPage: true, type: 'jpeg', quality: 72 });
    await ctx.close();
}

writeFileSync(`${out}/report.json`, JSON.stringify(report, null, 2));
console.log(JSON.stringify(report, null, 2));
await browser.close();