#!/usr/bin/env bash
# Runs on the server before files are copied: checks the target, then backs up the database.
# Usage: bash <this file> <domain>
set -euo pipefail

# Wrapped in a function with no input, because the script itself arrives on standard input
# and commands such as artisan would otherwise read the rest of it.
main() {
domain="$1"
[[ "$domain" =~ ^[a-z0-9][a-z0-9.-]*$ ]] || { echo "Invalid domain name"; exit 1; }
site="$HOME/domains/$domain"
app="$site/mini-shop"

# This file is created once, by hand, on the trial site only. The live site never has it.
[ -f "$site/.trial-site" ] || { echo "STOPPED: $site/.trial-site is missing, so this is not a confirmed trial site."; exit 1; }
[ -d "$site/public_html" ] || { echo "STOPPED: $site/public_html does not exist."; exit 1; }
command -v rsync >/dev/null || { echo "STOPPED: rsync is not available on the server."; exit 1; }

mkdir -p "$app"
if [ -f "$app/database/database.sqlite" ]; then
    php_bin=php
    for v in 83 84 85; do [ -x "/opt/alt/php$v/usr/bin/php" ] && { php_bin="/opt/alt/php$v/usr/bin/php"; break; }; done
    # A release that cannot start must not block the backup or the fix being deployed.
    if [ -f "$app/vendor/autoload.php" ]; then
        "$php_bin" "$app/artisan" down --retry=30 || echo "Maintenance mode could not be turned on; continuing."
    fi
    mkdir -p "$site/backups"
    cp "$app/database/database.sqlite" "$site/backups/$(date +%Y%m%d-%H%M%S).sqlite"
    ls -1t "$site"/backups/*.sqlite | tail -n +21 | xargs -r rm --
    echo "Database backed up."
fi
}

main "$@" < /dev/null
