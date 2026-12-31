import { Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { useTranslations } from '@/hooks/use-translations';

export type Paginated<T> = {
    data: T[];
    total: number;
    current_page: number;
    last_page: number;
    prev_page_url: string | null;
    next_page_url: string | null;
};

export default function Pagination({ page }: { page: Paginated<unknown> }) {
    const { t } = useTranslations();

    if (page.last_page <= 1) {
        return null;
    }

    return (
        <nav
            aria-label={t('users.pages')}
            className="flex items-center justify-between gap-2"
        >
            <PageLink href={page.prev_page_url} label={t('users.previous')} />
            <span className="text-center text-sm text-muted-foreground">
                {t('users.page', {
                    page: page.current_page,
                    last: page.last_page,
                })}
            </span>
            <PageLink href={page.next_page_url} label={t('users.next')} />
        </nav>
    );
}

function PageLink({ href, label }: { href: string | null; label: string }) {
    return href ? (
        <Button variant="outline" asChild>
            <Link href={href}>{label}</Link>
        </Button>
    ) : (
        <Button variant="outline" disabled>
            {label}
        </Button>
    );
}
