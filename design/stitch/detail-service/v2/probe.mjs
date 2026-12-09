import { createRequire } from 'node:module';
import { writeFileSync } from 'node:fs';
import { fileURLToPath, pathToFileURL } from 'node:url';
const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');
const here = fileURLToPath(new URL('.', import.meta.url));
const url = pathToFileURL(`${here}desktop.render.html`).href;
const browser = await chromium.launch();
const out = {};
for (const width of [1440, 1024, 768, 390, 360]) {
  const page = await (await browser.newContext({ viewport: { width, height: 1000 } })).newPage();
  await page.goto(url, { waitUntil: 'networkidle' });
  await page.evaluate(() => document.fonts.ready);
  out[width] = await page.evaluate(() => {
    const css = (el, p) => (el ? getComputedStyle(el).getPropertyValue(p).trim() : null);
    const ps = [...document.querySelectorAll('.prose > p')];
    const measure = (el) => {
      if (!el) return null;
      const range = document.createRange(); range.selectNodeContents(el);
      const rects = [...range.getClientRects()].filter(r => r.width > 20);
      const chars = el.textContent.replace(/\s+/g,' ').trim().length;
      return { chars, lines: rects.length, cpl: rects.length ? +(chars/rects.length).toFixed(1) : null, w: Math.round(el.getBoundingClientRect().width) };
    };
    const rail = document.querySelector('.sticky-rail');
    return {
      standfirst: { font: css(ps[0],'font-size'), lh: css(ps[0],'line-height'), color: css(ps[0],'color'), cls: ps[0]?.className, ...measure(ps[0]) },
      second: { font: css(ps[1],'font-size'), color: css(ps[1],'color'), ...measure(ps[1]) },
      h1: css(document.querySelector('h1'),'font-size'),
      bandH2: css(document.querySelector('.cta-band h2'),'font-size'),
      rail: { w: Math.round(rail.getBoundingClientRect().width), borderTop: css(rail,'border-top-width'), gridCol: css(rail,'grid-column') },
      dividers: [...document.querySelectorAll('.rail-divider')].length,
      backLinks: [...document.querySelectorAll('.rail-back-link, .detail-hero a[href="/services"]')].map(a=>a.textContent.trim()),
      share: [...document.querySelectorAll('.rail-share-row a, .rail-share-row button')].map(a=>({tag:a.tagName, text:a.textContent.trim(), aria:a.getAttribute('aria-label')})),
      cardMeta: document.querySelector('.case-card-meta')?.textContent.trim(),
      cardSum: document.querySelector('.case-card-summary')?.textContent.trim(),
      cardCta: document.querySelector('.case-card-cta')?.textContent.trim(),
      h2: [...document.querySelectorAll('.prose h2')].map(h=>h.textContent.trim()),
      list: [...document.querySelectorAll('.prose li')].map(l=>l.textContent.trim()),
      scrollWidth: document.documentElement.scrollWidth,
      footerPad: css(document.querySelector('.site-footer'),'padding-top'),
      bodyFont: css(document.body,'font-family'),
    };
  });
  await page.close();
}
await browser.close();
writeFileSync(`${here}probe.json`, JSON.stringify(out,null,2));
for (const [w,d] of Object.entries(out)) console.log(w, JSON.stringify({sw:d.scrollWidth,h1:d.h1,band:d.bandH2,sf:d.standfirst,second:d.second,rail:d.rail}));
console.log('\n1440 rest:', JSON.stringify(out[1440], null, 1).slice(0, 2400));