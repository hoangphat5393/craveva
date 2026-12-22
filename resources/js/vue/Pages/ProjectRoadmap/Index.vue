<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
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
    statuses: {
        type: Array,
        default: () => [],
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
        '/account/projectroadmap',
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
    if (value === 'finished' || value === 'completed') return 'success';
    if (value === 'in progress') return 'info';
    if (value === 'on hold') return 'warning';
    if (value === 'canceled') return 'danger';
    return 'neutral';
}
</script>

<template>
    <AppLayout title="Project Roadmap">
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
                    placeholder="Search project name or code..."
                    class="crv-input"
                    @keyup.enter="applyFilters"
                />
                <select v-model="status" class="crv-select" @change="applyFilters">
                    <option value="">All Statuses</option>
                    <option v-for="s in statuses" :key="s.status_name" :value="s.status_name">
                        {{ s.status_name }}
                    </option>
                </select>
                <button type="button" class="crv-btn-primary" @click="applyFilters">Filter</button>
                <button type="button" class="crv-btn-secondary" @click="resetFilters">Reset</button>
            </template>

            <template #cell-project_name="{ row }">
                <Link :href="`/account/projectroadmap/${row.id}`" class="crv-link">
                    {{ row.project_name }}
                </Link>
            </template>

            <template #cell-completion_percent="{ row }">
                <div class="crv-progress-wrap">
                    <div class="crv-progress-bar">
                        <div class="crv-progress-fill" :style="{ width: `${row.completion_percent ?? 0}%` }" />
                    </div>
                    <span>{{ row.completion_percent ?? 0 }}%</span>
                </div>
            </template>

            <template #cell-status="{ row }">
                <StatusBadge :label="row.status ?? 'unknown'" :tone="statusTone(row.status)" />
            </template>

            <template #cell-actions="{ row }">
                <Link :href="`/account/projectroadmap/${row.id}`" class="crv-link">
                    View Roadmap
                </Link>
            </template>
        </DataTable>
    </AppLayout>
</template>

<style scoped>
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
.crv-progress-wrap {
    display: flex;
    align-items: center;
    gap: 8px;
}
.crv-progress-bar {
    width: 80px;
    height: 7px;
    background: #e2e8f0;
    border-radius: 999px;
    overflow: hidden;
}
.crv-progress-fill {
    height: 100%;
    background: #16a34a;
}
</style>
