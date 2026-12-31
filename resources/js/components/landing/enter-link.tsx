import { Link, usePage } from '@inertiajs/react';
import { useTranslations } from '@/hooks/use-translations';
import { cn } from '@/lib/utils';
import { dashboard, login } from '@/routes';

type Props = { label: string; className?: string };

/** Lleva al ingreso, o al panel si ya hay una sesión abierta. */
export default function EnterLink({ label, className }: Props) {
    const { t } = useTranslations();
    const { auth } = usePage().props;

    return (
        <Link
            href={auth.user ? dashboard() : login()}
            className={cn(
                'inline-flex min-h-11 items-center justify-center font-semibold outline-none focus-visible:ring-[3px] focus-visible:ring-white',
                className,
            )}
        >
            {auth.user ? t('home.panel') : label}
        </Link>
    );
}
