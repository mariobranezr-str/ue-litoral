import { usePage } from '@inertiajs/react';
import PanelPage from '@/components/panel-page';
import PanelSection from '@/components/panel-section';
import StatTile from '@/components/stat-tile';
import SubjectDot from '@/components/subject-dot';
import { useTranslations } from '@/hooks/use-translations';
import { dashboard } from '@/routes/teacher';
import type { SubjectColor } from '@/types';

type Course = {
    id: number;
    subject: string;
    color: SubjectColor;
    course: string;
    weekly_hours: number;
    students: number;
};

export default function TeacherDashboard({
    courses,
    students,
}: {
    courses: Course[];
    students: number;
}) {
    const { t } = useTranslations();
    const { auth } = usePage().props;

    return (
        <PanelPage
            heading={t('panel.greeting', { name: auth.user.name })}
            subtitle={t('panel.year')}
        >
            <div className="grid grid-cols-2 gap-4 xl:grid-cols-4">
                <StatTile
                    label={t('teacher_panel.students')}
                    value={students || null}
                />
                <StatTile label={t('teacher_panel.to_review')} />
                <StatTile label={t('teacher_panel.assignments')} />
                <StatTile label={t('teacher_panel.attendance')} />
            </div>

            <PanelSection
                title={t('teacher_panel.courses')}
                emptyText={t('teacher_panel.courses_empty')}
            >
                {courses.length > 0 && (
                    <ul className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        {courses.map((course) => (
                            <li
                                key={course.id}
                                className="flex flex-col gap-1 rounded-lg border p-5"
                            >
                                <span className="flex items-center gap-2 text-sm text-muted-foreground">
                                    <SubjectDot color={course.color} />
                                    {course.subject}
                                </span>
                                <span className="font-heading text-xl font-bold">
                                    {course.course}
                                </span>
                                <span className="text-sm text-muted-foreground">
                                    {course.students === 1
                                        ? t('teacher_panel.course_students_one')
                                        : t('teacher_panel.course_students', {
                                              count: course.students,
                                          })}
                                    {' · '}
                                    {t('teacher_panel.weekly_hours', {
                                        hours: course.weekly_hours,
                                    })}
                                </span>
                            </li>
                        ))}
                    </ul>
                )}
            </PanelSection>

            <div className="grid items-start gap-6 lg:grid-cols-5">
                <PanelSection
                    title={t('teacher_panel.to_review')}
                    emptyText={t('teacher_panel.submissions_empty')}
                    className="lg:col-span-3"
                />
                <PanelSection
                    title={t('teacher_panel.today')}
                    emptyText={t('teacher_panel.today_empty')}
                    className="lg:col-span-2"
                />
            </div>

            <PanelSection
                dark
                title={t('teacher_panel.week')}
                emptyText={t('teacher_panel.week_empty')}
            />
        </PanelPage>
    );
}

TeacherDashboard.layout = {
    breadcrumbs: [{ title: 'nav.dashboard', href: dashboard() }],
};
