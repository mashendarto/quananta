import { createRequire } from 'node:module';
const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');
const browser = await chromium.launch();
for (const width of [1440, 1024, 768, 390]) {
  const page = await (await browser.newContext({ viewport: { width, height: 900 }, colorScheme: process.env.SCHEME || 'light' })).newPage();
  await page.goto('http://127.0.0.1:8123/service/structured-project-financing', { waitUntil: 'networkidle' });
  await page.evaluate(async () => {
    document.fonts.ready;
    await new Promise(r => { let y = 0; const t = setInterval(() => { y += 400; window.scrollTo(0, y); if (y > document.body.scrollHeight) { clearInterval(t); window.scrollTo(0, 0); r(); } }, 20); });
  });
  await page.waitForTimeout(400);
  await page.screenshot({ path: `shot-${width}.png`, fullPage: true });
  await page.close();
}
await browser.close();
