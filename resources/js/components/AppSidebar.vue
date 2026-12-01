<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    BadgeCheck,
    Bell,
    BookOpen,
    Calendar,
    ChartColumn,
    Cloud,
    House,
    Info,
    Layers,
    School,
    TriangleAlert,
    UserCog,
    Users,
    Wrench,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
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
import type { NavItem } from '@/types';

const page = usePage<{ can: { manageUsers: boolean; teacher: boolean } }>();

const mainNavItems = computed<NavItem[]>(() => {
    if (page.props.can.teacher) {
        return [
            { title: 'System overview', href: dashboard(), icon: House },
            { title: 'Classroom contribution', href: '/classroom-contribution', icon: BookOpen },
            { title: 'Notifications & Activity History', href: '/activity', icon: Bell },
        ];
    }

    const items: NavItem[] = [
        { title: 'Overview', href: dashboard(), icon: House },
        { title: 'FLP Events', href: '/events', icon: Calendar },
        { title: 'Master Data', href: '/master-data', icon: BookOpen },
        { title: 'Learner Reach', href: '/learner-reach', icon: Users },
        { title: 'Issues & Risks', href: '/issues', icon: TriangleAlert },
        { title: 'Section Details', href: '/sections', icon: Users },
        { title: 'Modality Monitoring', href: '/modalities', icon: Layers },
        { title: 'School Status', href: '/schools', icon: School },
        { title: 'Validation / Home Visitation', href: '/validations', icon: BadgeCheck },
        { title: '4H Hazard Mapping', href: '/hazards', icon: Cloud },
        { title: 'Action / Technical Assistance', href: '/actions', icon: Wrench },
        { title: 'Reports & Export', href: '/reports', icon: ChartColumn },
        { title: 'Notifications & Activity History', href: '/activity', icon: Bell },
    ];

    if (page.props.can.manageUsers) {
        items.push({ title: 'Users', href: '/users', icon: UserCog });
    }

    items.push({ title: 'About', href: '/about', icon: Info });

    return items;
});
</script>

<template>
    <Sidebar collapsible="icon" variant="sidebar">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <p class="px-3 pb-2 text-xs font-semibold text-white/70 group-data-[collapsible=icon]:hidden">
                DepEd · SDO Taguig City and Pateros
            </p>
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
