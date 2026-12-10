import { createRequire } from 'node:module';
import { writeFileSync } from 'node:fs';

const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');

const BASE = process.env.QA_BASE ?? 'http://127.0.0.1:8123';
const PATH = process.env.QA_PATH ?? '/blog/membaca-siklus-suku-bunga-pembiayaan';
const OUT = process.env.QA_OUT ?? '/Users/mashendarto/WebApp/Quananta/design/qa/detail-blog-v1';
const WIDTHS = (process.env.QA_WIDTHS ?? '1440,1280,1024,768,390,360').split(',').map(Number);

const browser = await chromium.launch();
const report = { path: PATH, widths: {} };

for (const width of WIDTHS) {
    const context = await browser.newContext({ viewport: { width, height: 1000 }, deviceScaleFactor: 1 });
    const page = await context.newPage();
    await page.goto(BASE + PATH, { waitUntil: 'networkidle' });
    await page.evaluate(() => document.fonts.ready);

    // Lazy images below the fold do not decode for a full-page capture unless
    // the viewport has visited them; walk the page once so the screenshots show
    // the same images the audit loads.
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
        const q = (s) => document.querySelector(s);
        const qa = (s) => [...document.querySelectorAll(s)];

        const h1 = q('h1');
        const h1Lines = (() => {
            if (!h1) return null;
            const lh = parseFloat(css(h1, 'line-height'));
            return Math.round(h1.getBoundingClientRect().height / lh);
        })();

        const related = qa('[data-section="related-posts"] article').map((card) => {
            const img = card.querySelector('img');
            const title = card.querySelector('h3');
            const link = card.querySelector('a[href*="/blog/"]');
            const r = img?.getBoundingClientRect();
            return {
                ...box(card),
                img: img ? { ...box(img), ratio: +(r.width / r.height).toFixed(2) } : null,
                date: card.querySelector('p')?.textContent.trim() ?? null,
                title: { ...box(title), font: css(title, 'font-size'), lines: title ? Math.round(title.getBoundingClientRect().height / parseFloat(css(title, 'line-height'))) : null },
                link: { ...box(link), top: Math.round(link.getBoundingClientRect().top + scrollY) },
            };
        });
        const linkTops = related.map((c) => c.link.top);

        return {
            documentHeight: document.documentElement.scrollHeight,
            overflow: document.documentElement.scrollWidth > innerWidth + 1,
            scrollWidth: document.documentElement.scrollWidth,
            sections: qa('[data-section]').map((el) => ({ id: el.dataset.section, ...box(el) })),
            h1: { ...box(h1), font: css(h1, 'font-size'), lineHeight: css(h1, 'line-height'), lines: h1Lines },
            back: box(qa('[data-section="article-hero"] a[href$="/blog"]').find((a) => a.textContent.includes('Kembali'))),
            meta: { ...box(q('[data-section="article-hero"] .flex.flex-col')), font: css(q('[data-section="article-hero"] .flex.flex-col'), 'font-size') },
            heroRule: box(q('[data-section="article-hero"] hr')),
            cover: box(q('[data-section="cover"] img')),
            column: box(q('[data-section="article-body"] .max-w-\\[720px\\]')),
            lede: { ...box(q('[data-section="article-body"] p')), font: css(q('[data-section="article-body"] p'), 'font-size') },
            prose: { ...box(q('.article-prose')), font: css(q('.article-prose p'), 'font-size'), lineHeight: css(q('.article-prose p'), 'line-height') },
            tags: { ...box(q('[data-section="article-body"] .gap-x-6')), count: qa('[data-section="article-body"] a[href*="/blog/tag/"]').length },
            share: box(q('[data-section="article-body"] .items-start')),
            author: { ...box(q('[data-section="article-body"] .rounded-full')), name: qa('[data-section="article-body"] .font-semibold').pop()?.textContent.trim() ?? null },
            related: { ...box(q('[data-section="related-posts"]')), columns: css(q('[data-section="related-posts"] .grid'), 'grid-template-columns'), gap: css(q('[data-section="related-posts"] .grid'), 'gap'), count: related.length, linksAligned: linkTops.length ? Math.max(...linkTops) - Math.min(...linkTops) <= 1 : null, cards: related },
            cta: box(q('[data-section="cta-band"]')),
            navActive: q('nav [aria-current="page"]')?.textContent.trim() ?? null,
            footer: box(q('footer')),
        };
    });

    report.widths[width] = data;

    // A sticky header is stitched at its scrolled position in a full-page
    // capture, which draws it twice. Flatten it for the screenshot only.
    await page.addStyleTag({ content: 'header{position:static !important}' });
    await page.screenshot({ path: `${OUT}/render-${width}.png`, fullPage: true });
    await context.close();
}

await browser.close();
writeFileSync(`${OUT}/report.json`, JSON.stringify(report, null, 2));
console.log(JSON.stringify(report.widths, null, 2));