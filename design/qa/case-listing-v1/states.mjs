import { createRequire } from 'node:module';
import { mkdirSync, writeFileSync } from 'node:fs';

const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');

const BASE = process.env.QA_BASE ?? 'http://127.0.0.1:8123';
const PATH = process.env.QA_PATH ?? '/case-studies';
const OUT = process.env.QA_OUT ?? '/Users/mashendarto/WebApp/Quananta/design/qa/case-listing-v1';
mkdirSync(OUT, { recursive: true });

const states = {
    filtered: `${PATH}?q=Nusantara`,
    empty: `${PATH}?q=zzzznothing`,
};

const browser = await chromium.launch();
const report = {};

for (const [name, url] of Object.entries(states)) {
    report[name] = {};
    for (const width of [1440, 390]) {
        const page = await (await browser.newContext({ viewport: { width, height: 1000 } })).newPage();
        await page.goto(BASE + url, { waitUntil: 'networkidle' });
        await page.evaluate(() => document.fonts.ready);

        report[name][width] = await page.evaluate(() => {
            const q = (s) => document.querySelector(s);
            return {
                cards: document.querySelectorAll('[data-section="case-grid"] h2').length,
                clear: !!q('[data-section="filter-bar"] a'),
                results: q('[data-section="filter-bar"] p')?.textContent.trim() ?? null,
                empty: q('[data-section="case-grid"] > div > div > p')?.textContent.trim() ?? null,
                pagination: !!q('[data-section="pagination"]'),
            };
        });

        await page.screenshot({ path: `${OUT}/state-${name}-${width}.png`, fullPage: true });
        await page.close();
    }
}

await browser.close();
writeFileSync(`${OUT}/states.json`, JSON.stringify(report, null, 2));
console.log(JSON.stringify(report, null, 2));