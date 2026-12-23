<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import DataTable from '@/Components/DataTable.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

const props = defineProps({
    invoices: {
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
    { key: 'invoice_number', label: 'Invoice #' },
    { key: 'client_name', label: 'Client' },
    { key: 'issue_date', label: 'Issue Date' },
    { key: 'due_date', label: 'Due Date' },
    { key: 'total_formatted', label: 'Total' },
    { key: 'status', label: 'Status' },
    { key: 'actions', label: 'Action' },
];

function applyFilters() {
    router.get(
        '/account/invoices',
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
    if (value === 'paid') return 'success';
    if (value === 'partial' || value === 'pending-confirmation') return 'warning';
    if (value === 'unpaid' || value === 'canceled') return 'danger';
    return 'neutral';
}
</script>

<template>
    <AppLayout title="Invoices">
        <template #actions>
            <a href="/account/orders" class="crv-subnav-link">Sales Orders</a>
            <a href="/account/payments" class="crv-subnav-link">Payments</a>
            <a href="/account/creditnotes" class="crv-subnav-link">Credit Notes</a>
            <a
                v-if="permissions.can_add"
                href="/account/invoices/create"
                class="crv-btn-primary-link"
            >
                + Create Invoice
            </a>
        </template>

        <DataTable
            :columns="columns"
            :rows="invoices.data ?? []"
            :pagination="invoices"
            empty-text="No invoices match the current filter."
        >
            <template #toolbar>
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search invoice number or client..."
                    class="crv-input"
                    @keyup.enter="applyFilters"
                />
                <select v-model="status" class="crv-select" @change="applyFilters">
                    <option value="">All Status</option>
                    <option value="paid">Paid</option>
                    <option value="unpaid">Unpaid</option>
                    <option value="partial">Partial</option>
                    <option value="draft">Draft</option>
                    <option value="canceled">Canceled</option>
                    <option value="pending-confirmation">Pending Confirmation</option>
                </select>
                <button type="button" class="crv-btn-primary" @click="applyFilters">Filter</button>
                <button type="button" class="crv-btn-secondary" @click="resetFilters">Reset</button>
            </template>

            <template #cell-invoice_number="{ row }">
                <a :href="`/account/invoices/${row.id}`" class="crv-link">
                    {{ row.invoice_number }}
                </a>
            </template>

            <template #cell-status="{ row }">
                <StatusBadge
                    :label="row.status ?? 'unpaid'"
                    :tone="statusTone(row.status)"
                />
            </template>

            <template #cell-actions="{ row }">
                <a :href="`/account/invoices/${row.id}`" class="crv-link">View</a>
            </template>
        </DataTable>
    </AppLayout>
</template>
