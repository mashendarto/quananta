import { createRequire } from 'node:module';
const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');
const browser = await chromium.launch();
for (const width of [1440, 390]) {
  const page = await (await browser.newContext({ viewport: { width, height: 900 } })).newPage();
  await page.goto('http://127.0.0.1:8123/service/structured-project-financing', { waitUntil: 'networkidle' });
  await page.evaluate(async () => {
    for (let y = 0; y < document.body.scrollHeight; y += 300) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 30)); }
    window.scrollTo(0, 0);
  });
  await page.waitForTimeout(500);
  const y = await page.evaluate(() => Math.round(document.querySelector('[data-section="related-case-studies"]').getBoundingClientRect().top + window.scrollY));
  await page.evaluate((yy) => window.scrollTo(0, yy - 40), y);
  await page.waitForTimeout(400);
  await page.screenshot({ path: `view-cards-${width}.png` });
  await page.evaluate(() => window.scrollTo(0, 0));
  await page.waitForTimeout(200);
  await page.screenshot({ path: `view-top-${width}.png` });
  await page.close();
}
await browser.close();
