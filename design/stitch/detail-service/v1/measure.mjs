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
    const intro = q('.detail-hero-intro, .detail-hero p');
    const prose = q('.prose');
    const proseCol = q('.prose-col');
    const rail = q('.sticky-rail, .rail');
    const railCta = q('.rail-cta');
    const cards = qa('.case-card');
    const cardImg = q('.case-card-img');
    const band = q('[data-section="cta-band"]');
    const bandBtn = q('.cta-band-btn');
    const trigger = q('.nav-trigger--active, .nav-trigger[aria-current="page"]');

    // 68ch reference width at prose font size
    const probe = document.createElement('span');
    probe.style.cssText = 'position:absolute;visibility:hidden;white-space:pre;font-family:' + css(prose, 'font-family') + ';font-size:' + css(prose, 'font-size') + ';font-weight:' + css(prose, 'font-weight');
    probe.textContent = 'x'.repeat(68);
    document.body.appendChild(probe);
    const ch68 = Math.round(probe.getBoundingClientRect().width);
    probe.remove();

    const sections = qa('[data-section]').map((el) => ({ id: el.dataset.section, ...box(el) }));
    const p0 = q('.prose p');

    return {
      documentHeight: document.documentElement.scrollHeight,
      overflow: document.documentElement.scrollWidth > window.innerWidth + 1,
      scrollWidth: document.documentElement.scrollWidth,
      innerWidth: window.innerWidth,
      sections,
      h1: { ...box(h1), font: css(h1, 'font-size'), lh: css(h1, 'line-height'), lines: lines(h1) },
      intro: { ...box(intro), font: css(intro, 'font-size'), lh: css(intro, 'line-height'), lines: lines(intro), text: intro?.textContent.trim().slice(0, 90) },
      prose: { ...box(prose), font: css(p0, 'font-size'), lh: css(p0, 'line-height'), align: css(p0, 'text-align'), maxWidth: css(p0, 'max-width'), paraCount: qa('.prose p').length, h2Count: qa('.prose h2').length, h3Count: qa('.prose h3').length, liCount: qa('.prose li').length },
      proseCol: box(proseCol),
      ch68,
      gridColumns: css(q('.rich-content-grid'), 'grid-template-columns'),
      rail: { ...box(rail), position: css(rail, 'position'), top: css(rail, 'top'), width: Math.round(rail?.getBoundingClientRect().width ?? 0) },
      railCta: { ...box(railCta), display: css(railCta, 'display'), h: Math.round(railCta?.getBoundingClientRect().height ?? 0), label: railCta?.textContent.trim() },
      railDividers: qa('.rail-divider').map((d) => ({ ...box(d), display: css(d, 'display') })),
      cards: cards.length,
      card: { ...box(cards[0]), gapLeft: Math.round(cards[1]?.getBoundingClientRect().left - cards[0]?.getBoundingClientRect().right) },
      cardImg: cardImg ? { ...box(cardImg), ratio: +(cardImg.getBoundingClientRect().width / cardImg.getBoundingClientRect().height).toFixed(2) } : null,
      band: { ...box(band), padTop: css(band, 'padding-top'), padBottom: css(band, 'padding-bottom'), h2Font: css(band?.querySelector('h2'), 'font-size'), h2Text: band?.querySelector('h2')?.textContent.trim(), btnLabel: bandBtn?.textContent.trim(), btnH: Math.round(bandBtn?.getBoundingClientRect().height ?? 0) },
      trigger: { exists: !!trigger, cls: trigger?.className ?? null, ariaCurrent: trigger?.getAttribute('aria-current') ?? null, underline: trigger ? getComputedStyle(trigger).textDecorationLine : null },
      shellMinHeight: css(q('.page-shell'), 'min-height'),
      fonts: { h1: css(h1, 'font-family'), body: css(p0, 'font-family') },
      focusRule: qa('style').length,
    };
  });

  report.widths[width] = data;
  await page.screenshot({ path: `${here}render-${width}.png`, fullPage: true });
  await page.close();
}

await browser.close();
writeFileSync(`${here}report.json`, JSON.stringify(report, null, 2));
console.log(JSON.stringify(report.widths[1440], null, 2));