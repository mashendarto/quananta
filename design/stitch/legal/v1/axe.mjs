import { createRequire } from 'node:module';
import { readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { dirname, resolve } from 'node:path';

const here = dirname(fileURLToPath(import.meta.url));
const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');
const axeSource = readFileSync('/Users/mashendarto/WebApp/Quananta/app/tools/a11y/node_modules/axe-core/axe.min.js', 'utf8');
const url = 'file://' + resolve(here, 'desktop.html');

const browser = await chromium.launch();
const results = {};

for (const w of [1440, 1024, 768, 390, 360]) {
  const page = await browser.newPage({ viewport: { width: w, height: 900 } });
  await page.goto(url, { waitUntil: 'networkidle' });
  await page.evaluate(axeSource);
  const r = await page.evaluate(async () =>
    await axe.run(document, { runOnly: { type: 'tag', values: ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa'] } }),
  );
  results[w] = {
    violations: r.violations.map((v) => ({ id: v.id, nodes: v.nodes.length, help: v.help })),
  };

  if (w === 1440) {
    // Tab walk: does every focused element show a visible indicator?
    const stops = [];
    for (let i = 0; i < 40; i++) {
      await page.keyboard.press('Tab');
      stops.push(
        await page.evaluate(() => {
          const el = document.activeElement;
          if (!el || el === document.body) return null;
          const cs = getComputedStyle(el);
          const outline = cs.outlineStyle !== 'none' && parseFloat(cs.outlineWidth) > 0;
          const border = cs.borderBottomColor !== cs.borderTopColor && parseFloat(cs.borderBottomWidth) >= 2;
          const shadow = cs.boxShadow !== 'none';
          return {
            tag: el.tagName.toLowerCase(),
            label: (el.getAttribute('aria-label') || el.textContent || el.id || '').trim().slice(0, 40),
            indicator: outline || shadow || border,
            outline: cs.outlineStyle + ' ' + cs.outlineWidth + ' ' + cs.outlineColor,
            shadow: cs.boxShadow.slice(0, 60),
          };
        }),
      );
    }
    const valid = stops.filter(Boolean);
    results.tab = {
      stops: valid.length,
      withoutIndicator: valid.filter((s) => !s.indicator),
      sample: valid.slice(0, 8).map((s) => s.tag + ':' + s.label),
    };
    // Field focus screenshot.
    await page.focus('.legal-contact-link');
    await page.screenshot({ path: resolve(here, 'render-1440-focus.png'), fullPage: true });
  }

  await page.close();
}

await browser.close();
console.log(JSON.stringify(results, null, 1));