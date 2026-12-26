<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    saas: {
        type: Object,
        required: true,
    },
});

function changeLanguage(event) {
    const targetUrl = event.target.value;
    if (targetUrl) {
        window.location.href = targetUrl;
    }
}
</script>

<template>
    <div>
        <!-- START CTA Section -->
        <section v-if="saas.cta && (saas.cta.title || saas.cta.detail)" class="cta-section position-relative">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-8 col-12 mb-30">
                        <h3 class="mb-4">{{ saas.cta.title }}</h3>
                        <p class="mr-lg-5 pr-lg-5 mb-0">{{ saas.cta.detail }}</p>
                    </div>
                    <div
                        v-if="saas.enableRegister"
                        class="col-lg-3 offset-lg-1 text-lg-right col-12 mb-30"
                    >
                        <Link href="/signup" class="btn btn-custom btn-lg">
                            {{ saas.menu.getStart }}
                        </Link>
                    </div>
                </div>
            </div>
        </section>
        <!-- END CTA Section -->

        <!-- START Footer -->
        <footer class="bg-white footer">
            <div class="container border-bottom">
                <div class="footer__widgets">
                    <div class="row">
                        <div class="col-md-3 col-sm-3 col-xs-12">
                            <div class="widget footer__about-us">
                                <Link href="/" class="hover-logo d-inline-block">
                                    <img :src="saas.logoUrl" class="logo" style="max-height:35px" alt="Logo" />
                                </Link>
                                <div class="socials mt-4">
                                    <a
                                        v-for="(link, idx) in saas.socialLinks"
                                        :key="idx"
                                        :href="link.link"
                                        :class="`zmdi zmdi-${link.name}`"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    />
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-3 col-xs-12">
                            <div class="widget widget-links">
                                <h5 class="widget-title">{{ saas.labels.main }}</h5>
                                <ul class="list-no-dividers">
                                    <ul class="navbar-nav">
                                        <li v-if="saas.enableRegister" class="nav-item">
                                            <Link class="nav-link" href="/signup">
                                                {{ saas.menu.getStart }}
                                            </Link>
                                        </li>
                                        <li class="nav-item">
                                            <Link class="nav-link" href="/features">
                                                {{ saas.menu.feature }}
                                            </Link>
                                        </li>
                                        <li class="nav-item">
                                            <Link class="nav-link" href="/pricing">
                                                {{ saas.menu.price }}
                                            </Link>
                                        </li>
                                        <li class="nav-item">
                                            <Link
                                                v-if="saas.auth.spaLogin"
                                                href="/login"
                                                class="nav-link"
                                            >
                                                {{ saas.menu.login }}
                                            </Link>
                                            <a v-else :href="saas.auth.loginUrl" class="nav-link">
                                                {{ saas.menu.login }}
                                            </a>
                                        </li>
                                    </ul>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-3 col-xs-12">
                            <div class="widget widget-links">
                                <h5 class="widget-title">{{ saas.labels.others }}</h5>
                                <ul class="navbar-nav ml-auto">
                                    <li
                                        v-for="item in saas.footerPages"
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
                                        <Link v-else class="nav-link" :href="item.href">
                                            {{ item.name }}
                                        </Link>
                                    </li>
                                    <li class="nav-item">
                                        <Link class="nav-link" href="/contact">
                                            {{ saas.menu.contact }}
                                        </Link>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-3 col-xs-12">
                            <div class="widget widget-links">
                                <h5 class="widget-title">{{ saas.menu.contact }}</h5>
                                <div class="socials mt-40">
                                    <div v-if="saas.contact.email" class="f-contact-detail mt-20">
                                        <i class="flaticon-email"></i>
                                        <p class="mb-0">{{ saas.contact.email }}</p>
                                    </div>
                                    <div v-if="saas.contact.phone" class="f-contact-detail mt-20">
                                        <i class="flaticon-call"></i>
                                        <p class="mb-0">{{ saas.contact.phone }}</p>
                                    </div>
                                    <div v-if="saas.contact.address" class="f-contact-detail mt-20">
                                        <i class="flaticon-placeholder"></i>
                                        <p class="mb-0">{{ saas.contact.address }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer__bottom top-divider">
                <div class="container text-center">
                    <span class="copyright mr-3">{{ saas.copyright }}</span>
                    <div
                        v-if="saas.languages && saas.languages.length > 1"
                        class="input-group d-inline-flex lang-selector"
                    >
                        <div class="input-group-prepend">
                            <span class="input-group-text">
                                <i class="zmdi zmdi-globe-alt"></i>
                            </span>
                        </div>
                        <select
                            class="custom-select custom-select-sm"
                            :value="saas.currentLanguageUrl"
                            @change="changeLanguage"
                        >
                            <option
                                v-for="lang in saas.languages"
                                :key="lang.code"
                                :value="lang.url"
                            >
                                {{ lang.name }}
                            </option>
                        </select>
                    </div>
                </div>
            </div>
        </footer>
        <!-- END Footer -->
    </div>
</template>
