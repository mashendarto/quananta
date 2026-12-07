# Performance baseline (Lighthouse)

A small harness that audits the six public pages against a local production
build and fails when a metric leaves its budget. It is a measurement tool, not
application code: nothing in `app/` imports it and it is never part of a
deployed artifact.

```
docs/perf/latest.md     human-readable report from the last run (committed)
docs/perf/latest.json   same run, full numbers (committed)
app/tools/perf/         the harness
```

## Run it

```bash
cd app
npm run build
npm run lighthouse:setup   # once: installs the harness in tools/perf
npm run lighthouse
```

`npm run lighthouse` is a thin alias for `node tools/perf/run.mjs`. The harness
lives in `tools/perf` with its own `package.json` on purpose: Lighthouse and
chrome-launcher pull in a large dependency tree that has no business in the
application's `package-lock.json` or in the frontend CI install.

The harness starts its own PHP server on a free port, launches headless Chrome,
audits every page in `budgets.json` three times, and writes the report. Exit code
is `0` when everything is inside budget and `1` when it is not.

Useful flags:

| Flag | Effect |
|---|---|
| `--runs=N` | Samples per page (default 3, median reported). |
| `--strict` | Fail on any failed audit, not only on a budget breach. |
| `--no-server` | Audit an already running instance instead of booting one. |
| `--base-url=URL` | With `--no-server`, which origin to audit. |
| `--relax=0.1` | Widen every time budget by 10% for a noisy machine. |

`budgets.json` sets `"strict": true`, so `npm run lighthouse` is strict by
default; `--no-strict` is not supported — pass `--relax` instead if a machine is
too noisy.

`PERF_BASE_URL` does the same as `--base-url`, which is how you point the harness
at staging:

```bash
PERF_BASE_URL=https://staging.example.com node tools/perf/run.mjs --no-server
```

## Why the harness looks like this

**A gzip router, not `artisan serve`.** `php -S` sends assets uncompressed. The
74 kB stylesheet is 12.5 kB over the wire in production, so auditing the raw
server measures ~2.7× the bytes and lands FCP/LCP about 800 ms too high — the
budgets would then be written around a fiction. `tools/perf/router.php` gzips
the same file types Nginx does (and leaves woff2/webp alone, since they are
already compressed) before handing dynamic requests to Laravel.

**`APP_URL` and `ASSET_URL` are pinned to the audit origin.** Laravel builds
absolute asset URLs from `APP_URL`. If the app thinks it lives on
`http://localhost` but Chrome loads `http://127.0.0.1:<port>`, then
`img-src 'self'` rejects every image: best practices drops to 92, all image
bytes vanish from the report, and the run is worthless. Pinning both makes the
audit measure the real page.

**Median of three runs.** A single Lighthouse run on a laptop swings by a few
hundred milliseconds. A budget checked against one sample is noise with a
threshold attached. Three runs and a median is the cheapest setup that is stable
enough to trust.

**Fixture images.** Without media the cards render as plain text and an image
regression (a missing WebP, a broken conversion) cannot be seen. `seed-media.php`
attaches generated gradient JPEGs to a few records in a throwaway database so the
audit exercises the real `<img>` path. It refuses to run outside
`local`/`testing` and never overwrites existing media.

**A failed navigation is an error, not a zero.** Lighthouse returns a report even
when the page never loaded — performance `0`, every metric `null`. Recorded
blindly, that looks like a catastrophic regression and hides the real cause. The
harness throws instead. `NO_NAVSTART` / `NO_DOCUMENT_REQUEST` are the exception:
those are Chrome trace races rather than facts about the page, so a sample is
retried up to three times before the run fails.

**A passing budget is not a passing page.** The first version of this harness
only failed on budget breaches, and that hid two real accessibility defects: the
a11y score was 95 against a 95 floor, so the run was green while a contrast check
was failing in every report. Strict mode closes that hole — any failed audit
fails the run — and the scores table gained a "Failed audits" column so the count
is visible even in a non-strict run.

## Budgets

| Metric | Budget | Baseline | Why this number |
|---|---:|---:|---|
| performance | 95 | 98–99 | Headroom below a perfect score, tight enough to catch a real regression. |
| accessibility | 100 | 100 | Any drop means an audit that passed now fails, which is what 95 hid: the score was 95 *because* a contrast check failed. |
| best-practices | 100 | 100 | Anything less is a console error or a security warning; there is no acceptable "almost". |
| seo | 100 | 100 | Same: a drop means a broken meta tag or crawlability issue. |
| first-contentful-paint | 2000 ms | ~1660 ms | Above the measured value, below the 2754 ms this site scored before the CSP/font fix. |
| largest-contentful-paint | 2500 ms | 1955–2116 ms | The standard "good" Core Web Vitals threshold. The pre-fix baseline was 3429 ms. |
| total-blocking-time | 200 ms | 0 ms | The standard lab threshold. The site ships no blocking script, so any number above zero is worth a look. |
| cumulative-layout-shift | 0.05 | ~0.000 | Half the standard 0.1 threshold, because the layout is already stable and reserved image dimensions should keep it that way. |
| total-byte-weight | 250 kB | 162–181 kB | Catches the specific regression WebP was added to prevent: serving one 1357 kB original JPEG blows past it immediately. |

`overrides` in `budgets.json` lets a single page take a looser limit without
weakening the rest.

## Reading the report

- **Scores** — Lighthouse category scores, plus the metrics, page weight, and the
  number of failed audits. That last column exists because a page can clear every
  budget while an audit still fails.
- **Violations** — only present when something is over budget.
- **LCP element** — which node the LCP is about. This is the difference between
  "LCP regressed" and "the hero image on `/blog` regressed"; it is the first
  thing to look at.
- **Failed audits** — failing binary/numeric audits with their measured value.
  Metric audits are excluded here because they already appear in the scores
  table; repeating them buries the actionable items.

## In CI

`.github/workflows/ci.yml` runs the harness weekly (Mondays 03:00 UTC) and on
manual dispatch, with `continue-on-error: true` and `--runs=1`. It uploads
`latest.md`/`latest.json` as an artifact.

It is deliberately **not** a merge gate. A shared runner under simulated
throttling is noisier than a developer machine, and a red performance job that
blocks merges teaches people to ignore performance. The report is the product;
the exit code is a signal.

## What this does not measure

- Real network latency, real devices, or field data. These are lab numbers with
  simulated throttling; use RUM (or Lighthouse CI with a real budget) for field
  truth.
- Database size or cache hit rate. The harness audits a freshly seeded database,
  so it measures the cold path of a small site. A content-heavy production
  database will differ.
- Third-party scripts. None load on the public pages today; if one is added,
  its cost will appear here but its own variance will too.
