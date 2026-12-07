<?php

declare(strict_types=1);

namespace Cosmos\Framework;

use Cosmos\Framework\Module\ModuleServiceProvider;
use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;

/**
 * Entry point of the Cosmos framework layer.
 */
final class FrameworkServiceProvider extends ServiceProvider
{
    /** @var list<class-string> */
    private const array COMMANDS = [
        Console\ModuleStatusCommand::class,
        Console\ModuleEnableCommand::class,
        Console\ModuleDisableCommand::class,
        Console\MakeModuleCommand::class,
    ];

    public function register(): void
    {
        // The "admin" middleware group is filled by the backend module; it must exist
        // before module routes reference it.
        $this->app->make(Router::class)->middlewareGroup('admin', []);

        $this->app->register(ModuleServiceProvider::class);
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands(self::COMMANDS);
        }
    }
}
