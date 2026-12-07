# Deploy notes — assets and media (Task 3.2)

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
