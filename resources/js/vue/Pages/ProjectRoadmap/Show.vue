<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import DataTable from '@/Components/DataTable.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

defineProps({
    project: {
        type: Object,
        required: true,
    },
    milestoneChart: {
        type: Object,
        default: () => ({ labels: [], values: [] }),
    },
    taskChart: {
        type: Object,
        default: () => ({ labels: [], values: [] }),
    },
    members: {
        type: Array,
        default: () => [],
    },
});

const memberColumns = [
    { key: 'name', label: 'Member' },
    { key: 'assigned_tasks', label: 'Assigned' },
    { key: 'completed_tasks', label: 'Completed' },
    { key: 'late_tasks', label: 'Late' },
    { key: 'total_hours', label: 'Logged Hours' },
];
</script>

<template>
    <AppLayout :title="project.project_name ?? 'Project Roadmap'">
        <template #actions>
            <Link href="/account/projectroadmap" class="crv-back-link">Back to List</Link>
        </template>

        <div class="crv-grid">
            <div class="crv-stat-card">
                <div class="crv-stat-label">Status</div>
                <div class="crv-stat-value">
                    <StatusBadge :label="project.status ?? 'unknown'" tone="info" />
                </div>
            </div>
            <div class="crv-stat-card">
                <div class="crv-stat-label">Progress</div>
                <div class="crv-stat-value">{{ project.completion_percent ?? 0 }}%</div>
            </div>
            <div class="crv-stat-card">
                <div class="crv-stat-label">Milestones</div>
                <div class="crv-stat-value">
                    {{ milestoneChart.values?.[0] ?? 0 }} Complete / {{ milestoneChart.values?.[1] ?? 0 }} Incomplete
                </div>
            </div>
            <div class="crv-stat-card">
                <div class="crv-stat-label">Client</div>
                <div class="crv-stat-value">{{ project.client_name ?? '-' }}</div>
            </div>
        </div>

        <div v-if="taskChart.labels?.length" class="crv-section">
            <h2 class="crv-section-title">Tasks by Board Column</h2>
            <div class="crv-pill-grid">
                <div v-for="(label, idx) in taskChart.labels" :key="label" class="crv-pill-box">
                    <span class="crv-pill-label">{{ label }}</span>
                    <strong class="crv-pill-count">{{ taskChart.values?.[idx] ?? 0 }}</strong>
                </div>
            </div>
        </div>

        <div class="crv-section">
            <h2 class="crv-section-title">Team Workload &amp; Logged Hours</h2>
            <DataTable
                :columns="memberColumns"
                :rows="members"
                empty-text="No members assigned to this project."
            />
        </div>
    </AppLayout>
</template>

<style scoped>
.crv-back-link {
    padding: 6px 12px;
    background: #0f172a;
    color: #ffffff;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
}
.crv-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 16px;
    margin-bottom: 24px;
}
.crv-stat-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 16px;
}
.crv-stat-label {
    font-size: 12px;
    color: #64748b;
    margin-bottom: 6px;
    text-transform: uppercase;
    font-weight: 600;
}
.crv-stat-value {
    font-size: 18px;
    font-weight: 700;
    color: #0f172a;
}
.crv-section {
    margin-bottom: 24px;
}
.crv-section-title {
    font-size: 16px;
    font-weight: 600;
    margin: 0 0 12px;
    color: #1e293b;
}
.crv-pill-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 12px;
}
.crv-pill-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 12px 14px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.crv-pill-label {
    font-size: 13px;
    color: #475569;
}
.crv-pill-count {
    font-size: 16px;
    color: #0f172a;
}
</style>
