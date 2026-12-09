# Score — Home v1 (A: desktop 1440)

Tanggal: 9 Desember 2026
Prompt: `design/prompts/home-v1.md` blok A
Breakpoint diperiksa: **1440** (render penuh 6.993 px). 768/1024 hanya diukur,
belum dinilai visual. 390 belum dijalankan (blok B belum dieksekusi). Dark mode
belum ada di ekspor mana pun.
Artefak: `./desktop.html`

## Skor

| Dimensi | Bobot | Nilai | Kontribusi | Catatan |
|---|---|---|---|---|
| Struktur | 20% | 5 | 1,00 | 7 section, urutan tepat, semua slot terisi; 0 penyimpangan copy |
| Daya tarik | 25% | 4 | 1,00 | Editorial dan tenang; hero tipografis kuat; dua blok masih bisa lebih tegas |
| Hierarki | 15% | 4 | 0,60 | Jalur baca jelas; H1 4 baris dengan baris terakhir satu kata |
| Brand | 15% | 5 | 0,75 | Token persis; emas hanya aksen; tanpa gradient/shadow/radius liar |
| Responsif | 10% | 3 | 0,30 | Tanpa overflow, tapi hero menumpuk <1280 dan gambar jadi 976×1220 |
| Aksesibilitas | 10% | 4 | 0,40 | Semantik, alt, fokus benar; sisa cacat ARIA warisan chrome |
| Porting | 5% | 4 | 0,20 | Token + `data-section` bersih; gambar hotlink ke URL ber-auth |
| **Total** | 100% | | **4,25 / 5** | |

Gate: struktur 5/5 ✓ · aksesibilitas 4 ≥3 ✓ · total 4,25 ≥3,8 ✓

**Copy fidelity: 0 penyimpangan.** Dicek string-per-string terhadap
`02-copy-deck.md`: eyebrow, H1, subheadline 26 kata, 3 metrik + label, label mitra
+ 5 nama, 6 langkah metode, 6 layanan, 3 studi kasus (klien diulang 3× sesuai data),
4 anggota tim, 3 artikel, CTA band, 12× "Pelajari Lebih Lanjut", copyright satu
titik. Tidak ada angka, klien, kutipan, tanggal, atau penulis baru.

**Struktur: 5.** Ketujuh `data-section` ada dengan urutan `hero → methodology →
services → case-studies → team → insights → cta-band`. Tidak ada section tambahan.
Hero memuat metrik dan mitra di dalamnya (bukan section terpisah) sesuai inventaris.
Tim memakai placeholder, bukan wajah AI.

## Keputusan

**APPROVE dengan catatan polish di porting.** Tidak perlu ronde Stitch kedua.
Home menjadi *style anchor*: komposisi, ritme terang/gelap, dan bahasa kartu
dipakai untuk 11 template berikutnya.

Alasan tidak perlu regenerate: semua yang kurang bisa diperbaiki deterministik di
Blade (satu `<br>`, satu media query, satu nilai kontras) dan tidak mengubah
karakter halaman. Menghabiskan ronde Stitch untuk ini akan mengurangi jatah 3 ronde
untuk halaman yang benar-benar butuh eksplorasi.

## Catatan (maks. 5)

1. **[WAJIB — bukan revisi desain] Gambar tidak portabel.** *(Sudah ditangani 9 Des:
   ketujuh aset diunduh, dinamai kanonik, dan diverifikasi di `./assets/`.)*
   Ketujuh `<img>` di ekspor memakai URL `lh3.googleusercontent.com/aida/...` yang
   butuh sesi Google; di luar Stitch URL itu 302 ke `accounts.google.com` (diuji
   dengan curl). Karena itu HTML mentah tidak boleh dipakai sebagai acuan gambar —
   pakai file di `./assets/`. Sisa risiko: **hero hanya 896 px** (lihat `assets.md`
   §Resolusi); enam gambar kartu lolos ambang ≥1200 px.

2. **[SEBAIKNYA] H1 punya baris terakhir satu kata ("Keuangan.").**
   Di 1440: `Pembiayaan Proyek` / `yang Terstruktur,` / `Tidak Hanya Produk` /
   `Keuangan.` — widow tipografis yang membuat headline terasa tidak disetel.
   Target: tetap 64 px, tapi `<br>` dikendalikan setelah "Hanya" sehingga baris
   terakhir "Produk Keuangan." (2 kata). Perbaikan saat porting, bukan generate ulang.
   Opsi lain bila ingin lebih pendek: display 56 px + 3 baris.

3. **[SEBAIKNYA] Hero menumpuk di 1024 dan gambarnya membesar tidak wajar.**
   Terukur: pada 1024 hero jadi satu kolom, gambar 976×1220; pada 768 gambar
   720×900. Kontrak menaruh 1024–1279 sebagai desktop (nav penuh, grid 3 kolom),
   jadi seharusnya masih 7/5. Target: pertahankan split 7/5 sampai 768, stack hanya
   <768, dan batasi tinggi gambar mobile (~70vh) tanpa mengubah rasio 4:5.

4. **[SEBAIKNYA] Monogram tim terbaca sebagai kotak kosong.**
   Inisial `#CFCBBD` di atas `#F3F0E8` ≈ 1,3:1. Kontrak meminta blok tipografis,
   bukan kotak abu kosong. Target mockup: `#A8A18C` (≈2,6:1) atau tinta 30%.
   Di produksi frame ini diganti foto asli, jadi ini polish rendah prioritas.

5. **[SEBAIKNYA] Cacat warisan chrome ikut terbawa — jangan diperbaiki dengan generate ulang.**
   Terlihat di layar ini: 4 tautan footer wrap dua baris (tinggi 62 px, terukur),
   item ketiga "Studi Kasus" di dropdown Tentang, `aria-haspopup="true"` di tiga
   trigger, label "Pilihan bahasa". Semua sudah ada di
   `../chrome/v1/PORTING-NOTES.md`; daftar itu yang dipakai, bukan layar ini.

## Yang sudah benar (kunci)

- Ritme permukaan persis kontrak: navy → putih → ivory → putih → ivory → putih →
  navy, tanpa hairline pemisah antar-section dan tanpa nada ketiga.
- Hero: eyebrow emas, H1 ivory dengan satu kata bold, subheadline 26 kata, dua CTA
  (emas + outline ivory), metrik berhairline vertikal, strip mitra sebagai teks —
  tanpa logo bank palsu.
- Metode: 6 baris bernomor dengan hairline, bukan kartu; kolom kiri 4/12.
- Layanan: grid 2×3 dengan satu hairline vertikal dan hairline horizontal; ikon
  outline 20 px, bukan kotak berwarna; tanpa gambar.
- Studi kasus: 1 unggulan 7/5 + 2 kartu 6/6; gambar 3:2; label klien emas di atas
  judul; tanpa border/shadow.
- Tim: 4 frame 1:1, monogram, komentar `PLACEHOLDER: real team photo required`,
  tanpa ikon sosial.
- Wawasan: 3 kartu 16:9 tanpa tanggal/kategori.
- CTA band: terpusat, satu tombol emas, tanpa form.
- Semua `href` path nyata; satu-satunya `#` adalah skip link `#main`.
- Angka metrik memakai `tabular-nums`; tidak ada counter animasi.