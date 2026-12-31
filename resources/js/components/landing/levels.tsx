import SectionHeading from '@/components/landing/section-heading';
import { useTranslations } from '@/hooks/use-translations';
import { cn } from '@/lib/utils';

const levels = [
    {
        number: '01',
        title: 'landing.levels.primary',
        text: 'landing.levels.primary_text',
        card: 'bg-primary',
        numberColor: 'text-[#8FF3F4]',
    },
    {
        number: '02',
        title: 'landing.levels.secondary',
        text: 'landing.levels.secondary_text',
        card: 'bg-foreground',
        numberColor: 'text-turquoise',
    },
];

export default function Levels() {
    const { t } = useTranslations();

    return (
        <section id="niveles" className="px-4 py-16 sm:px-6 sm:py-24">
            <div className="mx-auto flex max-w-[1240px] flex-col gap-8">
                <SectionHeading
                    label={t('landing.nav.levels')}
                    title={t('landing.levels.title')}
                />
                <div className="grid gap-5 md:grid-cols-2">
                    {levels.map((level) => (
                        <div
                            key={level.number}
                            className={cn(
                                'flex min-h-[220px] flex-col gap-3.5 rounded-2xl p-7 text-white sm:p-9',
                                level.card,
                            )}
                        >
                            <span
                                aria-hidden="true"
                                className={cn(
                                    'font-heading text-7xl leading-none font-bold',
                                    level.numberColor,
                                )}
                            >
                                {level.number}
                            </span>
                            <h3 className="text-[28px] font-bold">
                                {t(level.title)}
                            </h3>
                            <p className="leading-[1.6] text-[#DCE6FA]">
                                {t(level.text)}
                            </p>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}
