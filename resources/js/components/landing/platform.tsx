import {
    CreditCard,
    GraduationCap,
    Landmark,
    NotebookText,
} from 'lucide-react';
import EnterLink from '@/components/landing/enter-link';
import Mesh from '@/components/landing/mesh';
import SectionHeading from '@/components/landing/section-heading';
import { useTranslations } from '@/hooks/use-translations';
import { cn } from '@/lib/utils';

const cards = [
    {
        icon: GraduationCap,
        color: 'bg-primary',
        title: 'landing.platform.students',
        text: 'landing.platform.students_text',
    },
    {
        icon: NotebookText,
        color: 'bg-turquoise text-navy',
        title: 'landing.platform.teachers',
        text: 'landing.platform.teachers_text',
    },
    {
        icon: Landmark,
        color: 'bg-foreground',
        title: 'landing.platform.administration',
        text: 'landing.platform.administration_text',
    },
    {
        icon: CreditCard,
        color: 'bg-turquoise-text',
        title: 'landing.platform.payments',
        text: 'landing.platform.payments_text',
    },
];

export default function Platform() {
    const { t } = useTranslations();

    return (
        <section
            id="plataforma"
            className="relative overflow-hidden bg-navy px-4 py-16 text-white sm:px-6 sm:py-24"
        >
            <Mesh />
            <div className="relative mx-auto flex max-w-[1240px] flex-col gap-10">
                <div className="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <SectionHeading
                        onDark
                        label={t('landing.nav.platform')}
                        title={t('landing.platform.title')}
                        text={t('landing.platform.text')}
                    />
                    <EnterLink
                        label={t('landing.enter')}
                        className="shrink-0 rounded-[14px] bg-turquoise px-6.5 py-4 text-navy hover:bg-turquoise-light"
                    />
                </div>
                <div className="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    {cards.map(({ icon: Icon, color, title, text }) => (
                        <div
                            key={title}
                            className="flex flex-col gap-3.5 rounded-xl border border-white/22 bg-navy/25 p-7 backdrop-blur-[14px]"
                        >
                            <span
                                aria-hidden="true"
                                className={cn(
                                    'flex size-12 items-center justify-center rounded-[14px]',
                                    color,
                                )}
                            >
                                <Icon />
                            </span>
                            <h3 className="text-[22px] font-bold">
                                {t(title)}
                            </h3>
                            <p className="text-[15px] leading-[1.7] text-[#D6E0EA]">
                                {t(text)}
                            </p>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}
