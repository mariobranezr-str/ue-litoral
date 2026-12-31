import type { ComponentProps } from 'react';
import InputError from '@/components/input-error';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type Props = ComponentProps<typeof Input> & {
    name: string;
    label: string;
    help?: string;
    error?: string;
};

/** Campo de texto con etiqueta, ayuda y error enlazados para el lector de pantalla. */
export default function FormField({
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
            <Input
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
