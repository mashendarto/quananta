import { createRequire } from 'node:module';
import { readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { dirname, resolve } from 'node:path';

const here = dirname(fileURLToPath(import.meta.url));
const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');
const axeSource = readFileSync('/Users/mashendarto/WebApp/Quananta/app/tools/a11y/node_modules/axe-core/axe.min.js', 'utf8');
const url = 'file://' + resolve(here, 'mobile.html');

const browser = await chromium.launch();
const results = {};

for (const w of [390, 360]) {
  const page = await browser.newPage({ viewport: { width: w, height: 900 } });
  await page.goto(url, { waitUntil: 'networkidle' });
  await page.evaluate(axeSource);
  const r = await page.evaluate(async () =>
    await axe.run(document, { runOnly: { type: 'tag', values: ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa'] } }),
  );
  results[w] = { violations: r.violations.map((v) => ({ id: v.id, nodes: v.nodes.length })) };

  if (w === 390) {
    const stops = [];
    for (let i = 0; i < 40; i++) {
      await page.keyboard.press('Tab');
      stops.push(
        await page.evaluate(() => {
          const el = document.activeElement;
          if (!el || el === document.body) return null;
          const cs = getComputedStyle(el);
          const outline = cs.outlineStyle !== 'none' && parseFloat(cs.outlineWidth) > 0;
          const border = parseFloat(cs.borderBottomWidth) >= 2;
          const shadow = cs.boxShadow !== 'none';
          return {
            tag: el.tagName.toLowerCase(),
            label: (el.getAttribute('aria-label') || el.textContent || el.id || '').trim().slice(0, 32),
            indicator: outline || shadow || border,
          };
        }),
      );
    }
    const valid = stops.filter(Boolean);
    results.tab = { stops: valid.length, withoutIndicator: valid.filter((s) => !s.indicator) };

    // Error state.
    await page.evaluate(() => {
      document.querySelector('#contact-form').dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
    });
    await page.waitForTimeout(300);
    results.error = await page.evaluate(() => {
      const s = document.querySelector('#form-error-summary');
      const b = s.getBoundingClientRect();
      return {
        hidden: s.hidden,
        w: Math.round(b.width),
        h: Math.round(b.height),
        x: Math.round(b.x),
        messages: [...s.querySelectorAll('li')].map((li) => li.textContent.trim()),
        invalidFields: document.querySelectorAll('.is-invalid').length,
        inputRule: getComputedStyle(document.querySelector('#contact-nama')).boxShadow,
      };
    });
    await page.screenshot({ path: resolve(here, 'mobile-render-390-error.png'), fullPage: false });

    // Toast state.
    await page.evaluate(() => {
      document.querySelector('#contact-toast').hidden = false;
    });
    await page.waitForTimeout(200);
    results.toast = await page.evaluate(() => {
      const t = document.querySelector('#contact-toast');
      const b = t.getBoundingClientRect();
      const close = t.querySelector('button').getBoundingClientRect();
      return { x: Math.round(b.x), y: Math.round(b.y), w: Math.round(b.width), h: Math.round(b.height), right: Math.round(innerWidth - b.right), bottom: Math.round(innerHeight - b.bottom), close: [Math.round(close.width), Math.round(close.height)] };
    });
    await page.screenshot({ path: resolve(here, 'mobile-render-390-toast.png'), fullPage: false });

    // Menu overlay axe.
    await page.goto(url, { waitUntil: 'networkidle' });
    await page.click('#mobile-menu-open');
    await page.waitForTimeout(300);
    await page.evaluate(axeSource);
    const r2 = await page.evaluate(async () =>
      await axe.run(document, { runOnly: { type: 'tag', values: ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa'] } }),
    );
    results.menu = { violations: r2.violations.map((v) => ({ id: v.id, nodes: v.nodes.length })) };
    await page.screenshot({ path: resolve(here, 'mobile-render-390-menu.png'), fullPage: true });
  }

  await page.close();
}

await browser.close();
console.log(JSON.stringify(results, null, 1));