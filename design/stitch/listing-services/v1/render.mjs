/**
 * Renders the Stitch export for review and measures the numbers quoted in
 * score-a.md. The page is a static export (Google Fonts CDN), so open it with
 * file:// and let the browser fetch the fonts.
 *
 *   node design/stitch/listing-services/v1/render.mjs
 */
import { createRequire } from 'node:module';
import { writeFileSync } from 'node:fs';
import { fileURLToPath, pathToFileURL } from 'node:url';

const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');

const here = fileURLToPath(new URL('.', import.meta.url));
const url = pathToFileURL(`${here}desktop.html`).href;

const browser = await chromium.launch();
const report = { widths: {} };

for (const width of [1440, 1024, 768, 390]) {
    const page = await (await browser.newContext({ viewport: { width, height: 1000 } })).newPage();
    await page.goto(url, { waitUntil: 'networkidle' });
    await page.evaluate(() => document.fonts.ready);

    const data = await page.evaluate(() => {
        const box = (el) => {
            if (!el) return null;
            const r = el.getBoundingClientRect();
            return { top: Math.round(r.top + scrollY), left: Math.round(r.left), width: Math.round(r.width), height: Math.round(r.height) };
        };
        const style = (el, prop) => (el ? getComputedStyle(el).getPropertyValue(prop) : null);
        const h1 = document.querySelector('h1');
        const grid = document.querySelector('.service-grid');
        const item = document.querySelector('.service-item');
        const input = document.querySelector('.search-input');
        const submit = document.querySelector('.search-submit');
        const hero = document.querySelector('.page-hero');
        const search = document.querySelector('.search-strip');
        const gridSection = document.querySelector('.service-grid-section');

        return {
            documentHeight: document.documentElement.scrollHeight,
            overflow: document.documentElement.scrollWidth > window.innerWidth + 1,
            sections: [...document.querySelectorAll('[data-section]')].map((el) => el.dataset.section),
            h1: {
                ...box(h1),
                fontSize: style(h1, 'font-size'),
                lineHeight: style(h1, 'line-height'),
                lines: Math.round(h1.getBoundingClientRect().height / parseFloat(style(h1, 'line-height'))),
                letterSpacing: style(h1, 'letter-spacing'),
            },
            hero: box(hero),
            heroPadding: style(hero, 'padding'),
            search: box(search),
            searchPadding: style(search, 'padding'),
            input: box(input),
            submit: box(submit),
            gridSection: box(gridSection),
            gridSectionPadding: style(gridSection, 'padding'),
            columns: style(grid, 'grid-template-columns').split(' ').length,
            columnWidths: style(grid, 'grid-template-columns'),
            gap: style(grid, 'gap'),
            item: box(item),
            itemBorderTop: style(item, 'border-top-width'),
            itemPaddingTop: style(item, 'padding-top'),
            titleFontSize: style(document.querySelector('.service-title'), 'font-size'),
            descFontSize: style(document.querySelector('.service-desc'), 'font-size'),
            descWidth: box(document.querySelector('.service-desc'))?.width,
            descLines: Math.round(document.querySelector('.service-desc').getBoundingClientRect().height / parseFloat(style(document.querySelector('.service-desc'), 'line-height'))),
            linkMinHeight: style(document.querySelector('.service-link'), 'min-height'),
            serviceLinks: [...document.querySelectorAll('.service-link')].map((a) => a.getAttribute('href')),
            emptyHidden: document.querySelector('[data-section="empty-state"]')?.hidden ?? null,
            clearHidden: document.querySelector('.search-clear')?.hidden ?? null,
            resultsHidden: document.querySelector('.search-results-line')?.hidden ?? null,
            form: (() => { const f = document.querySelector('form[role="search"]'); return { action: f.getAttribute('action'), method: f.getAttribute('method') }; })(),
        };
    });

    report.widths[width] = data;

    if (width === 1440) {
        await page.screenshot({ path: `${here}render-1440.jpg`, fullPage: true });
    }
    if (width === 390) {
        await page.screenshot({ path: `${here}render-390.jpg`, fullPage: true });
    }
    if (width === 768) {
        await page.screenshot({ path: `${here}render-768.jpg`, fullPage: true });
    }
    await page.context().close();
}

writeFileSync(`${here}report.json`, `${JSON.stringify(report, null, 4)}\n`);
console.log(JSON.stringify({
    sections: report.widths[1440].sections,
    h1: report.widths[1440].h1,
    columns: [1440, 1024, 768, 390].map((w) => [w, report.widths[w].columns]),
    overflow: [1440, 1024, 768, 390].map((w) => [w, report.widths[w].overflow]),
    descLines: report.widths[1440].descLines,
    links: report.widths[1440].serviceLinks.length,
}, null, 2));
await browser.close();
