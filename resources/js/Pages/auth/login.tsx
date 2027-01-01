import { Form, Head, usePage } from '@inertiajs/react';
import DemoLogin from '@/components/demo-login';
import InputError from '@/components/input-error';
import PasskeyVerify from '@/components/passkey-verify';
import PasswordInput from '@/components/password-input';
import StatusMessage from '@/components/status-message';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { useTranslations } from '@/hooks/use-translations';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

type Props = {
    status?: string;
    canResetPassword: boolean;
};

export default function Login({ status, canResetPassword }: Props) {
    const { t } = useTranslations();
    const { demo } = usePage().props;

    return (
        <>
            <Head title={t('login.title')} />

            <StatusMessage message={status} />

            {demo && <DemoLogin />}

            <Form
                {...store.form()}
                resetOnSuccess={['password']}
                className="flex flex-col gap-5"
            >
                {({ processing, errors }) => (
                    <>
                        <div className="grid gap-2">
                            <Label htmlFor="username">
                                {t('login.username')}
                            </Label>
                            <Input
                                id="username"
                                type="text"
                                name="username"
                                required
                                autoFocus
                                autoComplete="username"
                                autoCapitalize="none"
                                spellCheck={false}
                                placeholder={t('login.username_placeholder')}
                                aria-invalid={Boolean(errors.username)}
                                aria-describedby="username-error"
                            />
                            <InputError
                                id="username-error"
                                message={errors.username}
                            />
                        </div>

                        <div className="grid gap-2">
                            <Label htmlFor="password">
                                {t('login.password')}
                            </Label>
                            <PasswordInput
                                id="password"
                                name="password"
                                required
                                autoComplete="current-password"
                                placeholder="••••••••"
                                aria-invalid={Boolean(errors.password)}
                                aria-describedby="password-error"
                            />
                            <InputError
                                id="password-error"
                                message={errors.password}
                            />
                        </div>

                        <div className="flex flex-wrap items-center justify-between gap-x-2">
                            <Label
                                htmlFor="remember"
                                className="flex min-h-11 items-center gap-2 font-normal text-muted-foreground"
                            >
                                <Checkbox id="remember" name="remember" />
                                {t('login.remember')}
                            </Label>
                            {canResetPassword && (
                                <TextLink
                                    href={request()}
                                    className="flex min-h-11 items-center text-sm"
                                >
                                    {t('login.forgot')}
                                </TextLink>
                            )}
                        </div>

                        <Button
                            type="submit"
                            size="lg"
                            className="w-full"
                            disabled={processing}
                            data-test="login-button"
                        >
                            {processing && <Spinner />}
                            {t('login.submit')}
                        </Button>
                    </>
                )}
            </Form>

            {!demo && (
                <>
                    <PasskeyVerify
                        label={t('passkeys.login')}
                        loadingLabel={t('passkeys.login_loading')}
                        separator={t('passkeys.login_separator')}
                        separatorPosition="above"
                    />

                    <p className="rounded-md bg-muted px-3.5 py-3 text-[13px] leading-relaxed text-muted-foreground">
                        {t('login.help')}
                    </p>
                </>
            )}
        </>
    );
}

Login.layout = {
    title: 'login.title',
    description: 'login.description',
};
