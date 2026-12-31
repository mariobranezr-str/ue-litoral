import type { ComponentProps } from 'react';
import InputError from '@/components/input-error';
import { Label } from '@/components/ui/label';
import { NativeSelect } from '@/components/ui/native-select';

type Props = ComponentProps<typeof NativeSelect> & {
    name: string;
    label: string;
    help?: string;
    error?: string;
};

/** Lista desplegable con etiqueta, ayuda y error enlazados para el lector de pantalla. */
export default function SelectField({
    name,
    label,
    help,
    error,
    ...props
}: Props) {
    const describedBy = [help && `${name}-help`, error && `${name}-error`]
        .filter(Boolean)
        .join(' ');

    return (
        <div className="grid content-start gap-2">
            <Label htmlFor={name}>{label}</Label>
            <NativeSelect
                id={name}
                name={name}
                aria-invalid={error ? true : undefined}
                aria-describedby={describedBy || undefined}
                {...props}
            />
            {help && (
                <p
                    id={`${name}-help`}
                    className="text-[13px] text-muted-foreground"
                >
                    {help}
                </p>
            )}
            <InputError id={`${name}-error`} message={error} />
        </div>
    );
}
