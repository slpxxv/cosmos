# Modules

## Creating a Module

```bash
php artisan cosmos:make:module Acme_Blog --depends=Cosmos_Theme
```

```
modules/Acme/Blog/
├── module.json                 name, version, sequence, providers
├── Domain/                     entities, value objects, repository interfaces, events – plain PHP
├── Application/                use cases (Save…, Delete…), DTOs, option sources
├── Infrastructure/
│   ├── Persistence/            Eloquent models + repository implementations
│   ├── Database/Migrations/    loaded automatically
│   └── Provider/               optional service providers (module.json → providers)
├── UI/
│   ├── Http/Controllers/       return Page (a view) or a redirect
│   ├── Block/                  layout blocks
│   ├── Grid/                   admin grid definitions
│   └── Console/                commands
├── etc/                        declarations collected from all modules (see below)
├── routes/                     web.php, admin.php, api.php
├── view/<area>/                layout/, page_layout/, templates/, web/  (area: base | frontend | admin)
├── i18n/                       translations (JSON + the Vendor_Module namespace)
└── Tests/                      run by phpunit (the "Modules" suite)
```

**Entities** have `snapshot()` and `fromSnapshot()`: repositories save and restore the whole state with this pair, and rules are checked only on changes.

**Layer rules.** `Domain` depends neither on Laravel nor on other layers. Writes always go through `Application` (a use case validates domain rules and saves through a repository interface). Reads for the UI (grids, widgets) may use `Infrastructure` directly. Modules communicate through contracts (`src/Framework/...`, interfaces in `Domain`) and events.

### module.json

```json
{
    "name": "Acme_Blog",
    "version": "1.0.0",
    "sequence": ["Cosmos_Backend"],
    "providers": ["Acme\\Blog\\Infrastructure\\Provider\\BlogServiceProvider"]
}
```

`sequence` – modules that must be enabled and loaded earlier. The load order decides how `etc/*.php` and layouts are merged: a later module overrides/extends an earlier one. The namespace is `Vendor\Module`, and autoloading is registered automatically.

```bash
php artisan cosmos:module:status
php artisan cosmos:module:enable Acme_Blog     # then: php artisan migrate
php artisan cosmos:module:disable Acme_Blog
```

### etc/ Files

| File | Content |
|---|---|
| `di.php` | `['singletons' => [Interface::class => Implementation::class], 'bindings' => [...]]` |
| `events.php` | `[Event::class => [Listener::class]]` |
| `commands.php` | list of command classes |
| `config.php` | default setting values: `'section/group/field' => value` |
| `settings.php` | structure of the settings screen (tabs → sections → groups → fields) |
| `acl.php` | ACL resource tree |
| `menu.php` | admin menu items |
| `cache.php` | custom cache types |
| `schedule.php` | recurring tasks: `'Vendor_Module::id' => ['command' or 'job', 'cron']` |

### Routes

`routes/web.php` – `web` middleware. `routes/admin.php` – `/admin` prefix, `admin.*` names, `web` + `admin` middleware (authentication, area). Page access: `->middleware('acl:Acme_Blog::posts')`.

## Module Packages

```bash
php artisan cosmos:make:module Acme_Blog --package=../packages   # composer.json, test, phpunit.xml
cd ../packages/acme-blog && composer install && composer test
```

A package test extends `Cosmos\Framework\Testing\TestCase`. Declare npm packages in `module.json` (`"npm": {"dayjs": "^1.11"}`); in the project, `php artisan cosmos:frontend:deps` adds them to `package.json`, then run `npm install && npm run build`.
