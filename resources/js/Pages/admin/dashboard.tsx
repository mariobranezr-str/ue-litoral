import { Link } from '@inertiajs/react';
import EnrollmentsTable from '@/components/enrollments-table';
import PanelPage from '@/components/panel-page';
import PanelSection from '@/components/panel-section';
import StatTile from '@/components/stat-tile';
import { useTranslations } from '@/hooks/use-translations';
import { dashboard } from '@/routes/admin';
import {
    create as createCourse,
    index as courses,
} from '@/routes/admin/courses';
import { index as enrollmentsIndex } from '@/routes/admin/enrollments';
import { create } from '@/routes/admin/users';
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
            heading={t('admin_panel.title')}
            subtitle={[t('school.year'), term].filter(Boolean).join(' · ')}
        >
            <div className="grid grid-cols-2 gap-4 xl:grid-cols-4">
                <StatTile
                    label={t('admin_panel.students')}
                    value={students || null}
                />
                <StatTile
                    label={t('admin_panel.teachers')}
                    value={teachers || null}
                />
                <StatTile
                    label={t('admin_panel.courses')}
                    value={courseCount || null}
                />
                <StatTile label={t('admin_panel.fees')} />
            </div>

            <nav
                aria-label={t('admin_panel.actions')}
                className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4"
            >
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
            </nav>

            <div className="grid items-start gap-6 lg:grid-cols-5">
                {canSeeRiskReport && (
                    <PanelSection
                        dark
                        title={t('admin_panel.risk')}
                        emptyText={t('admin_panel.risk_empty')}
                        className="lg:col-span-3"
                    />
                )}
                <PanelSection
                    title={t('admin_panel.fees_by_level')}
                    emptyText={t('admin_panel.fees_empty')}
                    className={
                        canSeeRiskReport ? 'lg:col-span-2' : 'lg:col-span-5'
                    }
                />
            </div>

            <PanelSection
                title={t('admin_panel.enrollments')}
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
            className="flex flex-col gap-1 rounded-lg border bg-card p-5 outline-none hover:border-primary focus-visible:ring-[3px] focus-visible:ring-ring"
        >
            <span className="font-semibold">{title}</span>
            <span className="text-sm text-muted-foreground">{text}</span>
        </Link>
    );
}

AdminDashboard.layout = {
    breadcrumbs: [{ title: 'nav.dashboard', href: dashboard() }],
};
