import { createRequire } from 'node:module';
import { writeFileSync } from 'node:fs';

const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');

const URL = 'http://127.0.0.1:8123/__stitch/about/v1/desktop.render.html';
const WIDTHS = [1440, 1280, 1024, 768, 390, 360];

const browser = await chromium.launch();
const report = { url: URL, widths: {} };

for (const width of WIDTHS) {
    const page = await browser.newPage({ viewport: { width, height: 1000 } });
    await page.goto(URL, { waitUntil: 'networkidle' });
    await page.evaluate(() => document.fonts.ready);

    report.widths[width] = await page.evaluate(() => {
        const r = (el) => {
            if (!el) return null;
            const b = el.getBoundingClientRect();
            const cs = getComputedStyle(el);
            return {
                top: Math.round(b.top + scrollY),
                left: Math.round(b.left),
                w: Math.round(b.width),
                h: Math.round(b.height),
                bottom: Math.round(b.bottom + scrollY),
                font: cs.fontSize,
                lh: cs.lineHeight,
                color: cs.color,
                bg: cs.backgroundColor,
                border: cs.borderTopWidth,
            };
        };
        const q = (s) => document.querySelector(s);
        const qa = (s) => [...document.querySelectorAll(s)];
        const lines = (el) => {
            if (!el) return null;
            const cs = getComputedStyle(el);
            const lh = parseFloat(cs.lineHeight);
            return { lh, lines: Math.round(el.getBoundingClientRect().height / lh) };
        };

        const sections = qa('[data-section]').map((s) => ({ name: s.dataset.section, ...r(s), visible: !!s.offsetParent }));
        const storyParas = qa('.story-lead, .story-p').map((p) => ({ text: p.textContent.trim().slice(0, 40), ...r(p), ...lines(p) }));
        const rows = qa('.value-row').map((row) => ({
            top: r(row).top,
            h: r(row).h,
            border: getComputedStyle(row).borderTopWidth,
            num: r(row.querySelector('.value-num')),
            title: r(row.querySelector('.value-h3')),
            desc: r(row.querySelector('.value-desc')),
        }));
        const cards = qa('.team-member').map((card) => ({
            top: r(card).top,
            left: r(card).left,
            plate: (() => {
                const b = card.querySelector('.team-plate').getBoundingClientRect();
                return { w: Math.round(b.width), h: Math.round(b.height), ratio: +(b.width / b.height).toFixed(3), border: getComputedStyle(card.querySelector('.team-plate')).borderTopWidth, bg: getComputedStyle(card.querySelector('.team-plate')).backgroundColor };
            })(),
            initials: r(card.querySelector('.team-initials')),
            name: r(card.querySelector('.team-name')),
            role: r(card.querySelector('.team-role')),
        }));
        const cols = new Set(cards.map((c) => c.left)).size;
        const rowsCount = new Set(cards.map((c) => c.top)).size;
        const partnerItems = qa('.partner-item').map((li) => ({ text: li.textContent.trim(), ...r(li) }));

        return {
            docH: document.documentElement.scrollHeight,
            scrollW: document.documentElement.scrollWidth,
            vw: innerWidth,
            sections,
            h1: { ...r(q('h1')), ...lines(q('h1')), text: q('h1').textContent.trim() },
            hero: {
                height: r(q('[data-section="page-hero"]')).h,
                h1: r(q('.page-hero-h1')),
                sub: { ...r(q('.page-hero-sub')), ...lines(q('.page-hero-sub')) },
                subBottomToH1Bottom: Math.round(q('.page-hero-h1').getBoundingClientRect().bottom - q('.page-hero-sub').getBoundingClientRect().bottom),
                rule: r(q('.page-hero-rule')),
            },
            story: {
                h2: r(q('.story-col .section-h2')),
                body: r(q('.story-body')),
                paragraphs: storyParas,
                vision: {
                    top: r(q('.vision-col')).top,
                    w: r(q('.vision-col')).w,
                    border: getComputedStyle(q('.vision-col')).borderTopWidth,
                    h2: r(q('.vision-h2')),
                    text: { ...r(q('.vision-text')), ...lines(q('.vision-text')) },
                },
            },
            values: {
                h2: r(q('.values-heading-col .section-h2')),
                rows,
                cols: new Set(rows.map((x) => x.top)).size,
            },
            team: {
                header: {
                    h2: r(q('.team-preview-intro-col .section-h2')),
                    intro: { ...r(q('.team-preview-intro')), ...lines(q('.team-preview-intro')) },
                    link: { ...r(q('.team-all-link')), minH: getComputedStyle(q('.team-all-link')).minHeight, text: q('.team-all-link').textContent.trim() },
                    linkBottomToIntroBottom: Math.round(q('.team-all-link').getBoundingClientRect().bottom - q('.team-preview-intro').getBoundingClientRect().bottom),
                },
                cols,
                rows: rowsCount,
                cards,
            },
            partners: {
                h2: r(q('.partner-h2')),
                sub: r(q('.partner-sub')),
                list: { ...r(q('.partner-list')), borderTop: getComputedStyle(q('.partner-list')).borderTopWidth, borderBottom: getComputedStyle(q('.partner-list')).borderBottomWidth },
                columns: new Set(partnerItems.map((p) => p.left)).size,
                items: partnerItems,
            },
            cta: {
                height: r(q('[data-section="cta-band"]')).h,
                h2: { ...r(q('.cta-band-h2')), ...lines(q('.cta-band-h2')) },
                sub: { ...r(q('.cta-band-sub')), ...lines(q('.cta-band-sub')) },
                btn: { ...r(q('.cta-band-btn')), bg: getComputedStyle(q('.cta-band-btn')).backgroundColor, radius: getComputedStyle(q('.cta-band-btn')).borderRadius },
                subOverflowPx: Math.round(q('.cta-band-sub').getBoundingClientRect().bottom - q('[data-section="cta-band"]').getBoundingClientRect().bottom),
            },
        };
    });

    await page.screenshot({ path: `render-${width}.png`, fullPage: true });
    await page.close();
    console.log(width, 'docH', report.widths[width].docH, 'scrollW', report.widths[width].scrollW);
}

writeFileSync('report.json', JSON.stringify(report, null, 1));
await browser.close();