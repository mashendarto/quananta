/**
 * Gate 1 chrome QA — captures the approved chrome in Blade at every breakpoint.
 *
 * Run against the local server (the app lives outside this workspace):
 *   node design/qa/chrome-v1/capture.mjs
 *
 * Writes header/footer crops, dropdowns, the mobile dialog (light + dark),
 * legal pages, and report.json with the measurements that the checklist in
 * design/stitch/chrome/v1/PORTING-NOTES.md calls for.
 */
import { createRequire } from 'node:module';
import { mkdirSync, writeFileSync } from 'node:fs';

const require = createRequire('/Users/mashendarto/WebApp/Quananta/app/package.json');
const { chromium } = require('playwright');

const base = process.env.BASE_URL || 'http://127.0.0.1:8123';
const out = process.env.OUT_DIR || '/Users/mashendarto/orca/workspaces/Quananta/seadragon/design/qa/chrome-v1';
mkdirSync(out, { recursive: true });

const widths = [360, 390, 768, 1024, 1280, 1440];
const browser = await chromium.launch();
const report = { capturedAt: new Date().toISOString(), base, widths: {}, pages: {}, dark: {} };

async function settle(page) {
    await page.evaluate(() => document.fonts.ready);
    await page.waitForTimeout(180);
}

for (const width of widths) {
    const ctx = await browser.newContext({ viewport: { width, height: 900 }, deviceScaleFactor: 1 });
    const page = await ctx.newPage();
    const errors = [];
    page.on('console', (m) => {
        if (m.type() === 'error') errors.push(m.text().slice(0, 200));
    });
    page.on('pageerror', (e) => errors.push('pageerror: ' + String(e).slice(0, 200)));

    await page.goto(base + '/', { waitUntil: 'networkidle' });
    await settle(page);

    const metrics = await page.evaluate(() => {
        const header = document.querySelector('header');
        const footer = document.querySelector('footer');
        const columns = [...footer.querySelectorAll(':scope > div > div:first-child > div')].map((cell) =>
            Math.round(cell.getBoundingClientRect().width)
        );
        // Count rendered text lines with a Range, not element height: mobile
        // links have a 44px tap target that would look like a wrap.
        const wrapped = [...footer.querySelectorAll('.grid a')]
            .map((a) => {
                const range = document.createRange();
                range.selectNodeContents(a);
                const tops = new Set([...range.getClientRects()].map((rect) => Math.round(rect.top)));

                return { text: a.textContent.trim().slice(0, 40), lines: tops.size };
            })
            .filter((link) => link.lines > 1);

        return {
            headerHeight: Math.round(header.getBoundingClientRect().height),
            footerHeight: Math.round(footer.getBoundingClientRect().height),
            documentHeight: document.documentElement.scrollHeight,
            overflow: document.documentElement.scrollWidth > window.innerWidth + 1,
            navVisible: document.querySelector('header nav')?.offsetParent !== null,
            menuButtonVisible: document.querySelector('header button[aria-controls="mobile-navigation"]')?.offsetParent !== null,
            footerColumns: columns,
            wrappedFooterLinks: wrapped,
            wordmark: document.querySelector('header a')?.textContent.trim(),
        };
    });

    report.widths[width] = { ...metrics, consoleErrors: errors };

    await page.screenshot({
        path: `${out}/header-${width}.jpg`,
        clip: { x: 0, y: 0, width, height: metrics.headerHeight + 4 },
        type: 'jpeg',
        quality: 85,
    });
    // The sticky header otherwise lands in the middle of a scrolled element
    // screenshot and hides the first footer link.
    await page.addStyleTag({ content: 'header { position: static !important; }' });
    await page.locator('footer').screenshot({
        path: `${out}/footer-${width}.jpg`,
        type: 'jpeg',
        quality: 80,
    });

    if (width === 1440) {
        await page.screenshot({ path: `${out}/home-1440.jpg`, fullPage: true, type: 'jpeg', quality: 72 });
    }
    if (width === 390) {
        await page.screenshot({ path: `${out}/home-390.jpg`, fullPage: true, type: 'jpeg', quality: 72 });
    }

    if (width === 1440) {
        for (const [key, selector] of [
            ['services', 'button[aria-controls="menu-layanan"]'],
            ['insights', 'button[aria-controls="menu-wawasan"]'],
            ['about', 'button[aria-controls="menu-tentang"]'],
        ]) {
            await page.locator(selector).hover();
            await page.waitForTimeout(250);
            await page.screenshot({
                path: `${out}/dropdown-${key}-1440.jpg`,
                clip: { x: 0, y: 0, width, height: 540 },
                type: 'jpeg',
                quality: 85,
            });
            await page.mouse.move(1100, 600);
            await page.waitForTimeout(220);
        }
    }

    if (width === 390 || width === 768) {
        await page.locator('header button[aria-controls="mobile-navigation"]').click();
        await page.waitForTimeout(200);
        await page.screenshot({ path: `${out}/menu-open-${width}.jpg`, type: 'jpeg', quality: 85 });
        report.widths[width].menuOpen = await page.evaluate(() => ({
            bodyLocked: document.body.classList.contains('menu-open'),
            headerInert: document.querySelector('header').inert,
            mainInert: document.querySelector('main').inert,
            footerInert: document.querySelector('footer').inert,
            focused: document.activeElement?.getAttribute('aria-label'),
            servicesInSubmenu: document.querySelectorAll('#mobile-submenu-layanan a').length,
        }));
        await page.locator('#mobile-navigation button[aria-controls="mobile-submenu-layanan"]').click();
        await page.waitForTimeout(150);
        await page.screenshot({ path: `${out}/menu-accordion-${width}.jpg`, type: 'jpeg', quality: 85 });
        await page.keyboard.press('Escape');
        await page.waitForTimeout(150);
    }

    await ctx.close();
}

// Legal pages: the footer now links both, so they must answer 200.
for (const slug of ['privacy', 'terms']) {
    const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    const page = await ctx.newPage();
    const response = await page.goto(`${base}/${slug}`, { waitUntil: 'networkidle' });
    await settle(page);
    report.pages[slug] = {
        status: response?.status(),
        h1: await page.locator('h1').first().textContent().catch(() => null),
        text: (await page.textContent('main')).trim().slice(0, 120),
    };
    await page.screenshot({ path: `${out}/${slug}-1440.jpg`, type: 'jpeg', quality: 80 });
    await ctx.close();
}

// English chrome.
{
    const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    const page = await ctx.newPage();
    const response = await page.goto(`${base}/en`, { waitUntil: 'networkidle' });
    await settle(page);
    report.pages.en = { status: response?.status(), header: await page.textContent('header') };
    await page.screenshot({
        path: `${out}/header-en-1440.jpg`,
        clip: { x: 0, y: 0, width: 1440, height: 92 },
        type: 'jpeg',
        quality: 85,
    });
    await ctx.close();
}

// Dark mode: the header, an open dropdown, the footer, and the dialog.
{
    const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 }, colorScheme: 'dark' });
    const page = await ctx.newPage();
    await page.goto(base + '/', { waitUntil: 'networkidle' });
    await settle(page);
    report.dark.header = await page.evaluate(() => {
        const header = document.querySelector('header');
        return {
            background: getComputedStyle(header).backgroundColor,
            wordmark: getComputedStyle(header.querySelector('a')).color,
        };
    });
    await page.screenshot({ path: `${out}/home-dark-1440.jpg`, fullPage: false, type: 'jpeg', quality: 82 });
    await page.locator('button[aria-controls="menu-layanan"]').hover();
    await page.waitForTimeout(250);
    await page.screenshot({
        path: `${out}/dropdown-dark-1440.jpg`,
        clip: { x: 0, y: 0, width: 1440, height: 540 },
        type: 'jpeg',
        quality: 85,
    });
    await page.addStyleTag({ content: 'header { position: static !important; }' });
    await page.locator('footer').screenshot({
        path: `${out}/footer-dark-1440.jpg`,
        type: 'jpeg',
        quality: 80,
    });
    await ctx.close();

    const mobile = await browser.newContext({ viewport: { width: 390, height: 844 }, colorScheme: 'dark' });
    const darkMobile = await mobile.newPage();
    await darkMobile.goto(base + '/', { waitUntil: 'networkidle' });
    await settle(darkMobile);
    await darkMobile.locator('header button[aria-controls="mobile-navigation"]').click();
    await darkMobile.waitForTimeout(200);
    await darkMobile.screenshot({ path: `${out}/menu-open-dark-390.jpg`, type: 'jpeg', quality: 85 });
    await mobile.close();
}

await browser.close();
writeFileSync(`${out}/report.json`, JSON.stringify(report, null, 2));
console.log(JSON.stringify(report.widths, null, 1));
console.log(JSON.stringify({ pages: report.pages, dark: report.dark }, null, 1));