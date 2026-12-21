# Admin Panel

## Menu, ACL, Grids

```php
// etc/acl.php
return ['Cosmos_Backend::system' => ['children' => [
    'Acme_Blog::posts' => ['label' => 'Posts', 'sort' => 10],
]]];

// etc/menu.php – level 1: navigation item, level 2 without a route: group heading in the dropdown section, level 3: link
return [
    'Acme_Blog::blog'  => ['title' => 'Blog', 'icon' => 'content', 'sort' => 50, 'acl' => null],
    'Acme_Blog::posts' => ['title' => 'Posts', 'parent' => 'Acme_Blog::blog', 'route' => 'admin.blog.posts.index'],
];
```

Menu items and blocks with `acl` are hidden when the user's role lacks the resource (by default `acl` = the item id).

An admin list is a `GridDefinition` class + a `Grid` block:

```php
final class PostsGrid extends GridDefinition
{
    public function query(): Builder { return PostRecord::query(); }
    public function columns(): array
    {
        return [
            Column::make('title', __('Title'))->sortable()->filter(),
            Column::make('status', __('Status'))->filter('select', ['1' => 'On', '0' => 'Off'])
                ->badge([1 => ['On', 'ok'], 0 => ['Off', 'off']]),
            Column::make('created_at', __('Created'))->sortable()->datetime(),
        ];
    }
    public function rowUrl(Model $row): ?string { return route('admin.blog.posts.edit', $row); }
}
```

```json
"into": {"content": [{
    "block": "posts.grid",
    "class": "Cosmos\\Backend\\UI\\Block\\Widget\\Grid",
    "args": {"grid": {"$object": "Acme\\Blog\\UI\\Grid\\PostsGrid"}}
}]}
```

Every menu link also appears in the command palette (⌘K / Ctrl+K). A form with the `data-unsaved-guard` attribute shows an "Unsaved changes" bar and warns before leaving the page.

Page action buttons: the `Cosmos\Backend\UI\Block\Widget\Button` block in the `page.actions` container; page subtitle: `Page::with('subtitle', ...)` (arguments: `label`, `variant`, `route`/`url`, `form`, `method`, `confirm`). Messages after a redirect: `Cosmos\Backend\Application\Service\Messages`.

## Forms

A `FormDefinition` class (`fields`, `load`, `save`) + the `Cosmos\Backend\UI\Block\Widget\Form` block; saving goes through `FormHandler::submit()`. Another module adds fields with a `FormExtension` class listed in `etc/forms.php` (`[MediaForm::class => [LicenceFields::class]]`); they are saved in the same transaction. The user and role forms do not use this mechanism yet.
