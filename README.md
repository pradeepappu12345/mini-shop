# Mini Shop

A small Laravel shop for testing ticket-to-deployment automation. No payment is taken.

## Run locally

    composer install
    cp .env.example .env
    php artisan key:generate
    php artisan migrate --seed
    php artisan serve

## Deployment

Merging to `main` runs the tests, then deploys to the trial site. Pull requests run the tests only.

One-time setup:

1. In hPanel, create a separate empty website, set it to PHP 8.4 or newer and turn on SSH Access.
2. On the server, mark it as the trial site: `touch ~/domains/<domain>/.trial-site`. Never create this file on the live site.
3. Add the deployment public key in hPanel.
4. In GitHub, under Settings > Secrets and variables > Actions, add one repository secret, `DEPLOY_SSH`. Line 1 is `<host> <port> <user>`, line 2 is the server's `known_hosts` line, and the rest is the private key. The site's domain is set in `.github/workflows/deploy.yml`.

The first deployment creates `.env`, the app key and the SQLite database on the server. Later deployments keep them and back up the database first, in `~/domains/<domain>/backups`.

If a deployment fails partway, the site stays in maintenance mode. Fix the problem and run the workflow again.
