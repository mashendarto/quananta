# Accessibility harness

Two automated checks that run against the real rendered site, plus the manual
checklist that no automated tool can replace.

```
npm run a11y:setup   # once, installs axe-core + puppeteer-core in tools/a11y
npm run a11y         # builds nothing — run `npm run build` first
npm run a11y:serve   # boots the site at http://127.0.0.1:8123 for the manual pass
```

The harness boots `php -S` with the same gzip router as the Lighthouse harness,
reads every URL from `/sitemap.xml`, and writes `docs/a11y/latest.{md,json}`.

## Manual screen-reader pass

The automated pass cannot hear what a screen reader says. The Indonesian
step-by-step checklist — VoiceOver and NVDA commands, expected heading outlines
per page, expected landmark order, form-error steps, and a results table to
paste into the approval record — is in
[`manual-checklist-id.md`](./manual-checklist-id.md).

Run it against `npm run a11y:serve`; the script pins `APP_URL`/`ASSET_URL` to
the served origin so CSP does not blank out the images you are testing alt text
on.

## What it checks

**axe-core, full rule set.** Lighthouse runs axe too, but only a subset of rules
and it reports a category score. This reports rule ids and the exact nodes, which
is what a fix needs.

`color-contrast` is disabled here on purpose. axe's colour maths disagrees with
Lighthouse's in a few gradient cases, and colour is already guarded twice: by the
Lighthouse accessibility budget (100) and by `ContrastAndHeadingTest`, which
computes the ratio from the CSS token itself. Re-litigating it here would produce
false positives on the hero gradient without adding coverage.

**A real Tab walk.** The harness presses Tab up to 80 times per page and records
whether the focused element actually shows an indicator (an outline or a
box-shadow). A control with `focus:outline-none` and no ring replacement is
invisible to a keyboard user and invisible to axe, so this is the only automated
way to catch it. The heuristic judges *presence*, not the contrast of the
indicator; ring contrast is part of the manual pass below.

## What it does not check

- Whether the focus indicator is *visible enough* (3:1 non-text contrast). The
  walk only knows an outline or shadow exists.
- Keyboard traps, focus order sanity, or focus restoration after a dialog closes.
- Anything a screen reader actually announces. That is the manual checklist.

## Manual checklist (Task 3.3)

Run this before closing Gate 3. It is deliberately short enough to actually do.

### Keyboard only — every public page

1. Press `Tab` once from the address bar. The **"Langsung ke konten utama"** link
   must appear at the top; `Enter` moves focus to `<main>`.
2. Tab through the header: logo → language switcher (ID/EN) → menu button →
   each nav item. Every stop must be visibly outlined, and the current page's
   link must be marked (it is bolded, and `aria-current="page"`).
3. On `/contact`, submit an empty form with `Enter`. Focus must not be lost; the
   error summary at the top of the form must be announced (it has
   `role="alert"`), and each invalid field must read its error when focused
   (`aria-describedby`).
4. On `/team`, activate "Lihat profil" with `Enter`. The dialog opens, focus
   moves inside it, `Esc` closes it, and focus returns to the button that opened
   it (native `<dialog>` behaviour — confirm it still holds after any markup
   change).
5. Tab through the footer. Social icons, service links, and the contact link must
   all be reachable and outlined.
6. There must be no keyboard trap: you can always Tab forward and backward out of
   any component.

### Screen reader — one pass per page family

Use VoiceOver (macOS, `Cmd+F5`) or NVDA (Windows). Check:

- The page announces one `h1`, then `h2`/`h3` in order. The footer sections are
  `h3`, not `h4`.
- Landmarks are announced: `banner` (header), `main`, `navigation`, `contentinfo`
  (footer). The two navigation landmarks have distinct names — "Main navigation"
  and "Main navigation (mobile)" — so the landmark list is unambiguous.
- Images announce their alt text; decorative icons announce nothing.
- The language switcher announces "ID — Bahasa Indonesia" / "EN — English", not
  just "ID".
- The contact form announces each field's label, whether it is required, and its
  error after a failed submit.

### Known gaps to fix as follow-up

- Admin panel forms were not part of this audit; only the public site is covered
  by the harness and this checklist.
- Third-party widgets (Cloudflare Turnstile, the OpenStreetMap iframe) are out of
  our control; confirm they remain operable by keyboard when enabled.
