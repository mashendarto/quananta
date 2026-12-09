# Score — Listing Layanan v2 (A2: desktop 1440)

**Status: disetujui 9 Desember 2026** — nilai visual pengguna 4,5; A2 dibekukan
dan di-porting ke Blade. Bukti porting + pengukuran render nyata ada di
`design/qa/services-listing-v1/README.md`.

Tanggal: 9 Desember 2026
Prompt: `design/prompts/listing-services-v2.md` blok A2
Breakpoint diperiksa: **1440** (render penuh 3.057 px). 1024/768/390 diukur.
B (mobile 390) belum dijalankan.
Artefak: `./desktop.html`, `./render-1440.jpg`, `./render-1024.jpg`,
`./render-768.jpg`, `./render-390.jpg`, `./report.json`, `./render.mjs`.

Catatan: foto di ekspor adalah hotlink `lh3.googleusercontent.com` yang tidak
bisa diambil tanpa sesi Stitch (`curl` mengembalikan halaman HTML, bukan gambar).
Render lokal karena itu menampilkan band kosong setinggi 395 px; komposisi dinilai
dari screenshot pengguna, bukan dari render ini.

## Skor

| Dimensi | Bobot | Nilai | Kontribusi | Catatan |
|---|---|---|---|---|
| Struktur | 20% | 5 | 1,00 | 5 section, urutan tepat, semua state; 0 penyimpangan copy |
| Daya tarik | 25% | 4,5 | 1,13 | Masthead asimetris + indeks + foto: karakter tercapai |
| Hierarki | 15% | 4,5 | 0,68 | Judul 30px kuat; tautan aksi 15px terlalu lemah relatif |
| Brand | 15% | 4,5 | 0,68 | Token persis; foto perlu grading hangat saat aset dibuat |
| Responsif | 10% | 3 | 0,30 | 1440/1024 bersih; hero 768 rusak (subjudul 4 baris di atas H1) |
| Aksesibilitas | 10% | 4,5 | 0,45 | `aria-current` pindah ke tautan dropdown; `ol`/`h2`/`alt=""`/fokus |
| Porting | 5% | 4,5 | 0,23 | Token + section bersih; foto wajib self-host; chrome digambar ulang |
| **Total** | 100% | | **4,45 / 5** | |

Gate: struktur 5/5 ✓ · aksesibilitas 4,5 ≥3 ✓ · total 4,45 ≥3,8 ✓

**Copy fidelity: 0 penyimpangan.** H1, subjudul, placeholder, `Cari`, `Hapus
pencarian`, `Hasil untuk ":term"`, `Belum ada konten.`, 6 judul + 6 deskripsi
persis; urutan CMS utuh; 6 tautan detail mengarah ke slug yang benar.

## Yang membaik dari v1

- Masthead asimetris: H1 7 kolom, subjudul kolom 9–12, keduanya berakhir tepat di
  baseline yang sama (`delta 0 px`).
- Indeks 6 baris 6/6: judul serif 30px, deskripsi 501px (46ch), tinggi baris 211px,
  hairline penuh, nomor 01–06 tabular.
- Band foto 1184×395 = **3,00** rasio, 64px di atas, 72px di bawah; `alt=""`,
  `width`/`height` dikunci, `loading="lazy"`.
- Search: `Cari →` sebagai text link (tanpa blok emas), input 480×48, form GET nyata.
- `aria-current="page"` sudah di tautan **Semua Layanan**, bukan di trigger; trigger
  tetap `<button aria-expanded aria-haspopup>`.
- Penutup: garis emas 48×2 px ada di akhir indeks.

## 5 catatan

1. **Hero 768 rusak.** Subjudul turun ke 219px lebar → 4 baris, dan karena
   `align-items: end` ia mulai 56px **di atas** H1 (sub top 225 vs H1 top 281).
   Port: di bawah 1024 hero menumpuk (H1 lalu subjudul, 16px gap), bukan
   side-by-side. Bukan pertanyaan desain, hanya breakpoint.
2. **Skala H1.** Ekspor 56px di semua lebar ≥768. Port memakai skala Home yang
   sudah dikunci: 56 (≥1025), 48 (1024), 40 (768–1023), 36 (<768).
3. **Tautan aksi terlalu ringan.** `Pelajari lebih lanjut` 15px/1px underline
   kalah dari judul 30px. Port: 16px, underline 1px offset 4px, warna ink, panah
   tetap; hover emas + geser 2px. Tidak perlu ronde baru.
4. **Garis emas penutup terasa lepas.** Jaraknya 80px dari tautan terakhir karena
   `margin-top 48` di atas padding-bottom baris 32. Port: 24px (jadi 56px dari
   tautan) dan padding-bottom section 96px.
5. **Foto.** Ekspor memakai tower sudut ke atas, cool-grey. Saat porting aset
   dibuat sendiri (brief sama) lalu di-grade hangat-netral agar menyatu dengan
   ivory/emas; band tetap dekoratif. Perlu persetujuan visual sebelum commit.

Catatan chrome: ekspor menggambar ulang footer (`2fr repeat(4,1fr)` gap 40) dan
memakai padding 24px di ≤1024. Port memakai partial chrome yang sudah beku
(`1.7fr 1.6fr 1fr 1fr 1.1fr`, gap 32; padding sesuai header Home), jadi tidak ada
yang perlu diperbaiki di layar.

## Keputusan yang dibekukan jika disetujui

- Masthead asimetris 7/5, padding 88/64, hairline `#24324D` di dasar.
- Search strip ivory 36/36: input 480×48 + `Cari →` text link 15–16px gold-text.
- Band foto dekoratif 3:1 (16:9 <768), container width, radius 0, tanpa teks.
- Indeks editorial: 6 baris, hairline atas, nomor gold 13px, judul 30px,
  deskripsi 17px max 46ch, tautan di kanan bawah, grid 6/6 (stack <768).
- Penutup garis emas 48×2, tanpa CTA band, tanpa breadcrumb.

## Jalur yang disarankan

Skor 4,45 berasal dari cacat tablet yang **wajib** diperbaiki di porting apa pun.
Ronde Stitch ketiga untuk 768 tidak menambah informasi desain. Jalur efisien:
bekukan A2, port dengan 4 aturan di atas, lalu nilai render nyata di 390/768/1024
(termasuk foto asli) sebelum commit — di titik itu target ≥4,5 bisa dibuktikan
dengan angka, bukan perkiraan.