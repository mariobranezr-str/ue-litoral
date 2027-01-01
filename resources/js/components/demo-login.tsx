import { Form } from '@inertiajs/react';
import { BookOpen, Crown, GraduationCap, Landmark } from 'lucide-react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { useTranslations } from '@/hooks/use-translations';
import { demoLogin } from '@/routes';
import type { Role } from '@/types';

const roles: [Role, typeof Crown][] = [
    ['superadmin', Crown],
    ['administrator', Landmark],
    ['teacher', BookOpen],
    ['student', GraduationCap],
];

/** Acceso rápido del modo demo: el servidor abre la cuenta de ejemplo de cada rol. */
export default function DemoLogin() {
    const { t } = useTranslations();

    return (
        <section className="flex flex-col gap-3 rounded-lg bg-warning p-4 text-warning-foreground">
            <div className="flex flex-col gap-1">
                <h2 className="text-lg leading-tight font-bold">
                    {t('demo.title')}
                </h2>
                <p className="text-[13px] leading-relaxed">{t('demo.text')}</p>
            </div>
            <div className="grid grid-cols-2 gap-2">
                {roles.map(([role, Icon]) => (
                    <Form key={role} {...demoLogin.form(role)}>
                        {({ processing, errors }) => (
                            <>
                                <Button
                                    variant="outline"
                                    className="w-full justify-start px-3 text-foreground"
                                    disabled={processing}
                                    data-test={`demo-${role}`}
                                >
                                    <Icon aria-hidden="true" />
                                    {t(`demo.roles.${role}`)}
                                </Button>
                                <InputError message={errors.demo} />
                            </>
                        )}
                    </Form>
                ))}
            </div>
        </section>
    );
}
