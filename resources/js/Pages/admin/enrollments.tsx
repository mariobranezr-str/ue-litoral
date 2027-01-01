import { Form, Link } from '@inertiajs/react';
import { ClipboardList, Plus, Search, SearchX } from 'lucide-react';
import type { ChangeEvent } from 'react';
import EnrollmentsTable from '@/components/enrollments-table';
import Pagination from '@/components/pagination';
import type { Paginated } from '@/components/pagination';
import EmptyState from '@/components/empty-state';
import PanelPage from '@/components/panel-page';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { NativeSelect } from '@/components/ui/native-select';
import { useTranslations } from '@/hooks/use-translations';
import { dashboard } from '@/routes/admin';
import { index } from '@/routes/admin/enrollments';
import { create, index as users } from '@/routes/admin/users';
import type { CourseOption, EnrollmentSummary } from '@/types';

type Props = {
    year: string;
    enrollments: Paginated<EnrollmentSummary>;
    courses: CourseOption[];
    unenrolled: number;
    filters: {
        search: string;
        course: string;
        status: string;
        credentials: string;
    };
};

const submit = (event: ChangeEvent<HTMLSelectElement>) =>
    event.target.form?.requestSubmit();

export default function Enrollments({
    year,
    enrollments,
    courses,
    unenrolled,
    filters,
}: Props) {
    const { t } = useTranslations();
    const filtered = Object.values(filters).some(Boolean);

    return (
        <PanelPage
            title={t('enrollments.title')}
            heading={t('enrollments.title')}
            subtitle={t('enrollments.subtitle', { year })}
            action={
                <Button asChild>
                    <Link href={create({ query: { role: 'student' } })}>
                        <Plus />
                        {t('enrollments.new')}
                    </Link>
                </Button>
            }
        >
            {unenrolled > 0 && (
                <div className="flex flex-wrap items-center justify-between gap-x-4 rounded-lg bg-warning px-5 py-2 text-warning-foreground">
                    <p className="text-[15px]">
                        {unenrolled === 1
                            ? t('enrollments.unenrolled_one')
                            : t('enrollments.unenrolled', {
                                  count: unenrolled,
                              })}
                    </p>
                    <Link
                        href={users({
                            query: { role: 'student', status: 'unenrolled' },
                        })}
                        className="flex min-h-11 items-center font-semibold underline"
                    >
                        {t('enrollments.see_unenrolled')}
                    </Link>
                </div>
            )}

            <section className="flex min-w-0 flex-col gap-5 rounded-xl bg-card p-4 sm:p-6">
                <Form
                    key={filtered ? 'filtered' : 'all'}
                    {...index.form()}
                    options={{ preserveState: true, preserveScroll: true }}
                    role="search"
                    className="grid gap-3 md:grid-cols-3"
                >
                    <div className="grid gap-3 sm:grid-cols-[1fr_auto] md:col-span-3">
                        <Input
                            type="search"
                            name="search"
                            defaultValue={filters.search}
                            maxLength={100}
                            aria-label={t('users.search')}
                            placeholder={t('users.search_placeholder')}
                        />
                        <Button variant="outline" className="h-12">
                            <Search />
                            {t('users.search')}
                        </Button>
                    </div>
                    <NativeSelect
                        name="course"
                        defaultValue={filters.course}
                        aria-label={t('enrollments.course')}
                        onChange={submit}
                    >
                        <option value="">{t('enrollments.all_courses')}</option>
                        {courses.map((course) => (
                            <option key={course.id} value={course.id}>
                                {course.name}
                            </option>
                        ))}
                    </NativeSelect>
                    <NativeSelect
                        name="status"
                        defaultValue={filters.status}
                        aria-label={t('enrollments.status')}
                        onChange={submit}
                    >
                        <option value="">
                            {t('enrollments.all_statuses')}
                        </option>
                        {['active', 'withdrawn', 'transferred'].map(
                            (status) => (
                                <option key={status} value={status}>
                                    {t(`enrollments.statuses.${status}`)}
                                </option>
                            ),
                        )}
                    </NativeSelect>
                    <NativeSelect
                        name="credentials"
                        defaultValue={filters.credentials}
                        aria-label={t('enrollments.credentials')}
                        onChange={submit}
                    >
                        <option value="">
                            {t('enrollments.all_credentials')}
                        </option>
                        <option value="delivered">
                            {t('enrollments.delivered')}
                        </option>
                        <option value="pending">
                            {t('enrollments.pending')}
                        </option>
                    </NativeSelect>
                </Form>

                <div className="flex min-h-11 flex-wrap items-center justify-between gap-x-4">
                    <p role="status" className="text-sm text-muted-foreground">
                        {enrollments.total === 1
                            ? t('enrollments.total_one')
                            : t('enrollments.total', {
                                  total: enrollments.total,
                              })}
                    </p>
                    {filtered && enrollments.data.length > 0 && (
                        <Button variant="link" className="px-0" asChild>
                            <Link href={index()}>{t('users.clear')}</Link>
                        </Button>
                    )}
                </div>

                {enrollments.data.length > 0 ? (
                    <EnrollmentsTable enrollments={enrollments.data} actions />
                ) : (
                    <EmptyState
                        icon={filtered ? SearchX : ClipboardList}
                        title={filtered ? t('common.no_results') : undefined}
                        text={t(
                            filtered ? 'enrollments.none' : 'enrollments.empty',
                        )}
                        action={
                            <Button variant="outline" asChild>
                                {filtered ? (
                                    <Link href={index()}>
                                        {t('users.clear')}
                                    </Link>
                                ) : (
                                    <Link
                                        href={create({
                                            query: { role: 'student' },
                                        })}
                                    >
                                        {t('enrollments.new')}
                                    </Link>
                                )}
                            </Button>
                        }
                    />
                )}

                <Pagination page={enrollments} />
            </section>
        </PanelPage>
    );
}

Enrollments.layout = {
    breadcrumbs: [
        { title: 'nav.dashboard', href: dashboard() },
        { title: 'enrollments.title', href: index() },
    ],
};
