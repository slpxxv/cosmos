# Installation and Deployment

## Requirements

PHP 8.4, Composer, Node 20+ (only for React), SQLite or another database supported by Laravel.

## Installation

```bash
composer create-project slpxxv/cosmos myapp && cd myapp
php artisan cosmos:admin:create you@example.com
php artisan serve       # admin panel: /admin
```

`create-project` writes `.env`, generates the key and migrates a SQLite database. To use another database, set it in `.env` and run `php artisan cosmos:install`.

Before deploying, set `APP_URL` (e-mail links, the sitemap and canonical URLs are built from it) and `MAIL_*`.

### Storefront

`COSMOS_FRONTEND` in `.env`: `blade` (default, without Node) or `react`. To switch to React, set it and run `npm install && npm run build`.

The home page is a route in `routes/web.php` rendering the `home_index_index` layout handle; replace or remove it (for example when you install the CMS).

## Updating and Deployment

```bash
composer update slpxxv/cosmos-framework                 # locally: get a newer core, then commit composer.lock
composer install --no-dev --optimize-autoloader        # on the server
npm ci && npm run build                                # React only
php artisan cosmos:upgrade      # migrations, cache, static files
php artisan optimize          # configuration, routes, views and module manifests
```

The core is a Composer dependency, so a newer version never touches your files. Keep your own code in `modules/<Vendor>/` and `themes/<area>/<Vendor>/`, and change core behaviour with a module (layouts, `etc/di.php`, events) or a theme – updates then cause no conflicts.

## Performance

Keep the cache out of the database: see [Cache Store](cache.md#cache-store).

The web server must compress responses and set a long `Cache-Control` for `/build/` and `/static/`:

```nginx
gzip on;
gzip_types text/css application/javascript application/json;
location ~ ^/(build|static)/ { expires 1y; add_header Cache-Control "public, immutable"; }
```
