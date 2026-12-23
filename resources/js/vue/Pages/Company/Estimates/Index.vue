<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import DataTable from '@/Components/DataTable.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

const props = defineProps({
    estimates: {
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
    { key: 'estimate_number', label: 'Estimate #' },
    { key: 'client_name', label: 'Client' },
    { key: 'valid_till', label: 'Valid Till' },
    { key: 'total_formatted', label: 'Total' },
    { key: 'status', label: 'Status' },
    { key: 'actions', label: 'Action' },
];

function applyFilters() {
    router.get(
        '/account/estimates',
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
    if (value === 'accepted') return 'success';
    if (value === 'waiting' || value === 'sent' || value === 'draft') return 'warning';
    if (value === 'declined' || value === 'canceled') return 'danger';
    return 'neutral';
}
</script>

<template>
    <AppLayout title="Estimates">
        <template #actions>
            <a href="/account/proposals" class="crv-subnav-link">Proposals</a>
            <a href="/account/orders" class="crv-subnav-link">Sales Orders</a>
            <a
                v-if="permissions.can_add"
                href="/account/estimates/create"
                class="crv-btn-primary-link"
            >
                + Create Estimate
            </a>
        </template>

        <DataTable
            :columns="columns"
            :rows="estimates.data ?? []"
            :pagination="estimates"
            empty-text="No estimates match the current filter."
        >
            <template #toolbar>
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search estimate number or client..."
                    class="crv-input"
                    @keyup.enter="applyFilters"
                />
                <select v-model="status" class="crv-select" @change="applyFilters">
                    <option value="">All Status</option>
                    <option value="waiting">Waiting</option>
                    <option value="sent">Sent</option>
                    <option value="accepted">Accepted</option>
                    <option value="declined">Declined</option>
                    <option value="draft">Draft</option>
                    <option value="canceled">Canceled</option>
                </select>
                <button type="button" class="crv-btn-primary" @click="applyFilters">Filter</button>
                <button type="button" class="crv-btn-secondary" @click="resetFilters">Reset</button>
            </template>

            <template #cell-estimate_number="{ row }">
                <a :href="`/account/estimates/${row.id}`" class="crv-link">
                    {{ row.estimate_number }}
                </a>
            </template>

            <template #cell-status="{ row }">
                <StatusBadge
                    :label="row.status ?? 'waiting'"
                    :tone="statusTone(row.status)"
                />
            </template>

            <template #cell-actions="{ row }">
                <a :href="`/account/estimates/${row.id}`" class="crv-link">View</a>
            </template>
        </DataTable>
    </AppLayout>
</template>
