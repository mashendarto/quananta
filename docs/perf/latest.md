# Lighthouse baseline

Run: 2026-12-09T16:18:51Z

| | |
|---|---|
| Base URL | `http://127.0.0.1:56259` |
| Lighthouse | 13.0.1 |
| Chrome | auto-detected |
| Node | v26.13.1 |
| Runs per page | 3 (median) |
| Throttling | simulated mobile (412×823, 4x CPU) |
| Mode | strict (budget **and** every audit must pass) |

## Scores

| Page | Perf | A11y | Best practices | SEO | LCP | CLS | TBT | Weight | Requests | Failed audits |
|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|
| `/` | 97 | 100 | 100 | 100 | 2423 ms | 0.000 | 0 ms | 236 kB | 11 | — |
| `/services` | 97 | 100 | 100 | 100 | 2447 ms | 0.000 | 0 ms | 239 kB | 10 | — |
| `/service/structured-project-financing` | 97 | 100 | 100 | 100 | 2424 ms | 0.000 | 0 ms | 441 kB | 13 | — |
| `/blog` | 96 | 100 | 100 | 100 | 2641 ms | 0.000 | 0 ms | 323 kB | 13 | — |
| `/case-studies` | 94 | 100 | 100 | 100 | 2898 ms | 0.000 | 0 ms | 343 kB | 13 | — |
| `/case-studies/case-study-1` | 97 | 100 | 100 | 100 | 2424 ms | 0.000 | 0 ms | 413 kB | 13 | — |
| `/team` | 99 | 100 | 100 | 100 | 1973 ms | 0.000 | 0 ms | 199 kB | 9 | — |
| `/about` | 99 | 100 | 100 | 100 | 1972 ms | 0.000 | 0 ms | 199 kB | 9 | — |
| `/blog/membaca-siklus-suku-bunga-pembiayaan` | 95 | 100 | 100 | 100 | 2792 ms | 0.000 | 0 ms | 336 kB | 14 | — |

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

## Violations

- `/blog` — **largest-contentful-paint** 2641 ms (limit 2500 ms)
- `/blog` — **total-byte-weight** 323 kB (limit 244 kB)

## LCP element

| Page | Element |
|---|---|
| `/` | `Sosok eksekutif berdiri menghadap jendela kaca menara perkantoran Jakarta pada …` |
| `/services` | `main#main > section.bg-paper > div.mx-auto > img.block` |
| `/service/structured-project-financing` | `Kombinasi utang, ekuitas, dan modal mezzanine untuk proyek berskala kompleks.` |
| `/blog` | `Membaca Siklus Suku Bunga untuk Keputusan Pembiayaan` |
| `/case-studies` | `Restrukturisasi Utang Korporasi` |
| `/case-studies/case-study-1` | `Menata ulang struktur utang korporasi manufaktur nasional untuk memperpanjang t…` |
| `/team` | `Profesional dengan pengalaman luas di industri perbankan dan keuangan.` |
| `/about` | `Quananta adalah firma financial consulting yang berkomitmen membantu bisnis Ind…` |
| `/blog/membaca-siklus-suku-bunga-pembiayaan` | `Arsitektur kolonade gedung keuangan` |

## Failed audits

- `/` — none
- `/services` — none
- `/service/structured-project-financing` — none
- `/blog` — none
- `/case-studies` — none
- `/case-studies/case-study-1` — none
- `/team` — none
- `/about` — none
- `/blog/membaca-siklus-suku-bunga-pembiayaan` — none

Raw JSON for this run: `docs/perf/latest.json`.
