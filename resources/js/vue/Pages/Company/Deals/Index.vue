<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import DataTable from '@/Components/DataTable.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

const props = defineProps({
    deals: {
        type: Object,
        required: true,
    },
    stages: {
        type: Array,
        default: () => [],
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
const stageId = ref(props.filters.stage_id ?? '');

const columns = [
    { key: 'name', label: 'Deal' },
    { key: 'contact_name', label: 'Lead Contact' },
    { key: 'value_formatted', label: 'Value' },
    { key: 'close_date', label: 'Close Date' },
    { key: 'stage_name', label: 'Stage' },
    { key: 'actions', label: 'Action' },
];

function applyFilters() {
    router.get(
        '/account/deals',
        {
            search: search.value || undefined,
            stage_id: stageId.value || undefined,
        },
        { preserveState: true, replace: true }
    );
}

function resetFilters() {
    search.value = '';
    stageId.value = '';
    applyFilters();
}
</script>

<template>
    <AppLayout title="Deals">
        <template #actions>
            <a href="/account/lead-contact" class="crv-subnav-link">Lead Contacts</a>
            <a href="/account/leadboards" class="crv-subnav-link">Kanban Board</a>
            <a
                v-if="permissions.can_add"
                href="/account/deals/create"
                class="crv-btn-primary-link"
            >
                + Add Deal
            </a>
        </template>

        <DataTable
            :columns="columns"
            :rows="deals.data ?? []"
            :pagination="deals"
            empty-text="No deals match the current filter."
        >
            <template #toolbar>
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search deal name or lead contact..."
                    class="crv-input"
                    @keyup.enter="applyFilters"
                />
                <select v-model="stageId" class="crv-select" @change="applyFilters">
                    <option value="">All Stages</option>
                    <option v-for="stage in stages" :key="stage.id" :value="String(stage.id)">
                        {{ stage.name }}
                    </option>
                </select>
                <button type="button" class="crv-btn-primary" @click="applyFilters">Filter</button>
                <button type="button" class="crv-btn-secondary" @click="resetFilters">Reset</button>
            </template>

            <template #cell-name="{ row }">
                <a :href="`/account/deals/${row.id}`" class="crv-link">
                    {{ row.name }}
                </a>
            </template>

            <template #cell-stage_name="{ row }">
                <StatusBadge :label="row.stage_name ?? '--'" tone="info" />
            </template>

            <template #cell-actions="{ row }">
                <a :href="`/account/deals/${row.id}`" class="crv-link">View</a>
            </template>
        </DataTable>
    </AppLayout>
</template>
