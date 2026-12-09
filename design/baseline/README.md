# Baseline — sebelum redesign publik

Tanggal: 9 Desember 2026
Branch: `redesign/public-site` (dibuat dari `feature/gate-2-b2b-lead-generation`)
Commit baseline: lihat `git log -1 --oneline` setelah commit `chore(perf): baseline`.
Tujuan: merekam kondisi situs **sebelum** chrome/Home baru, supaya setiap regresi
bisa dibuktikan, bukan dirasakan.

## Isi folder

| File | Isi |
|---|---|
| `screens/` | 30 tangkapan layar JPEG, full-page, 1440 & 390 + Home 1280/1024/768/360 |
| `capture-1440-390.json` | Status HTTP, tinggi halaman, overflow, H1, error konsol per halaman |
| `capture.mjs` | Script Playwright untuk mengulang baseline (dipakai lagi di Gate 3) |
| `lighthouse-before.md/.json` | Laporan Lighthouse 6 halaman, 1 run |

## Halaman yang direkam

Home, layanan, studi kasus, wawasan, tentang, tim, kontak, satu detail layanan,
satu detail studi kasus, satu detail artikel, privasi, syarat, dan Home `/en`.
Semua **200** kecuali privasi & syarat.

## Yang sudah benar sebelum redesign

- Tidak ada overflow horizontal di 30 kombinasi halaman × lebar.
- Tidak ada error konsol selain 404 privasi/syarat.
- H1 setiap halaman terbaca dan sesuai.
- Tinggi Home lama: 5.862 px di 1440; 10.682 px di 390. Home baru (Stitch)
  6.993 px di 1440 dan 10.231 px di 390 — perbedaan wajar, bukan regresi.

## Test & performa baseline

- `php artisan test`: **589 passed**, 3.293 assertion, 31,45 detik.
- `php artisan test tests/Feature/Public`: **100 passed**, 349 assertion.
- Lighthouse (`--runs=1`, server 127.0.0.1:8123):

| Halaman | Perf | A11y | LCP | CLS | TBT |
|---|---|---|---|---|---|
| `/` | 97 | 100 | 2.261 ms | 0,000 | 0 ms |
| `/services` | 98 | 100 | 2.110 ms | 0,000 | 0 ms |
| `/blog` | 97 | 100 | 2.337 ms | 0,000 | 0 ms |
| `/case-studies` | 98 | 100 | 2.184 ms | 0,000 | 0 ms |
| `/team` | 98 | 100 | 2.179 ms | 0,000 | 0 ms |
| `/about` | 98 | 100 | 2.106 ms | 0,000 | 0 ms |

Ini standar yang tidak boleh turun. Home baru memakai gambar hero besar; LCP
wajib dijaga dengan `fetchpriority="high"`, dimensi eksplisit, dan konversi
media yang tepat.

## Temuan yang harus dibereskan di Gate 1

1. **`/privacy` dan `/terms` 404.** Hanya ada satu `Page` di database (`about`).
   Chrome baru menautkan keduanya dari footer, jadi halaman placeholder
   `[ISI OLEH PENASIHAT HUKUM]` harus dibuat (seeder) sebelum chrome dianggap
   selesai. Ini bukan regresi baru — link-nya memang belum ada di footer lama.
2. **Home lama memakai gradient, pil, shadow, dan logo gambar.** Semua diganti;
   jangan menyisakan utility lama di halaman yang sudah diporting.
3. **Chrome lama 7 item nav + ikon sosial.** Chrome baru 5 item + CTA, tanpa
   ikon sosial, dengan dropdown Tim/Blog.

## Cara mengulang

```bash
# server harus hidup di 127.0.0.1:8123
node /Users/mashendarto/orca/workspaces/Quananta/seadragon/design/baseline/capture.mjs
```

Script menulis ulang `screens/` dan `capture-1440-390.json`. Untuk membandingkan
Gate 3, jalankan ke folder lain lewat env `OUT_DIR` (lihat header script).