import { usePage } from '@inertiajs/react';
import { useCallback } from 'react';

export type Translations = { [key: string]: string | Translations };

export type Translate = (
    key: string,
    replacements?: Record<string, string | number>,
) => string;

/**
 * Lee los textos de lang/es/ui.php: t('login.submit').
 * Si la clave no existe devuelve la propia clave, igual que __() en Laravel.
 */
export function useTranslations(): { t: Translate } {
    const { translations } = usePage().props;

    const t = useCallback<Translate>(
        (key, replacements = {}) => {
            const text = key
                .split('.')
                .reduce<string | Translations | undefined>(
                    (node, part) =>
                        typeof node === 'object' ? node[part] : undefined,
                    translations,
                );

            if (typeof text !== 'string') {
                return key;
            }

            return Object.entries(replacements).reduce(
                (result, [name, value]) =>
                    result.replaceAll(`:${name}`, String(value)),
                text,
            );
        },
        [translations],
    );

    return { t };
}
