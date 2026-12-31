import { usePage } from '@inertiajs/react';
import { Copy } from 'lucide-react';
import { useState } from 'react';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogTitle,
} from '@/components/ui/dialog';
import { useClipboard } from '@/hooks/use-clipboard';
import { useTranslations } from '@/hooks/use-translations';
import type { Credentials } from '@/types';

/**
 * Muestra la contraseña inicial una sola vez. Llega como dato flash: no queda en el historial del
 * navegador ni vuelve al recargar.
 */
export default function CredentialsDialog() {
    const { t } = useTranslations();
    const credentials = usePage().flash.credentials as Credentials | undefined;
    const [dismissed, setDismissed] = useState<string>();
    const [copied, copy] = useClipboard();

    if (!credentials || credentials.password === dismissed) {
        return null;
    }

    const text = `${t('users.username')}: ${credentials.username}\n${t('users.password')}: ${credentials.password}`;

    return (
        <Dialog open onOpenChange={() => setDismissed(credentials.password)}>
            {/* Un toque fuera no la cierra: no se puede volver a ver. */}
            <DialogContent
                onInteractOutside={(event) => event.preventDefault()}
            >
                <DialogTitle>{t('users.credentials_title')}</DialogTitle>
                <DialogDescription>
                    {t('users.credentials_text', { name: credentials.name })}
                </DialogDescription>
                <dl className="grid gap-3 rounded-md bg-background p-4">
                    <div>
                        <dt className="text-[13px] text-muted-foreground">
                            {t('users.username')}
                        </dt>
                        <dd className="font-mono text-lg font-semibold break-all">
                            {credentials.username}
                        </dd>
                    </div>
                    <div>
                        <dt className="text-[13px] text-muted-foreground">
                            {t('users.password')}
                        </dt>
                        <dd
                            className="font-mono text-lg font-semibold break-all"
                            data-test="initial-password"
                        >
                            {credentials.password}
                        </dd>
                    </div>
                </dl>
                <DialogFooter className="gap-2">
                    <Button variant="outline" onClick={() => void copy(text)}>
                        <Copy />
                        {copied === text ? t('users.copied') : t('users.copy')}
                    </Button>
                    <Button onClick={() => setDismissed(credentials.password)}>
                        {t('users.credentials_done')}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    );
}
