<script setup>
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';

defineProps({
    title: {
        type: String,
        default: 'Craveva',
    },
});

const page = usePage();
const user = computed(() => page.props.auth?.user ?? null);
const flash = computed(() => page.props.flash ?? {});
const vueModules = computed(() => page.props.vueModules ?? {});
const currentUrl = computed(() => page.url ?? '');

const navItems = computed(() => [
    { label: 'Dashboard', href: '/account/dashboard', spa: false, match: '/account/dashboard' },
    { label: 'Project Roadmap', href: '/account/projectroadmap', spa: Boolean(vueModules.value.projectroadmap), match: '/account/projectroadmap' },
    { label: 'QR Code', href: '/account/qrcode', spa: Boolean(vueModules.value.qrcode), match: '/account/qrcode' },
    { label: 'Clients', href: '/account/clients', spa: Boolean(vueModules.value.client), match: '/account/clients' },
    { label: 'Products', href: '/account/products', spa: Boolean(vueModules.value.product), match: '/account/products' },
    { label: 'Pricing Tiers', href: '/account/pricing/tiers', spa: Boolean(vueModules.value.pricing), match: '/account/pricing' },
    { label: 'Purchase Orders', href: '/account/purchase-order', spa: Boolean(vueModules.value.purchase), match: '/account/purchase-order' },
    { label: 'Production Orders', href: '/account/production/orders', spa: Boolean(vueModules.value.production), match: '/account/production' },
]);
</script>

<template>
    <Head :title="title" />
    <div class="crv-app">
        <aside class="crv-sidebar">
            <div class="crv-sidebar-header">
                <a href="/account/dashboard" class="crv-brand">Craveva ERP</a>
                <div v-if="user" class="crv-user-pill">
                    <span class="crv-dot" />
                    <span>{{ user.name }}</span>
                </div>
            </div>

            <nav class="crv-nav">
                <template v-for="item in navItems" :key="item.href">
                    <Link
                        v-if="item.spa"
                        :href="item.href"
                        class="crv-nav-link"
                        :class="{ 'is-active': currentUrl.startsWith(item.match) }"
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
            </nav>
        </aside>

        <div class="crv-body">
            <header class="crv-topbar">
                <div class="crv-topbar-left">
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
.crv-sidebar {
    width: 240px;
    flex-shrink: 0;
    background: #1d2129;
    color: #e2e8f0;
    display: flex;
    flex-direction: column;
}
.crv-sidebar-header {
    padding: 16px 18px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}
.crv-brand {
    display: block;
    font-weight: 700;
    font-size: 16px;
    color: #ffffff;
    text-decoration: none;
    margin-bottom: 6px;
}
.crv-user-pill {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    color: #cbd5e1;
}
.crv-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #22c55e;
}
.crv-nav {
    padding: 12px 10px;
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.crv-nav-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 9px 12px;
    border-radius: 6px;
    color: #cbd5e1;
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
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
}
.crv-topbar-left,
.crv-topbar-right {
    display: flex;
    align-items: center;
    gap: 12px;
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
</style>
