# Lighthouse baseline

Run: 2026-12-09T12:22:06Z

| | |
|---|---|
| Base URL | `http://127.0.0.1:56671` |
| Lighthouse | 13.0.1 |
| Chrome | auto-detected |
| Node | v26.13.1 |
| Runs per page | 3 (median) |
| Throttling | simulated mobile (412×823, 4x CPU) |
| Mode | strict (budget **and** every audit must pass) |

## Scores

| Page | Perf | A11y | Best practices | SEO | LCP | CLS | TBT | Weight | Requests | Failed audits |
|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|
| `/` | 97 | 100 | 100 | 100 | 2424 ms | 0.000 | 0 ms | 236 kB | 11 | — |
| `/services` | 97 | 100 | 100 | 100 | 2448 ms | 0.000 | 0 ms | 239 kB | 10 | — |
| `/service/structured-project-financing` | 97 | 100 | 100 | 100 | 2421 ms | 0.000 | 0 ms | 440 kB | 13 | — |
| `/blog` | 99 | 100 | 100 | 100 | 1972 ms | 0.000 | 0 ms | 199 kB | 9 | — |
| `/case-studies` | 96 | 100 | 100 | 100 | 2665 ms | 0.000 | 0 ms | 319 kB | 12 | — |
| `/team` | 99 | 100 | 100 | 100 | 1974 ms | 0.000 | 0 ms | 199 kB | 9 | — |
| `/about` | 99 | 100 | 100 | 100 | 1977 ms | 0.000 | 0 ms | 199 kB | 9 | — |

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
| `/` | `Sosok eksekutif berdiri menghadap jendela kaca menara perkantoran Jakarta pada …` |
| `/services` | `main#main > section.bg-paper > div.mx-auto > img.block` |
| `/service/structured-project-financing` | `Kombinasi utang, ekuitas, dan modal mezzanine untuk proyek berskala kompleks.` |
| `/blog` | `Membaca Siklus Suku Bunga untuk Keputusan Pembiayaan` |
| `/case-studies` | `Restrukturisasi Utang Korporasi` |
| `/team` | `Profesional dengan pengalaman luas di industri perbankan dan keuangan.` |
| `/about` | `Quananta adalah firma financial consulting yang berkomitmen membantu bisnis Ind…` |

## Failed audits

- `/` — none
- `/services` — none
- `/service/structured-project-financing` — none
- `/blog` — none
- `/case-studies` — none
- `/team` — none
- `/about` — none

Raw JSON for this run: `docs/perf/latest.json`.
