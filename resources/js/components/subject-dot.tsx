import { cn } from '@/lib/utils';
import type { SubjectColor } from '@/types';

export const subjectColors: Record<SubjectColor, string> = {
    blue: 'bg-primary',
    turquoise: 'bg-turquoise',
    teal: 'bg-turquoise-text',
    graphite: 'bg-foreground',
    navy: 'bg-navy',
    brown: 'bg-warning-foreground',
};

/** Franja superior de las tarjetas de curso. */
export const subjectBorders: Record<SubjectColor, string> = {
    blue: 'border-t-primary',
    turquoise: 'border-t-turquoise',
    teal: 'border-t-turquoise-text',
    graphite: 'border-t-foreground',
    navy: 'border-t-navy',
    brown: 'border-t-warning-foreground',
};

/** Color de la materia. Es un refuerzo: el nombre siempre va escrito al lado. */
export default function SubjectDot({
    color,
    className,
}: {
    color: SubjectColor;
    className?: string;
}) {
    return (
        <span
            aria-hidden
            className={cn(
                'inline-block size-3 shrink-0 rounded-full',
                subjectColors[color],
                className,
            )}
        />
    );
}
