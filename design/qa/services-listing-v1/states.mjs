import { createRequire } from 'node:module';
const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');
const browser = await chromium.launch();
const BASE='http://127.0.0.1:8123';
const OUT='/Users/mashendarto/WebApp/Quananta/design/qa/services-listing-v1';
const jobs=[
  ['search-1440','/services?q=bank',1440,false],
  ['search-390','/services?q=bank',390,false],
  ['empty-1440','/services?q=zzzzz',1440,false],
  ['empty-390','/services?q=zzzzz',390,false],
  ['render-1440-dark','/services',1440,true],
  ['render-390-dark','/services',390,true],
  ['render-360','/services',360,false],
];
for (const [name,path,width,dark] of jobs){
  const ctx=await browser.newContext({viewport:{width,height:1000},colorScheme:dark?'dark':'light'});
  const page=await ctx.newPage();
  const r=await page.goto(BASE+path,{waitUntil:'networkidle'});
  await page.evaluate(()=>document.fonts.ready);
  const info=await page.evaluate(()=>({
    overflow: document.documentElement.scrollWidth>document.documentElement.clientWidth,
    secs:[...document.querySelectorAll('[data-section]')].map(e=>e.dataset.section),
    h:[...document.querySelectorAll('[data-section]')].map(e=>Math.round(e.getBoundingClientRect().height)),
    clear: !!document.querySelector('[data-section="search"] a'),
    results: document.querySelector('[data-section="search"] p[aria-live]')?.textContent.trim() ?? null,
    empty: document.querySelector('[data-section="empty-state"] p')?.textContent.trim() ?? null,
    h1: getComputedStyle(document.querySelector('h1')).fontSize,
  }));
  console.log(name,r.status(),JSON.stringify(info));
  await page.screenshot({path:`${OUT}/${name}.jpg`,fullPage:true,quality:80,type:'jpeg'});
  await ctx.close();
}
await browser.close();
