# Accessibility harness

Two automated checks that run against the real rendered site, plus a reference
guide for the manual pass that no automated tool can replace.

```
npm run a11y:setup   # once, installs axe-core + puppeteer-core in tools/a11y
npm run a11y         # builds nothing — run `npm run build` first
npm run a11y:serve   # boots the site at http://127.0.0.1:8123 for the manual pass
```

The harness boots `php -S` with the same gzip router as the Lighthouse harness,
reads every URL from `/sitemap.xml`, and writes `docs/a11y/latest.{md,json}`.

## Manual pass (reference, not a gate)

The automated pass cannot hear what a screen reader says. The Indonesian
step-by-step guide — VoiceOver and NVDA commands, expected heading outlines per
page, expected landmark order, tab order, dialog focus return, form-error steps —
is in [`manual-checklist-id.md`](./manual-checklist-id.md).

**Status:** run and passed. Task 3.3 was verified with VoiceOver + Safari on all ten
public pages — keyboard pass and screen-reader pass — with no findings (2026-12-07).
The per-check results table was dropped: the outcome is recorded in
`docs/superpowers/plans/REVIEW_GATES.md`, and a 14-row form duplicated it.

NVDA was not run: it is Windows-only and the reviewer works on a MacBook, where
VoiceOver is the native screen reader. The gate criterion reads "NVDA/VoiceOver",
so it is satisfied by the platform-native tool; the guide and `npm run a11y:serve`
are kept in case a Windows pass is ever needed.

`serve` pins `APP_URL`/`ASSET_URL` to the served origin, because otherwise CSP
`img-src 'self'` blanks out the images whose alt text you are testing.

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
indicator; ring contrast is part of the manual guide.

## What it does not check

- Whether the focus indicator is *visible enough* (3:1 non-text contrast). The
  walk only knows an outline or shadow exists.
- Keyboard traps, focus order sanity, or focus restoration after a dialog closes.
- Anything a screen reader actually announces. That needs the manual pass.

## Scope

- Public site only. The admin panel was never part of this audit, the harness, or
  the manual guide.
- Third-party widgets (Cloudflare Turnstile, the OpenStreetMap iframe) are out of
  our control; only their keyboard operability is ours to confirm.
- axe 0 violations plus Lighthouse a11y 100 means *no machine-detectable
  violation*. It is not a claim that the site is screen-reader friendly.
