import { Link } from '@inertiajs/react';
import type { ComponentProps } from 'react';
import { cn } from '@/lib/utils';

type Props = ComponentProps<typeof Link>;

export default function TextLink({
    className = '',
    children,
    ...props
}: Props) {
    return (
        <Link
            className={cn(
                'rounded-md font-semibold text-primary transition-colors outline-none hover:text-primary-hover focus-visible:ring-[3px] focus-visible:ring-ring',
                className,
            )}
            {...props}
        >
            {children}
        </Link>
    );
}
