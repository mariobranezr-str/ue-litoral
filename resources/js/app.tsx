import { createInertiaApp } from '@inertiajs/react';
import { AppLayout, AuthLayout, SettingsLayout, Toaster } from '@/layouts/lazy';

const appName = import.meta.env.VITE_APP_NAME || 'U.E. Litoral';

void createInertiaApp({
    title: (title) => (title ? `${title} · ${appName}` : appName),
    layout: (name) => {
        switch (true) {
            case name === 'welcome' || name === 'error':
                return null;
            case name.startsWith('auth/'):
                return AuthLayout;
            case name.startsWith('settings/'):
                return [AppLayout, SettingsLayout];
            default:
                return AppLayout;
        }
    },
    strictMode: true,
    withApp(app) {
        return (
            <>
                {app}
                <Toaster />
            </>
        );
    },
    progress: {
        color: '#1BC5C9',
    },
});
