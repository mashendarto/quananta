# Chrome v1 — Bukti QA di Blade

Tanggal: 9 Desember 2026
Branch: `redesign/public-site`
Sumber aturan: `design/stitch/chrome/v1/PORTING-NOTES.md`
Server QA: `php -S 127.0.0.1:8123 -t public tools/perf/router.php`

Folder ini adalah bukti bahwa chrome yang disetujui (A–D) sudah hidup di Blade,
bukan hanya di HTML Stitch. Semua angka di bawah diambil dari render nyata,
bukan diperkirakan.

## Isi

| File | Isi |
|---|---|
| `capture.mjs` | Script Playwright yang menghasilkan seluruh tangkapan + `report.json` |
| `report.json` | Tinggi header/footer, lebar kolom, overflow, wrap, status halaman, error konsol |
| `header-{360..1440}.jpg` | Header di 6 lebar |
| `footer-{360..1440}.jpg` | Footer di 6 lebar (header di-static-kan saat capture) |
| `home-1440.jpg`, `home-390.jpg` | Konteks halaman penuh |
| `dropdown-{services,insights,about}-1440.jpg` | Tiga dropdown desktop |
| `dropdown-dark-1440.jpg` | Dropdown mode gelap |
| `menu-open-{390,768}.jpg`, `menu-accordion-{390,768}.jpg` | Dialog seluler tertutup/terbuka |
| `menu-open-dark-390.jpg` | Dialog mode gelap |
| `footer-dark-1440.jpg`, `home-dark-1440.jpg` | Footer dan header mode gelap |
| `header-en-1440.jpg` | Chrome versi Inggris |
| `privacy-1440.jpg`, `terms-1440.jpg` | Halaman legal placeholder |
| `lighthouse-after.md` | Laporan Lighthouse 6 halaman (strict) |

Untuk mengulang:

```bash
cd /Users/mashendarto/WebApp/Quananta/app
npm run build
node /Users/mashendarto/orca/workspaces/Quananta/seadragon/design/qa/chrome-v1/capture.mjs
```

## Checklist PORTING-NOTES §9

| Butir | Hasil | Bukti |
|---|---|---|
| Footer tidak wrap di 1024/1280/1440 | Lulus | `wrappedFooterLinks: []` di semua lebar; kolom 1280/1440 = 281/264/165/165/182 px |
| Tidak ada tinggi viewport hardcoded | Lulus | `page-shell`/overlay memakai `inset-0` + `100dvh` tidak diperlukan; overlay `fixed inset-0` |
| Halaman bisa di-scroll saat menu tertutup | Lulus | `body.menu-open` hanya ditambah saat dialog terbuka |
| Overlay menutup layar penuh | Lulus | `fixed inset-0`; diuji 390×844 dan 768 |
| Nav hilang <1024, tombol menu muncul, header 72/64 | Lulus | 360/390/767 = 64 px; 768/1023 = 72 px; 1024+ = 88 px; nav hanya ≥1024 |
| Dropdown Tentang hanya 2 item | Lulus | `Tentang Kami`, `Tim` (test `ChromeTest`) |
| Hover + keyboard tanpa kedip | Lulus | hover delay 120 ms; Enter membuka; Tab masuk panel; ESC menutup dan fokus kembali ke trigger; klik di luar menutup |
| Tab tidak bisa keluar dari dialog | Lulus | 25× Tab tetap di dalam `#mobile-navigation` |
| `aria-current` benar untuk Tim dan Blog | Lulus | trigger Wawasan/Tentang aktif dari `blog*`/`about`+`team`; item submenu memakai `aria-current="page"` |
| Dark mode: kontras ≥4,5:1, CTA terbalik | Lulus | link bahasa EN 8,56:1; aktif memakai `slate-100`; CTA ivory/ink 16,82:1 |
| Tidak ada horizontal scroll 360–1440 | Lulus | `overflow: false` di 6 lebar |
| Lighthouse a11y ≥95, tanpa serious/critical | Lulus | a11y **100**, 0 failed audit (strict) |

## Interaksi yang diuji manual (Playwright)

- **Desktop keyboard:** `Enter` pada trigger → `aria-expanded="true"`; `Tab` pertama masuk ke `Semua Layanan`; `Escape` menutup, fokus kembali ke trigger.
- **Desktop pointer:** hover membuka setelah 120 ms; mouse keluar menutup; klik membuka; klik di luar menutup.
- **Dialog seluler:** fokus awal di tombol “Tutup menu”; `header`, `main`, dan `footer` semuanya `inert`; body terkunci; `Escape` menutup, body terbuka, fokus kembali ke tombol “Buka menu”.
- **Akordeon:** Layanan/Wawasan/Tentang punya `aria-controls` + id stabil; submenu Layanan berisi 7 tautan (Semua Layanan + 6 layanan).
- **Bahasa:** link `ID`/`EN` mempertahankan halaman dan parameter route (`LanguageSwitcherTest`), dan berpindah ke versi EN penuh.

## Test & performa

- `php artisan test`: **595 passed**, 3.440 assertion, 0 gagal.
- Regression baru di Gate 1: `tests/Feature/Public/ChromeTest.php` (7 test) mengunci
  lima item nav, isi dropdown, dialog, footer, wordmark, dan halaman legal.
- Lighthouse strict (`npm run lighthouse -- --runs=1 --strict`):

| Halaman | Perf | A11y | Best practices | SEO | LCP | CLS | TBT |
|---|---:|---:|---:|---:|---:|---:|---:|
| `/` | 99 | 100 | 100 | 100 | 1807 ms | 0,000 | 30 ms |
| `/services` | 99 | 100 | 100 | 100 | 1810 ms | 0,000 | 0 ms |
| `/blog` | 99 | 100 | 100 | 100 | 1968 ms | 0,000 | 0 ms |
| `/case-studies` | 99 | 100 | 100 | 100 | 1879 ms | 0,000 | 0 ms |
| `/team` | 99 | 100 | 100 | 100 | 1887 ms | 0,000 | 0 ms |
| `/about` | 99 | 100 | 100 | 100 | 1887 ms | 0,000 | 0 ms |

Baseline Gate 0: perf 97–98, a11y 100, LCP 2.106–2.337 ms. Gate 1 tidak hanya
mempertahankan standar, tetapi menaikkan perf ke 99 dan LCP ke <2 detik karena
chrome baru tidak memuat gambar logo.

## Penyimpangan yang disengaja

1. **Footer 5 kolom mulai di 1280 px, bukan 1024 px.** Dengan proporsi
   `1.7fr 1.6fr 1fr 1fr 1.1fr` dan gap 32 px, kolom Layanan di 1024 px hanya
   ~212 px, sedangkan “Transaksi Perdagangan Internasional” butuh ~226 px →
   wrap. Ekspor Stitch sendiri memakai 2 kolom pada `max-width: 1024px`. Jadi
   1024–1279 memakai 2 kolom (brand selebar grid), dan checklist “tidak ada
   wrap di 1024/1280/1440” tetap terpenuhi.
2. **Header dialog seluler 64 px, lalu 72 px di ≥768 px.** Mengikuti header
   halaman supaya tidak ada lompatan 8 px saat dialog dibuka di tablet.
3. **Jumlah tautan footer:** Kolom Layanan memuat semua layanan (6) + “Semua
   Layanan”, bukan hanya 3. Ini keputusan chrome; tidak ada tautan yang wrap.
4. **`locale_url()` tidak membawa query string.** Perilaku lama dipertahankan;
   halaman dan parameter route tetap terbawa. Bila nanti filter pencarian harus
   ikut pindah bahasa, itu perubahan helper terpisah.
5. **Halaman legal dibuat lewat seeder, bukan migrasi.** Jalankan sekali di
   produksi sebelum deploy: `php artisan db:seed --class=LegalPageSeeder`.
   Seeder memakai `firstOrCreate`, jadi teks final dari penasihat hukum tidak
   akan tertimpa bila seeder dijalankan ulang.

## Catatan deploy

- Footer sekarang menautkan `/privacy` dan `/terms`; keduanya **wajib** ada di
  database produksi sebelum rilis. Tanpa seeder, keduanya 404.
- Wordmark memakai `config('site.brand_name')` = `Quananta`. Nama legal penuh
  (`Quananta Financial Consulting`) tetap dipakai di title/SEO.
- `logo-primary.svg`, `logo-white.svg`, dan `logo-gold.svg` tidak lagi
  direferensikan di chrome. Jangan dipakai sampai lockup horizontal final ada.