# Cache

## Cache Types

Types: `config`, `layout`, `structure` (+ those from `etc/cache.php`). In code: `CacheManager::remember('type', 'key', fn () => ...)`.

```bash
php artisan cosmos:cache:status
php artisan cosmos:cache:flush [type…]
php artisan cosmos:cache:toggle off layout     # handy when working on layouts
```

After changing `etc/*.php` or layout files, flush the cache (`structure`, `layout`) or disable these types locally.

## Cache Store

A new project uses `CACHE_STORE=file`. Every request reads the cache several times, and a cached page checks each of its tags, so with `database` even a hit costs a series of queries.

- One server: `file`. The web server, the queue worker and the scheduler must see the same `storage/framework/cache` and be able to write to it: run `artisan` as the user of the web server.
- Several servers or containers: `redis`, or one shared store. With `file` on a disk of its own, each would keep its own copy and miss the flushes of the others. In containers, keep `storage/framework/cache` on a shared volume.
- `database` also works across servers and needs nothing else, at the price above.

An existing project keeps the store set in its `.env`.

The `file` and `database` stores delete an expired entry only when it is read again. `php artisan cosmos:cache:prune` removes the rest; it is scheduled daily (`cosmos_cache_prune` in `cosmos.schedule`), so the [cron entry](schedule.md) is needed.

## Full Page Cache and Segmentation

```php
return Page::make('catalog_category_view')->cacheable();   // optionally cacheable(600)
```

One copy per URL and segment; a hit skips the session, the database and the route middleware, so **mark only pages without personal data**. A page is not stored when there are flash messages or errors, when it contains a CSRF token, when a user of a guard from `page_cache.skip_guards` is logged in, or when the application shares props with `Inertia::share`.

- Tracking parameters (`utm_*`, `gclid`, `fbclid` and others in `page_cache.ignored_parameters`) do not make separate copies, and a page that prints one is not shared. This applies to the Blade renderer only. Server code of a cached page does not see them on a hit; read them in JavaScript.
- Segment: a `SegmentProvider` class listed in `etc/segments.php`; in a layout `"segment": {"customer_group": ["wholesale"]}` (`""` = the default value).
- Visitor data: a `PrivateDataProvider` in `etc/private.php`. The data goes into a cookie readable by JS; in React `<Private name="customer.name"/>`, in Blade `<span data-private="customer.name"></span>`. Do not put secrets there.
- Tags: a page remembers what it was built from – `Page::tag('cms_page:5')`, `AbstractBlock::getCacheTags()` (or the `cache_tags` argument), `PageTags::add()` in a service (add the tag before reading the data). `CacheManager::flushTags('cms_page:5')` removes only those pages; a model with the `FlushesPageCache` trait does this on save by itself (tags `table` and `table:id`).
- Flushing everything: `CacheManager::flush('page')`. Settings, layouts and modules flush it on their own.
- A visitor's segment is refreshed on a request that bypasses the cache: after an admin changes the group, old pages may stay visible until the cookie expires (`session.lifetime`).
