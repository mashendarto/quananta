import { createRequire } from 'node:module';
import { fileURLToPath } from 'node:url';
import { dirname, resolve } from 'node:path';

const here = dirname(fileURLToPath(import.meta.url));
const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');

const url = 'file://' + resolve(here, 'desktop.html');

const browser = await chromium.launch();
const out = {};

for (const w of [1440, 1024, 768, 430, 390, 360]) {
  const page = await browser.newPage({ viewport: { width: w, height: 1000 } });
  const errors = [];
  page.on('console', (m) => m.type() === 'error' && errors.push(m.text()));
  await page.goto(url, { waitUntil: 'networkidle' });
  await page.evaluate(() => document.fonts.ready);
  await page.waitForTimeout(600);

  out[w] = await page.evaluate(() => {
    const box = (sel) => {
      const el = document.querySelector(sel);
      if (!el) return null;
      const b = el.getBoundingClientRect();
      const cs = getComputedStyle(el);
      return {
        x: Math.round(b.left), y: Math.round(b.top + scrollY),
        w: Math.round(b.width), h: Math.round(b.height),
        font: cs.fontSize, lh: cs.lineHeight,
        border: cs.borderBottomWidth + ' ' + cs.borderBottomColor,
      };
    };
    const sections = [...document.querySelectorAll('[data-section]')].map(
      (s) => s.dataset.section + '@' + Math.round(s.getBoundingClientRect().top + scrollY),
    );
    const frame = document.querySelector('.rail-map-frame');
    const iframe = document.querySelector('.rail-map-iframe');
    return {
      vw: innerWidth,
      scrollW: document.documentElement.scrollWidth,
      docH: document.documentElement.scrollHeight,
      container: box('.section-container'),
      sections,
      h1: box('.page-hero-h1'),
      sub: box('.page-hero-sub'),
      heroRule: box('.page-hero-rule'),
      formCol: box('.contact-form-col'),
      rail: box('.contact-rail-col'),
      form: box('.contact-form'),
      label: box('.field-label'),
      input: box('.field-input'),
      textarea: box('.field-textarea'),
      submit: box('.submit-btn'),
      railRow: box('.rail-row'),
      map: frame ? { w: Math.round(frame.getBoundingClientRect().width), h: Math.round(frame.getBoundingClientRect().height), ratio: +(frame.getBoundingClientRect().width / frame.getBoundingClientRect().height).toFixed(3), filter: iframe ? getComputedStyle(iframe).filter : null } : null,
      fields: [...document.querySelectorAll('.field-input, .field-select, .field-textarea')].map((el) => Math.round(el.getBoundingClientRect().height)),
      selectText: document.querySelector('.field-select')?.selectedOptions[0]?.textContent.trim(),
      footerTop: Math.round(document.querySelector('.site-footer').getBoundingClientRect().top + scrollY),
    };
  });
  out[w].consoleErrors = errors.slice(0, 3);

  await page.screenshot({ path: resolve(here, `render-${w}.png`), fullPage: true });

  if (w === 1440) {
    // Drive the error state.
    await page.evaluate(() => {
      const form = document.querySelector('#contact-form');
      form.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
    });
    await page.waitForTimeout(300);
    out.errorState = await page.evaluate(() => {
      const summary = document.querySelector('#form-error-summary');
      const list = document.querySelector('#form-error-summary-list');
      const first = document.querySelector('#error-nama');
      return {
        summaryHidden: summary?.hidden,
        summaryH: Math.round(summary?.getBoundingClientRect().height ?? 0),
        messages: [...(list?.querySelectorAll('li') ?? [])].map((li) => li.textContent.trim()),
        namaHidden: first?.hidden,
        namaText: first?.textContent.trim(),
        inputBorder: getComputedStyle(document.querySelector('#contact-nama')).borderBottomWidth,
      };
    });
    await page.screenshot({ path: resolve(here, 'render-1440-error.png'), fullPage: true });

    // Drive the success toast.
    await page.evaluate(() => {
      document.querySelector('#contact-toast').hidden = false;
    });
    await page.waitForTimeout(200);
    out.toast = await page.evaluate(() => {
      const t = document.querySelector('#contact-toast');
      const b = t.getBoundingClientRect();
      return { w: Math.round(b.width), h: Math.round(b.height), right: Math.round(innerWidth - b.right), bottom: Math.round(innerHeight - b.bottom) };
    });
    await page.screenshot({ path: resolve(here, 'render-1440-toast.png'), fullPage: true });
  }

  await page.close();
}

await browser.close();
console.log(JSON.stringify(out, null, 1));