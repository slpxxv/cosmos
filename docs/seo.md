# URLs and SEO

## Friendly URLs

```php
$rewriter->assign('cms_page', $page->id, 'about-us');   // the previous URL becomes a 301
$rewriter->url('cms_page', $page->id);                  // "/about-us"
$rewriter->freePath('about-us');                        // "about-us-2" when taken
$rewriter->remove('cms_page', $page->id);
```

`Cosmos\UrlRewrite\Application\Service\UrlRewriter`. The page is shown by a `UrlHandler` class listed in `etc/url_handlers.php` (`['cms_page' => PageUrlHandler::class]`). The URLs work through `Route::fallback`, so application routes take precedence, and a custom fallback in the project disables them. Manual redirects: *System → Tools → URL rewrites*.

## SEO

**Set `APP_URL`** – sitemap URLs and canonical links are built from it (not from the Host header).

- `/sitemap.xml`: the home page and all friendly URLs. `SitemapFilter` on a `UrlHandler` hides drafts; other pages are added by a `SitemapProvider` from `etc/sitemap.php` (after changing the list, `flushTags('sitemap')`).
- `/robots.txt`: from the *SEO* settings. A `public/robots.txt` file takes precedence – remove it in older projects.
- Canonical: automatic on `cacheable()` pages (without parameters other than `page`); set your own with `Page::canonical($url)`.
