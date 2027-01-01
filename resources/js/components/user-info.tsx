import { useInitials } from '@/hooks/use-initials';
import { cn } from '@/lib/utils';
import type { Role, User } from '@/types';

export function UserInfo({
    user,
    role,
    detail,
}: {
    user: User;
    role?: Role | null;
    detail?: string;
}) {
    const getInitials = useInitials();

    return (
        <>
            <span
                aria-hidden
                className={cn(
                    'flex size-10 shrink-0 items-center justify-center rounded-full text-sm font-bold',
                    role === 'teacher'
                        ? 'bg-primary text-white'
                        : 'bg-turquoise text-navy',
                )}
            >
                {getInitials(user.name)}
            </span>
            <div className="grid min-w-0 flex-1 text-left leading-tight group-data-[collapsible=icon]:hidden">
                <span className="truncate text-sm font-semibold text-white">
                    {user.name}
                </span>
                {detail && (
                    <span className="truncate text-xs text-[#9FB3C8]">
                        {detail}
                    </span>
                )}
            </div>
        </>
    );
}
