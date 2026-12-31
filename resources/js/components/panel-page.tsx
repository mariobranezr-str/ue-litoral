import { Head } from '@inertiajs/react';
import type { ReactNode } from 'react';
import { useTranslations } from '@/hooks/use-translations';

export default function PanelPage({
    heading,
    subtitle,
    title,
    action,
    children,
}: {
    heading: string;
    subtitle: string;
    /** Título de la pestaña; sin él, «Inicio». */
    title?: string;
    action?: ReactNode;
    children: ReactNode;
}) {
    const { t } = useTranslations();

    return (
        <>
            <Head title={title ?? t('panel.title')} />

            <div className="flex flex-1 flex-col gap-6 p-4 sm:p-8">
                <header className="flex flex-wrap items-end justify-between gap-4">
                    <div className="flex min-w-0 flex-col gap-1">
                        <h1 className="text-[32px] leading-tight font-bold break-words">
                            {heading}
                        </h1>
                        <p className="text-[15px] text-muted-foreground">
                            {subtitle}
                        </p>
                    </div>
                    {action}
                </header>
                {children}
            </div>
        </>
    );
}
