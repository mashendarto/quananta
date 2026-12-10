import { createRequire } from 'node:module';
import { writeFileSync } from 'node:fs';

const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');

const BASE = process.env.QA_BASE ?? 'http://127.0.0.1:8123';
const PATH = process.env.QA_PATH ?? '/__stitch/detail-blog-v1/desktop.render.html';
const OUT = process.env.QA_OUT ?? '/Users/mashendarto/WebApp/Quananta/design/stitch/detail-blog/v1';
const WIDTHS = (process.env.QA_WIDTHS ?? '1440,1280,1024,768,390,360').split(',').map(Number);

const browser = await chromium.launch();
const report = { path: PATH, widths: {} };

for (const width of WIDTHS) {
    const context = await browser.newContext({ viewport: { width, height: 1000 }, deviceScaleFactor: 1 });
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
        const lines = (el) => {
            if (!el) return null;
            const lh = parseFloat(css(el, 'line-height'));
            return Math.round(el.getBoundingClientRect().height / lh);
        };
        const q = (s) => document.querySelector(s);
        const qa = (s) => [...document.querySelectorAll(s)];

        const prose = q('.article-prose p');
        const proseChars = prose ? Math.round(prose.getBoundingClientRect().width / parseFloat(css(prose, 'font-size')) * 1.9) : null;

        const related = qa('.related-card').map((card) => {
            const img = card.querySelector('img');
            const title = card.querySelector('h3');
            const link = card.querySelector('a');
            const r = img?.getBoundingClientRect();
            return {
                ...box(card),
                img: img ? { ...box(img), ratio: +(r.width / r.height).toFixed(2) } : null,
                date: card.querySelector('.related-card-date')?.textContent.trim() ?? null,
                title: { ...box(title), font: css(title, 'font-size'), lines: lines(title) },
                link: { ...box(link), top: Math.round(link.getBoundingClientRect().top + scrollY) },
            };
        });
        const linkTops = related.map((c) => c.link.top);

        return {
            documentHeight: document.documentElement.scrollHeight,
            overflow: document.documentElement.scrollWidth > innerWidth + 1,
            scrollWidth: document.documentElement.scrollWidth,
            sections: qa('[data-section]').map((el) => ({ id: el.dataset.section, ...box(el), hidden: el.hidden })),
            h1: { ...box(q('h1')), font: css(q('h1'), 'font-size'), lineHeight: css(q('h1'), 'line-height'), lines: lines(q('h1')) },
            back: box(q('.article-back-link')),
            meta: { ...box(q('.article-meta-row')), font: css(q('.article-meta-row'), 'font-size') },
            heroRule: box(q('.article-hero-rule')),
            cover: { ...box(q('.article-cover-img')), ratio: +(q('.article-cover-img').getBoundingClientRect().width / q('.article-cover-img').getBoundingClientRect().height).toFixed(2) },
            column: box(q('.article-column')),
            lede: { ...box(q('.article-lede')), font: css(q('.article-lede'), 'font-size'), lineHeight: css(q('.article-lede'), 'line-height') },
            prose: { ...box(prose), font: css(prose, 'font-size'), lineHeight: css(prose, 'line-height'), chars: proseChars },
            tags: { ...box(q('.article-tags')), count: qa('.article-tag').length, labels: qa('.article-tag').map((a) => a.textContent.trim()), minHeight: css(q('.article-tag'), 'min-height') },
            share: { ...box(q('.article-share-row')), labels: qa('.article-share-link').map((a) => a.textContent.trim()) },
            author: { ...box(q('.article-author')), monogram: box(q('.author-monogram')), name: q('.author-name')?.textContent.trim() ?? null, org: q('.author-org')?.textContent.trim() ?? null },
            related: { ...box(q('.related-posts-section')), columns: css(q('.related-posts-grid'), 'grid-template-columns'), gap: css(q('.related-posts-grid'), 'gap'), count: related.length, linksAligned: Math.max(...linkTops) - Math.min(...linkTops) <= 1, cards: related },
            cta: { ...box(q('.cta-band')), h2: box(q('.cta-band-h2')), btn: box(q('.cta-band-btn')) },
            navActive: q('.nav-trigger--active')?.textContent.trim() ?? null,
            footer: box(q('.site-footer')),
        };
    });

    report.widths[width] = data;
    await page.screenshot({ path: `${OUT}/render-${width}.png`, fullPage: true });
    await context.close();
}

await browser.close();
writeFileSync(`${OUT}/report.json`, JSON.stringify(report, null, 2));
console.log(JSON.stringify(report.widths, null, 2));
