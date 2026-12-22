<script setup>
import { Head } from '@inertiajs/vue3';

defineProps({
    appName: String,
    laravelVersion: String,
    vueModules: Object,
});
</script>

<template>
    <Head title="Vue 3 Foundation Healthcheck" />
    <div style="max-width: 720px; margin: 48px auto; padding: 24px; font-family: system-ui, sans-serif; border: 1px solid #e5e7eb; border-radius: 12px;">
        <h1 style="margin: 0 0 8px; font-size: 22px;">Craveva — Vue 3 + Inertia Foundation Ready</h1>
        <p style="margin: 0 0 16px; color: #4b5563;">
            Wave 0 is running alongside legacy Blade + Laravel Mix without affecting existing modules.
        </p>
        <ul style="margin: 0; padding-left: 20px; line-height: 1.7;">
            <li><strong>App:</strong> {{ appName }}</li>
            <li><strong>Laravel:</strong> {{ laravelVersion }}</li>
            <li><strong>Vue Feature Flags:</strong> {{ vueModules }}</li>
        </ul>
    </div>
</template>
