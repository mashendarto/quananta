/**
 * CMS Home hero switches — evidence capture.
 *
 * Exercises the real admin form (not a database shortcut) for every state the
 * switches can produce, then measures the public hero at three widths:
 *
 *   off        no metrics, no partner strip
 *   one        only "15+" (one metric, one column)
 *   two        "Rp 2T+" + "92%" (two columns at 1440, stacked in the 7/5 hero)
 *   three      all metrics, no partner strip
 *   partners   partner strip only, no metrics
 *   all        everything on, i.e. the pre-toggle Home
 *
 * Writes screenshots, plus report.json with the hero geometry and overflow
 * checks the README quotes.
 *
 *   node design/qa/home-settings-v1/capture.mjs
 */
import { createRequire } from 'node:module';
import { mkdirSync, writeFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';

const appDir = process.env.APP_DIR || '/Users/mashendarto/WebApp/Quananta/app';
const require = createRequire(`${appDir}/package.json`);
const { chromium } = require('playwright');

const base = process.env.BASE_URL || 'http://127.0.0.1:8123';
const out = process.env.OUT_DIR || fileURLToPath(new URL('.', import.meta.url));
mkdirSync(out, { recursive: true });

// Checkbox order in the admin form: three metrics, then the partner strip.
const SWITCHES = ['structured_financing', 'bank_institutions', 'approval_rate', 'partners'];

const STATES = {
    off: [],
    one: ['bank_institutions'],
    two: ['structured_financing', 'approval_rate'],
    three: ['structured_financing', 'bank_institutions', 'approval_rate'],
    partners: ['partners'],
    all: SWITCHES,
};

const WIDTHS = [1440, 1024, 390];
const FORM = 'form[action$="/home-settings"]';

const browser = await chromium.launch();
const page = await (await browser.newContext({ viewport: { width: 1440, height: 1000 } })).newPage();
const consoleErrors = [];
page.on('console', (message) => {
    if (message.type() === 'error') consoleErrors.push(message.text().slice(0, 160));
});

const report = { capturedAt: new Date().toISOString(), base, states: {}, admin: {}, consoleErrors };

// ---------------------------------------------------------------------------
// Admin session
// ---------------------------------------------------------------------------
await page.goto(`${base}/admin/login`, { waitUntil: 'networkidle' });
await page.fill('input[name="email"]', 'admin@quananta.com');
await page.fill('input[name="password"]', 'password');
await page.click('button[type="submit"]');
await page.waitForLoadState('networkidle');

if (!page.url().includes('/admin/dashboard')) {
    throw new Error(`admin login failed: ${page.url()}`);
}

/**
 * Set every switch through the UI: click the label only when the checkbox
 * disagrees with the target, then submit. Fails loudly if the form did not
 * persist what was clicked, so the measurement below can trust the state.
 */
async function applyState(enabled) {
    await page.goto(`${base}/admin/home-settings`, { waitUntil: 'networkidle' });

    const boxes = page.locator(`${FORM} input[type="checkbox"]`);
    const labels = page.locator(`${FORM} label`);

    for (let i = 0; i < SWITCHES.length; i += 1) {
        const want = enabled.includes(SWITCHES[i]);
        if ((await boxes.nth(i).isChecked()) !== want) {
            await labels.nth(i).click();
        }
    }

    await page.click(`${FORM} button[type="submit"]`);
    await page.waitForLoadState('networkidle');

    const persisted = await boxes.evaluateAll((nodes) => nodes.map((node) => node.checked));

    if (JSON.stringify(persisted) !== JSON.stringify(SWITCHES.map((key) => enabled.includes(key)))) {
        throw new Error(`form did not persist ${enabled.join(',') || 'nothing'}: ${persisted}`);
    }
}

// ---------------------------------------------------------------------------
// Admin screenshots (default off + everything on)
// ---------------------------------------------------------------------------
await applyState([]);
await page.screenshot({ path: `${out}/admin-off-1440.jpg`, fullPage: true });

const adminBoxes = page.locator(`${FORM} input[type="checkbox"]`);
report.admin.switches = await adminBoxes.count();
report.admin.checkedByDefault = await page.locator(`${FORM} input:checked`).count();
report.admin.legendText = await page.locator(`${FORM} fieldset legend`).first().innerText();
report.admin.saveLabel = await page.locator(`${FORM} button[type="submit"]`).innerText();

await page.setViewportSize({ width: 390, height: 900 });
await page.goto(`${base}/admin/home-settings`, { waitUntil: 'networkidle' });
report.admin.overflow390 = await page.evaluate(
    () => document.documentElement.scrollWidth > window.innerWidth + 1,
);
await page.screenshot({ path: `${out}/admin-off-390.jpg`, fullPage: true });
await page.setViewportSize({ width: 1440, height: 1000 });

await applyState(SWITCHES);
await page.screenshot({ path: `${out}/admin-on-1440.jpg`, fullPage: true });
report.admin.checkedWhenAll = await page.locator(`${FORM} input:checked`).count();

// ---------------------------------------------------------------------------
// Public hero, per state per width
// ---------------------------------------------------------------------------
async function measure(width) {
    await page.setViewportSize({ width, height: 900 });
    await page.goto(`${base}/`, { waitUntil: 'networkidle' });
    await page.evaluate(() => document.fonts.ready);

    return page.evaluate(() => {
        const rect = (element) => {
            if (!element) return null;
            const box = element.getBoundingClientRect();

            return {
                top: Math.round(box.top + window.scrollY),
                left: Math.round(box.left),
                width: Math.round(box.width),
                height: Math.round(box.height),
            };
        };

        const hero = document.querySelector('[data-section="hero"]');
        const grid = hero.querySelector(':scope > div > div');
        const text = grid.children[0];
        const image = grid.querySelector('img')?.parentElement ?? null;
        const metricsGrid = hero.querySelector('.tabular-nums')?.parentElement?.parentElement ?? null;
        const bankList = hero.querySelector('ul');
        const metricLabels = [...hero.querySelectorAll('.tabular-nums')].map((value) => {
            const label = value.nextElementSibling;

            return {
                value: value.textContent.trim(),
                label: label?.textContent.trim() ?? null,
                lines: label
                    ? Math.round(label.getBoundingClientRect().height / parseFloat(getComputedStyle(label).lineHeight))
                    : null,
            };
        });

        const columns = metricsGrid
            ? getComputedStyle(metricsGrid).gridTemplateColumns.split(' ').filter(Boolean).length
            : 0;

        return {
            documentHeight: document.documentElement.scrollHeight,
            documentWidth: document.documentElement.scrollWidth,
            overflow: document.documentElement.scrollWidth > window.innerWidth + 1,
            hero: rect(hero),
            grid: rect(grid),
            text: rect(text),
            image: rect(image),
            gridChildren: grid.children.length,
            columns,
            metrics: metricLabels,
            banks: bankList ? bankList.children.length : 0,
            bankNames: bankList ? [...bankList.children].map((item) => item.textContent.trim()) : [],
            // A metric row that is taller than its grid box would mean clipped
            // content; a grid box far taller than the rows means empty tracks.
            metricsBox: rect(metricsGrid),
            partnerBorderTop:
                bankList && bankList.closest('div')?.previousElementSibling
                    ? getComputedStyle(bankList.closest('div').parentElement).borderTopWidth
                    : null,
        };
    });
}

for (const [name, enabled] of Object.entries(STATES)) {
    await applyState(enabled);
    report.states[name] = { enabled };

    for (const width of WIDTHS) {
        const measurements = await measure(width);
        report.states[name][width] = measurements;

        if (name === 'off' || name === 'all' || (name === 'two' && width === 1440) || (name === 'one' && width === 390)) {
            await page.screenshot({ path: `${out}/home-${name}-${width}.jpg`, fullPage: true });
        }
    }
}

// Leave the site in its shipped default: everything off.
await applyState([]);
report.restoredToDefault = (await page.locator(`${FORM} input:checked`).count()) === 0;

writeFileSync(`${out}/report.json`, `${JSON.stringify(report, null, 4)}\n`);
console.log(JSON.stringify({
    admin: report.admin,
    states: Object.fromEntries(
        Object.entries(report.states).map(([name, state]) => [
            name,
            Object.fromEntries(
                WIDTHS.map((width) => [width, {
                    metrics: state[width].metrics.length,
                    columns: state[width].columns,
                    banks: state[width].banks,
                    overflow: state[width].overflow,
                }]),
            ),
        ]),
    ),
    consoleErrors,
}, null, 2));

await browser.close();