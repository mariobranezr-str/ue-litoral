import { Head, Link, usePage } from '@inertiajs/react';
import GlobeBackdrop from '@/components/globe-backdrop';
import SchoolCrest from '@/components/school-crest';
import { Button } from '@/components/ui/button';
import { useTranslations } from '@/hooks/use-translations';
import { dashboard, login } from '@/routes';

/** Portada provisional: la landing completa llega en la Fase 8 del Sprint 1. */
export default function Welcome() {
    const { t } = useTranslations();
    const { auth } = usePage().props;

    return (
        <>
            <Head title={t('home.title')} />

            <main className="relative flex min-h-svh flex-col items-start justify-center gap-6 overflow-hidden bg-navy p-6 text-white sm:p-12">
                <GlobeBackdrop />

                <div className="relative flex items-center gap-3">
                    <SchoolCrest className="size-14" />
                    <div className="flex flex-col">
                        <span className="font-heading text-xl font-bold">
                            {t('school.name')}
                        </span>
                        <span className="text-sm text-[#C3D0DD]">
                            {t('school.place')}
                        </span>
                    </div>
                </div>
                <h1 className="relative max-w-2xl text-4xl leading-[1.05] font-bold tracking-[-0.02em] sm:text-6xl">
                    {t('school.motto')}
                </h1>
                <p className="relative max-w-md text-[17px] leading-relaxed text-[#C3D0DD]">
                    {t('home.description')}
                </p>
                <Button size="lg" className="relative" asChild>
                    <Link href={auth.user ? dashboard() : login()}>
                        {t(auth.user ? 'home.panel' : 'home.login')}
                    </Link>
                </Button>
                <span className="relative text-[13px] text-[#9FB3C8]">
                    {t('home.disclaimer')}
                </span>
            </main>
        </>
    );
}
