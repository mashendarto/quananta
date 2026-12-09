import { createRequire } from 'node:module';
import { writeFileSync } from 'node:fs';

const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');

const BASE = process.env.QA_BASE ?? 'http://127.0.0.1:8123';
const PATH = process.env.QA_PATH ?? '/__stitch/listing-insights/v1/desktop.render.html';
const OUT = process.env.QA_OUT ?? '/Users/mashendarto/WebApp/Quananta/design/stitch/listing-insights/v1';
const WIDTHS = (process.env.QA_WIDTHS ?? '1440,1280,1024,768,390,360').split(',').map(Number);

const browser = await chromium.launch();
const report = { path: PATH, widths: {} };

for (const width of WIDTHS) {
    const context = await browser.newContext({ viewport: { width, height: 1000 }, deviceScaleFactor: 1 });
    const page = await context.newPage();
    await page.goto(BASE + PATH, { waitUntil: 'networkidle' });
    await page.evaluate(() => document.fonts.ready);

    // Lazy images below the fold never decode for a full-page capture unless the
    // viewport has visited them.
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
            const title = card.querySelector('h3');
            const link = card.querySelector('.editorial-read-link');
            const r = img?.getBoundingClientRect();
            return {
                ...box(card),
                img: img ? { ...box(img), ratio: +(r.width / Math.max(1, r.height)).toFixed(2) } : null,
                date: card.querySelector('.post-card-date')?.textContent.trim() ?? null,
                title: { ...box(title), font: css(title, 'font-size'), lines: lines(title) },
                link: { ...box(link), top: Math.round(link.getBoundingClientRect().top + scrollY) },
            };
        });
        const linkTops = cards.map((c) => c.link.top);

        const featured = q('.featured-post');
        const fImg = q('.featured-img');
        const fTitle = q('.featured-h2');
        const fr = fImg?.getBoundingClientRect();

        return {
            documentHeight: document.documentElement.scrollHeight,
            overflow: document.documentElement.scrollWidth > innerWidth + 1,
            scrollWidth: document.documentElement.scrollWidth,
            sections: qa('[data-section]').map((el) => ({ id: el.dataset.section, ...box(el), hidden: el.hidden || false })),
            h1: { ...box(q('h1')), font: css(q('h1'), 'font-size'), lines: lines(q('h1')) },
            hero: { ...box(q('.page-hero')), sub: { ...box(q('.page-hero-sub')), font: css(q('.page-hero-sub'), 'font-size'), lines: lines(q('.page-hero-sub')) }, rule: box(q('.page-hero-rule')) },
            layout: { grid: css(q('.insights-layout'), 'grid-template-columns'), gap: css(q('.insights-layout'), 'column-gap'), content: box(q('.insights-main')), sidebar: box(q('.sidebar-taxonomy')) },
            featured: {
                ...box(featured),
                label: { font: css(q('.featured-label'), 'font-size'), letter: css(q('.featured-label'), 'letter-spacing') },
                img: fImg ? { ...box(fImg), ratio: +(fr.width / Math.max(1, fr.height)).toFixed(2), border: css(fImg, 'border-top-width'), loading: fImg.getAttribute('loading'), priority: fImg.getAttribute('fetchpriority') } : null,
                title: { ...box(fTitle), font: css(fTitle, 'font-size'), lines: lines(fTitle) },
                summary: { ...box(q('.featured-summary')), font: css(q('.featured-summary'), 'font-size'), lines: lines(q('.featured-summary')) },
                meta: box(q('.featured-meta-row')),
            },
            grid: { ...box(q('.post-grid-section')), h2: { ...box(q('.post-grid-h2')), font: css(q('.post-grid-h2'), 'font-size') }, columns: css(q('.post-cards-grid'), 'grid-template-columns'), gap: css(q('.post-cards-grid'), 'gap'), count: cards.length, linksAligned: linkTops.length > 1 && Math.max(...linkTops) - Math.min(...linkTops) <= 1, cards },
            empty: { hidden: q('.post-empty')?.hidden ?? null, text: q('.post-empty')?.textContent.trim() ?? null },
            pagination: { hidden: q('[data-section="pagination"]')?.hidden ?? null },
            sidebar: {
                ...box(q('.sidebar-taxonomy')),
                position: css(q('.sidebar-taxonomy'), 'position'),
                stickyTop: css(q('.sidebar-taxonomy'), 'top'),
                borderLeft: css(q('.sidebar-taxonomy'), 'border-left-width'),
                paddingLeft: css(q('.sidebar-taxonomy'), 'padding-left'),
                headings: qa('.sidebar-heading').map((h) => ({ text: h.textContent.trim(), font: css(h, 'font-size'), letter: css(h, 'letter-spacing') })),
                categories: qa('.sidebar-cat-link').map((a) => ({ text: a.textContent.trim(), ...box(a), href: a.getAttribute('href') })),
                topics: qa('.sidebar-topic-link').map((a) => ({ text: a.textContent.replace(/\s+/g, ' ').trim(), ...box(a), href: a.getAttribute('href') })),
            },
            navActive: q('.nav-trigger--active')?.textContent.trim() ?? null,
            navCurrent: qa('.nav-dropdown-link[aria-current]').map((a) => a.textContent.trim()),
            footer: box(q('.site-footer')),
        };
    });

    // Sticky check: the sidebar should hold its position while the grid scrolls.
    if (width >= 1025) {
        data.sticky = await page.evaluate(async () => {
            const sidebar = document.querySelector('.sidebar-taxonomy');
            const before = Math.round(sidebar.getBoundingClientRect().top);
            scrollTo(0, 900);
            await new Promise((r) => setTimeout(r, 150));
            const after = Math.round(sidebar.getBoundingClientRect().top);
            scrollTo(0, 0);
            return { before, after, held: Math.abs(after - 96) <= 2 };
        });
    }

    report.widths[width] = data;

    // A sticky header is stitched at its scrolled position in a full-page
    // capture, which draws it twice. Flatten it for the screenshot only.
    await page.addStyleTag({ content: 'header{position:static !important}' });
    await page.screenshot({ path: `${OUT}/render-${width}.png`, fullPage: true });
    await context.close();
}

await browser.close();
writeFileSync(`${OUT}/report.json`, JSON.stringify(report, null, 2));
console.log('measured', Object.keys(report.widths).join(', '));