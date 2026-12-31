import { Form, Head } from '@inertiajs/react';
import InputError from '@/components/input-error';
import StatusMessage from '@/components/status-message';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { email } from '@/routes/password';
import { useTranslations } from '@/hooks/use-translations';

export default function ForgotPassword({ status }: { status?: string }) {
    const { t } = useTranslations();

    return (
        <>
            <Head title={t('forgot_password.title')} />

            <StatusMessage message={status} />

            <div className="space-y-6">
                <Form {...email.form()}>
                    {({ processing, errors }) => (
                        <>
                            <div className="grid gap-2">
                                <Label htmlFor="email">
                                    {t('forgot_password.email')}
                                </Label>
                                <Input
                                    id="email"
                                    type="email"
                                    name="email"
                                    autoComplete="email"
                                    autoFocus
                                    placeholder={t(
                                        'forgot_password.email_placeholder',
                                    )}
                                />

                                <InputError message={errors.email} />
                            </div>

                            <div className="my-6 flex items-center justify-start">
                                <Button
                                    className="w-full"
                                    disabled={processing}
                                    data-test="email-password-reset-link-button"
                                >
                                    {processing && <Spinner />}
                                    {t('forgot_password.submit')}
                                </Button>
                            </div>
                        </>
                    )}
                </Form>

                <p className="rounded-md bg-muted px-3.5 py-3 text-[13px] leading-relaxed text-muted-foreground">
                    {t('forgot_password.help')}
                </p>

                <TextLink
                    href={login()}
                    className="flex min-h-11 items-center justify-center text-sm"
                >
                    {t('forgot_password.back_to_login')}
                </TextLink>
            </div>
        </>
    );
}

ForgotPassword.layout = {
    title: 'forgot_password.title',
    description: 'forgot_password.description',
};
