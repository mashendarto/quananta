# Prompt 04c — Detail Layanan v2 (ronde 2, delta)

Ronde 2 adalah **revisi di tempat**, bukan generate ulang. Ronde 1 gagal karena
Stitch menulis ulang teks yang tidak diminta; membangun ulang halaman dari nol akan
mengulang kegagalan yang sama. Karena itu prompt ini berbentuk daftar perubahan
dengan teks pengganti yang eksplisit, bukan deskripsi halaman.

Tiga hal yang diubah adalah copy (catatan 2, 3, 4, 6, 7, 8 di `score-a.md`), satu
adalah bug layout (catatan 1), satu adalah skala breakpoint (catatan 5), dan satu
adalah keputusan tipografis baru yang disetujui pengguna.

## Deviasi tipografis yang disetujui (tercatat, bukan diam-diam)

Badan tulisan yang asli hanya 4 paragraf + 1 H2 + 3 butir. Dengan prosa 19 px di
kolom 697 px, section `rich-content` akan terasa kosong di kanan sementara rail
berhenti di 45% tinggi. Dua perubahan, keduanya presentasional — tidak menambah
section, block, atau kata:

1. **Kolom prosa mengisi 8 kolom grid penuh** (773 px di 1440), bukan berhenti 76 px
   lebih pendek seperti sekarang. Konsekuensinya baris mendarat di **68 karakter** —
   tepat di batas maksimum yang sudah disepakati, bukan melewatinya.
2. **Paragraf pertama badan menjadi standfirst:** 22 px / 1,6, warna `ink-soft`,
   urna 32 px di bawahnya. Hanya berlaku bila blok pertama badan adalah paragraf;
   kalau CMS mengirim heading atau daftar lebih dulu, tidak ada yang diperbesar.

Ini tidak menuntut perubahan skema CMS: keduanya bisa dikerjakan dengan selektor
`p:first-child` di CSS. Tidak ada drop cap, tidak ada pull quote.

---

## Sebelum paste

1. Buka **screen yang sama** dari ronde 1 (`Quananta — Detail Layanan (Desktop) v1`).
   Jangan menduplikat, jangan membuat screen baru — kita menilai delta di layar yang
   sama.
2. Paste blok di bawah apa adanya. Jangan menambahkan kalimat seperti "make it more
   attractive" atau "improve the typography" — setiap kata di luar blok ini adalah
   undangan untuk mengarang.
3. Jalankan di 1440. Setelah selesai, cek 390 lewat panel responsif Stitch.

---

## Ronde 2 — delta

```text
This is a revision of the approved service detail page that is already on screen.
Do not redesign it, do not regenerate the page, and do not rebuild any section from
scratch. Apply exactly the changes listed below, in place. Change nothing else: same
sections, same order, same header and footer, same colours, same fonts, same spacing
except where a change says otherwise.

Do not rewrite any text that is not named here. Do not add headings, paragraphs,
bullets, labels, numbers, captions or sections. If you find a place that needs text I
have not provided, leave the existing text untouched and stop.

CHANGE 1 — MOBILE GRID (layout bug)
At widths of 768px and below, the grid inside data-section="rich-content" must become
a single column: grid-template-columns: 1fr, with both the sticky rail and the prose
spanning the full width (grid-column: 1 / -1). Today the 12-column grid keeps its
48px gutters at every width, which forces a 528px minimum and makes the page scroll
horizontally on phones. After the change the page must not scroll horizontally at
390px or 360px, and the rail must stack above the prose.

CHANGE 2 — HERO INTRO
Replace the intro paragraph of the hero with exactly this text and nothing more:
"Kombinasi utang, ekuitas, dan modal mezzanine untuk proyek berskala kompleks."
Keep it 20px, line-height 1.55, colour footer-text, and cap its measure at 58ch.

CHANGE 3 — BACK LINKS
Both back links — the one in the hero and the one at the bottom of the sticky rail —
must read exactly "← Kembali ke layanan". Same size, same colour, same target
/services. Do not change any other link.

CHANGE 4 — RAIL SHARE
Remove the copy-to-clipboard control entirely, including its inline script and its
label "Salin tautan". In its place, on the same row, 24px to the right of "LinkedIn",
put a plain text link labelled exactly "X", pointing to
https://x.com/intent/post?url=https%3A%2F%2Fquananta.com%2Fservices%2Fstructured-project-financing
with target="_blank" and rel="noopener noreferrer". Same 15px/500 weight, same 1px
underline offset 4px, same 44px hit height. Accessible names: "Bagikan di LinkedIn"
and "Bagikan di X". No button element, no icon, no clipboard behaviour.

CHANGE 5 — RAIL CTA LABEL
The button in the sticky rail currently reads "Hubungi Kami". It must read exactly
"Konsultasi Gratis". Keep 48px height, full rail width, ink background, ivory text,
2px radius, link to /contact.

CHANGE 6 — SERVICE BODY (replace the whole column)
Delete every block inside the prose column — all eight paragraphs, both headings
"Ruang Lingkup & Alokasi Risiko" and "Tahapan Pendampingan Mandat", the three
numbered sub-headings, and the four bullets — and replace the column with exactly
these blocks, in this order, with nothing added before, between or after:

  [p] Setiap struktur pembiayaan dimulai dari pemetaan kebutuhan modal, arus kas
      proyek, dan profil risiko para pihak. Dari situ kami menyusun komposisi
      utang, ekuitas, dan mezzanine yang sesuai dengan tenor dan jadwal
      konstruksi.
  [p] Struktur yang baik bertahan pada skenario yang buruk. Karena itu setiap
      asumsi diuji terhadap perubahan harga, keterlambatan konstruksi, dan
      pergeseran suku bunga sebelum dokumen dibawa ke kreditur.
  [h2] Cakupan
  [p] Penataan komposisi modal, penjaminan, dan pendampingan hingga financial
      close, termasuk penyusunan informasi proyek yang dibutuhkan kreditur.
  [ul] "Pemetaan dan uji kelayakan struktur" / "Penataan komposisi modal dan
      jaminan" / "Pendampingan hingga financial close"

That is the entire body: three paragraphs, one H2, one paragraph, one list of three
items. No closing paragraph, no link at the end, no horizontal rule, no intro
sentence, no numbering. Do not paraphrase, shorten, lengthen or "improve" any of it.

CHANGE 7 — CASE CARDS
Keep the three cards, their images, their titles, their order and their slugs
exactly as they are. Replace only their text:
- the metadata line of all three cards becomes exactly "Klien: PT Nusantara Manufaktur"
- the summary of all three cards becomes exactly "Ringkasan hasil dan konteks proyek,
  maksimal dua baris."
- the call to action of all three cards becomes exactly "Lihat detail" with the same
  → arrow and the same underline treatment.
Do not invent client names, figures, sectors or outcomes anywhere on the page.

CHANGE 8 — CTA BAND
The band headline must read exactly "Siap struktur pembiayaan proyek Anda?" and its
button must read exactly "Konsultasi Gratis". Keep the band centred, 88px top and
bottom padding, gold button, 48px tall.

TYPOGRAPHIC DECISION — approved, apply deliberately
A. The prose column must fill its eight grid columns. At 1440 the prose currently
   ends 76px before the right edge of the container. Make it end flush with the
   container's right edge (columns 5 to 12, 773px at 1440). Line length then lands
   at 68 characters, which is the agreed maximum: do not exceed it, do not centre
   the text, keep it left-aligned.
B. The first paragraph of the service body is a standfirst: 22px, line-height 1.6,
   colour #1A2542, 32px of space below it. The rest of the body stays 19px,
   line-height 1.75, colour #0F172A. The standfirst applies only when the first
   block of the body is a paragraph; if it is a heading or a list, nothing is
   enlarged. There is no rule, no drop cap, no quotation mark added.

BREAKPOINT SCALE
- H1: 36px below 768px (it is 40px today), 40px from 768 to 1023, 48px at 1024,
  56px at 1025 and above.
- Body H2 inside the prose: 24px at 768px and below.
- CTA band headline: 30px at 768px and below (it is 32px today).
- At 1024 the rail keeps 4 of the 12 columns (it is about 3 today).

RULES
- Every string in this list is exact: no synonyms, no added punctuation, no
  different capitalisation.
- Do not add images, icons, badges, metrics, logos, dates, authors, testimonials or
  new sections.
- No gradient, no shadow, no radius above 2px on buttons.
- Every link and button stays at least 44px tall and keeps its focus-visible outline.
- Verify before finishing: no horizontal scrolling at 390px and at 360px.
```

---

## Setelah generate

Kirim ke saya:

1. File HTML hasil ekspor.
2. Screenshot penuh 1440 (bukan hanya viewport pertama).
3. Screenshot penuh 390.
4. Catatan bila Stitch menolak atau menambah sesuatu.

Saya ukur ulang dengan `measure.mjs` + `measure-2.mjs` di
`design/stitch/detail-service/v1/`, lalu menulis `score-b.md`. Yang diperiksa
kembali secara eksplisit: `scrollWidth` di 390/360, karakter per baris (target
68, tidak lebih), lebar kolom prosa (773 px), ukuran standfirst, kelima label copy,
dan jumlah blok badan (harus tepat 3 paragraf + 1 H2 + 1 paragraf + 3 butir).

## Checklist cepat sebelum kirim

- [ ] `scrollWidth` = lebar layar di 390 dan 360; rail menumpuk di atas prosa.
- [ ] Intro hero persis "Kombinasi utang, ekuitas, dan modal mezzanine untuk proyek
      berskala kompleks.", maksimal 58ch.
- [ ] Dua tautan kembali "← Kembali ke layanan".
- [ ] Rail: "LinkedIn" + "X" (tanpa tombol salin), CTA "Konsultasi Gratis".
- [ ] Badan: 3 paragraf → H2 "Cakupan" → 1 paragraf → 3 butir. Tidak ada H3,
      tidak ada paragraf penutup, tidak ada tautan di akhir.
- [ ] Kartu: "Klien: PT Nusantara Manufaktur", ringkasan placeholder, "Lihat detail".
- [ ] CTA band: "Siap struktur pembiayaan proyek Anda?" + "Konsultasi Gratis".
- [ ] Prosa berakhir rata dengan tepi kanan container; 68 karakter per baris.
- [ ] Paragraf pertama 22px/1.6 warna `#1A2542`.
- [ ] H1 36px di 390; H2 CTA band 30px di 390; rail 4 kolom di 1024.