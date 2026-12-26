<script setup>
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import SaasHeader from '@/Components/Saas/SaasHeader.vue';
import SaasFooter from '@/Components/Saas/SaasFooter.vue';

const page = usePage();
const saas = computed(() => page.props.saas ?? null);
const pageTitle = computed(() => page.props.pageTitle ?? 'Home');
const showBreadcrumb = computed(() => {
    const url = (page.url ?? '/').split('?')[0];
    return !['/', '', '/login', '/signup'].includes(url);
});
</script>

<template>
    <div v-if="saas" class="crv-saas-spa">
        <Head :title="`${pageTitle} | ${saas.appName}`" />

        <!-- Persistent Header (never unmounts when switching SaaS pages) -->
        <SaasHeader :saas="saas" />

        <!-- Breadcrumb (only on subpages: Features, Pricing, Contact, FooterPage) -->
        <section v-if="showBreadcrumb" class="breadcrumb-section">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center">
                        <h2 class="text-uppercase mb-4">{{ pageTitle }}</h2>
                        <ul class="breadcrumb mb-0 justify-content-center">
                            <li class="breadcrumb-item">
                                <Link href="/">{{ saas.menu.home }}</Link>
                            </li>
                            <li class="breadcrumb-item active">{{ pageTitle }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Dynamic Page Content -->
        <main>
            <slot />
        </main>

        <!-- Persistent CTA & Footer (never unmounts when switching SaaS pages) -->
        <SaasFooter :saas="saas" />
    </div>
</template>
