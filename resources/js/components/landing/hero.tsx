import { useEffect, useRef } from 'react';
import EnterLink from '@/components/landing/enter-link';
import HeroCarousel from '@/components/landing/hero-carousel';
import HeroScene from '@/components/landing/hero-scene';
import Mesh from '@/components/landing/mesh';
import { useReducedMotion } from '@/hooks/use-reduced-motion';
import { useTranslations } from '@/hooks/use-translations';
import type { School } from '@/types';

/** Cuántos píxeles se desplaza cada capa de un borde al otro de la portada. */
const GLOBE_SHIFT = -18;
const CARDS_SHIFT = 28;

export default function Hero({ school }: { school: School }) {
    const { t } = useTranslations();
    const reducedMotion = useReducedMotion();
    const section = useRef<HTMLElement>(null);

    // El movimiento va en variables CSS: así no se vuelve a dibujar React en cada evento.
    useEffect(() => {
        const hero = section.current;

        if (hero === null || reducedMotion) {
            return;
        }

        const shift = (name: string, pixels: number) =>
            hero.style.setProperty(`--${name}`, `${pixels.toFixed(1)}px`);
        let frame = 0;

        const onScroll = () => {
            cancelAnimationFrame(frame);
            frame = requestAnimationFrame(() =>
                shift('scroll-y', Math.min(window.scrollY, 900) * 0.35),
            );
        };

        const onPointerMove = (event: PointerEvent) => {
            if (event.pointerType !== 'mouse') {
                return;
            }

            const box = hero.getBoundingClientRect();
            const x = (event.clientX - box.left) / box.width - 0.5;
            const y = (event.clientY - box.top) / box.height - 0.5;

            shift('globe-x', x * GLOBE_SHIFT);
            shift('globe-y', y * GLOBE_SHIFT);
            shift('cards-x', x * CARDS_SHIFT);
            shift('cards-y', y * CARDS_SHIFT);
        };

        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
        hero.addEventListener('pointermove', onPointerMove);

        return () => {
            cancelAnimationFrame(frame);
            window.removeEventListener('scroll', onScroll);
            hero.removeEventListener('pointermove', onPointerMove);
            hero.removeAttribute('style');
        };
    }, [reducedMotion]);

    return (
        <section
            id="inicio"
            ref={section}
            className="relative overflow-hidden bg-navy px-4 pt-[116px] pb-16 text-white sm:px-6 sm:pt-[150px] sm:pb-[110px]"
        >
            <HeroCarousel />
            <div
                aria-hidden="true"
                className="absolute inset-0 bg-linear-to-b from-navy/90 via-navy/78 via-55% to-navy/95"
            />
            <Mesh />

            <div className="relative mx-auto flex max-w-[1240px] flex-col items-center gap-10 lg:flex-row lg:gap-12">
                <div className="flex w-full min-w-0 flex-col gap-6 lg:flex-[1_1_460px]">
                    <span className="self-start rounded-2xl px-3.5 py-2 text-[13px] font-medium text-turquoise-light glass sm:rounded-full">
                        {t('landing.hero.badge', { year: school.founded_year })}
                    </span>
                    <h1 className="text-[clamp(38px,5.2vw,72px)] leading-[1.04] font-bold tracking-[-0.02em]">
                        {school.motto}
                    </h1>
                    <p className="max-w-[540px] text-[17px] leading-[1.6] text-[#C3D0DD] sm:text-[19px]">
                        {t('landing.hero.text')}
                    </p>
                    <div className="flex flex-col gap-3 pt-2 sm:flex-row sm:flex-wrap">
                        <EnterLink
                            label={t('landing.enter')}
                            className="rounded-[14px] bg-primary px-6.5 py-4 hover:bg-primary-hover"
                        />
                        <a
                            href="#instalaciones"
                            className="inline-flex items-center justify-center rounded-[14px] px-6.5 py-4 font-semibold glass outline-none hover:border-white/50 focus-visible:ring-[3px] focus-visible:ring-white"
                        >
                            {t('landing.hero.discover')}
                        </a>
                    </div>
                </div>

                <HeroScene />
            </div>
        </section>
    );
}
