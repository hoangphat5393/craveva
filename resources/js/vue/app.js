import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { createPinia } from 'pinia';
import SaasLayout from '@/Layouts/SaasLayout.vue';
import PersistentAppShell from '@/Layouts/PersistentAppShell.vue';

createInertiaApp({
    title: (title) => (title ? `${title} - Craveva` : 'Craveva'),
    progress: {
        color: '#7f1d1d',
        showSpinner: false,
    },
    resolve: (name) => {
        const pages = import.meta.glob('./Pages/**/*.vue', { eager: true });
        const page = pages[`./Pages/${name}.vue`];
        if (!page) {
            throw new Error(`Inertia page not found: ./Pages/${name}.vue`);
        }

        if (!page.default.layout) {
            if (name.startsWith('Saas/')) {
                page.default.layout = SaasLayout;
            } else if (name.startsWith('Company/') || name.startsWith('SuperAdmin/')) {
                page.default.layout = PersistentAppShell;
            }
        }

        return page;
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(createPinia())
            .mount(el);
    },
});
