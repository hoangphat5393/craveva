<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import DataTable from '@/Components/DataTable.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

const props = defineProps({
    qrCodes: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
    types: {
        type: Array,
        default: () => [],
    },
    permissions: {
        type: Object,
        default: () => ({}),
    },
});

const search = ref(props.filters.search ?? '');
const type = ref(props.filters.type ?? '');

const columns = [
    { key: 'title', label: 'Title' },
    { key: 'type', label: 'Type' },
    { key: 'size', label: 'Size (px)' },
    { key: 'created_at', label: 'Created' },
    { key: 'actions', label: 'Action' },
];

function applyFilters() {
    router.get(
        '/account/qrcode',
        {
            search: search.value || undefined,
            type: type.value || undefined,
        },
        { preserveState: true, replace: true }
    );
}

function resetFilters() {
    search.value = '';
    type.value = '';
    applyFilters();
}
</script>

<template>
    <AppLayout title="QR Codes">
        <template #actions>
            <a
                v-if="permissions.can_add"
                href="/account/qrcode/create"
                class="crv-btn-primary-link"
            >
                + Create QR Code
            </a>
        </template>

        <DataTable
            :columns="columns"
            :rows="qrCodes.data ?? []"
            :pagination="qrCodes"
            empty-text="No QR codes found."
        >
            <template #toolbar>
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search QR title..."
                    class="crv-input"
                    @keyup.enter="applyFilters"
                />
                <select v-model="type" class="crv-select" @change="applyFilters">
                    <option value="">All Types</option>
                    <option v-for="t in types" :key="t" :value="t">
                        {{ t }}
                    </option>
                </select>
                <button type="button" class="crv-btn-primary" @click="applyFilters">Filter</button>
                <button type="button" class="crv-btn-secondary" @click="resetFilters">Reset</button>
            </template>

            <template #cell-type="{ row }">
                <StatusBadge :label="row.type ?? 'text'" tone="info" />
            </template>

            <template #cell-actions="{ row }">
                <div class="crv-actions">
                    <a :href="`/account/qrcode/${row.id}`" class="crv-link">View</a>
                    <a :href="`/account/qrcode/download/${row.id}/png`" class="crv-link">PNG</a>
                    <a :href="`/account/qrcode/download/${row.id}/svg`" class="crv-link">SVG</a>
                </div>
            </template>
        </DataTable>
    </AppLayout>
</template>

<style scoped>
.crv-btn-primary-link {
    padding: 7px 14px;
    background: #991b1b;
    color: #ffffff;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
}
.crv-input,
.crv-select {
    padding: 7px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 14px;
    background: #ffffff;
}
.crv-input {
    min-width: 240px;
}
.crv-btn-primary {
    padding: 7px 14px;
    background: #0f172a;
    color: #ffffff;
    border: none;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}
.crv-btn-secondary {
    padding: 7px 12px;
    background: #f1f5f9;
    color: #334155;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 13px;
    cursor: pointer;
}
.crv-actions {
    display: flex;
    gap: 10px;
}
.crv-link {
    color: #2563eb;
    text-decoration: none;
    font-weight: 500;
}
.crv-link:hover {
    text-decoration: underline;
}
</style>
