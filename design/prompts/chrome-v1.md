# Prompt 01 — Chrome (Global Shell) v1

Output yang diminta: **satu layar desktop 1440** yang hanya berisi header, area
konten netral, dan footer. Bukan homepage — tidak ada hero, judul, kartu, atau
gambar.

Prompt ditulis dalam bahasa Inggris (instruksi desain), tetapi **seluruh teks UI
tetap bahasa Indonesia**. Itu disengaja: instruksi lebih presisi, copy tidak
diterjemahkan.

## Sebelum paste

1. Buat project baru di Stitch; jangan pakai "auto-enhance" atau template siap pakai.
2. Jangan unggah referensi visual lain. Arah visual sudah dikunci di prompt.
3. Satu prompt = satu layar. Jalankan **A** dulu, lalu **B**, **C**, dan **D**
   (D boleh menyusul setelah A disetujui).
4. Jika Stitch menolak bagian tertentu, catat penolakannya; jangan minta ia
   "membuat lebih menarik".

---

## A — Desktop chrome specimen

```text
Design the global website chrome for Quananta, an Indonesian financial consulting
firm (structured project financing, bank relationship management, credit portfolio
advisory). Audience: CFOs, finance directors, corporate finance teams, and partner
banks. Tone: authoritative, calm, understated.

PRODUCE ONE DESKTOP SCREEN (1440px wide) THAT IS A CHROME SPECIMEN, NOT A HOMEPAGE:
1) a sticky site header,
2) one neutral content placeholder area,
3) a site footer.
Do not add a hero, headline, paragraph, card, image, statistic, testimonial, or any
other section. The middle of the page is intentionally empty.

VISUAL DIRECTION
Premium editorial corporate. Restraint over decoration. Thin rules, generous
whitespace, strong typography. Think large corporate advisory sites and business
newspapers — but do not copy any specific brand.

DESIGN TOKENS — use exactly these values, no other colors:
ink #0F172A; ink-soft #1A2542; paper #FFFFFF; ivory #FAF8F3; ivory-deep #F3F0E8;
line #E4E1D8; line-strong #CFCBBD; muted #5B6472; gold #D4A843; gold-text #7A6608;
footer-text #E8E6DF; footer-muted #A3B0C2.
Fonts: Merriweather (400, 700) for headings and wordmark; Figtree (400, 500, 600)
for UI and body. Border radius 2px. No border radius above 4px.
The ONLY shadow allowed is on a dropdown panel: 0 12px 32px rgba(15,23,42,.10).

HEADER (desktop, 88px tall)
- Sticky at top, background ivory #FAF8F3, 1px bottom border #E4E1D8, no shadow,
  no gradient, no transparency.
- Inner container max-width 1280px, centered, horizontal padding 48px.
- Left: text wordmark "Quananta" in Merriweather 700, 22px, color #0F172A,
  letter-spacing 0.06em. Text only — do NOT invent a logo symbol, icon or monogram.
- Center-left navigation, 32px gap, vertically centered. Items: Figtree 500 15px,
  color #0F172A, 44px hit height. Order:
  Beranda · Layanan (small chevron) · Studi Kasus · Wawasan (small chevron) ·
  Tentang (small chevron)
  Chevrons are 10px, 1.5px stroke, opacity .55.
- Active item "Beranda": 2px gold underline #D4A843, underline offset 6px,
  weight 600. Hover: 1px gold underline.
- Right, in this order with 20px gaps: language switcher "ID / EN" (13px Figtree;
  "ID" active with weight 600 and 2px gold underline; "EN" muted #5B6472); a 1px
  vertical hairline 24px tall in #E4E1D8; then the CTA button "Hubungi Kami"
  (navy #0F172A background, ivory #FAF8F3 text, 15px Figtree 600, height 44px,
  padding 0 24px, radius 2px).
- No search icon, no hamburger on desktop, no notification badge.

CONTENT PLACEHOLDER
- Full-width white block, 560px tall, nothing inside except a single centered label:
  "AREA KONTEN" in Figtree 600, 11px, uppercase, letter-spacing 0.16em, color #5B6472.
- No border, no illustration, no lorem ipsum.

FOOTER (dark)
- Background #0F172A, text #E8E6DF, secondary #A3B0C2. Top padding 80px,
  bottom padding 32px. Inner container max-width 1280px, padding 0 48px.
- Start the brand column with a 40px wide, 2px tall gold rule #D4A843.
- Grid: brand column ~1/3 width, then four equal link columns.
- Brand: wordmark "Quananta" in Merriweather 700, 22px, color #FAF8F3; tagline
  14px/1.7, max-width 30ch: "Mitra konsultansi keuangan strategis untuk pertumbuhan
  bisnis Anda."; below it "Jakarta, Indonesia" in 13px #A3B0C2.
- Column headings: Figtree 600, 12px, uppercase, letter-spacing 0.14em,
  color #A3B0C2, margin-bottom 20px.
- Column "Layanan": Semua Layanan (weight 600), Structured Project Financing,
  Bank Relationship Management, Credit Portfolio Advisory, Bank Instruments &
  Guarantees, International Trade Transactions, Risk Advisory.
- Column "Perusahaan": Tentang Kami, Tim, Studi Kasus.
- Column "Wawasan": Semua Wawasan, Blog, RSS.
- Column "Kontak": info@quananta.com, +62 21 1234 5678, Jakarta, Indonesia,
  Hubungi Kami.
- Links: Figtree 14px, line-height 2.2, #E8E6DF. Hover: gold #D4A843 + underline.
- Legal bar: 1px top border #24324D, 64px above it, 24px below it, 13px text.
  Left: "© 2026 Quananta. Hak cipta dilindungi undang-undang."
  Right: "Kebijakan Privasi · Syarat & Ketentuan · ID / EN".
- No newsletter box, no social icons, no app badges, no extra column, no map.

LINKS (use real paths, never "#")
Beranda /, Layanan /services, Studi Kasus /case-studies, Wawasan /blog,
Tentang /about, Tim /team, Kontak /contact, Kebijakan Privasi /privacy,
Syarat & Ketentuan /terms, RSS /blog/rss.xml.
All Indonesian copy must be written exactly as given above.

SEMANTICS & ACCESSIBILITY
- Use header, nav[aria-label="Navigasi utama"], main, footer.
- Add a skip link "Langsung ke konten utama" pointing to #main (visually hidden
  until focused).
- Beranda gets aria-current="page".
- Dropdown triggers are buttons with aria-expanded="false" and aria-haspopup="true".
- Language links use lang and hreflang attributes.
- Visible focus ring: 2px outline #7A6608 with 2px offset.

STRICTLY FORBIDDEN
Gradients, glassmorphism, blur, backdrop effects, shadows other than the dropdown,
rounded pills, cards, icons as decoration, search field, language flags, newsletter,
social icons, invented logo marks, images, extra sections, centered headings,
English UI copy, lorem ipsum, fixed pixel widths for layout.

TECHNICAL
- Self-contained HTML file with embedded CSS (Tailwind CDN is acceptable).
- Declare all colors, fonts and radius as CSS custom properties in :root.
- Merriweather and Figtree may be loaded from Google Fonts as a preview.
- No JavaScript frameworks. Minimal vanilla JS is allowed only if needed.
- Responsive CSS is welcome, but this screen is judged at 1440px.
```

---

## B — Mobile header, menu tertutup (390px)

Jalankan setelah A disetujui. Tujuannya menguji proporsi header dan footer di
layar sempit, bukan mendesain halaman.

```text
Using the approved Quananta chrome, produce the same page at 390px width with the
menu closed. Keep every color, font and rule identical.

HEADER (390px, 64px tall)
- Background #FAF8F3, 1px bottom border #E4E1D8, sticky, no shadow.
- Horizontal padding 20px.
- Left: wordmark "Quananta" in Merriweather 700, 18px, letter-spacing 0.06em,
  color #0F172A. Text only, no symbol.
- Right: menu button 44x44px, transparent background, two 2px horizontal lines
  20px wide in #0F172A, aria-label "Menu utama". No language switcher and no CTA
  in the bar at this width.

CONTENT
- White placeholder block 480px tall with the centered label "AREA KONTEN"
  (11px uppercase, letter-spacing 0.16em, #5B6472). Nothing else.

FOOTER
- Same navy footer, stacked in one column with 40px gaps between groups:
  brand + tagline, then Layanan, Perusahaan, Wawasan, Kontak.
- Column headings stay 12px uppercase with 0.14em tracking.
- Legal bar stacks: copyright line first, then "Kebijakan Privasi · Syarat &
  Ketentuan · ID / EN", left aligned, 13px, separated by 12px vertical gaps.
- No accordions, no social icons, no newsletter.

Do not change the desktop design. Do not add sections or images.
```

---

## C — Mobile menu terbuka (390px)

```text
Using the approved Quananta chrome for 390px, show the full-screen mobile menu open.
Everything behind the menu stays exactly as approved.

MENU OVERLAY
- Fixed, covers the full viewport, background #FAF8F3, no transparency.
- Top bar 64px tall: wordmark "Quananta" left (Merriweather 700, 18px), close
  button right (44x44px, two 2px diagonal lines, aria-label "Tutup menu").
- Below, primary navigation in Merriweather 400, 24px, color #0F172A. Each row is a
  full-width link with 20px vertical padding and a 1px bottom border #E4E1D8.
  Put a small gold index number at the left of each row (01–05) in Figtree 600 11px,
  color #7A6608, 24px wide.
  Rows: Beranda (active, weight 700), Layanan (chevron, expanded), Studi Kasus,
  Wawasan (chevron), Tentang (chevron).
- Under "Layanan", show an expanded group: Figtree 16px links, 12px vertical padding,
  20px left indent, 1px left border #D4A843. Items: Semua Layanan, Structured Project
  Financing, Bank Relationship Management, Credit Portfolio Advisory, Bank
  Instruments & Guarantees, International Trade Transactions, Risk Advisory.
- Bottom block pinned to the bottom of the overlay, 20px padding, separated by a
  1px top border #E4E1D8: "info@quananta.com" and "+62 21 1234 5678" in Figtree
  14px; "ID / EN" language switcher (13px, ID active with 2px gold underline);
  then a full-width button "Hubungi Kami" (navy background, ivory text, 48px tall,
  radius 2px).
- No cards, no images, no icons other than the chevrons and the close button.
- The page behind must not scroll; the overlay fills the screen.

Keep all copy exactly as provided. Do not invent menu items.
```

---

## D — Desktop dropdown terbuka (1440px)

```text
Using the approved Quananta desktop chrome, show the "Layanan" dropdown open.
Change nothing else on the page.

TRIGGER STATE
- "Layanan" label weight 600 with the same 2px gold underline used for the active
  item; its chevron rotated 180 degrees; aria-expanded="true".

DROPDOWN PANEL
- Anchored directly under the trigger, top edge 8px below the header's bottom border.
- Width 320px, background #FAF8F3, 1px border #E4E1D8, radius 2px, padding 12px 0,
  shadow 0 12px 32px rgba(15,23,42,.10).
- Items 44px tall, Figtree 14px, padding 0 20px, color #0F172A.
- Hover state on the second item: background #F3F0E8 plus a 2px gold left border.
- First item "Semua Layanan" is Figtree 600. Then in order:
  Structured Project Financing, Bank Relationship Management, Credit Portfolio
  Advisory, Bank Instruments & Guarantees, International Trade Transactions,
  Risk Advisory.
- No icons, no descriptions, no second column, no images.

Keep the content placeholder and footer exactly as approved. The panel may overlap
the content placeholder; that is expected.
```

---

## Setelah generate

Kirim ke saya:

1. File HTML hasil ekspor.
2. Screenshot penuh 1440 (A), 390 (B), menu terbuka (C), dan dropdown (D).
3. Prompt yang dipakai (cukup sebut A/B/C/D).
4. Catatan bila Stitch menolak atau mengubah sesuatu.

Saya akan menyimpannya di `design/stitch/chrome/v1/`, menilai dengan
`04-evaluation-rubric.md`, dan mengembalikan maksimal 5 catatan revisi.

## Checklist cepat sebelum kamu kirim

- [ ] Header 88px, hairline, tanpa shadow.
- [ ] Wordmark teks, bukan logo karangan.
- [ ] Nav 5 item + tombol; Tim dan Blog tidak muncul sebagai item utama.
- [ ] "Beranda" aktif dengan garis emas, bukan sekadar warna.
- [ ] Language switcher `ID / EN`, bukan bendera.
- [ ] Footer 4 kolom; tidak ada label "Layanan" yang terduplikasi.
- [ ] Copyright satu titik, tanpa `#` pada tautan.
- [ ] Privacy dan Terms ada di bar legal.
- [ ] Tidak ada sosial, newsletter, search, atau gambar.
- [ ] Area konten benar-benar kosong (tidak ada hero/heading).