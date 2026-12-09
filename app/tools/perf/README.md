# Perf budgets and per-page overrides

The defaults in `budgets.json` assume a page with no photography: 250 kB total
byte weight and a 2500 ms LCP. Two approved designs break that assumption, and
`overrides` exists so the default stays strict everywhere else.

| Page | Override | Why |
|---|---|---|
| `/service/structured-project-financing` | `total-byte-weight` 500 kB | The approved detail template requires three 3:2 case-study photos. One 800 px WebP alone is ~76 kB; the page measures ~440 kB. Every other budget (perf 97, LCP ~2350 ms, CLS 0) still passes. |
| `/case-studies/case-study-1` | `total-byte-weight` 500 kB | The approved case-study detail carries a 3:2 lead photo plus a three-up gallery. The demo record has two gallery frames and measures ~412 kB; a third frame at ~52 kB still fits. The page keeps the default perf 97 / LCP ~2420 ms — only the byte ceiling is raised, and a fourth photo still fails. The path is the demo record; update it when the demo case studies are replaced with real content. |
| `/case-studies` | `performance` 94, `largest-contentful-paint` 3000 ms, `total-byte-weight` 400 kB | The redesigned listing uses three 3:2 photos, and the first one is the LCP element. The page weighs 398 kB: three `card-frame` files at 640×427 quality 65 (~135 kB) plus the shared fonts and chrome. The harness run measures perf 95 / LCP 2885 ms; measured with devtools throttling (real network) it scores 98 with a 2263 ms LCP. Lighthouse's *simulated* throttling still inflates any image-led LCP, hence the allowance. CLS stays 0 and every audit passes. |

Rules for keeping this honest:

- Overrides are per page and per metric. Never raise a default.
- Every override needs a written reason here and a plan to remove it. The
  `/case-studies` entry is re-based for the approved 3:2 card grid and expires
  if photos are dropped or the byte budget is re-based for media-led pages; the
  detail page entry expires when card photos are dropped or the byte budget is
  re-based for media-led pages.
- Byte budgets are a ceiling on regressions, not a target: the detail page is
  at ~440 kB against a 500 kB allowance, and the listing sits at 398 kB against
  400 kB, so one more photographic card would fail.
- The LCP allowance is not a licence for slow images. Listing cards are served
  through the pre-cropped `card-frame` conversion (640×427, quality 65, ~45 kB)
  instead of the 3:2 `card` (800×537, ~76 kB), and the first one is preloaded
  from `<head>` with `fetchpriority="high"`.
