import { createRequire } from 'node:module';
import { fileURLToPath } from 'node:url';
import { dirname, resolve } from 'node:path';

const here = dirname(fileURLToPath(import.meta.url));
const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');

const url = 'file://' + resolve(here, 'desktop.html');
const browser = await chromium.launch();
const out = {};

for (const w of [1440, 1024, 768, 390, 360]) {
  const page = await browser.newPage({ viewport: { width: w, height: 1000 } });
  const errors = [];
  page.on('console', (m) => m.type() === 'error' && errors.push(m.text()));
  await page.goto(url, { waitUntil: 'networkidle' });
  await page.evaluate(() => document.fonts.ready);
  await page.waitForTimeout(500);

  out[w] = await page.evaluate(() => {
    const info = (sel) => {
      const el = document.querySelector(sel);
      if (!el) return null;
      const b = el.getBoundingClientRect();
      const cs = getComputedStyle(el);
      return {
        x: Math.round(b.left), y: Math.round(b.top + scrollY),
        w: Math.round(b.width), h: Math.round(b.height),
        font: cs.fontSize, lh: cs.lineHeight, ls: cs.letterSpacing,
        color: cs.color, bg: cs.backgroundColor,
        borderTop: cs.borderTopWidth + ' ' + cs.borderTopColor,
        borderBottom: cs.borderBottomWidth + ' ' + cs.borderBottomColor,
      };
    };
    const lineCount = (el) => {
      if (!el) return null;
      const r = el.getClientRects();
      const range = document.createRange();
      range.selectNodeContents(el);
      const lines = new Set([...range.getClientRects()].map((x) => Math.round(x.top)));
      return lines.size;
    };
    const h1 = document.querySelector('.legal-h1');
    const summary = document.querySelector('.legal-summary');
    const toc = document.querySelector('.legal-toc');
    const doc = document.querySelector('.legal-document');
    const col4 = document.querySelector('.legal-content-grid > *:nth-child(2)');
    return {
      vw: innerWidth,
      scrollW: document.documentElement.scrollWidth,
      docH: document.documentElement.scrollHeight,
      container: info('.section-container'),
      sections: [...document.querySelectorAll('[data-section]')].map(
        (s) => s.dataset.section + '@' + Math.round(s.getBoundingClientRect().top + scrollY),
      ),
      h1: info('.legal-h1'), h1Lines: lineCount(h1),
      date: info('.legal-date'),
      summary: info('.legal-summary'), summaryLines: lineCount(summary),
      headerRule: info('.legal-header-rule'),
      grid: info('.legal-content-grid'),
      toc: info('.legal-toc'),
      doc: info('.legal-document'),
      docStart: doc ? Math.round(doc.getBoundingClientRect().left) : null,
      tocStart: toc ? Math.round(toc.getBoundingClientRect().left) : null,
      col4: col4 ? { tag: col4.tagName, cls: col4.className, w: Math.round(col4.getBoundingClientRect().width) } : null,
      tocLinks: [...document.querySelectorAll('.legal-toc-link')].map((a) => ({
        text: a.textContent.replace(/\s+/g, ' ').trim(),
        href: a.getAttribute('href'),
        target: !!document.querySelector(a.getAttribute('href')),
        numColor: getComputedStyle(a.querySelector('.legal-toc-num')).color,
        titleColor: getComputedStyle(a.querySelector('.legal-toc-title')).color,
      })),
      sectionTitles: [...document.querySelectorAll('.legal-section-h2')].map((h) => h.textContent.trim()),
      sectionNumColor: getComputedStyle(document.querySelector('.legal-section-num')).color,
      sectionHeading: info('.legal-section-h2'),
      sectionBody: info('.legal-section-body'),
      sectionGaps: [...document.querySelectorAll('.legal-section')].slice(1).map((s, i, arr) => {
        const prev = arr[i - 1] ?? document.querySelectorAll('.legal-section')[i];
        return Math.round(s.getBoundingClientRect().top - prev.getBoundingClientRect().bottom);
      }),
      hairline: (() => {
        const s = document.querySelector('.legal-section');
        const cs = getComputedStyle(s);
        return cs.borderTopWidth + ' ' + cs.borderTopColor;
      })(),
      contactBand: info('.legal-contact'),
      contactInner: info('.legal-contact-inner'),
      contactText: info('.legal-contact-text'),
      contactLink: (() => {
        const a = document.querySelector('.legal-contact-link');
        const cs = getComputedStyle(a);
        return { textDecoration: cs.textDecorationLine + ' ' + cs.textDecorationColor, color: cs.color };
      })(),
      headings: [...document.querySelectorAll('h1,h2,h3')].map((h) => h.tagName + ':' + h.textContent.trim().slice(0, 40)),
      navLabel: document.querySelector('nav[aria-label="Daftar isi"]') ? 'ok' : 'MISSING',
      footerTop: Math.round(document.querySelector('.site-footer').getBoundingClientRect().top + scrollY),
    };
  });
  out[w].consoleErrors = errors.slice(0, 3);
  await page.screenshot({ path: resolve(here, `render-${w}.png`), fullPage: true });
  await page.close();
}

await browser.close();
console.log(JSON.stringify(out, null, 1));