# Lighthouse baseline

Run: 2026-12-09T01:13:28Z

| | |
|---|---|
| Base URL | `http://127.0.0.1:8123` |
| Lighthouse | 13.0.1 |
| Chrome | auto-detected |
| Node | v26.13.1 |
| Runs per page | 1 (median) |
| Throttling | simulated mobile (412×823, 4x CPU) |
| Mode | strict (budget **and** every audit must pass) |

## Scores

| Page | Perf | A11y | Best practices | SEO | LCP | CLS | TBT | Weight | Requests | Failed audits |
|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|
| `/` | 97 | 100 | 100 | 100 | 2261 ms | 0.000 | 0 ms | 218 kB | 10 | — |
| `/services` | 98 | 100 | 100 | 100 | 2110 ms | 0.000 | 0 ms | 186 kB | 10 | — |
| `/blog` | 97 | 100 | 100 | 100 | 2337 ms | 0.000 | 0 ms | 212 kB | 13 | — |
| `/case-studies` | 98 | 100 | 100 | 100 | 2184 ms | 0.000 | 0 ms | 188 kB | 13 | — |
| `/team` | 98 | 100 | 100 | 100 | 2179 ms | 0.000 | 0 ms | 194 kB | 14 | — |
| `/about` | 98 | 100 | 100 | 100 | 2106 ms | 0.000 | 0 ms | 189 kB | 14 | — |

## Budgets

| Metric | Limit |
|---|---:|
| performance | 95 |
| accessibility | 100 |
| best-practices | 100 |
| seo | 100 |
| first-contentful-paint | 2000 ms |
| largest-contentful-paint | 2500 ms |
| total-blocking-time | 200 ms |
| cumulative-layout-shift | 0.050 |
| total-byte-weight | 244 kB |

**Result: every page is inside budget and every audit passes.**

## LCP element

| Page | Element |
|---|---|
| `/` | `Quananta memetakan masalah finansial Anda secara menyeluruh sebelum menentukan …` |
| `/services` | `Solusi keuangan komprehensif untuk pertumbuhan bisnis Anda.` |
| `/blog` | `Membaca Siklus Suku Bunga untuk Keputusan Pembiayaan` |
| `/case-studies` | `Restrukturisasi Utang Korporasi` |
| `/team` | `Profesional dengan pengalaman luas di industri perbankan dan keuangan.` |
| `/about` | `Quananta adalah firma financial consulting yang berkomitmen membantu bisnis Ind…` |

## Failed audits

- `/` — none
- `/services` — none
- `/blog` — none
- `/case-studies` — none
- `/team` — none
- `/about` — none

Raw JSON for this run: `docs/perf/latest.json`.
