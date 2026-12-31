import type { PhotoName } from '@/components/landing/photo';
import Photo from '@/components/landing/photo';
import SectionHeading from '@/components/landing/section-heading';
import { useTranslations } from '@/hooks/use-translations';
import { cn } from '@/lib/utils';

type Tile = {
    photo: PhotoName;
    title: string;
    text: string;
    alt: string;
    className?: string;
};

const wide = 'sm:col-span-2';

const tiles: Tile[] = [
    {
        photo: 'banda',
        title: 'landing.school.band',
        text: 'landing.school.band_text',
        alt: 'landing.school.band_photo',
        className: 'sm:col-span-2 lg:row-span-2',
    },
    {
        photo: 'danzas',
        title: 'landing.school.dances',
        text: 'landing.school.dances_text',
        alt: 'landing.school.dances_photo',
        className: wide,
    },
    {
        photo: 'futsal',
        title: 'landing.school.futsal',
        text: 'landing.school.futsal_text',
        alt: 'landing.school.futsal_photo',
    },
    {
        photo: 'computacion',
        title: 'landing.school.computing',
        text: 'landing.school.computing_text',
        alt: 'landing.school.computing_photo',
    },
    {
        photo: 'portada',
        title: 'landing.school.building',
        text: 'landing.school.building_text',
        alt: 'landing.school.building_photo',
        className: wide,
    },
    {
        photo: 'aulas',
        title: 'landing.school.classrooms',
        text: 'landing.school.classrooms_text',
        alt: 'landing.school.classrooms_photo',
        className: wide,
    },
];

export default function SchoolLife() {
    const { t } = useTranslations();

    return (
        <section
            id="instalaciones"
            className="bg-card px-4 py-16 sm:px-6 sm:py-24"
        >
            <div className="mx-auto flex max-w-[1240px] flex-col gap-10">
                <SectionHeading
                    label={t('landing.school.label')}
                    title={t('landing.school.title')}
                    text={t('landing.school.text')}
                />
                <div className="grid auto-rows-[240px] gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    {tiles.map(({ photo, title, text, alt, className }) => (
                        <div
                            key={photo}
                            className={cn(
                                'group relative overflow-hidden rounded-xl bg-[#DDE5EC]',
                                className,
                            )}
                        >
                            <Photo
                                name={photo}
                                alt={t(alt)}
                                sizes={
                                    className
                                        ? '(max-width: 1023px) calc(100vw - 32px), 612px'
                                        : '(max-width: 639px) calc(100vw - 32px), (max-width: 1023px) 50vw, 320px'
                                }
                                className="absolute inset-0 size-full object-cover motion-safe:transition-transform motion-safe:duration-600 motion-safe:group-hover:scale-105"
                            />
                            <div className="absolute inset-0 bg-linear-to-b from-navy/0 from-35% to-navy/80" />
                            <div className="absolute inset-x-3.5 bottom-3.5 flex flex-col gap-1 rounded-[18px] border border-white/28 bg-navy/45 px-4 py-3.5 text-white backdrop-blur-md">
                                <h3 className="text-xl leading-tight font-bold">
                                    {t(title)}
                                </h3>
                                <p className="text-sm leading-normal text-[#E6EEF6]">
                                    {t(text)}
                                </p>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}
