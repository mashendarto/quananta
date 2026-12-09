# Score — Listing Layanan v1 (A: desktop 1440)

Tanggal: 9 Desember 2026
Prompt: `design/prompts/listing-services-v1.md` blok A
Breakpoint diperiksa: **1440** (render penuh 1.883 px). 1024/768/390 hanya
diukur, belum dinilai visual. Blok B (mobile 390) belum dijalankan.
Artefak: `./desktop.html`, `./render-1440.jpg`, `./render-768.jpg`,
`./report.json`, `./render.mjs`.

## Skor

| Dimensi | Bobot | Nilai | Kontribusi | Catatan |
|---|---|---|---|---|
| Struktur | 20% | 5 | 1,00 | 4 section, urutan tepat, semua slot dan state ada; 0 penyimpangan copy |
| Daya tarik | 25% | 4 | 1,00 | Tenang dan editorial; masthead kuat, grid nomor bekerja |
| Hierarki | 15% | 4 | 0,60 | Jalur baca jelas; tautan tiap baris tidak sejajar |
| Brand | 15% | 4 | 0,60 | Token persis, emas hanya aksen; H1 60px menyimpang dari skala Home |
| Responsif | 10% | 2 | 0,20 | Grid tetap 3 kolom di 768–1024; 390 overflow |
| Aksesibilitas | 10% | 3 | 0,30 | Kontras/fokus/heading benar; `aria-current` di trigger, bukan di link |
| Porting | 5% | 4 | 0,20 | `data-section` + token bersih; CSS statis, chrome digambar ulang |
| **Total** | 100% | | **3,90 / 5** | |

Gate: struktur 5/5 ✓ · aksesibilitas 3 ≥3 ✓ · total 3,90 ≥3,8 ✓

**Copy fidelity: 0 penyimpangan.** Dibandingkan string-per-string dengan
`lang/id/site.php` dan 6 baris `Service::ordered()` di DB:

- H1 + subjudul + meta copy: persis.
- Placeholder `Cari layanan...`, tombol `Cari`, `Hapus pencarian`,
  `Hasil untuk ":term"`, `Belum ada konten.`: persis.
- 6 judul, 6 deskripsi, urutan CMS (`structured-project-financing` →
  `risk-advisory`): persis, tidak diurutkan ulang.
- Tautan `Pelajari lebih lanjut` (tanpa panah pada label): sesuai copy deck;
  panah `→` adalah isyarat visual, bukan tambahan kata.

## Yang benar dan tidak perlu disentuh

- Chrome **identik** dengan Home yang beku: footer 1280px, kolom brand 341px,
  tautan layanan 171px/2 baris — diukur dan sama persis dengan
  `home/v1/desktop.html`. Tidak ada drift chrome.
- Nav aktif: Layanan semibold + underline emas 2px offset 6px; Beranda tidak.
- Ritme navy → ivory → putih → navy, tanpa hairline antar-section, tanpa CTA
  band, tanpa gambar/ikon. Sesuai brief.
- Search strip: form GET nyata (`action="/services"`, `method="get"`, `q`),
  input 420×48, gap 12px, tombol gold 92×48, label sr-only ada.
- Grid: 3 kolom ≥1025, gap 32/40, hairline atas 1px, nomor 01–06 gold-text
  12px/0.16em, tanpa kartu/shadow/ikon.
- State tersembunyi lengkap: `empty-state`, `Hapus pencarian`, baris hasil
  (`aria-live="polite"`) semuanya `hidden` pada muatan awal.
- Kontras (dihitung): gold-text/putih 5,63 · muted/putih 5,98 ·
  footer-text/navy 14,3 · navy/gold 8,06 · footer-muted/navy 8,12. Semua lulus.
- `:focus-visible` 2px gold-text offset 2px; 2px gold di hero dan footer.

## 5 catatan (semua diputuskan saat porting, bukan ronde baru)

1. **H1 60px.** Prompt v1 menulis 56px (1025–1279) / 64px (≥1280); itu
   bentrok dengan skala H1 yang sudah dikunci di Home (36/40/48/56). Nilai
   yang menang adalah skala Home: **56px ≥1025**, 48px 1024, 40px 768–1023,
   36px <768. Ekspor 60px karena itu menyimpang 4px dan diperbaiki di Blade.
2. **Grid 3 kolom di 768–1024.** Tidak ada media query untuk section halaman
   (hanya chrome). Port memakai 1 kolom <768, 2 kolom 768–1024, 3 kolom ≥1025
   sesuai prompt; 390 yang overflow tidak dinilai di ronde ini.
3. **Tautan tidak sejajar per baris.** Pada 1440 baris 2: 1.068 / 1.099 /
   1.094 px; pada 1024: 872 / 841 / 846; pada 768: 953 / 948 / 921. Penyebab:
   tinggi judul berbeda dan item tidak di-stretch. Port: item `flex flex-col`,
   `h-full`, tautan `mt-auto` — tautan rata bawah per baris.
4. **`aria-current="page"` di trigger nav.** Prompt meminta trigger tetap
   `<button>` (dengan `aria-expanded`/`aria-haspopup`) dan state aktif pindah
   ke tautan `Semua Layanan` di dropdown. Ekspor menaruhnya di tombol dan
   `Semua Layanan` tidak punya `aria-current`. Diperbaiki saat porting
   (komponen nav chrome yang sudah ada sudah benar).
5. **Enam tautan dropdown menuju `/services`.** Port wajib memetakan ke
   `localized_route('services.show', $service)` — keenam slug sudah terverifikasi
   ada di DB. Tidak perlu ronde desain.

## Keputusan yang dibekukan jika disetujui

- Masthead: navy, padding 88/72, satu hairline `#24324D` di dasar container,
  H1 + subjudul 20px `footer-text` satu baris di 1440, tanpa eyebrow/tombol.
- Search strip ivory: 40px atas-bawah, satu baris kiri, tanpa filter/sort.
- Grid putih: padding 96/120, hairline atas per item, nomor gold, judul 24px,
  deskripsi muted maks 34ch, tautan underline 4px + panah.
- Tidak ada CTA band di halaman ini; halaman ditutup footer navy.