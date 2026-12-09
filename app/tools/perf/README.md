# Perf budgets and per-page overrides

The defaults in `budgets.json` assume a page with no photography: 250 kB total
byte weight and a 2500 ms LCP. Six approved designs break that assumption, and
`overrides` exists so the default stays strict everywhere else.

| Page | Override | Why |
|---|---|---|
| `/service/structured-project-financing` | `total-byte-weight` 500 kB | The approved detail template requires three 3:2 case-study photos. One 800 px WebP alone is ~76 kB; the page measures ~440 kB. Every other budget (perf 97, LCP ~2350 ms, CLS 0) still passes. |
| `/case-studies/case-study-1` | `total-byte-weight` 500 kB | The approved case-study detail carries a 3:2 lead photo plus a three-up gallery. The demo record has two gallery frames and measures ~412 kB; a third frame at ~52 kB still fits. The page keeps the default perf 97 / LCP ~2420 ms — only the byte ceiling is raised, and a fourth photo still fails. The path is the demo record; update it when the demo case studies are replaced with real content. |
| `/case-studies` | `performance` 94, `largest-contentful-paint` 3000 ms, `total-byte-weight` 400 kB | The redesigned listing uses three 3:2 photos, and the first one is the LCP element. The page weighs 398 kB: three `card-frame` files at 640×427 quality 65 (~135 kB) plus the shared fonts and chrome. The harness run measures perf 95 / LCP 2885 ms; measured with devtools throttling (real network) it scores 98 with a 2263 ms LCP. Lighthouse's *simulated* throttling still inflates any image-led LCP, hence the allowance. CLS stays 0 and every audit passes. |
| `/blog` | `largest-contentful-paint` 3000 ms, `total-byte-weight` 400 kB | The approved Wawasan listing carries four photographs: one 16:9 featured image and three `card-wide` crops (640×360, quality 65, ~20 kB each). The page measures 302 kB — 91 kB of images, 121 kB of self-hosted faces, the 55 kB Alpine/axios chunk and the shared chrome — and the harness reports perf 96 / LCP 2644 ms. The LCP element is the featured *title* (Merriweather re-paints when the face lands), not the photograph, so the ceiling follows the article detail rather than the image. CLS stays 0 and every audit passes. The allowance expires when the public bundle stops shipping the admin-only Alpine plugins, or when a prose face is subset: either removes ~55 kB and the listing fits the 250 kB default. |
| `/blog/tag/manajemen-risiko` | `largest-contentful-paint` 3000 ms, `total-byte-weight` 400 kB | The approved taxonomy archive reuses the Wawasan `card-wide` crops (640×360, quality 65, ~20 kB). The demo taxonomy holds three posts and measures 272 kB — three cards, 95 kB of preloaded Merriweather and the 55 kB Alpine/axios chunk — and the harness reports perf 97 / LCP 2494 ms. The LCP element is the lead card photograph (its alt is the post title), which shares the throttled link with the preloaded faces, so the ceiling follows the listing. The byte ceiling covers the template's full page of nine posts: 272 kB plus six more cards is ~392 kB. The **category archive shares this view**, so the tag path is the representative measurement. CLS stays 0 and every audit passes. The allowance expires under the same conditions as `/blog`: when the public bundle stops shipping the admin-only Alpine plugins, or when a prose face is subset. |
| `/blog/membaca-siklus-suku-bunga-pembiayaan` | `largest-contentful-paint` 3000 ms, `total-byte-weight` 400 kB | The approved article detail carries a 16:9 cover plus three 16:9 related cards, and the cover is the LCP element. The demo record weighs 344 kB: four 800 px WebP files (~126 kB), the five self-hosted faces (~133 kB) and the shared chrome. The harness measures perf 95 / LCP 2791 ms / FCP 1666 ms, so only the LCP ceiling moves; measured with devtools throttling (real network) the page is interactive at 1.65 s with a 1148 ms LCP. Lighthouse's *simulated* throttling inflates any image-led LCP that shares bandwidth with the font payload, hence the allowance. CLS stays 0 and every audit passes. The path is the demo record; re-point it when the demo article is replaced with real content. |

Rules for keeping this honest:

- Overrides are per page and per metric. Never raise a default.
- Every override needs a written reason here and a plan to remove it. The
  `/case-studies` entry is re-based for the approved 3:2 card grid and expires
  if photos are dropped or the byte budget is re-based for media-led pages; the
  case-study detail entry expires when card photos are dropped or the byte
  budget is re-based for media-led pages; the article detail entry expires when
  the cover or the related card photos are dropped, or when the shared font
  payload shrinks enough to fit the default; the Wawasan listing and taxonomy
  archive entries expire when the public bundle stops shipping the admin-only
  Alpine plugins (~55 kB) or a prose face is subset, either of which brings them
  under 250 kB.
- Byte budgets are a ceiling on regressions, not a target: the service detail
  is at ~440 kB against a 500 kB allowance, the listing sits at 398 kB against
  400 kB, the Wawasan listing at 302 kB against 400 kB, the taxonomy archive at
  272 kB against 400 kB so a full page of nine cards (~392 kB) still fits, and
  the article detail sits at 344 kB against 400 kB so a real 1200 px+ cover and
  three related cards still fit.

The `/blog` row is no longer a known red: the Wawasan port replaced the 800 px
`card` files with `card-wide` 16:9 crops (640×360, quality 65) and gave the
listing its own budget above. The earlier 331 kB row was measured on the legacy
listing with the default ceiling; the baseline before that was taken with an
image-less database.
- The LCP allowance is not a licence for slow images. The case-study listing
  serves pre-cropped `card-frame` files (640×427, quality 65, ~45 kB) instead of
  the 3:2 `card` (800×537, ~76 kB), and the Wawasan listing serves `card-wide`
  (640×360, quality 65, ~20 kB); the first card or the featured image is
  preloaded from `<head>` with `fetchpriority="high"`. The article cover is
  preloaded the same way and every media slot keeps its width/height attributes,
  so CLS stays 0.
