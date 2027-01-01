import type { LucideIcon } from 'lucide-react';
import type { ReactNode } from 'react';
import { useTranslations } from '@/hooks/use-translations';
import { cn } from '@/lib/utils';

/** Espacio sin contenido: dice qué aparecerá ahí y, si corresponde, ofrece el primer paso. */
export default function EmptyState({
    icon: Icon,
    title,
    text,
    dark = false,
    action,
}: {
    icon: LucideIcon;
    /** Sin él, «Aún no hay datos». */
    title?: string;
    text: string;
    dark?: boolean;
    action?: ReactNode;
}) {
    const { t } = useTranslations();

    return (
        <div
            className={cn(
                'flex flex-wrap items-center gap-x-4 gap-y-3 rounded-[16px] p-4',
                dark ? 'bg-sidebar-accent' : 'bg-background',
            )}
        >
            <span
                aria-hidden
                className={cn(
                    'flex size-11 shrink-0 items-center justify-center rounded-full',
                    dark
                        ? 'bg-navy text-turquoise-light'
                        : 'bg-accent text-primary',
                )}
            >
                <Icon className="size-5" />
            </span>
            <div className="min-w-44 flex-1">
                <p className="text-[15px] font-semibold">
                    {title ?? t('panel.empty')}
                </p>
                <p
                    className={cn(
                        'mt-0.5 text-sm',
                        dark ? 'text-[#C3D0DD]' : 'text-muted-foreground',
                    )}
                >
                    {text}
                </p>
            </div>
            {action}
        </div>
    );
}
