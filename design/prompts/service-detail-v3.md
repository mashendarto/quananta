# Prompt 04d — Detail Layanan v3 (ronde 3, satu string)

Ronde 2 lolos di semua hal kecuali satu paragraf: subheadline CTA band masih teks
karangan ronde 1, karena prompt ronde 2 lupa menyebutnya. Ronde 3 hanya mengganti
paragraf itu. Tidak ada perubahan desain lain — ekspor ronde 2 disimpan sebagai
pembanding dan seluruh pengukuran di `score-b.md` tetap berlaku.

## Sebelum paste

1. Buka **screen yang sama** (hasil ronde 2). Jangan duplikat.
2. Paste blok di bawah. Jangan menambahkan instruksi lain.

---

```text
This is a revision of the service detail page already on screen. Change exactly one
paragraph and nothing else. Do not redesign, do not regenerate the page, do not
adjust spacing, typography, colours or any other element.

In data-section="cta-band", replace the body paragraph — the sentence that currently
begins "Tim penasihat kami mendampingi…" — with exactly this text and nothing more:

"Jadwalkan konsultasi gratis dengan tim ahli Quananta dan dapatkan skema pembiayaan
yang sesuai untuk bisnis Anda."

Keep the paragraph at 17px, line-height 1.7, colour footer-text, max-width 56ch,
centred, with the same 20px gap below the headline and 32px above the button. Do not
paraphrase it, shorten it, add punctuation, or change capitalisation. Every other
word on the page stays exactly as it is.
```

---

## Setelah generate

Kirim HTML + screenshot penuh 1440. Saya cek satu hal: teks paragraf CTA band harus
sama persis dengan `lang/id/site.php` → `cta-band.subheadline`, dan tidak ada elemen
lain yang berubah (diff header/footer + jumlah blok badan).

Kalau bersih: skor indikatif naik ke **4,56**, layar disetujui, dan halaman diport ke
Blade. Dua hal dikerjakan saat porting, bukan di Stitch:

- H2 CTA band diberi `max-width: 820px` di ≥1025 agar tidak patah dengan "Anda?"
  sendirian.
- Standfirst 22 px/1,6 lewat `.prose > p:first-child`; di ≤768 diputuskan 20 atau
  22 px saat melihat render Blade.