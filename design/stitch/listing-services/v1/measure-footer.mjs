import { createRequire } from 'node:module';
import { fileURLToPath, pathToFileURL } from 'node:url';
const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');

const here = '/Users/mashendarto/WebApp/Quananta/design/stitch/';
const files = { home: here + 'home/v1/desktop.html', listing: here + 'listing-services/v1/desktop.html' };
const browser = await chromium.launch();
const ctx = await browser.newContext({ viewport: { width: 1440, height: 1000 } });
for (const [name, f] of Object.entries(files)) {
  const page = await ctx.newPage();
  await page.goto(pathToFileURL(f).href, { waitUntil: 'networkidle' });
  await page.evaluate(() => document.fonts.ready);
  const out = await page.evaluate(() => {
    const footer = document.querySelector('footer');
    const inner = footer.querySelector(':scope > div') || footer;
    const cols = [...footer.querySelectorAll('.footer-col, .footer-brand, footer [class*="col"]')];
    const links = [...footer.querySelectorAll('a')].filter(a => a.textContent.trim().length > 12).slice(0, 4)
      .map(a => ({ t: a.textContent.trim().slice(0, 40), w: Math.round(a.getBoundingClientRect().width), top: Math.round(a.getBoundingClientRect().top + scrollY), lines: Math.round(a.getBoundingClientRect().height / parseFloat(getComputedStyle(a).lineHeight || '20')) }));
    return {
      innerWidth: Math.round(inner.getBoundingClientRect().width),
      grid: getComputedStyle(footer.querySelector('.footer-grid, .footer-inner, [class*="grid"]') || inner).gridTemplateColumns,
      cols: cols.slice(0, 8).map(c => ({ c: c.className.slice(0, 30), left: Math.round(c.getBoundingClientRect().left), w: Math.round(c.getBoundingClientRect().width) })),
      links,
    };
  });
  console.log(name, JSON.stringify(out, null, 1));
  await page.close();
}
await browser.close();
