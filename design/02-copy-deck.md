# 02 — Copy Deck

Copy adalah **milik kita**. Stitch hanya boleh mengatur tipografi (line break,
italic, kapitalisasi display) — bukan makna, kata, angka, label CTA, atau disclaimer.

Sumber kanonik: `resources/views/public/*.blade.php` dan `lang/id/site.php`.

Tanda:

- **KANONIK** — sudah ada di kode; dipakai apa adanya.
- **BARU** — kunci string baru yang dibutuhkan struktur baru; isinya diusulkan di sini.
- **⚠ USULAN** — perubahan kata pada copy yang sudah ada. **Butuh persetujuanmu**
  sebelum masuk prompt.

---

## 1. Label global

### Navigasi

| Kunci | Teks | Status |
|---|---|---|
| `nav.home` | Beranda | KANONIK |
| `nav.services` | Layanan | KANONIK |
| `nav.case-studies` | Studi Kasus | KANONIK |
| `nav.insights` | Wawasan | BARU (menggantikan `nav.blog` di header) |
| `nav.about` | Tentang | KANONIK |
| `cta.contact_us` | Hubungi Kami | KANONIK — dipakai sebagai tombol CTA header |
| `nav.all_services` | Semua Layanan | BARU |
| `nav.all_insights` | Semua Wawasan | BARU |
| `nav.team` | Tim | KANONIK (di dalam dropdown Tentang) |
| `nav.blog` | Blog | KANONIK (di dalam dropdown Wawasan) |
| `nav.rss` | RSS | KANONIK (`site.blog.rss`) |

Isi dropdown:

- **Layanan** → `Semua Layanan` + 6 judul layanan dari database.
- **Wawasan** → `Semua Wawasan`, `Blog`, `RSS`.
- **Tentang** → `Tentang Kami`, `Tim`.

Catatan: tombol CTA header memakai **"Hubungi Kami"**, bukan "Kontak", karena
fungsinya ajakan bertindak. Bila kamu lebih suka "Kontak", cukup satu baris kunci.

### CTA

| Kunci | Teks |
|---|---|
| `cta.contact_us` | Hubungi Kami |
| `cta.learn_more` | Pelajari Lebih Lanjut |
| `hero.cta_primary` | Konsultasi Proyek |
| `hero.cta_secondary` | Lihat Studi Kasus |
| `cta-band.button` | Konsultasi Gratis |
| `common.read_more` | Baca |
| `common.view_detail` | Lihat detail |
| `about.team_cta` | Lihat seluruh tim |

### Footer

| Kunci | Teks | Status |
|---|---|---|
| `footer.tagline` | Mitra konsultansi keuangan strategis untuk pertumbuhan bisnis Anda. | KANONIK |
| `footer.layanan` | Layanan | KANONIK (judul kolom) |
| `footer.perusahaan` | Perusahaan | KANONIK |
| `footer.kontak` | Kontak | KANONIK |
| `footer.wawasan` | Wawasan | BARU (judul kolom) |
| `footer.privacy` | Kebijakan Privasi | BARU |
| `footer.terms` | Syarat & Ketentuan | BARU |
| `footer.rights` | Hak cipta dilindungi undang-undang. | KANONIK |

Baris legal: `© 2026 Quananta. Hak cipta dilindungi undang-undang.` — satu titik,
tanpa duplikasi (masalah saat ini: "…undang-undang..").

### Umum & aksesibilitas

| Kunci | Teks |
|---|---|
| `common.empty` | Belum ada konten. |
| `common.client` | Klien |
| `a11y.skip_to_content` | Langsung ke konten utama |
| `a11y.main_navigation` | Navigasi utama |
| `a11y.main_navigation_mobile` | Navigasi utama (seluler) |
| `a11y.language_switcher` | Pemilih bahasa |
| `a11y.required` | wajib diisi |
| `a11y.error_summary` | Formulir belum bisa dikirim. Periksa isian berikut: |

---

## 2. Home — `/`

### Meta
- Title: `Pembiayaan Proyek Terstruktur — Quananta`
- Description: `Mitra konsultansi keuangan strategis untuk pembiayaan proyek, manajemen relasi bank, dan advisory portofolio kredit.`

### Hero
- Eyebrow: **KANONIK** `Konsultansi Pembiayaan Proyek`
- H1: **KANONIK** `Pembiayaan Proyek yang Terstruktur, Tidak Hanya Produk Keuangan.`
  - 8 kata, satu ide. Boleh dipecah 2 baris: "Pembiayaan Proyek yang Terstruktur," / "Tidak Hanya Produk Keuangan."
- Subheadline **KANONIK** (40 kata):
  `Quananta memetakan masalah finansial Anda secara menyeluruh sebelum menentukan skema pembiayaan: analisis kemampuan finansial, evaluasi portofolio kredit, penetapan instrumen dan institusi keuangan, hingga mitigasi risiko.`
- ⚠ **USULAN** versi display (26 kata) — hanya untuk desktop:
  `Quananta memetakan masalah finansial Anda menyeluruh sebelum menentukan skema pembiayaan — dari analisis kemampuan finansial hingga mitigasi risiko.`
  Alasan: 40 kata terlalu panjang untuk layout editorial dua kolom.
  Bila disetujui, versi ini menggantikan versi kanonik di semua breakpoint
  (bukan dua teks berbeda per breakpoint).
- CTA primer: `Konsultasi Proyek` → `/contact`
- CTA sekunder: `Lihat Studi Kasus` → `/case-studies`

### Metrik (dalam hero)
| Angka | Label |
|---|---|
| `Rp 2T+` | Total Pembiayaan Terstruktur |
| `15+` | Bank & Institusi Mitra |
| `92%` | Tingkat Persetujuan Pengajuan |

Angka dari `config/site.php` — **placeholder**, jangan diubah Stitch.

### Mitra (dalam hero)
- Label: `Dipercaya oleh bank mitra strategis`
- 5 nama: Bank Nusantara, Bank Cakrawala, Bank Samudra, Bank Mitra Niaga, Bank Andalan.

### Section 2 — Metode
- H2: `Metode Pembiayaan yang Terbukti`
- Sub: `Enam tahapan dari identifikasi masalah hingga struktur pembiayaan akhir.`
- 6 langkah (judul — deskripsi):
  1. Identifikasi Masalah — Memapping tantangan finansial dan kebutuhan pembiayaan proyek Anda.
  2. Analisis Kemampuan Keuangan — Menilai kesehatan finansial dan kapasitas pembayaran Anda.
  3. Evaluasi Hubungan Bank — Mempelajari portofolio kredit dan hubungan Anda dengan bank mitra.
  4. Penetapan Instrumen Keuangan — Menentukan instrumen keuangan yang tepat untuk skenario Anda.
  5. Pemilihan Institusi Keuangan — Memilih bank dan lembaga keuangan yang paling sesuai.
  6. Mitigasi Risiko & Struktur — Merancang skema dan model pembiayaan yang aman dan optimal.

### Section 3 — Layanan
- H2: `Layanan Kami`
- Sub: `Solusi keuangan komprehensif untuk pertumbuhan bisnis Anda.`
- Tautan kartu: `Pelajari Lebih Lanjut`
- 6 judul dari DB (contoh saat ini): Structured Project Financing, Bank Relationship
  Management, Credit Portfolio Advisory, Bank Instruments & Guarantees,
  International Trade Transactions, Risk Advisory.

### Section 4 — Studi Kasus
- H2 **KANONIK**: `Studi Kasus`
- ⚠ **USULAN** H2 khusus home: `Hasil yang Terukur` (kunci baru `home.case_studies.title`)
  Alasan: "Studi Kasus" sebagai judul section dan label nav sekaligus terasa datar.
  Halaman `/case-studies` tetap memakai "Studi Kasus".
- Sub: `Hasil nyata yang kami capai untuk klien.`
- Kartu: judul, `Klien: <nama>`, ringkasan (maks. 120 karakter), `Pelajari Lebih Lanjut`.

### Section 5 — Tim
- H2: `Tim Ahli Keuangan`
- Sub: `Profesional dengan pengalaman luas di industri perbankan dan keuangan.`

### Section 6 — Wawasan
- H2 **KANONIK**: `Terbaru dari Blog`
- Sub: `Wawasan tentang pembiayaan terstruktur, perbankan, dan pertumbuhan bisnis.`
- Tautan kartu: `Pelajari Lebih Lanjut`

### Section 7 — CTA band
- H2: `Siap struktur pembiayaan proyek Anda?`
- Sub: `Jadwalkan konsultasi gratis dengan tim ahli Quananta dan dapatkan skema pembiayaan yang sesuai untuk bisnis Anda.`
- Tombol: `Konsultasi Gratis` → `/contact`

---

## 3. Listing Layanan — `/services`

- Meta title: `Layanan Kami`
- Meta description: `Solusi keuangan komprehensif untuk pertumbuhan bisnis Anda.`
- H1: `Layanan Kami`
- Sub: `Solusi keuangan komprehensif untuk pertumbuhan bisnis Anda.`
- Placeholder pencarian: `Cari layanan...`
- Tombol: `Cari`
- Hapus: `Hapus pencarian`
- Hasil: `Hasil untuk ":term"`
- Kartu: judul + deskripsi singkat + `Pelajari lebih lanjut`
- Empty: `Belum ada konten.`

---

## 4. Listing Studi Kasus — `/case-studies`

- Meta title: `Studi Kasus`
- Meta description: `Hasil nyata yang kami capai untuk klien.`
- H1: `Studi Kasus`
- Sub: `Hasil nyata yang kami capai untuk klien.`
- Placeholder: `Cari studi kasus...`
- Filter label: `Filter berdasarkan layanan`
- Opsi default: `Semua layanan`
- Tombol: `Cari` / `Hapus pencarian`
- Kartu: judul, `Klien: <nama>`, ringkasan, `Lihat detail`
- Empty: `Belum ada konten.`

---

## 5. Listing Wawasan — `/blog`

- Meta title **KANONIK**: `Terbaru dari Blog`
- Meta description **KANONIK**: `Wawasan tentang pembiayaan terstruktur, perbankan, dan pertumbuhan bisnis.`
- H1 **KANONIK**: `Terbaru dari Blog`
- ⚠ **USULAN** H1 halaman: `Wawasan` (kunci baru `blog.index_title`), dengan meta title
  `Wawasan — Quananta`.
  Alasan: istilah "Blog" sudah digeser ke "Wawasan" di nav; H1 dan nav harus sejalan.
  Judul section di home tetap `Terbaru dari Blog`.
- Sub: `Wawasan tentang pembiayaan terstruktur, perbankan, dan pertumbuhan bisnis.`
- Label unggulan: `Artikel Unggulan`
- H2 daftar: `Semua Artikel`
- Sidebar: `Kategori`, `Topik`
- Kartu: tanggal + `Baca`
- Empty: `Belum ada konten.`

---

## 6. Arsip — `/blog/kategori/*`, `/blog/tag/*`

- H1: `Kategori: <nama>` / `Topik: <nama>`
- Kembali: `Kembali ke blog`
- Kartu: tanggal + `Baca`
- Blok bawah: `Kategori`, `Topik`
- Empty: `Belum ada konten.`

---

## 7. Detail Layanan — `/service/{slug}`

- Meta title/description: dari field SEO layanan (DB).
- Breadcrumb: `Beranda` / `Layanan` / `<judul>`
- Kembali: `Kembali ke layanan`
- H1: `<judul layanan>`
- Intro: `<short_description>`
- CTA: `Konsultasi Gratis`
- Share: `Bagikan`, `Bagikan di LinkedIn`, `Bagikan di X`
- H2 terkait: `Studi Kasus Terkait`
- Empty konten: `Belum ada konten.`
- CTA band: seperti §2.

---

## 8. Detail Studi Kasus — `/case-studies/{slug}`

- Meta: dari field SEO (DB).
- Breadcrumb: `Beranda` / `Studi Kasus` / `<judul>`
- Kembali: `Kembali ke studi kasus`
- H1: `<judul>`
- Ringkasan: maks. 220 karakter dari deskripsi.
- Meta: `Klien`, `Durasi`, `Nilai proyek`
- H2 hasil: `Hasil`
- H2 terkait: `Layanan Terkait`
- Empty: `Belum ada konten.`
- CTA band: seperti §2.

---

## 9. Detail Artikel — `/blog/{slug}`

- Meta: dari field SEO (DB).
- Breadcrumb: `Beranda` / `Blog` / `<judul>`
- Kembali: `Kembali ke blog`
- Meta bar: `Oleh <nama>`, `Dipublikasikan <tanggal>`
- Tag: `#<tag>`
- Share: `Bagikan`, LinkedIn, X
- H2 terkait: `Artikel Terkait`
- Tautan kartu: `Baca`
- CTA band: seperti §2.

---

## 10. Tim — `/team`

- Meta title: `Tim Ahli Keuangan`
- Meta description: `Profesional dengan pengalaman luas di industri perbankan dan keuangan.`
- H1: `Tim Ahli Keuangan`
- Sub: `Profesional dengan pengalaman luas di industri perbankan dan keuangan.`
- Kartu: nama, jabatan, `Lihat profil`, `LinkedIn`
- Dialog: nama, jabatan, bio, `LinkedIn →`, tombol `Tutup`
- Empty: `Belum ada konten.`
- CTA band: seperti §2.

---

## 11. Tentang — `/about`

- Meta title: `Tentang Quananta`
- Meta description: `Quananta adalah firma financial consulting yang berkomitmen membantu bisnis Indonesia mencapai tujuan keuangannya.`
- H1: `Tentang Quananta` (atau judul halaman CMS)
- Sub: `Quananta adalah firma financial consulting yang berkomitmen membantu bisnis Indonesia mencapai tujuan keuangannya.`
  - ⚠ **USULAN** versi display (18 kata): `Firma financial consulting yang membantu bisnis Indonesia mencapai tujuan keuangannya melalui pembiayaan yang terstruktur.`
    Alasan: satu kalimat, lebih tegas. Butuh persetujuan.
- H2: `Cerita Kami` (konten dari CMS — 3 paragraf, disetujui 10 Des 2026):
  1. `Quananta bekerja pada satu titik yang sering terlewat: jarak antara rencana pertumbuhan dan akses pembiayaan. Banyak perusahaan tahu apa yang ingin dibangun, tetapi belum tentu tahu bagaimana menyusunnya agar bank bisa membiayainya.`
  2. `Kami memetakan kemampuan finansial klien, menilai portofolio kredit, memilih instrumen dan institusi keuangan, lalu menyiapkan mitigasi risikonya. Rekomendasi kami berangkat dari angka klien, bukan dari katalog produk.`
  3. `Pendekatan itu menuntut dua hal yang jarang berjalan bersama: analisis yang ketat dan relasi yang lama dengan bank. Keduanya kami bawa ke setiap penugasan.`
  - EN:
    1. `Quananta works on a point that is often missed: the gap between a growth plan and access to financing. Many companies know what they want to build, but not necessarily how to structure it so a bank can fund it.`
    2. `We map the client's financial capacity, assess the credit portfolio, choose the instruments and financial institutions, then prepare the risk mitigation. Our recommendations start from the client's numbers, not from a product catalogue.`
    3. `That approach demands two things that rarely travel together: rigorous analysis and long-standing relationships with banks. We bring both to every engagement.`
  - Menggantikan fallback lama yang mengulang subjudul hero. Ketiga paragraf
    adalah blok `text` di CMS, jadi admin bisa menggantinya.
- H2: `Visi & Misi` — `Kami menghadirkan solusi keuangan yang terintegrasi, berkelanjutan, dan berbasis data.`
- H2: `Nilai Kami`
  - Integritas — `Kami menempatkan integritas di atas transaksi. Setiap rekomendasi dibangun untuk kepentingan terbaik klien.`
  - Excellence — `Setiap penugasan kami jalankan dengan standar analitis dan profesional yang ketat.`
- H2: `Tim Kami` — `Tim kami terdiri dari profesional dengan pengalaman puluhan tahun di bidang keuangan, investasi, dan manajemen risiko.`
- Tautan: `Lihat seluruh tim`
- H2: `Dipercaya Oleh Mitra Strategis` — `Jaringan bank dan institusi keuangan terkemuka.`
- CTA band: seperti §2.

---

## 12. Kontak — `/contact`

- Meta title: `Kontak Kami`
- Meta description: `Hubungi kami untuk konsultasi gratis atau pertanyaan lebih lanjut.`
- H1: `Kontak Kami`
- Sub: `Hubungi kami untuk konsultasi gratis atau pertanyaan lebih lanjut.`
- Field: `Nama`, `Email`, `No. Telepon (Opsional)`, `Perusahaan (Opsional)`,
  `Layanan yang Diminati`, `Pesan`
- Placeholder select: `Pilih layanan (Opsional)`
- Placeholder pesan: `Tuliskan detail kebutuhan atau pertanyaan Anda...`
- Tombol: `Kirim Pesan` / saat loading `Mengirim...`
- Info: `Informasi Kontak`, `Alamat` (`Jakarta, Indonesia`), `Email`, `Telepon`,
  `Jam Kerja` (`Senin – Jumat, 09:00 – 17:00 WIB`)
- Peta: judul `Lokasi Kami`
- Sukses: `Terima kasih! Pesan Anda telah dikirim.`
- Gagal: `Gagal mengirim pesan. Silakan coba lagi.`
- Validasi: lihat `site.contact.validation.*`.
- Error summary: `Formulir belum bisa dikirim. Periksa isian berikut:`

### Tambahan (BARU)
- ⚠ **USULAN** label consent:
  `Saya menyetujui pemrosesan data pribadi saya sesuai Kebijakan Privasi.`
  dengan tautan ke `/privacy`. Perlu persetujuan karena menyangkut UU PDP.

---

## 13. Halaman generik & legal

### Generic page `/{slug}`
- H1: judul halaman (CMS)
- Ringkasan: excerpt (CMS)
- Body: konten CMS

### Privacy — `/privacy`
- H1: `Kebijakan Privasi`
- Meta: `Terakhir diperbarui: [tanggal]`
- Intro: `[RINGKASAN 1–2 KALIMAT — DIISI OLEH PENASIHAT HUKUM]`
- Bagian (judul saja; isi placeholder):
  1. Ruang Lingkup
  2. Informasi yang Kami Kumpulkan
  3. Dasar dan Tujuan Pemrosesan
  4. Retensi Data
  5. Hak Anda sebagai Subjek Data
  6. Cookie dan Analitik
  7. Perubahan Kebijakan
  8. Hubungi Kami
- Setiap body: `[ISI OLEH PENASIHAT HUKUM]`
- Blok kontak: `Pertanyaan tentang privasi dapat dikirim ke info@quananta.com.`

### Terms — `/terms`
- H1: `Syarat & Ketentuan`
- Meta: `Terakhir diperbarui: [tanggal]`
- Intro: `[RINGKASAN 1–2 KALIMAT — DIISI OLEH PENASIHAT HUKUM]`
- Bagian:
  1. Ruang Lingkup
  2. Penggunaan Situs
  3. Hak Kekayaan Intelektual
  4. Batasan Tanggung Jawab
  5. Tautan Pihak Ketiga
  6. Hukum yang Berlaku
  7. Perubahan Ketentuan
  8. Hubungi Kami
- Setiap body: `[ISI OLEH PENASIHAT HUKUM]`

Yang **tidak** boleh dilakukan Stitch: mengisi placeholder legal, menambah
disclaimer, atau mengubah judul bagian.

---

## 14. Ringkasan usulan yang butuh persetujuanmu

| # | Lokasi | Perubahan | Alasan |
|---|---|---|---|
| 1 | Home hero subheadline | 40 → 26 kata (versi display) | terlalu panjang untuk layout editorial |
| 2 | Home section studi kasus | H2 `Hasil yang Terukur` (khusus home) | menghindari judul section = label nav |
| 3 | `/blog` H1 + meta | `Terbaru dari Blog` → `Wawasan` | konsisten dengan nav "Wawasan" |
| 4 | About subheadline | versi 18 kata | satu kalimat, lebih tegas |
| 5 | Kontak | tambah consent checkbox + tautan Privacy | kepatuhan UU PDP |
| 6 | Header CTA | label `Hubungi Kami` (bukan `Kontak`) | fungsi ajakan bertindak |

Sampai disetujui, prompt memakai versi **KANONIK**. Setelah disetujui, copy deck
ini yang menjadi acuan diff saat review hasil Stitch.