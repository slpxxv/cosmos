<?php

declare(strict_types=1);

namespace Cosmos\Framework\Console;

use Cosmos\Framework\Module\ModuleRegistry;
use Illuminate\Console\Command;

final class ModuleDisableCommand extends Command
{
    protected $signature = 'cosmos:module:disable {modules* : Module names, e.g. Cosmos_Config}';

    protected $description = 'Disable one or more modules';

    public function handle(ModuleRegistry $registry): int
    {
        $names = $this->argument('modules');

        foreach ($names as $name) {
            if (! $registry->has($name)) {
                $this->error("Unknown module {$name}.");

                return self::FAILURE;
            }
            $blocking = array_filter(
                $registry->dependentsOf($name),
                fn (string $dependent) => $registry->isEnabled($dependent) && ! in_array($dependent, $names, true),
            );
            if ($blocking !== []) {
                $this->error("{$name} is required by: ".implode(', ', $blocking));

                return self::FAILURE;
            }
        }

        $registry->state()->write(array_fill_keys($names, false));
        $this->info('Disabled: '.implode(', ', $names));

        return self::SUCCESS;
    }
}
