<script setup>
defineProps({
    pageTitle: { type: String, default: 'Page' },
    saas: { type: Object, required: true },
    footerPage: { type: Object, required: true },
});
</script>

<template>
    <div>
        <section class="pricing-section bg-white sp-100-40">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div v-if="footerPage.videoEmbed" class="row mb-4" v-html="footerPage.videoEmbed" />
                        <div v-else-if="footerPage.videoUrl" class="row mb-4">
                            <div class="embed-responsive embed-responsive-4by3 video-box mx-auto">
                                <video controls class="embed-responsive-item">
                                    <source :src="footerPage.videoUrl" type="video/mp4" />
                                </video>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="ql-editor" v-html="footerPage.descriptionHtml" />
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<style scoped>
.video-box {
    width: 75%;
    height: 400px;
}
</style>
