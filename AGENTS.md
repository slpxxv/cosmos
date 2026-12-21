# Cosmos

Skeleton of a modular Laravel application (`slpxxv/cosmos`, type `project`). The core (kernel, core modules, themes, React runtime) is the `slpxxv/cosmos-framework` package in `vendor/slpxxv/cosmos-framework`; optional features are `cosmos-module` packages.

## Stack

| Area | Used |
|---|---|
| Language | PHP 8.4, `declare(strict_types=1)` |
| Framework | Laravel 13 (13.48), Blade |
| Storefront | Blade, or Inertia 3 + React 19 + TypeScript with SSR (Vite 8). Admin is Blade only |
| Tests | PHPUnit 12, SQLite in memory; module tests run on Orchestra Testbench 11 |
| Style | Laravel Pint |
| Layouts | JSON (`vendor/slpxxv/cosmos-framework/src/Framework/View/Layout/layout.schema.json`) |

## Commands

```bash
composer check                              # lint + all tests: run before reporting a change as done
composer test                               # tests/ and modules/*/*/Tests
vendor/bin/phpunit --filter InstallationTest # one class or method
vendor/bin/pint                             # fix style
php artisan cosmos:upgrade                  # after changes to etc/, layouts or migrations
npm run build                               # after .tsx changes; then restart php artisan inertia:start-ssr
```

## Finding your way

A code graph lives in `graphify-out/` (not committed). For "how does X connect to Y" or "what uses X":

```bash
graphify query "how is the full page cache invalidated"
graphify explain "CacheManager"
graphify path "UrlRewriter" "CachePage"
graphify update .        # after code changes; local, no tokens. Creates the graph when missing
```

The graph covers PHP and TypeScript symbols, not the arrays in `etc/*.php`, layout JSON or Blade templates: search those with `grep`.

| Path | Content |
|---|---|
| `app/`, `routes/`, `config/` | the Laravel application itself |
| `modules/<Vendor>/`, `themes/<area>/<Vendor>/` | project modules and themes |
| `resources/js/{app,ssr}.tsx` | React entry points |
| `vendor/slpxxv/cosmos-framework/` | the core: `src/Framework`, `modules/Cosmos`, `themes`, `resources` |

Never edit `vendor/`. A change to the core is made in the `slpxxv/cosmos-framework` repository (locally `../cosmos-framework`). Packages live in their own repositories: `slpxxv/cosmos-customer` (customers), `slpxxv/cosmos-cms` (pages and blocks).

## Skills

- `extend-cosmos`: add a module, admin screen, setting, e-mail, scheduled task, cached page…
- `release`: publish a version.

## Where things go

- Project code: `app/`, `modules/<Vendor>/`, `themes/<area>/<Vendor>/`. Reusable optional feature: a `cosmos-module` package (`cosmos:make:module Vendor_Name --package`). Feature needed by every application: the core repository.
- Layers: `Domain` (plain PHP, no Laravel) → `Application` (use cases, all writes) → `Infrastructure` (Eloquent, migrations) → `UI` (controllers, blocks, grids). Entities have `snapshot()` / `fromSnapshot()`.
- Modules extend each other through `etc/*.php`, layouts and events, not by editing each other. `module.json` `sequence` must list every module used.
- A block with a React component needs both the Blade template and the `.tsx`: applications run either renderer.
- Cached pages (`Page::cacheable()`) hold no personal data and no CSRF token.
- Links in e-mails, sitemap and canonical come from `APP_URL`, never from the request host.

## Tests

`tests/Feature/InstallationTest.php` boots the real application; module tests live in `modules/<Vendor>/<Name>/Tests`. `phpunit.xml` pins env values so that a local `.env` cannot change results.

## Conventions

- Code and UI strings (`__()`) in English; README and `docs/` in English.
- No comments in code. Docblocks only for types that PHP cannot express.
- New extension points go to `docs/`.
- Commit and push only when asked. Never force push `main`.
