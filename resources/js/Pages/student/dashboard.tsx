import { usePage } from '@inertiajs/react';
import PanelPage from '@/components/panel-page';
import PanelSection from '@/components/panel-section';
import StatTile from '@/components/stat-tile';
import { useTranslations } from '@/hooks/use-translations';
import { dashboard } from '@/routes/student';

export default function StudentDashboard() {
    const { t } = useTranslations();
    const { auth } = usePage().props;

    return (
        <PanelPage
            heading={t('panel.greeting', {
                name: auth.user.name.split(' ')[0],
            })}
            subtitle={t('panel.year')}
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
                />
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
