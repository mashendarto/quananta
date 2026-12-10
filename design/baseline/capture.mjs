import { createRequire } from 'node:module';
import { mkdirSync, writeFileSync } from 'node:fs';
const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');

const base = process.env.BASE_URL || 'http://127.0.0.1:8123';
const out = process.env.OUT_DIR || '/Users/mashendarto/orca/workspaces/Quananta/seadragon/design/baseline/screens';
const pages = [
  ['home', '/'],
  ['services', '/services'],
  ['case-studies', '/case-studies'],
  ['blog', '/blog'],
  ['about', '/about'],
  ['team', '/team'],
  ['contact', '/contact'],
  ['service-detail', '/service/structured-project-financing'],
  ['case-detail', '/case-studies/case-study-1'],
  ['post-detail', '/blog/membaca-siklus-suku-bunga-pembiayaan'],
  ['privacy', '/privacy'],
  ['terms', '/terms'],
  ['home-en', '/en'],
];
const sizes = [['1440', 1440, 900], ['390', 390, 844]];
const homeSizes = [['1280', 1280, 900], ['1024', 1024, 900], ['768', 768, 900], ['360', 360, 800]];

const browser = await chromium.launch();
const report = [];
for (const [w, width, height] of [...sizes, ...homeSizes]) {
  const ctx = await browser.newContext({ viewport: { width, height }, deviceScaleFactor: 1 });
  for (const [name, path] of pages) {
    if (homeSizes.some(([n]) => n === w) && name !== 'home') continue;
    const page = await ctx.newPage();
    const errors = [];
    page.on('console', (m) => { if (m.type() === 'error') errors.push(m.text().slice(0, 200)); });
    page.on('pageerror', (e) => errors.push('pageerror: ' + String(e).slice(0, 200)));
    let status = 0;
    try {
      const res = await page.goto(base + path, { waitUntil: 'networkidle', timeout: 30000 });
      status = res ? res.status() : 0;
      await page.evaluate(() => document.fonts.ready);
      await page.waitForTimeout(150);
      const meta = await page.evaluate(() => ({
        h: document.documentElement.scrollHeight,
        sw: document.documentElement.scrollWidth,
        h1: [...document.querySelectorAll('h1')].map((e) => e.textContent.trim().replace(/\s+/g, ' ')).slice(0, 2),
      }));
      const file = `${out}/${name}-${w}.jpg`;
      await page.screenshot({ path: file, fullPage: true, type: 'jpeg', quality: 75, animations: 'disabled', caret: 'hide' });
      report.push({ page: name, path, width, status, height: meta.h, scrollWidth: meta.sw, overflow: meta.sw > width + 1, h1: meta.h1, consoleErrors: errors, file });
      console.log(`${name}-${w} ${status} ${meta.h}px ${meta.sw > width + 1 ? 'OVERFLOW' : 'ok'}`);
    } catch (e) {
      report.push({ page: name, path, width, status, error: String(e).slice(0, 300), consoleErrors: errors });
      console.log(`${name}-${w} ERROR ${String(e).slice(0, 120)}`);
    }
    await page.close();
  }
  await ctx.close();
}
await browser.close();
mkdirSync(out, { recursive: true });
writeFileSync((process.env.REPORT || '/Users/mashendarto/orca/workspaces/Quananta/seadragon/design/baseline/capture-1440-390.json'), JSON.stringify(report, null, 2));
console.log('done', report.length);
