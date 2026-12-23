<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import DataTable from '@/Components/DataTable.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

const props = defineProps({
    orders: {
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
const status = ref(props.filters.status ?? '');

const columns = [
    { key: 'id', label: 'Order #' },
    { key: 'output_product_name', label: 'Output Product (FG)' },
    { key: 'bom_label', label: 'BOM' },
    { key: 'planned_quantity', label: 'Planned Qty' },
    { key: 'fg_unit_type', label: 'Unit' },
    { key: 'status', label: 'Status' },
    { key: 'actions', label: 'Action' },
];

function applyFilters() {
    router.get(
        '/account/production/orders',
        {
            search: search.value || undefined,
            status: status.value || undefined,
        },
        { preserveState: true, replace: true }
    );
}

function resetFilters() {
    search.value = '';
    status.value = '';
    applyFilters();
}

function statusTone(val) {
    if (val === 'completed') return 'success';
    if (val === 'in_progress') return 'info';
    if (val === 'released') return 'warning';
    if (val === 'cancelled') return 'danger';
    return 'neutral';
}
</script>

<template>
    <AppLayout title="Production Orders">
        <template #actions>
            <a href="/account/production/boms" class="crv-subnav-link">BOMs</a>
            <a href="/account/production/batches" class="crv-subnav-link">Batches</a>
            <a
                v-if="permissions.can_add"
                href="/account/production/orders/create"
                class="crv-btn-primary-link"
            >
                + New Production Order
            </a>
        </template>

        <DataTable
            :columns="columns"
            :rows="orders.data ?? []"
            :pagination="orders"
            empty-text="No production orders match the current filter."
        >
            <template #toolbar>
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search order ID, product, or BOM..."
                    class="crv-input"
                    @keyup.enter="applyFilters"
                />
                <select v-model="status" class="crv-select" @change="applyFilters">
                    <option value="">All Statuses</option>
                    <option value="draft">Draft</option>
                    <option value="released">Released</option>
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
                <button type="button" class="crv-btn-primary" @click="applyFilters">Filter</button>
                <button type="button" class="crv-btn-secondary" @click="resetFilters">Reset</button>
            </template>

            <template #cell-id="{ row }">
                <a :href="`/account/production/orders/${row.id}`" class="crv-link">
                    #{{ row.id }}
                </a>
            </template>

            <template #cell-status="{ row }">
                <StatusBadge
                    :label="(row.status ?? 'draft').replace('_', ' ')"
                    :tone="statusTone(row.status)"
                />
            </template>

            <template #cell-actions="{ row }">
                <a :href="`/account/production/orders/${row.id}`" class="crv-link">View</a>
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
.crv-input,
.crv-select {
    padding: 7px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 14px;
    background: #ffffff;
}
.crv-input {
    min-width: 250px;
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
