import { useTranslations } from '@/hooks/use-translations';
import type { School } from '@/types';

type Props = { school: School; year: number };

export default function Contact({ school, year }: Props) {
    const { t } = useTranslations();
    const details = [
        ['landing.contact.address', school.address],
        ['landing.contact.phone', school.phone],
        ['landing.contact.email', school.contact_email],
        ['landing.contact.hours', t('landing.contact.hours_text')],
    ];

    return (
        <footer
            id="contacto"
            className="bg-navy px-4 pt-16 pb-10 text-white sm:px-6 sm:pt-20"
        >
            <div className="mx-auto flex max-w-[1240px] flex-col gap-12">
                <div className="flex flex-col gap-10 lg:flex-row">
                    <div className="flex flex-col gap-4 lg:flex-[1_1_380px]">
                        <h2 className="text-[clamp(30px,8vw,40px)] leading-[1.1] font-bold">
                            {t('landing.nav.contact')}
                        </h2>
                        <p className="leading-[1.7] text-[#C3D0DD]">
                            {t('landing.contact.text')}
                        </p>
                    </div>
                    <dl className="grid gap-4 sm:grid-cols-2 lg:flex-[2_1_520px]">
                        {details.map(([label, value]) => (
                            <div
                                key={label}
                                className="flex flex-col gap-1.5 rounded-lg border border-[#22406A] p-5"
                            >
                                <dt className="text-[13px] text-turquoise-light">
                                    {t(label)}
                                </dt>
                                <dd className="wrap-anywhere">{value}</dd>
                            </div>
                        ))}
                    </dl>
                </div>
                <div className="flex flex-wrap justify-between gap-3 border-t border-[#22406A] pt-6 text-sm text-[#9FB3C8]">
                    <span>
                        {t('landing.footer.notice', {
                            year,
                            name: school.name,
                        })}
                    </span>
                    <span>
                        {t('landing.footer.platform', { name: school.name })}
                    </span>
                </div>
            </div>
        </footer>
    );
}
