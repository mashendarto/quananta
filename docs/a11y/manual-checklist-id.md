# Uji screen reader manual — Task 3.3

Checklist ini adalah bagian yang **tidak bisa** diotomasi. axe-core dan Lighthouse
sudah 0 violation, tapi keduanya tidak tahu apa yang benar-benar *diucapkan*
pembaca layar. Hanya manusia yang bisa menilai itu.

Perkiraan waktu: **35–45 menit** untuk satu pass penuh (VoiceOver atau NVDA).

---

## 1. Menyalakan situs

```bash
cd app
npm run build          # hanya kalau belum build / setelah ubah CSS-JS
npm run a11y:serve     # http://127.0.0.1:8123
```

Port lain: `npm run a11y:serve -- 9000`.

Script ini memakai build produksi dan router gzip yang sama dengan harness, dan
mengunci `APP_URL`/`ASSET_URL` ke origin yang sama — kalau tidak, CSP
`img-src 'self'` memblokir semua gambar dan uji alt text jadi tidak bermakna.

Hentikan dengan `Ctrl+C`.

> **Catatan data lokal:** isi halaman (teks) asli, tapi gambar di database lokal
> masih placeholder kecil. Untuk uji **alt text** itu cukup — yang diuji adalah
> teks yang diumumkan, bukan kualitas gambarnya. Jangan menilai "gambar terlihat
> pecah" sebagai temuan aksesibilitas.

### Halaman yang diuji

| # | Halaman | URL |
|---|---|---|
| 1 | Beranda | `/` |
| 2 | Layanan (listing) | `/services` |
| 3 | Detail layanan | `/service/structured-project-financing` |
| 4 | Studi kasus (listing) | `/case-studies` |
| 5 | Detail studi kasus | `/case-studies/case-study-1` |
| 6 | Blog (listing) | `/blog` |
| 7 | Detail artikel | `/blog/menyusun-portofolio-kredit-tahan-siklus` |
| 8 | Tim | `/team` |
| 9 | Tentang | `/about` |
| 10 | Kontak | `/contact` |
| 11 | English | `/en/about` |

Nomor 1–10 wajib. Nomor 11 hanya untuk memastikan bahasa berganti dengan benar
(`<html lang="en">`).

---

## 2. VoiceOver (macOS)

Aktifkan: `Cmd + F5`. Matikan dengan kombinasi yang sama.

**VO** di bawah ini = `Ctrl + Option` (dua tombol ditahan bersamaan).

| Perintah | Fungsi |
|---|---|
| `VO + →` / `VO + ←` | Item berikutnya / sebelumnya |
| `VO + U` | Buka Rotor |
| `←` `→` di Rotor | Pindah kategori: Headings, Landmarks, Links, Form Controls |
| `↑` `↓` di Rotor | Pindah item di dalam kategori |
| `Esc` | Tutup Rotor |
| `VO + Cmd + H` | Item berikutnya di kategori Rotor yang sedang aktif |
| `VO + Cmd + Shift + H` | Item sebelumnya |
| `VO + Space` | Aktifkan item yang disorot (klik) |
| `Tab` / `Shift + Tab` | Pindah antar kontrol form |
| `VO + F5` | Panel VoiceOver Utility (untuk mengecek speech verbosity) |

Tips: buka **VoiceOver Utility → Verbosity** dan pastikan *Speak hints* menyala,
supaya perbedaan "link" vs "heading" vs "group" terdengar.

---

## 3. NVDA (Windows) — alternatif

| Perintah | Fungsi |
|---|---|
| `Insert + Q` | Mulai / hentikan NVDA |
| `H` / `Shift + H` | Heading berikutnya / sebelumnya |
| `1`–`6` | Heading level 1–6 berikutnya |
| `D` / `Shift + D` | Landmark berikutnya |
| `K` / `Shift + K` | Link berikutnya |
| `F` / `Shift + F` | Kontrol form berikutnya |
| `Insert + F7` | Daftar elemen (headings, links, landmarks) |
| `Insert + Spasi`, lalu `H` | Mode fokus/forms |
| `Tab` / `Shift + Tab` | Pindah kontrol |

Catatan: uji di NVDA memakai Firefox atau Chrome. Jangan uji NVDA di browser
yang sama sekali tidak disebut NVDA sebagai supported.

---

## 4. Uji A — Keyboard saja (tanpa screen reader)

Lakukan sekali di **setiap** halaman 1–10. Ini menguji hal yang tidak bisa
dilihat screen reader: apakah fokus terlihat.

### A1. Skip link

1. Klik ke address bar, lalu tekan `Tab` **satu kali**.
2. Harus muncul kotak gelap **"Langsung ke konten utama"** di tengah atas.
3. Tekan `Enter`.

**Lulus bila:** kotak terlihat jelas, dan setelah `Enter` halaman melompat ke
konten utama (bukan hanya menggulir sedikit).

### A2. Urutan fokus header

Dari posisi teratas, tekan `Tab` berulang. Urutan yang diharapkan di lebar
desktop (>1024 px):

```
Langsung ke konten utama
→ logo Quananta
→ ID — Bahasa Indonesia
→ EN — English
→ [menu button hanya muncul di layar sempit]
→ Beranda → Tentang → Layanan → Tim → Studi Kasus → Blog → Kontak
```

Di lebar sempit (≤1024 px) urutannya:

```
Langsung ke konten utama → logo → ID → EN → Menu utama → CTA hero …
```

**Lulus bila:** setiap perhentian punya indikator fokus yang terlihat (ring
gelap/emas, bukan hanya perubahan warna tipis), dan urutannya mengikuti urutan
visual kiri-ke-kanan.

### A3. Penanda halaman aktif

Saat fokus berada di navigasi, item untuk halaman yang sedang dibuka harus
**tebal**. Di VoiceOver/NVDA item itu juga diumumkan sebagai *current page*.

### A4. Tidak ada keyboard trap

Tekan `Tab` terus sampai kembali ke address bar. Lalu `Shift + Tab` sampai
kembali ke awal. **Lulus bila:** tidak ada komponen yang "menahan" fokus.

### A5. Dialog profil tim (halaman `/team`)

1. `Tab` ke tombol **"Lihat profil"** pada salah satu anggota.
2. `Enter`.
3. Dialog terbuka. Tekan `Tab` beberapa kali.
4. Tekan `Esc`.

**Lulus bila:** fokus pindah *ke dalam* dialog saat dibuka, `Tab` berputar di
dalam dialog saja (tidak bocor ke halaman di belakang), `Esc` menutupnya, dan
fokus **kembali ke tombol "Lihat profil"** yang tadi ditekan.

### A6. Form kontak — validasi (halaman `/contact`)

> **Penting:** rate limit form kontak adalah **3 submit per 10 menit**
> (`throttle:3,10`). Kalau Anda mengulang uji ini lebih dari 3×, permintaan
> berikutnya akan ditolak dengan 429 dan bukan pesan validasi. Tunggu 10 menit,
> atau restart server (hitungannya di cache).

1. Biarkan semua field kosong, tekan `Enter` di tombol **"Kirim Pesan"**.
2. Perhatikan halaman setelah reload.

**Lulus bila:**

- Muncul kotak merah di atas form berisi daftar error.
- Fokus tidak hilang ke `<body>` (paling tidak, Anda tetap bisa `Tab` masuk ke
  form dengan wajar).
- Field yang salah punya garis merah / `aria-invalid`, dan saat difokuskan,
  VoiceOver/NVDA membacakan **pesan error-nya**, bukan hanya nama field.

---

## 5. Uji B — Screen reader (per keluarga halaman)

Cukup satu halaman per keluarga: **1** (beranda), **2** (listing), **3**
(detail), **8** (tim), **10** (kontak), **11** (English).

### B1. Bahasa dokumen

Saat halaman dimuat, pembaca layar harus langsung membacakan judul halaman
dengan pelafalan bahasa Indonesia yang benar. Di `/en/about` pelafalannya harus
berubah ke Inggris.

**Cara cek cepat:** `VO + U` → Landmarks, atau NVDA `Insert + F7`. Yang penting:
tidak ada kata Indonesia yang dibaca dengan aksen Inggris (atau sebaliknya).

### B2. Satu `h1`, hierarki tidak melompat

`VO + U` → **Headings** (atau NVDA `Insert + F7` → Headings). Yang diharapkan:

**Beranda (`/`)** — 1 `h1`, lalu `h2` per seksi, `h3` untuk item:

```
h1  Pembiayaan Proyek yang Terstruktur, Tidak Hanya Produk Keuangan…
h2  Metode Pembiayaan yang Terbukti
  h3  Identifikasi Masalah
  h3  Analisis Kemampuan Keuangan
  h3  Evaluasi Hubungan Bank
  h3  Penetapan Instrumen Keuangan
  h3  Pemilihan Institusi Keuangan
  h3  Mitigasi Risiko & Struktur
h2  Layanan Kami
  h3  Pembiayaan Proyek Terstruktur … (5 layanan)
h2  Studi Kasus
  h3  Restrukturisasi Utang Korporasi … (3 studi kasus)
h2  Tim Ahli Keuangan
  h3  Aulia Rahayu … (4 anggota)
h2  Terbaru dari Blog
  h3  Membaca Siklus Suku Bunga … (3 artikel)
h2  Siap struktur pembiayaan proyek Anda?
  h3  Layanan / Perusahaan / Kontak   ← footer
```

**Layanan (`/services`)** — `h1 Layanan Kami`, lima `h2` (satu per layanan),
lalu tiga `h3` footer.

**Detail layanan (`/service/…`)** — `h1` judul layanan, `h2 Studi Kasus Terkait`,
`h3` per studi kasus, `h2` CTA, lalu `h3` footer.

**Blog (`/blog`)** — `h1 Terbaru dari Blog`, `h2` judul artikel unggulan,
`h2 Semua Artikel`, `h3` per artikel, `h2 Kategori`, `h2 Topik`, lalu `h3`
footer.

**Tim (`/team`)** — `h1 Tim Ahli Keuangan`, `h2` per anggota, `h2` CTA, `h3`
footer. *(Dialog profil yang tertutup tidak ikut terbaca — itu benar.)*

**Kontak (`/contact`)** — `h1 Kontak Kami`, `h2 Informasi Kontak`, `h3` footer.

**Lulus bila:** tidak ada lompatan level (mis. `h2` langsung ke `h4`), dan
tidak ada heading ganda yang membingungkan.

### B3. Landmark

`VO + U` → **Landmarks** (NVDA `D` berulang). Yang diharapkan, berurutan:

```
banner        (header)
navigation    "Navigasi utama"
main
contentinfo   (footer)
```

Di layar sempit ada tambahan `navigation "Navigasi utama (seluler)"` saat menu
dibuka.

**Lulus bila:** keempat landmark utama ada, dan `main` bisa dicapai — pembaca
layar tidak mengumumkan "navigation" dua kali dengan nama yang sama.

### B4. Gambar dan ikon

`VO + U` → **Images** (atau NVDA `G`).

**Lulus bila:**

- Logo diumumkan sebagai **"Quananta"** (dari alt), bukan "logo-primary.svg"
  atau "gambar".
- Foto tim diumumkan dengan **nama orangnya**.
- Gambar artikel diumumkan dengan **judul artikel**.
- Ikon panah, ikon sosial di footer, dan ikon di halaman kontak **tidak
  diumumkan sama sekali** (dekoratif, `aria-hidden`). Kalau terdengar "grafik"
  tanpa nama, itu temuan.

### B5. Language switcher

`Tab` ke ID/EN, atau `VO + →` sampai ke sana.

**Lulus bila:** diumumkan **"ID — Bahasa Indonesia, current"** (atau serupa),
bukan hanya **"ID"**. Item yang aktif ditandai *current*.

### B6. Navigasi

`VO + U` → **Links**, atau `Tab` melalui navigasi.

**Lulus bila:** setiap item diumumkan sebagai link dengan nama yang benar
("Layanan", bukan "link"), dan item halaman aktif diumumkan *current page*.

### B7. Form kontak — isi dan error

1. `Tab` ke field pertama. **Lulus bila:** diumumkan **"Nama, edit text,
   required"** — kata *required* harus terdengar, bukan hanya tanda bintang.
2. Isi nama dan email dengan benar, pesan terlalu pendek, lalu submit.
3. Setelah reload, `Tab` kembali ke field yang salah.

**Lulus bila:**

- Ringkasan error di atas form diumumkan otomatis (karena `role="alert"`).
- Saat field bermasalah difokuskan, pesan error-nya ikut dibacakan.
- Field yang wajib tapi kosong diumumkan sebagai *invalid*.

### B8. Tabel dan daftar (kalau ada)

Halaman yang memakai `<ul>`/`<ol>` harus diumumkan sebagai daftar dengan jumlah
item ("list, 5 items"). Kalau diumumkan sebagai teks biasa, itu temuan.

---

## 6. Format bukti untuk approval

Isi tabel ini dan tempel ke `REVIEW_GATES.md` di bagian *Approval Record*
sebagai kondisi approval. Satu baris per uji.

| Uji | Halaman | Hasil | Catatan |
|---|---|---|---|
| A1 Skip link | semua | ☐ Lulus ☐ Gagal | |
| A2 Urutan fokus header | semua | ☐ Lulus ☐ Gagal | |
| A3 Penanda halaman aktif | semua | ☐ Lulus ☐ Gagal | |
| A4 Tanpa keyboard trap | semua | ☐ Lulus ☐ Gagal | |
| A5 Dialog tim | `/team` | ☐ Lulus ☐ Gagal | |
| A6 Validasi form | `/contact` | ☐ Lulus ☐ Gagal | |
| B1 Bahasa dokumen | 1, 11 | ☐ Lulus ☐ Gagal | |
| B2 Hierarki heading | 1, 2, 3, 6, 8, 10 | ☐ Lulus ☐ Gagal | |
| B3 Landmark | 1, 2, 3, 8, 10 | ☐ Lulus ☐ Gagal | |
| B4 Gambar & ikon | 1, 6, 8, 10 | ☐ Lulus ☐ Gagal | |
| B5 Language switcher | 1 | ☐ Lulus ☐ Gagal | |
| B6 Navigasi | 1, 2 | ☐ Lulus ☐ Gagal | |
| B7 Form: required + error | `/contact` | ☐ Lulus ☐ Gagal | |
| B8 Daftar | 1, 2 | ☐ Lulus ☐ Gagal | |

**Lingkungan uji** (isi sebelum mulai):

| | |
|---|---|
| Tanggal | |
| OS | |
| Screen reader + versi | |
| Browser + versi | |
| Penguji | |

---

## 7. Kalau ada temuan

Jangan perbaiki sendiri dulu. Catat tiga hal ini dan laporkan:

1. **Halaman + langkah** yang mereproduksi (mis. "`/team`, Tab ke 'Lihat
   profil' anggota ke-2, Enter, Esc").
2. **Yang diucapkan** vs **yang seharusnya**.
3. **Tingkat dampak**: memblokir (tidak bisa menyelesaikan tugas), menyulitkan,
   atau kosmetik.

Temuan yang bisa direproduksi akan saya jadikan test regresi lebih dulu, baru
diperbaiki — supaya tidak kembali diam-diam.

---

## 8. Batas cakupan

- **Admin panel tidak termasuk.** Checklist ini hanya situs publik.
- **Widget pihak ketiga** (Cloudflare Turnstile, iframe OpenStreetMap) hanya
  dicek apakah masih bisa dioperasikan dengan keyboard — isinya bukan milik kita.
- Lighthouse a11y 100 + axe 0 berarti *tidak ada pelanggaran yang bisa
  dideteksi mesin*. Hasil uji ini yang menentukan apakah situs benar-benar
  ramah pembaca layar.
