<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

defineProps({
    saas: {
        type: Object,
        required: true,
    },
});

const page = usePage();
const mobileNavOpen = ref(false);
const isSticky = ref(false);
const currentUrl = computed(() => page.url ?? '/');

function handleScroll() {
    isSticky.value = window.scrollY >= 50;
}

onMounted(() => {
    handleScroll();
    window.addEventListener('scroll', handleScroll, { passive: true });
});

onBeforeUnmount(() => {
    window.removeEventListener('scroll', handleScroll);
});

function isActive(path) {
    if (path === '/') {
        return currentUrl.value === '/' || currentUrl.value === '';
    }
    return currentUrl.value.startsWith(path);
}
</script>

<template>
    <header class="header position-relative">
        <div class="navigation-bar" :class="{ sticky: isSticky }" id="affix">
            <div class="container">
                <nav class="navbar navbar-expand-lg p-0">
                    <Link class="logo" href="/" @click="mobileNavOpen = false">
                        <div class="d-flex align-items-center">
                            <img
                                class="mr-2 rounded logo-default"
                                style="max-height: 32px;"
                                :src="saas.logoUrl"
                                alt="Logo"
                            />
                        </div>
                    </Link>

                    <button
                        class="navbar-toggler border-0 p-0"
                        type="button"
                        aria-label="Toggle navigation"
                        @click="mobileNavOpen = !mobileNavOpen"
                    >
                        <span class="navbar-toggler-lines"></span>
                    </button>

                    <div
                        class="collapse navbar-collapse gap-3"
                        :class="{ show: mobileNavOpen }"
                        id="theme-navbar"
                    >
                        <ul class="navbar-nav ml-auto">
                            <li class="nav-item">
                                <Link
                                    class="nav-link"
                                    :class="{ 'crv-nav-current': isActive('/') }"
                                    href="/"
                                    @click="mobileNavOpen = false"
                                >
                                    {{ saas.menu.home }}
                                </Link>
                            </li>
                            <li class="nav-item">
                                <Link
                                    class="nav-link"
                                    :class="{ 'crv-nav-current': isActive('/features') }"
                                    href="/features"
                                    @click="mobileNavOpen = false"
                                >
                                    {{ saas.menu.feature }}
                                </Link>
                            </li>
                            <li class="nav-item">
                                <Link
                                    class="nav-link"
                                    :class="{ 'crv-nav-current': isActive('/pricing') }"
                                    href="/pricing"
                                    @click="mobileNavOpen = false"
                                >
                                    {{ saas.menu.price }}
                                </Link>
                            </li>
                            <li class="nav-item">
                                <Link
                                    class="nav-link"
                                    :class="{ 'crv-nav-current': isActive('/contact') }"
                                    href="/contact"
                                    @click="mobileNavOpen = false"
                                >
                                    {{ saas.menu.contact }}
                                </Link>
                            </li>
                            <li
                                v-for="item in saas.headerPages"
                                :key="item.slug"
                                class="nav-item"
                            >
                                <a
                                    v-if="item.external"
                                    class="nav-link"
                                    :href="item.href"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    {{ item.name }}
                                </a>
                                <Link
                                    v-else
                                    class="nav-link"
                                    :href="item.href"
                                    @click="mobileNavOpen = false"
                                >
                                    {{ item.name }}
                                </Link>
                            </li>
                        </ul>

                        <div class="my-3 my-lg-0">
                            <template v-if="!saas.auth.loggedIn">
                                <Link
                                    v-if="saas.auth.spaLogin"
                                    href="/login"
                                    class="btn btn-border shadow-none"
                                    @click="mobileNavOpen = false"
                                >
                                    {{ saas.menu.login }}
                                </Link>
                                <a v-else :href="saas.auth.loginUrl" class="btn btn-border shadow-none">
                                    {{ saas.menu.login }}
                                </a>
                                <Link
                                    v-if="saas.enableRegister"
                                    href="/signup"
                                    class="btn btn-menu-signup shadow-none ml-2"
                                    @click="mobileNavOpen = false"
                                >
                                    {{ saas.menu.getStart }}
                                </Link>
                            </template>
                            <template v-else>
                                <a
                                    :href="saas.auth.accountUrl"
                                    class="btn btn-border shadow-none px-3 py-1"
                                >
                                    <img
                                        v-if="saas.auth.avatarUrl"
                                        :src="saas.auth.avatarUrl"
                                        class="rounded mr-1"
                                        width="25"
                                        :alt="saas.auth.myAccountLabel"
                                    />
                                    {{ saas.auth.myAccountLabel }}
                                </a>
                            </template>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </header>
</template>

<style scoped>
.crv-nav-current {
    color: var(--main-color, #1d82f5) !important;
    font-weight: 600;
}
</style>
