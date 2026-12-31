import type { UrlMethodPair } from '@inertiajs/core';
import { router } from '@inertiajs/react';
import { usePasskeyVerify } from '@laravel/passkeys/react';
import { KeyRound } from 'lucide-react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Separator } from '@/components/ui/separator';
import { Spinner } from '@/components/ui/spinner';
import { translatePasskeyError } from '@/lib/passkey-errors';
import { useTranslations } from '@/hooks/use-translations';

type Props = {
    routes?: {
        options: UrlMethodPair;
        submit: UrlMethodPair;
    };
    label: string;
    loadingLabel: string;
    separator: string;
    separatorPosition?: 'above' | 'below';
};

export default function PasskeyVerify({
    routes,
    label,
    loadingLabel,
    separator,
    separatorPosition = 'below',
}: Props) {
    const { t } = useTranslations();

    const { verify, isLoading, error, isSupported } = usePasskeyVerify({
        ...(routes && {
            routes: {
                options: routes.options.url,
                submit: routes.submit.url,
            },
        }),
        onSuccess: (response) => {
            router.visit(response.redirect ?? '/dashboard');
        },
    });

    if (!isSupported) {
        return null;
    }

    const divider = (
        <div className="flex items-center gap-3 text-[13px] text-muted-foreground">
            <Separator className="flex-1" />
            <span>{separator}</span>
            <Separator className="flex-1" />
        </div>
    );

    return (
        <>
            {separatorPosition === 'above' && divider}

            <div className="grid gap-2">
                <Button
                    type="button"
                    variant="outline"
                    className="w-full"
                    onClick={verify}
                    disabled={isLoading}
                >
                    {isLoading ? <Spinner /> : <KeyRound aria-hidden="true" />}
                    {isLoading ? loadingLabel : label}
                </Button>
                {error && (
                    <InputError
                        message={translatePasskeyError(error, t)}
                        className="text-center"
                    />
                )}
            </div>

            {separatorPosition === 'below' && divider}
        </>
    );
}
