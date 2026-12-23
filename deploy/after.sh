#!/usr/bin/env bash
# Runs on the server after files are copied: first-time setup, database changes, caches.
# Usage: bash <this file> <domain>
set -euo pipefail

# Wrapped in a function with no input, because the script itself arrives on standard input
# and commands such as artisan would otherwise read the rest of it.
main() {
domain="$1"
[[ "$domain" =~ ^[a-z0-9][a-z0-9.-]*$ ]] || { echo "Invalid domain name"; exit 1; }
site="$HOME/domains/$domain"
[ -f "$site/.trial-site" ] || { echo "STOPPED: not a confirmed trial site."; exit 1; }
cd "$site/mini-shop"

php_bin=php
for v in 83 84 85; do [ -x "/opt/alt/php$v/usr/bin/php" ] && { php_bin="/opt/alt/php$v/usr/bin/php"; break; }; done
"$php_bin" -r 'exit(PHP_VERSION_ID >= 80300 ? 0 : 1);' || { echo "STOPPED: PHP 8.3 or newer is needed."; exit 1; }

mkdir -p bootstrap/cache storage/logs storage/app/public storage/framework/{cache/data,sessions,views}
rm -f bootstrap/cache/*.php # Drop the previous release's caches.
if [ ! -f .env ]; then
    (umask 077; sed "s|^APP_URL=.*|APP_URL=https://$domain|" deploy/env.trial > .env)
    "$php_bin" artisan key:generate --force
fi
[ -f database/database.sqlite ] || (umask 077; touch database/database.sqlite)

"$php_bin" artisan migrate --force
"$php_bin" artisan db:seed --force
"$php_bin" artisan optimize
"$php_bin" artisan up
}

main "$@" < /dev/null
