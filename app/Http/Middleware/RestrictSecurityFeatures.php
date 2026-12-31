<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Las rutas de doble factor y passkeys las registra Fortify para cualquier cuenta. Aquí se
 * limita por rol: ocultar el botón en la pantalla no alcanza.
 */
class RestrictSecurityFeatures
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user !== null) {
            abort_if($request->routeIs('two-factor.enable', 'two-factor.confirm') && ! $user->allowsTwoFactor(), 403);
            abort_if($request->routeIs('two-factor.setup') && ! $user->requiresTwoFactor(), 403);
            abort_if($request->routeIs('two-factor.disable') && $user->requiresTwoFactor(), 403);
            abort_if($request->routeIs('passkey.registration-options', 'passkey.store') && ! $user->allowsPasskeys(), 403);
        }

        return $next($request);
    }
}
