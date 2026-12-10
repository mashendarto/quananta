# Lighthouse baseline

Run: 2026-12-10T10:30:09Z

| | |
|---|---|
| Base URL | `http://127.0.0.1:54953` |
| Lighthouse | 13.0.1 |
| Chrome | auto-detected |
| Node | v26.13.1 |
| Runs per page | 1 (median) |
| Throttling | simulated mobile (412×823, 4x CPU) |
| Mode | strict (budget **and** every audit must pass) |

## Scores

| Page | Perf | A11y | Best practices | SEO | LCP | CLS | TBT | Weight | Requests | Failed audits |
|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|
| `/` | 98 | 100 | 100 | 100 | 2289 ms | 0.000 | 20 ms | 238 kB | 11 | — |
| `/services` | 97 | 100 | 100 | 100 | 2442 ms | 0.000 | 0 ms | 241 kB | 10 | — |
| `/service/structured-project-financing` | 97 | 100 | 100 | 100 | 2419 ms | 0.000 | 0 ms | 442 kB | 13 | — |
| `/blog` | 98 | 100 | 100 | 100 | 2125 ms | 0.000 | 0 ms | 213 kB | 10 | — |
| `/blog/tag/manajemen-risiko` | 98 | 100 | 100 | 100 | 2126 ms | 0.000 | 0 ms | 212 kB | 10 | — |
| `/case-studies` | 95 | 100 | 100 | 100 | 2812 ms | 0.000 | 0 ms | 345 kB | 13 | — |
| `/case-studies/case-study-1` | 97 | 100 | 100 | 100 | 2420 ms | 0.000 | 0 ms | 414 kB | 13 | — |
| `/team` | 98 | 100 | 100 | 100 | 2145 ms | 0.000 | 0 ms | 213 kB | 10 | — |
| `/about` | 99 | 100 | 100 | 100 | 1994 ms | 0.000 | 0 ms | 202 kB | 9 | — |
| `/contact` | 99 | 100 | 100 | 100 | 1972 ms | 0.000 | 0 ms | 202 kB | 9 | — |
| `/blog/membaca-siklus-suku-bunga-pembiayaan` | 98 | 100 | 100 | 100 | 2118 ms | 0.000 | 0 ms | 213 kB | 10 | — |
| `/privacy` | 98 | 100 | 100 | 100 | 2120 ms | 0.000 | 0 ms | 212 kB | 10 | — |
| `/terms` | 98 | 100 | 100 | 100 | 2118 ms | 0.000 | 0 ms | 212 kB | 10 | — |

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
| `/blog/tag/manajemen-risiko` | `Topik: manajemen-risiko` |
| `/case-studies` | `Restrukturisasi Utang Korporasi` |
| `/case-studies/case-study-1` | `Menata ulang struktur utang korporasi manufaktur nasional untuk memperpanjang t…` |
| `/team` | `Profesional dengan pengalaman luas di industri perbankan dan keuangan.` |
| `/about` | `Quananta bekerja pada satu titik yang sering terlewat: jarak antara rencana per…` |
| `/contact` | `Hubungi kami untuk konsultasi gratis atau pertanyaan lebih lanjut.` |
| `/blog/membaca-siklus-suku-bunga-pembiayaan` | `Membaca Siklus Suku Bunga untuk Keputusan Pembiayaan` |
| `/privacy` | `[RINGKASAN 1–2 KALIMAT — DIISI OLEH PENASIHAT HUKUM]` |
| `/terms` | `[RINGKASAN 1–2 KALIMAT — DIISI OLEH PENASIHAT HUKUM]` |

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
- `/privacy` — none
- `/terms` — none

Raw JSON for this run: `docs/perf/latest.json`.
