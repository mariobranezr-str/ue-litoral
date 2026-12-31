import { Form, Link } from '@inertiajs/react';
import { Plus, Search } from 'lucide-react';
import type { ChangeEvent } from 'react';
import PanelPage from '@/components/panel-page';
import StatusBadge from '@/components/status-badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { NativeSelect } from '@/components/ui/native-select';
import { useTranslations } from '@/hooks/use-translations';
import { dashboard } from '@/routes/admin';
import { create, edit, index } from '@/routes/admin/users';
import type { AccountStatus, AccountSummary, Role } from '@/types';

type Props = {
    users: {
        data: AccountSummary[];
        total: number;
        current_page: number;
        last_page: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };
    roles: Role[];
    filters: { search: string; role: string; status: string };
};

const statuses: AccountStatus[] = ['active', 'pending', 'inactive'];

const submit = (event: ChangeEvent<HTMLSelectElement>) =>
    event.target.form?.requestSubmit();

export default function UsersIndex({ users, roles, filters }: Props) {
    const { t } = useTranslations();
    const filtered = Object.values(filters).some(Boolean);

    return (
        <PanelPage
            title={t('users.title')}
            heading={t('users.title')}
            subtitle={t('users.subtitle')}
            action={
                <Button asChild>
                    <Link href={create()}>
                        <Plus />
                        {t('users.new')}
                    </Link>
                </Button>
            }
        >
            <section className="flex min-w-0 flex-col gap-5 rounded-xl border bg-card p-4 sm:p-6">
                <Form
                    // Al quitar los filtros, los campos vuelven a su valor inicial.
                    key={filtered ? 'filtered' : 'all'}
                    {...index.form()}
                    options={{ preserveState: true, preserveScroll: true }}
                    role="search"
                    className="grid gap-3 lg:grid-cols-[1fr_13rem_13rem_auto]"
                >
                    <Input
                        type="search"
                        name="search"
                        defaultValue={filters.search}
                        maxLength={100}
                        aria-label={t('users.search')}
                        placeholder={t('users.search_placeholder')}
                    />
                    <NativeSelect
                        name="role"
                        defaultValue={filters.role}
                        aria-label={t('users.role')}
                        onChange={submit}
                    >
                        <option value="">{t('users.all_roles')}</option>
                        {roles.map((role) => (
                            <option key={role} value={role}>
                                {t(`roles.${role}`)}
                            </option>
                        ))}
                    </NativeSelect>
                    <NativeSelect
                        name="status"
                        defaultValue={filters.status}
                        aria-label={t('users.status')}
                        onChange={submit}
                    >
                        <option value="">{t('users.all_statuses')}</option>
                        {statuses.map((status) => (
                            <option key={status} value={status}>
                                {t(`users.statuses.${status}`)}
                            </option>
                        ))}
                    </NativeSelect>
                    <Button variant="outline" className="h-12">
                        <Search />
                        {t('users.search')}
                    </Button>
                </Form>

                <div className="flex min-h-11 flex-wrap items-center justify-between gap-x-4">
                    <p role="status" className="text-sm text-muted-foreground">
                        {users.total === 1
                            ? t('users.total_one')
                            : t('users.total', { total: users.total })}
                    </p>
                    {filtered && (
                        <Button variant="link" className="px-0" asChild>
                            <Link href={index()}>{t('users.clear')}</Link>
                        </Button>
                    )}
                </div>

                {users.data.length === 0 ? (
                    <p className="rounded-md bg-background p-4 text-[15px]">
                        {filtered ? t('users.none') : t('panel.empty')}
                    </p>
                ) : (
                    <table className="w-full text-[15px]">
                        <thead>
                            <tr className="border-b text-left text-[13px] text-muted-foreground">
                                <th className="px-2 py-2.5 font-semibold">
                                    {t('users.name')}
                                </th>
                                <th className="hidden px-2 py-2.5 font-semibold md:table-cell">
                                    {t('users.role')}
                                </th>
                                <th className="hidden px-2 py-2.5 font-semibold lg:table-cell">
                                    {t('users.code')}
                                </th>
                                <th className="hidden px-2 py-2.5 font-semibold sm:table-cell">
                                    {t('users.status')}
                                </th>
                                <th className="px-2 py-2.5">
                                    <span className="sr-only">
                                        {t('users.edit')}
                                    </span>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            {users.data.map((user) => (
                                <tr
                                    key={user.id}
                                    className="border-b last:border-b-0"
                                >
                                    <td className="px-2 py-3">
                                        <span className="block font-semibold break-words">
                                            {user.name}
                                        </span>
                                        <span className="block text-sm break-all text-muted-foreground">
                                            {user.username}
                                        </span>
                                        <span className="mt-1.5 flex flex-wrap items-center gap-2 text-sm sm:hidden">
                                            {t(`roles.${user.role}`)}
                                            <StatusBadge status={user.status} />
                                        </span>
                                    </td>
                                    <td className="hidden px-2 py-3 md:table-cell">
                                        {t(`roles.${user.role}`)}
                                    </td>
                                    <td className="hidden px-2 py-3 text-muted-foreground lg:table-cell">
                                        {user.code}
                                    </td>
                                    <td className="hidden px-2 py-3 sm:table-cell">
                                        <StatusBadge status={user.status} />
                                    </td>
                                    <td className="py-3 text-right">
                                        <Button variant="ghost" asChild>
                                            <Link
                                                href={edit(user.id)}
                                                aria-label={t(
                                                    'users.edit_account',
                                                    { name: user.name },
                                                )}
                                            >
                                                {t('users.edit')}
                                            </Link>
                                        </Button>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                )}

                {users.last_page > 1 && (
                    <nav
                        aria-label={t('users.pages')}
                        className="flex flex-wrap items-center justify-between gap-3"
                    >
                        <PageLink
                            href={users.prev_page_url}
                            label={t('users.previous')}
                        />
                        <span className="text-sm text-muted-foreground">
                            {t('users.page', {
                                page: users.current_page,
                                last: users.last_page,
                            })}
                        </span>
                        <PageLink
                            href={users.next_page_url}
                            label={t('users.next')}
                        />
                    </nav>
                )}
            </section>
        </PanelPage>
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

UsersIndex.layout = {
    breadcrumbs: [
        { title: 'nav.dashboard', href: dashboard() },
        { title: 'users.title', href: index() },
    ],
};
