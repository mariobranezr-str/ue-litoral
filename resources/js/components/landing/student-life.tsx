import Photo from '@/components/landing/photo';
import SectionHeading from '@/components/landing/section-heading';
import { useTranslations } from '@/hooks/use-translations';

const photos = [
    ['estudiantes', 'landing.life.students_photo'],
    ['desfile', 'landing.life.parade_photo'],
] as const;

const activities = [
    ['landing.life.parades', 'landing.life.parades_text'],
    ['landing.life.guard', 'landing.life.guard_text'],
    ['landing.life.science', 'landing.life.science_text'],
    ['landing.life.championships', 'landing.life.championships_text'],
] as const;

export default function StudentLife() {
    const { t } = useTranslations();

    return (
        <section id="vida" className="px-4 pb-16 sm:px-6 sm:pb-24">
            <div className="mx-auto flex max-w-[1240px] flex-col gap-8">
                <SectionHeading
                    label={t('landing.nav.life')}
                    title={t('landing.life.title')}
                    text={t('landing.life.text')}
                />
                <div className="grid gap-5 md:grid-cols-2">
                    {photos.map(([name, alt]) => (
                        <Photo
                            key={name}
                            name={name}
                            alt={t(alt)}
                            sizes="(max-width: 767px) calc(100vw - 32px), 610px"
                            className="aspect-[4/3] h-auto w-full rounded-xl bg-[#DDE5EC] object-cover"
                        />
                    ))}
                </div>
                <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    {activities.map(([title, text]) => (
                        <div
                            key={title}
                            className="flex flex-col gap-1.5 rounded-lg border bg-card p-[22px]"
                        >
                            <h3 className="text-[19px] font-bold">
                                {t(title)}
                            </h3>
                            <p className="text-[15px] leading-[1.6] text-muted-foreground">
                                {t(text)}
                            </p>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}
