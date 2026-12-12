# Deploy notes — assets, media, and security (Tasks 3.2 and 3.4)

Two steps are easy to forget and both fail silently in the browser.

## 1. Rebuild the front-end bundle

```bash
npm ci && npm run build
```

Vite writes content-hashed files to `public/build/`. The `.htaccess` and Nginx
rules cache those names for a year with `immutable`, which is only safe because
the hash changes whenever the file does.

## 2. Generate WebP conversions for existing media

```bash
php artisan media-library:regenerate
```

Uploads made *after* this deploy generate their `card`, `hero`, and `avatar`
conversions synchronously (`nonQueued()`), so no queue worker is required.
Media that already existed does not: it was uploaded before the conversions
were registered, so the conversion files do not exist yet.

Skipping this step does **not** break the pages — `firstMediaUrl()` falls back
to the original upload when a conversion is missing — but every image keeps
serving its original size until the command runs.

`public/storage` must be linked to `storage/app/public` (`php artisan
storage:link`) for either the original or the conversions to be reachable.

## 3. Cache headers

- Apache: `public/.htaccess` already carries the rules.
- Nginx: include `deploy/nginx-cache-headers.conf.example` inside the
  `server { }` block that serves `public/`.

## 4. Clear the content cache

```bash
php artisan cache:clear
```

Content edits invalidate the cache on their own, but a deploy that changes how
a fragment is built should not serve the old shape until the TTL expires.

## 5. Security environment variables (Task 3.4)

These are off by default and each one is silently degraded if omitted.

### Behind a reverse proxy: `TRUSTED_PROXIES`

If TLS terminates at Cloudflare, Nginx, or a load balancer, PHP receives plain
HTTP. Without `TRUSTED_PROXIES`, Laravel ignores `X-Forwarded-Proto`, so
`$request->secure()` is false and **HSTS is never sent**. Set it to the proxy
addresses (never to `*` on a host reachable directly):

```dotenv
# Comma-separated IPs or CIDRs
TRUSTED_PROXIES=10.0.0.0/8,172.16.0.0/12

# Or, when the app is only reachable through the proxy:
TRUSTED_PROXIES=*
```

The forwarded headers honoured are `X-Forwarded-For`, `-Host`, `-Port`, and
`-Proto`. `X-Forwarded-For` is what rate limiting keys on, so a wrong value
either lumps all users into one bucket or lets a client spoof its address.

### HTTPS-only cookies: `SESSION_SECURE_COOKIE`

Set `SESSION_SECURE_COOKIE=true` in production. Leaving it unset lets the
session cookie travel over plain HTTP, which defeats the point of HSTS.

```dotenv
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=lax
SESSION_ENCRYPT=true   # optional; encrypts the cookie payload server-side
```

### Keep Telescope off: `TELESCOPE_ENABLED`

Telescope records request payloads, including form bodies and headers. It is
disabled by default (`TELESCOPE_ENABLED=false` in `.env.example`) and its
provider force-disables it outside `local`/`staging`. On staging, list the
accounts allowed to open it in `TELESCOPE_ALLOWED_EMAILS`; an empty list grants
nobody access — not everybody. See section 7.

### Uploads

Admin image uploads are validated server-side, not only in the form:

| Check | Value |
|---|---|
| MIME types | `image/jpeg`, `image/png`, `image/webp` (SVG excluded: stored XSS) |
| Extensions | `.jpg`, `.jpeg`, `.png`, `.webp` |
| Size | max 5 MB |
| Dimensions | 200×200 to 4000×4000 px |
| Target | allowlisted content model + collection |

PHP's own `upload_max_filesize` and `post_max_size` should be at least 6 MB so
the framework-level check is the one that produces the error message.

## 6. Headers on static files (Task 3.4)

PHP middleware can only add headers to responses that pass through PHP. Files
under `public/` and `public/storage/` are served directly by Apache or Nginx, so
`SecurityHeaders` never runs for them. That is why `nosniff` and the sandbox CSP
for uploads live in the web-server configuration instead.

### Apache — pick one mode

- **`AllowOverride All`** (shared hosting): the rules already in
  `public/.htaccess` apply. `AllowOverride` must cover `FileInfo` and `Headers`.
- **`AllowOverride None`** (or config kept out of the docroot): include
  `deploy/apache-static-headers.conf.example` inside the `<VirtualHost>`.
  It carries the same cache and security rules using `<LocationMatch>`, which
  also covers the `/storage/` symlink.

Do not use both at once: the headers would be emitted twice.

### Nginx

Include `deploy/nginx-cache-headers.conf.example` inside the `server { }` block
that serves `public/`. `nosniff` is set in all four static locations **and** in
`location /`, because root-level static files such as `favicon.ico` are not
served by the `^~` locations. The sandbox CSP is scoped to `/storage/` only.

### Verify against the real host

`deploy/verify-static-headers.sh` is the runtime proof:

```bash
deploy/verify-static-headers.sh https://<host> /storage/<file>.jpg
```

It checks that a `/build/` asset, `favicon.ico`, and the given upload all send
`nosniff`, that the upload also sends the sandbox CSP, and that the home page
carries exactly one CSP header (a second one means a server-level CSP is being
intersected with the middleware's and the site will be blank).

`php artisan serve` uses PHP's built-in server and does **not** read
`.htaccess` or the Nginx configuration, so a curl against it proves nothing.
The Laravel test `tests/Feature/Http/StaticAssetHeadersTest.php` only asserts
the configuration files; it is not a runtime proof either.

Headers are set with `always`, so error responses under `/storage/` are covered
too — an error page is still a response from our origin.

## 7. Analytics, error tracking, and uptime (Task 3.5)

All three are off by default and stay inert when their env var is blank.

### GA4 — consent-aware: `GA_MEASUREMENT_ID`

Set the measurement ID (`G-XXXXXXX`) to turn analytics on. That is the only
switch: with it empty the page renders no consent banner, no config block, and
the CSP does not allow any Google origin.

With it set, the public layout renders `partials/analytics.blade.php`:

1. A hidden consent banner with **Accept** and **Decline**.
2. A JSON config block (`#ga-config`) read by `resources/js/analytics.js`.
3. Nothing is loaded from Google until the visitor accepts. The decision is
   stored in `localStorage` (`quananta_analytics_consent`) and a decline is
   remembered as firmly as an accept.
4. Events fired before the decision are queued in memory; they are flushed only
   if the visitor accepts, and discarded if they decline.

Custom events (sent as GA4 event names):

| Event | Where | Parameters |
|---|---|---|
| `cta_click` | Hero, CTA band, content CTA block | `cta` |
| `form_submit` | Contact form `submit` | `form`, `form_id` |
| `service_view` | Service detail page load | `service_id`, `service_slug` |
| `case_study_view` | Case study detail page load | `case_study_id`, `case_study_slug` |

The CSP gains `https://www.googletagmanager.com` (script + connect) and
`https://*.google-analytics.com` / `https://*.analytics.google.com` (connect)
**only when** a measurement ID is configured.

There is no privacy-policy page yet; the banner states the purpose but links
nowhere. Add the policy link before this goes live in a jurisdiction that
requires it.

### Sentry — production errors: `SENTRY_LARAVEL_DSN`

The SDK is wired through `bootstrap/app.php` (`Integration::handles`) and is
inert without a DSN: every send is skipped, so nothing leaves the server.

```dotenv
SENTRY_LARAVEL_DSN=https://<key>@o<org>.ingest.sentry.io/<project>
SENTRY_ENVIRONMENT=production
SENTRY_RELEASE=<git sha>
SENTRY_TRACES_SAMPLE_RATE=0.0   # raise to 0.1 only if you need performance traces
SENTRY_SEND_DEFAULT_PII=false
```

`send_default_pii` stays `false`: no cookies, auth headers, or user IPs are
attached. `/up` and `/telescope` are excluded from transaction reporting.
Secrets belong in the host's environment or secret store, never in the repo.

### Health check: `/up`

Registered by Laravel (`withRouting(health: '/up')`) and extended by a
`DiagnosingHealth` listener in `AppServiceProvider` that opens the database
connection. A container that boots but cannot query returns **500**, not 200.

- Browser: an HTML “Application up” page.
- Monitor: send `Accept: application/json` and expect `{"status":"up"}` (200).
  A failure returns `{"status":"down"}` (500).
- Reachable during `php artisan down`, so a deploy does not page anyone.
- Not behind the `public` limiter, so a 60-second monitor never spends quota.

### Uptime monitoring

`deploy/uptime-monitoring.example.json` is the monitor set to import into
Better Stack, UptimeRobot, or a compatible checker: `/up` every 60 seconds
(primary alert), both homepages and the contact page every 5 minutes, plus TLS
expiry. It also records what deliberately is **not** monitored and why.

### Telescope — local and staging only

Telescope is in `require-dev` and its provider forces `telescope.enabled=false`
in every environment except `local` and `staging`. Its route is therefore a 404
in production even if `TELESCOPE_ENABLED` is left true.

To use it on staging, set:

```dotenv
APP_ENV=staging
TELESCOPE_ENABLED=true
TELESCOPE_ALLOWED_EMAILS=ops@quananta.com,lead@quananta.com
```

The allowlist is parsed from `TELESCOPE_ALLOWED_EMAILS`; an empty list grants
nobody access.

## 8. Full production runbook

- `deploy/oracle-cloud.md` — Oracle Cloud free-tier VPS from zero: Ubuntu
  24.04, Nginx + PHP-FPM 8.4, PostgreSQL, DNS, TLS, backups, monitoring, and
  the go-live checklist.
- `deploy/nginx-quananta.conf.example` — the `server { }` blocks for
  `quananta.com` that include the cache-header snippet from section 3.
- `deploy/deploy.sh` — repeatable update deploy (maintenance window, pull,
  Composer, Vite build, migrations, caches, FPM reload). It never seeds.
- `deploy/backup.sh` — dated tarball of `.env`, a database dump (PostgreSQL,
  MySQL/MariaDB, or SQLite), and `storage/app/public`, with retention.

The app is developed and tested against PostgreSQL (`phpunit.xml`), so the
production database should be PostgreSQL as well: differences in collation and
`json` behaviour between engines only show up after data exists.
