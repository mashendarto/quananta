import { createRequire } from 'node:module';
import { writeFileSync } from 'node:fs';

const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');

const BASE = process.env.QA_BASE ?? 'http://127.0.0.1:8123';
const PATH = process.env.QA_PATH ?? '/__stitch/archive/v1/desktop.render.html';
const OUT = process.env.QA_OUT ?? '/Users/mashendarto/WebApp/Quananta/design/stitch/archive/v1';
const WIDTHS = (process.env.QA_WIDTHS ?? '1440,1280,1024,768,390,360').split(',').map(Number);

const browser = await chromium.launch();
const report = { path: PATH, widths: {} };

for (const width of WIDTHS) {
    const context = await browser.newContext({ viewport: { width, height: 1000 }, deviceScaleFactor: 1 });
    const page = await context.newPage();
    await page.goto(BASE + PATH, { waitUntil: 'networkidle' });
    await page.evaluate(() => document.fonts.ready);

    await page.evaluate(async () => {
        const step = innerHeight;
        for (let y = 0; y < document.documentElement.scrollHeight; y += step) {
            scrollTo(0, y);
            await new Promise((resolve) => setTimeout(resolve, 120));
        }
        scrollTo(0, 0);
    });
    await page.waitForLoadState('networkidle');

    const data = await page.evaluate(() => {
        const box = (el) => {
            if (!el) return null;
            const r = el.getBoundingClientRect();
            return { top: Math.round(r.top + scrollY), left: Math.round(r.left), w: Math.round(r.width), h: Math.round(r.height) };
        };
        const css = (el, p) => (el ? getComputedStyle(el).getPropertyValue(p).trim() : null);
        const lines = (el) => {
            if (!el) return null;
            const lh = parseFloat(css(el, 'line-height'));
            return Math.round(el.getBoundingClientRect().height / lh);
        };
        const q = (s) => document.querySelector(s);
        const qa = (s) => [...document.querySelectorAll(s)];

        const cards = qa('.post-card').map((card) => {
            const img = card.querySelector('img');
            const title = card.querySelector('.post-card-h2');
            const link = card.querySelector('.editorial-read-link');
            const r = img?.getBoundingClientRect();
            return {
                ...box(card),
                img: img ? { ...box(img), ratio: +(r.width / Math.max(1, r.height)).toFixed(2), border: css(img, 'border-top-width'), loading: img.getAttribute('loading'), priority: img.getAttribute('fetchpriority') } : null,
                date: card.querySelector('.post-card-date')?.textContent.trim() ?? null,
                title: { ...box(title), font: css(title, 'font-size'), lines: lines(title) },
                summary: { ...box(card.querySelector('.post-card-summary')), font: css(card.querySelector('.post-card-summary'), 'font-size'), lines: lines(card.querySelector('.post-card-summary')) },
                link: { ...box(link), top: Math.round(link.getBoundingClientRect().top + scrollY) },
            };
        });

        const grid = q('.post-cards-grid');
        const strip = q('.taxonomy-strip-inner');
        const heading = q('.taxonomy-heading');
        const active = q('.taxonomy-link--active');
        const links = qa('.taxonomy-link').map((a) => ({
            text: a.textContent.trim(),
            ...box(a),
            color: css(a, 'color'),
            current: a.getAttribute('aria-current'),
        }));

        return {
            documentHeight: document.documentElement.scrollHeight,
            overflow: document.documentElement.scrollWidth > innerWidth + 1,
            scrollWidth: document.documentElement.scrollWidth,
            sections: qa('[data-section]').map((el) => ({ id: el.dataset.section, ...box(el), hidden: el.hidden || false })),
            hero: {
                ...box(q('.page-hero')),
                back: box(q('.hero-back-link')),
                backColor: css(q('.hero-back-link'), 'color'),
                backH: box(q('.hero-back-link'))?.h,
                h1: { ...box(q('h1')), font: css(q('h1'), 'font-size'), lines: lines(q('h1')) },
                rule: box(q('.page-hero-rule')),
            },
            grid: {
                ...box(grid),
                columns: css(grid, 'grid-template-columns'),
                colGap: css(grid, 'column-gap'),
                rowGap: css(grid, 'row-gap'),
                cards,
            },
            linkTopsAligned: cards.length ? cards.every((c) => c.link.top === cards[0].link.top) : null,
            empty: { ...box(q('.post-empty')), hidden: q('.post-empty')?.hidden },
            pagination: { hidden: q('.pagination-section')?.hidden },
            strip: {
                ...box(strip),
                columns: css(strip, 'grid-template-columns'),
                colGap: css(strip, 'column-gap'),
                borderTop: css(strip, 'border-top-width'),
                heading: { ...box(heading), font: css(heading, 'font-size'), marginBottom: css(heading, 'margin-bottom') },
                links,
                active: active ? { text: active.textContent.trim(), color: css(active, 'color'), decoration: css(active, 'text-decoration-line'), thickness: css(active, 'text-decoration-thickness') } : null,
            },
        };
    });

    report.widths[width] = data;
    await context.close();
}

writeFileSync(`${OUT}/report.json`, JSON.stringify(report, null, 2));
console.log('wrote', `${OUT}/report.json`);
await browser.close();
