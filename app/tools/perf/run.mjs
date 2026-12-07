#!/usr/bin/env node
/**
 * Lighthouse harness for the public site.
 *
 * Runs a small, fixed set of pages against a local build and fails when a
 * median metric crosses its budget. The median of several runs is used because
 * a single Lighthouse run on a laptop swings by hundreds of milliseconds; a
 * budget checked against one sample would be noise, not a guard.
 *
 * Usage:
 *   node tools/perf/run.mjs                 # boot artisan serve, audit, write report
 *   node tools/perf/run.mjs --runs=1        # single pass (CI)
 *   node tools/perf/run.mjs --no-server     # audit an already running instance
 *   PERF_BASE_URL=https://staging.example node tools/perf/run.mjs --no-server
 *
 * Exit code is 0 when every page is inside budget, 1 when any page is not.
 */

import { spawn } from 'node:child_process';
import { mkdirSync, writeFileSync, existsSync } from 'node:fs';
import { createServer } from 'node:net';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import lighthouse from 'lighthouse';
import * as chromeLauncher from 'chrome-launcher';

const here = dirname(fileURLToPath(import.meta.url));
const appRoot = resolve(here, '../..');
const repoRoot = resolve(appRoot, '..');

const args = process.argv.slice(2);
const flag = (name, fallback) => {
    const hit = args.find((arg) => arg.startsWith(`--${name}=`));
    return hit ? hit.slice(name.length + 3) : fallback;
};
const bool = (name) => args.includes(`--${name}`);

const config = JSON.parse(
    await import('node:fs').then((fs) =>
        fs.readFileSync(resolve(here, 'budgets.json'), 'utf8')
    )
);

const runs = Number(flag('runs', config.runs ?? 3));
const relax = Number(flag('relax', 0));

// Without this, a page can pass every budget while individual audits still fail:
// an accessibility score of 95 sits comfortably above a 95 floor even though it
// is 95 *because* a contrast check failed. --strict treats any failed audit as a
// failure, which is what "the page is accessible" actually means.
const strict = bool('strict') || config.strict === true;
const useServer = !bool('no-server');
const baseUrl = process.env.PERF_BASE_URL ?? flag('base-url', 'http://127.0.0.1');
const outDir = resolve(repoRoot, 'docs/perf');

// ---------------------------------------------------------------------------
// Local server
// ---------------------------------------------------------------------------

function freePort() {
    return new Promise((ok, fail) => {
        const server = createServer();
        server.on('error', fail);
        server.listen(0, '127.0.0.1', () => {
            const { port } = server.address();
            server.close(() => ok(port));
        });
    });
}

async function waitForServer(url, timeoutMs = 30_000) {
    const deadline = Date.now() + timeoutMs;

    while (Date.now() < deadline) {
        try {
            const response = await fetch(url, { redirect: 'manual' });
            if (response.status < 500) return;
        } catch {
            // not listening yet
        }
        await new Promise((ok) => setTimeout(ok, 250));
    }

    throw new Error(`Server at ${url} did not answer within ${timeoutMs} ms`);
}

async function startServer() {
    const port = await freePort();
    const url = `http://127.0.0.1:${port}`;

    // tools/perf/router.php gzips the assets, which `php -S` does not do on its
    // own. Without it the audit measures ~2.7x the bytes a production server
    // sends and FCP/LCP come out far worse than reality.
    const child = spawn(
        'php',
        [
            '-S',
            `127.0.0.1:${port}`,
            '-t',
            'public',
            '-d',
            'zlib.output_compression=1',
            '-d',
            'zlib.output_compression_level=6',
            'tools/perf/router.php',
        ],
        {
            cwd: appRoot,
            stdio: ['ignore', 'pipe', 'pipe'],
            // The app builds absolute asset URLs from APP_URL. If it does not
            // match the port the harness serves on, CSP img-src 'self' rejects
            // every image and the audit scores a broken page.
            env: { ...process.env, APP_URL: url, ASSET_URL: url },
        }
    );

    let log = '';
    child.stdout.on('data', (chunk) => (log += chunk));
    child.stderr.on('data', (chunk) => (log += chunk));

    try {
        await waitForServer(url);
    } catch (error) {
        child.kill('SIGTERM');
        throw new Error(`${error.message}\n\nphp -S output:\n${log}`);
    }

    return { url, stop: () => child.kill('SIGTERM') };
}

// ---------------------------------------------------------------------------
// Auditing
// ---------------------------------------------------------------------------

const settings = {
    onlyCategories: ['performance', 'accessibility', 'best-practices', 'seo'],
    formFactor: 'mobile',
    throttlingMethod: 'simulate',
    screenEmulation: {
        mobile: true,
        width: 412,
        height: 823,
        deviceScaleFactor: 1.75,
        disabled: false,
    },
};

function median(values) {
    const sorted = [...values].sort((a, b) => a - b);
    const middle = Math.floor(sorted.length / 2);
    return sorted.length % 2 ? sorted[middle] : (sorted[middle - 1] + sorted[middle]) / 2;
}

// Metric audits are reported in the scores table and checked against budgets;
// repeating them under "failed audits" only buries the actionable items.
const METRIC_AUDITS = new Set([
    'first-contentful-paint',
    'largest-contentful-paint',
    'total-blocking-time',
    'cumulative-layout-shift',
    'speed-index',
    'interactive',
    'max-potential-fid',
    'total-byte-weight',
]);

function extract(lhr) {
    const audit = (id) => lhr.audits[id]?.numericValue ?? null;
    const score = (id) => Math.round((lhr.categories[id]?.score ?? 0) * 100);

    const lcpNode = lhr.audits['lcp-breakdown-insight']?.details?.items?.find(
        (item) => item.type === 'node'
    );

    return {
        scores: {
            performance: score('performance'),
            accessibility: score('accessibility'),
            'best-practices': score('best-practices'),
            seo: score('seo'),
        },
        metrics: {
            'first-contentful-paint': audit('first-contentful-paint'),
            'largest-contentful-paint': audit('largest-contentful-paint'),
            'total-blocking-time': audit('total-blocking-time'),
            'cumulative-layout-shift': audit('cumulative-layout-shift'),
            'speed-index': audit('speed-index'),
            'total-byte-weight': audit('total-byte-weight'),
        },
        requests: lhr.audits['network-requests']?.details?.items?.length ?? 0,
        lcpElement: lcpNode
            ? {
                  selector: lcpNode.selector ?? '',
                  label: (lcpNode.nodeLabel ?? '').slice(0, 80),
              }
            : null,
        // Failed audits are the actionable part of a report; the scores alone
        // do not say what to fix.
        failures: Object.values(lhr.audits)
            .filter((item) => item.score !== null && item.score < 1 && item.scoreDisplayMode !== 'informative')
            .filter((item) => ['binary', 'numeric'].includes(item.scoreDisplayMode))
            .filter((item) => !METRIC_AUDITS.has(item.id))
            .map((item) => ({ id: item.id, title: item.title, display: item.displayValue ?? '' })),
    };
}

// Chrome occasionally drops the trace for a navigation and Lighthouse reports
// NO_NAVSTART / NO_DOCUMENT_REQUEST. It is a race in the browser, not a fact
// about the page, so the sample is retried before it is allowed to fail.
const TRANSIENT_ERRORS = new Set(['NO_NAVSTART', 'NO_DOCUMENT_REQUEST', 'ERRORED_DOCUMENT_REQUEST']);

async function auditPage(port, url, attempts = 3) {
    for (let attempt = 1; attempt <= attempts; attempt += 1) {
        try {
            const result = await lighthouse(
                url,
                { port, logLevel: 'error', output: 'json', quiet: true },
                { extends: 'lighthouse:default', settings }
            );

            if (!result?.lhr) {
                throw new Error(`Lighthouse returned no report for ${url}`);
            }

            // A failed navigation still returns a report, with performance 0 and
            // every metric null. Recording that as "0" would hide a broken page,
            // so it is an error — but a transient one is retried first.
            if (!result.lhr.runtimeError) {
                return extract(result.lhr);
            }

            const { code, message } = result.lhr.runtimeError;

            if (!TRANSIENT_ERRORS.has(code) || attempt === attempts) {
                throw new Error(
                    `Lighthouse could not audit ${url} after ${attempt} attempt(s): ${code} — ${message}`
                );
            }
        } catch (error) {
            if (attempt === attempts) throw error;
        }
    }

    // Unreachable: the loop either returns or throws.
    throw new Error(`Lighthouse could not audit ${url}`);
}

// ---------------------------------------------------------------------------
// Budget comparison
// ---------------------------------------------------------------------------

const SCORE_KEYS = ['performance', 'accessibility', 'best-practices', 'seo'];

function unitFor(key) {
    if (SCORE_KEYS.includes(key)) return 'score';
    if (key === 'cumulative-layout-shift') return 'ratio';
    if (key === 'total-byte-weight') return 'bytes';
    return 'ms';
}

function budgetFor(page) {
    return { ...config.budgets, ...(config.overrides?.[page] ?? {}) };
}

function compare(page, report) {
    const budget = budgetFor(page);
    const violations = [];

    for (const [key, limit] of Object.entries(budget)) {
        const actual = key in report.scores ? report.scores[key] : report.metrics[key];

        if (actual === null || actual === undefined) continue;

        // Scores are floors, metrics are ceilings, except CLS which is a tiny
        // unitless ratio and must not be relaxed the same way as milliseconds.
        const isScore = key in report.scores;
        const relaxed = key === 'cumulative-layout-shift' ? limit : limit * (1 + relax);
        const failed = isScore ? actual < limit : actual > relaxed;

        if (failed) {
            violations.push({
                metric: key,
                actual,
                limit: Math.round(relaxed * 100) / 100,
                unit: unitFor(key),
            });
        }
    }

    return violations;
}

// ---------------------------------------------------------------------------
// Reporting
// ---------------------------------------------------------------------------

const fmt = (value, unit) => {
    if (value === null || value === undefined) return '—';
    if (unit === 'ms') return `${Math.round(value)} ms`;
    if (unit === 'ratio') return value.toFixed(3);
    if (unit === 'bytes') return `${(value / 1024).toFixed(0)} kB`;
    return String(Math.round(value));
};

function toMarkdown({ stamp, environment, pages, violations, strictFailures }) {
    const lines = [
        '# Lighthouse baseline',
        '',
        `Run: ${stamp}`,
        '',
        '| | |',
        '|---|---|',
        `| Base URL | \`${environment.baseUrl}\` |`,
        `| Lighthouse | ${environment.lighthouse} |`,
        `| Chrome | ${environment.chrome} |`,
        `| Node | ${environment.node} |`,
        `| Runs per page | ${environment.runs} (median) |`,
        `| Throttling | simulated mobile (412×823, 4x CPU) |`,
        `| Mode | ${environment.strict ? 'strict (budget **and** every audit must pass)' : 'budget only'} |`,
        '',
        '## Scores',
        '',
        '| Page | Perf | A11y | Best practices | SEO | LCP | CLS | TBT | Weight | Requests | Failed audits |',
        '|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|',
    ];

    for (const page of pages) {
        lines.push(
            `| \`${page.path}\` | ${page.scores.performance} | ${page.scores.accessibility} | ` +
                `${page.scores['best-practices']} | ${page.scores.seo} | ` +
                `${fmt(page.metrics['largest-contentful-paint'], 'ms')} | ` +
                `${fmt(page.metrics['cumulative-layout-shift'], 'ratio')} | ` +
                `${fmt(page.metrics['total-blocking-time'], 'ms')} | ` +
                `${fmt(page.metrics['total-byte-weight'], 'bytes')} | ${page.requests} | ` +
                `${page.failures.length || '—'} |`
        );
    }

    lines.push('', '## Budgets', '');
    lines.push('| Metric | Limit |', '|---|---:|');

    for (const [key, limit] of Object.entries(config.budgets)) {
        lines.push(`| ${key} | ${fmt(limit, unitFor(key))} |`);
    }

    if (violations.length === 0 && (!environment.strict || strictFailures.length === 0)) {
        lines.push(
            '',
            `**Result: every page is inside budget${environment.strict ? ' and every audit passes' : ''}.**`
        );
    } else {
        if (violations.length > 0) {
            lines.push('', '## Violations', '');
            for (const item of violations) {
                lines.push(
                    `- \`${item.path}\` — **${item.metric}** ${fmt(item.actual, item.unit)} ` +
                        `(limit ${fmt(item.limit, item.unit)})`
                );
            }
        }

        if (environment.strict && strictFailures.length > 0) {
            lines.push(
                '',
                '## Result: failed audits',
                '',
                `Strict mode treats a failed audit as a failure even when its score clears the budget. ` +
                    `${strictFailures.length} page(s) still fail.`
            );
        }
    }

    // The LCP element is the single most useful line in a performance report:
    // it says which node the budget is actually about, so a regression can be
    // traced to a template instead of guessed at.
    lines.push('', '## LCP element', '', '| Page | Element |', '|---|---|');

    for (const page of pages) {
        const element = page.lcpElement
            ? `\`${page.lcpElement.label || page.lcpElement.selector}\``
            : '—';
        lines.push(`| \`${page.path}\` | ${element} |`);
    }

    lines.push('', '## Failed audits', '');
    for (const page of pages) {
        if (page.failures.length === 0) {
            lines.push(`- \`${page.path}\` — none`);
            continue;
        }

        lines.push(`- \`${page.path}\``);
        for (const item of page.failures) {
            lines.push(`  - \`${item.id}\`${item.display ? ` — ${item.display}` : ''}`);
        }
    }

    lines.push('', 'Raw JSON for this run: `docs/perf/latest.json`.', '');

    return lines.join('\n');
}

// ---------------------------------------------------------------------------
// Main
// ---------------------------------------------------------------------------

const manifest = resolve(appRoot, 'public/build/manifest.json');
if (!existsSync(manifest)) {
    console.error('public/build/manifest.json is missing — run `npm run build` first.');
    process.exit(1);
}

const server = useServer ? await startServer() : null;
const target = server?.url ?? baseUrl;

const chrome = await chromeLauncher.launch({
    chromeFlags: [
        '--headless=new',
        '--no-first-run',
        '--no-default-browser-check',
        '--disable-gpu',
        '--disable-dev-shm-usage',
        // GitHub runners already run as a non-root user, but the sandbox is
        // still a common source of "Chrome failed to launch" there.
        ...(process.env.CI ? ['--no-sandbox', '--disable-setuid-sandbox'] : []),
    ],
});

const stamp = new Date().toISOString().replace(/\.\d+Z$/, 'Z');
const pages = [];
const violations = [];

try {
    for (const path of config.pages) {
        const samples = [];

        for (let i = 0; i < runs; i += 1) {
            samples.push(await auditPage(chrome.port, `${target}${path}`));
        }

        const page = {
            path,
            scores: Object.fromEntries(
                Object.keys(samples[0].scores).map((key) => [
                    key,
                    median(samples.map((sample) => sample.scores[key])),
                ])
            ),
            metrics: Object.fromEntries(
                Object.keys(samples[0].metrics).map((key) => [
                    key,
                    median(samples.map((sample) => sample.metrics[key])),
                ])
            ),
            requests: median(samples.map((sample) => sample.requests)),
            // The LCP node is usually stable across runs; take the first one that
            // was captured rather than pretending a median exists for a selector.
            lcpElement: samples.find((sample) => sample.lcpElement)?.lcpElement ?? null,
            // Union of failed audits across runs: something that fails in one
            // run and passes in another is still worth seeing.
            failures: [
                ...new Map(
                    samples.flatMap((sample) => sample.failures).map((item) => [item.id, item])
                ).values(),
            ],
            spread: Object.fromEntries(
                Object.keys(samples[0].metrics).map((key) => {
                    const values = samples.map((sample) => sample.metrics[key]).filter((value) => value !== null);
                    return [key, values.length ? Math.max(...values) - Math.min(...values) : 0];
                })
            ),
        };

        pages.push(page);
        violations.push(...compare(path, page).map((item) => ({ ...item, path })));

        const failed = violations.some((item) => item.path === path) || (strict && page.failures.length > 0);
        const status = failed ? 'FAIL' : 'ok';

        // The failed-audit count is printed even when it does not fail the run:
        // hiding it behind a passing budget is exactly how a contrast failure
        // stayed invisible through a green report.
        console.log(
            `${status.padEnd(5)} ${path.padEnd(14)} perf ${String(page.scores.performance).padStart(3)} ` +
                `a11y ${String(page.scores.accessibility).padStart(3)} ` +
                `lcp ${fmt(page.metrics['largest-contentful-paint'], 'ms').padStart(8)} ` +
                `cls ${fmt(page.metrics['cumulative-layout-shift'], 'ratio')} ` +
                `tbt ${fmt(page.metrics['total-blocking-time'], 'ms').padStart(7)} ` +
                `audits ${page.failures.length}`
        );
    }
} finally {
    await chrome.kill();
    server?.stop();
}

const harnessPackage = JSON.parse(
    await import('node:fs').then((fs) =>
        fs.readFileSync(resolve(here, 'package.json'), 'utf8')
    )
);

const environment = {
    baseUrl: target,
    lighthouse: harnessPackage.devDependencies.lighthouse,
    chrome: process.env.CHROME_PATH ? `custom (${process.env.CHROME_PATH})` : 'auto-detected',
    node: process.version,
    runs,
    relax,
    strict,
};

mkdirSync(outDir, { recursive: true });

const strictFailures = pages.filter((page) => page.failures.length > 0);

const report = { stamp, environment, budgets: config.budgets, pages, violations, strictFailures };

writeFileSync(resolve(outDir, 'latest.json'), `${JSON.stringify(report, null, 2)}\n`);
writeFileSync(resolve(outDir, 'latest.md'), toMarkdown(report));

console.log(`\nReport written to docs/perf/latest.md`);

if (violations.length > 0) {
    console.error(`\n${violations.length} budget violation(s):`);
    for (const item of violations) {
        console.error(`  ${item.path} ${item.metric} ${fmt(item.actual, item.unit)} > ${fmt(item.limit, item.unit)}`);
    }
}

if (strictFailures.length > 0) {
    console.error(`\n${strictFailures.length} page(s) with failed audits:`);
    for (const page of strictFailures) {
        console.error(`  ${page.path}: ${page.failures.map((item) => item.id).join(', ')}`);
    }
}

if (violations.length > 0 || strictFailures.length > 0) {
    process.exit(1);
}
