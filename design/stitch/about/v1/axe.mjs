import { createRequire } from 'node:module';
import { readFileSync } from 'node:fs';

const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');
const axeSource = readFileSync('/Users/mashendarto/WebApp/Quananta/app/tools/a11y/node_modules/axe-core/axe.min.js', 'utf8');

const browser = await chromium.launch();
for (const w of [1440, 1280, 1024, 768, 390, 360]) {
    const page = await browser.newPage({ viewport: { width: w, height: 1000 } });
    await page.goto('http://127.0.0.1:8123/__stitch/about/v1/desktop.render.html', { waitUntil: 'networkidle' });
    await page.addScriptTag({ content: axeSource });
    const result = await page.evaluate(async () => await axe.run(document, { runOnly: { type: 'tag', values: ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa'] } }));
    const headings = await page.evaluate(() => [...document.querySelectorAll('h1,h2,h3')].map((h) => h.tagName + ':' + h.textContent.trim().slice(0, 32)));
    console.log(w, 'violations', result.violations.length, result.violations.map((v) => v.id + ':' + v.nodes.length).join(' '));
    if (w === 1440) console.log('  headings', headings.join(' | '));
    await page.close();
}
await browser.close();
