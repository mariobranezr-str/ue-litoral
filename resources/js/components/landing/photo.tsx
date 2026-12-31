import type { ImgHTMLAttributes } from 'react';

/** Versiones WebP de design/landing/img; cómo se generan está en docs/decisiones.md. */
const files = import.meta.glob<string>('/resources/images/landing/*.webp', {
    eager: true,
    import: 'default',
});

const widths = [480, 768, 1152] as const;

export type PhotoName =
    | 'aulas'
    | 'banda'
    | 'computacion'
    | 'danzas'
    | 'desfile'
    | 'estudiantes'
    | 'futsal'
    | 'patio'
    | 'portada';

const url = (name: PhotoName, width: (typeof widths)[number]) =>
    files[`/resources/images/landing/${name}-${width}.webp`];

type Props = Omit<
    ImgHTMLAttributes<HTMLImageElement>,
    'src' | 'srcSet' | 'width' | 'height'
> & { name: PhotoName; alt: string; sizes: string };

/** Foto en varios tamaños: el navegador baja solo el que necesita, y al acercarse a ella. */
export default function Photo({ name, sizes, ...props }: Props) {
    return (
        // loading y sizes van antes que src: así el navegador no pide la foto por adelantado.
        <img
            loading="lazy"
            decoding="async"
            sizes={sizes}
            srcSet={widths
                .map((width) => `${url(name, width)} ${width}w`)
                .join(', ')}
            src={url(name, 768)}
            width={1152}
            height={864}
            {...props}
        />
    );
}
