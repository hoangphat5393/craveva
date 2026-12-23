<script setup>
import { computed, ref } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';

defineProps({
    title: {
        type: String,
        default: 'Craveva',
    },
});

const page = usePage();
const user = computed(() => page.props.auth?.user ?? null);
const company = computed(() => page.props.company ?? null);
const flash = computed(() => page.props.flash ?? {});
const vueModules = computed(() => page.props.vueModules ?? {});
const userModules = computed(() => page.props.userModules ?? []);
const currentUrl = computed(() => page.url ?? '');
const mobileMenuOpen = ref(false);

function hasModule(moduleSlug) {
    if (!moduleSlug) return true;
    if (!userModules.value || userModules.value.length === 0) return true;
    return userModules.value.includes(moduleSlug);
}

const navGroups = computed(() => {
    const groups = [
        {
            heading: 'Overview',
            items: [
                { label: 'Dashboard', href: '/account/dashboard', spa: false, match: '/account/dashboard', module: null },
            ],
        },
        {
            heading: 'CRM & Sales',
            items: [
                { label: 'Deals', href: '/account/deals', spa: Boolean(vueModules.value.deals), match: '/account/deals', module: 'leads' },
                { label: 'Clients', href: '/account/clients', spa: Boolean(vueModules.value.client), match: '/account/clients', module: 'clients' },
                { label: 'Estimates', href: '/account/estimates', spa: Boolean(vueModules.value.estimates), match: '/account/estimates', module: 'estimates' },
                { label: 'Sales Orders', href: '/account/orders', spa: Boolean(vueModules.value.orders), match: '/account/orders', module: 'orders' },
                { label: 'Invoices', href: '/account/invoices', spa: Boolean(vueModules.value.invoices), match: '/account/invoices', module: 'invoices' },
                { label: 'Products', href: '/account/products', spa: Boolean(vueModules.value.product), match: '/account/products', module: 'products' },
                { label: 'Pricing Tiers', href: '/account/pricing/tiers', spa: Boolean(vueModules.value.pricing), match: '/account/pricing', module: 'pricing' },
            ],
        },
        {
            heading: 'Supply Chain',
            items: [
                { label: 'Purchase Orders', href: '/account/purchase-order', spa: Boolean(vueModules.value.purchase), match: '/account/purchase-order', module: 'purchase' },
                { label: 'Warehouses', href: '/account/warehouse', spa: Boolean(vueModules.value.warehouse), match: '/account/warehouse', module: 'warehouse' },
                { label: 'Production Orders', href: '/account/production/orders', spa: Boolean(vueModules.value.production), match: '/account/production', module: 'production' },
            ],
        },
        {
            heading: 'Work & Tools',
            items: [
                { label: 'Projects', href: '/account/projects', spa: Boolean(vueModules.value.projects), match: '/account/projects', module: 'projects' },
                { label: 'Tasks', href: '/account/tasks', spa: Boolean(vueModules.value.tasks), match: '/account/tasks', module: 'tasks' },
                { label: 'Project Roadmap', href: '/account/projectroadmap', spa: Boolean(vueModules.value.projectroadmap), match: '/account/projectroadmap', module: 'projectroadmap' },
                { label: 'QR Code', href: '/account/qrcode', spa: Boolean(vueModules.value.qrcode), match: '/account/qrcode', module: 'qrcode' },
            ],
        },
    ];

    return groups
        .map((group) => ({
            ...group,
            items: group.items.filter((item) => hasModule(item.module)),
        }))
        .filter((group) => group.items.length > 0);
});
</script>

<template>
    <Head :title="title" />
    <div class="crv-app">
        <div
            v-if="mobileMenuOpen"
            class="crv-backdrop"
            @click="mobileMenuOpen = false"
        />

        <aside class="crv-sidebar" :class="{ 'is-open': mobileMenuOpen }">
            <div class="crv-sidebar-header">
                <a href="/account/dashboard" class="crv-brand">
                    <img
                        v-if="company?.logo_url"
                        :src="company.logo_url"
                        :alt="company.name"
                        class="crv-brand-logo"
                    />
                    <span class="crv-brand-text">{{ company?.name ?? 'Craveva ERP' }}</span>
                </a>
                <div v-if="user" class="crv-user-pill">
                    <span class="crv-dot" />
                    <span class="crv-user-name">{{ user.name }}</span>
                </div>
            </div>

            <nav class="crv-nav">
                <div v-for="group in navGroups" :key="group.heading" class="crv-nav-group">
                    <div class="crv-nav-heading">{{ group.heading }}</div>
                    <template v-for="item in group.items" :key="item.href">
                        <Link
                            v-if="item.spa"
                            :href="item.href"
                            class="crv-nav-link"
                            :class="{ 'is-active': currentUrl.startsWith(item.match) }"
                            @click="mobileMenuOpen = false"
                        >
                            <span>{{ item.label }}</span>
                            <span class="crv-vue-tag">Vue</span>
                        </Link>
                        <a
                            v-else
                            :href="item.href"
                            class="crv-nav-link"
                            :class="{ 'is-active': currentUrl.startsWith(item.match) }"
                        >
                            <span>{{ item.label }}</span>
                        </a>
                    </template>
                </div>
            </nav>
        </aside>

        <div class="crv-body">
            <header class="crv-topbar">
                <div class="crv-topbar-left">
                    <button
                        type="button"
                        class="crv-menu-toggle"
                        aria-label="Toggle sidebar"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                    >
                        ☰
                    </button>
                    <span class="crv-page-title">{{ title }}</span>
                </div>
                <div class="crv-topbar-right">
                    <slot name="actions" />
                    <a href="/account/dashboard" class="crv-btn-ghost">Classic Dashboard</a>
                </div>
            </header>

            <main class="crv-main">
                <div v-if="flash.success" class="crv-alert crv-alert-success">
                    {{ flash.success }}
                </div>
                <div v-if="flash.error" class="crv-alert crv-alert-error">
                    {{ flash.error }}
                </div>
                <slot />
            </main>
        </div>
    </div>
</template>

<style scoped>
.crv-app {
    display: flex;
    min-height: 100vh;
    background: #f2f4f7;
    color: #0f172a;
    font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
}
.crv-backdrop {
    display: none;
}
.crv-sidebar {
    width: 248px;
    flex-shrink: 0;
    background: #171e29;
    color: #e2e8f0;
    display: flex;
    flex-direction: column;
    overflow-y: auto;
}
.crv-sidebar-header {
    padding: 16px 18px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}
.crv-brand {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 700;
    font-size: 15px;
    color: #ffffff;
    text-decoration: none;
    margin-bottom: 8px;
}
.crv-brand-logo {
    width: 28px;
    height: 28px;
    object-fit: contain;
    border-radius: 4px;
    background: rgba(255, 255, 255, 0.08);
    padding: 2px;
}
.crv-brand-text {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.crv-user-pill {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    color: #cbd5e1;
}
.crv-user-name {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.crv-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #22c55e;
    flex-shrink: 0;
}
.crv-nav {
    padding: 10px 10px 20px;
    display: flex;
    flex-direction: column;
    gap: 14px;
}
.crv-nav-group {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.crv-nav-heading {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: #64748b;
    padding: 4px 12px 4px;
}
.crv-nav-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 8px 12px;
    border-radius: 6px;
    color: #cbd5e1;
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    transition: background 0.15s ease, color 0.15s ease;
}
.crv-nav-link:hover {
    background: rgba(255, 255, 255, 0.07);
    color: #ffffff;
}
.crv-nav-link.is-active {
    background: #7f1d1d;
    color: #ffffff;
}
.crv-vue-tag {
    font-size: 10px;
    padding: 1px 6px;
    border-radius: 999px;
    background: rgba(34, 197, 94, 0.2);
    color: #86efac;
    font-weight: 600;
}
.crv-body {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
}
.crv-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 24px;
    background: #ffffff;
    border-bottom: 1px solid #e2e8f0;
    gap: 16px;
    flex-wrap: wrap;
}
.crv-topbar-left,
.crv-topbar-right {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.crv-menu-toggle {
    display: none;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    border-radius: 6px;
    padding: 4px 10px;
    font-size: 16px;
    cursor: pointer;
    color: #334155;
}
.crv-page-title {
    font-weight: 700;
    font-size: 17px;
    color: #1e293b;
}
.crv-btn-ghost {
    padding: 6px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    color: #334155;
    text-decoration: none;
    font-size: 13px;
}
.crv-btn-ghost:hover {
    background: #f1f5f9;
}
.crv-main {
    padding: 20px 24px;
}
.crv-alert {
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 16px;
    font-size: 14px;
}
.crv-alert-success {
    background: #ecfdf5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}
.crv-alert-error {
    background: #fef2f2;
    color: #991b1b;
    border: 1px solid #fecaca;
}
@media (max-width: 900px) {
    .crv-menu-toggle {
        display: inline-flex;
    }
    .crv-backdrop {
        display: block;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.45);
        z-index: 40;
    }
    .crv-sidebar {
        position: fixed;
        top: 0;
        bottom: 0;
        left: 0;
        z-index: 50;
        transform: translateX(-100%);
        transition: transform 0.2s ease;
    }
    .crv-sidebar.is-open {
        transform: translateX(0);
    }
}
</style>
