import PanelPage from '@/components/panel-page';
import PanelSection from '@/components/panel-section';
import StatTile from '@/components/stat-tile';
import { useTranslations } from '@/hooks/use-translations';
import { dashboard } from '@/routes/admin';

type Props = {
    students: number;
    teachers: number;
    canSeeRiskReport: boolean;
};

export default function AdminDashboard({
    students,
    teachers,
    canSeeRiskReport,
}: Props) {
    const { t } = useTranslations();

    return (
        <PanelPage heading={t('admin_panel.title')} subtitle={t('school.year')}>
            <div className="grid grid-cols-2 gap-4 xl:grid-cols-4">
                <StatTile label={t('admin_panel.students')} value={students} />
                <StatTile label={t('admin_panel.teachers')} value={teachers} />
                <StatTile label={t('admin_panel.courses')} />
                <StatTile label={t('admin_panel.fees')} />
            </div>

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
            />
        </PanelPage>
    );
}

AdminDashboard.layout = {
    breadcrumbs: [{ title: 'nav.dashboard', href: dashboard() }],
};
