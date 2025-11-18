export default {
    methods: {
        $can(permission) {
            return this.$page.props.auth.user?.permissions?.includes(permission);
        },
        
        $hasRole(role) {
            return this.$page.props.auth.user?.roles?.includes(role);
        },
        
        $hasAnyRole(roles) {
            return roles.some(role => this.$hasRole(role));
        }
    }
}