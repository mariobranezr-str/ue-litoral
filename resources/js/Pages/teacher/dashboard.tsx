import { usePage } from '@inertiajs/react';
import {
    CalendarCheck,
    CalendarDays,
    Inbox,
    NotebookPen,
    School,
    Users,
} from 'lucide-react';
import PanelPage from '@/components/panel-page';
import PanelSection from '@/components/panel-section';
import StatTile from '@/components/stat-tile';
import { subjectBorders } from '@/components/subject-dot';
import { useTranslations } from '@/hooks/use-translations';
import { cn } from '@/lib/utils';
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
            title={t('teacher_panel.title')}
            heading={t('panel.greeting', { name: auth.user.name })}
            subtitle={[
                courses.length > 0 &&
                    (courses.length === 1
                        ? t('teacher_panel.course_count_one')
                        : t('teacher_panel.course_count', {
                              count: courses.length,
                          })),
                t('panel.year'),
            ]
                .filter(Boolean)
                .join(' · ')}
        >
            <div className="grid grid-cols-2 gap-4 xl:grid-cols-4">
                <StatTile
                    icon={Users}
                    label={t('teacher_panel.students')}
                    emptyText={t('teacher_panel.students_empty')}
                    value={students || null}
                />
                <StatTile
                    icon={Inbox}
                    label={t('teacher_panel.to_review')}
                    emptyText={t('teacher_panel.to_review_empty')}
                />
                <StatTile
                    icon={NotebookPen}
                    label={t('teacher_panel.assignments')}
                    emptyText={t('teacher_panel.assignments_empty')}
                />
                <StatTile
                    icon={CalendarCheck}
                    label={t('teacher_panel.attendance')}
                    emptyText={t('teacher_panel.attendance_empty')}
                />
            </div>

            {courses.length === 0 ? (
                <PanelSection
                    icon={School}
                    title={t('teacher_panel.courses')}
                    emptyText={t('teacher_panel.courses_empty')}
                />
            ) : (
                <section className="flex flex-col gap-3.5">
                    <h2 className="text-[22px] leading-tight font-bold">
                        {t('teacher_panel.courses')}
                    </h2>
                    <ul className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        {courses.map((course) => (
                            <li
                                key={course.id}
                                className={cn(
                                    'flex flex-col gap-1.5 rounded-lg border-t-6 bg-card p-5',
                                    subjectBorders[course.color],
                                )}
                            >
                                <span className="text-[13px] text-muted-foreground">
                                    {course.subject}
                                </span>
                                <span className="font-heading text-[22px] leading-tight font-bold">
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
                </section>
            )}

            <div className="grid items-start gap-6 lg:grid-cols-5">
                <PanelSection
                    icon={Inbox}
                    title={t('teacher_panel.to_review')}
                    emptyText={t('teacher_panel.submissions_empty')}
                    className="lg:col-span-3"
                />
                <PanelSection
                    icon={CalendarCheck}
                    title={t('teacher_panel.today')}
                    emptyText={t('teacher_panel.today_empty')}
                    className="lg:col-span-2"
                />
            </div>

            <PanelSection
                dark
                icon={CalendarDays}
                title={t('teacher_panel.week')}
                emptyText={t('teacher_panel.week_empty')}
            />
        </PanelPage>
    );
}

TeacherDashboard.layout = {
    breadcrumbs: [{ title: 'nav.dashboard', href: dashboard() }],
};
