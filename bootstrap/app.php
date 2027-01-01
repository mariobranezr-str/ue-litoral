<?php

use App\Http\Middleware\EnsureAccountIsActive;
use App\Http\Middleware\EnsurePasswordChanged;
use App\Http\Middleware\EnsureTwoFactorEnabled;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\RestrictSecurityFeatures;
use App\Http\Responses\ErrorPage;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: ['sidebar_state']);

        // Cambiar la contraseña cierra las sesiones abiertas en otros dispositivos.
        $middleware->authenticateSessions();

        $middleware->web(append: [
            EnsureAccountIsActive::class,
            EnsurePasswordChanged::class,
            EnsureTwoFactorEnabled::class,
            RestrictSecurityFeatures::class,
            // Sin AddLinkHeadersForPreloadedAssets: repite las precargas que ya van en el HTML y las
            // cabeceras no caben en el búfer de Nginx (502).
            HandleInertiaRequests::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Sin esto, Inertia mostraría la página de error dentro de una ventana.
        $exceptions->render(function (ThrottleRequestsException $e, Request $request) {
            if (! $request->hasHeader('X-Inertia')) {
                return null;
            }

            Inertia::flash('toast', ['type' => 'error', 'message' => __('auth.throttle', [
                'seconds' => $e->getHeaders()['Retry-After'] ?? 60,
            ])]);

            return back();
        });

        $exceptions->respond(fn (Response $response, Throwable $e, Request $request) => ErrorPage::replace($response, $request));
    })->create();
