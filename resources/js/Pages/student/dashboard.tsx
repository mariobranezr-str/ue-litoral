import { usePage } from '@inertiajs/react';
import PanelPage from '@/components/panel-page';
import PanelSection from '@/components/panel-section';
import StatTile from '@/components/stat-tile';
import SubjectDot from '@/components/subject-dot';
import { useTranslations } from '@/hooks/use-translations';
import { dashboard } from '@/routes/student';
import type { SubjectColor } from '@/types';

type Subject = {
    id: number;
    name: string;
    color: SubjectColor;
    teacher: string | null;
};

export default function StudentDashboard({
    course,
    subjects,
}: {
    course: { grade: string; parallel: string } | null;
    subjects: Subject[];
}) {
    const { t } = useTranslations();
    const { auth } = usePage().props;

    return (
        <PanelPage
            heading={t('panel.greeting', {
                name: auth.user.name.split(' ')[0],
            })}
            subtitle={
                course ? t('student_panel.course', course) : t('panel.year')
            }
        >
            <div className="grid grid-cols-2 gap-4 xl:grid-cols-4">
                <StatTile label={t('student_panel.average')} />
                <StatTile label={t('student_panel.pending')} />
                <StatTile label={t('student_panel.attendance')} />
                <StatTile label={t('student_panel.next_exam')} />
            </div>

            <div className="grid items-start gap-6 lg:grid-cols-3">
                <PanelSection
                    title={t('student_panel.subjects')}
                    emptyText={t('student_panel.subjects_empty')}
                    className="lg:col-span-2"
                >
                    {subjects.length > 0 && (
                        <ul className="grid gap-4 sm:grid-cols-2">
                            {subjects.map((subject) => (
                                <li
                                    key={subject.id}
                                    className="flex flex-col gap-1 rounded-lg border p-5"
                                >
                                    <span className="flex items-center gap-2 font-semibold">
                                        <SubjectDot color={subject.color} />
                                        {subject.name}
                                    </span>
                                    <span className="text-sm text-muted-foreground">
                                        {subject.teacher ??
                                            t('student_panel.no_teacher')}
                                    </span>
                                </li>
                            ))}
                        </ul>
                    )}
                </PanelSection>
                <div className="flex flex-col gap-6">
                    <PanelSection
                        dark
                        title={t('student_panel.schedule')}
                        emptyText={t('student_panel.schedule_empty')}
                    />
                    <PanelSection
                        title={t('student_panel.tasks')}
                        emptyText={t('student_panel.tasks_empty')}
                    />
                </div>
            </div>

            <PanelSection
                title={t('student_panel.grades')}
                emptyText={t('student_panel.grades_empty')}
            />
        </PanelPage>
    );
}

StudentDashboard.layout = {
    breadcrumbs: [{ title: 'nav.dashboard', href: dashboard() }],
};
