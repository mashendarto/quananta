# Deploying Quananta on an Oracle Cloud free-tier VPS

Runbook for hosting the site on a single Oracle Cloud instance at
`https://quananta.com`. The Laravel app lives in `app/` inside the repository
root, so the web root is `/var/www/quananta/app/public`.

Target: Ubuntu 24.04 LTS on **VM.Standard.A1.Flex** (Ampere ARM, 1 OCPU /
6 GB) or **VM.Standard.E2.1.Micro** (x86, 1 GB — read "Small instances" first).
The database is **PostgreSQL**, the same engine the app is developed and tested
against (`phpunit.xml` runs on `pgsql`); do not switch to SQLite on the server.
For asset, media, and header details, see `deploy/README.md`.

---

## 0. Prerequisites

- `quananta.com` is registered and you can edit its DNS records.
- You have an SSH key pair and can add the public key to the instance.
- **The repository is reachable from the server.** This checkout has no
  `origin`, so first push it to a private GitHub/GitLab repository and use a
  deploy key (read-only) on the instance.

```bash
# on the workstation, once
git remote add origin git@github.com:<account>/quananta.git
git push -u origin main
```

## 1. Create the instance

| Setting | Value |
|---|---|
| Shape | `VM.Standard.A1.Flex`, 1 OCPU / 6 GB (ARM) — recommended |
| Image | Ubuntu 24.04 LTS (aarch64 for A1) |
| Boot volume | 50 GB (200 GB total free across the tenancy) |
| Networking | Public subnet; assign a **reserved** public IP |
| SSH key | Upload the public key |

> `out of host capacity` is normal for A1 in busy regions. Retry, or pick a
> different availability domain. If A1 stays unavailable, `E2.1.Micro` works
> with swap (below).

Security List ingress rules (VCN → Security List → Add Ingress Rules):

| Source | Protocol | Port |
|---|---|---|
| `0.0.0.0/0` | TCP | 22 |
| `0.0.0.0/0` | TCP | 80 |
| `0.0.0.0/0` | TCP | 443 |

### Open the same ports in the OS firewall

Oracle images carry their own filter; the console rules alone are not enough.

```bash
# Ubuntu images keep netfilter rules in /etc/iptables/rules.v4 and end INPUT
# with a REJECT. Insert ACCEPT rules above it.
sudo iptables -I INPUT 1 -p tcp --dport 22 -j ACCEPT
sudo iptables -I INPUT 1 -p tcp --dport 80 -j ACCEPT
sudo iptables -I INPUT 1 -p tcp --dport 443 -j ACCEPT
sudo netfilter-persistent save

# Oracle Linux images use firewalld instead:
# sudo firewall-cmd --permanent --add-service={http,https,ssh}
# sudo firewall-cmd --reload
```

Do not enable `ufw` on top of these rules without allowing 22/80/443 there too.

### Small instances (E2.1.Micro, 1 GB)

`composer install` can exhaust 1 GB. Add swap before deploying:

```bash
sudo fallocate -l 2G /swapfile && sudo chmod 600 /swapfile
sudo mkswap /swapfile && sudo swapon /swapfile
echo '/swapfile none swap sw 0 0' | sudo tee -a /etc/fstab
```

## 2. DNS

At the registrar (or Cloudflare):

| Type | Name | Value | TTL |
|---|---|---|---|
| A | `@` | `<reserved public IP>` | 300 |
| A | `www` | `<reserved public IP>` | 300 |

Certificate issuance needs DNS to resolve first, so do this before step 7.
Keep the TTL low until the certificate exists.

**Cloudflare:** if the record is proxied (orange cloud), set `TRUSTED_PROXIES`
in `.env` (step 5). If it is DNS-only, nothing extra is needed. Never add a CSP
at the Cloudflare edge: the app sends a per-request nonce CSP and a second one
blanks every page.

## 3. Install the stack

```bash
sudo apt update && sudo apt -y upgrade
sudo apt -y install git unzip curl nginx fail2ban unattended-upgrades \
  software-properties-common postgresql postgresql-contrib

# PHP 8.4 — composer.json requires ^8.4, Ubuntu 24.04 ships 8.3
sudo add-apt-repository -y ppa:ondrej/php
sudo apt update
sudo apt -y install php8.4-fpm php8.4-cli php8.4-mbstring php8.4-xml \
  php8.4-curl php8.4-zip php8.4-gd php8.4-intl php8.4-bcmath \
  php8.4-pgsql php8.4-opcache

# Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Node 22 — build only, the runtime does not need Node
curl -fsSL https://deb.nodesource.com/setup_22.x | sudo -E bash -
sudo apt -y install nodejs
```

If the PPA has no `arm64` build for 8.4 at the time you read this, either use
an x86 `E2.1.Micro` for the build or check `apt-cache policy php8.4-fpm` before
continuing.

### Database

```bash
sudo -u postgres psql -v ON_ERROR_STOP=1 <<'SQL'
CREATE ROLE quananta LOGIN PASSWORD 'CHANGE-THIS-STRONG-PASSWORD';
CREATE DATABASE quananta WITH OWNER quananta ENCODING 'UTF8' TEMPLATE template0;
SQL
```

Ubuntu's default `pg_hba.conf` allows `127.0.0.1/32` with `scram-sha-256`, so
Laravel connects over TCP. No `pg_hba.conf` edit is needed; do **not** use
`DB_HOST=localhost` unless you change the auth method to `peer`/`trust`.

Optional, for 6 GB:

```bash
sudo -u postgres psql -c "ALTER SYSTEM SET shared_buffers = '512MB';"
sudo -u postgres psql -c "ALTER SYSTEM SET effective_cache_size = '2GB';"
sudo systemctl restart postgresql
```

### PHP-FPM settings

```bash
sudo tee /etc/php/8.4/fpm/conf.d/99-quananta.ini >/dev/null <<'INI'
upload_max_filesize = 8M
post_max_size = 12M
memory_limit = 256M
max_execution_time = 60
opcache.enable = 1
opcache.memory_consumption = 128
opcache.validate_timestamps = 0
INI
sudo systemctl restart php8.4-fpm
```

`opcache.validate_timestamps=0` means code changes need an FPM reload, which
`deploy/deploy.sh` performs. It also requires clearing the opcache on deploy;
the reload does that.

## 4. Deploy user and directories

```bash
sudo adduser --disabled-password --gecos "" deploy
sudo usermod -aG www-data deploy
sudo mkdir -p /var/www/quananta /var/backups/quananta /var/www/certbot
sudo chown -R deploy:www-data /var/www/quananta /var/backups/quananta
sudo chmod g+s /var/www/quananta

# Let deploy reload FPM without a password (needed by deploy.sh).
sudo tee /etc/sudoers.d/quananta-deploy >/dev/null <<'SUDO'
deploy ALL=(root) NOPASSWD: /usr/bin/systemctl reload php8.4-fpm, /usr/bin/systemctl status php8.4-fpm
SUDO
sudo chmod 440 /etc/sudoers.d/quananta-deploy
sudo visudo -c -f /etc/sudoers.d/quananta-deploy

sudo -iu deploy
```

From here on, run commands as `deploy`.

## 5. First deploy

```bash
git clone git@github.com:<account>/quananta.git /var/www/quananta
cd /var/www/quananta/app

composer install --no-dev --prefer-dist --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

Edit `/var/www/quananta/app/.env`:

```dotenv
APP_NAME=Quananta
APP_ENV=production
APP_DEBUG=false
APP_URL=https://quananta.com

APP_LOCALE=id
APP_FALLBACK_LOCALE=id

LOG_LEVEL=warning

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=quananta
DB_USERNAME=quananta
DB_PASSWORD=CHANGE-THIS-STRONG-PASSWORD

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=lax
CACHE_STORE=database
QUEUE_CONNECTION=sync

# Only when Cloudflare/a proxy terminates TLS in front of Nginx:
# TRUSTED_PROXIES=*

# Contact form mail — the form sends synchronously, so this must work.
# Oracle blocks outbound port 25; use your provider's 587 endpoint.
MAIL_MAILER=smtp
# Leave the scheme unset for STARTTLS on 587; use `smtps` only for implicit
# TLS on 465.
MAIL_SCHEME=null
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_FROM_ADDRESS=hello@quananta.com
MAIL_FROM_NAME=Quananta
```

`QUEUE_CONNECTION=sync` is deliberate: the app has no queued jobs
(`ShouldQueue` is used nowhere) and media conversions are registered
`nonQueued()`. Nothing needs a worker, and a `sync` queue cannot silently
accumulate jobs if a future change forgets one.

Then:

```bash
npm ci && npm run build
php artisan migrate --force
php artisan storage:link
```

### First admin account

`LocalAdminSeeder` returns early outside `local`/`testing`, so a fresh
production database has **no users**. Create the account before anything else:
`LegalPageSeeder` needs a user id for `author_id` and silently skips when the
table is empty.

```bash
php artisan tinker --execute='
$role = Spatie\Permission\Models\Role::findOrCreate("admin", "web");
Spatie\Permission\Models\Role::findOrCreate("editor", "web");
$user = App\Models\User::firstOrCreate(
    ["email" => "ops@quananta.com"],
    ["name" => "Quananta Admin", "password" => "CHANGE-THIS-STRONG-PASSWORD"]
);
$user->assignRole($role);
'
```

The `User` model casts `password` as `hashed`, so pass the plain text and do
not pre-hash it. Keep the command out of your shell history (`set +o history`
before it, `set -o history` after) and change the password from the dashboard
if it was ever typed into a shared terminal.

### Legal pages and caches

```bash
php artisan db:seed --class=LegalPageSeeder --force   # /privacy and /terms
php artisan media-library:regenerate                  # converts existing media
php artisan optimize                                 # config + route + view cache
```

Do **not** run `DatabaseSeeder` or the demo content seeders in production.

A fresh production database contains only what you create in the dashboard.
With the demo seeders excluded, `/` and `/contact` render, `/privacy` and
`/terms` render after the seeder above, and every service, case study, and
insight URL is a 404 until the client content is entered. That is expected —
run the demo seeders on a staging instance, never on the live site.

Writable paths (FPM runs as `www-data`):

```bash
chgrp -R www-data storage bootstrap/cache
chmod -R g+rwX storage bootstrap/cache
```

## 6. Nginx and TLS

DNS must already point at the instance. Issue the certificate **before**
enabling the full server block: the HTTPS blocks reference
`/etc/letsencrypt/live/quananta.com/…`, which does not exist yet, so
`nginx -t` would fail.

```bash
# Temporary HTTP-only config for the ACME challenge
sudo tee /etc/nginx/sites-available/quananta.conf >/dev/null <<'CONF'
server {
    listen 80;
    listen [::]:80;
    server_name quananta.com www.quananta.com;
    root /var/www/certbot;
    location ^~ /.well-known/acme-challenge/ {
        default_type text/plain;
        try_files $uri =404;
    }
    location / { return 404; }
}
CONF
sudo ln -sf /etc/nginx/sites-available/quananta.conf /etc/nginx/sites-enabled/quananta.conf
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t && sudo systemctl reload nginx

sudo apt -y install certbot
sudo certbot certonly --webroot -w /var/www/certbot \
  -d quananta.com -d www.quananta.com \
  --agree-tos -m ops@quananta.com --no-eff-email
```

Now install the real configuration:

```bash
cd /var/www/quananta/app
sudo cp deploy/nginx-quananta.conf.example /etc/nginx/sites-available/quananta.conf
sudo mkdir -p /etc/nginx/snippets
sudo cp deploy/nginx-cache-headers.conf.example /etc/nginx/snippets/quananta-cache.conf
sudo nginx -t && sudo systemctl reload nginx

sudo systemctl enable --now certbot.timer
sudo certbot renew --dry-run
```

The HTTP block keeps serving `/.well-known/acme-challenge/` and redirects
everything else to `https://quananta.com`. `www` is an alias, never canonical.

## 7. Update deploys

`deploy/deploy.sh` wraps the repeatable steps (maintenance window, pull,
Composer, Vite build, migrations, cache, FPM reload):

```bash
chmod +x /var/www/quananta/app/deploy/deploy.sh
/var/www/quananta/app/deploy/deploy.sh
```

It never runs seeders. Run `php artisan media-library:regenerate` manually only
when conversion definitions change.

## 8. Backups

`deploy/backup.sh` writes a dated tarball of `.env`, a PostgreSQL dump (or the
SQLite file), and `storage/app/public`, then prunes archives older than
`KEEP_DAYS` (default 14):

```bash
sudo chmod +x /var/www/quananta/app/deploy/backup.sh
sudo /var/www/quananta/app/deploy/backup.sh

# daily at 02:30 as root
echo '30 2 * * * root /var/www/quananta/app/deploy/backup.sh' | sudo tee /etc/cron.d/quananta-backup
```

Copy the archives off the instance (Object Storage bucket or `scp`): a backup
on the same disk is not a backup. Restore drill:

```bash
mkdir -p /tmp/quananta-restore
sudo tar -xzf /var/backups/quananta/quananta-<stamp>.tar.gz -C /tmp/quananta-restore
php artisan down
sudo -u postgres pg_restore --clean --if-exists -d quananta /tmp/quananta-restore/database.dump
sudo rsync -a /tmp/quananta-restore/storage/ storage/app/public/
php artisan up
```

## 9. Monitoring

- `/up` returns `{"status":"up"}` and opens the database connection. Monitor it
  every 60 s from UptimeRobot/Better Stack using
  `deploy/uptime-monitoring.example.json`.
- HSTS is sent with `includeSubDomains` once the request is HTTPS; do not add a
  plain-HTTP subdomain later.
- Logs: `storage/logs/laravel.log`, `sudo journalctl -u php8.4-fpm`,
  `/var/log/nginx/error.log`.
- Optional: set `SENTRY_LARAVEL_DSN` for error tracking (inert when empty).

## 10. Go-live checklist

1. `curl -sI https://quananta.com | grep -ci content-security-policy` → **1**.
2. `deploy/verify-static-headers.sh https://quananta.com /storage/<file>.jpg`
   → nosniff everywhere, sandbox CSP on the upload.
3. `https://quananta.com/up` returns `{"status":"up"}`.
4. Submit the contact form → an email arrives. Add SPF, DKIM, and DMARC for
   `quananta.com` at the DNS provider, and check spam.
5. `/sitemap.xml` and `/robots.txt` contain the production host, not
   `localhost`.
6. Admin login works, and an image upload renders from `/storage/...`.
   `/privacy` and `/terms` return 200 (proves the seeder ran after the admin
   account existed).
7. Demo content is replaced or hidden (see
   `design/cms/launch-content-checklist.md`).
8. `https://www.quananta.com/...` redirects to the apex domain.
9. Disable SSH password auth (`PasswordAuthentication no` in
   `/etc/ssh/sshd_config.d/`) and keep `fail2ban` enabled.
10. `php artisan about` shows `production` and `pgsql`.

## 11. Troubleshooting

| Symptom | Cause |
|---|---|
| 502 Bad Gateway | Wrong FPM socket in the server block (`ls /run/php/`), or FPM down |
| Blank page, CSP errors in console | A second CSP from Cloudflare/Nginx; keep only the app's |
| 403 on `/storage/...` | `php artisan storage:link` missing; `public/storage` unreadable |
| 419 Page Expired on login | `APP_URL` scheme/host mismatch, or secure cookies without `TRUSTED_PROXIES` behind a proxy |
| `could not find driver` | `php8.4-pgsql` missing; restart FPM afterwards |
| `SQLSTATE[08006]` / connection refused | PostgreSQL not running, or `pg_hba.conf` rejects `127.0.0.1` with a password |
| `permission denied for table …` | Migrations ran as a different role than `DB_USERNAME`; re-run `migrate --force` as `deploy` |
| `The stream or file … could not be opened` | `storage`/`bootstrap/cache` not group-writable by `www-data` |
| Composer killed during install | 1 GB instance without swap (step 1) |
| `LegalPageSeeder: no user found, skipping` | The admin account does not exist yet; create it first (step 5) and rerun the seeder |
| `/privacy` and `/terms` 404 on a new install | Same cause: seeder ran against an empty `users` table |
| `[::]:80 failed (97: Address family not supported)` | IPv6 disabled on the instance; delete the `listen [::]` lines from the server block |
| Certificate renewal fails | Port 80 blocked in the OS firewall, or the ACME webroot path changed |
| Changes not visible after deploy | OPcache not reloaded; run `sudo systemctl reload php8.4-fpm` |
