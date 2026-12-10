# Redesign Quananta — Dokumen Kerja Stitch → Blade

Status: **Gate 0 (baseline), Gate 1 (token + chrome), dan Gate 2 (Home + CMS)
selesai di branch `redesign/public-site`.** Home A+B beku (4,25 / 4,35) dan
sudah tayang di Blade. Listing Layanan v2 (A2) disetujui 4,45 dan sudah
di-porting; buktinya di `qa/services-listing-v1/README.md`. Semua family
halaman publik (Home, Layanan, Studi Kasus, Tim, Blog, Tentang, Kontak, Legal)
sudah di-porting, dan CMS kini mengedit tiap tipe konten per bahasa (tab ID/EN).

Direktori ini adalah sumber acuan tunggal untuk redesign situs publik Quananta
dengan Google Stitch sebagai mesin desain. Stitch **mengikuti** struktur dan copy
kita; ia hanya bebas pada visual.

## Urutan dokumen

| File | Isi | Dipakai untuk |
|---|---|---|
| `00-inventory.md` | Inventaris section tiap template family, slot dinamis, state, slot gambar | Menyusun prompt per halaman |
| `01-design-contract.md` | Token, tipografi, grid, komponen, a11y, state, kontrak output HTML & porting | Ditulis ulang ke dalam setiap prompt |
| `02-copy-deck.md` | Teks kanonik per halaman + usulan versi display | Ditempel ke prompt; jadi basis diff saat review |
| `03-chrome-brief.md` | Anatomi header/footer/nav/language switcher + spesifikasi logo | Prompt chrome global (dibuat sekali, lalu freeze) |
| `04-evaluation-rubric.md` | Rubrik penilaian, gate keras, lembar skor | Review tiap hasil Stitch |

## Prompt

| File | Isi | Status |
|---|---|---|
| `prompts/chrome-v1.md` | Blok A (desktop 1440), B (mobile 390 tertutup), C (menu terbuka), D (dropdown desktop) | Selesai — 4/4 dijalankan |
| `prompts/home-v1.md` | Blok A (desktop 1440, 7 section), B (mobile 390) | Selesai — A 4,25 · B 4,35, beku |
| `prompts/listing-services-v1.md` | Blok A (desktop 1440), B (mobile 390; setelah A disetujui) | Superseded — v1 3,90, tidak di-porting |
| `prompts/listing-services-v2.md` | Blok A2 (desktop 1440: editorial rows + image band), B mobile | A2 disetujui 4,45; B tidak dijalankan (porting menguji 390 langsung) |

## Hasil Stitch

| Layar | Artefak | Skor | Status |
|---|---|---|---|
| Chrome A — desktop 1440 | `stitch/chrome/v1/desktop.html` | 4,25 | Approved |
| Chrome B — mobile tertutup | `stitch/chrome/v1/mobile-closed.html` | 4,40 | Approved |
| Chrome C — menu terbuka | `stitch/chrome/v1/menu-open.html` | 4,50 | Approved |
| Chrome D — dropdown | `stitch/chrome/v1/dropdown.html` | 4,25 | Approved |
| Home A — desktop 1440 | `stitch/home/v1/desktop.html` | 4,25 | **Approved** (style anchor) |
| Home B — mobile 390 | `stitch/home/v1/mobile.html` | 4,35 | **Approved** |
| Listing Layanan v1 — desktop 1440 | `stitch/listing-services/v1/desktop.html` | 3,90 | Ditolak (bukti saja) |
| Listing Layanan v2 — desktop 1440 | `stitch/listing-services/v2/desktop.html` | 4,45 | **Approved** — di-porting |

**`stitch/chrome/v1/PORTING-NOTES.md` adalah daftar wajib saat membangun
header/footer di Blade.** Untuk Home, tambahannya ada di
`stitch/home/v1/PORTING-NOTES.md`; peta gambar ada di `stitch/home/v1/assets.md`.

Aset Home: **7/7 terunduh dan terverifikasi** di `stitch/home/v1/assets/`.
Render acuan dengan gambar lokal: `render-1440.jpg` dan `render-390.jpg`
(`render-1440-no-assets.png` dipertahankan sebagai bukti pengukuran layout).

## Porting

| Gate | Isi | Status |
|---|---|---|
| 0 | Baseline: branch `redesign/public-site`, 30 screenshot, test, Lighthouse | **Selesai** — lihat `baseline/README.md` |
| 1 | Token + chrome (header/nav/dropdown/mobile menu/footer) | **Selesai** — lihat `qa/chrome-v1/README.md` |
| 2 | Home di Blade + media + responsif + dark mode | **Selesai** — `qa/home-settings-v1/README.md` |
| 3 | Review visual/a11y/perf + sign-off per halaman | **Berjalan** — semua family halaman sudah di-porting; audit akhir dan sign-off rilis menyusul |

Temuan Gate 0: `/privacy` dan `/terms` masih **404** (hanya `about` yang ada di
tabel `pages`). Gate 1 menutupnya dengan `LegalPageSeeder` (placeholder
`[ISI OLEH PENASIHAT HUKUM]`, `firstOrCreate`). Halaman itu **wajib** di-seed di
produksi sebelum rilis; lihat catatan deploy di `qa/chrome-v1/README.md`.

Hasil Gate 1: test **595 passed**, Lighthouse perf **99**, a11y **100**, LCP
1,81–1,97 s di enam halaman, tanpa audit gagal. Footer 5 kolom mulai di 1280 px
(bukan 1024) karena kolom Layanan akan wrap di 1024 — penyimpangan ini dan
alasannya dicatat di `qa/chrome-v1/README.md`.

## Urutan eksekusi yang disepakati

1. ~~Review 5 dokumen~~ (selesai, default dikunci).
2. ~~Prompt chrome global → approve → freeze~~ (selesai: A–D).
3. ~~Prompt **Home v1** → review rubrik → approve sebagai *style anchor*~~
   (selesai: A 4,25 · B 4,35; Home beku).
4. ~~Listing Layanan~~ (selesai: v1 3,90 ditolak; v2 4,45 disetujui + di-porting).
5. Prompt tiap template family berikutnya: arsip → detail → team → about → contact → page/legal.
6. HTML hasil Stitch disimpan di `design/stitch/<template>/vN/` (html + screenshot + prompt + skor).
7. Port ke Blade per halaman, di branch terpisah; chrome, route, i18n, SEO tidak diubah.
8. QA 3 breakpoint + dark mode + a11y, lalu bandingkan dengan referensi Stitch.

## Aturan tetap

- Home dulu, jangan generate semua halaman sekaligus.
- Maksimal 3 ronde per layar (struktur → karakter visual → polish); tiap ronde maks. 5 catatan.
- Jangan porting halaman yang belum approved.
- Chrome tidak didesain ulang di prompt halaman — ditempel sebagai referensi, identik.
- Warna, font, label CTA, dan isi copy tidak boleh berubah tanpa persetujuan eksplisit.

## Keputusan yang sudah dikunci (default)

Copy:

1. Hero subheadline: versi 26 kata.
2. H2 studi kasus di home: `Hasil yang Terukur`.
3. H1 `/blog`: `Wawasan`, meta `Wawasan — Quananta`.
4. Subheadline About: versi 18 kata.
5. Consent checkbox + tautan Privacy di form kontak (perlu field baru saat porting).
6. Label CTA header: `Hubungi Kami`.

Chrome:

7. Ikon sosial dihapus sampai URL asli tersedia.
8. `/privacy` dan `/terms` dibuat sebagai halaman placeholder (`[ISI OLEH PENASIHAT HUKUM]`).
9. Logo di mockup: placeholder tipografis; lockup horizontal final dibutuhkan sebelum rilis.
10. `logo-white.svg` / `logo-gold.svg` tidak dipakai — file rusak (huruf hilang).

## Yang masih terbuka

- Judul 6 layanan final dari DB untuk dropdown (mockup memakai contoh sekarang).
- Lockup logo horizontal (navy + ivory) sebelum rilis.
- URL sosial asli, bila nanti ingin diaktifkan.
- Angka metrik homepage (placeholder `config/site.metrics`) masih butuh sign-off klien.