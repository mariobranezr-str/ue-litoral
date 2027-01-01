import { Form, Link } from '@inertiajs/react';
import {
    BookOpen,
    ClipboardList,
    GraduationCap,
    Plus,
    School,
    Search,
    Sparkles,
    Wallet,
} from 'lucide-react';
import EnrollmentsTable from '@/components/enrollments-table';
import PanelPage from '@/components/panel-page';
import PanelSection from '@/components/panel-section';
import StatTile from '@/components/stat-tile';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { useTranslations } from '@/hooks/use-translations';
import { dashboard } from '@/routes/admin';
import {
    create as createCourse,
    index as courses,
} from '@/routes/admin/courses';
import { index as enrollmentsIndex } from '@/routes/admin/enrollments';
import { create, index as users } from '@/routes/admin/users';
import type { EnrollmentSummary } from '@/types';

type Props = {
    students: number | null;
    teachers: number;
    courses: number | null;
    term: string | null;
    enrollments: EnrollmentSummary[];
    canSeeRiskReport: boolean;
};

export default function AdminDashboard({
    students,
    teachers,
    courses: courseCount,
    term,
    enrollments,
    canSeeRiskReport,
}: Props) {
    const { t } = useTranslations();

    return (
        <PanelPage
            title={t('admin_panel.title')}
            action={<PeopleSearch />}
            heading={t('admin_panel.title')}
            subtitle={[t('school.year'), term].filter(Boolean).join(' · ')}
        >
            <div className="grid grid-cols-2 gap-4 xl:grid-cols-4">
                <StatTile
                    icon={GraduationCap}
                    label={t('admin_panel.students')}
                    emptyText={t('admin_panel.students_empty')}
                    value={students || null}
                />
                <StatTile
                    icon={BookOpen}
                    label={t('admin_panel.teachers')}
                    emptyText={t('admin_panel.teachers_empty')}
                    value={teachers || null}
                />
                <StatTile
                    icon={School}
                    label={t('admin_panel.courses')}
                    emptyText={t('admin_panel.courses_empty')}
                    value={courseCount || null}
                />
                <StatTile
                    highlighted
                    icon={Wallet}
                    label={t('admin_panel.fees')}
                    emptyText={t('admin_panel.fees_tile_empty')}
                />
            </div>

            <nav
                aria-labelledby="quick-actions"
                className="flex flex-col gap-3.5 rounded-xl bg-card p-5 sm:p-6"
            >
                <h2
                    id="quick-actions"
                    className="text-[22px] leading-tight font-bold"
                >
                    {t('admin_panel.actions')}
                </h2>
                <div className="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                    <QuickAction
                        href={create({ query: { role: 'student' } })}
                        title={t('admin_panel.add_student')}
                        text={t('admin_panel.add_student_text')}
                    />
                    <QuickAction
                        href={create({ query: { role: 'teacher' } })}
                        title={t('admin_panel.add_teacher')}
                        text={t('admin_panel.add_teacher_text')}
                    />
                    <QuickAction
                        href={createCourse()}
                        title={t('admin_panel.add_course')}
                        text={t('admin_panel.add_course_text')}
                    />
                    <QuickAction
                        href={courses()}
                        title={t('admin_panel.assign_teacher')}
                        text={t('admin_panel.assign_teacher_text')}
                    />
                </div>
            </nav>

            <div className="grid items-start gap-6 lg:grid-cols-5">
                {canSeeRiskReport && (
                    <PanelSection
                        dark
                        icon={Sparkles}
                        title={t('admin_panel.risk')}
                        emptyText={t('admin_panel.risk_empty')}
                        className="lg:col-span-3"
                    />
                )}
                <PanelSection
                    icon={Wallet}
                    title={t('admin_panel.fees_by_level')}
                    emptyText={t('admin_panel.fees_empty')}
                    className={
                        canSeeRiskReport ? 'lg:col-span-2' : 'lg:col-span-5'
                    }
                />
            </div>

            <PanelSection
                icon={ClipboardList}
                title={t('admin_panel.enrollments')}
                action={
                    <Button asChild>
                        <Link href={create({ query: { role: 'student' } })}>
                            <Plus />
                            {t('enrollments.new')}
                        </Link>
                    </Button>
                }
                emptyText={t('admin_panel.enrollments_empty')}
            >
                {enrollments.length > 0 && (
                    <>
                        <EnrollmentsTable enrollments={enrollments} />
                        <Link
                            href={enrollmentsIndex()}
                            className="flex min-h-11 items-center self-start font-semibold text-primary hover:underline"
                        >
                            {t('admin_panel.enrollments_all')}
                        </Link>
                    </>
                )}
            </PanelSection>
        </PanelPage>
    );
}

function PeopleSearch() {
    const { t } = useTranslations();

    return (
        <Form
            {...users.form()}
            role="search"
            className="relative w-full sm:w-80"
        >
            <Search
                aria-hidden="true"
                className="pointer-events-none absolute top-1/2 left-3.5 size-[18px] -translate-y-1/2 text-muted-foreground"
            />
            <Input
                type="search"
                name="search"
                maxLength={100}
                aria-label={t('admin_panel.search')}
                placeholder={t('admin_panel.search')}
                className="bg-card pl-10.5"
            />
        </Form>
    );
}

function QuickAction({
    href,
    title,
    text,
}: {
    href: ReturnType<typeof create | typeof courses>;
    title: string;
    text: string;
}) {
    return (
        <Link
            href={href}
            className="flex min-h-18 flex-col justify-center gap-0.5 rounded-[16px] border bg-background px-4 py-3 outline-none hover:border-primary focus-visible:ring-[3px] focus-visible:ring-ring"
        >
            <span className="font-semibold">{title}</span>
            <span className="text-[13px] text-muted-foreground">{text}</span>
        </Link>
    );
}

AdminDashboard.layout = {
    breadcrumbs: [{ title: 'nav.dashboard', href: dashboard() }],
};
