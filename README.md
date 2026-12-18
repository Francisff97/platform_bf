# BaseForge — storefront & admin platform for gaming communities

**BaseForge** is a Laravel platform that lets Base Builder communities sell **packs, services and coaching sessions** online. Each community gets its own branded storefront and a full admin panel, while a central server toggles premium add-ons per installation.

> The project is no longer online: this repository is kept as a portfolio piece.

## Features

**Storefront**
- Packs, services, builders and coaches, each with its own page and slug
- Cart with quantities, discount coupons and checkout with **PayPal** (sandbox/live)
- News and feedback pages fed by the community's **Discord** channels
- SEO basics out of the box: sitemap, robots.txt, per-page meta, WebP images
- Installable as a **PWA**

**Admin panel**
- Dashboard with orders and analytics
- CRUD for packs, services, categories, builders, coaches (with price tiers), partners and tutorials
- Appearance editor: brand, currency, hero sections, slides, About sections
- Editable email templates, CSV import, Google Tag Manager setting
- Role-based access with Spatie Permission and a read-only demo mode

**Add-ons & feature flags**
- Premium modules (Discord integration, email templates, tutorials, announcements) switched on per installation
- Flags are fetched from a separate flags server ([flags-server](https://github.com/Francisff97/flags-server)) with HMAC-signed requests and local caching

## Tech stack

Laravel 11 · PHP 8.3 · Blade · Tailwind CSS · Vite · MySQL · Spatie Permission · PayPal · Discord webhooks · Docker

## Getting started (local)

Requirements: PHP 8.3 with `gd` (WebP/JPEG), `pdo_mysql`, `intl`, `zip`; Composer; Node 20.19+ or 22; MySQL/MariaDB (SQLite also works for a quick try).

```bash
composer install
npm install && npm run build

cp .env.example .env
php artisan key:generate

# set DB_* in .env (or DB_CONNECTION=sqlite + DB_DATABASE=/absolute/path/db.sqlite), then:
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

`--seed` creates an administrator from `ADMIN_EMAIL` / `ADMIN_PASSWORD` (default `admin@example.com` / `password`, local only). Alternatively skip the seeder and create the first administrator from `/create-admin`, which is disabled as soon as an admin exists.

Add-ons are switched on locally with the `FF_*` variables. Flags are cached, so after changing them run `php artisan config:clear && php artisan cache:clear`.

PayPal needs sandbox keys (`PAYPAL_CLIENT_ID`, `PAYPAL_CLIENT_SECRET`, `PAYPAL_MODE=sandbox`); without them checkout stops with an error.

## Deploy with Docker / Coolify

The `Dockerfile` builds the assets with Node 22, installs PHP 8.3 + Apache on port **8080**, and on start runs `storage:link` and `migrate --force` (`RUN_MIGRATIONS=false` to skip).

- Build pack: Dockerfile, exposed port `8080`
- Environment: `APP_KEY`, `APP_URL`, `APP_ENV=production`, `APP_DEBUG=false`, `DB_*`, `SESSION_DRIVER=database`, `CACHE_STORE=database`, `FF_*`, PayPal keys
- Persistent storage: mount a volume on `/var/www/html/storage` so uploads survive redeploys
- Create the admin once: `php artisan db:seed --force` (with `ADMIN_EMAIL` / `ADMIN_PASSWORD` set) or open `/create-admin`

## Project structure

```
app/Http/Controllers/          # storefront: packs, cart, checkout, PayPal, Discord feed
app/Http/Controllers/Admin/    # admin panel modules
app/Http/Controllers/Integrations/  # Discord and flags webhooks
app/Services/                  # FlagsClient, DiscordClient, CsvImporter, email templates
database/migrations/           # schema
resources/views/               # Blade views (public + admin)
routes/web.php                 # routes
```

## Related repositories

- [docs](https://github.com/Francisff97/docs) — user guide (Docusaurus)
- [flags-server](https://github.com/Francisff97/flags-server) — feature-flag API per installation
- [baseforge](https://github.com/Francisff97/baseforge) — platform info and assets

---

Designed and developed by [Francesco Ferri](https://www.francescoferri.me) — Francesco Design.
