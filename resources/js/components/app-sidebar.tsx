import { Link, usePage } from '@inertiajs/react';
import {
    CalendarDays,
    ExternalLink,
    LayoutGrid,
    Luggage,
    NotebookTabs,
} from 'lucide-react';
import AppLogo from '@/components/app-logo';
import { NavFooter } from '@/components/nav-footer';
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
import { dashboard, home } from '@/routes';
import { planning } from '@/routes/admin';
import { index as adminBookings } from '@/routes/admin/bookings';
import { index as myBookings } from '@/routes/bookings';
import type { NavItem } from '@/types';

const adminNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Bookings',
        href: adminBookings(),
        icon: NotebookTabs,
    },
    {
        title: 'Planning',
        href: planning(),
        icon: CalendarDays,
    },
];

const guestNavItems: NavItem[] = [
    {
        title: 'My bookings',
        href: myBookings(),
        icon: Luggage,
    },
];

const footerNavItems: NavItem[] = [
    {
        title: 'Public website',
        href: home(),
        icon: ExternalLink,
    },
];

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
                <NavMain
                    items={auth.user.is_admin ? adminNavItems : guestNavItems}
                />
            </SidebarContent>

            <SidebarFooter>
                <NavFooter items={footerNavItems} className="mt-auto" />
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
