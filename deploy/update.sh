#!/usr/bin/env bash
# Runs on the server every minute (cron). Installs the version GitHub marked as tested,
# on the trial site only. Does nothing when the site is already up to date.
# Usage: bash update.sh <domain>
set -euo pipefail

main() {
    export PATH="/usr/local/bin:/usr/bin:/bin" GIT_TERMINAL_PROMPT=0
    repo="https://github.com/pradeepappu12345/mini-shop.git"
    domain="${1:-}"
    [[ "$domain" =~ ^[a-z0-9][a-z0-9.-]*$ ]] || { echo "Invalid domain name"; exit 1; }
    site="$HOME/domains/$domain"
    app="$site/mini-shop"
    next="$site/next-release"
    [ -f "$site/.trial-site" ] || { echo "STOPPED: not a confirmed trial site."; exit 1; }

    exec 9> "$site/.update.lock"
    flock -n 9 || exit 0
    exec >> "$site/update.log" 2>&1

    want=$(timeout 30 git ls-remote "$repo" refs/heads/ready | cut -f1)
    [[ "$want" =~ ^[0-9a-f]{40}$ ]] || exit 0
    [ "$want" != "$(cat "$site/.deployed" 2>/dev/null || true)" ] || exit 0
    # A version that failed while being installed is not retried; push a fix instead.
    [ "$want" != "$(cat "$site/.failed" 2>/dev/null || true)" ] || exit 0

    echo "== $(date -u '+%F %T') UTC: updating to ${want:0:7}"
    php_bin=/opt/alt/php83/usr/bin/php

    # Prepare everything beside the live app first, so a download problem changes nothing.
    rm -rf "$next"
    timeout 120 git clone -q --depth 1 --branch ready "$repo" "$next"
    [ "$(git -C "$next" rev-parse HEAD)" = "$want" ] || { echo "A newer version just arrived; trying again next minute."; exit 0; }
    (cd "$next" && timeout 300 "$php_bin" "$(command -v composer2)" install --no-dev --no-interaction --prefer-dist --no-progress --no-ansi --quiet --optimize-autoloader)

    echo "$want" > "$site/.failed"
    bash "$next/deploy/before.sh" "$domain"
    rsync -rlz --delete \
        --exclude='/.git/' --exclude='/.github/' --exclude='/.env' --exclude='/storage/' \
        --exclude='/bootstrap/cache/' --exclude='/database/*.sqlite*' --exclude='/tests/' \
        "$next/" "$app/"
    sed "s|__DIR__.'/../|__DIR__.'/../mini-shop/|g" "$next/public/index.php" > "$site/.index.php"
    rsync -rlz --exclude='/index.php' "$next/public/" "$site/public_html/"
    mv "$site/.index.php" "$site/public_html/index.php"
    bash "$next/deploy/after.sh" "$domain"
    curl -sSf -o /dev/null --retry 3 --max-time 30 "https://$domain/up" || { echo "FAILED: the site does not load after the update."; exit 1; }

    echo "$want" > "$site/.deployed"
    echo "$want" > "$site/public_html/version.txt"
    rm -f "$site/.failed"
    rm -rf "$next"
    echo "Done: ${want:0:7} is live."
}

main "$@" < /dev/null
