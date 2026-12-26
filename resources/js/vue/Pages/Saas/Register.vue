<script setup>
import { reactive, ref } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    pageTitle: { type: String, default: 'Sign Up' },
    saas: { type: Object, required: true },
    registerPage: { type: Object, required: true },
});

const form = reactive({
    company_name: '',
    sub_domain: '',
    name: '',
    email: '',
    phone: '',
    password: '',
    password_confirmation: '',
    terms_and_conditions: false,
});

const submitting = ref(false);
const successMessage = ref(props.registerPage.approvalPendingMessage || '');
const errorMessages = ref([]);

async function submitRegister() {
    submitting.value = true;
    errorMessages.value = [];

    try {
        const csrf =
            document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
        const payload = new URLSearchParams({
            _token: csrf,
            company_name: form.company_name,
            name: form.name,
            email: form.email,
            password: form.password,
            password_confirmation: form.password_confirmation,
        });

        if (props.registerPage.subdomainEnabled) {
            payload.append('sub_domain', form.sub_domain);
        }
        if (props.registerPage.showPhone) {
            payload.append('phone', form.phone);
        }
        if (props.registerPage.showTerms && form.terms_and_conditions) {
            payload.append('terms_and_conditions', 'yes');
        }

        const res = await fetch(props.registerPage.submitUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                'X-Requested-With': 'XMLHttpRequest',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: payload.toString(),
            credentials: 'same-origin',
        });

        const data = await res.json();

        if (res.ok && data.status === 'success') {
            if (data.action === 'redirect' && data.url) {
                window.location.href = data.url;
                return;
            }
            successMessage.value = data.message || 'Registration successful!';
        } else if (data.errors) {
            errorMessages.value = Object.values(data.errors).flat();
        } else {
            errorMessages.value = [data.message || 'Registration failed. Please check your input.'];
        }
    } catch (e) {
        errorMessages.value = ['Network error. Please try again.'];
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <section class="sp-100 login-section" id="section-contact">
        <div class="container">
            <div v-if="successMessage" class="alert alert-success mt-5">
                {{ successMessage }}
            </div>

            <div
                v-else-if="registerPage.registrationOpen"
                class="login-box mt-5 shadow bg-white form-section mx-auto"
            >
                <h4 class="mb-0 text-uppercase">{{ registerPage.labels.signUp }}</h4>

                <form class="mt-3" @submit.prevent="submitRegister">
                    <div v-if="errorMessages.length > 0" class="alert alert-danger">
                        <ul class="mb-0 pl-3">
                            <li v-for="(err, idx) in errorMessages" :key="idx">{{ err }}</li>
                        </ul>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="form-group mb-4">
                                <label for="company_name">
                                    {{ registerPage.labels.companyName }}
                                    <sup class="f-14 mr-1">*</sup>
                                </label>
                                <input
                                    id="company_name"
                                    v-model="form.company_name"
                                    type="text"
                                    name="company_name"
                                    :placeholder="registerPage.labels.companyName"
                                    class="form-control"
                                    required
                                />
                            </div>
                        </div>

                        <div v-if="registerPage.subdomainEnabled" class="col-12">
                            <div class="form-group mb-4">
                                <label for="sub_domain">
                                    {{ registerPage.labels.subdomain }}
                                    <sup class="f-14 mr-1">*</sup>
                                </label>
                                <div class="input-group">
                                    <input
                                        id="sub_domain"
                                        v-model="form.sub_domain"
                                        type="text"
                                        class="form-control"
                                        placeholder="subdomain"
                                        name="sub_domain"
                                        required
                                    />
                                    <div class="input-group-append">
                                        <span class="input-group-text">.{{ registerPage.domain }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group mb-4">
                                <label for="name">
                                    {{ registerPage.labels.yourName }}
                                    <sup class="f-14 mr-1">*</sup>
                                </label>
                                <input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    name="name"
                                    :placeholder="registerPage.labels.namePlaceholder"
                                    class="form-control"
                                    required
                                />
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group mb-4">
                                <label for="email">
                                    {{ registerPage.labels.yourEmail }}
                                    <sup class="f-14 mr-1">*</sup>
                                </label>
                                <input
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    name="email"
                                    :placeholder="registerPage.labels.emailPlaceholder"
                                    class="form-control"
                                    required
                                />
                            </div>
                        </div>

                        <div v-if="registerPage.showPhone" class="col-12">
                            <div class="form-group mb-4">
                                <label for="phone">
                                    {{ registerPage.labels.phone }}
                                    <sup v-if="registerPage.phoneRequired" class="f-14 mr-1">*</sup>
                                </label>
                                <input
                                    id="phone"
                                    v-model="form.phone"
                                    type="text"
                                    name="phone"
                                    :placeholder="registerPage.labels.phonePlaceholder"
                                    class="form-control"
                                    :required="registerPage.phoneRequired"
                                />
                            </div>
                        </div>

                        <div class="col-md-6 col-12">
                            <div class="form-group mb-4">
                                <label for="password">
                                    {{ registerPage.labels.password }}
                                    <sup class="f-14 mr-1">*</sup>
                                </label>
                                <input
                                    id="password"
                                    v-model="form.password"
                                    type="password"
                                    class="form-control"
                                    name="password"
                                    :placeholder="registerPage.labels.password"
                                    required
                                />
                            </div>
                        </div>

                        <div class="col-md-6 col-12">
                            <div class="form-group mb-4">
                                <label for="password_confirmation">
                                    {{ registerPage.labels.confirmPassword }}
                                    <sup class="f-14 mr-1">*</sup>
                                </label>
                                <input
                                    id="password_confirmation"
                                    v-model="form.password_confirmation"
                                    type="password"
                                    class="form-control"
                                    name="password_confirmation"
                                    :placeholder="registerPage.labels.confirmPassword"
                                    required
                                />
                            </div>
                        </div>

                        <div v-if="registerPage.showTerms" class="col-12">
                            <div class="form-group mb-3">
                                <input
                                    id="read_agreement"
                                    v-model="form.terms_and_conditions"
                                    name="terms_and_conditions"
                                    type="checkbox"
                                    required
                                />
                                <label for="read_agreement" class="ml-1">
                                    {{ registerPage.labels.acceptTerms }}
                                    <a
                                        v-if="registerPage.termsLink"
                                        :href="registerPage.termsLink"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        {{ registerPage.labels.termsAndCondition }}
                                    </a>
                                </label>
                            </div>
                        </div>

                        <div class="col-12 mb-3">
                            <button
                                type="submit"
                                class="btn btn-custom btn-rounded text-uppercase"
                                :disabled="submitting"
                            >
                                {{ submitting ? '...' : registerPage.labels.signUp }}
                            </button>
                        </div>

                        <div class="col-12 text-center">
                            <Link
                                v-if="saas.auth.spaLogin"
                                href="/login"
                                class="text-primary font-weight-bold"
                            >
                                {{ saas.menu.login }}
                            </Link>
                            <a v-else :href="saas.auth.loginUrl" class="text-primary font-weight-bold">
                                {{ saas.menu.login }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <div v-else class="login-box mt-5 form-section register-message mx-auto">
                <h5 class="mb-0 text-center" v-html="registerPage.closedMessage" />
            </div>
        </div>
    </section>
</template>
