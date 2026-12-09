import { createRequire } from 'node:module';
const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');
const browser = await chromium.launch();
for (const [w,h] of [[1440,900],[390,844]]) {
  const page = await (await browser.newContext({ viewport: { width: w, height: h } })).newPage();
  await page.goto('http://127.0.0.1:8123/case-studies', { waitUntil: 'networkidle' });
  const d = await page.evaluate(() => [...document.querySelectorAll('main img')].map(i => ({ y: Math.round(i.getBoundingClientRect().top + window.scrollY), lazy: i.loading, w: i.getBoundingClientRect().width })));
  console.log(w, JSON.stringify(d));
  await page.close();
}
await browser.close();
