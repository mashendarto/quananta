import { createRequire } from 'node:module';
import { fileURLToPath, pathToFileURL } from 'node:url';
const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');
const here = fileURLToPath(new URL('.', import.meta.url));
const url = pathToFileURL(`${here}desktop.render.html`).href;
const browser = await chromium.launch();
for (const width of [1440, 360, 390, 768]) {
  const page = await (await browser.newContext({ viewport: { width, height: 1000 } })).newPage();
  await page.goto(url, { waitUntil: 'networkidle' });
  await page.evaluate(() => document.fonts.ready);
  const d = await page.evaluate(() => {
    const h2 = document.querySelector('.cta-band h2');
    const r = document.createRange(); r.selectNodeContents(h2);
    const lines = [...r.getClientRects()].filter(x => x.width > 5).map(x => Math.round(x.width));
    const sub = document.querySelector('.cta-band p, .cta-band .cta-band-sub');
    return { font: getComputedStyle(h2).fontSize, lines: lines.length, widths: lines, text: h2.textContent.trim(), sub: sub?.textContent.trim().slice(0, 60) };
  });
  console.log(width, JSON.stringify(d));
  await page.close();
}
await browser.close();
