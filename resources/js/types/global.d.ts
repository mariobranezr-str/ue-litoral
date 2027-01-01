import type { Translations } from '@/hooks/use-translations';
import type { Auth } from '@/types/auth';

declare module 'react' {
    interface InputHTMLAttributes<T> {
        passwordrules?: string;
    }
}

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: {
            name: string;
            auth: Auth;
            /** APP_DEMO: sin doble factor ni passkeys, y con acceso rápido por rol. */
            demo: boolean;
            sidebarOpen: boolean;
            translations: Translations;
            [key: string]: unknown;
        };
    }
}
