<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="theme-color" content="#0A1A2F">

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        @fonts

        {{-- La foto de portada es lo primero que se ve: se pide antes que el JavaScript.
             srcset y sizes iguales a los de components/landing/hero.tsx. --}}
        @if ($page['component'] === 'welcome')
            <link rel="preload" as="image" type="image/webp" fetchpriority="high"
                imagesrcset="@foreach ([480, 768, 1152] as $width){{ Vite::asset("resources/images/landing/portada-{$width}.webp") }} {{ $width }}w{{ $loop->last ? '' : ', ' }}@endforeach"
                imagesizes="(max-width: 640px) 65vw, 100vw">
        @endif

        @viteReactRefresh
        @vite(['resources/css/app.css', 'resources/js/app.tsx', "resources/js/Pages/{$page['component']}.tsx"])
        <x-inertia::head>
            <title>{{ config('app.name', 'Laravel') }}</title>
        </x-inertia::head>
    </head>
    <body @class(['font-sans antialiased', 'pb-12' => App\Support\Demo::enabled()])>
        <x-inertia::app />

        {{-- Fuera de React: sale en todas las páginas, también en las de error. --}}
        @if (App\Support\Demo::enabled())
            <p role="note" class="pointer-events-none fixed bottom-2.5 left-1/2 z-40 -translate-x-1/2 rounded-full border border-warning-foreground/30 bg-warning px-4 py-1.5 text-center text-[13px] font-semibold whitespace-nowrap text-warning-foreground shadow-md">
                {{ __('ui.demo.notice') }}
            </p>
        @endif
    </body>
</html>
