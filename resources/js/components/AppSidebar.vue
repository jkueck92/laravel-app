<script setup lang="ts">
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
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
import { type NavItem } from '@/types';
import { Link } from '@inertiajs/vue3';
import { LayoutGrid } from 'lucide-vue-next';
import AppLogo from './AppLogo.vue';
import { usePermissions } from '@/composables/usePermissions';

const { can, hasRole, hasAnyRole, user, roles, permissions } = usePermissions();

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
        permission: 'dashboard.manage'
    },
    {
        title: 'Wechsel erfassen',
        href: '/changes/create',
        icon: LayoutGrid,
        permission: 'changes.manage'
    },
    {
        title: 'Wechsel',
        href: '/changes',
        icon: LayoutGrid,
        permission: 'changes.manage'
    },
    {
        title: 'Fahrzeuge',
        href: '/vehicles',
        icon: LayoutGrid,
        permission: 'vehicles.manage'
    },
    {
        title: 'Atemschutzgeräte',
        href: '/breathing-apparatuses',
        icon: LayoutGrid,
        permission: 'breathing-apparatuses.manage'
    },
    {
        title: 'Benutzer',
        href: '/users',
        icon: LayoutGrid,
        permission: 'users.manage'
    },
];

const footerNavItems: NavItem[] = [
    /*{
        title: 'Github Repo',
        href: 'https://github.com/laravel/vue-starter-kit',
        icon: Folder,
    },
    {
        title: 'Documentation',
        href: 'https://laravel.com/docs/starter-kits#vue',
        icon: BookOpen,
    },*/
];

const filteredMainNavItems = mainNavItems.filter(item => {
    // reloadRolesAndPermissions();
    // Wenn keine Permission definiert ist, immer anzeigen
    if (!item.permission) return true;
    
    // Prüfen ob der User die Berechtigung hat
    return can(item.permission);
});

</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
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
            <NavMain :items="filteredMainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
