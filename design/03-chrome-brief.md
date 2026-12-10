# 03 — Chrome Brief: Header, Navigasi, Footer

Chrome dibuat **sekali**, disetujui, lalu **dibekukan**. Di semua prompt halaman,
chrome ditempel sebagai referensi dengan instruksi: *identik, jangan didesain ulang*.

Target rasa: korporasi besar yang tenang. Tidak ada gradient, glassmorphism, atau
shadow tebal. Kekuatan datang dari tipografi, hairline, dan ruang kosong.

---

## 1. Prinsip

1. Header bukan bagian dari hero. Ia selalu terlihat, selalu terbaca, dan tidak
   berefek dramatis saat scroll.
2. Navigasi lebih penting daripada dekorasi. Tidak ada ikon pencarian palsu,
   tidak ada badge, tidak ada pengumuman berjalan.
3. Footer adalah peta situs, bukan tempat promosi. Tanpa newsletter, tanpa
   banner, tanpa kolom keempat yang kosong.
4. Semua tautan harus punya tujuan nyata. `href="#"` dilarang.

---

## 2. Header — desktop (≥1024 px)

### Dimensi
| Properti | Nilai |
|---|---|
| Tinggi | `88px` |
| Latar | `#FAF8F3` (terang) / `#0B1120` (gelap) |
| Border bawah | `1px solid #E4E1D8` / `#24324D` |
| Shadow | tidak ada |
| Posisi | `sticky; top: 0; z-index: 50` |
| Padding horizontal | `48px` (≥1280), `32px` (1024–1279) |
| Container | `max-width: 1280px`, center |

Perilaku scroll: header tetap opaque, hairline tetap. Tidak ada perubahan tinggi,
tidak ada shadow muncul, tidak ada hide-on-scroll.

### Grid internal (12 kolom)
- **Logo**: 2.5 kolom, tinggi lockup `36px`, lebar otomatis (≈144 px).
- **Nav**: mulai setelah jarak `48px`, item berjarak `32px`.
- **Utility**: rata kanan — language switcher, hairline vertikal `24px`,
  tombol CTA. Total ≤ 3 kolom.

Jangan memakai `justify-between` dengan tiga kelompok yang semuanya fleksibel;
logo dan utility harus punya lebar intrinsik agar nav tidak melompat.

### Item navigasi
Urutan final:

```
Beranda · Layanan ▾ · Studi Kasus · Wawasan ▾ · Tentang ▾ · [Hubungi Kami]
```

- Font Figtree `15px`, weight 500, warna `#0F172A` / `#F1F5F9`.
- Padding vertikal untuk target ≥44 px; jarak antar item 32 px.
- Hover: underline 1 px emas, `text-underline-offset: 6px`; transisi 150 ms.
- Aktif (`aria-current="page"`): underline 2 px emas + weight 600.
- Fokus: outline 2 px, offset 4 px.
- Tanpa ikon chevron besar; chevron 12 px, opacity 0.6, berputar 180° saat terbuka.

### Dropdown
- Panel: latar `#FAF8F3` (gelap: `#111C33`), border 1 px, radius 2 px,
  padding `12px 0`, lebar `min(320px, 90vw)`, shadow `0 12px 32px rgba(15,23,42,.10)`.
- Item: tinggi 44 px, padding `0 20px`, font 14 px. Hover: latar `#F3F0E8`
  (gelap: `#16233D`) + garis kiri 2 px emas.
- Item pertama selalu "Semua Layanan" / "Semua Wawasan" dengan weight 600.
- Isi:
  - **Layanan** → Semua Layanan + 6 judul layanan.
  - **Wawasan** → Semua Wawasan, Blog, RSS.
  - **Tentang** → Tentang Kami, Tim.
- Perilaku: buka saat hover (delay 120 ms) **dan** saat klik/Enter/Space.
  `aria-expanded`, `aria-controls`, `aria-haspopup="true"`.
  ESC menutup dan mengembalikan fokus ke pemicu; klik di luar menutup;
  Tab keluar menutup. Hanya satu dropdown terbuka pada satu waktu.
- Tidak ada mega-menu, tidak ada gambar di dropdown.

### Language switcher
- Format teks: `ID / EN`, 13 px, weight 500, dipisah garis miring 1 px.
- Bahasa aktif: weight 600 + underline emas 2 px + `aria-current="true"`.
- Target sentuh 44×44 px (padding, bukan ukuran font).
- `hreflang` + `lang` pada tiap tautan; label aksesibel memuat teks terlihat.
- Tidak memakai bendera.

### Tombol CTA header
- Label: **Hubungi Kami**.
- Varian primary: isi `#0F172A`, teks `#FAF8F3`, tinggi 44 px, padding `0 24px`,
  radius 2 px. Hover: `#1A2542`.
- Di dark mode: isi `#FAF8F3`, teks `#0B1120` (kontras terjaga).
- Bukan tombol emas — emas dipakai untuk aksen, bukan blok besar di setiap halaman.

---

## 3. Header — tablet & mobile (<1024 px)

| Breakpoint | Tinggi | Logo | Menu |
|---|---|---|---|
| 768–1023 | 72 px | lockup 32 px | hamburger |
| <768 | 64 px | lockup 30 px | hamburger |

- Logo kiri, menu button kanan, language switcher tetap terlihat di samping tombol
  (≥480 px). Di bawah 480 px language switcher pindah ke dalam menu.
- Tombol menu: 44×44 px, ikon 2 px, `aria-label="Menu utama"`,
  `aria-controls="mobile-navigation"`, `aria-expanded`.

### Menu mobile (overlay penuh)
- Panel: `position: fixed; inset: 0`, latar `#FAF8F3` (gelap: `#0B1120`), z-index 60.
- Bar atas 64 px: wordmark + tombol tutup 44×44.
- Item utama: Merriweather, `24px` (≥480: `28px`), weight 400, padding `20px 0`,
  dipisah hairline. Nomor kecil 01–05 di kiri boleh dipakai.
- Grup (Layanan, Wawasan, Tentang): tombol accordion dengan chevron, `aria-expanded`;
  sub-item Figtree 16 px, padding `12px 0 12px 20px`, border kiri 1 px.
- Blok bawah: email, telepon, language switcher, lalu tombol CTA selebar panel.
- Perilaku: scroll body terkunci, ESC menutup, focus trap, fokus kembali ke tombol
  menu. Animasi 150 ms fade + 4 px translate; reduced motion = instan.
- Tidak ada dropdown mengambang di dalam menu mobile.

---

## 4. Footer

Latar selalu gelap: `#0F172A` (dark mode `#0B1120`). Teks `#E8E6DF`, sekunder `#A3B0C2`.

### Struktur desktop (≥1024)
```
[garis emas 40px]
[Logo light]                         Layanan        Perusahaan      Wawasan        Kontak
[Tagline 2 baris]                    Semua Layanan  Tentang Kami    Semua Wawasan  Email
[Alamat singkat]                     6 layanan      Tim             Blog           Telepon
                                      …             Studi Kasus     RSS            Alamat
                                                                                   Hubungi Kami
────────────────────────────────────────────────────────────────────────────────────────────
© 2026 Quananta. Hak cipta dilindungi undang-undang.     Privasi · Ketentuan · ID/EN · LinkedIn · Instagram
```

- Grid 12 kolom: brand 4 kolom, tautan 8 kolom (4 kolom masing-masing 2).
- Padding vertikal `80px` atas, `32px` bawah.
- Judul kolom: Figtree 12 px, uppercase, tracking 0.14em, `#A3B0C2`, margin bawah 20 px.
- Item tautan: Figtree 14 px, line-height 2.2, `#E8E6DF`; hover emas + underline.
- Kolom **Layanan**: item pertama "Semua Layanan" (bukan "Layanan" lagi — duplikasi
  judul kolom yang sekarang harus hilang), lalu 6 layanan dari DB.
- Kolom **Perusahaan**: Tentang Kami, Tim, Studi Kasus.
- Kolom **Wawasan**: Semua Wawasan, Blog, RSS.
- Kolom **Kontak**: email (mailto), telepon (tel), alamat, tautan "Hubungi Kami".
- Tidak ada newsletter, tidak ada kolom sosial terpisah, tidak ada badge.

### Bar legal
- Hairline 1 px di atas, padding 24 px, font 13 px.
- Kiri: `© 2026 Quananta. Hak cipta dilindungi undang-undang.` — satu titik, tanpa
  duplikasi.
- Kanan: `Kebijakan Privasi` · `Syarat & Ketentuan` · language switcher · ikon sosial
  20 px (LinkedIn, Instagram) — **hanya bila URL asli tersedia**.
- `href="#"` pada sosial **dilarang**; kalau belum ada akun, hapus ikonnya.

### Mobile footer
- Satu kolom, grup tautan sebagai accordion? **Tidak.** Cukup tumpuk berurutan dengan
  judul kolom sebagai pemisah — lebih tenang dan lebih mudah dipindai.
- Language switcher pindah ke bar legal, di bawah copyright.

---

## 5. Spesifikasi logo

### 5.0 Hasil pemeriksaan file yang ada (8 Des 2026)

| File | Temuan |
|---|---|
| `logo-primary.svg` | 1 path hasil trace, `viewBox="0 0 1842 894"` tetapi art hanya `1265×820` → **31% kanvas kosong di kanan**. Warna `#031734`, bukan token `#0F172A`. Lockup bertumpuk (globe di atas wordmark). Pada tinggi 64 px, wordmark hanya ±13 px. |
| `logo-white.svg` | **Rusak.** 28 path, 3 huruf hilang (`a`, `a`, `n`) sehingga terbaca "Qu…nt"; globe lebih besar dan menabrak baseline; frame bergeser. Kanvas `1536×1024`, art `1265×939` — proporsi berbeda dari primary, jadi bukan varian yang bisa dipakai langsung. |
| `logo-gold.svg` | Recolor byte-level dari `logo-white.svg`; **semua kerusakan sama**. |

Bukti render: `design/assets/` berisi kandidat crop + perbandingan di header.
Mencoba memperbaiki white/gold tidak masuk akal — hurufnya memang tidak ada di file.

### 5.1 Rekomendasi

Header korporasi memakai **lockup horizontal** (mark kiri, wordmark kanan), bukan
lockup bertumpuk. Dengan tinggi 32–36 px, wordmark tetap terbaca.

| Opsi | Isi | Biaya | Kapan dipakai |
|---|---|---|---|
| A (disarankan) | Lockup horizontal baru, rasio ±4:1, mark setinggi cap-height wordmark ×1.4 | desain baru | produksi |
| B | Header memakai wordmark teks (Merriweather 700, tracking 0.08em) + mark terpisah untuk favicon | tanpa aset baru | sementara, hasilnya sudah layak |
| C | Crop `viewBox` primary + recolor | 5 menit | hanya menghilangkan kanvas kosong; **tidak** memperbaiki keterbacaan |

Kandidat C sudah dibuat di `design/assets/logo-primary-cropped.svg` dan
`design/assets/logo-light-candidate.svg` sebagai bukti. Pada 64 px hasilnya nyaris
identik — crop hanya menambah ±6% tinggi art. Jadi C bukan solusi.

Keputusan default untuk prompt chrome: **opsi B** (placeholder tipografis) sampai
lockup horizontal siap. Jangan memakai `logo-white.svg` / `logo-gold.svg`.

### Deliverable
| File | Isi | Pemakaian |
|---|---|---|
| `logo-primary.svg` | mark + wordmark, `#0F172A` | header terang, dokumen |
| `logo-light.svg` | mark + wordmark, `#FAF8F3` | footer, header dark mode |
| `logo-mark.svg` | mark saja | favicon, avatar, mobile sempit |
| `favicon.svg` + `favicon-32.png` | mark | tab browser |
| `apple-touch-icon.png` (180×180) | mark di latar ivory | iOS |
| `og-default.png` (1200×630) | mark + wordmark + tagline | social share |

### Aturan
- Rasio lockup baru: **≈4:1** (bukan 2:1), agar wordmark terbaca pada tinggi 30–36 px.
- Tinggi tampil: header 36 px (desktop) / 30 px (mobile); footer 32 px.
- Clear space minimal = setengah tinggi huruf kapital mark, di semua sisi.
- Lebar digital minimum lockup: 96 px. Mark-only minimum: 24 px.
- Hanya dua warna resmi (navy dan ivory). Tanpa gradient, shadow, outline, atau
  perubahan warna di dalam mark.
- Jangan meregangkan, memutar, atau menempatkan logo di atas foto tanpa scrim.
- Di dark mode header dan footer: **wajib** `logo-light.svg`.

Selama file belum ada, Stitch boleh memakai placeholder tipografis "QUANANTA"
dengan Merriweather 700 + tracking 0.08em, dan kita ganti saat porting.

---

## 6. State chrome

| State | Perilaku |
|---|---|
| Default | hairline, tanpa shadow |
| Scroll | tidak berubah (sticky, opaque) |
| Halaman aktif | underline emas 2 px + weight 600 |
| Dropdown terbuka | chevron berputar, panel 1 px border, item pertama bold |
| Dropdown keyboard | fokus pindah ke item pertama, ESC menutup |
| Menu mobile terbuka | overlay penuh, scroll lock, focus trap |
| Fokus keyboard | outline 2 px, offset 4 px, terlihat di terang & gelap |
| Dark mode | latar `#0B1120`, hairline `#24324D`, logo light |
| Reduced motion | tanpa translate, hanya opacity instan |

---

## 7. Kontrak output untuk Stitch (chrome)

1. Dua file terpisah: `header.html` dan `footer.html`, plus `mobile-menu.html`
   (state terbuka) dan `header-states.html` (dropdown terbuka, dark mode).
2. Markup identik di semua halaman; beri `data-section="site-header"` dan
   `data-section="site-footer"`.
3. Semua tautan memakai path nyata: `/`, `/services`, `/case-studies`, `/blog`,
   `/team`, `/about`, `/contact`, `/privacy`, `/terms`.
4. Tanpa framework JS. Interaksi demo boleh vanilla.
5. Harus benar pada 390, 768, dan 1440 px, terang dan gelap.
6. Language switcher memakai `hreflang` + `lang`; tidak memakai bendera.
7. Tombol CTA header labelnya persis "Hubungi Kami".

---

## 8. Checklist approval chrome

- [ ] Tinggi header 88/72/64 px dan hairline konsisten.
- [ ] Logo terbaca pada 30 px; versi light tersedia dan diuji di navy.
- [ ] Nav 5 item + CTA; Tim dan Blog hanya di dropdown.
- [ ] Dropdown bisa hover, klik, Enter, ESC, Tab keluar.
- [ ] Halaman aktif terlihat tanpa mengandalkan warna saja.
- [ ] Language switcher target 44 px dan `aria-current` benar.
- [ ] Menu mobile overlay penuh: scroll lock, focus trap, ESC, tombol tutup 44 px.
- [ ] Footer 4 kolom, tanpa duplikasi label "Layanan".
- [ ] Copyright satu titik; tanpa `href="#"`.
- [ ] Privacy & Terms ada di bar legal.
- [ ] Dark mode: logo light, hairline, kontras teks ≥4.5:1.
- [ ] Tidak ada shadow, gradient, atau glassmorphism.
- [ ] Tidak ada horizontal scroll di 390.
- [ ] Semua fokus terlihat.

---

## 9. Dependensi yang harus beres sebelum chrome di-porting

1. **URL sosial asli** (LinkedIn, Instagram). Tanpa itu, ikon dihapus.
2. **Halaman `/privacy` dan `/terms`** minimal sudah ada (boleh placeholder),
   agar tautan footer tidak mati.
3. **Judul 6 layanan** dari DB untuk dropdown — untuk mockup pakai 6 contoh sekarang.
4. **Logo**: `logo-white.svg` dan `logo-gold.svg` tidak bisa dipakai (huruf hilang).
   Untuk sekarang pakai placeholder tipografis (opsi B); lockup horizontal final
   dibutuhkan sebelum porting, bukan sebelum prompt.
5. **Keputusan label CTA**: "Hubungi Kami" (disarankan) atau "Kontak".