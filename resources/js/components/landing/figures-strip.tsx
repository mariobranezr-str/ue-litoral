import { useEffect, useRef, useState } from 'react';
import Photo from '@/components/landing/photo';
import { useTranslations } from '@/hooks/use-translations';
import type { Figures } from '@/types';

/**
 * Cifras del colegio sobre la foto del patio. Con mouse, la foto queda quieta mientras la
 * franja pasa por encima; en pantallas táctiles o con menos movimiento, baja con la página.
 */
export default function FiguresStrip({ figures }: { figures: Figures }) {
    const { t } = useTranslations();
    const section = useRef<HTMLElement>(null);
    const [near, setNear] = useState(false);

    // Una foto fija siempre está «en pantalla» y loading="lazy" no la demora: se hace aquí.
    useEffect(() => {
        if (section.current === null) {
            return;
        }

        const observer = new IntersectionObserver(
            ([entry]) => {
                if (entry.isIntersecting) {
                    setNear(true);
                    observer.disconnect();
                }
            },
            { rootMargin: '600px' },
        );

        observer.observe(section.current);

        return () => observer.disconnect();
    }, []);

    const items = [
        [figures.students, 'landing.figures.students'],
        [figures.teachers, 'landing.figures.teachers'],
        [figures.courses, 'landing.figures.courses'],
        [figures.years, 'landing.figures.years'],
    ] as const;

    return (
        <section
            ref={section}
            aria-label={t('landing.figures.label')}
            className="relative bg-navy px-4 py-20 text-white [clip-path:inset(0)] sm:px-6 sm:py-[120px]"
        >
            {near && (
                <Photo
                    name="patio"
                    alt=""
                    sizes="(max-width: 640px) 65vw, 100vw"
                    className="absolute inset-0 size-full object-cover motion-safe:[@media(hover:hover)]:fixed motion-safe:[@media(hover:hover)]:h-screen"
                />
            )}
            <div
                aria-hidden="true"
                className="absolute inset-0 bg-linear-[120deg] from-navy/88 to-primary/55"
            />
            <div className="relative mx-auto flex max-w-[1240px] flex-col gap-10">
                <h2 className="max-w-[760px] text-[clamp(32px,4vw,52px)] leading-[1.1] font-bold">
                    {t('landing.figures.title')}
                </h2>
                <dl className="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
                    {/* Sin datos no hay cifra: un «0 estudiantes» no informa nada. */}
                    {items
                        .filter(([value]) => value)
                        .map(([value, label]) => (
                            <div
                                key={label}
                                className="flex flex-col-reverse justify-end gap-1 rounded-[22px] p-5 glass sm:p-6"
                            >
                                <dt className="text-[15px] text-[#D6E0EA]">
                                    {t(label)}
                                </dt>
                                <dd className="font-heading text-[clamp(36px,9vw,44px)] leading-tight font-bold">
                                    {value}
                                </dd>
                            </div>
                        ))}
                </dl>
            </div>
        </section>
    );
}
