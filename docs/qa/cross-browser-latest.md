# Cross-Browser & Viewport Check (latest)

Generated: 2026-12-08T03:12:28.197Z

Engines: Chromium (Chrome/Edge engine), Firefox (Gecko), WebKit (Safari engine)
Viewports: 320, 375, 768, 1024, 1440, 1920 px
Pages: /, /about, /services, /blog, /case-studies, /team, /contact, /admin/login
Runs: 144 page loads (+ interactions at 375 px)

| Engine | Width | Home status | Checks |
|---|---:|---:|---|
| Chromium (Chrome/Edge engine) | 320 | 200 | PASS |
| Chromium (Chrome/Edge engine) | 375 | 200 | PASS |
| Chromium (Chrome/Edge engine) | 768 | 200 | PASS |
| Chromium (Chrome/Edge engine) | 1024 | 200 | PASS |
| Chromium (Chrome/Edge engine) | 1440 | 200 | PASS |
| Chromium (Chrome/Edge engine) | 1920 | 200 | PASS |
| Firefox (Gecko) | 320 | 200 | PASS |
| Firefox (Gecko) | 375 | 200 | PASS |
| Firefox (Gecko) | 768 | 200 | PASS |
| Firefox (Gecko) | 1024 | 200 | PASS |
| Firefox (Gecko) | 1440 | 200 | PASS |
| Firefox (Gecko) | 1920 | 200 | PASS |
| WebKit (Safari engine) | 320 | 200 | PASS |
| WebKit (Safari engine) | 375 | 200 | PASS |
| WebKit (Safari engine) | 768 | 200 | PASS |
| WebKit (Safari engine) | 1024 | 200 | PASS |
| WebKit (Safari engine) | 1440 | 200 | PASS |
| WebKit (Safari engine) | 1920 | 200 | PASS |

## Checks per page

HTTP status, console errors, uncaught JS errors, horizontal overflow, one
`<main>` and one `<h1>` (public pages only), broken images, and the
responsive header control (menu button < 1024 px, desktop nav >= 1024 px).

Interactions at 375 px: mobile menu opens/closes, team profile `<dialog>`
opens, contact form becomes valid when filled and keeps its required fields.

## Failures

None.

## Screenshots

`docs/qa/screenshots/` — homepage at 375 and 1440 px per engine, plus the team
dialog at 375 px.

## Limits

- Engines are Playwright builds, not the vendor binaries: Chromium covers
  Chrome and Edge, WebKit covers Safari. No real Edge or iOS device was used.
- "Latest 2 versions" of each browser is not reproducible locally; the run
  pins whatever Playwright ships.
- Firefox on this macOS build needs `CFFIXED_USER_HOME` pointing at a writable
  directory; the harness sets it when missing.
- The server is the local PHP built-in server with the gzip fixture, not a
  production web server.
