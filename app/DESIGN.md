# Design System — Public Site

Dokumen ini merangkum implementasi visual yang berlaku di kode. Jika dokumen dan
kode berbeda, kode adalah sumber kebenaran.

## Header

- Header publik memakai latar solid `bg-white` (`dark:bg-gray-800`), bukan
  transparan atau blur.
- Tinggi baris header: `h-20` di mobile dan `lg:h-24` di desktop.
- Logo header: `h-12 lg:h-16 w-auto` dengan `max-h-12 lg:max-h-16`.
- Menu mobile memakai tinggi maksimum `calc(100dvh - 5rem)` agar sesuai header
  mobile 5rem; menu dibuka/ditutup oleh scope Alpine di partial header sendiri.

## Section dan container

- Section publik bersifat full-bleed: elemen `<section>` memenuhi lebar viewport
  dan membawa warna latar serta padding vertikal.
- Konten dibatasi oleh `<div>` di dalam section dengan
  `max-w-7xl mx-auto px-4 sm:px-6 lg:px-8`.
- Ukuran padding vertikal: `sm` = `py-10 lg:py-16`, `base` = `py-16 lg:py-24`,
  `lg` = `py-24 lg:py-32`.
- Latar section homepage berselang-seling: putih, slate, putih, slate, putih,
  lalu primary untuk CTA.

## Card

- Komponen `x-public.card` memakai `bg-white dark:bg-slate-800`, border
  `border-slate-200 dark:border-slate-700`, `rounded-xl`, dan `shadow-sm`.
- Card interaktif memakai hover lift `hover:shadow-lg` (bukan perubahan warna
  border).
- Card langkah metodologi memakai `hover:shadow-md hover:border-accent/40`.
- Card studi kasus dibungkus tautan penuh sehingga seluruh area card dapat
  diklik; card blog memakai tautan "Pelajari Lebih Lanjut" di bagian bawah.
  Keduanya tetap dapat difokuskan dan ring fokusnya terlihat.

## Tipografi

- Heading memakai font `font-heading` (Merriweather) dengan bobot `font-bold`.
- Judul section: `text-3xl sm:text-4xl font-bold`.
- H1 hero: `text-3xl sm:text-4xl lg:text-5xl xl:text-6xl font-bold`.
- Body copy memakai Figtree.

## Warna dan dark mode

- Dark mode mengikuti preferensi sistem operasi melalui
  `@custom-variant dark (@media (prefers-color-scheme: dark));`.
- Tidak ada toggle kelas `.dark`; varian `dark:*` aktif otomatis dari
  `prefers-color-scheme`.
- Palet gelap memakai keluarga `gray-*`/`slate-*`.

## Focus ring

- Outline fokus global `:focus-visible` memakai `2px solid` token
  `--color-accent-800` dengan offset `2px`.
- Tautan navigasi, header, footer, dan card memakai `ring-accent-800` di latar
  terang dan `ring-accent` di latar gelap.
- Tombol memakai `focus-visible:ring-2` dengan `ring-primary` di latar terang
  (plus offset putih) dan `ring-accent` di latar gelap.

## Ikon dan gambar

- Ikon card layanan berbeda per slug layanan, dengan ikon fallback untuk slug
  yang tidak dikenal.
- Gambar dekoratif pada card artikel/studi kasus memakai `alt=""` karena judul
  sudah tersedia sebagai heading di card yang sama.
