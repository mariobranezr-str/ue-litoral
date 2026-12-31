import type { Translate } from '@/hooks/use-translations';

/**
 * El paquete de passkeys genera sus avisos en inglés dentro del navegador.
 * Los que vienen del servidor ya llegan traducidos y se muestran tal cual.
 */
const clientErrors: [prefix: string, key: string][] = [
    ['Passkeys are not supported', 'passkeys.errors.unsupported'],
    ['The passkey operation was cancelled', 'passkeys.errors.cancelled'],
    ['This device is already registered', 'passkeys.errors.exists'],
    ["Passkeys can't be used on", 'passkeys.errors.domain'],
    ['An unknown error occurred', 'passkeys.errors.unknown'],
    ['Request failed with status', 'passkeys.errors.unknown'],
];

export function translatePasskeyError(message: string, t: Translate): string {
    const match = clientErrors.find(([prefix]) => message.startsWith(prefix));

    return match ? t(match[1]) : message;
}
