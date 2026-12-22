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
const billedStatus = ref(props.filters.billed_status ?? '');
const deliveryStatus = ref(props.filters.delivery_status ?? '');

const columns = [
    { key: 'purchase_order_number', label: 'PO #' },
    { key: 'vendor_name', label: 'Vendor' },
    { key: 'purchase_date', label: 'PO Date' },
    { key: 'expected_delivery_date', label: 'Expected Delivery' },
    { key: 'total_formatted', label: 'Total' },
    { key: 'billed_status', label: 'Billed' },
    { key: 'delivery_status', label: 'Delivery' },
    { key: 'actions', label: 'Action' },
];

function applyFilters() {
    router.get(
        '/account/purchase-order',
        {
            search: search.value || undefined,
            billed_status: billedStatus.value || undefined,
            delivery_status: deliveryStatus.value || undefined,
        },
        { preserveState: true, replace: true }
    );
}

function resetFilters() {
    search.value = '';
    billedStatus.value = '';
    deliveryStatus.value = '';
    applyFilters();
}

function deliveryTone(status) {
    if (status === 'delivered') return 'success';
    if (status === 'in_transaction') return 'warning';
    if (status === 'delivery_failed') return 'danger';
    return 'neutral';
}
</script>

<template>
    <AppLayout title="Purchase Orders">
        <template #actions>
            <a href="/account/grn" class="crv-subnav-link">GRN (Inbound)</a>
            <a href="/account/sales-do" class="crv-subnav-link">Sales DO</a>
            <a href="/account/vendors" class="crv-subnav-link">Vendors</a>
            <a
                v-if="permissions.can_add"
                href="/account/purchase-order/create"
                class="crv-btn-primary-link"
            >
                + Create PO
            </a>
        </template>

        <DataTable
            :columns="columns"
            :rows="orders.data ?? []"
            :pagination="orders"
            empty-text="No purchase orders match the current filter."
        >
            <template #toolbar>
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search PO number or vendor..."
                    class="crv-input"
                    @keyup.enter="applyFilters"
                />
                <select v-model="billedStatus" class="crv-select" @change="applyFilters">
                    <option value="">All Billed Status</option>
                    <option value="billed">Billed</option>
                    <option value="unbilled">Unbilled</option>
                </select>
                <select v-model="deliveryStatus" class="crv-select" @change="applyFilters">
                    <option value="">All Delivery Status</option>
                    <option value="not_started">Not Started</option>
                    <option value="in_transaction">In Transaction</option>
                    <option value="delivered">Delivered</option>
                    <option value="delivery_failed">Delivery Failed</option>
                </select>
                <button type="button" class="crv-btn-primary" @click="applyFilters">Filter</button>
                <button type="button" class="crv-btn-secondary" @click="resetFilters">Reset</button>
            </template>

            <template #cell-purchase_order_number="{ row }">
                <a :href="`/account/purchase-order/${row.id}`" class="crv-link">
                    {{ row.purchase_order_number }}
                </a>
            </template>

            <template #cell-billed_status="{ row }">
                <StatusBadge
                    :label="row.billed_status ?? 'unbilled'"
                    :tone="row.billed_status === 'billed' ? 'success' : 'warning'"
                />
            </template>

            <template #cell-delivery_status="{ row }">
                <StatusBadge
                    :label="(row.delivery_status ?? 'not_started').replace('_', ' ')"
                    :tone="deliveryTone(row.delivery_status)"
                />
            </template>

            <template #cell-actions="{ row }">
                <a :href="`/account/purchase-order/${row.id}`" class="crv-link">View</a>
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
