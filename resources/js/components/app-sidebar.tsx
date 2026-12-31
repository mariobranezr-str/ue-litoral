import { Link, usePage } from '@inertiajs/react';
import { LayoutGrid } from 'lucide-react';
import AppLogo from '@/components/app-logo';
import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import { dashboard as adminDashboard } from '@/routes/admin';
import { dashboard as studentDashboard } from '@/routes/student';
import { dashboard as teacherDashboard } from '@/routes/teacher';
import type { NavItem, Role } from '@/types';

const home = (href: NavItem['href']): NavItem => ({
    title: 'nav.dashboard',
    href,
    icon: LayoutGrid,
});

/**
 * Menú de cada rol. Solo lleva secciones que ya funcionan: cada fase agrega las suyas.
 * Es comodidad, no seguridad: el permiso lo aplica el servidor en routes/web.php.
 */
const navItems: Record<Role, NavItem[]> = {
    superadmin: [home(adminDashboard())],
    administrator: [home(adminDashboard())],
    teacher: [home(teacherDashboard())],
    student: [home(studentDashboard())],
};

export function AppSidebar() {
    const { auth } = usePage().props;

    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link href={dashboard()} prefetch>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain items={auth.role ? navItems[auth.role] : []} />
            </SidebarContent>

            <SidebarFooter>
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
