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
  const context = await browser.newContext({ viewport: { width, height: 1000 }, deviceScaleFactor: 1 });
  const page = await context.newPage();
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

    const items = qa('.case-item').map((item) => {
      const img = item.querySelector('.case-img');
      const title = item.querySelector('.case-title');
      const link = item.querySelector('.case-link');
      return {
        ...box(item),
        img: { ...box(img), ratio: +(img.getBoundingClientRect().width / img.getBoundingClientRect().height).toFixed(2), border: css(img, 'border-top-width'), radius: css(img, 'border-radius') },
        client: { text: item.querySelector('.case-client').textContent.trim(), font: css(item.querySelector('.case-client'), 'font-size'), color: css(item.querySelector('.case-client'), 'color'), tracking: css(item.querySelector('.case-client'), 'letter-spacing') },
        title: { text: title.textContent.trim(), font: css(title, 'font-size'), lh: css(title, 'line-height'), lines: lines(title) },
        summary: { font: css(item.querySelector('.case-summary'), 'font-size'), lines: lines(item.querySelector('.case-summary')) },
        link: { ...box(link), h: Math.round(link.getBoundingClientRect().height), underline: css(link, 'text-decoration-thickness'), offset: css(link, 'text-underline-offset') },
        linkTopRelativeToImage: Math.round(link.getBoundingClientRect().top - img.getBoundingClientRect().top),
        linkBottom: Math.round(link.getBoundingClientRect().bottom),
      };
    });

    const linkTops = items.map((i) => i.link.top);
    const linksAligned = Math.max(...linkTops) - Math.min(...linkTops) <= 1;
    const navActive = q('.nav-link[aria-current="page"]');

    return {
      documentHeight: document.documentElement.scrollHeight,
      overflow: document.documentElement.scrollWidth > window.innerWidth + 1,
      scrollWidth: document.documentElement.scrollWidth,
      innerWidth: window.innerWidth,
      sections: qa('[data-section]').map((el) => ({ id: el.dataset.section, ...box(el), hidden: el.hidden || getComputedStyle(el).display === 'none' })),
      h1: { ...box(q('.page-hero-h1')), font: css(q('.page-hero-h1'), 'font-size'), lh: css(q('.page-hero-h1'), 'line-height'), lines: lines(q('.page-hero-h1')), text: q('.page-hero-h1').textContent.trim() },
      sub: { ...box(q('.page-hero-sub')), font: css(q('.page-hero-sub'), 'font-size'), lh: css(q('.page-hero-sub'), 'line-height'), lines: lines(q('.page-hero-sub')), maxWidth: css(q('.page-hero-sub'), 'max-width') },
      hero: { padTop: css(q('.page-hero'), 'padding-top'), padBottom: css(q('.page-hero'), 'padding-bottom'), rule: { ...box(q('.page-hero-rule')), marginTop: css(q('.page-hero-rule'), 'margin-top'), color: css(q('.page-hero-rule'), 'background-color') } },
      filter: {
        input: { ...box(q('.filter-input')), h: Math.round(q('.filter-input').getBoundingClientRect().height) },
        select: { ...box(q('.filter-select')), h: Math.round(q('.filter-select').getBoundingClientRect().height) },
        submit: { ...box(q('.filter-submit')), h: Math.round(q('.filter-submit').getBoundingClientRect().height) },
        gap: css(q('.filter-form'), 'gap'),
        clearHidden: q('.filter-clear').hidden,
        resultsHidden: q('.filter-results-line').hidden,
        formAction: q('.filter-form').getAttribute('action'),
        formMethod: q('.filter-form').getAttribute('method'),
        labels: qa('.filter-form .sr-only').map((l) => l.textContent.trim()),
        selectOptions: qa('.filter-select option').map((o) => o.textContent.trim()),
      },
      grid: {
        columns: css(q('.case-grid'), 'grid-template-columns'),
        columnGap: css(q('.case-grid'), 'column-gap'),
        rowGap: css(q('.case-grid'), 'row-gap'),
        count: qa('.case-item').length,
        linksAligned,
        linkTops,
        items,
      },
      empty: { hidden: q('.empty-state').hidden, text: q('.empty-state-text').textContent.trim() },
      pagination: { hidden: q('.pagination-section').hidden, labels: qa('.pagination-section .page-link').map((a) => a.textContent.replace(/\s+/g, ' ').trim()) },
      nav: {
        active: navActive?.textContent.trim(),
        href: navActive?.getAttribute('href'),
        weight: css(navActive, 'font-weight'),
        decoration: css(navActive, 'text-decoration-line'),
        color: css(navActive, 'text-decoration-color'),
        thickness: css(navActive, 'text-decoration-thickness'),
        offset: css(navActive, 'text-underline-offset'),
        otherActive: qa('.nav-link[aria-current="page"]').length,
      },
      footerGrid: css(q('.footer-grid'), 'grid-template-columns'),
      fonts: { h1: css(q('.page-hero-h1'), 'font-family'), body: css(q('.case-summary'), 'font-family') },
    };
  });

  report.widths[width] = data;
  await page.screenshot({ path: here + 'render-' + width + '.png', fullPage: true });
  await context.close();
}

await browser.close();
writeFileSync(here + 'report.json', JSON.stringify(report, null, 2));
console.log(JSON.stringify(report.widths[1440], null, 2));