import { Check } from 'lucide-react';
import Globe from '@/components/landing/globe';
import { useTranslations } from '@/hooks/use-translations';

const layer = 'absolute inset-0 transition-transform duration-250 ease-out';

/** Globo, anillo y tarjetas flotantes. Es decorativo: las tarjetas son ejemplos, no datos. */
export default function HeroScene() {
    const { t } = useTranslations();

    return (
        <div
            aria-hidden="true"
            className="relative mx-auto h-[460px] w-full max-w-[560px] perspective-[1200px] sm:h-[500px] lg:flex-[1_1_420px]"
        >
            <div
                className={layer}
                style={{
                    transform:
                        'translate3d(var(--globe-x, 0), var(--globe-y, 0), 0)',
                }}
            >
                <Globe />
                <div className="absolute top-1/2 left-1/2 -mt-[210px] -ml-[210px] size-[420px] transform-3d">
                    <div className="size-full [transform:rotateX(72deg)] rounded-full border-12 border-turquoise opacity-80 motion-safe:animate-orbit" />
                </div>
            </div>

            <div
                className={layer}
                style={{
                    transform:
                        'translate3d(var(--cards-x, 0), var(--cards-y, 0), 0)',
                }}
            >
                <div className="absolute top-5 left-0 motion-safe:animate-float">
                    <div className="flex w-[210px] [transform:rotateY(18deg)_rotateX(6deg)] flex-col gap-2.5 rounded-[18px] p-[18px] glass sm:w-[268px]">
                        <span className="text-xs text-[#B8C7D6]">
                            {t('landing.hero.grade_subject')}
                        </span>
                        <span className="font-heading text-3xl font-bold">
                            86{' '}
                            <span className="text-base text-[#B8C7D6]">
                                {t('landing.hero.grade_max')}
                            </span>
                        </span>
                        <div className="h-2 rounded-full bg-white/15">
                            <div className="h-full w-[86%] rounded-full bg-turquoise" />
                        </div>
                    </div>
                </div>

                <div className="absolute top-[200px] right-0 [animation-delay:-2.3s] motion-safe:animate-float">
                    <div className="flex w-[215px] [transform:rotateY(-20deg)_rotateX(8deg)] flex-col gap-1.5 rounded-[18px] p-[18px] glass sm:w-[278px]">
                        <span className="text-xs font-semibold text-turquoise-light">
                            {t('landing.hero.task_label')}
                        </span>
                        <span className="font-semibold">
                            {t('landing.hero.task_title')}
                        </span>
                        <span className="text-[13px] text-[#B8C7D6]">
                            {t('landing.hero.task_due')}
                        </span>
                    </div>
                </div>

                <div className="absolute bottom-3.5 left-[4%] [animation-delay:-4.6s] motion-safe:animate-float sm:left-[12%]">
                    <div className="flex w-[215px] [transform:rotateY(14deg)_rotateX(-6deg)] items-center gap-3 rounded-[18px] px-[18px] py-4 glass sm:w-[268px]">
                        <span className="flex size-9 items-center justify-center rounded-full bg-turquoise text-navy">
                            <Check className="size-[18px]" strokeWidth={3} />
                        </span>
                        <span className="flex flex-col gap-0.5">
                            <span className="text-xs text-[#B8C7D6]">
                                {t('landing.hero.payment_month')}
                            </span>
                            <span className="text-[15px] font-semibold">
                                {t('landing.hero.payment_status')}
                            </span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    );
}
