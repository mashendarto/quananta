# Score — Detail Layanan v1 (A2: desktop 1440)

**Status: DITOLAK tanpa skor — ronde 1 dari 3.** Dua auto-reject terpicu
(copy berubah makna; layout rusak di 390). Arah visualnya dekat, tetapi ronde ini
tidak bisa dinilai dengan angka menurut `04-evaluation-rubric.md` §4.

Tanggal: 9 Desember 2026
Prompt: `design/prompts/service-detail-v1.md` blok A2 (induk: screen v1 yang tersisa)
Artefak: `./desktop.html` (ekspor mentah), `./desktop.render.html` (salinan dengan
gambar lokal), `./report.json`, `./measure-2.json`, `./render-1440.png`,
`./render-1024.png`, `./render-768.png`, `./render-390.png`, `./crop-*.png`,
`./measure.mjs`, `./measure-2.mjs`.

Catatan render: gambar studi kasus di ekspor adalah hotlink
`lh3.googleusercontent.com` yang mengembalikan HTML (bukan gambar) saat diambil
tanpa sesi Stitch. Render lokal memakai tiga foto demo dari media library, jadi
yang dinilai adalah tata letak, bukan isi fotonya. `desktop.html` disimpan apa
adanya; `desktop.render.html` hanya menukar `src` gambar.

## Auto-reject

| # | Aturan | Bukti |
|---|---|---|
| 2 | Copy berubah makna | Headline CTA band, kedua label tombol, intro hero, dua tautan kembali, share kedua, seluruh badan tulisan, dan angka klien `Rp1,2 triliun` |
| 5 | Layout rusak di 390 / horizontal scroll | `scrollWidth 552` pada viewport 390; `.rich-content-grid` tidak pernah menjadi satu kolom |
| 8 | Menambah fitur di luar inventaris | `Salin tautan` menggantikan share ke X; butuh clipboard + tanpa umpan balik |

## Yang sudah benar (jangan diubah)

- **Chrome identik byte-per-byte** dengan ekspor v2 yang disetujui: header 4.015 B,
  footer 3.285 B, nol perbedaan. Kekhawatiran soal induk v1 ternyata tidak terbukti
  — trigger memakai `nav-trigger--active`, `aria-current` ada di tautan
  "Semua Layanan", bukan di trigger.
- Empat section tepat dan berurutan: `detail-hero` → `rich-content` →
  `related-case-studies` → `cta-band`. Tanpa band gambar, tanpa CTA di hero.
- Hero: breadcrumb 13px dengan item terakhir bukan tautan, H1 56px/60,48 dua baris,
  hairline `#24324D` menutup section.
- Body: grid 4/8 (rail 363 px, gutter 48, prosa 697 px), prosa 19px/1.75,
  `text-align: left`, **61,4 karakter per baris**, rail `position: sticky` top 120,
  dua hairline, tombol 48 px, CTA rail disembunyikan di ≤768.
- Kartu: 3 × 373 px, gutter 32, gambar rasio **1,50**, meta 12px, judul 24px,
  CTA 15px; 2 per baris di 768, 1 per baris di 390.
- CTA band: padding 88/88, H2 40 px, tombol 48 px, blok terpusat satu-satunya.
- Tanpa `text-align: justify` (kesan di screenshot sebelumnya keliru), tanpa
  gradient, tanpa bayangan, tanpa ikon.

## Penyimpangan copy (semua wajib dikembalikan)

| Lokasi | Ekspor | Kanonik (`02-copy-deck.md` §7) |
|---|---|---|
| `detail-hero` intro | "Perancangan arsitektur pendanaan proyek modal intensif — …" | "Kombinasi utang, ekuitas, dan modal mezzanine untuk proyek berskala kompleks." |
| `detail-hero` + rail | "← Semua Layanan" | "← Kembali ke layanan" |
| `rich-content` | 7 paragraf, 2 H2 ("Ruang Lingkup & Alokasi Risiko", "Tahapan Pendampingan Mandat"), 3 H3 bernomor, 4 butir | 4 paragraf, 1 H2 "Cakupan", 0 H3, 3 butir |
| Rail share | "LinkedIn" + "Salin tautan" | "LinkedIn" + "X" (`Bagikan di LinkedIn`, `Bagikan di X`) |
| Rail CTA | "Hubungi Kami" | "Konsultasi Gratis" |
| `cta-band` H2 | "Diskusikan Struktur Pembiayaan Anda" | "Siap struktur pembiayaan proyek Anda?" |
| `cta-band` tombol | "Hubungi Kami" | "Konsultasi Gratis" |
| Kartu meta | "Manufaktur · Mandat Selesai" | "Klien: PT Nusantara Manufaktur" |
| Kartu ringkasan | Dikarang, termasuk **"Rp1,2 triliun"** | "Ringkasan hasil dan konteks proyek, maksimal dua baris." |
| Kartu CTA | "Pelajari Lebih Lanjut" | "Lihat detail" |

Tidak satu pun kata badan tulisan ada di repo — `grep` atas `app/`, `database/`,
`lang/` untuk "Ruang Lingkup", "Tahapan Pendampingan", "Perancangan arsitektur"
nol hasil. Angka `Rp1,2 triliun` adalah klaim finansial tentang klien; itu bukan
placeholder yang boleh lolos ke produksi.

Diterima: slug kartu memakai slug nyata (`/case-studies/restrukturisasi-utang-korporasi`)
alih-alih `case-study-1..3` — lebih baik, dipakai apa adanya.

## 5 catatan ronde 2

1. **`rich-content` di ≤768 — overflow, blocker.** `.rich-content-grid` tetap
   `repeat(12, 1fr)` sehingga gutter 11 × 48 = 528 px menjadi lebar minimum;
   `scrollWidth 552` di 390. Tambahkan di breakpoint ≤768:
   `grid-template-columns: 1fr` (rail dan prosa `grid-column: 1 / -1`).
   Target: `scrollWidth` = lebar viewport di 390 dan 360.
2. **Copy: kembalikan empat label dan satu intro.** H2 CTA band, dua tombol
   "Konsultasi Gratis", intro hero, dan dua tautan "← Kembali ke layanan".
   Jangan ganti sinonim; salin persis dari tabel di atas.
3. **Badan tulisan: pakai placeholder persis.** Tiga paragraf → H2 "Cakupan" →
   satu paragraf → daftar tiga butir. Hapus dua H2 tambahan, tiga H3 bernomor, dan
   butir keempat. Ritme inilah yang disetujui; badan panjang diuji di CMS, bukan
   di gate desain.
4. **Rail share.** Kembalikan "X" sebagai tautan teks, hapus tombol
   "Salin tautan" (fitur baru, butuh clipboard + `aria-live`), dan set nama
   aksesibel "Bagikan di LinkedIn" / "Bagikan di X".
5. **Skala kecil di breakpoint.** H1 di <768 masih 40 px → **36 px**; H2 CTA band
   di <768 32 px → **30 px**; intro hero 743 px/3 baris → batasi **58ch** (±2 baris);
   rail di 1024 hanya 293 px (±3 kolom) → **4 kolom**.

## Proyeksi

Kalau catatan 1–5 dikerjakan, aritmetika rubrik mendarat di **±4,4**: struktur 5,
daya tarik 4,25, hierarki 4,25, brand 4,5, responsif 4, aksesibilitas 4,25,
porting 4,5. Untuk melewati 4,5 masih kurang satu hal **visual**, bukan koreksi:
dengan badan tulisan yang asli (pendek) section `rich-content` akan terasa kosong
di kolom kanan sementara rail berhenti di 45% tinggi. Saya usulkan satu intervensi
tipografis di ronde 2 (mis. paragraf pembuka sebagai standfirst), dan akan
menuliskannya sebagai deviasi eksplisit seperti CTA rail — bukan diam-diam.

## Deviasi tipografis yang disetujui untuk ronde 2

Disetujui pengguna 9 Desember 2026, ditulis lengkap di
`design/prompts/service-detail-v2.md`. Dicatat di sini agar tidak menjadi
keputusan yang muncul diam-diam saat porting:

1. **Prosa mengisi 8 kolom penuh** (773 px di 1440), bukan 697 px. Baris mendarat di
   68 karakter — tepat di batas maksimum yang sudah disepakati, tidak melewatinya.
   Alasan: tepi kanan teks yang berhenti 76 px sebelum tepi container membuat blok
   terasa melayang, dan itu terlihat jelas saat badan tulisan pendek.
2. **Paragraf pertama badan menjadi standfirst**: 22 px / 1,6, warna `#1A2542`,
   32 px di bawahnya; 20 px di ≤768. Hanya berlaku bila blok pertama adalah
   paragraf. Alasan: badan asli hanya 4 paragraf, sehingga tanpa perbedaan bobot
   kolom kanan terbaca sebagai teks kecil di halaman besar.

Keduanya presentasional dan tidak menuntut perubahan skema CMS: cukup selektor
`p:first-child` dan lebar kolom. Tidak ada drop cap, pull quote, atau block baru.

## Jalur yang disarankan

Ronde 2 fokus ke catatan 1–3 saja (satu prompt). Catatan 4–5 bisa sekalian karena
satu baris CSS masing-masing. Setelah itu kirim HTML + screenshot 1440/768/390
penuh tanpa pill Stitch; dark mode tetap dikerjakan di Blade seperti listing.