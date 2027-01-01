import { Head, Link, usePage } from '@inertiajs/react';
import GlobeBackdrop from '@/components/globe-backdrop';
import SchoolCrest from '@/components/school-crest';
import { Button } from '@/components/ui/button';
import { useTranslations } from '@/hooks/use-translations';
import { dashboard, home } from '@/routes';

export default function ErrorPage({
    status,
}: {
    status: 403 | 404 | 429 | 500 | 503;
}) {
    const { t } = useTranslations();
    const { auth } = usePage().props;
    const hasPanel = Boolean(auth?.role);

    return (
        <>
            <Head title={t(`errors.${status}_title`)} />

            <main className="relative flex min-h-svh flex-col items-start justify-center gap-5 overflow-hidden bg-navy p-6 text-white sm:p-12">
                <GlobeBackdrop />

                <SchoolCrest className="relative size-14" />
                <h1 className="relative max-w-xl text-4xl leading-[1.05] font-bold tracking-[-0.02em] sm:text-5xl">
                    {t(`errors.${status}_title`)}
                </h1>
                <p className="relative max-w-md text-[17px] leading-relaxed text-[#C3D0DD]">
                    {t(`errors.${status}_text`)}
                </p>
                <Button size="lg" className="relative" asChild>
                    <Link href={hasPanel ? dashboard() : home()}>
                        {t(
                            hasPanel
                                ? 'home.panel'
                                : 'auth_layout.back_to_site',
                        )}
                    </Link>
                </Button>
            </main>
        </>
    );
}
