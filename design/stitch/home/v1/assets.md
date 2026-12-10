# Aset gambar — Home v1 A

Status: **7/7 terunduh dan terverifikasi (9 Desember 2026).**
File ada di `./assets/` dengan nama kanonik (lihat `./assets/README.md`).

Aset ini referensi desain, bukan aset produksi. Jangan menautkannya dari Blade;
saat porting unggah lewat media library (`storage/app/public/media/{id}/`).

## Peta & hasil verifikasi

| Slot | File | Piksel aktual | Rasio aktual | Target | Verdict |
|---|---|---|---|---|---|
| Hero | `hero-office-window.jpg` | 896 × 1200 | 3:4 (0,747) | 4:5 | **Lolos mockup**, marginal produksi |
| Kasus unggulan | `case-manufacturing-floor.jpg` | 1264 × 848 | 1,490 | 3:2 | Lolos |
| Kasus 2 | `case-warehouse-aisle.jpg` | 1264 × 848 | 1,490 | 3:2 | Lolos |
| Kasus 3 | `case-office-facade.jpg` | 1264 × 848 | 1,490 | 3:2 | Lolos |
| Artikel 1 | `insight-rate-cycle.jpg` | 1376 × 768 | 1,792 | 16:9 | Lolos |
| Artikel 2 | `insight-credit-review.jpg` | 1376 × 768 | 1,792 | 16:9 | Lolos |
| Artikel 3 | `insight-debt-restructuring.jpg` | 1376 × 768 | 1,792 | 16:9 | Lolos |

Nama asli unduhan (sudah diganti): `hero_jendela_kantor_jakarta.jpeg`,
`restrukturisasi_utang_korporasi_foto_manufaktur.jpeg`,
`pendanaan_ekspansi_pabrik_foto_gudang.jpeg`,
`optimasi_portofolio_kredit_fasad_kantor.jpeg`,
`membaca_siklus_suku_bunga_arsitektur_kolonade.jpeg`,
`lima_pertanyaan_kredit_investasi_ruang_rapat.jpeg`,
`restrukturisasi_utang_menara_kaca.jpeg`. Semua `.jpeg` → `.jpg`, tanpa re-encode.

## Kurasi (rubrik §7)

| Kriteria | Status | Bukti |
|---|---|---|
| Relevansi | Lolos | Konteks korporasi Indonesia; pabrik, gudang, fasad, ruang rapat, menara |
| Etika | Lolos | Tidak ada wajah; hero hanya siluet punggung |
| Konsistensi | Lolos | Grade muted navy/ivory seragam; satu-satunya warna kuat: lengan robot oranye |
| Komposisi | Lolos | Subjek terpusat; aman untuk crop 4:5 / 3:2 / 16:9 |
| Artefak | Lolos | Diperiksa 100% pada hero (figur) dan pabrik (mesin): tidak ada anatomi cacat, teks, atau logo liar |
| Resolusi | **Sebagian** | 6/7 ≥1200 px; hero 896 px |

Catatan per gambar:

1. **Hero** — siluet pria di jendela, Jakarta berkabut, cahaya samping. Kuat dan
   tenang; tidak ada wajah. Rasio asli **3:4**, bukan 4:5, jadi `object-fit: cover`
   akan memotong ±6,7% tinggi (atas/bawah). Figur di tengah → aman.
2. **Pabrik** — lantai produksi kosong, mesin dan satu lengan robot oranye. Bersih,
   tanpa teks. Oranye adalah satu-satunya aksen hangat; kalau terasa menonjol di
   samping emas, turunkan saturasi 10–15% saat konversi.
3. **Gudang** — lorong rak tinggi, kardus tanpa label terbaca. Bagus untuk
   "ekspansi/operasional".
4. **Fasad** — menara kaca dari bawah, garis vertikal rapi. Netral.
5. **Kolonade** — deret lengkung batu dengan cahaya keras; paling "klasik" dari
   ketujuh gambar. Masih masuk palet, tapi paling jauh dari tema finansial.
6. **Ruang rapat** — meja panjang, kursi kosong, tirai vertikal. Menghindari klise
   "orang rapat", sesuai brief.
7. **Dua menara** — sudut rendah, langit kelabu. Konsisten dengan hero.

## Resolusi: yang perlu diputuskan

- **6 gambar kartu lolos** ambang produksi (≥1200 px). Kartu dirender maks. 640 px
  CSS; pada 2x butuh 1280 px — 1264 px hanya kurang 1,3%, tidak terlihat.
- **Hero 896 px.** Pada komposisi sekarang gambar hanya 5 kolom (±465 px CSS),
  jadi 896 px = 1,9x — tajam. Masalah muncul bila hero dipakai full-bleed
  (kontrak: maks. 720 px render → butuh 1440 px untuk 2x, atau 2000 px per rubrik).
  Tiga opsi, urut rekomendasi:
  1. pertahankan komposisi 5 kolom (tidak perlu tindakan);
  2. minta versi 2x dari Stitch sebelum sesi ditutup, simpan sebagai
     `hero-office-window@2x.jpg`;
  3. jadwalkan foto asli untuk rilis.

  Jangan meng-upscale 896 → 2000; hasilnya lunak dan berpola.

## Catatan porting

- Ganti `src` remote dengan media library + conversion (`hero`, `case`, `insight`);
  jangan simpan path `design/` di Blade.
- Pertahankan `width`/`height` atau wrapper `aspect-ratio` agar CLS = 0.
- Hero: `fetchpriority="high"`, bukan lazy. Kartu: `loading="lazy"` +
  `decoding="async"`.
- Rasio CSS tetap sesuai kontrak (4:5, 3:2, 16:9). Jangan mengubah rasio CSS
  mengikuti rasio file — file yang menyesuaikan lewat crop.
- `alt` mengikuti `desktop.html`; jangan diganti jadi "gambar gedung".
- Untuk hero 3:4 → 4:5, set `object-position: center` (default) dan periksa crop di
  390 px agar kepala tidak terpotong.