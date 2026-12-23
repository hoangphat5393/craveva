import { defineStore } from 'pinia';
import { ref } from 'vue';

const SIDEBAR_STORAGE_KEY = 'craveva_vue_sidebar_collapsed';

export const useAppStore = defineStore('app', () => {
    const sidebarCollapsed = ref(
        typeof window !== 'undefined' && window.localStorage.getItem(SIDEBAR_STORAGE_KEY) === '1'
    );
    const mobileMenuOpen = ref(false);

    function toggleSidebar() {
        sidebarCollapsed.value = !sidebarCollapsed.value;
        if (typeof window !== 'undefined') {
            window.localStorage.setItem(SIDEBAR_STORAGE_KEY, sidebarCollapsed.value ? '1' : '0');
        }
    }

    function toggleMobileMenu() {
        mobileMenuOpen.value = !mobileMenuOpen.value;
    }

    function closeMobileMenu() {
        mobileMenuOpen.value = false;
    }

    return {
        sidebarCollapsed,
        mobileMenuOpen,
        toggleSidebar,
        toggleMobileMenu,
        closeMobileMenu,
    };
});
