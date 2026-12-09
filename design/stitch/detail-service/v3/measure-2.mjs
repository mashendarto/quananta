import { createRequire } from 'node:module';
import { writeFileSync } from 'node:fs';
import { fileURLToPath, pathToFileURL } from 'node:url';

const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');
const here = fileURLToPath(new URL('.', import.meta.url));
const url = pathToFileURL(`${here}desktop.render.html`).href;

const browser = await chromium.launch();
const out = {};

for (const width of [1440, 1024, 768, 390]) {
  const page = await (await browser.newContext({ viewport: { width, height: 1000 } })).newPage();
  await page.goto(url, { waitUntil: 'networkidle' });
  await page.evaluate(() => document.fonts.ready);

  out[width] = await page.evaluate(() => {
    const css = (el, p) => (el ? getComputedStyle(el).getPropertyValue(p).trim() : null);
    const r = (el) => { const b = el.getBoundingClientRect(); return { l: Math.round(b.left), w: Math.round(b.width), h: Math.round(b.height) }; };

    const cards = [...document.querySelectorAll('.case-card-link')];
    const prose = document.querySelector('.prose');
    const ps = [...document.querySelectorAll('.prose p')];

    // characters per rendered line, via per-line client rects
    let chars = 0, lines = 0;
    for (const p of ps) {
      const node = p.firstChild;
      if (!node) continue;
      const range = document.createRange();
      range.selectNodeContents(p);
      const rects = [...range.getClientRects()].filter((x) => x.width > 20);
      chars += p.textContent.replace(/\s+/g, ' ').trim().length;
      lines += rects.length;
    }

    // widest offenders when overflowing
    const over = [...document.querySelectorAll('body *')]
      .map((el) => ({ el, b: el.getBoundingClientRect() }))
      .filter(({ b }) => b.right > window.innerWidth + 1)
      .slice(0, 6)
      .map(({ el, b }) => ({ tag: el.tagName.toLowerCase(), cls: (el.className || '').toString().slice(0, 40), right: Math.round(b.right) }));

    return {
      viewport: window.innerWidth,
      scrollWidth: document.documentElement.scrollWidth,
      charsPerLine: lines ? +(chars / lines).toFixed(1) : null,
      proseWidth: r(prose).w,
      proseCss: { font: css(ps[0], 'font-size'), maxWidth: css(prose, 'max-width') },
      cards: cards.length,
      card: cards[0] ? r(cards[0]) : null,
      cardGap: cards[1] ? Math.round(cards[1].getBoundingClientRect().left - cards[0].getBoundingClientRect().right) : null,
      cardTitleFont: cards[0] ? css(cards[0].querySelector('.case-card-title'), 'font-size') : null,
      cardMetaFont: cards[0] ? css(cards[0].querySelector('.case-card-meta'), 'font-size') : null,
      cardCtaFont: cards[0] ? css(cards[0].querySelector('.case-card-cta'), 'font-size') : null,
      imgRatio: cards[0] ? +(cards[0].querySelector('img').getBoundingClientRect().width / cards[0].querySelector('img').getBoundingClientRect().height).toFixed(2) : null,
      railDividers: [...document.querySelectorAll('.rail-divider')].map((d) => ({ ...r(d), display: css(d, 'display') })),
      railCtaDisplay: css(document.querySelector('.rail-cta'), 'display'),
      heroRule: !!document.querySelector('.detail-hero-rule'),
      over,
    };
  });
  await page.close();
}

await browser.close();
writeFileSync(`${here}measure-2.json`, JSON.stringify(out, null, 2));
for (const [w, d] of Object.entries(out)) console.log(w, JSON.stringify(d));