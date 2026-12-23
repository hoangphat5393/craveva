<script setup>
import { computed } from 'vue';

const props = defineProps({
    pageTitle: { type: String, default: 'Features' },
    saas: { type: Object, required: true },
    frontFeatures: { type: Array, default: () => [] },
    clientsSection: { type: Object, default: () => ({ title: '', detail: '', items: [] }) },
    appsSection: { type: Object, default: () => ({ title: '', detail: '', items: [] }) },
});

const hasClientsSection = computed(() =>
    Boolean(
        props.clientsSection.title ||
            props.clientsSection.detail ||
            (props.clientsSection.items && props.clientsSection.items.length > 0)
    )
);
</script>

<template>
    <div>
        <!-- START Saas Feature Groups -->
        <section
            v-for="(group, gIdx) in frontFeatures"
            :key="group.id ?? gIdx"
            class="border-bottom bg-white sp-100 pb-3 overflow-hidden"
        >
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="sec-title mb-60">
                            <h3>{{ group.title }}</h3>
                            <div v-html="group.description" />
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div
                        v-for="(feature, fIdx) in group.features"
                        :key="feature.id ?? fIdx"
                        class="col-md-4 col-sm-6 col-12 mb-60"
                    >
                        <div v-if="feature.type !== 'image'" class="saas-f-box">
                            <div class="align-items-center icon justify-content-center">
                                <i :class="feature.icon" />
                            </div>
                            <h5>{{ feature.title }}</h5>
                            <div class="mb-0" v-html="feature.description" />
                        </div>
                        <div v-else class="integrate-box shadow">
                            <img :src="feature.imageUrl" :alt="feature.title" />
                            <h5 class="mb-0">{{ feature.title }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- END Saas Feature Groups -->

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

        <!-- START Integration Apps Section -->
        <section class="sp-100-70 bg-white">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="sec-title mb-60">
                            <h3>{{ appsSection.title }}</h3>
                            <p>{{ appsSection.detail }}</p>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div
                        v-for="(app, idx) in appsSection.items"
                        :key="app.id ?? idx"
                        class="col-lg-3 col-md-4 col-sm-6 col-12 mb-30"
                    >
                        <div class="integrate-box shadow">
                            <img style="height: 55px" :src="app.imageUrl" :alt="app.title" />
                            <h5 class="mb-0">{{ app.title }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- END Integration Apps Section -->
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
</style>
