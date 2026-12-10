import { createRequire } from 'node:module';
import { fileURLToPath, pathToFileURL } from 'node:url';
const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');
const here = fileURLToPath(new URL('.', import.meta.url));
const url = pathToFileURL(`${here}desktop.render.html`).href;
const browser = await chromium.launch();
for (const width of [1440, 1024, 768, 390]) {
  const page = await (await browser.newContext({ viewport: { width, height: 1000 } })).newPage();
  await page.goto(url, { waitUntil: 'networkidle' });
  await page.evaluate(() => document.fonts.ready);
  const d = await page.evaluate(() => {
    const css = (el,p) => el ? getComputedStyle(el).getPropertyValue(p).trim() : null;
    const band = document.querySelector('.cta-band');
    const h2 = band.querySelector('h2');
    const p = band.querySelector('p');
    const lines = (el) => { const r=document.createRange(); r.selectNodeContents(el); return [...r.getClientRects()].filter(x=>x.width>5).map(x=>Math.round(x.width)); };
    return {
      bandH: Math.round(band.getBoundingClientRect().height),
      h2: { font: css(h2,'font-size'), lines: lines(h2), maxW: css(h2,'max-width') },
      p: { font: css(p,'font-size'), lh: css(p,'line-height'), color: css(p,'color'), maxW: css(p,'max-width'), width: Math.round(p.getBoundingClientRect().width), lines: lines(p), text: p.textContent.trim() },
      docH: document.documentElement.scrollHeight,
    };
  });
  console.log(width, JSON.stringify(d));
  await page.close();
}
await browser.close();
