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
disabled by default (`TELESCOPE_ENABLED=false` in `.env.example`). If it must
run in production, fill the `viewTelescope` gate's email allowlist in
`TelescopeServiceProvider` first: the list ships empty, which grants nobody
access — not everybody.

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
