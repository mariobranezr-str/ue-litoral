import SchoolCrest from '@/components/school-crest';
import { useTranslations } from '@/hooks/use-translations';

export default function AppLogo() {
    const { t } = useTranslations();

    return (
        <>
            <SchoolCrest className="size-8! shrink-0" />
            <span className="ml-1 truncate font-heading text-lg font-bold text-white">
                {t('school.name')}
            </span>
        </>
    );
}
