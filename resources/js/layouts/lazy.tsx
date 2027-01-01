import { router } from '@inertiajs/react';
import type { ComponentProps, ComponentType } from 'react';
import { lazy, Suspense } from 'react';

/**
 * Descarga el diseño solo en las páginas que lo usan: la portada no carga los paneles.
 * Devuelve una función, que es lo que Inertia reconoce como diseño.
 */
// eslint-disable-next-line @typescript-eslint/no-explicit-any -- el diseño define sus propiedades.
function lazyLayout<T extends ComponentType<any>>(
    load: () => Promise<{ default: T }>,
) {
    const Layout = lazy(load);

    return function LazyLayout(props: ComponentProps<T>) {
        return (
            <Suspense fallback={null}>
                <Layout {...props} />
            </Suspense>
        );
    };
}

export const AppLayout = lazyLayout(() => import('@/layouts/app-layout'));
export const AuthLayout = lazyLayout(() => import('@/layouts/auth-layout'));
export const SettingsLayout = lazyLayout(
    () => import('@/layouts/settings/layout'),
);

/** Los avisos responden a una acción: se descargan al empezar la primera o al quedar libre la red. */
export const Toaster = lazyLayout(async () => {
    await new Promise<void>((resolve) => {
        setTimeout(resolve, 2000);
        router.on('start', () => resolve());
    });

    return import('@/components/ui/sonner');
});
