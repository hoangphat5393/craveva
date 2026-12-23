<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import DataTable from '@/Components/DataTable.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

const props = defineProps({
    tasks: {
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
const priority = ref(props.filters.priority ?? '');

const columns = [
    { key: 'task_short_code', label: 'Code' },
    { key: 'heading', label: 'Task' },
    { key: 'project_name', label: 'Project' },
    { key: 'due_date', label: 'Due Date' },
    { key: 'priority', label: 'Priority' },
    { key: 'board_column', label: 'Status' },
    { key: 'actions', label: 'Action' },
];

function applyFilters() {
    router.get(
        '/account/tasks',
        {
            search: search.value || undefined,
            priority: priority.value || undefined,
        },
        { preserveState: true, replace: true }
    );
}

function resetFilters() {
    search.value = '';
    priority.value = '';
    applyFilters();
}

function priorityTone(value) {
    if (value === 'high') return 'danger';
    if (value === 'medium') return 'warning';
    return 'neutral';
}
</script>

<template>
    <AppLayout title="Tasks">
        <template #actions>
            <a href="/account/taskboards" class="crv-subnav-link">Task Board</a>
            <a href="/account/projects" class="crv-subnav-link">Projects</a>
            <a
                v-if="permissions.can_add"
                href="/account/tasks/create"
                class="crv-btn-primary-link"
            >
                + Add Task
            </a>
        </template>

        <DataTable
            :columns="columns"
            :rows="tasks.data ?? []"
            :pagination="tasks"
            empty-text="No tasks match the current filter."
        >
            <template #toolbar>
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search task code, title, or project..."
                    class="crv-input"
                    @keyup.enter="applyFilters"
                />
                <select v-model="priority" class="crv-select" @change="applyFilters">
                    <option value="">All Priority</option>
                    <option value="high">High</option>
                    <option value="medium">Medium</option>
                    <option value="low">Low</option>
                </select>
                <button type="button" class="crv-btn-primary" @click="applyFilters">Filter</button>
                <button type="button" class="crv-btn-secondary" @click="resetFilters">Reset</button>
            </template>

            <template #cell-heading="{ row }">
                <a :href="`/account/tasks/${row.id}`" class="crv-link">
                    {{ row.heading }}
                </a>
            </template>

            <template #cell-priority="{ row }">
                <StatusBadge
                    :label="row.priority ?? 'medium'"
                    :tone="priorityTone(row.priority)"
                />
            </template>

            <template #cell-board_column="{ row }">
                <StatusBadge :label="row.board_column ?? '--'" tone="info" />
            </template>

            <template #cell-actions="{ row }">
                <a :href="`/account/tasks/${row.id}`" class="crv-link">View</a>
            </template>
        </DataTable>
    </AppLayout>
</template>
