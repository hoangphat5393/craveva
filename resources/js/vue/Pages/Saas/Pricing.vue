<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
    pageTitle: { type: String, default: 'Pricing' },
    saas: { type: Object, required: true },
    pricing: { type: Object, required: true },
    faqs: { type: Array, default: () => [] },
});

const billingCycle = ref(props.pricing.monthlyCount > 0 ? 'monthly' : 'yearly');
const openFaqId = ref(null);

const visiblePackages = computed(() => {
    const list = props.pricing.packages ?? [];
    if (billingCycle.value === 'monthly') {
        return list.filter((p) => p.monthlyStatus || p.isLifetime);
    }
    return list.filter((p) => p.annualStatus || p.isLifetime);
});

function toggleFaq(id) {
    openFaqId.value = openFaqId.value === id ? null : id;
}
</script>

<template>
    <div>
        <!-- START Pricing Section -->
        <section class="pricing-section bg-white sp-100">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="sec-title mb-5">
                            <h3>{{ pricing.title }}</h3>
                            <p>{{ pricing.description }}</p>
                        </div>
                    </div>
                </div>

                <!-- Monthly / Annual Tabs (pure Vue 3 reactive) -->
                <div class="text-center mb-5">
                    <div class="nav price-tabs justify-content-center" role="tablist">
                        <button
                            v-if="pricing.monthlyCount > 0"
                            type="button"
                            class="nav-link border-0"
                            :class="{ active: billingCycle === 'monthly' }"
                            @click="billingCycle = 'monthly'"
                        >
                            {{ pricing.labels.monthly }}
                        </button>
                        <button
                            v-if="pricing.annualCount > 0"
                            type="button"
                            class="nav-link border-0"
                            :class="{ active: billingCycle === 'yearly' }"
                            @click="billingCycle = 'yearly'"
                        >
                            {{ pricing.labels.annually }}
                        </button>
                    </div>
                </div>

                <!-- Pricing Matrix -->
                <div class="container">
                    <div class="price-wrap row no-gutters border-left">
                        <div class="diff-table col-6 col-md-3 border-top border-bottom">
                            <div class="price-top">
                                <div class="price-top title">
                                    <h3>
                                        {{ pricing.labels.pickUp }} <br />
                                        {{ pricing.labels.yourPlan }}
                                    </h3>
                                </div>
                                <div class="price-content">
                                    <ul>
                                        <li>{{ pricing.labels.maxEmployees }}</li>
                                        <li>{{ pricing.labels.fileStorage }}</li>
                                        <li
                                            v-for="feat in pricing.featureRows"
                                            :key="feat.key"
                                        >
                                            {{ feat.label }}
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="all-plans col-6 col-md-9">
                            <div class="row no-gutters flex-nowrap overflow-auto">
                                <div
                                    v-for="pkg in visiblePackages"
                                    :key="pkg.id"
                                    class="col-md-3 package-column border-top border-bottom"
                                >
                                    <div
                                        class="pricing-table"
                                        :class="{ 'price-pro': pkg.isRecommended }"
                                    >
                                        <div class="price-top">
                                            <div class="price-head text-center">
                                                <h5 class="mb-0">{{ pkg.name }}</h5>
                                            </div>
                                            <div class="rate">
                                                <template v-if="!pkg.isFree">
                                                    <h2 class="mb-2">
                                                        <span class="font-weight-bolder">
                                                            {{
                                                                billingCycle === 'monthly'
                                                                    ? pkg.monthlyFormatted
                                                                    : pkg.annualFormatted
                                                            }}
                                                        </span>
                                                    </h2>
                                                    <p class="mb-0">
                                                        {{
                                                            pkg.isLifetime
                                                                ? pricing.labels.lifetimeInfo
                                                                : billingCycle === 'monthly'
                                                                  ? pricing.labels.billedMonthly
                                                                  : pricing.labels.billedAnnually
                                                        }}
                                                    </p>
                                                </template>
                                                <template v-else>
                                                    <h2 class="mb-2">
                                                        <span class="font-weight-bolder">
                                                            {{ pricing.labels.free }}
                                                        </span>
                                                    </h2>
                                                    <p class="mb-0">{{ pricing.labels.freeForever }}</p>
                                                </template>
                                            </div>
                                        </div>

                                        <div class="price-content">
                                            <ul>
                                                <li>{{ pkg.maxEmployees }}</li>
                                                <li>{{ pkg.storageLabel }}</li>
                                                <li
                                                    v-for="feat in pricing.featureRows"
                                                    :key="feat.key"
                                                >
                                                    <i
                                                        v-if="pkg.modules.includes(feat.key)"
                                                        class="zmdi zmdi-check-circle blue"
                                                    />
                                                    <i v-else class="zmdi zmdi-close-circle" />
                                                    &nbsp;
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- END Pricing Section -->

        <!-- START Section FAQ -->
        <section v-if="faqs.length > 0" class="bg-white sp-100-70 pt-0">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="sec-title mb-60">
                            <h3>{{ pricing.faqTitle }}</h3>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-9">
                        <div class="theme-accordion">
                            <div
                                v-for="faq in faqs"
                                :key="faq.id"
                                class="card border-0 mb-30"
                            >
                                <div class="card-header border-bottom-0 p-0">
                                    <h5 class="mb-0">
                                        <button
                                            type="button"
                                            class="position-relative text-decoration-none w-100 text-left"
                                            :class="{ collapsed: openFaqId !== faq.id }"
                                            @click="toggleFaq(faq.id)"
                                        >
                                            {{ faq.question }}
                                        </button>
                                    </h5>
                                </div>
                                <div v-show="openFaqId === faq.id">
                                    <div class="card-body ql-editor" v-html="faq.answer" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- END Section FAQ -->
    </div>
</template>

<style scoped>
.package-column {
    min-width: 180px;
}
.rate p {
    font-size: 12px;
}
span.font-weight-bolder {
    font-size: 20px !important;
}
.price-tabs button.nav-link {
    cursor: pointer;
}
</style>
