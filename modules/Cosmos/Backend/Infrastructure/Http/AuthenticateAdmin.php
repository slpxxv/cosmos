<?php

declare(strict_types=1);

namespace Cosmos\Backend\Infrastructure\Http;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Requires an active admin session for every admin route except those that
 * opt out with ->withoutMiddleware(AuthenticateAdmin::class).
 */
final class AuthenticateAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $guard = auth()->guard('admin');
        $user = $guard->user();

        if ($user === null || ! $user->is_active) {
            if ($user !== null) {
                $guard->logout();
            }

            return $request->expectsJson()
                ? response()->json(['message' => 'Unauthenticated.'], 401)
                : redirect()->guest(route('admin.login'));
        }

        auth()->shouldUse('admin');
        if ($user->locale) {
            app()->setLocale($user->locale);
        }

        return $next($request);
    }
}
