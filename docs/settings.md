# Settings

`etc/settings.php`:

```php
return [
    'tabs' => ['blog' => ['label' => 'Blog', 'sort' => 30]],
    'sections' => [
        'blog' => [
            'label' => 'Blog', 'tab' => 'blog', 'sort' => 10, 'acl' => 'Acme_Blog::settings',
            'groups' => [
                'general' => [
                    'label' => 'General', 'sort' => 10,
                    'fields' => [
                        'enabled'  => ['label' => 'Enabled', 'type' => 'toggle', 'sort' => 10],
                        'per_page' => ['label' => 'Posts per page', 'type' => 'number', 'rules' => ['integer', 'min:1'],
                                       'depends' => ['enabled' => '1']],
                        'layout'   => ['label' => 'Layout', 'type' => 'select', 'source' => LayoutOptions::class],
                        'api_key'  => ['label' => 'API key', 'type' => 'password'],   // encrypted
                    ],
                ],
            ],
        ],
    ],
];
```

Types: `text textarea number email url select multiselect radios toggle password`. `source` – a `Cosmos\Framework\Config\OptionSource` class. `processor` – custom conversion on save/read (`Cosmos\Config\Domain\Source\ValueProcessor`). `rules` – Laravel validation rules (strings only, because the structure is cached). Default values go in `etc/config.php`; `config/cosmos.php → settings` overrides them per environment.

Reading:

```php
public function __construct(private ScopeConfig $config) {}   // Cosmos\Framework\Config\ScopeConfig

$this->config->getValue('blog/general/per_page');
$this->config->isSetFlag('blog/general/enabled');
```

Order: scope value → `default` scope → `config/cosmos.php` → `etc/config.php`. The storage supports scopes (`scope`, `scope_id`); the admin panel edits the `default` scope. Saving dispatches the `SettingsSaved` event.

```bash
php artisan cosmos:config:show general/
php artisan cosmos:config:set blog/general/per_page 20
php artisan cosmos:config:set blog/general/per_page --unset
```
