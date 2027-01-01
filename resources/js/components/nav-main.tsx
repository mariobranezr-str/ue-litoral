import { Link } from '@inertiajs/react';
import {
    SidebarGroup,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { useCurrentUrl } from '@/hooks/use-current-url';
import type { NavItem, Role } from '@/types';
import { useTranslations } from '@/hooks/use-translations';
import { cn } from '@/lib/utils';

const administration =
    'data-[active=true]:bg-white data-[active=true]:text-foreground';

/** En el diseño cada panel marca la sección abierta con su propio color. */
const activeStyles: Record<Role, string> = {
    superadmin: administration,
    administrator: administration,
    teacher: 'data-[active=true]:bg-turquoise data-[active=true]:text-navy',
    student:
        'data-[active=true]:bg-sidebar-primary data-[active=true]:text-sidebar-primary-foreground',
};

export function NavMain({ role, items }: { role: Role; items: NavItem[] }) {
    const { t } = useTranslations();

    const { isCurrentUrl, isCurrentOrParentUrl } = useCurrentUrl();

    return (
        <SidebarGroup
            className="px-2 py-0"
            role="navigation"
            aria-label={t('nav.main')}
        >
            <SidebarMenu>
                {items.map((item) => (
                    <SidebarMenuItem key={item.title}>
                        <SidebarMenuButton
                            asChild
                            className={cn(
                                'data-[active=true]:font-semibold',
                                activeStyles[role],
                            )}
                            isActive={
                                item.hasSubpages
                                    ? isCurrentOrParentUrl(item.href)
                                    : isCurrentUrl(item.href)
                            }
                            tooltip={t(item.title)}
                        >
                            <Link href={item.href} prefetch>
                                {item.icon && <item.icon />}
                                <span>{t(item.title)}</span>
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                ))}
            </SidebarMenu>
        </SidebarGroup>
    );
}
