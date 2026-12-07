<?php

declare(strict_types=1);

namespace Cosmos\User\Infrastructure\Provider;

use Cosmos\User\Infrastructure\Http\AuthorizeAcl;
use Cosmos\User\Infrastructure\Persistence\AdminUserRecord;
use Illuminate\Auth\Events\Login;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

/**
 * Registers the "admin" guard and the "acl" route middleware.
 */
final class UserServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $config = $this->app['config'];
        $config->set('auth.guards.admin', ['driver' => 'session', 'provider' => 'admin_users']);
        $config->set('auth.providers.admin_users', ['driver' => 'eloquent', 'model' => AdminUserRecord::class]);
    }

    public function boot(Router $router): void
    {
        $router->aliasMiddleware('acl', AuthorizeAcl::class);

        Event::listen(Login::class, function (Login $event): void {
            if ($event->guard === 'admin' && $event->user instanceof AdminUserRecord) {
                $event->user->forceFill(['last_login_at' => now()])->saveQuietly();
            }
        });
    }
}
