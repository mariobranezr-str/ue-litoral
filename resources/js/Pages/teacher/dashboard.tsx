import { usePage } from '@inertiajs/react';
import PanelPage from '@/components/panel-page';
import PanelSection from '@/components/panel-section';
import StatTile from '@/components/stat-tile';
import { useTranslations } from '@/hooks/use-translations';
import { dashboard } from '@/routes/teacher';

export default function TeacherDashboard() {
    const { t } = useTranslations();
    const { auth } = usePage().props;

    return (
        <PanelPage
            heading={t('panel.greeting', { name: auth.user.name })}
            subtitle={t('panel.year')}
        >
            <div className="grid grid-cols-2 gap-4 xl:grid-cols-4">
                <StatTile label={t('teacher_panel.students')} />
                <StatTile label={t('teacher_panel.to_review')} />
                <StatTile label={t('teacher_panel.assignments')} />
                <StatTile label={t('teacher_panel.attendance')} />
            </div>

            <PanelSection
                title={t('teacher_panel.courses')}
                emptyText={t('teacher_panel.courses_empty')}
            />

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
