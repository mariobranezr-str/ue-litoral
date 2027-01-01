import { Link } from '@inertiajs/react';
import { ChevronLeft } from 'lucide-react';
import GlobeBackdrop from '@/components/globe-backdrop';
import SchoolCrest from '@/components/school-crest';
import { useTranslations } from '@/hooks/use-translations';
import { home } from '@/routes';

/** `title` y `description` son claves de lang/es/ui.php. */
export default function AuthLayout({
    title = '',
    description = '',
    children,
}: {
    title?: string;
    description?: string;
    children: React.ReactNode;
}) {
    const { t } = useTranslations();

    return (
        <div data-auth className="flex min-h-svh flex-col lg:flex-row">
            <aside className="relative flex flex-col justify-between gap-6 overflow-hidden bg-navy p-6 text-white sm:p-8 lg:flex-1 lg:gap-12 lg:p-12">
                <GlobeBackdrop />

                <Link
                    href={home()}
                    className="relative flex min-h-11 items-center gap-2 self-start rounded-md text-[15px] text-[#D6E0EA] outline-none hover:text-white focus-visible:ring-[3px] focus-visible:ring-ring"
                >
                    <ChevronLeft className="size-[18px]" aria-hidden="true" />
                    {t('auth_layout.back_to_site')}
                </Link>

                <div className="relative flex max-w-[460px] flex-col gap-3 lg:gap-4">
                    <div className="flex items-center gap-3">
                        <SchoolCrest className="size-11 lg:size-[52px]" />
                        <span className="font-heading text-lg font-bold">
                            {t('school.name')}
                        </span>
                    </div>
                    <p className="font-heading text-3xl leading-[1.05] font-bold tracking-[-0.02em] lg:text-[52px]">
                        {t('auth_layout.heading')}
                    </p>
                    <p className="hidden max-w-[380px] text-[17px] leading-relaxed text-[#C3D0DD] sm:block">
                        {t('auth_layout.text')}
                    </p>
                </div>

                <span className="relative hidden text-[13px] text-[#9FB3C8] lg:block">
                    {t('school.year')}
                </span>
            </aside>

            <main className="flex flex-1 items-center justify-center px-4 py-8 sm:px-6 lg:py-12">
                <div className="flex w-full max-w-[420px] flex-col gap-5 rounded-2xl border bg-card p-6 sm:p-10">
                    <div className="flex flex-col gap-1.5">
                        <h1 className="text-[28px] leading-tight font-bold">
                            {t(title)}
                        </h1>
                        <p className="text-[15px] text-muted-foreground">
                            {t(description)}
                        </p>
                    </div>
                    {children}
                </div>
            </main>
        </div>
    );
}
