# Lighthouse baseline

Run: 2026-12-09T01:36:19Z

| | |
|---|---|
| Base URL | `http://127.0.0.1:53131` |
| Lighthouse | 13.0.1 |
| Chrome | auto-detected |
| Node | v26.13.1 |
| Runs per page | 1 (median) |
| Throttling | simulated mobile (412×823, 4x CPU) |
| Mode | strict (budget **and** every audit must pass) |

## Scores

| Page | Perf | A11y | Best practices | SEO | LCP | CLS | TBT | Weight | Requests | Failed audits |
|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|
| `/` | 99 | 100 | 100 | 100 | 1807 ms | 0.000 | 30 ms | 164 kB | 9 | — |
| `/services` | 99 | 100 | 100 | 100 | 1810 ms | 0.000 | 0 ms | 148 kB | 8 | — |
| `/blog` | 99 | 100 | 100 | 100 | 1968 ms | 0.000 | 0 ms | 167 kB | 11 | — |
| `/case-studies` | 99 | 100 | 100 | 100 | 1879 ms | 0.000 | 0 ms | 150 kB | 11 | — |
| `/team` | 99 | 100 | 100 | 100 | 1887 ms | 0.000 | 0 ms | 151 kB | 12 | — |
| `/about` | 99 | 100 | 100 | 100 | 1887 ms | 0.000 | 0 ms | 151 kB | 12 | — |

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
