import { Form, Link } from '@inertiajs/react';
import { useState } from 'react';
import AccountFields from '@/components/account-fields';
import CourseOptions from '@/components/course-options';
import InputError from '@/components/input-error';
import PanelPage from '@/components/panel-page';
import SelectField from '@/components/select-field';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { NativeSelect } from '@/components/ui/native-select';
import { useTranslations } from '@/hooks/use-translations';
import { dashboard } from '@/routes/admin';
import { create, index, store } from '@/routes/admin/users';
import type { CourseOption, Role } from '@/types';

export default function CreateUser({
    roles,
    initialRole,
    courses,
}: {
    roles: Role[];
    initialRole: Role;
    courses: CourseOption[];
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

                        {role === 'student' && courses.length > 0 && (
                            <div className="border-t pt-5 sm:max-w-sm">
                                <SelectField
                                    name="course_id"
                                    label={t('enrollments.course_optional')}
                                    help={t('enrollments.course_help')}
                                    error={errors.course_id}
                                >
                                    <option value="">
                                        {t('enrollments.course_none')}
                                    </option>
                                    <CourseOptions courses={courses} />
                                </SelectField>
                            </div>
                        )}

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
