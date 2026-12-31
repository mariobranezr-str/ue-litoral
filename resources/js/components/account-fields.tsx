import { useState } from 'react';
import FormField from '@/components/form-field';
import { useTranslations } from '@/hooks/use-translations';
import type { Account, Role } from '@/types';

/** «Ana Quispe Mamani» → ana.quispe. Es solo una propuesta que se puede corregir. */
function suggestUsername(name: string): string {
    const words = name
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase()
        .replace(/[^a-z0-9\s]/g, '')
        .split(/\s+/)
        .filter(Boolean);
    // Con cuatro palabras o más se supone dos nombres y dos apellidos.
    const surname = words.length > 3 ? words.at(-2) : words[1];

    return [words[0], surname].filter(Boolean).join('.');
}

/** Datos de la cuenta y del perfil que corresponde a su rol. */
export default function AccountFields({
    role,
    account,
    errors,
}: {
    role: Role;
    account?: Account;
    errors: Record<string, string>;
}) {
    const { t } = useTranslations();
    const [username, setUsername] = useState(account?.username ?? '');
    const [suggesting, setSuggesting] = useState(account === undefined);

    return (
        <div className="grid gap-5 sm:grid-cols-2">
            <FormField
                name="name"
                label={t('users.name')}
                defaultValue={account?.name}
                onChange={(event) =>
                    suggesting &&
                    setUsername(suggestUsername(event.target.value))
                }
                required
                maxLength={255}
                autoComplete="off"
                error={errors.name}
            />
            <FormField
                name="username"
                label={t('users.username')}
                value={username}
                onChange={(event) => {
                    setSuggesting(false);
                    setUsername(event.target.value);
                }}
                required
                maxLength={50}
                autoComplete="off"
                autoCapitalize="none"
                spellCheck={false}
                help={account ? undefined : t('users.username_help')}
                error={errors.username}
            />

            {role === 'student' ? (
                <>
                    <FormField
                        name="birth_date"
                        type="date"
                        label={t('users.birth_date')}
                        defaultValue={account?.birth_date ?? ''}
                        error={errors.birth_date}
                    />
                    <FormField
                        name="guardian_name"
                        label={t('users.guardian_name')}
                        defaultValue={account?.guardian_name ?? ''}
                        maxLength={255}
                        autoComplete="off"
                        error={errors.guardian_name}
                    />
                    <FormField
                        name="guardian_phone"
                        type="tel"
                        label={t('users.guardian_phone')}
                        defaultValue={account?.guardian_phone ?? ''}
                        autoComplete="off"
                        error={errors.guardian_phone}
                    />
                </>
            ) : (
                <FormField
                    name="email"
                    type="email"
                    label={t('users.email')}
                    defaultValue={account?.email ?? ''}
                    autoComplete="off"
                    help={t('users.email_help')}
                    error={errors.email}
                />
            )}

            {role === 'teacher' && (
                <FormField
                    name="hired_on"
                    type="date"
                    label={t('users.hired_on')}
                    defaultValue={account?.hired_on ?? ''}
                    error={errors.hired_on}
                />
            )}
        </div>
    );
}
