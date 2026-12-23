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
    { key: 'order_number', label: 'Order #' },
    { key: 'client_name', label: 'Client' },
    { key: 'order_date', label: 'Order Date' },
    { key: 'total_formatted', label: 'Total' },
    { key: 'status', label: 'Status' },
    { key: 'actions', label: 'Action' },
];

function applyFilters() {
    router.get(
        '/account/orders',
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

function statusTone(value) {
    if (value === 'completed') return 'success';
    if (value === 'processing' || value === 'pending' || value === 'on-hold') return 'warning';
    if (value === 'canceled' || value === 'failed' || value === 'refunded') return 'danger';
    return 'neutral';
}
</script>

<template>
    <AppLayout title="Sales Orders">
        <template #actions>
            <a href="/account/estimates" class="crv-subnav-link">Estimates</a>
            <a href="/account/invoices" class="crv-subnav-link">Invoices</a>
            <a
                v-if="permissions.can_add"
                href="/account/orders/create"
                class="crv-btn-primary-link"
            >
                + Add Order
            </a>
        </template>

        <DataTable
            :columns="columns"
            :rows="orders.data ?? []"
            :pagination="orders"
            empty-text="No sales orders match the current filter."
        >
            <template #toolbar>
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search order number or client..."
                    class="crv-input"
                    @keyup.enter="applyFilters"
                />
                <select v-model="status" class="crv-select" @change="applyFilters">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="on-hold">On Hold</option>
                    <option value="processing">Processing</option>
                    <option value="completed">Completed</option>
                    <option value="canceled">Canceled</option>
                    <option value="refunded">Refunded</option>
                    <option value="failed">Failed</option>
                </select>
                <button type="button" class="crv-btn-primary" @click="applyFilters">Filter</button>
                <button type="button" class="crv-btn-secondary" @click="resetFilters">Reset</button>
            </template>

            <template #cell-order_number="{ row }">
                <a :href="`/account/orders/${row.id}`" class="crv-link">
                    {{ row.order_number }}
                </a>
            </template>

            <template #cell-status="{ row }">
                <StatusBadge
                    :label="row.status ?? 'pending'"
                    :tone="statusTone(row.status)"
                />
            </template>

            <template #cell-actions="{ row }">
                <a :href="`/account/orders/${row.id}`" class="crv-link">View</a>
            </template>
        </DataTable>
    </AppLayout>
</template>
