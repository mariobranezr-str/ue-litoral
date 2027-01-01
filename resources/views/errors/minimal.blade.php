{{--
    Respaldo de las páginas de error, para cuando React no puede mostrarlas (por ejemplo, sin base
    de datos). No depende de Vite ni de la sesión. Las vistas de error de Laravel extienden esta.
--}}
@php
    $code = trim($__env->yieldContent('code'));
    $known = Lang::has("ui.errors.{$code}_title");
    $title = $known ? __("ui.errors.{$code}_title") : trim($__env->yieldContent('message'));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#0A1A2F">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <title>{{ $title }} · {{ __('ui.school.name') }}</title>
        <style>
            * { box-sizing: border-box; margin: 0; }
            body { min-height: 100vh; display: flex; flex-direction: column; align-items: flex-start; justify-content: center; gap: 20px; padding: clamp(24px, 6vw, 48px); background: #0a1a2f; color: #fff; font-family: Inter, system-ui, sans-serif; }
            h1 { max-width: 576px; font-size: clamp(36px, 6vw, 48px); line-height: 1.05; letter-spacing: -0.02em; }
            p { max-width: 448px; font-size: 17px; line-height: 1.6; color: #c3d0dd; }
            a { display: inline-flex; align-items: center; min-height: 52px; padding: 0 24px; border-radius: 12px; background: #1f5bd8; color: #fff; font-weight: 600; text-decoration: none; }
            a:hover { background: #163f99; }
            a:focus-visible { outline: 3px solid #1bc5c9; outline-offset: 2px; }
        </style>
    </head>
    <body>
        <img src="/favicon.svg" alt="{{ __('ui.school.crest') }}" width="56" height="56">
        <h1>{{ $title }}</h1>
        @if ($known)
            <p>{{ __("ui.errors.{$code}_text") }}</p>
        @endif
        <a href="/">{{ __('ui.auth_layout.back_to_site') }}</a>
    </body>
</html>
