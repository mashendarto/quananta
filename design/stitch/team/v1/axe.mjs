import { createRequire } from 'node:module';
import { readFileSync } from 'node:fs';

const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');
const axeSource = readFileSync('/Users/mashendarto/WebApp/Quananta/app/tools/a11y/node_modules/axe-core/axe.min.js', 'utf8');

const browser = await chromium.launch();
const page = await browser.newPage({ viewport: { width: 1440, height: 1000 } });
await page.goto('http://127.0.0.1:8123/__stitch/team/v1/desktop.html', { waitUntil: 'networkidle' });
await page.addScriptTag({ content: axeSource });
const result = await page.evaluate(async () => await axe.run(document, { runOnly: { type: 'tag', values: ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa'] } }));
console.log('violations', result.violations.length);
for (const v of result.violations) {
    console.log('-', v.id, v.impact, v.nodes.length);
    v.nodes.slice(0, 3).forEach((n) => console.log('   ', n.target.join(' '), '|', n.failureSummary?.split('\n')[1] ?? ''));
}

// focus walk: count stops without a visible indicator
const stops = await page.evaluate(async () => {
    const out = [];
    const first = document.body;
    first.focus();
    for (let i = 0; i < 60; i++) {
        const el = document.activeElement;
        if (!el || el === document.body) break;
        const cs = getComputedStyle(el);
        const hasOutline = cs.outlineStyle !== 'none' && parseFloat(cs.outlineWidth) > 0;
        const hasShadow = cs.boxShadow !== 'none';
        out.push({ tag: el.tagName, text: (el.textContent || '').trim().slice(0, 28), hasOutline, hasShadow });
        const focusables = [...document.querySelectorAll('a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])')].filter((e) => e.offsetParent !== null);
        const idx = focusables.indexOf(el);
        if (idx >= 0 && focusables[idx + 1]) focusables[idx + 1].focus(); else break;
    }
    return out;
});
console.log('focus stops', stops.length, 'no indicator', stops.filter((s) => !s.hasOutline && !s.hasShadow).map((s) => s.text));
await browser.close();