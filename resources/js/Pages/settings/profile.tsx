import { Form, Head, usePage } from '@inertiajs/react';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { edit } from '@/routes/profile';
import type { Auth } from '@/types';
import { useTranslations } from '@/hooks/use-translations';

type PageProps = {
    auth: Auth;
};

export default function Profile() {
    const { t } = useTranslations();

    const { auth } = usePage<PageProps>().props;

    return (
        <>
            <Head title={t('profile.page_title')} />

            <h1 className="sr-only">{t('profile.page_title')}</h1>

            <div className="space-y-6">
                <Heading
                    variant="small"
                    title={t('profile.title')}
                    description={t('profile.description')}
                />

                <Form
                    {...ProfileController.update.form()}
                    options={{
                        preserveScroll: true,
                    }}
                    className="space-y-6"
                >
                    {({ processing, errors }) => (
                        <>
                            <div className="grid gap-2">
                                <Label htmlFor="username">
                                    {t('profile.username')}
                                </Label>

                                <Input
                                    id="username"
                                    value={auth.user.username}
                                    readOnly
                                    className="bg-muted text-muted-foreground"
                                    aria-describedby="username-help"
                                />

                                <p
                                    id="username-help"
                                    className="text-[13px] text-muted-foreground"
                                >
                                    {t('profile.username_help')}
                                </p>
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="name">
                                    {t('profile.name')}
                                </Label>

                                <Input
                                    id="name"
                                    defaultValue={auth.user.name}
                                    name="name"
                                    required
                                    autoComplete="name"
                                />

                                <InputError message={errors.name} />
                            </div>

                            {auth.role !== 'student' && (
                                <div className="grid gap-2">
                                    <Label htmlFor="email">
                                        {t('profile.email')}
                                    </Label>

                                    <Input
                                        id="email"
                                        type="email"
                                        defaultValue={auth.user.email ?? ''}
                                        name="email"
                                        autoComplete="email"
                                        placeholder={t(
                                            'profile.email_placeholder',
                                        )}
                                    />

                                    <InputError message={errors.email} />
                                </div>
                            )}

                            <div className="flex items-center gap-4">
                                <Button
                                    disabled={processing}
                                    data-test="update-profile-button"
                                >
                                    {t('common.save')}
                                </Button>
                            </div>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}

Profile.layout = {
    breadcrumbs: [
        {
            title: 'settings.profile',
            href: edit(),
        },
    ],
};
