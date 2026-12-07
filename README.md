# Cosmos

Modułowa baza aplikacji na Laravelu 13 (PHP 8.4): moduły w stylu DDD, ustawienia systemowe, motywy z dziedziczeniem i layouty XML.

## Start

```bash
composer setup                      # zależności, .env, klucz, migracje
php artisan db:seed                 # konto deweloperskie: admin@cosmos.test / cosmos123
php artisan serve                   # panel: /admin
```

Konto produkcyjne: `php artisan cosmos:admin:create email@firma.pl --name="Imię Nazwisko"`.

## Struktura

```
src/Framework/          rdzeń: moduły, cache, widok (motywy, layouty, bloki), kontrakty
modules/<Vendor>/<Module>/
themes/<area>/<Vendor>/<theme>/   area = admin | frontend
config/cosmos.php       ścieżki, prefiks panelu (COSMOS_ADMIN_PATH), szablon root
config/modules.php      włączone/wyłączone moduły (zapisywane przez CLI)
```

Moduły w repo:

| Moduł | Zadanie |
|---|---|
| `Cosmos_Theme` | szablon root, page layouty frontendu, sekcja ustawień *Design* |
| `Cosmos_Backend` | panel: logowanie, menu, dashboard, Grid, cache, lista modułów |
| `Cosmos_Config` | ustawienia: przechowywanie, struktura, ekran w panelu, CLI |
| `Cosmos_User` | administratorzy, role, ACL |
| `Cosmos_Home` | strona główna – przykład modułu tylko z warstwą UI |

## Moduł

```bash
php artisan cosmos:make:module Acme_Blog --depends=Cosmos_Theme
```

```
modules/Acme/Blog/
├── module.json                 nazwa, wersja, sequence, providers
├── Domain/                     encje, value objects, interfejsy repozytoriów, zdarzenia – czysty PHP
├── Application/                przypadki użycia (Save…, Delete…), DTO, źródła opcji
├── Infrastructure/
│   ├── Persistence/            modele Eloquent + implementacje repozytoriów
│   ├── Database/Migrations/    ładowane automatycznie
│   └── Provider/               opcjonalne service providery (module.json → providers)
├── UI/
│   ├── Http/Controllers/       zwracają Page (widok) albo redirect
│   ├── Block/                  bloki layoutu
│   ├── Grid/                   definicje list w panelu
│   └── Console/                komendy
├── etc/                        deklaracje zbierane ze wszystkich modułów (opis niżej)
├── routes/                     web.php, admin.php, api.php
├── view/<area>/                layout/, page_layout/, templates/, web/  (area: base | frontend | admin)
├── i18n/                       tłumaczenia (JSON + namespace Vendor_Module)
└── Tests/                      uruchamiane przez phpunit (suite „Modules”)
```

**Zasady warstw.** `Domain` nie zależy od Laravela ani od innych warstw. Zapis zawsze idzie przez `Application` (przypadek użycia waliduje reguły domeny i zapisuje przez interfejs repozytorium). Odczyt na potrzeby UI (gridy, widżety) może czytać `Infrastructure` bezpośrednio. Moduły komunikują się przez kontrakty (`src/Framework/...`, interfejsy w `Domain`) i zdarzenia.

### module.json

```json
{
    "name": "Acme_Blog",
    "version": "1.0.0",
    "sequence": ["Cosmos_Backend"],
    "providers": ["Acme\\Blog\\Infrastructure\\Provider\\BlogServiceProvider"]
}
```

`sequence` – moduły, które muszą być włączone i załadowane wcześniej. Kolejność ładowania decyduje o scalaniu `etc/*.php` i layoutów: późniejszy moduł nadpisuje/rozszerza wcześniejszy. Namespace = `Vendor\Module`, autoload rejestrowany automatycznie.

```bash
php artisan cosmos:module:status
php artisan cosmos:module:enable Acme_Blog     # potem: php artisan migrate
php artisan cosmos:module:disable Acme_Blog
```

### Pliki etc/

| Plik | Zawartość |
|---|---|
| `di.php` | `['singletons' => [Interfejs::class => Implementacja::class], 'bindings' => [...]]` |
| `events.php` | `[Zdarzenie::class => [Listener::class]]` |
| `commands.php` | lista klas komend |
| `config.php` | wartości domyślne ustawień: `'sekcja/grupa/pole' => wartość` |
| `settings.php` | struktura ekranu ustawień (zakładki → sekcje → grupy → pola) |
| `acl.php` | drzewo zasobów ACL |
| `menu.php` | pozycje menu panelu |
| `cache.php` | własne typy cache |

### Trasy

`routes/web.php` – middleware `web`. `routes/admin.php` – prefiks `/admin`, nazwy `admin.*`, middleware `web` + `admin` (logowanie, area). Dostęp do strony: `->middleware('acl:Acme_Blog::posts')`.

## System szablonów

Strona to zestaw **uchwytów layoutu** (handles). Kontroler zwraca `Page`:

```php
return Page::make('blog_post_view')->title($post->title)->with('post', $post);
// w panelu: AdminPage::make('blog_post_index', __('Posts'), 'Acme_Blog::posts')  // trzeci argument = aktywne menu
```

Ładowane są uchwyty `default` + podane. Dla każdego zbierane są pliki `<handle>.xml` w kolejności: moduły (`view/base`, potem `view/<area>`), następnie motywy od najstarszego przodka do aktywnego. Wszystko jest scalane, więc moduł lub motyw może dodawać, zmieniać, przenosić i usuwać elementy innych modułów.

```xml
<?xml version="1.0"?>
<layout layout="1column">                          <!-- page layout: empty | 1column | 2columns-left | admin-* -->
    <update handle="blog_common"/>                  <!-- dołącza inny uchwyt -->
    <head>
        <title>Blog</title>
        <css src="Acme_Blog::css/blog.css"/>        <!-- view/<area>/web/css/blog.css -->
        <script src="Acme_Blog::js/blog.js" defer="defer"/>
    </head>
    <body><attribute name="class" value="blog"/></body>

    <referenceContainer name="content">
        <block name="blog.post" class="Acme\Blog\UI\Block\Post" template="Acme_Blog::post/view" ifconfig="blog/general/enabled">
            <arguments>
                <argument name="title" type="string" translate="true">Post</argument>
                <argument name="limit" type="number">5</argument>
                <argument name="view_model" type="object">Acme\Blog\UI\ViewModel\PostView</argument>
                <argument name="back_url" type="url" route="blog.index"/>
                <argument name="site" type="config">general/site/name</argument>
            </arguments>
            <block name="blog.post.meta" as="meta" template="Acme_Blog::post/meta"/>
        </block>
        <container name="blog.sidebar" htmlTag="aside" htmlClass="sidebar" after="blog.post"/>
    </referenceContainer>

    <referenceBlock name="blog.post"><arguments><argument name="limit" type="number">10</argument></arguments></referenceBlock>
    <referenceBlock name="copyright" remove="true"/>
    <move element="blog.sidebar" destination="sidebar" before="-"/>
</layout>
```

- **Kontenery** grupują elementy (opcjonalnie `htmlTag`, `htmlClass`, `htmlId`); puste nie renderują się.
- **Bloki**: klasa dziedzicząca po `Cosmos\Framework\View\Element\AbstractBlock`; domyślnie `Template`. Atrybuty `acl="…"` i `ifconfig="…"` warunkują wyświetlenie.
- **Kolejność**: `before`/`after` = nazwa sąsiada lub `-` (pierwszy/ostatni).
- **Szablon** (Blade) dostaje `$block` i każdy argument jako zmienną. `@child('meta')` renderuje dziecko po aliasie, `@child('')` wszystkie; `$block->pageData('post')` – dane z `Page::with()`.
- **Zmiana layoutu w kontrolerze**: `->tap(fn (Layout $l) => $l->getBlock('x')?->setData(...))`.

### Motywy i fallback

```
themes/frontend/Cosmos/orbit/
├── theme.json                       {"title": "Orbit", "parent": "Cosmos/blank"}
├── web/css/orbit.css                pliki motywu:  <css src="css/orbit.css"/>
└── Cosmos_Theme/                    nadpisania dla modułu
    ├── layout/default.xml           rozszerza layout modułu
    ├── templates/html/footer.blade.php
    └── web/...
```

Szablon `Vendor_Module::ścieżka` jest szukany: aktywny motyw → motywy nadrzędne → `view/<area>/templates` modułu → `view/base/templates`. Tak samo pliki statyczne. Aktywny motyw: *System → Settings → Design* (`design/theme/frontend|admin`).

Pliki statyczne w trybie deweloperskim serwuje trasa `/static/...`; na produkcji `php artisan cosmos:static:deploy` kopiuje je do `public/static` (z wersją w URL).

Podgląd struktury strony: *Settings → Developer → Template hints* – każdy blok dostaje ramkę z nazwą i ścieżką szablonu.

## Ustawienia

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
                        'api_key'  => ['label' => 'API key', 'type' => 'password'],   // szyfrowane
                    ],
                ],
            ],
        ],
    ],
];
```

Typy: `text textarea number email url select multiselect radios toggle password`. `source` – klasa `Cosmos\Framework\Config\OptionSource`. `processor` – własna konwersja zapisu/odczytu (`Cosmos\Config\Domain\Source\ValueProcessor`). `rules` – reguły walidacji Laravela (tylko stringi, struktura jest cache'owana). Domyślne wartości w `etc/config.php`; `config/cosmos.php → settings` nadpisuje je dla środowiska.

Odczyt:

```php
public function __construct(private ScopeConfig $config) {}   // Cosmos\Framework\Config\ScopeConfig

$this->config->getValue('blog/general/per_page');
$this->config->isSetFlag('blog/general/enabled');
```

Kolejność: wartość zakresu → zakres `default` → `config/cosmos.php` → `etc/config.php`. Magazyn obsługuje zakresy (`scope`, `scope_id`), panel edytuje zakres `default`. Zapis wysyła zdarzenie `SettingsSaved`.

```bash
php artisan cosmos:config:show general/
php artisan cosmos:config:set blog/general/per_page 20
php artisan cosmos:config:set blog/general/per_page --unset
```

## Panel: menu, ACL, listy

```php
// etc/acl.php
return ['Cosmos_Backend::system' => ['children' => [
    'Acme_Blog::posts' => ['label' => 'Posts', 'sort' => 10],
]]];

// etc/menu.php – poziom 1: pasek boczny, poziom 2 bez trasy: nagłówek grupy w panelu, poziom 3: link
return [
    'Acme_Blog::blog'  => ['title' => 'Blog', 'icon' => 'content', 'sort' => 50, 'acl' => null],
    'Acme_Blog::posts' => ['title' => 'Posts', 'parent' => 'Acme_Blog::blog', 'route' => 'admin.blog.posts.index'],
];
```

Pozycje menu i bloki z `acl` są ukrywane, gdy rola użytkownika nie ma zasobu (domyślnie `acl` = id pozycji).

Lista w panelu = klasa `GridDefinition` + blok `Grid`:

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

```xml
<block name="posts.grid" class="Cosmos\Backend\UI\Block\Widget\Grid">
    <arguments><argument name="grid" type="object">Acme\Blog\UI\Grid\PostsGrid</argument></arguments>
</block>
```

Przyciski akcji strony: blok `Cosmos\Backend\UI\Block\Widget\Button` w kontenerze `page.actions` (argumenty: `label`, `variant`, `route`/`url`, `form`, `method`, `confirm`). Komunikaty po przekierowaniu: `Cosmos\Backend\Application\Service\Messages`.

## Cache

Typy: `config`, `layout`, `structure` (+ z `etc/cache.php`). W kodzie: `CacheManager::remember('typ', 'klucz', fn () => ...)`.

```bash
php artisan cosmos:cache:status
php artisan cosmos:cache:flush [typ…]
php artisan cosmos:cache:toggle off layout     # wygodne przy pracy nad layoutami
```

Po zmianie `etc/*.php` lub plików layoutu wyczyść cache (`structure`, `layout`) albo wyłącz te typy lokalnie.

## Testy

```bash
php artisan test
```

Testy frameworka: `tests/`, testy modułów: `modules/*/*/Tests`.
