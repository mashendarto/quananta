#!/usr/bin/env bash
#
# Production backup for Quananta: .env, the database, and uploaded media.
#
#   sudo /var/www/quananta/app/deploy/backup.sh
#
# Writes /var/backups/quananta/quananta-<UTC timestamp>.tar.gz and prunes
# archives older than KEEP_DAYS. Run it from cron as root (it reads .env and
# the database). Copy the archives off the instance afterwards: a backup that
# lives on the same disk is not a backup.
#
# Environment overrides:
#   APP_DIR=/var/www/quananta/app
#   DEST=/var/backups/quananta
#   KEEP_DAYS=14

set -euo pipefail

APP_DIR="${APP_DIR:-/var/www/quananta/app}"
DEST="${DEST:-/var/backups/quananta}"
KEEP_DAYS="${KEEP_DAYS:-14}"
STAMP="$(date -u +%Y%m%dT%H%M%SZ)"

WORK="$(mktemp -d)"
trap 'rm -rf "$WORK"' EXIT

env_value() {
    # Last assignment wins, matching dotenv semantics. Strips surrounding
    # quotes. `|| true` keeps `set -e`/pipefail happy for a missing key.
    { grep -E "^$1=" "$APP_DIR/.env" | tail -1 | cut -d= -f2- \
        | sed -e 's/^"//' -e 's/"$//' -e "s/^'//" -e "s/'$//"; } || true
}

mkdir -p "$DEST" "$WORK"

echo "==> Environment"
cp "$APP_DIR/.env" "$WORK/env.backup"

DB_CONNECTION="$(env_value DB_CONNECTION)"
echo "==> Database ($DB_CONNECTION)"

case "$DB_CONNECTION" in
    sqlite)
        DB_FILE="$(env_value DB_DATABASE)"
        if [ -z "$DB_FILE" ]; then
            DB_FILE="$APP_DIR/database/database.sqlite"
        fi
        if command -v sqlite3 >/dev/null 2>&1; then
            sqlite3 "$DB_FILE" ".backup '$WORK/database.sqlite'"
        else
            cp "$DB_FILE" "$WORK/database.sqlite"
        fi
        RESTORE_HINT="cp database.sqlite <app>/database/database.sqlite"
        ;;
    pgsql)
        DB_NAME="$(env_value DB_DATABASE)"
        DB_USER="$(env_value DB_USERNAME)"
        DB_HOST="$(env_value DB_HOST)"
        DB_PORT="$(env_value DB_PORT)"
        PGPASSWORD="$(env_value DB_PASSWORD)" pg_dump \
            --host="${DB_HOST:-127.0.0.1}" \
            --port="${DB_PORT:-5432}" \
            --username="$DB_USER" \
            --format=custom \
            --file="$WORK/database.dump" \
            "$DB_NAME"
        RESTORE_HINT="pg_restore --clean --if-exists -d $DB_NAME database.dump"
        ;;
    mysql|mariadb)
        DB_NAME="$(env_value DB_DATABASE)"
        DB_USER="$(env_value DB_USERNAME)"
        DB_HOST="$(env_value DB_HOST)"
        DB_PORT="$(env_value DB_PORT)"
        MYSQL_PWD="$(env_value DB_PASSWORD)" mysqldump \
            --host="${DB_HOST:-127.0.0.1}" \
            --port="${DB_PORT:-3306}" \
            --user="$DB_USER" \
            --single-transaction \
            --routines \
            "$DB_NAME" > "$WORK/database.sql"
        RESTORE_HINT="mysql $DB_NAME < database.sql"
        ;;
    *)
        echo "Unsupported DB_CONNECTION: $DB_CONNECTION" >&2
        exit 1
        ;;
esac

echo "==> Uploaded media"
mkdir -p "$WORK/storage"
if [ -d "$APP_DIR/storage/app/public" ]; then
    cp -a "$APP_DIR/storage/app/public/." "$WORK/storage/"
fi

ARCHIVE="$DEST/quananta-$STAMP.tar.gz"
tar -czf "$ARCHIVE" -C "$WORK" .
chmod 600 "$ARCHIVE"

find "$DEST" -maxdepth 1 -name 'quananta-*.tar.gz' -mtime +"$KEEP_DAYS" -delete

echo "==> Wrote $ARCHIVE ($(du -h "$ARCHIVE" | cut -f1))"
echo "    Restore DB: $RESTORE_HINT"
