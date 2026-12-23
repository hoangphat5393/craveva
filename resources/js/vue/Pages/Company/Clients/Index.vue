<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import DataTable from '@/Components/DataTable.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

const props = defineProps({
    clients: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
    categories: {
        type: Array,
        default: () => [],
    },
    permissions: {
        type: Object,
        default: () => ({}),
    },
});

const search = ref(props.filters.search ?? '');
const status = ref(props.filters.status ?? '');
const categoryId = ref(props.filters.category_id ?? '');

const columns = [
    { key: 'client_code', label: 'Client Code' },
    { key: 'name', label: 'Name' },
    { key: 'company_name', label: 'Company' },
    { key: 'email', label: 'Email' },
    { key: 'mobile', label: 'Mobile' },
    { key: 'category_name', label: 'Category' },
    { key: 'pricing_tier_name', label: 'Pricing Tier' },
    { key: 'status', label: 'Status' },
    { key: 'actions', label: 'Action' },
];

function applyFilters() {
    router.get(
        '/account/clients',
        {
            search: search.value || undefined,
            status: status.value || undefined,
            category_id: categoryId.value || undefined,
        },
        { preserveState: true, replace: true }
    );
}

function resetFilters() {
    search.value = '';
    status.value = '';
    categoryId.value = '';
    applyFilters();
}
</script>

<template>
    <AppLayout title="Clients">
        <template #actions>
            <a
                v-if="permissions.can_add"
                href="/account/clients/create"
                class="crv-btn-primary-link"
            >
                + Add Client
            </a>
        </template>

        <DataTable
            :columns="columns"
            :rows="clients.data ?? []"
            :pagination="clients"
            empty-text="No clients match the current filter."
        >
            <template #toolbar>
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search name, company, code, email..."
                    class="crv-input"
                    @keyup.enter="applyFilters"
                />
                <select v-model="status" class="crv-select" @change="applyFilters">
                    <option value="">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="deactive">Inactive</option>
                </select>
                <select v-model="categoryId" class="crv-select" @change="applyFilters">
                    <option value="">All Categories</option>
                    <option v-for="cat in categories" :key="cat.id" :value="String(cat.id)">
                        {{ cat.category_name }}
                    </option>
                </select>
                <button type="button" class="crv-btn-primary" @click="applyFilters">Filter</button>
                <button type="button" class="crv-btn-secondary" @click="resetFilters">Reset</button>
            </template>

            <template #cell-name="{ row }">
                <a :href="`/account/clients/${row.id}`" class="crv-link">
                    {{ row.name }}
                </a>
            </template>

            <template #cell-status="{ row }">
                <StatusBadge
                    :label="row.status === 'active' ? 'Active' : 'Inactive'"
                    :tone="row.status === 'active' ? 'success' : 'danger'"
                />
            </template>

            <template #cell-actions="{ row }">
                <a :href="`/account/clients/${row.id}`" class="crv-link">View</a>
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
    min-width: 260px;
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
