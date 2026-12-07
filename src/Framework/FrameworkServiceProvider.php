<?php

declare(strict_types=1);

namespace Cosmos\Framework;

use Cosmos\Framework\Acl\AllowAll;
use Cosmos\Framework\Acl\Authorization;
use Cosmos\Framework\Cache\CacheManager;
use Cosmos\Framework\Config\ScopeConfig;
use Cosmos\Framework\Config\StaticScopeConfig;
use Cosmos\Framework\Module\ModuleRegistry;
use Cosmos\Framework\Module\ModuleServiceProvider;
use Cosmos\Framework\View\ViewServiceProvider;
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
        Console\CacheStatusCommand::class,
        Console\CacheFlushCommand::class,
        Console\CacheToggleCommand::class,
        Console\StaticDeployCommand::class,
    ];

    public function register(): void
    {
        // The "admin" middleware group is filled by the backend module; it must exist
        // before module routes reference it.
        $this->app->make(Router::class)->middlewareGroup('admin', []);

        $this->app->singletonIf(ScopeConfig::class, StaticScopeConfig::class);
        $this->app->singletonIf(Authorization::class, AllowAll::class);

        $this->app->register(ViewServiceProvider::class);
        $this->app->register(ModuleServiceProvider::class);

        $this->app->singleton(CacheManager::class, fn ($app) => new CacheManager(
            $app['cache']->store(),
            $app->make(ModuleRegistry::class),
            $app->storagePath('framework/cosmos-cache.json'),
        ));
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands(self::COMMANDS);
        }
    }
}
