# 04 — Rubrik Evaluasi

Tujuan: keputusan approve/reject tidak berbasis selera semata, dan setiap putaran
revisi punya alasan yang bisa ditindaklanjuti.

Dua penilai:

- **Kamu** — rasa visual dan daya tarik.
- **Saya** — kesetiaan struktur, responsif, aksesibilitas, kemudahan porting.
- **Berdua** — hierarki dan konsistensi brand.

---

## 1. Skala nilai

| Nilai | Arti |
|---|---|
| 1 | Tidak bisa dipakai; melanggar kontrak |
| 2 | Di bawah standar; perlu perbaikan besar |
| 3 | Layak dengan perbaikan terbatas |
| 4 | Kuat; hanya polish |
| 5 | Contoh yang bisa dijadikan acuan untuk halaman lain |

---

## 2. Dimensi & bobot

| # | Dimensi | Bobot | Penilai |
|---|---|---|---|
| 1 | Kelengkapan & kesetiaan struktur | 20% | saya |
| 2 | Daya tarik & karakter visual | 25% | kamu |
| 3 | Hierarki & keterbacaan | 15% | berdua |
| 4 | Konsistensi brand | 15% | berdua |
| 5 | Responsif | 10% | saya |
| 6 | Aksesibilitas | 10% | saya |
| 7 | Kemudahan porting ke Blade | 5% | saya |

Nilai akhir = Σ (nilai × bobot).

### Gate

- **Struktur wajib 5/5.** Semua section, slot, urutan, CTA, dan state ada.
- **Aksesibilitas minimal 3/5.**
- **Total minimal 3,8/5** untuk lanjut porting.
- **Copy fidelity wajib 100%** (tanpa perubahan makna).

---

## 3. Anchor penilaian

### 3.1 Kelengkapan & kesetiaan struktur (20%)

| Nilai | Kriteria |
|---|---|
| 5 | Semua `data-section` ada, urutan benar, semua slot terisi, CTA & label tepat, state non-happy-path digambar |
| 3 | Semua section ada, tetapi 1–2 slot kurang (mis. metrik, mitra, sidebar) atau satu state hilang |
| 1 | Section hilang/bertambah, urutan berubah, CTA diubah, copy ditulis ulang |

Cek cepat:
- [ ] Jumlah dan urutan section sama dengan inventaris.
- [ ] Setiap label CTA dan href sesuai copy deck.
- [ ] Item berulang memakai markup identik.
- [ ] State: empty, error, success, pagination, dialog, no-image (sesuai template).
- [ ] Tidak ada section tambahan.

### 3.2 Daya tarik & karakter visual (25%)

| Nilai | Kriteria |
|---|---|
| 5 | Terasa seperti firma profesional kelas atas: tipografi tegas, whitespace disiplin, satu ide visual yang kuat, tidak ada elemen generik |
| 4 | Menarik dan khas, tetapi satu blok masih terasa template |
| 3 | Rapi dan bersih, tetapi belum berkarakter; masih bisa ditukar dengan situs SaaS mana pun |
| 1 | Ramai, generik, atau melanggar larangan (gradient, kartu serba membulat, semua terpusat) |

Pertanyaan uji:
- Apakah halaman ini masih terasa "Quananta" tanpa logo?
- Apakah ada satu momen visual yang diingat (mis. hero tipografis, feature split studi kasus)?
- Apakah emas dipakai sebagai aksen, bukan hiasan di mana-mana?

### 3.3 Hierarki & keterbacaan (15%)

| Nilai | Kriteria |
|---|---|
| 5 | Jalur baca jelas dalam 3 detik; skala tipografi kontras; body 65–72 karakter; tidak ada blok teks panjang tanpa jeda |
| 3 | Hierarki terbaca, tetapi H2/H3 terlalu berdekatan atau body terlalu lebar |
| 1 | Semua terlihat sama penting; heading tidak informatif; teks kecil di bawah 16 px |

### 3.4 Konsistensi brand (15%)

| Nilai | Kriteria |
|---|---|
| 5 | Hanya token resmi; Merriweather/Figtree konsisten; emas sebagai aksen; dark mode setara kualitasnya |
| 3 | Token benar, tetapi ada 1–2 penyimpangan (mis. radius pil, shadow, warna teks emas di latar terang) |
| 1 | Warna/font di luar token; mode gelap rusak; logo tidak terbaca |

Cek kontras: emas `#D4A843` tidak untuk teks di latar terang; teks putih di atas
emas dilarang; emerald hanya untuk status.

### 3.5 Responsif (10%)

| Nilai | Kriteria |
|---|---|
| 5 | 390/768/1440 bersih; tidak ada overflow; stacking masuk akal; target sentuh 44 px; tipografi menyesuaikan |
| 3 | Satu breakpoint bermasalah ringan (mis. kartu 2+1 menggantung, sidebar terlalu sempit) |
| 1 | Overflow horizontal, teks terpotong, nav rusak, atau layout hanya benar di desktop |

Uji wajib: 360, 390, 768, 1024, 1440.

### 3.6 Aksesibilitas (10%)

| Nilai | Kriteria |
|---|---|
| 5 | Semantik benar, fokus terlihat, kontras AA, form berlabel, dialog/menu bisa keyboard, alt bermakna |
| 3 | Semantik dan kontras benar, tetapi ada 1–2 celah (mis. fokus hilang, tombol ikon tanpa label) |
| 1 | Heading melompat, fokus dihapus, form tanpa label, kontras gagal, menu tidak bisa keyboard |

### 3.7 Kemudahan porting (5%)

| Nilai | Kriteria |
|---|---|
| 5 | Token di `:root`, section ber-`data-*`, markup berulang identik, tanpa CSS eksotis, mudah dipetakan ke komponen |
| 3 | Bisa diporting dengan penyesuaian sedang (beberapa style sekali pakai, markup duplikat) |
| 1 | Layout bergantung pada absolute positioning / lebar fixed px, ribuan utility acak, atau JS framework |

---

## 4. Auto-reject

Langsung ditolak tanpa skor, apa pun keindahannya:

1. Section hilang, bertambah, atau urutan berubah tanpa persetujuan.
2. Copy berubah makna: headline ditulis ulang, statistik/klien/testimoni baru,
   disclaimer dihapus, label CTA diubah.
3. Masih ada lorem ipsum atau teks placeholder di luar yang diminta.
4. Warna/font di luar token, atau gradient/glassmorphism/shadow tebal sebagai
   bahasa visual utama.
5. Layout rusak di 390 px atau ada horizontal scroll.
6. Fokus keyboard dihapus atau kontras teks gagal.
7. Navigasi atau footer tidak sesuai chrome yang sudah dibekukan.
8. Menambahkan halaman/fitur yang tidak ada di inventaris.

---

## 5. Alur review

### Yang kamu kirim
- File HTML hasil Stitch.
- Screenshot 1440, 768, 390 (full page) + dark mode.
- Prompt yang dipakai.
- Catatan Stitch bila ada (mis. ia menolak bagian tertentu).

### Yang saya lakukan
1. Simpan ke `design/stitch/<template>/vN/` (html, screenshot, prompt, skor).
2. Diff copy terhadap `02-copy-deck.md` → daftar penyimpangan.
3. Cek struktur terhadap `00-inventory.md`.
4. Skor 7 dimensi + cek gate.
5. Tulis maksimal **5 catatan revisi**, masing-masing:
   - lokasi (`data-section`),
   - masalah,
   - hasil yang diinginkan,
   - prioritas (wajib / sebaiknya).
6. Putuskan: **Approve** / **Revisi** / **Tolak**.

### Batas iterasi
- Maksimal 3 ronde per layar.
- Ronde 1: struktur & hierarki.
- Ronde 2: karakter visual (tipografi, spacing, treatment).
- Ronde 3: polish (alignment, detail, state, dark mode).
- Jika setelah 3 ronde masih < 3,8 → ganti arah prompt, jangan mengulang perbaikan kecil.

### Format catatan revisi (contoh)
```
[WAJIB] hero — H1 pecah 4 baris di 1440, membuat hero terlalu tinggi.
        Target: maksimal 2 baris, ukuran display turun ke 56px.
[SEBAIKNYA] services — ikon 24px terasa dekoratif.
        Target: hapus ikon, gunakan nomor 01–06 sebagai penanda.
```

---

## 6. Lembar skor

Salin ke `design/stitch/<template>/vN/score.md`:

```markdown
# Score — <template> v<N>

Tanggal:
Prompt: <file/link>
Breakpoint diperiksa: 390 / 768 / 1440 / dark

| Dimensi | Bobot | Nilai | Kontribusi | Catatan |
|---|---|---|---|---|
| Struktur | 20% | | | |
| Daya tarik | 25% | | | |
| Hierarki | 15% | | | |
| Brand | 15% | | | |
| Responsif | 10% | | | |
| Aksesibilitas | 10% | | | |
| Porting | 5% | | | |
| **Total** | 100% | | **/5** | |

Gate: struktur 5/5? (y/n) · a11y ≥3? (y/n) · total ≥3,8? (y/n)
Copy fidelity: (0 penyimpangan / daftar)

Keputusan: APPROVE / REVISI / TOLAK
Ronde ke-: 

Catatan revisi (maks. 5):
1.
2.
3.
```

---

## 7. Kriteria "layak produksi" untuk gambar hasil generate

Dinilai per gambar, bukan per halaman.

| Kriteria | Ambang |
|---|---|
| Resolusi | hero ≥2000 px lebar; kartu ≥1200 px |
| Artefak | tidak ada anatomi cacat, tangan rusak, teks/logo liar |
| Konsistensi | color grade selaras dengan gambar lain di halaman |
| Relevansi | konteks bisnis Indonesia; bukan klise stok |
| Komposisi | ada ruang untuk crop 3:2 / 16:9 tanpa memotong subjek |
| Lisensi | jelas dan boleh dipakai komersial |
| Etika | bukan wajah AI yang dipakai sebagai tim/klien nyata |

Gagal salah satu → ganti dengan foto berlisensi atau placeholder netral.

---

## 8. QA setelah porting ke Blade

Bukan penilaian Stitch, tetapi gate rilis.

### Visual
- [ ] Screenshot 390/768/1440 + dark dibandingkan dengan referensi approved.
- [ ] Deviasi yang disengaja dicatat.
- [ ] Tidak ada layout shift yang terlihat saat load.

### Fungsional
- [ ] Semua tautan mengarah ke route yang benar (`localized_route`).
- [ ] Language switcher mempertahankan halaman aktif.
- [ ] Form kontak: validasi, error summary, sukses, honeypot, Turnstile.
- [ ] Dialog tim: buka/tutup, ESC, focus trap.
- [ ] Menu mobile: scroll lock, ESC, focus trap.
- [ ] Pagination, pencarian, filter berfungsi.
- [ ] Empty state muncul saat data kosong.

### Aksesibilitas
- [ ] Tidak ada pelanggaran axe level serious/critical.
- [ ] Lighthouse accessibility ≥ 95.
- [ ] Tab order logis; skip link berfungsi; fokus terlihat.
- [ ] Heading satu H1, tanpa lompatan.
- [ ] Kontras AA di terang dan gelap.

### Performa
- [ ] LCP mobile < 2,5 s (simulasi).
- [ ] CLS < 0,1.
- [ ] Gambar memakai conversion + `width`/`height` + lazy (kecuali LCP).
- [ ] Tidak ada dependensi frontend baru.

### Konten & SEO
- [ ] Copy identik dengan copy deck (diff = 0 perubahan makna).
- [ ] Meta title/description, canonical, JSON-LD, breadcrumb tidak berubah.
- [ ] i18n id + en lengkap untuk kunci baru.
- [ ] Tidak ada `href="#"`.

---

## 9. Ringkasan keputusan

| Kondisi | Tindakan |
|---|---|
| Total ≥4,5 dan semua gate lolos | Approve; jadikan acuan |
| Total 3,8–4,4 dan gate lolos | Approve dengan catatan polish di porting |
| Total <3,8 atau gate gagal | Revisi (maks. 3 ronde) |
| Auto-reject | Tolak; prompt diperbaiki, bukan desainnya |

Yang terakhir penting: jika hasil gagal karena **prompt kurang spesifik**, perbaiki
prompt. Jangan meminta Stitch "membuat lebih menarik" — itu tidak bisa dieksekusi.