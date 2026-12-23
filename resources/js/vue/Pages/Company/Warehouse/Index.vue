<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import DataTable from '@/Components/DataTable.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

const props = defineProps({
    warehouses: {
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
    { key: 'name', label: 'Warehouse' },
    { key: 'code', label: 'Code' },
    { key: 'warehouse_type', label: 'Type' },
    { key: 'address', label: 'Address' },
    { key: 'stocks_count', label: 'SKUs' },
    { key: 'status', label: 'Status' },
    { key: 'actions', label: 'Action' },
];

function applyFilters() {
    router.get(
        '/account/warehouse',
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
</script>

<template>
    <AppLayout title="Warehouses">
        <template #actions>
            <a href="/account/purchase-inventory" class="crv-subnav-link">Inventory</a>
            <a href="/account/stock-transfers" class="crv-subnav-link">Transfers</a>
            <a
                v-if="permissions.can_add"
                href="/account/warehouse/create"
                class="crv-btn-primary-link"
            >
                + Add Warehouse
            </a>
        </template>

        <DataTable
            :columns="columns"
            :rows="warehouses.data ?? []"
            :pagination="warehouses"
            empty-text="No warehouses match the current filter."
        >
            <template #toolbar>
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search warehouse name, code, or address..."
                    class="crv-input"
                    @keyup.enter="applyFilters"
                />
                <select v-model="status" class="crv-select" @change="applyFilters">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
                <button type="button" class="crv-btn-primary" @click="applyFilters">Filter</button>
                <button type="button" class="crv-btn-secondary" @click="resetFilters">Reset</button>
            </template>

            <template #cell-name="{ row }">
                <a :href="`/account/warehouse/${row.id}`" class="crv-link">
                    {{ row.name }}
                </a>
                <StatusBadge
                    v-if="row.is_default"
                    label="Default"
                    tone="info"
                    style="margin-left: 6px"
                />
            </template>

            <template #cell-status="{ row }">
                <StatusBadge
                    :label="row.status ?? 'active'"
                    :tone="row.status === 'active' ? 'success' : 'neutral'"
                />
            </template>

            <template #cell-actions="{ row }">
                <a :href="`/account/warehouse/${row.id}`" class="crv-link">View</a>
                <a
                    v-if="permissions.can_edit"
                    :href="`/account/warehouse/${row.id}/edit`"
                    class="crv-link"
                    style="margin-left: 10px"
                >
                    Edit
                </a>
            </template>
        </DataTable>
    </AppLayout>
</template>
