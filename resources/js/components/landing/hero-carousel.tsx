import { useEffect, useState } from 'react';
import type { PhotoName } from '@/components/landing/photo';
import Photo from '@/components/landing/photo';
import { useReducedMotion } from '@/hooks/use-reduced-motion';
import { cn } from '@/lib/utils';

const slides: PhotoName[] = [
    'portada',
    'banda',
    'danzas',
    'futsal',
    'desfile',
    'aulas',
];

const SECONDS_PER_SLIDE = 6;

/** Medio turno: en el primero se pide la foto siguiente y en el segundo se muestra. */
const STEP = (SECONDS_PER_SLIDE * 1000) / 2;

/**
 * Fotos de fondo de la portada. La primera se pide de inmediato; cada una de las demás,
 * tres segundos antes de su turno. Con menos movimiento queda fija la primera.
 */
export default function HeroCarousel() {
    const reducedMotion = useReducedMotion();
    const [step, setStep] = useState(0);

    useEffect(() => {
        if (reducedMotion) {
            return;
        }

        const timer = window.setInterval(
            () => setStep((current) => current + 1),
            STEP,
        );

        return () => window.clearInterval(timer);
    }, [reducedMotion]);

    const active = reducedMotion ? 0 : Math.floor(step / 2) % slides.length;
    const requested = reducedMotion ? 1 : 1 + Math.ceil(step / 2);

    return (
        <div
            aria-hidden="true"
            className="absolute inset-x-0 -inset-y-[60px]"
            style={{ transform: 'translate3d(0, var(--scroll-y, 0), 0)' }}
        >
            {slides.slice(0, requested).map((name, index) => (
                <Photo
                    key={name}
                    name={name}
                    alt=""
                    // En el celular la capa azul tapa el detalle: basta una versión menor.
                    // Iguales a los del preload de resources/views/app.blade.php.
                    sizes="(max-width: 640px) 65vw, 100vw"
                    loading={index === 0 ? 'eager' : 'lazy'}
                    fetchPriority={index === 0 ? 'high' : 'low'}
                    className={cn(
                        'absolute inset-0 size-full object-cover transition-opacity duration-1000 motion-reduce:transition-none',
                        index === active ? 'opacity-100' : 'opacity-0',
                    )}
                />
            ))}
        </div>
    );
}
