import { createRequire } from 'node:module';
import { fileURLToPath } from 'node:url';
import { dirname, resolve } from 'node:path';

const here = dirname(fileURLToPath(import.meta.url));
const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');
const url = 'file://' + resolve(here, 'mobile.html');

const browser = await chromium.launch();
const out = {};

for (const w of [390, 360, 768, 1024]) {
  const page = await browser.newPage({ viewport: { width: w, height: 900 } });
  await page.goto(url, { waitUntil: 'networkidle' });
  await page.evaluate(() => document.fonts.ready);
  await page.waitForTimeout(1200);

  out[w] = await page.evaluate(() => {
    const box = (sel) => {
      const el = document.querySelector(sel);
      if (!el) return null;
      const b = el.getBoundingClientRect();
      const cs = getComputedStyle(el);
      return {
        x: Math.round(b.left), y: Math.round(b.top + scrollY),
        w: Math.round(b.width), h: Math.round(b.height),
        font: cs.fontSize, lh: cs.lineHeight, display: cs.display,
      };
    };
    const visible = (sel) => {
      const el = document.querySelector(sel);
      if (!el) return false;
      const cs = getComputedStyle(el);
      const b = el.getBoundingClientRect();
      return cs.display !== 'none' && cs.visibility !== 'hidden' && b.width > 0 && b.height > 0;
    };
    const form = document.querySelector('.contact-form-col');
    const rail = document.querySelector('.contact-rail-col');
    const map = document.querySelector('.rail-map-frame');
    return {
      vw: innerWidth,
      scrollW: document.documentElement.scrollWidth,
      docH: document.documentElement.scrollHeight,
      headerH: box('header')?.h,
      headerRightVisible: visible('.header-right'),
      langVisible: visible('.lang-switcher'),
      menuBtn: box('#mobile-menu-open'),
      container: box('.section-container'),
      sections: [...document.querySelectorAll('[data-section]')].map((s) => s.dataset.section + '@' + Math.round(s.getBoundingClientRect().top + scrollY)),
      h1: box('.page-hero-h1'),
      sub: box('.page-hero-sub'),
      heroRule: box('.page-hero-rule'),
      formCol: box('.contact-form-col'),
      rail: box('.contact-rail-col'),
      gapFormRail: form && rail ? Math.round(rail.getBoundingClientRect().top - form.getBoundingClientRect().bottom) : null,
      label: box('.field-label'),
      input: box('.field-input'),
      textarea: box('.field-textarea'),
      submit: box('.submit-btn'),
      map: map ? { w: Math.round(map.getBoundingClientRect().width), h: Math.round(map.getBoundingClientRect().height), ratio: +(map.getBoundingClientRect().width / map.getBoundingClientRect().height).toFixed(3) } : null,
      toast: box('#contact-toast'),
      fields: [...document.querySelectorAll('.field-input')].map((el) => Math.round(el.getBoundingClientRect().height)),
    };
  });

  await page.screenshot({ path: resolve(here, `mobile-render-${w}.png`), fullPage: true });

  if (w === 390) {
    await page.click('#mobile-menu-open');
    await page.waitForTimeout(300);
    out.menuOpen = await page.evaluate(() => {
      const el = document.querySelector('#mobile-menu-overlay');
      const b = el?.getBoundingClientRect();
      return { hidden: el?.hidden, w: Math.round(b?.width ?? 0), h: Math.round(b?.height ?? 0) };
    });
    await page.screenshot({ path: resolve(here, 'mobile-render-390-menu.png'), fullPage: false });
  }

  await page.close();
}

await browser.close();
console.log(JSON.stringify(out, null, 1));