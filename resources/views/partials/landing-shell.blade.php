{{--
    Titular de la portada en el HTML, para que se lea antes de que cargue React. Mismas clases que
    components/landing/hero.tsx; app.css lo oculta en cuanto React dibuja la página.
--}}
<div id="landing-shell" class="absolute inset-x-0 top-0 min-h-svh overflow-hidden bg-navy px-4 pt-[116px] text-white sm:px-6 sm:pt-[150px]">
    <div class="mx-auto flex max-w-[1240px] flex-col items-center gap-10 lg:flex-row lg:gap-12">
        <div class="flex w-full min-w-0 flex-col gap-6 lg:flex-[1_1_460px]">
            <span class="glass self-start rounded-2xl px-3.5 py-2 text-[13px] font-medium text-turquoise-light sm:rounded-full">
                {{ __('ui.landing.hero.badge', ['year' => $school['founded_year']]) }}
            </span>
            <h1 class="text-[clamp(38px,5.2vw,72px)] leading-[1.04] font-bold tracking-[-0.02em]">{{ $school['motto'] }}</h1>
            <p class="max-w-[540px] text-[17px] leading-[1.6] text-[#C3D0DD] sm:text-[19px]">{{ __('ui.landing.hero.text') }}</p>
            <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:flex-wrap">
                <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center justify-center rounded-[14px] bg-primary px-6.5 py-4 font-semibold">{{ __('ui.landing.enter') }}</a>
            </div>
        </div>
        <div class="relative mx-auto h-[460px] w-full max-w-[560px] perspective-[1200px] sm:h-[500px] lg:flex-[1_1_420px]"></div>
    </div>
</div>
