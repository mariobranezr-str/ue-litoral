import { Head } from '@inertiajs/react';
import type { ReactNode } from 'react';
import { useTranslations } from '@/hooks/use-translations';

export default function PanelPage({
    heading,
    subtitle,
    children,
}: {
    heading: string;
    subtitle: string;
    children: ReactNode;
}) {
    const { t } = useTranslations();

    return (
        <>
            <Head title={t('panel.title')} />

            <div className="flex flex-1 flex-col gap-6 p-4 sm:p-8">
                <header className="flex flex-col gap-1">
                    <h1 className="text-[32px] leading-tight font-bold">
                        {heading}
                    </h1>
                    <p className="text-[15px] text-muted-foreground">
                        {subtitle}
                    </p>
                </header>
                {children}
            </div>
        </>
    );
}
