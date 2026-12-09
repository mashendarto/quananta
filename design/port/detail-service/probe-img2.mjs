import { createRequire } from 'node:module';
const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');
const browser = await chromium.launch();
const page = await (await browser.newContext({ viewport: { width: 1440, height: 900 } })).newPage();
await page.goto('http://127.0.0.1:8123/service/structured-project-financing', { waitUntil: 'networkidle' });
const img = page.locator('[data-section="related-case-studies"] img').first();
await img.scrollIntoViewIfNeeded();
await page.waitForTimeout(300);
const d = await img.evaluate(el => {
  const s = getComputedStyle(el);
  const r = el.getBoundingClientRect();
  return { opacity: s.opacity, visibility: s.visibility, objectFit: s.objectFit, display: s.display, filter: s.filter, mix: s.mixBlendMode, pos: s.position, rect: { x: r.x, y: r.y, w: r.width, h: r.height }, complete: el.complete, natural: [el.naturalWidth, el.naturalHeight] };
});
console.log(JSON.stringify(d));
await img.screenshot({ path: 'img-element.png' });
const parent = await img.evaluate(el => { const s = getComputedStyle(el.parentElement); return { bg: s.backgroundColor, h: el.parentElement.getBoundingClientRect().height }; });
console.log(JSON.stringify(parent));
await browser.close();
