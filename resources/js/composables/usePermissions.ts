import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import type { PageProps } from '@/types';

export function usePermissions() {
    const page = usePage<PageProps>();

    const user = computed(() => page.props.auth.user);
    const roles = computed(() => user.value?.roles || []);
    const permissions = computed(() => user.value?.permissions || []);

    const can = (permission: string): boolean => {
        return permissions.value.includes(permission);
    };

    const hasRole = (role: string): boolean => {
        return roles.value.includes(role);
    };

    const hasAnyRole = (roles: string[]): boolean => {
        return roles.some(role => hasRole(role));
    };

    const hasAllRoles = (roles: string[]): boolean => {
        return roles.every(role => hasRole(role));
    };

    return {
        can,
        hasRole,
        hasAnyRole,
        hasAllRoles,
        user,
        roles,
        permissions
    };
}