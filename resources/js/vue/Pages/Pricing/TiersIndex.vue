<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import DataTable from '@/Components/DataTable.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

const props = defineProps({
    tiers: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
    permissions: {
        type: Object,
        default: () => ({}),
    },
});

const search = ref(props.filters.search ?? '');

const columns = [
    { key: 'name', label: 'Tier Name' },
    { key: 'discount_summary', label: 'Discount' },
    { key: 'priority', label: 'Priority' },
    { key: 'validity', label: 'Validity' },
    { key: 'items_count', label: 'Items' },
    { key: 'is_active', label: 'Status' },
    { key: 'actions', label: 'Action' },
];

function applyFilters() {
    router.get(
        '/account/pricing/tiers',
        { search: search.value || undefined },
        { preserveState: true, replace: true }
    );
}

function resetFilters() {
    search.value = '';
    applyFilters();
}
</script>

<template>
    <AppLayout title="B2B Pricing — Tiers">
        <template #actions>
            <a href="/account/pricing/client-pricing" class="crv-subnav-link">Client Pricing</a>
            <a href="/account/pricing/volume-rules" class="crv-subnav-link">Volume Rules</a>
            <a
                v-if="permissions.can_add"
                href="/account/pricing/tiers/create"
                class="crv-btn-primary-link"
            >
                + Add Pricing Tier
            </a>
        </template>

        <DataTable
            :columns="columns"
            :rows="tiers.data ?? []"
            :pagination="tiers"
            empty-text="No pricing tiers found."
        >
            <template #toolbar>
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search pricing tier..."
                    class="crv-input"
                    @keyup.enter="applyFilters"
                />
                <button type="button" class="crv-btn-primary" @click="applyFilters">Filter</button>
                <button type="button" class="crv-btn-secondary" @click="resetFilters">Reset</button>
            </template>

            <template #cell-name="{ row }">
                <a :href="`/account/pricing/tiers/${row.id}`" class="crv-link">
                    {{ row.name }}
                </a>
            </template>

            <template #cell-is_active="{ row }">
                <StatusBadge
                    :label="row.is_active ? 'Active' : 'Inactive'"
                    :tone="row.is_active ? 'success' : 'neutral'"
                />
            </template>

            <template #cell-actions="{ row }">
                <a :href="`/account/pricing/tiers/${row.id}`" class="crv-link">Manage Items</a>
            </template>
        </DataTable>
    </AppLayout>
</template>

<style scoped>
.crv-subnav-link {
    padding: 6px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    color: #334155;
    text-decoration: none;
    font-size: 13px;
    background: #ffffff;
}
.crv-btn-primary-link {
    padding: 7px 14px;
    background: #991b1b;
    color: #ffffff;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
}
.crv-input {
    padding: 7px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 14px;
    background: #ffffff;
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
.crv-link {
    color: #2563eb;
    text-decoration: none;
    font-weight: 500;
}
.crv-link:hover {
    text-decoration: underline;
}
</style>
