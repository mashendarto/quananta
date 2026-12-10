import { createRequire } from 'node:module';
import { writeFileSync } from 'node:fs';

const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');

const BASE = process.env.QA_BASE ?? 'http://127.0.0.1:8123';
const PATH = process.env.QA_PATH ?? '/__stitch/team/v1/desktop.html';
const OUT = process.env.QA_OUT ?? '/Users/mashendarto/WebApp/Quananta/design/stitch/team/v1';
const WIDTHS = (process.env.QA_WIDTHS ?? '1440,1280,1024,768,390,360').split(',').map(Number);

const browser = await chromium.launch();
const report = { path: PATH, widths: {} };

for (const width of WIDTHS) {
    const context = await browser.newContext({ viewport: { width, height: 1000 }, deviceScaleFactor: 1 });
    const page = await context.newPage();
    await page.goto(BASE + PATH, { waitUntil: 'networkidle' });
    await page.evaluate(() => document.fonts.ready);
    await page.waitForTimeout(150);

    await page.evaluate(async () => {
        const step = innerHeight;
        for (let y = 0; y < document.documentElement.scrollHeight; y += step) {
            scrollTo(0, y);
            await new Promise((resolve) => setTimeout(resolve, 80));
        }
        scrollTo(0, 0);
    });
    await page.waitForLoadState('networkidle');
    await page.screenshot({ path: `${OUT}/render-${width}.png`, fullPage: true });

    const data = await page.evaluate(() => {
        const box = (el) => {
            if (!el) return null;
            const r = el.getBoundingClientRect();
            return { top: Math.round(r.top + scrollY), left: Math.round(r.left), w: Math.round(r.width), h: Math.round(r.height), bottom: Math.round(r.bottom + scrollY) };
        };
        const css = (el, p) => (el ? getComputedStyle(el).getPropertyValue(p).trim() : null);
        const q = (s) => document.querySelector(s);
        const qa = (s) => [...document.querySelectorAll(s)];

        const members = qa('.team-member').map((m) => {
            const plate = m.querySelector('.team-plate');
            const pr = plate.getBoundingClientRect();
            return {
                ...box(m),
                plate: { ...box(plate), ratio: +(pr.width / Math.max(1, pr.height)).toFixed(3), border: css(plate, 'border-top-width'), bg: css(plate, 'background-color') },
                initials: { text: m.querySelector('.team-initials').textContent.trim(), font: css(m.querySelector('.team-initials'), 'font-size'), color: css(m.querySelector('.team-initials'), 'color') },
                name: { text: m.querySelector('.team-name').textContent.trim(), font: css(m.querySelector('.team-name'), 'font-size'), lh: css(m.querySelector('.team-name'), 'line-height'), ...box(m.querySelector('.team-name')) },
                role: { text: m.querySelector('.team-role').textContent.trim(), font: css(m.querySelector('.team-role'), 'font-size'), color: css(m.querySelector('.team-role'), 'color'), ...box(m.querySelector('.team-role')) },
                action: { ...box(m.querySelector('.team-profile-btn')), font: css(m.querySelector('.team-profile-btn'), 'font-size'), minH: css(m.querySelector('.team-profile-btn'), 'min-height') },
            };
        });

        const hero = q('[data-section="page-hero"]');
        const h1 = q('.page-hero-h1');
        const sub = q('.page-hero-sub');
        const rule = q('.page-hero-rule');
        const cta = q('[data-section="cta-band"]');
        const ctaSub = q('.cta-band-sub');
        const ctaBtn = q('.cta-band-btn');
        const footer = q('.site-footer');
        const active = q('.nav-trigger--active');
        const grid = q('.team-cards-grid');
        const dialog = q('.team-dialog');

        return {
            documentHeight: document.documentElement.scrollHeight,
            overflow: document.documentElement.scrollWidth > innerWidth + 1,
            scrollWidth: document.documentElement.scrollWidth,
            sections: qa('[data-section]').map((el) => ({ id: el.dataset.section, ...box(el), hidden: el.hidden || el.offsetParent === null })),
            hero: {
                ...box(hero),
                padding: css(hero, 'padding'),
                h1: { ...box(h1), font: css(h1, 'font-size'), lh: css(h1, 'line-height'), ls: css(h1, 'letter-spacing'), color: css(h1, 'color'), lines: Math.round(h1.getBoundingClientRect().height / parseFloat(css(h1, 'line-height'))) },
                sub: { ...box(sub), font: css(sub, 'font-size'), lh: css(sub, 'line-height'), color: css(sub, 'color'), maxW: css(sub, 'max-width'), lines: Math.round(sub.getBoundingClientRect().height / parseFloat(css(sub, 'line-height'))) },
                rule: box(rule),
                h1ToSubTop: Math.round(sub.getBoundingClientRect().top - h1.getBoundingClientRect().bottom),
                ruleGap: Math.round(rule.getBoundingClientRect().top - Math.max(h1.getBoundingClientRect().bottom, sub.getBoundingClientRect().bottom)),
            },
            grid: {
                ...box(grid),
                columns: css(grid, 'grid-template-columns'),
                columnGap: css(grid, 'column-gap'),
                rowGap: css(grid, 'row-gap'),
            },
            members,
            actionTops: members.map((m) => m.action.top),
            cta: {
                ...box(cta),
                padding: css(cta, 'padding'),
                h2: { ...box(q('.cta-band-h2')), font: css(q('.cta-band-h2'), 'font-size') },
                sub: { ...box(ctaSub), font: css(ctaSub, 'font-size'), color: css(ctaSub, 'color'), lines: Math.round(ctaSub.getBoundingClientRect().height / parseFloat(css(ctaSub, 'line-height'))) },
                btn: { ...box(ctaBtn), bg: css(ctaBtn, 'background-color'), color: css(ctaBtn, 'color'), h: css(ctaBtn, 'height'), radius: css(ctaBtn, 'border-radius') },
                subOverflowPx: Math.round(ctaSub.getBoundingClientRect().bottom - cta.getBoundingClientRect().bottom),
            },
            footer: box(footer),
            gapCtaToFooter: Math.round(footer.getBoundingClientRect().top - cta.getBoundingClientRect().bottom),
            navActive: active ? { text: active.textContent.trim(), color: css(active, 'color'), font: css(active, 'font-weight'), deco: css(active, 'text-decoration-line') + ' ' + css(active, 'text-decoration-color') + ' ' + css(active, 'text-decoration-thickness') + ' off ' + css(active, 'text-underline-offset') } : null,
            dialog: { ...box(dialog), display: css(dialog, 'display'), open: dialog.open, width: css(dialog, 'width') },
            emptyHidden: q('.team-empty')?.hidden ?? null,
            h1Count: qa('h1').length,
        };
    });

    report.widths[width] = data;
    await context.close();
}

writeFileSync(`${OUT}/report.json`, JSON.stringify(report, null, 2) + '\n');
await browser.close();
console.log(JSON.stringify(report.widths[1440], null, 2).slice(0, 4000));