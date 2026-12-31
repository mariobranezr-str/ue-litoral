import { Link, usePage } from '@inertiajs/react';
import {
    BookOpen,
    CalendarRange,
    ClipboardList,
    LayoutGrid,
    School,
    Users,
} from 'lucide-react';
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
import { index as coursesIndex } from '@/routes/admin/courses';
import { index as enrollmentsIndex } from '@/routes/admin/enrollments';
import { edit as schoolYear } from '@/routes/admin/school-year';
import { index as subjectsIndex } from '@/routes/admin/subjects';
import { index as usersIndex } from '@/routes/admin/users';
import { dashboard as studentDashboard } from '@/routes/student';
import { dashboard as teacherDashboard } from '@/routes/teacher';
import type { NavItem, Role } from '@/types';

const home = (href: NavItem['href']): NavItem => ({
    title: 'nav.dashboard',
    href,
    icon: LayoutGrid,
});

const administration: NavItem[] = [
    home(adminDashboard()),
    {
        title: 'nav.users',
        href: usersIndex(),
        icon: Users,
        hasSubpages: true,
    },
    {
        title: 'nav.enrollments',
        href: enrollmentsIndex(),
        icon: ClipboardList,
    },
    {
        title: 'nav.courses',
        href: coursesIndex(),
        icon: School,
        hasSubpages: true,
    },
    { title: 'nav.subjects', href: subjectsIndex(), icon: BookOpen },
    { title: 'nav.school_year', href: schoolYear(), icon: CalendarRange },
];

/**
 * Menú de cada rol. Solo lleva secciones que ya funcionan: cada fase agrega las suyas.
 * Es comodidad, no seguridad: el permiso lo aplica el servidor en routes/web.php.
 */
const navItems: Record<Role, NavItem[]> = {
    superadmin: administration,
    administrator: administration,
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
