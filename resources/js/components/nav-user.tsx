import { Link, router, usePage } from '@inertiajs/react';
import { LogOut, UserCog } from 'lucide-react';
import {
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { UserInfo } from '@/components/user-info';
import { useCurrentUrl } from '@/hooks/use-current-url';
import { useTranslations } from '@/hooks/use-translations';
import { logout } from '@/routes';
import { edit } from '@/routes/profile';
import { edit as security } from '@/routes/security';

/** Quién ingresó, su cuenta y la salida, siempre a la vista como en el diseño. */
export function NavUser() {
    const { t } = useTranslations();
    const { auth } = usePage().props;
    const { isCurrentUrl } = useCurrentUrl();

    if (!auth.user) {
        return null;
    }

    return (
        <div className="flex flex-col gap-2 border-t border-[#22406A] pt-3">
            <div className="flex items-center gap-2.5 px-2 group-data-[collapsible=icon]:px-0.5">
                <UserInfo
                    user={auth.user}
                    role={auth.role}
                    detail={auth.role ? t(`roles.${auth.role}`) : undefined}
                />
            </div>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton
                        asChild
                        isActive={
                            isCurrentUrl(edit()) || isCurrentUrl(security())
                        }
                        tooltip={t('nav.settings')}
                    >
                        <Link href={edit()} prefetch>
                            <UserCog />
                            <span>{t('nav.settings')}</span>
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
                <SidebarMenuItem>
                    <SidebarMenuButton asChild tooltip={t('nav.logout')}>
                        <Link
                            href={logout()}
                            as="button"
                            onClick={() => router.flushAll()}
                            data-test="logout-button"
                        >
                            <LogOut />
                            <span>{t('nav.logout')}</span>
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </div>
    );
}
