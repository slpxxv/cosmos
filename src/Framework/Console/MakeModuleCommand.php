<?php

declare(strict_types=1);

namespace Cosmos\Framework\Console;

use Cosmos\Framework\Module\ModuleRegistry;
use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;

/**
 * Scaffolds a module with the standard DDD layout.
 */
final class MakeModuleCommand extends Command
{
    protected $signature = 'cosmos:make:module
        {name : Vendor_Module, e.g. Acme_Blog}
        {--depends=* : Modules this one is loaded after}';

    protected $description = 'Create a new module skeleton';

    public function handle(Filesystem $files, ModuleRegistry $registry): int
    {
        $name = (string) $this->argument('name');
        if (! preg_match('/^([A-Z][A-Za-z0-9]*)_([A-Z][A-Za-z0-9]*)$/', $name, $m)) {
            $this->error('Name must look like Vendor_Module (StudlyCase on both sides).');

            return self::FAILURE;
        }

        foreach ($this->option('depends') as $dependency) {
            if (! $registry->has($dependency)) {
                $this->error("Unknown dependency {$dependency}.");

                return self::FAILURE;
            }
        }

        [, $vendor, $module] = $m;
        $path = config('cosmos.modules_path')."/{$vendor}/{$module}";
        if ($files->exists($path)) {
            $this->error("{$path} already exists.");

            return self::FAILURE;
        }

        $namespace = "{$vendor}\\{$module}";

        foreach ([
            'Domain/Model', 'Domain/Repository', 'Domain/Event',
            'Application/Service',
            'Infrastructure/Persistence', 'Infrastructure/Database/Migrations',
            'UI/Http/Controllers', 'UI/Block',
            'etc', 'routes', 'Tests', 'view/frontend/layout', 'view/frontend/templates', 'view/admin/layout', 'view/admin/templates',
        ] as $dir) {
            $files->makeDirectory("{$path}/{$dir}", 0755, true);
            $files->put("{$path}/{$dir}/.gitkeep", '');
        }

        $files->put("{$path}/module.json", json_encode([
            'name' => $name,
            'version' => '1.0.0',
            'description' => '',
            'sequence' => array_values(array_unique([...$this->option('depends')])),
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)."\n");

        $files->put("{$path}/etc/di.php", <<<'PHP'
        <?php

        // Interface => implementation bindings, e.g. Domain repository => Infrastructure repository.
        return [
            'singletons' => [],
            'bindings' => [],
        ];

        PHP);

        $this->scaffoldFrontendPage($files, $path, $name, $namespace, $module);

        $this->info("Module {$name} created in {$path}");

        return self::SUCCESS;
    }

    private function scaffoldFrontendPage(Filesystem $files, string $path, string $name, string $namespace, string $module): void
    {
        $handle = strtolower($module);

        $files->put("{$path}/routes/web.php", <<<PHP
        <?php

        use {$namespace}\\UI\\Http\\Controllers\\IndexController;
        use Illuminate\\Support\\Facades\\Route;

        Route::get('/{$handle}', IndexController::class)->name('{$handle}.index');

        PHP);

        $files->put("{$path}/UI/Http/Controllers/IndexController.php", <<<PHP
        <?php

        declare(strict_types=1);

        namespace {$namespace}\\UI\\Http\\Controllers;

        use Cosmos\\Framework\\View\\Result\\Page;

        final class IndexController
        {
            public function __invoke(): Page
            {
                return Page::make('{$handle}_index_index')->title('{$module}');
            }
        }

        PHP);

        $files->put("{$path}/view/frontend/layout/{$handle}_index_index.xml", <<<XML
        <?xml version="1.0"?>
        <layout layout="1column">
            <referenceContainer name="content">
                <block name="{$handle}.index" template="{$name}::index">
                    <arguments>
                        <argument name="heading" type="string">{$module}</argument>
                    </arguments>
                </block>
            </referenceContainer>
        </layout>

        XML);

        $files->put("{$path}/view/frontend/templates/index.blade.php", <<<'BLADE'
        <section>
            <h1>{{ $heading }}</h1>
        </section>

        BLADE);
    }
}
