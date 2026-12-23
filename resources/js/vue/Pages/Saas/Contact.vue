<script setup>
import { reactive, ref } from 'vue';

const props = defineProps({
    pageTitle: { type: String, default: 'Contact' },
    saas: { type: Object, required: true },
    contactPage: { type: Object, required: true },
});

const form = reactive({
    name: '',
    email: '',
    message: '',
});

const submitting = ref(false);
const submittedMessage = ref('');
const errorMessages = ref([]);

async function submitContact() {
    submitting.value = true;
    errorMessages.value = [];

    try {
        const csrf =
            document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
        const body = new URLSearchParams({
            _token: csrf,
            name: form.name,
            email: form.email,
            message: form.message,
        });

        const res = await fetch(props.contactPage.submitUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                'X-Requested-With': 'XMLHttpRequest',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: body.toString(),
            credentials: 'same-origin',
        });

        const data = await res.json();

        if (res.ok && data.status === 'success') {
            submittedMessage.value = data.message || 'Thank you for contacting us!';
        } else if (data.errors) {
            errorMessages.value = Object.values(data.errors).flat();
        } else {
            errorMessages.value = [data.message || 'Unable to send message. Please try again.'];
        }
    } catch (e) {
        errorMessages.value = ['Network error. Please try again.'];
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <div>
        <section class="contact-section bg-white sp-100-70">
            <div class="container">
                <div v-if="contactPage.contactHtml" class="row">
                    <div class="col-md-10 mx-auto" v-html="contactPage.contactHtml" />
                </div>

                <div class="row">
                    <div class="col-md-10 mx-auto">
                        <div
                            v-if="saas.contact.address || saas.contact.email || saas.contact.phone"
                            class="row"
                        >
                            <div class="col-sm-12">
                                <div class="contact-info row">
                                    <div
                                        v-if="saas.contact.address"
                                        class="mobile-device col-md-4 col-lg-6"
                                    >
                                        <span class="fa fa-home fa-fw style"></span>
                                        <span class="heading-info">{{ contactPage.labels.address }}</span>
                                        <div class="address-content">{{ saas.contact.address }}</div>
                                    </div>
                                    <div
                                        v-if="saas.contact.email"
                                        class="mobile-device col-md-4 col-lg-3"
                                    >
                                        <span class="fa fa-envelope fa-fw style"></span>
                                        <span class="heading-info">{{ contactPage.labels.email }}</span>
                                        <div class="address-content">{{ saas.contact.email }}</div>
                                    </div>
                                    <div
                                        v-if="saas.contact.phone"
                                        class="mobile-device col-md-4 col-lg-3"
                                    >
                                        <span class="fa fa-phone fa-fw style"></span>
                                        <span class="heading-info">{{ contactPage.labels.phone }}</span>
                                        <div class="address-content">{{ saas.contact.phone }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div v-if="submittedMessage" class="alert alert-success mt-4">
                            {{ submittedMessage }}
                        </div>

                        <div v-if="errorMessages.length > 0" class="alert alert-danger mt-4">
                            <ul class="mb-0 pl-3">
                                <li v-for="(err, idx) in errorMessages" :key="idx">{{ err }}</li>
                            </ul>
                        </div>

                        <form v-if="!submittedMessage" class="mt-3" @submit.prevent="submitContact">
                            <div class="row">
                                <div class="form-group mb-4 col-lg-6 col-12">
                                    <input
                                        v-model="form.name"
                                        type="text"
                                        name="name"
                                        class="form-control"
                                        :placeholder="contactPage.labels.yourName"
                                        required
                                    />
                                </div>
                                <div class="form-group mb-4 col-lg-6 col-12">
                                    <input
                                        v-model="form.email"
                                        type="email"
                                        name="email"
                                        class="form-control"
                                        :placeholder="contactPage.labels.yourEmail"
                                        required
                                    />
                                </div>
                                <div class="form-group mb-4 col-12">
                                    <textarea
                                        v-model="form.message"
                                        rows="6"
                                        name="message"
                                        class="form-control"
                                        :placeholder="contactPage.labels.message"
                                        required
                                    />
                                </div>
                                <div class="col-12" style="margin-top: 12px;">
                                    <button
                                        type="submit"
                                        class="btn btn-lg btn-custom mt-1"
                                        :disabled="submitting"
                                    >
                                        {{ submitting ? '...' : contactPage.labels.submit }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>
