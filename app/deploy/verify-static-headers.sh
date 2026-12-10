#!/usr/bin/env bash
#
# Verify static-asset security headers on a running deployment (Task 3.4, A).
#
# Usage:
#   deploy/verify-static-headers.sh <base-url> <storage-path>
#
# Example:
#   deploy/verify-static-headers.sh https://quananta.example.com /storage/1/photo.jpg
#
# Checks (any failure exits non-zero):
#   1. /build/manifest.json sends X-Content-Type-Options: nosniff;
#   2. /favicon.ico sends nosniff — root static files are served by a separate
#      location and are easy to miss;
#   3. the given /storage/... upload sends nosniff AND the sandbox CSP;
#   4. / sends exactly one Content-Security-Policy header. A second one means a
#      server-level CSP is being intersected with the middleware's — the Nginx
#      add_header inheritance trap that blanks the site.
#
# This proves nothing against `php artisan serve`: it ignores .htaccess and the
# Nginx/Apache configuration. Run it against the real host (staging counts).

set -euo pipefail

base=${1:-}
storage=${2:-}

if [[ -z "$base" || -z "$storage" ]]; then
    echo "usage: $0 <base-url> <storage-path>" >&2
    echo "example: $0 https://quananta.example.com /storage/1/photo.jpg" >&2
    exit 2
fi

base=${base%/}

last_headers() {
    curl -sS -L -D - -o /dev/null "$1" | tr -d '\r' |
        awk 'BEGIN { RS=""; FS="\n" } { block=$0 } END { print block }'
}

die() {
    printf 'FAIL %s\n' "$1" >&2
    exit 1
}

require_ok() { # url description
    local code
    code=$(curl -sS -L -o /dev/null -w '%{http_code}' "$1")
    [[ "$code" == "200" ]] || die "$2 — $1 returned HTTP $code"
}

require_header() { # url header pattern description
    local headers
    headers=$(last_headers "$1")
    grep -Eiq "^$2: $3" <<<"$headers" ||
        die "$4 — $1 is missing '$2: $3'"
    printf 'ok   %s\n' "$4"
}

require_ok "$base/build/manifest.json" '/build/ static file is reachable'
require_header "$base/build/manifest.json" 'X-Content-Type-Options' 'nosniff' \
    '/build/ static file sends nosniff'

require_ok "$base/favicon.ico" 'root static file is reachable'
require_header "$base/favicon.ico" 'X-Content-Type-Options' 'nosniff' \
    'root static file sends nosniff'

require_ok "$base$storage" 'storage upload is reachable'
require_header "$base$storage" 'X-Content-Type-Options' 'nosniff' \
    'storage upload sends nosniff'
require_header "$base$storage" 'Content-Security-Policy' '.*sandbox' \
    'storage upload sends the sandbox CSP'

page_headers=$(last_headers "$base/")
csp_count=$(grep -ci '^Content-Security-Policy:' <<<"$page_headers" || true)
[[ "$csp_count" -eq 1 ]] ||
    die "home page must carry exactly one CSP header, found ${csp_count} — check for a server-level CSP (Nginx add_header inheritance)"
grep -Eiq '^Content-Security-Policy: .*default-src ' <<<"$page_headers" ||
    die 'home page CSP is missing default-src; the middleware did not run'
printf 'ok   home page carries exactly one CSP header\n'

echo 'All static-header checks passed.'