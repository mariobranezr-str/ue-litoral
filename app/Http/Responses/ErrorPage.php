<?php

namespace App\Http\Responses;

use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

/**
 * Páginas de error con el diseño del colegio y una salida hacia el panel.
 */
class ErrorPage
{
    public static function replace(Response $response, Request $request): Response
    {
        $status = $response->getStatusCode();

        // Con APP_DEBUG se conserva el detalle de los errores del servidor.
        $handled = in_array($status, [403, 404], true)
            || (in_array($status, [500, 503], true) && ! config('app.debug'));

        if (! $handled || ($request->expectsJson() && ! $request->hasHeader('X-Inertia'))) {
            return $response;
        }

        // El error puede ocurrir antes de que el middleware comparta estos datos.
        Inertia::share([
            ...app(HandleInertiaRequests::class)->share($request),
            'translations' => trans('ui'),
        ]);

        return Inertia::render('error', ['status' => $status])
            ->toResponse($request)
            ->setStatusCode($status);
    }
}
