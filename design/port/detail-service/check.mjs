import { createRequire } from 'node:module';
const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');
const url = 'http://127.0.0.1:8123/service/structured-project-financing';
const browser = await chromium.launch();
for (const width of [1440, 1024, 768, 390, 360]) {
  const page = await (await browser.newContext({ viewport: { width, height: 1000 } })).newPage();
  await page.goto(url, { waitUntil: 'networkidle' });
  await page.evaluate(() => document.fonts.ready);
  const d = await page.evaluate(() => {
    const q = (s) => document.querySelector(s);
    const cs = (el, p) => el ? getComputedStyle(el).getPropertyValue(p).trim() : null;
    const lines = (el) => { if (!el) return []; const r = document.createRange(); r.selectNodeContents(el); return [...r.getClientRects()].filter(x => x.width > 5).map(x => Math.round(x.width)); };
    const prose = q('.detail-prose');
    const ps = [...document.querySelectorAll('.detail-prose > p')];
    const measure = (el) => {
      if (!el) return null;
      const rects = lines(el);
      const chars = el.textContent.replace(/\s+/g, ' ').trim().length;
      return { chars, lines: rects.length, cpl: rects.length ? +(chars / rects.length).toFixed(1) : null, w: Math.round(el.getBoundingClientRect().width) };
    };
    const rail = q('[data-section="rich-content"] aside');
    const band = q('[data-section="cta-band"]');
    return {
      sw: document.documentElement.scrollWidth,
      docH: document.documentElement.scrollHeight,
      h1: { font: cs(q('h1'), 'font-size'), w: Math.round(q('h1').getBoundingClientRect().width), lines: lines(q('h1')).length },
      intro: { font: cs(q('[data-section="detail-hero"] p:last-of-type'), 'font-size'), lines: lines(q('[data-section="detail-hero"] p:last-of-type')).length },
      proseW: Math.round(prose.getBoundingClientRect().width),
      first: { font: cs(ps[0], 'font-size'), lh: cs(ps[0], 'line-height'), color: cs(ps[0], 'color'), ...measure(ps[0]) },
      second: { font: cs(ps[1], 'font-size'), color: cs(ps[1], 'color'), ...measure(ps[1]) },
      liFont: cs(q('.detail-prose li'), 'font-size'),
      h2Font: cs(q('.detail-prose h2'), 'font-size'),
      paras: ps.length, h2s: document.querySelectorAll('.detail-prose h2').length, lis: document.querySelectorAll('.detail-prose li').length,
      rail: { w: Math.round(rail.getBoundingClientRect().width), display: cs(rail, 'display'), pos: cs(rail, 'position'), cta: q('[data-ga-params*="rail"]') ? cs(q('[data-ga-params*="rail"]'), 'display') : null },
      cards: document.querySelectorAll('[data-section="related-case-studies"] article').length,
      card: (() => { const a = q('[data-section="related-case-studies"] article'); if (!a) return null; return { w: Math.round(a.getBoundingClientRect().width), imgH: Math.round(q('img') ? q('[data-section="related-case-studies"] img').getBoundingClientRect().height : 0), title: cs(a.querySelector('h3'), 'font-size'), meta: cs(a.querySelector('p'), 'font-size') }; })(),
      band: { h2: cs(band.querySelector('h2'), 'font-size'), h2Lines: lines(band.querySelector('h2')), sub: cs(band.querySelector('p'), 'font-size'), subLines: lines(band.querySelector('p')).length, h: Math.round(band.getBoundingClientRect().height) },
      sections: [...document.querySelectorAll('[data-section]')].map(s => ({ id: s.dataset.section, h: Math.round(s.getBoundingClientRect().height) })),
    };
  });
  console.log(width, JSON.stringify(d));
  await page.screenshot({ path: `render-${width}.png`, fullPage: true });
  await page.close();
}
await browser.close();
