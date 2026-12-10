import { createRequire } from 'node:module';
import { writeFileSync } from 'node:fs';

const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');

const BASE = process.env.QA_BASE ?? 'http://127.0.0.1:8123';
const PATH = process.env.QA_PATH ?? '/case-studies';
const OUT = process.env.QA_OUT ?? '/Users/mashendarto/WebApp/Quananta/design/qa/case-listing-v1';
const WIDTHS = (process.env.QA_WIDTHS ?? '1440,1280,1024,768,390,360').split(',').map(Number);
const DARK = process.env.QA_DARK === '1';

const browser = await chromium.launch();
const report = { path: PATH, dark: DARK, widths: {} };

for (const width of WIDTHS) {
    const context = await browser.newContext({
        viewport: { width, height: 1000 },
        colorScheme: DARK ? 'dark' : 'light',
        deviceScaleFactor: 1,
    });
    const page = await context.newPage();
    await page.goto(BASE + PATH, { waitUntil: 'networkidle' });
    await page.evaluate(() => document.fonts.ready);

    const data = await page.evaluate(() => {
        const box = (el) => {
            if (!el) return null;
            const r = el.getBoundingClientRect();
            return { top: Math.round(r.top + scrollY), left: Math.round(r.left), w: Math.round(r.width), h: Math.round(r.height) };
        };
        const css = (el, p) => (el ? getComputedStyle(el).getPropertyValue(p).trim() : null);
        const lines = (el) => (el ? Math.round(el.getBoundingClientRect().height / parseFloat(css(el, 'line-height'))) : null);
        const q = (s) => document.querySelector(s);
        const qa = (s) => [...document.querySelectorAll(s)];

        const items = qa('[data-section="case-grid"] article').map((item) => {
            const img = item.querySelector('img');
            const link = item.querySelector('a[href*="/case-studies/"]');
            return {
                ...box(item),
                img: img
                    ? { ...box(img), ratio: +(img.getBoundingClientRect().width / img.getBoundingClientRect().height).toFixed(2), loading: img.getAttribute('loading'), priority: img.getAttribute('fetchpriority') }
                    : null,
                client: item.querySelector('p')?.textContent.trim() ?? null,
                title: { ...box(item.querySelector('h2')), font: css(item.querySelector('h2'), 'font-size'), lines: lines(item.querySelector('h2')) },
                summaryLines: lines(item.querySelector('.line-clamp-3')),
                link: { ...box(link), h: Math.round(link.getBoundingClientRect().height), top: Math.round(link.getBoundingClientRect().top + scrollY), bottom: Math.round(link.getBoundingClientRect().bottom + scrollY) },
            };
        });

        const linkTops = items.map((i) => i.link.top);

        return {
            documentHeight: document.documentElement.scrollHeight,
            overflow: document.documentElement.scrollWidth > innerWidth + 1,
            scrollWidth: document.documentElement.scrollWidth,
            sections: qa('[data-section]').map((el) => ({ id: el.dataset.section, ...box(el), hidden: el.hidden })),
            h1: { ...box(q('h1')), font: css(q('h1'), 'font-size'), lineHeight: css(q('h1'), 'line-height') },
            sub: { ...box(q('h1 + p')), font: css(q('h1 + p'), 'font-size'), maxWidth: css(q('h1 + p'), 'max-width') },
            hero: { padTop: css(q('[data-section="page-hero"]'), 'padding-top'), padBottom: css(q('[data-section="page-hero"]'), 'padding-bottom') },
            filter: {
                input: box(q('#case-search')),
                select: box(q('#case-service')),
                submit: box(q('button[type="submit"]')),
                clear: box(q('[data-section="filter-bar"] a')),
                results: q('[data-section="filter-bar"] p')?.textContent.trim() ?? null,
            },
            grid: { columns: css(q('[data-section="case-grid"] .grid'), 'grid-template-columns'), rowGap: css(q('[data-section="case-grid"] .grid'), 'row-gap'), count: items.length, linksAligned: Math.max(...linkTops) - Math.min(...linkTops) <= 1, items },
            empty: { present: qa('[data-section="case-grid"] h2').length === 0, text: q('[data-section="case-grid"] > div > div > p')?.textContent.trim() ?? null },
            pagination: { present: !!q('[data-section="pagination"]'), text: q('[data-section="pagination"] nav')?.textContent.replace(/\s+/g, ' ').trim() ?? null, active: q('[data-section="pagination"] [aria-current="page"]')?.textContent.trim() ?? null },
            navActive: q('[aria-current="page"]')?.textContent.trim() ?? null,
        };
    });

    report.widths[width] = data;
    await page.screenshot({ path: `${OUT}/${DARK ? 'dark' : 'render'}-${width}.png`, fullPage: true });
    await context.close();
}

await browser.close();
writeFileSync(`${OUT}/${DARK ? 'report-dark.json' : 'report.json'}`, JSON.stringify(report, null, 2));
console.log(JSON.stringify(report.widths, null, 2));