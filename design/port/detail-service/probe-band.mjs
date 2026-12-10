import { createRequire } from 'node:module';
const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');
const browser = await chromium.launch();
for (const width of [1440, 390]) {
  const page = await (await browser.newContext({ viewport: { width, height: 900 } })).newPage();
  await page.goto('http://127.0.0.1:8123/service/structured-project-financing', { waitUntil: 'networkidle' });
  const d = await page.evaluate(() => {
    const h2 = document.querySelector('[data-section="cta-band"] h2');
    const br = h2.querySelector('br');
    return {
      brDisplay: br ? getComputedStyle(br).display : null,
      brRect: br ? br.getBoundingClientRect().width : null,
      h2Width: h2.getBoundingClientRect().width,
      h2Scroll: h2.scrollWidth,
      text: h2.textContent,
      font: getComputedStyle(h2).fontFamily,
      size: getComputedStyle(h2).fontSize,
      weight: getComputedStyle(h2).fontWeight,
      wrap: getComputedStyle(h2).textWrap,
    };
  });
  console.log(width, JSON.stringify(d));
  await page.close();
}
await browser.close();
