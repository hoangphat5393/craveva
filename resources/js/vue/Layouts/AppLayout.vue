<script setup>
import { Head } from '@inertiajs/vue3';

defineProps({
    title: {
        type: String,
        default: 'Craveva',
    },
});
</script>

<template>
    <Head :title="title" />

    <Teleport to="#crv-topbar-title">
        {{ title }}
    </Teleport>

    <Teleport to="#crv-topbar-actions">
        <slot name="actions" />
    </Teleport>

    <div class="crv-page-content">
        <slot />
    </div>
</template>
