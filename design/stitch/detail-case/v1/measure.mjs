import { createRequire } from 'node:module';
import { writeFileSync } from 'node:fs';
import { fileURLToPath, pathToFileURL } from 'node:url';

const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');
const here = fileURLToPath(new URL('.', import.meta.url));
const url = pathToFileURL(`${here}desktop.render.html`).href;

const widths = [1440, 1280, 1024, 768, 390, 360];
const browser = await chromium.launch();
const report = { file: 'desktop.render.html', widths: {} };

for (const width of widths) {
  const page = await (await browser.newContext({ viewport: { width, height: 1000 }, deviceScaleFactor: 1 })).newPage();
  await page.goto(url, { waitUntil: 'networkidle' });
  await page.evaluate(() => document.fonts.ready);

  const data = await page.evaluate(() => {
    const px = (v) => parseFloat(v);
    const box = (el) => {
      if (!el) return null;
      const r = el.getBoundingClientRect();
      return { top: Math.round(r.top + scrollY), left: Math.round(r.left), w: Math.round(r.width), h: Math.round(r.height) };
    };
    const css = (el, p) => (el ? getComputedStyle(el).getPropertyValue(p).trim() : null);
    const lines = (el) => (el ? Math.round(el.getBoundingClientRect().height / px(css(el, 'line-height'))) : null);

    const q = (s) => document.querySelector(s);
    const qa = (s) => [...document.querySelectorAll(s)];

    const h1 = q('.detail-hero-h1');
    const intro = q('.detail-hero-intro');
    const prose = q('.story-prose');
    const storyCol = q('.story-col');
    const lead = q('.story-lead-photo');
    const rail = q('.sticky-rail');
    const railCta = q('.rail-cta');
    const band = q('[data-section="cta-band"]');
    const bandBtn = q('.cta-band-btn');
    const bandH2 = q('.cta-band-h2');

    const probe = document.createElement('span');
    probe.style.cssText = 'position:absolute;visibility:hidden;white-space:pre;font-family:' + css(prose, 'font-family') + ';font-size:' + css(prose, 'font-size') + ';font-weight:' + css(prose, 'font-weight');
    probe.textContent = 'x'.repeat(68);
    document.body.appendChild(probe);
    const ch68 = Math.round(probe.getBoundingClientRect().width);
    probe.remove();

    const sections = qa('[data-section]').map((el) => ({ id: el.dataset.section, ...box(el) }));
    const p0 = q('.story-prose p');
    const meta = qa('.hero-meta-row > div').map((d) => ({
      label: d.querySelector('.hero-meta-label').textContent.trim(),
      value: d.querySelector('.hero-meta-value').textContent.trim(),
      labelColor: css(d.querySelector('.hero-meta-label'), 'color'),
    }));
    const results = qa('.result-item');
    const gallery = qa('.gallery-img');
    const chips = qa('.service-chip');

    return {
      documentHeight: document.documentElement.scrollHeight,
      overflow: document.documentElement.scrollWidth > window.innerWidth + 1,
      scrollWidth: document.documentElement.scrollWidth,
      innerWidth: window.innerWidth,
      sections,
      h1: { ...box(h1), font: css(h1, 'font-size'), lh: css(h1, 'line-height'), lines: lines(h1), text: h1.textContent.trim() },
      intro: { ...box(intro), font: css(intro, 'font-size'), lh: css(intro, 'line-height'), lines: lines(intro), maxWidth: css(intro, 'max-width') },
      meta: { count: meta.length, gap: css(q('.hero-meta-row'), 'gap'), items: meta },
      heroRule: { ...box(q('.detail-hero-rule')), color: css(q('.detail-hero-rule'), 'background-color') },
      story: {
        grid: css(q('.story-grid'), 'grid-template-columns'),
        gap: css(q('.story-grid'), 'column-gap'),
        rail: box(rail),
        railPosition: css(rail, 'position'),
        railTop: css(rail, 'top'),
        railCtaDisplay: css(railCta, 'display'),
        railCtaH: Math.round(railCta?.getBoundingClientRect().height ?? 0),
        railDividers: qa('.rail-divider').length,
        share: qa('.rail-share-link').map((a) => ({ text: a.textContent.trim(), aria: a.getAttribute('aria-label') })),
        col: box(storyCol),
        lead: lead ? { ...box(lead), ratio: +(lead.getBoundingClientRect().width / lead.getBoundingClientRect().height).toFixed(2), border: css(lead, 'border-top-width'), radius: css(lead, 'border-radius') } : null,
        leadGap: lead && p0 ? Math.round(p0.getBoundingClientRect().top - lead.getBoundingClientRect().bottom) : null,
        prose: { ...box(prose), font: css(p0, 'font-size'), lh: css(p0, 'line-height'), maxWidth: css(p0, 'max-width'), paraCount: qa('.story-prose p').length, h2Count: qa('.story-prose h2').length, liCount: qa('.story-prose li').length, align: css(p0, 'text-align') },
        emptyHidden: q('.story-empty')?.hidden ?? null,
      },
      ch68,
      results: {
        grid: css(q('.results-grid'), 'grid-template-columns'),
        gap: css(q('.results-grid'), 'column-gap'),
        count: results.length,
        item: results[0] ? {
          ...box(results[0]),
          borderTop: css(results[0], 'border-top-width'),
          bg: css(results[0], 'background-color'),
          labelFont: css(results[0].querySelector('.result-label'), 'font-size'),
          labelColor: css(results[0].querySelector('.result-label'), 'color'),
          valueFont: css(results[0].querySelector('.result-value'), 'font-size'),
          valueFamily: css(results[0].querySelector('.result-value'), 'font-family'),
        } : null,
        labels: results.map((r) => r.querySelector('.result-label').textContent.trim()),
        values: results.map((r) => r.querySelector('.result-value').textContent.trim()),
        h2: { font: css(q('.results-h2'), 'font-size'), text: q('.results-h2').textContent.trim() },
      },
      gallery: {
        grid: css(q('.gallery-grid'), 'grid-template-columns'),
        gap: css(q('.gallery-grid'), 'column-gap'),
        count: gallery.length,
        first: gallery[0] ? { ...box(gallery[0]), ratio: +(gallery[0].getBoundingClientRect().width / gallery[0].getBoundingClientRect().height).toFixed(2), border: css(gallery[0], 'border-top-width') } : null,
        captions: qa('.gallery-section figcaption').length,
      },
      related: {
        h2: { font: css(q('.related-services-h2'), 'font-size'), text: q('.related-services-h2').textContent.trim() },
        chips: chips.map((c) => ({
          text: c.textContent.replace(/\s+/g, ' ').trim(),
          h: Math.round(c.getBoundingClientRect().height),
          radius: css(c, 'border-radius'),
          border: css(c, 'border-top-color'),
          font: css(c, 'font-size'),
          href: c.getAttribute('href'),
        })),
      },
      band: {
        ...box(band),
        padTop: css(band, 'padding-top'),
        padBottom: css(band, 'padding-bottom'),
        h2Font: css(bandH2, 'font-size'),
        h2Text: bandH2.textContent.trim(),
        h2Lines: lines(bandH2),
        subText: q('.cta-band-sub').textContent.trim(),
        btnLabel: bandBtn.textContent.trim(),
        btnH: Math.round(bandBtn.getBoundingClientRect().height),
      },
      nav: {
        active: qa('.nav-link[aria-current="page"], .nav-trigger--active').map((a) => a.textContent.trim()),
        caseLink: q('.nav-link[aria-current="page"]')?.getAttribute('href'),
      },
      fonts: { h1: css(h1, 'font-family'), body: css(p0, 'font-family') },
    };
  });

  report.widths[width] = data;
  await page.screenshot({ path: `${here}render-${width}.png`, fullPage: true });
  await page.close();
}

await browser.close();
writeFileSync(`${here}report.json`, JSON.stringify(report, null, 2));
console.log(JSON.stringify(report.widths[1440], null, 2));