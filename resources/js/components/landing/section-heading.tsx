import { cn } from '@/lib/utils';

type Props = {
    label: string;
    title: string;
    text?: string;
    onDark?: boolean;
};

export default function SectionHeading({
    label,
    title,
    text,
    onDark = false,
}: Props) {
    return (
        <div className="flex max-w-[720px] flex-col gap-3">
            <span
                className={cn(
                    'text-[13px] font-semibold tracking-[0.08em] uppercase',
                    onDark ? 'text-turquoise-light' : 'text-turquoise-text',
                )}
            >
                {label}
            </span>
            <h2 className="text-[clamp(30px,8vw,44px)] leading-[1.1] font-bold">
                {title}
            </h2>
            {text && (
                <p
                    className={cn(
                        'text-[17px] leading-[1.7]',
                        onDark ? 'text-[#C3D0DD]' : 'text-muted-foreground',
                    )}
                >
                    {text}
                </p>
            )}
        </div>
    );
}
