import { Form, Link } from '@inertiajs/react';
import { useState } from 'react';
import AccountFields from '@/components/account-fields';
import InputError from '@/components/input-error';
import PanelPage from '@/components/panel-page';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { NativeSelect } from '@/components/ui/native-select';
import { useTranslations } from '@/hooks/use-translations';
import { dashboard } from '@/routes/admin';
import { create, index, store } from '@/routes/admin/users';
import type { Role } from '@/types';

export default function CreateUser({
    roles,
    initialRole,
}: {
    roles: Role[];
    initialRole: Role;
}) {
    const { t } = useTranslations();
    const [role, setRole] = useState(initialRole);

    return (
        <PanelPage
            title={t('users.create_title')}
            heading={t('users.create_title')}
            subtitle={t('users.create_text')}
        >
            <Form
                {...store.form()}
                className="flex max-w-3xl flex-col gap-6 rounded-xl border bg-card p-4 sm:p-6"
            >
                {({ processing, errors }) => (
                    <>
                        <div className="grid gap-2 sm:max-w-xs">
                            <Label htmlFor="role">{t('users.role')}</Label>
                            <NativeSelect
                                id="role"
                                name="role"
                                value={role}
                                onChange={(event) =>
                                    setRole(event.target.value as Role)
                                }
                                aria-describedby="role-help"
                            >
                                {roles.map((option) => (
                                    <option key={option} value={option}>
                                        {t(`roles.${option}`)}
                                    </option>
                                ))}
                            </NativeSelect>
                            <p
                                id="role-help"
                                className="text-[13px] text-muted-foreground"
                            >
                                {t('users.role_help')}
                            </p>
                            <InputError message={errors.role} />
                        </div>

                        <AccountFields role={role} errors={errors} />

                        <div className="flex flex-wrap gap-3">
                            <Button disabled={processing}>
                                {t('users.create')}
                            </Button>
                            <Button variant="secondary" asChild>
                                <Link href={index()}>{t('common.cancel')}</Link>
                            </Button>
                        </div>
                    </>
                )}
            </Form>
        </PanelPage>
    );
}

CreateUser.layout = {
    breadcrumbs: [
        { title: 'nav.dashboard', href: dashboard() },
        { title: 'users.title', href: index() },
        { title: 'users.create_title', href: create() },
    ],
};
