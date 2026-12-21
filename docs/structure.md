# Project Structure

```
app/                    application code following Laravel conventions
modules/<Vendor>/       project modules
themes/                 project themes: themes/<area>/<Vendor>/<theme>/, area = admin | frontend
resources/js/           app.tsx and ssr.tsx, the React entry points
config/cosmos.php       Cosmos configuration
config/modules.php      enabled/disabled modules (written by the CLI)
```

The core is the `slpxxv/cosmos-framework` package. Do not edit it in `vendor/`:

```
vendor/slpxxv/cosmos-framework/
├── src/Framework/      kernel: modules, cache, view, page cache, segments, scheduler, frontend
├── modules/Cosmos/     core modules
├── themes/             core themes
└── resources/          React runtime and Vite plugin
```

A module can also be shipped as a Composer package: `"type": "cosmos-module"`, a `module.json` with a `name` field in the package root and PSR-4 autoloading for `Vendor\\Module\\`.

Core modules:

| Module | Purpose |
|---|---|
| `Cosmos_Theme` | root template, frontend page layouts, the *Design* settings section |
| `Cosmos_Backend` | admin panel: login, menu, dashboard, Grid, cache, module list |
| `Cosmos_Config` | settings: storage, structure, admin screen, CLI |
| `Cosmos_User` | administrators, roles, ACL |
| `Cosmos_UrlRewrite` | friendly URLs and redirects |
| `Cosmos_Media` | file library, image resizing |
| `Cosmos_Seo` | sitemap.xml, robots.txt, canonical URLs |
| `Cosmos_Email` | e-mail templates |

Packages installed separately:

| Package | Purpose |
|---|---|
| `slpxxv/cosmos-cms` | content pages and blocks, home page |
| `slpxxv/cosmos-customer` | customers, groups, storefront login and password reset, segments for the full page cache |

```bash
composer config repositories.cosmos-cms vcs git@github.com:slpxxv/cosmos-cms.git
composer require slpxxv/cosmos-cms:dev-main --prefer-source   # private repository: fetched over SSH
php artisan cosmos:upgrade && npm run build
```
