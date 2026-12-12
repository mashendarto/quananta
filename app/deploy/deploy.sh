#!/usr/bin/env bash
#
# Repeatable production deploy for Quananta.
#
#   /var/www/quananta/app/deploy/deploy.sh
#
# Run as the `deploy` user (see deploy/oracle-cloud.md). It never runs seeders:
# demo content must not reach production, and LegalPageSeeder only needs to run
# once after the first migrate.
#
# Environment overrides:
#   APP_DIR=/var/www/quananta/app   path to the Laravel app
#   BRANCH=main                     branch to deploy
#   PHP=php8.4                      PHP binary
#   MAINTENANCE=0                   skip the `artisan down` window
#   REGEN_MEDIA=1                   also run media-library:regenerate

set -euo pipefail

APP_DIR="${APP_DIR:-/var/www/quananta/app}"
BRANCH="${BRANCH:-main}"
PHP="${PHP:-php}"
MAINTENANCE="${MAINTENANCE:-1}"
REGEN_MEDIA="${REGEN_MEDIA:-0}"

cd "$APP_DIR"

finish() {
    if [ "$MAINTENANCE" = "1" ]; then
        "$PHP" artisan up || true
    fi
}
trap finish EXIT

echo "==> Maintenance window"
if [ "$MAINTENANCE" = "1" ]; then
    # --retry keeps the health check from paging during the rollout.
    "$PHP" artisan down --retry=15 || true
fi

echo "==> Pulling $BRANCH"
if ! git diff --quiet || ! git diff --cached --quiet; then
    echo "Working tree has local changes in $APP_DIR; refusing to deploy." >&2
    exit 1
fi
git fetch --prune origin
git checkout "$BRANCH"
git pull --ff-only origin "$BRANCH"

echo "==> PHP dependencies"
composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader

echo "==> Front-end bundle"
npm ci
npm run build

echo "==> Database"
"$PHP" artisan migrate --force --no-interaction

if [ "$REGEN_MEDIA" = "1" ]; then
    echo "==> Media conversions"
    "$PHP" artisan media-library:regenerate
fi

echo "==> Caches"
"$PHP" artisan optimize:clear
"$PHP" artisan optimize

# storage:link fails when the link already exists; keep it idempotent.
if [ ! -L public/storage ]; then
    "$PHP" artisan storage:link
fi

# OPcache is configured with validate_timestamps=0, so the new code only takes
# effect after an FPM reload. Sudoers entry: see deploy/oracle-cloud.md step 4.
if sudo -n /usr/bin/systemctl reload php8.4-fpm 2>/dev/null; then
    echo "==> Reloaded php-fpm"
else
    echo "!! Could not reload php-fpm automatically. Run:" >&2
    echo "   sudo systemctl reload php8.4-fpm" >&2
fi

echo "==> Deploy finished: $(git rev-parse --short HEAD)"
