import { Badge } from '@/components/ui/badge';
import { useTranslations } from '@/hooks/use-translations';
import type { AccountStatus } from '@/types';

const variants = {
    active: 'success',
    pending: 'warning',
    inactive: 'neutral',
} as const;

export default function StatusBadge({ status }: { status: AccountStatus }) {
    const { t } = useTranslations();

    return (
        <Badge variant={variants[status]}>
            {t(`users.statuses.${status}`)}
        </Badge>
    );
}
