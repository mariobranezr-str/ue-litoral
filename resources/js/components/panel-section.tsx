import type { ReactNode } from 'react';
import { useTranslations } from '@/hooks/use-translations';
import { cn } from '@/lib/utils';

type Props = {
    title: string;
    /** Qué aparecerá aquí cuando haya datos. */
    emptyText: string;
    dark?: boolean;
    className?: string;
    children?: ReactNode;
};

export default function PanelSection({
    title,
    emptyText,
    dark = false,
    className,
    children,
}: Props) {
    const { t } = useTranslations();

    return (
        <section
            className={cn(
                'flex min-w-0 flex-col gap-3.5 rounded-xl p-6',
                dark ? 'bg-navy text-white' : 'border bg-card',
                className,
            )}
        >
            <h2 className="text-[22px] leading-tight font-bold">{title}</h2>
            {children || (
                <div
                    className={cn(
                        'rounded-md p-4',
                        dark ? 'bg-sidebar-accent' : 'bg-background',
                    )}
                >
                    <p className="text-[15px] font-semibold">
                        {t('panel.empty')}
                    </p>
                    <p
                        className={cn(
                            'mt-1 text-sm',
                            dark ? 'text-[#C3D0DD]' : 'text-muted-foreground',
                        )}
                    >
                        {emptyText}
                    </p>
                </div>
            )}
        </section>
    );
}
