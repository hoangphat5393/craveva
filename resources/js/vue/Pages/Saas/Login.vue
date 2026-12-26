<script setup>
import { reactive, ref } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    pageTitle: { type: String, default: 'Login' },
    saas: { type: Object, required: true },
    loginPage: { type: Object, required: true },
});

const form = reactive({
    email: props.loginPage.oldEmail ?? '',
    password: '',
    remember: false,
});

const submitting = ref(false);
const errorMessages = ref(props.loginPage.sessionMessage ? [props.loginPage.sessionMessage] : []);

async function submitLogin() {
    submitting.value = true;
    errorMessages.value = [];

    try {
        const csrf =
            document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
        const payload = new URLSearchParams({
            _token: csrf,
            email: form.email,
            password: form.password,
        });
        if (form.remember) {
            payload.append('remember', 'on');
        }

        const res = await fetch(props.loginPage.loginAction, {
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

        if (res.redirected) {
            window.location.href = res.url;
            return;
        }

        const contentType = res.headers.get('content-type') || '';
        if (contentType.includes('application/json')) {
            const data = await res.json();
            if (res.ok) {
                window.location.href = data.redirect || data.url || props.loginPage.defaultRedirect;
                return;
            }
            if (data.errors) {
                errorMessages.value = Object.values(data.errors).flat();
            } else {
                errorMessages.value = [data.message || 'Invalid credentials.'];
            }
        } else if (res.ok) {
            window.location.href = props.loginPage.defaultRedirect;
            return;
        } else {
            errorMessages.value = ['Unable to sign in. Please try again.'];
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
            <div
                class="login-box mt-5 shadow bg-white form-section row align-items-center mx-auto"
                :style="loginPage.socialButtons.length > 0 ? { maxWidth: '900px' } : undefined"
            >
                <div :class="loginPage.socialButtons.length > 0 ? 'col-lg-7' : 'col-lg-12'">
                    <h4 class="mb-0">{{ loginPage.labels.login }}</h4>

                    <form class="form-horizontal form-material" @submit.prevent="submitLogin">
                        <div v-if="errorMessages.length > 0" class="alert alert-danger mt-3">
                            <ul class="mb-0 pl-3">
                                <li v-for="(err, idx) in errorMessages" :key="idx">{{ err }}</li>
                            </ul>
                        </div>

                        <div class="form-group mt-3">
                            <div class="col-xs-12">
                                <input
                                    v-model="form.email"
                                    class="form-control"
                                    id="email"
                                    type="email"
                                    name="email"
                                    autofocus
                                    required
                                    :placeholder="loginPage.labels.email"
                                />
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-xs-12">
                                <input
                                    v-model="form.password"
                                    class="form-control"
                                    id="password"
                                    type="password"
                                    name="password"
                                    required
                                    :placeholder="loginPage.labels.password"
                                />
                            </div>
                        </div>

                        <div class="form-group clearfix">
                            <div class="col-xs-12">
                                <div class="checkbox checkbox-primary float-left pt-0">
                                    <input
                                        id="checkbox-signup"
                                        v-model="form.remember"
                                        type="checkbox"
                                        name="remember"
                                    />
                                    <label for="checkbox-signup" class="text-dark ml-1">
                                        {{ loginPage.labels.rememberMe }}
                                    </label>
                                </div>
                                <a :href="loginPage.forgotPasswordUrl" class="text-dark float-right">
                                    <i class="fa fa-lock mr-1"></i>
                                    {{ loginPage.labels.forgotPassword }}
                                </a>
                            </div>
                        </div>

                        <div class="form-group text-center mt-3">
                            <div class="col-xs-12">
                                <button
                                    class="btn btn-custom btn-block btn-rounded text-uppercase"
                                    type="submit"
                                    :disabled="submitting"
                                >
                                    {{ submitting ? '...' : loginPage.labels.login }}
                                </button>
                            </div>
                        </div>

                        <div v-if="saas.enableRegister" class="form-group mb-0">
                            <div class="col-sm-12 text-center">
                                <p>
                                    {{ loginPage.labels.dontHaveAccount }}<br />
                                    <Link
                                        href="/signup"
                                        class="text-primary ml-1 font-weight-bold"
                                    >
                                        <b>{{ loginPage.labels.signUp }}</b>
                                    </Link>
                                </p>
                            </div>
                        </div>
                    </form>
                </div>

                <div v-if="loginPage.socialButtons.length > 0" class="col-lg-5 py-3">
                    <div class="d-flex flex-column" style="gap: 10px">
                        <a
                            v-for="btn in loginPage.socialButtons"
                            :key="btn.provider"
                            :href="btn.url"
                            class="btn btn-border btn-block text-center"
                        >
                            {{ btn.label }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
