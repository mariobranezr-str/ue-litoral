import { Head, usePage } from '@inertiajs/react';
import { useTranslations } from '@/hooks/use-translations';
import { dashboard } from '@/routes';

export default function Dashboard() {
    const { t } = useTranslations();
    const { auth } = usePage().props;

    return (
        <>
            <Head title={t('dashboard.title')} />

            <div className="flex flex-1 flex-col gap-6 p-4 sm:p-8">
                <h1 className="text-[32px] leading-tight font-bold">
                    {t('dashboard.greeting', { name: auth.user.name })}
                </h1>
                <section className="rounded-xl border bg-card p-6">
                    <h2 className="text-[22px] font-bold">
                        {t('dashboard.empty_title')}
                    </h2>
                    <p className="mt-1 text-[15px] text-muted-foreground">
                        {t('dashboard.empty_text')}
                    </p>
                </section>
            </div>
        </>
    );
}

Dashboard.layout = {
    breadcrumbs: [
        {
            title: 'nav.dashboard',
            href: dashboard(),
        },
    ],
};
