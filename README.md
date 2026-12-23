# Mini Shop Pradeep

A small Laravel shop for testing ticket-to-deployment automation. No payment is taken.

## Run locally

    composer install
    cp .env.example .env
    php artisan key:generate
    php artisan migrate --seed
    php artisan serve

## Giving Claude a task

Open a new issue with the "Task for Claude" form. Claude works on its own branch and replies in the issue with a link to open a pull request. The tests run on the pull request, and merging it deploys the change. Only the repository owner can start Claude.

This needs the [Claude GitHub app](https://github.com/apps/claude) on this repository and one Actions secret: `CLAUDE_CODE_OAUTH_TOKEN` (from `claude setup-token`, with a Claude plan) or `ANTHROPIC_API_KEY`.

## Deployment

Merging to `main` runs the tests. If they pass, GitHub points the `ready` branch at that version. The trial site checks that branch every minute and updates itself. A green run means the version was tested and handed over; `/version.txt` on the site shows which version is live, because GitHub cannot reach the site to check. Pull requests run the tests only.

One-time setup:

1. In hPanel, create a separate empty website, with PHP 8.3 or newer.
2. On the server, mark it as the trial site: `touch ~/domains/<domain>/.trial-site`. Never create this file on the live site.
3. Copy `deploy/update.sh` to `~/domains/<domain>/mini-shop/deploy/` and run it once.
4. In hPanel, add a Cron Job that runs every minute:

       /bin/bash /home/<user>/domains/<domain>/mini-shop/deploy/update.sh <domain>

The first update creates `.env`, the app key and the SQLite database. Later updates keep them. The database is not backed up before an update.

If an update fails partway, the site may stay in maintenance mode, and that version is not retried. Read `~/domains/<domain>/update.log`, then merge a fix.

If the repository becomes private, the site needs a read-only deploy key to fetch updates.
