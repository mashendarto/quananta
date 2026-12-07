# Lighthouse baseline

Run: 2026-12-07T09:27:33Z

| | |
|---|---|
| Base URL | `http://127.0.0.1:65294` |
| Lighthouse | 13.0.1 |
| Chrome | auto-detected |
| Node | v26.13.1 |
| Runs per page | 3 (median) |
| Throttling | simulated mobile (412×823, 4x CPU) |
| Mode | strict (budget **and** every audit must pass) |

## Scores

| Page | Perf | A11y | Best practices | SEO | LCP | CLS | TBT | Weight | Requests | Failed audits |
|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|
| `/` | 99 | 100 | 100 | 100 | 1966 ms | 0.000 | 0 ms | 166 kB | 10 | — |
| `/services` | 99 | 100 | 100 | 100 | 1981 ms | 0.000 | 0 ms | 163 kB | 10 | — |
| `/blog` | 98 | 100 | 100 | 100 | 2152 ms | 0.000 | 0 ms | 181 kB | 13 | — |
| `/case-studies` | 98 | 100 | 100 | 100 | 2055 ms | 0.000 | 0 ms | 165 kB | 13 | — |
| `/team` | 99 | 100 | 100 | 100 | 1959 ms | 0.000 | 0 ms | 165 kB | 14 | — |
| `/about` | 99 | 100 | 100 | 100 | 2029 ms | 0.000 | 0 ms | 165 kB | 14 | — |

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
| `/` | `Pembiayaan Proyek yang Terstruktur, Tidak Hanya Produk Keuangan. Quananta` |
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
