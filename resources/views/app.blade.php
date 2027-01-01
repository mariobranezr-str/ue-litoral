<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="theme-color" content="#0A1A2F">

        {{-- WhatsApp y los buscadores no ejecutan JavaScript: estos datos van en el HTML. --}}
        @php
            $pageTitle = match ($page['component']) {
                'welcome' => __('ui.landing.title').' · ',
                'auth/login' => __('ui.login.title').' · ',
                default => '',
            }.config('app.name');
            $siteUrl = rtrim(config('app.url'), '/');
        @endphp
        <meta name="description" content="{{ __('ui.landing.description') }}">
        <meta property="og:type" content="website">
        <meta property="og:locale" content="es_BO">
        <meta property="og:site_name" content="{{ config('app.name') }}">
        <meta property="og:title" content="{{ __('ui.school.name') }} · {{ __('ui.school.motto') }}">
        <meta property="og:description" content="{{ __('ui.landing.description') }}">
        <meta property="og:url" content="{{ $siteUrl }}/">
        <meta property="og:image" content="{{ $siteUrl }}/og-image.jpg">
        <meta property="og:image:type" content="image/jpeg">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="{{ __('ui.school.crest') }}">
        <meta name="twitter:card" content="summary_large_image">

        <link rel="icon" href="/favicon.ico" sizes="32x32">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <link rel="manifest" href="/manifest.json">

        @fonts

        {{-- La foto de portada es lo primero que se ve: se pide antes que el JavaScript.
             srcset y sizes iguales a los de components/landing/hero.tsx. --}}
        @if ($page['component'] === 'welcome')
            <link rel="preload" as="image" type="image/webp" fetchpriority="high"
                imagesrcset="@foreach ([480, 768, 1152] as $width){{ Vite::asset("resources/images/landing/portada-{$width}.webp") }} {{ $width }}w{{ $loop->last ? '' : ', ' }}@endforeach"
                imagesizes="(max-width: 640px) 65vw, 100vw">
        @endif

        @viteReactRefresh
        {{-- El diseño de la página se adelanta con ella: app.tsx lo pide recién al ejecutarse. --}}
        @vite(array_filter([
            'resources/css/app.css',
            'resources/js/app.tsx',
            "resources/js/Pages/{$page['component']}.tsx",
            match (true) {
                in_array($page['component'], ['welcome', 'error'], true) => null,
                str_starts_with($page['component'], 'auth/') => 'resources/js/layouts/auth-layout.tsx',
                default => 'resources/js/layouts/app-layout.tsx',
            },
        ]))
        <x-inertia::head>
            <title>{{ $pageTitle }}</title>
        </x-inertia::head>
    </head>
    <body @class(['font-sans antialiased', 'is-demo' => App\Support\Demo::enabled()]) data-notifications="{{ __('ui.common.notifications') }}">
        <x-inertia::app />

        @if ($page['component'] === 'welcome')
            @include('partials.landing-shell', ['school' => $page['props']['school']])
        @endif

        {{-- Fuera de React: sale en todas las páginas, también en las de error. --}}
        @if (App\Support\Demo::enabled())
            <aside aria-label="{{ __('ui.demo.label') }}" class="pointer-events-none fixed bottom-2.5 left-1/2 z-40 -translate-x-1/2 rounded-full border border-warning-foreground/30 bg-warning px-4 py-1.5 text-center text-[13px] font-semibold whitespace-nowrap text-warning-foreground shadow-md">
                {{ __('ui.demo.notice') }}
            </aside>
        @endif
    </body>
</html>
