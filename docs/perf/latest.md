# Lighthouse baseline

Run: 2026-12-10T11:15:20Z

| | |
|---|---|
| Base URL | `http://127.0.0.1:59601` |
| Lighthouse | 13.0.1 |
| Chrome | auto-detected |
| Node | v26.13.1 |
| Runs per page | 1 (median) |
| Throttling | simulated mobile (412×823, 4x CPU) |
| Mode | strict (budget **and** every audit must pass) |

## Scores

| Page | Perf | A11y | Best practices | SEO | LCP | CLS | TBT | Weight | Requests | Failed audits |
|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|
| `/` | 97 | 100 | 100 | 100 | 2422 ms | 0.000 | 0 ms | 241 kB | 12 | — |
| `/services` | 97 | 100 | 100 | 100 | 2434 ms | 0.000 | 0 ms | 244 kB | 11 | — |
| `/service/structured-project-financing` | 97 | 100 | 100 | 100 | 2416 ms | 0.000 | 0 ms | 445 kB | 14 | — |
| `/blog` | 98 | 100 | 100 | 100 | 2274 ms | 0.000 | 0 ms | 216 kB | 11 | — |
| `/blog/tag/manajemen-risiko` | 98 | 100 | 100 | 100 | 2121 ms | 0.000 | 0 ms | 215 kB | 11 | — |
| `/case-studies` | 95 | 100 | 100 | 100 | 2888 ms | 0.000 | 0 ms | 348 kB | 14 | — |
| `/case-studies/case-study-1` | 97 | 100 | 100 | 100 | 2415 ms | 0.000 | 0 ms | 417 kB | 14 | — |
| `/team` | 98 | 100 | 100 | 100 | 2293 ms | 0.000 | 5 ms | 216 kB | 11 | — |
| `/about` | 99 | 100 | 100 | 100 | 1989 ms | 0.000 | 0 ms | 205 kB | 10 | — |
| `/contact` | 99 | 100 | 100 | 100 | 2118 ms | 0.000 | 0 ms | 205 kB | 10 | — |
| `/blog/membaca-siklus-suku-bunga-pembiayaan` | 98 | 100 | 100 | 100 | 2122 ms | 0.000 | 0 ms | 216 kB | 11 | — |
| `/privacy` | 98 | 100 | 100 | 100 | 2122 ms | 0.000 | 0 ms | 215 kB | 11 | — |
| `/terms` | 98 | 100 | 100 | 100 | 2118 ms | 0.000 | 0 ms | 215 kB | 11 | — |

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
