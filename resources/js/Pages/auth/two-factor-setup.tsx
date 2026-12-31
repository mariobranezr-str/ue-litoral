import { Head, Link } from '@inertiajs/react';
import ManageTwoFactor from '@/components/manage-two-factor';
import StatusMessage from '@/components/status-message';
import { Button } from '@/components/ui/button';
import { useTranslations } from '@/hooks/use-translations';
import { dashboard, logout } from '@/routes';

export default function TwoFactorSetup({
    twoFactorEnabled,
}: {
    twoFactorEnabled: boolean;
}) {
    const { t } = useTranslations();

    return (
        <>
            <Head title={t('two_factor_setup.title')} />

            {twoFactorEnabled ? (
                <StatusMessage message={t('two_factor_setup.done')} />
            ) : (
                <p className="text-sm leading-relaxed text-muted-foreground">
                    {t('two_factor_setup.steps')}
                </p>
            )}

            <ManageTwoFactor
                canManageTwoFactor
                requiresConfirmation
                twoFactorRequired
                twoFactorEnabled={twoFactorEnabled}
                showHeading={false}
            />

            {twoFactorEnabled ? (
                <Button size="lg" asChild>
                    <Link href={dashboard()}>
                        {t('two_factor_setup.continue')}
                    </Link>
                </Button>
            ) : (
                <Button variant="ghost" asChild>
                    <Link href={logout()} as="button">
                        {t('nav.logout')}
                    </Link>
                </Button>
            )}
        </>
    );
}

TwoFactorSetup.layout = {
    title: 'two_factor_setup.title',
    description: 'two_factor_setup.description',
};
