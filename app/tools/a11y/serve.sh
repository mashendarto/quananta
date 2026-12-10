#!/usr/bin/env bash
#
# Boots the public site locally for the manual accessibility pass
# (VoiceOver / NVDA). Not a dev server: no hot reload, production build.
#
#   ./tools/a11y/serve.sh          # http://127.0.0.1:8123
#   ./tools/a11y/serve.sh 9000     # a different port
#
# Why the gzip router instead of `php artisan serve`: assets are compressed the
# way a real server compresses them, so what you hear and see matches the
# audited build. APP_URL/ASSET_URL are pinned to the same origin, otherwise CSP
# `img-src 'self'` blocks every image and alt-text testing is meaningless.
set -euo pipefail

cd "$(dirname "$0")/../.."

PORT="${1:-8123}"
ORIGIN="http://127.0.0.1:${PORT}"

if [[ ! -f public/build/manifest.json ]]; then
    echo "public/build/manifest.json is missing — run 'npm run build' first." >&2
    exit 1
fi

if lsof -nP -iTCP:"${PORT}" -sTCP:LISTEN >/dev/null 2>&1; then
    echo "Port ${PORT} is already in use. Pick another: ./tools/a11y/serve.sh 9000" >&2
    exit 1
fi

echo "Serving ${ORIGIN}"
echo
echo "  Beranda            ${ORIGIN}/"
echo "  Layanan            ${ORIGIN}/services"
echo "  Detail layanan     ${ORIGIN}/service/structured-project-financing"
echo "  Studi kasus        ${ORIGIN}/case-studies"
echo "  Detail studi kasus ${ORIGIN}/case-studies/case-study-1"
echo "  Blog               ${ORIGIN}/blog"
echo "  Detail artikel     ${ORIGIN}/blog/menyusun-portofolio-kredit-tahan-siklus"
echo "  Tim                ${ORIGIN}/team"
echo "  Tentang            ${ORIGIN}/about"
echo "  Kontak             ${ORIGIN}/contact"
echo "  English            ${ORIGIN}/en/about"
echo
echo "Checklist: docs/a11y/manual-checklist-id.md"
echo "Stop with Ctrl+C."
echo

APP_URL="${ORIGIN}" ASSET_URL="${ORIGIN}" exec php -S "127.0.0.1:${PORT}" -t public tools/perf/router.php
