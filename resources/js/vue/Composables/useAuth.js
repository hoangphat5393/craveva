import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

export function useAuth() {
    const page = usePage();

    const user = computed(() => page.props.auth?.user ?? null);
    const company = computed(() => page.props.company ?? null);
    const userModules = computed(() => page.props.userModules ?? []);
    const vueModules = computed(() => page.props.vueModules ?? {});
    const flash = computed(() => page.props.flash ?? {});

    function hasModule(moduleSlug) {
        if (!moduleSlug) return true;
        if (!userModules.value || userModules.value.length === 0) return true;
        return userModules.value.includes(moduleSlug);
    }

    return {
        user,
        company,
        userModules,
        vueModules,
        flash,
        hasModule,
    };
}
