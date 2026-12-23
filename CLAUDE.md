# Mini Shop

Small Laravel 13 shop used to trial ticket-to-deployment automation. Needs PHP 8.4 or newer.

- Run tests with `php artisan test`. Every change needs tests, and all tests must pass.
- Format PHP with `vendor/bin/pint`.
- Do not change checkout, order or payment code unless the ticket clearly asks for it.
- Do not change `.github/` or `deploy/` unless the ticket clearly asks for it.
- Never edit a migration that is already merged. Add a new one, with a working `down()`.
- Never commit `.env`, passwords or keys.
- Money is stored as whole paise. Styles are plain CSS in `public/css/shop.css`; there is no build step.
