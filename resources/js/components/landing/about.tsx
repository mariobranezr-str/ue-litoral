import SectionHeading from '@/components/landing/section-heading';
import SchoolCrest from '@/components/school-crest';
import { useTranslations } from '@/hooks/use-translations';
import type { School } from '@/types';

const principles = [
    ['landing.about.mission', 'landing.about.mission_text'],
    ['landing.about.vision', 'landing.about.vision_text'],
] as const;

export default function About({ school }: { school: School }) {
    const { t } = useTranslations();

    return (
        <section id="nosotros" className="px-4 py-16 sm:px-6 sm:py-24">
            <div className="mx-auto flex max-w-[1240px] flex-col gap-10 lg:flex-row lg:items-center lg:gap-14">
                <div className="flex min-w-0 flex-col gap-5 lg:flex-[1_1_460px]">
                    <SectionHeading
                        label={t('landing.nav.about')}
                        title={t('landing.about.title')}
                        text={t('landing.about.history', {
                            year: school.founded_year,
                        })}
                    />
                    <div className="grid gap-4 sm:grid-cols-2">
                        {principles.map(([title, text]) => (
                            <div
                                key={title}
                                className="flex flex-col gap-2 rounded-lg border bg-card p-6"
                            >
                                <h3 className="text-xl font-bold text-primary">
                                    {t(title)}
                                </h3>
                                <p className="text-[15px] leading-[1.6] text-muted-foreground">
                                    {t(text)}
                                </p>
                            </div>
                        ))}
                    </div>
                </div>

                <div className="relative flex aspect-[4/3] min-w-0 items-center justify-center overflow-hidden rounded-2xl bg-navy lg:flex-[1_1_420px]">
                    <div
                        aria-hidden="true"
                        className="absolute -right-[330px] -bottom-[380px] size-[520px] rounded-full border-2 border-[#1E3A5F]"
                    />
                    <div
                        aria-hidden="true"
                        className="absolute -right-[230px] -bottom-[270px] size-[360px] rounded-full border-2 border-[#1E3A5F]"
                    />
                    <div className="relative flex flex-col items-center gap-4 p-6 text-center text-white">
                        <SchoolCrest className="size-24 sm:size-35" />
                        <span className="font-heading text-[26px] font-bold">
                            {school.name}
                        </span>
                        <span className="text-[15px] text-turquoise-light italic">
                            «{school.motto}»
                        </span>
                    </div>
                </div>
            </div>
        </section>
    );
}
