<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    pageTitle: { type: String, default: 'Home' },
    saas: { type: Object, required: true },
    header: { type: Object, default: () => ({}) },
    clientsSection: { type: Object, default: () => ({ title: '', detail: '', items: [] }) },
    featureWithImages: { type: Array, default: () => [] },
    featureWithIconsSection: { type: Object, default: () => ({ title: '', description: '', items: [] }) },
    testimonialsSection: { type: Object, default: () => ({ title: '', items: [] }) },
});

const activeTestimonial = ref(0);
let testimonialTimer = null;

const hasClientsSection = computed(() =>
    Boolean(
        props.clientsSection.title ||
            props.clientsSection.detail ||
            (props.clientsSection.items && props.clientsSection.items.length > 0)
    )
);

const testimonials = computed(() => props.testimonialsSection.items ?? []);

function nextTestimonial() {
    if (testimonials.value.length <= 1) return;
    activeTestimonial.value = (activeTestimonial.value + 1) % testimonials.value.length;
}

function prevTestimonial() {
    if (testimonials.value.length <= 1) return;
    activeTestimonial.value =
        (activeTestimonial.value - 1 + testimonials.value.length) % testimonials.value.length;
}

onMounted(() => {
    if (testimonials.value.length > 1) {
        testimonialTimer = window.setInterval(nextTestimonial, 6000);
    }
});

onBeforeUnmount(() => {
    if (testimonialTimer) {
        window.clearInterval(testimonialTimer);
    }
});
</script>

<template>
    <div>
        <!-- START Hero Section -->
        <section class="section-hero">
            <div class="banner position-relative">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-6 col-12 text-lg-left text-center">
                            <div class="banner-text mr-0 mr-lg-5 mb-2">
                                <h3 class="mb-3 mb-md-4 font-weight-bold">
                                    {{ header.title }}
                                </h3>
                                <div class="ql-editor" v-html="header.description" />
                                <Link
                                    v-if="header.enableRegister && header.ctaUrl"
                                    href="/signup"
                                    :style="header.isTrial ? undefined : { marginBottom: '46px' }"
                                    class="btn btn-lg btn-custom mt-4 btn-outline"
                                >
                                    {{ header.ctaLabel }}
                                </Link>
                            </div>
                        </div>
                        <div class="col-lg-6 col-12 d-lg-block">
                            <div class="banner-img shadow1">
                                <img
                                    v-if="header.imageUrl"
                                    :src="header.imageUrl"
                                    alt="business"
                                    class="shadow1"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- END Hero Section -->

        <!-- START Clients Section -->
        <div v-if="hasClientsSection" class="clients bg-light">
            <div class="container">
                <div class="row align-items-center">
                    <div
                        v-if="clientsSection.title || clientsSection.detail"
                        class="col-12 mb-30 text-center"
                    >
                        <p class="c-blue mb-2">{{ clientsSection.title }}</p>
                        <h4>{{ clientsSection.detail }}</h4>
                    </div>
                    <div v-if="clientsSection.items && clientsSection.items.length > 0" class="col-12">
                        <div class="crv-client-grid">
                            <div
                                v-for="(client, idx) in clientsSection.items"
                                :key="client.id ?? idx"
                                class="client-img"
                            >
                                <div class="img-holder">
                                    <img :src="client.imageUrl" alt="partner" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END Clients Section -->

        <!-- START Saas Features With Images -->
        <section
            v-for="(item, idx) in featureWithImages"
            :key="item.id ?? idx"
            class="saas-features overflow-hidden"
        >
            <div class="container">
                <div class="sp-100">
                    <div class="row align-items-center">
                        <template v-if="(idx + 1) % 2 === 0">
                            <div class="col-lg-6 order-lg-1 d-lg-block">
                                <div class="mock-img">
                                    <img :src="item.imageUrl" alt="mockup" />
                                </div>
                            </div>
                            <div class="col-lg-6 pl-lg-5 order-lg-2">
                                <h3>{{ item.title }}</h3>
                                <div v-html="item.description" />
                            </div>
                        </template>
                        <template v-else>
                            <div class="col-lg-6 pr-lg-5">
                                <h3>{{ item.title }}</h3>
                                <div v-html="item.description" />
                            </div>
                            <div class="col-lg-6 d-lg-block">
                                <div class="mock-img">
                                    <img :src="item.imageUrl" alt="mockup" />
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </section>
        <!-- END Saas Features With Images -->

        <!-- START Features With Icons -->
        <section
            v-if="featureWithIconsSection.items && featureWithIconsSection.items.length > 0"
            class="features bg-light sp-100-70"
        >
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="sec-title mb-60">
                            <h3>{{ featureWithIconsSection.title }}</h3>
                            <p>{{ featureWithIconsSection.description }}</p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div
                        v-for="(item, idx) in featureWithIconsSection.items"
                        :key="item.id ?? idx"
                        class="col-lg-4 col-md-6 col-12 mb-30"
                    >
                        <div class="feature-box bg-white br-5 text-center">
                            <span class="align-items-center d-inline-flex icon justify-content-center mx-auto">
                                <i :class="item.icon" />
                            </span>
                            <h5>{{ item.title }}</h5>
                            <div v-html="item.description" />
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- END Features With Icons -->

        <!-- START Testimonials Section -->
        <section v-if="testimonials.length > 0" class="section-testimonial bg-white sp-100">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="sec-title mb-5">
                            <h3>{{ testimonialsSection.title }}</h3>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-8 mx-auto">
                        <div class="testimonial-slider mb-0 text-center">
                            <div class="testimonial-item">
                                <div class="client-info">
                                    <p class="mb-4">{{ testimonials[activeTestimonial].comment }}</p>
                                    <h5 class="mb-1">{{ testimonials[activeTestimonial].name }}</h5>
                                </div>
                                <div class="rating text-warning">
                                    <i
                                        v-for="star in 5"
                                        :key="star"
                                        class="zmdi"
                                        :class="
                                            (testimonials[activeTestimonial].rating ?? 0) >= star
                                                ? 'zmdi-star'
                                                : 'zmdi-star-border'
                                        "
                                    />
                                </div>
                            </div>

                            <div v-if="testimonials.length > 1" class="crv-testimonial-controls mt-4">
                                <button
                                    type="button"
                                    class="crv-t-btn"
                                    aria-label="Previous testimonial"
                                    @click="prevTestimonial"
                                >
                                    ‹
                                </button>
                                <button
                                    v-for="(_, i) in testimonials"
                                    :key="i"
                                    type="button"
                                    class="crv-t-dot"
                                    :class="{ 'is-active': i === activeTestimonial }"
                                    :aria-label="`Testimonial ${i + 1}`"
                                    @click="activeTestimonial = i"
                                />
                                <button
                                    type="button"
                                    class="crv-t-btn"
                                    aria-label="Next testimonial"
                                    @click="nextTestimonial"
                                >
                                    ›
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- END Testimonials Section -->
    </div>
</template>

<style scoped>
.crv-client-grid {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 24px 36px;
}
.crv-client-grid .img-holder img {
    max-height: 48px;
    width: auto;
    object-fit: contain;
}
.crv-testimonial-controls {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}
.crv-t-btn {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #334155;
    font-size: 18px;
    line-height: 1;
    cursor: pointer;
}
.crv-t-btn:hover {
    background: #f1f5f9;
}
.crv-t-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    border: none;
    padding: 0;
    background: #cbd5e1;
    cursor: pointer;
}
.crv-t-dot.is-active {
    background: var(--main-color, #4f46e5);
    transform: scale(1.2);
}
</style>
