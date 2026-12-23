<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import DataTable from '@/Components/DataTable.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

const props = defineProps({
    projects: {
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
    { key: 'project_short_code', label: 'Code' },
    { key: 'project_name', label: 'Project' },
    { key: 'client_name', label: 'Client' },
    { key: 'deadline', label: 'Deadline' },
    { key: 'completion_percent', label: 'Progress' },
    { key: 'status', label: 'Status' },
    { key: 'actions', label: 'Action' },
];

function applyFilters() {
    router.get(
        '/account/projects',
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
    if (value === 'finished') return 'success';
    if (value === 'in progress') return 'info';
    if (value === 'on hold' || value === 'not started') return 'warning';
    if (value === 'canceled') return 'danger';
    return 'neutral';
}
</script>

<template>
    <AppLayout title="Projects">
        <template #actions>
            <a href="/account/tasks" class="crv-subnav-link">Tasks</a>
            <a href="/account/timelogs" class="crv-subnav-link">Time Logs</a>
            <a
                v-if="permissions.can_add"
                href="/account/projects/create"
                class="crv-btn-primary-link"
            >
                + Add Project
            </a>
        </template>

        <DataTable
            :columns="columns"
            :rows="projects.data ?? []"
            :pagination="projects"
            empty-text="No projects match the current filter."
        >
            <template #toolbar>
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search project code, name, or client..."
                    class="crv-input"
                    @keyup.enter="applyFilters"
                />
                <select v-model="status" class="crv-select" @change="applyFilters">
                    <option value="">All Status</option>
                    <option value="in progress">In Progress</option>
                    <option value="not started">Not Started</option>
                    <option value="on hold">On Hold</option>
                    <option value="finished">Finished</option>
                    <option value="canceled">Canceled</option>
                </select>
                <button type="button" class="crv-btn-primary" @click="applyFilters">Filter</button>
                <button type="button" class="crv-btn-secondary" @click="resetFilters">Reset</button>
            </template>

            <template #cell-project_name="{ row }">
                <a :href="`/account/projects/${row.id}`" class="crv-link">
                    {{ row.project_name }}
                </a>
            </template>

            <template #cell-completion_percent="{ row }">
                <span>{{ row.completion_percent }}%</span>
            </template>

            <template #cell-status="{ row }">
                <StatusBadge
                    :label="row.status ?? 'not started'"
                    :tone="statusTone(row.status)"
                />
            </template>

            <template #cell-actions="{ row }">
                <a :href="`/account/projects/${row.id}`" class="crv-link">View</a>
            </template>
        </DataTable>
    </AppLayout>
</template>
