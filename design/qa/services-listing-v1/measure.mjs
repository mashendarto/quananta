import { createRequire } from 'node:module';
import { writeFileSync } from 'node:fs';

const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');

const BASE = process.env.QA_BASE ?? 'http://127.0.0.1:8123';
const PATH = process.env.QA_PATH ?? '/services';
const OUT = process.env.QA_OUT ?? '/Users/mashendarto/WebApp/Quananta/design/qa/services-listing-v1';
const WIDTHS = (process.env.QA_WIDTHS ?? '1440,1024,768,390').split(',').map(Number);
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
    const res = await page.goto(BASE + PATH, { waitUntil: 'networkidle' });
    await page.evaluate(() => document.fonts.ready);
    await page.waitForTimeout(150);

    const data = await page.evaluate(() => {
        const box = (el) => {
            if (!el) return null;
            const r = el.getBoundingClientRect();
            return {
                top: Math.round(r.top + scrollY),
                left: Math.round(r.left),
                width: Math.round(r.width),
                height: Math.round(r.height),
                bottom: Math.round(r.bottom + scrollY),
            };
        };
        const style = (el, prop) => (el ? getComputedStyle(el).getPropertyValue(prop) : null);
        const rect = (sel) => box(document.querySelector(sel));

        const sections = [...document.querySelectorAll('[data-section]')].map((el) => ({
            id: el.dataset.section,
            ...box(el),
            hidden: el.hasAttribute('hidden') || el.offsetParent === null && el.getClientRects().length === 0,
        }));

        const rows = [...document.querySelectorAll('.service-row, [data-section="service-grid"] li')].map((li) => {
            const link = li.querySelector('a');
            const desc = li.querySelector('div:last-child > p');
            return {
                ...box(li),
                title: li.querySelector('h2')?.textContent.trim(),
                titleFont: style(li.querySelector('h2'), 'font-size'),
                titleHeight: box(li.querySelector('h2'))?.height,
                descWidth: box(desc)?.width,
                descHeight: box(desc)?.height,
                linkTop: box(link)?.top,
                linkFont: style(link, 'font-size'),
            };
        });

        const img = document.querySelector('[data-section="image-band"] img');
        const h1 = document.querySelector('h1');
        const sub = document.querySelector('[data-section="page-hero"] p');
        const rule = document.querySelector('[data-section="service-grid"] > div > div:last-child');

        return {
            documentHeight: document.documentElement.scrollHeight,
            overflowX: document.documentElement.scrollWidth > document.documentElement.clientWidth,
            sections,
            h1: { ...box(h1), font: style(h1, 'font-size'), lh: style(h1, 'line-height') },
            sub: { ...box(sub), font: style(sub, 'font-size') },
            img: img && {
                ...box(img),
                ratio: +(box(img).width / box(img).height).toFixed(2),
                alt: img.getAttribute('alt'),
                loading: img.getAttribute('loading'),
                src: img.currentSrc.replace(location.origin, ''),
                natural: `${img.naturalWidth}x${img.naturalHeight}`,
            },
            rows,
            closingRule: rule && box(rule),
            bodyFont: getComputedStyle(document.body).fontFamily,
        };
    });

    report.widths[width] = { status: res.status(), ...data };

    const suffix = DARK ? `-dark` : '';
    await page.screenshot({
        path: `${OUT}/render-${width}${suffix}.jpg`,
        fullPage: true,
        quality: 82,
        type: 'jpeg',
    });
    await context.close();
}

await browser.close();
writeFileSync(`${OUT}/report${DARK ? '-dark' : ''}.json`, JSON.stringify(report, null, 1));
console.log(JSON.stringify(report, null, 1));