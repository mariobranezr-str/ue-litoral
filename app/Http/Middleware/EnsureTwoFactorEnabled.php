<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorEnabled
{
    /**
     * Rutas abiertas mientras falte activar el doble factor: solo las que sirven para activarlo.
     */
    private const ALLOWED = [
        'home',
        'logout',
        'initial-password.*',
        'password.confirm',
        'password.confirm.store',
        'password.confirmation',
        'two-factor.*',
    ];

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null
            || ! $user->requiresTwoFactor()
            || $user->hasEnabledTwoFactorAuthentication()
            || $request->routeIs(self::ALLOWED)) {
            return $next($request);
        }

        abort_if($request->expectsJson(), 403);

        return to_route('two-factor.setup');
    }
}
