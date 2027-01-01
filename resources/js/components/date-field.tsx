import { CalendarDays } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import InputError from '@/components/input-error';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useTranslations } from '@/hooks/use-translations';
import { maskDate, toDisplayDate, toIsoDate } from '@/lib/dates';

/**
 * Fecha en dd/mm/aaaa. El campo nativo usa el formato del idioma del navegador, que puede ser
 * mm/dd/aaaa: aquí solo presta su calendario. Al servidor siempre llega aaaa-mm-dd.
 */
export default function DateField({
    name,
    label,
    defaultValue,
    required,
    error,
}: {
    name: string;
    label: string;
    /** aaaa-mm-dd */
    defaultValue?: string | null;
    required?: boolean;
    error?: string;
}) {
    const { t } = useTranslations();
    const [text, setText] = useState(toDisplayDate(defaultValue ?? ''));
    const input = useRef<HTMLInputElement>(null);
    const picker = useRef<HTMLInputElement>(null);
    const iso = toIsoDate(text);
    const invalid = text !== '' && iso === null;
    const message = invalid ? t('common.date_invalid') : '';

    useEffect(() => {
        input.current?.setCustomValidity(message);
    }, [message]);

    return (
        <div className="grid content-start gap-2">
            <Label htmlFor={name}>{label}</Label>
            <div className="relative">
                <Input
                    ref={input}
                    id={name}
                    value={text}
                    onChange={(event) =>
                        setText(maskDate(event.target.value, text))
                    }
                    inputMode="numeric"
                    autoComplete="off"
                    placeholder={t('common.date_placeholder')}
                    required={required}
                    aria-invalid={error ? true : undefined}
                    aria-describedby={error ? `${name}-error` : undefined}
                    className="pr-12"
                />
                <input type="hidden" name={name} value={iso ?? ''} />
                <input
                    ref={picker}
                    type="date"
                    value={iso ?? ''}
                    onChange={(event) =>
                        setText(toDisplayDate(event.target.value))
                    }
                    tabIndex={-1}
                    aria-hidden
                    className="pointer-events-none absolute right-0 bottom-0 size-px opacity-0"
                />
                <button
                    type="button"
                    onClick={() => picker.current?.showPicker()}
                    aria-label={t('common.date_picker', { label })}
                    className="absolute inset-y-0 right-0 flex w-12 items-center justify-center rounded-md text-muted-foreground outline-none hover:text-foreground focus-visible:ring-[3px] focus-visible:ring-ring"
                >
                    <CalendarDays className="size-[18px]" aria-hidden="true" />
                </button>
            </div>
            <InputError id={`${name}-error`} message={error} />
        </div>
    );
}
