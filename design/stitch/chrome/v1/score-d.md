# Score — Chrome v1 (D: desktop 1440, dropdown "Layanan" terbuka)

Tanggal: 9 Desember 2026
Sumber: HTML hasil Stitch (paste) + screenshot 1440
Artefak bersih: `./dropdown.html`

## Skor

| Dimensi | Bobot | Nilai | Kontribusi | Catatan |
|---|---|---|---|---|
| Struktur | 20% | 5 | 1,00 | 7 item tepat; trigger aktif; state hover ditampilkan; tidak ada item karangan baru |
| Daya tarik | 25% | 4 | 1,00 | Panel tenang dan presisi; tidak ada yang berlebihan |
| Hierarki | 15% | 4 | 0,60 | Lead 600 terbaca; panel 320 px mudah dipindai |
| Brand | 15% | 5 | 0,75 | Latar ivory, garis emas kiri saat hover, shadow tipis — persis kontrak |
| Responsif | 10% | 3 | 0,30 | Defect <1024 dari A ikut terbawa (tidak diuji di D, tidak diperbaiki) |
| Aksesibilitas | 10% | 4 | 0,40 | `aria-expanded` + chevron berputar; `aria-haspopup` masih salah |
| Porting | 5% | 4 | 0,20 | CSS token bersih; artefak `min-height: 1024px` dan class demo `--hovered` |
| **Total** | 100% | | **4,25 / 5** | |

Gate: struktur 5/5 ✓ · a11y ≥3 ✓ · total ≥3,8 ✓

Copy fidelity: **0 perubahan baru.** Dua deviasi lama masih ada (bukan dari D):
item ketiga di dropdown "Tentang", dan `aria-label="Pilihan bahasa"`.

## Keputusan

**APPROVE.** Chrome v1 lengkap dan dibekukan. Semua koreksi dipindahkan ke
`PORTING-NOTES.md` sebagai daftar wajib saat membangun Blade.

## Catatan (maks. 5)

1. **[WAJIB] Kolom "Layanan" di footer masih rusak — sama seperti A.**
   Terlihat jelas: "Structured Project Financing", "Bank Relationship Management",
   "Bank Instruments & Guarantees", "International Trade Transactions" pecah dua
   baris, sehingga kolom itu ±450 px tinggi dan menyisakan lubang besar di bawah
   kolom Kontak. Ini bukan salah D (D diinstruksikan menyalin footer yang sudah
   disetujui), tetapi harus diperbaiki saat porting: `1.7fr 1.6fr 1fr 1fr 1.1fr`,
   `gap: 32px`, `line-height: 1.45; padding: 5px 0`.

2. **[WAJIB] `min-height: 1024px` pada `.page-shell` — artefak ekspor.**
   Sama seperti 884 px di B/C. Ganti `100vh` + `100dvh`. Tanpa ini, halaman
   memaksa tinggi minimum di semua rute.

3. **[SEBAIKNYA] Ada zona mati 8 px antara trigger dan panel.**
   `top: calc(100% + 8px)` memisahkan panel dari tombol. Saat perilaku hover
   dipasang (kontrak: delay 120 ms), kursor harus melewati 8 px kosong dan panel
   akan berkedip tutup-buka. Selesaikan dengan wrapper ber-`padding-top: 8px`
   (panel di dalam wrapper, jarak diganti padding) atau jeda tutup 150 ms.

4. **[SEBAIKNYA] Dropdown "Tentang" masih punya item ketiga.**
   "Studi Kasus" masih ada di markup (deviasi dari A). Kontrak: hanya Tentang Kami
   dan Tim. Hapus saat porting — jangan menunggu putaran Stitch baru.

5. **[SEBAIKNYA] Tiga hal interaktif masih hanya di JS mockup.**
   (a) Buka saat hover 120 ms selain klik/Enter/Space.
   (b) Tutup saat fokus keluar dari panel (Tab keluar).
   (c) Hanya satu dropdown terbuka pada satu waktu — sudah benar di mockup,
   pertahankan saat dipindah ke Alpine. `aria-haspopup="true"` juga harus dibuang
   dari ketiga trigger karena panel ini bukan widget `menu`.

## Yang sudah benar (kunci)

- Panel 320 px, latar ivory `#FAF8F3`, border 1 px, radius 2 px, padding 12px 0,
  shadow `0 12px 32px rgba(15,23,42,.10)` — akhirnya sesuai `03-chrome-brief.md` §2.
- Item 44 px, Figtree 14 px, padding 0 20px; hover: latar `#F3F0E8` + garis kiri
  emas 2 px.
- "Semua Layanan" weight 600 tanpa divider (kontrak tidak meminta divider).
- Trigger: weight 600 + underline emas 2 px + chevron berputar 180°.
- Panel turun 8 px di bawah hairline header, rata kiri dengan trigger.
- Tidak ada ikon, deskripsi, kolom kedua, atau gambar di dalam panel.