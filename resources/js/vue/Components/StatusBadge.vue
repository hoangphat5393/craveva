<script setup>
defineProps({
    label: {
        type: String,
        required: true,
    },
    tone: {
        type: String,
        default: 'neutral',
    },
});
</script>

<template>
    <span class="crv-badge" :class="`tone-${tone}`">{{ label }}</span>
</template>

<style scoped>
.crv-badge {
    display: inline-block;
    padding: 2px 9px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    text-transform: capitalize;
}
.tone-neutral {
    background: #f1f5f9;
    color: #334155;
}
.tone-success {
    background: #dcfce7;
    color: #166534;
}
.tone-warning {
    background: #fef3c7;
    color: #92400e;
}
.tone-danger {
    background: #fee2e2;
    color: #991b1b;
}
.tone-info {
    background: #dbeafe;
    color: #1e40af;
}
</style>
