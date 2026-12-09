# Lighthouse baseline

Run: 2026-12-09T03:28:03Z

| | |
|---|---|
| Base URL | `http://127.0.0.1:52381` |
| Lighthouse | 13.0.1 |
| Chrome | auto-detected |
| Node | v26.13.1 |
| Runs per page | 3 (median) |
| Throttling | simulated mobile (412×823, 4x CPU) |
| Mode | strict (budget **and** every audit must pass) |

## Scores

| Page | Perf | A11y | Best practices | SEO | LCP | CLS | TBT | Weight | Requests | Failed audits |
|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|
| `/` | 98 | 100 | 100 | 100 | 2267 ms | 0.000 | 0 ms | 236 kB | 11 | — |
| `/services` | 99 | 100 | 100 | 100 | 1993 ms | 0.000 | 0 ms | 198 kB | 9 | — |
| `/blog` | 99 | 100 | 100 | 100 | 2119 ms | 0.000 | 0 ms | 198 kB | 9 | — |
| `/case-studies` | 99 | 100 | 100 | 100 | 2001 ms | 0.000 | 0 ms | 197 kB | 9 | — |
| `/team` | 99 | 100 | 100 | 100 | 1975 ms | 0.000 | 0 ms | 198 kB | 9 | — |
| `/about` | 99 | 100 | 100 | 100 | 1977 ms | 0.000 | 0 ms | 198 kB | 9 | — |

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
| `/` | `Pembiayaan Proyek yang Terstruktur,
Tidak Hanya
Produk Keuangan.` |
| `/services` | `Solusi keuangan komprehensif untuk pertumbuhan bisnis Anda.` |
| `/blog` | `Membaca Siklus Suku Bunga untuk Keputusan Pembiayaan` |
| `/case-studies` | `Menata ulang struktur utang korporasi manufaktur nasional untuk memperpanjang t…` |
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
