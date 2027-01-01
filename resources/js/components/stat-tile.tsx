import type { LucideIcon } from 'lucide-react';
import { useTranslations } from '@/hooks/use-translations';
import { cn } from '@/lib/utils';

/** Sin valor muestra «Aún no hay datos»: nunca una cifra inventada. */
export default function StatTile({
    label,
    icon: Icon,
    emptyText,
    value = null,
    highlighted = false,
}: {
    label: string;
    icon: LucideIcon;
    /** De dónde saldrá la cifra. */
    emptyText: string;
    value?: number | string | null;
    highlighted?: boolean;
}) {
    const { t } = useTranslations();
    const soft = highlighted ? 'text-[#DCE6FA]' : 'text-muted-foreground';

    return (
        <div
            className={cn(
                'flex flex-col gap-1.5 rounded-lg p-4 sm:p-5',
                highlighted ? 'bg-primary text-white' : 'bg-card',
            )}
        >
            <span
                className={cn(
                    'flex items-start justify-between gap-2 text-[13px]',
                    soft,
                )}
            >
                {label}
                <Icon className="size-[18px] shrink-0" aria-hidden="true" />
            </span>
            {value === null ? (
                <>
                    <span className="text-[15px] font-semibold">
                        {t('panel.empty')}
                    </span>
                    <span className={cn('text-[13px]', soft)}>{emptyText}</span>
                </>
            ) : (
                <span className="font-heading text-[34px] leading-tight font-bold">
                    {value}
                </span>
            )}
        </div>
    );
}
