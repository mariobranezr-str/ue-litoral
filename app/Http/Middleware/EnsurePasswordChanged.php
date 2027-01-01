<?php

namespace App\Http\Middleware;

use App\Support\Demo;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordChanged
{
    /**
     * Rutas abiertas mientras la cuenta conserve la contraseña que le entregó el colegio.
     */
    private const ALLOWED = ['home', 'logout', 'initial-password.*'];

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Demo::enabled() || ! $request->user()?->must_change_password || $request->routeIs(self::ALLOWED)) {
            return $next($request);
        }

        abort_if($request->expectsJson(), 403);

        return to_route('initial-password.edit');
    }
}
