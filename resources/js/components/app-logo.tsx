import SchoolCrest from '@/components/school-crest';
import { useTranslations } from '@/hooks/use-translations';

export default function AppLogo({ subtitle }: { subtitle?: string }) {
    const { t } = useTranslations();

    return (
        <>
            <SchoolCrest className="size-10! shrink-0" />
            <span className="flex min-w-0 flex-col leading-tight group-data-[collapsible=icon]:hidden">
                <span className="truncate font-heading text-xl font-bold text-white">
                    {t('school.name')}
                </span>
                {subtitle && (
                    <span className="truncate text-xs text-[#9FB3C8]">
                        {subtitle}
                    </span>
                )}
            </span>
        </>
    );
}
