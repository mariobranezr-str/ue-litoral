import type { LucideIcon } from 'lucide-react';
import type { ReactNode } from 'react';
import EmptyState from '@/components/empty-state';
import { cn } from '@/lib/utils';

type Props = {
    title: string;
    icon: LucideIcon;
    /** Qué aparecerá aquí cuando haya datos. */
    emptyText: string;
    emptyAction?: ReactNode;
    /** Botón junto al título. */
    action?: ReactNode;
    dark?: boolean;
    className?: string;
    children?: ReactNode;
};

export default function PanelSection({
    title,
    icon,
    emptyText,
    emptyAction,
    action,
    dark = false,
    className,
    children,
}: Props) {
    return (
        <section
            className={cn(
                'flex min-w-0 flex-col gap-3.5 rounded-xl p-5 sm:p-6',
                dark ? 'bg-navy text-white' : 'bg-card',
                className,
            )}
        >
            <div className="flex flex-wrap items-center justify-between gap-3">
                <h2 className="text-[22px] leading-tight font-bold">{title}</h2>
                {action}
            </div>
            {children || (
                <EmptyState
                    icon={icon}
                    text={emptyText}
                    dark={dark}
                    action={emptyAction}
                />
            )}
        </section>
    );
}
