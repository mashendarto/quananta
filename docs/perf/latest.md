# Lighthouse baseline

Run: 2026-12-10T01:38:18Z

| | |
|---|---|
| Base URL | `http://127.0.0.1:62953` |
| Lighthouse | 13.0.1 |
| Chrome | auto-detected |
| Node | v26.13.1 |
| Runs per page | 3 (median) |
| Throttling | simulated mobile (412×823, 4x CPU) |
| Mode | strict (budget **and** every audit must pass) |

## Scores

| Page | Perf | A11y | Best practices | SEO | LCP | CLS | TBT | Weight | Requests | Failed audits |
|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|
| `/` | 97 | 100 | 100 | 100 | 2429 ms | 0.000 | 0 ms | 237 kB | 11 | — |
| `/services` | 97 | 100 | 100 | 100 | 2448 ms | 0.000 | 1 ms | 240 kB | 10 | — |
| `/service/structured-project-financing` | 97 | 100 | 100 | 100 | 2421 ms | 0.000 | 0 ms | 442 kB | 13 | — |
| `/blog` | 96 | 100 | 100 | 100 | 2644 ms | 0.000 | 0 ms | 303 kB | 14 | — |
| `/blog/tag/manajemen-risiko` | 97 | 100 | 100 | 100 | 2493 ms | 0.000 | 0 ms | 273 kB | 13 | — |
| `/case-studies` | 95 | 100 | 100 | 100 | 2810 ms | 0.000 | 0 ms | 344 kB | 13 | — |
| `/case-studies/case-study-1` | 97 | 100 | 100 | 100 | 2420 ms | 0.000 | 0 ms | 414 kB | 13 | — |
| `/team` | 98 | 100 | 100 | 100 | 2140 ms | 0.000 | 0 ms | 212 kB | 10 | — |
| `/about` | 99 | 100 | 100 | 100 | 1992 ms | 0.000 | 0 ms | 201 kB | 9 | — |
| `/contact` | 99 | 100 | 100 | 100 | 1968 ms | 0.000 | 0 ms | 202 kB | 9 | — |
| `/blog/membaca-siklus-suku-bunga-pembiayaan` | 95 | 100 | 100 | 100 | 2792 ms | 0.000 | 0 ms | 337 kB | 14 | — |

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
| `/blog/tag/manajemen-risiko` | `Membaca Siklus Suku Bunga untuk Keputusan Pembiayaan` |
| `/case-studies` | `Restrukturisasi Utang Korporasi` |
| `/case-studies/case-study-1` | `Menata ulang struktur utang korporasi manufaktur nasional untuk memperpanjang t…` |
| `/team` | `Profesional dengan pengalaman luas di industri perbankan dan keuangan.` |
| `/about` | `Quananta bekerja pada satu titik yang sering terlewat: jarak antara rencana per…` |
| `/contact` | `Hubungi kami untuk konsultasi gratis atau pertanyaan lebih lanjut.` |
| `/blog/membaca-siklus-suku-bunga-pembiayaan` | `Arsitektur kolonade gedung keuangan` |

## Failed audits

- `/` — none
- `/services` — none
- `/service/structured-project-financing` — none
- `/blog` — none
- `/blog/tag/manajemen-risiko` — none
- `/case-studies` — none
- `/case-studies/case-study-1` — none
- `/team` — none
- `/about` — none
- `/contact` — none
- `/blog/membaca-siklus-suku-bunga-pembiayaan` — none

Raw JSON for this run: `docs/perf/latest.json`.
