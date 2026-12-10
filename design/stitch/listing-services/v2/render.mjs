import { createRequire } from 'node:module';
import { writeFileSync } from 'node:fs';
import { fileURLToPath, pathToFileURL } from 'node:url';
const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');
const here = fileURLToPath(new URL('.', import.meta.url));
const url = pathToFileURL(`${here}desktop.html`).href;

const browser = await chromium.launch();
const report = { widths: {} };
for (const width of [1440, 1280, 1024, 768, 390]) {
  const page = await (await browser.newContext({ viewport: { width, height: 1000 } })).newPage();
  await page.goto(url, { waitUntil: 'networkidle' });
  await page.evaluate(() => document.fonts.ready);
  const html = await page.content();
  const data = await page.evaluate(() => {
    const box = (el) => { if (!el) return null; const r = el.getBoundingClientRect(); return { top: Math.round(r.top + scrollY), left: Math.round(r.left), width: Math.round(r.width), height: Math.round(r.height), bottom: Math.round(r.bottom + scrollY) }; };
    const st = (el, p) => (el ? getComputedStyle(el).getPropertyValue(p) : null);
    const h1 = document.querySelector('h1');
    const sub = document.querySelector('.page-hero-sub');
    const rows = [...document.querySelectorAll('.service-item, .service-row, ol > li')];
    const first = rows[0];
    const desc = first?.querySelector('p:not(.service-index)');
    const img = document.querySelector('.image-band-img');
    const rule = document.querySelector('.service-rule, .index-rule, .gold-rule');
    const sections = [...document.querySelectorAll('[data-section]')].map(el => ({ id: el.dataset.section, ...box(el) }));
    return {
      documentHeight: document.documentElement.scrollHeight,
      overflow: document.documentElement.scrollWidth > window.innerWidth + 1,
      sections,
      h1: { ...box(h1), font: st(h1,'font-size'), lh: st(h1,'line-height') },
      sub: { ...box(sub), font: st(sub,'font-size'), left: Math.round(sub.getBoundingClientRect().left) },
      heroBottomDelta: Math.round(h1.getBoundingClientRect().bottom - sub.getBoundingClientRect().bottom),
      img: { ...box(img), ratio: +(img.getBoundingClientRect().width / img.getBoundingClientRect().height).toFixed(2), alt: img.getAttribute('alt'), loading: img.getAttribute('loading') },
      rowCount: rows.length,
      row: { ...box(first), titleFont: st(first.querySelector('h2'),'font-size'), titleH: Math.round(first.querySelector('h2').getBoundingClientRect().height), descWidth: Math.round(desc.getBoundingClientRect().width), descFont: st(desc,'font-size'), descLines: Math.round(desc.getBoundingClientRect().height / parseFloat(st(desc,'line-height'))), descLeft: Math.round(desc.getBoundingClientRect().left), linkTop: Math.round(first.querySelector('a[href^="/service/" i]').getBoundingClientRect().top + scrollY) },
      rule: rule ? { ...box(rule), bg: st(rule,'background-color') } : null,
      bodyFont: st(document.body,'font-family'),
    };
  });
  report.widths[width] = data;
  if ([1440, 1024, 768, 390].includes(width)) {
    await page.screenshot({ path: `${here}render-${width}.jpg`, fullPage: true });
  }
  await page.context().close();
}
writeFileSync(`${here}report.json`, JSON.stringify(report, null, 4) + '\n');
console.log(JSON.stringify(report.widths, null, 1));
await browser.close();
