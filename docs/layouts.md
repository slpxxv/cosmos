# Templating System

A page is a set of **layout handles**. A controller returns a `Page`:

```php
return Page::make('blog_post_view')->title($post->title)->with('post', $post);
// in the admin panel: AdminPage::make('blog_post_index', __('Posts'), 'Acme_Blog::posts')  // third argument = active menu
```

The `default` handle and the given ones are loaded. For each, the `<handle>.json` files are collected in this order: modules (`view/base`, then `view/<area>`), then themes from the oldest ancestor to the active one. The files are applied one after another, so a module or theme can add, change, move and remove elements of other modules.

```json
{
    "layout": "1column",
    "update": ["blog_common"],
    "head": {
        "title": "Blog",
        "css": ["Acme_Blog::css/blog.css"],
        "scripts": [{"src": "Acme_Blog::js/blog.js", "defer": true}]
    },
    "body": {"class": "blog"},
    "into": {
        "content": [
            {
                "block": "blog.post",
                "class": "Acme\\Blog\\UI\\Block\\Post",
                "template": "Acme_Blog::post/view",
                "ifconfig": "blog/general/enabled",
                "args": {
                    "title": {"$t": "Post"},
                    "limit": 5,
                    "view_model": {"$object": "Acme\\Blog\\UI\\ViewModel\\PostView"},
                    "back_url": {"$url": "blog.index"},
                    "site": {"$config": "general/site/name"}
                },
                "children": [
                    {"block": "blog.post.meta", "as": "meta", "template": "Acme_Blog::post/meta"}
                ]
            },
            {"container": "blog.aside", "html": {"tag": "aside", "class": "aside"}, "after": "blog.post"}
        ]
    },
    "set": {"blog.post": {"args": {"limit": 10}}},
    "move": [{"element": "blog.aside", "to": "sidebar", "before": "-"}],
    "remove": ["copyright"]
}
```

| Key | Meaning |
|---|---|
| `layout` | page layout from `page_layout/<name>.json` (`empty`, `1column`, `2columns-left`, `admin-*`); the last one wins |
| `update` | handles loaded before this file |
| `head`, `body` | title, CSS, scripts, meta, `remove` for assets; `<body>` classes |
| `structure` | root elements (used in page layouts) |
| `into` | adds elements to an existing container/block |
| `set` | changes an existing element: `template`, `class`, `args` (merged), `html`, `before`, `after`, `display` |
| `move`, `remove` | applied at the end, after all files |

- **Container** `{"container": "name", "html": {"tag", "class", "id"}, "children": [...]}` – an empty one is not rendered (unless `renderEmpty`).
- **Block** `{"block": "name", "class", "template", "args", "children"}` – the class extends `AbstractBlock`, `Template` by default. `acl` and `ifconfig` control visibility.
- **Arguments** are plain JSON values; the objects `{"$t"}`, `{"$object"}`, `{"$config"}`, `{"$url", "params"}` are resolved during rendering.
- **Order**: `before`/`after` = the name of a sibling or `-` (first/last).
- **Validation**: an unknown key throws an exception naming the file. Schema for editors: `vendor/slpxxv/cosmos-framework/src/Framework/View/Layout/layout.schema.json` (wired up in VS Code by `.vscode/settings.json`).
- A **template** (Blade) receives `$block` and every argument as a variable. `@child('meta')` renders a child by alias, `@child('')` renders all; `$block->pageData('post')` – data from `Page::with()`.
- **Changing the layout in a controller**: `->tap(fn (Layout $l) => $l->getBlock('x')?->setData(...))`.

## Themes and Fallback

```
themes/frontend/Cosmos/orbit/
├── theme.json                       {"title": "Orbit", "parent": "Cosmos/blank"}
├── web/css/orbit.css                theme files:  "css": ["css/orbit.css"]
└── Cosmos_Theme/                    overrides for a module
    ├── layout/default.json          extends the module layout
    ├── templates/html/footer.blade.php
    └── web/...
```

A `Vendor_Module::path` template is looked up in: the active theme → parent themes → the module's `view/<area>/templates` → `view/base/templates`. Static files work the same way. The active theme: *System → Settings → Design* (`design/theme/frontend|admin`).

In development, static files are served by the `/static/...` route; in production `php artisan cosmos:static:deploy` copies them to `public/static` (with a version in the URL).

To preview the page structure: *Settings → Developer → Template hints* – every block gets a frame with its name and template path.
