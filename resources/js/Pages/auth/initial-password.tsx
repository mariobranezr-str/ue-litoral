import { Form, Head, Link } from '@inertiajs/react';
import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { useTranslations } from '@/hooks/use-translations';
import { logout } from '@/routes';
import { update } from '@/routes/initial-password';

type Props = {
    passwordRules: string;
    minimumLength: number;
};

export default function InitialPassword({
    passwordRules,
    minimumLength,
}: Props) {
    const { t } = useTranslations();

    return (
        <>
            <Head title={t('initial_password.title')} />

            <Form
                {...update.form()}
                resetOnError
                resetOnSuccess
                className="flex flex-col gap-5"
            >
                {({ processing, errors }) => (
                    <>
                        <div className="grid gap-2">
                            <Label htmlFor="password">
                                {t('initial_password.password')}
                            </Label>
                            <PasswordInput
                                id="password"
                                name="password"
                                required
                                autoFocus
                                autoComplete="new-password"
                                passwordrules={passwordRules}
                                aria-invalid={Boolean(errors.password)}
                                aria-describedby="password-help password-error"
                            />
                            <p
                                id="password-help"
                                className="text-[13px] text-muted-foreground"
                            >
                                {t('security.password_help', {
                                    min: minimumLength,
                                })}
                            </p>
                            <InputError
                                id="password-error"
                                message={errors.password}
                            />
                        </div>

                        <div className="grid gap-2">
                            <Label htmlFor="password_confirmation">
                                {t('initial_password.password_confirmation')}
                            </Label>
                            <PasswordInput
                                id="password_confirmation"
                                name="password_confirmation"
                                required
                                autoComplete="new-password"
                                passwordrules={passwordRules}
                            />
                        </div>

                        <Button
                            type="submit"
                            size="lg"
                            className="w-full"
                            disabled={processing}
                        >
                            {processing && <Spinner />}
                            {t('initial_password.submit')}
                        </Button>
                    </>
                )}
            </Form>

            <Button variant="ghost" asChild>
                <Link href={logout()} as="button">
                    {t('nav.logout')}
                </Link>
            </Button>
        </>
    );
}

InitialPassword.layout = {
    title: 'initial_password.title',
    description: 'initial_password.description',
};
