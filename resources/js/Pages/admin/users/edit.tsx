import { Form } from '@inertiajs/react';
import AccountFields from '@/components/account-fields';
import ConfirmAction from '@/components/confirm-action';
import CredentialsDialog from '@/components/credentials-dialog';
import PanelPage from '@/components/panel-page';
import StatusBadge from '@/components/status-badge';
import { Button } from '@/components/ui/button';
import { useTranslations } from '@/hooks/use-translations';
import { dashboard } from '@/routes/admin';
import {
    index,
    password,
    status,
    twoFactor,
    update,
} from '@/routes/admin/users';
import type { Account } from '@/types';

export default function EditUser({
    account,
    canResetTwoFactor,
}: {
    account: Account;
    canResetTwoFactor: boolean;
}) {
    const { t } = useTranslations();
    const active = account.status !== 'inactive';
    const name = account.name;

    return (
        <PanelPage
            title={name}
            heading={name}
            subtitle={[t(`roles.${account.role}`), account.code]
                .filter(Boolean)
                .join(' · ')}
            action={<StatusBadge status={account.status} />}
        >
            <CredentialsDialog />

            <div className="grid items-start gap-6 xl:grid-cols-3">
                <section className="flex min-w-0 flex-col gap-5 rounded-xl border bg-card p-4 sm:p-6 xl:col-span-2">
                    <h2 className="text-[22px] leading-tight font-bold">
                        {t('users.data')}
                    </h2>
                    <Form
                        key={account.id}
                        {...update.form(account.id)}
                        options={{ preserveScroll: true }}
                        className="flex flex-col gap-6"
                    >
                        {({ processing, errors }) => (
                            <>
                                <AccountFields
                                    role={account.role}
                                    account={account}
                                    errors={errors}
                                />
                                <Button
                                    className="self-start"
                                    disabled={processing}
                                >
                                    {t('common.save')}
                                </Button>
                            </>
                        )}
                    </Form>
                </section>

                <section className="flex min-w-0 flex-col gap-4 rounded-xl border bg-card p-4 sm:p-6">
                    <h2 className="text-[22px] leading-tight font-bold">
                        {t('users.access')}
                    </h2>
                    <p className="text-sm text-muted-foreground">
                        {account.last_login
                            ? t('users.last_login', {
                                  time: account.last_login,
                              })
                            : t('users.never_logged_in')}
                    </p>
                    <ConfirmAction
                        form={password.form(account.id)}
                        label={t('users.reset_password')}
                        text={t('users.reset_password_text', { name })}
                    />
                    {canResetTwoFactor && (
                        <ConfirmAction
                            form={twoFactor.form(account.id)}
                            label={t('users.reset_two_factor')}
                            text={t('users.reset_two_factor_text', { name })}
                        />
                    )}
                    <ConfirmAction
                        key={account.status}
                        form={status.form(account.id)}
                        label={t(
                            active ? 'users.deactivate' : 'users.activate',
                        )}
                        text={t(
                            active
                                ? 'users.deactivate_text'
                                : 'users.activate_text',
                            { name },
                        )}
                        destructive={active}
                    >
                        <input
                            type="hidden"
                            name="is_active"
                            value={active ? '0' : '1'}
                        />
                    </ConfirmAction>
                </section>
            </div>
        </PanelPage>
    );
}

EditUser.layout = {
    breadcrumbs: [
        { title: 'nav.dashboard', href: dashboard() },
        { title: 'users.title', href: index() },
    ],
};
