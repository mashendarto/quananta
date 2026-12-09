import { createRequire } from 'node:module';
const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');
const browser = await chromium.launch();
const page = await (await browser.newContext({ viewport: { width: 1440, height: 900 } })).newPage();
await page.goto('http://127.0.0.1:8123/en/service/structured-project-financing', { waitUntil: 'networkidle' });
const d = await page.evaluate(() => ({
  h1: document.querySelector('h1')?.textContent.trim(),
  intro: document.querySelector('[data-section="detail-hero"] p')?.textContent.trim(),
  railLabel: document.querySelector('[data-section="rich-content"] aside p')?.textContent.trim(),
  railAria: document.querySelector('[data-section="rich-content"] aside')?.getAttribute('aria-label'),
  back: [...document.querySelectorAll('a')].filter(a => a.textContent.includes('Back')).map(a => a.textContent.trim()),
  related: document.querySelector('[data-section="related-case-studies"] h2')?.textContent.trim(),
  meta: document.querySelector('[data-section="related-case-studies"] p')?.textContent.trim(),
  cta: document.querySelector('[data-section="cta-band"] h2')?.textContent.trim(),
  band: document.querySelector('[data-section="cta-band"] p')?.textContent.trim(),
  bandBtn: document.querySelector('[data-section="cta-band"] a')?.textContent.trim(),
  breadcrumb: document.querySelectorAll('nav[aria-label="Breadcrumb"] a').length,
  first: getComputedStyle(document.querySelector('.detail-prose > p')).fontSize,
  targets: [...document.querySelectorAll('[data-section="rich-content"] a')].map(a => a.getBoundingClientRect().height),
}));
console.log(JSON.stringify(d, null, 1));
await browser.close();
