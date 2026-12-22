<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    columns: {
        type: Array,
        required: true,
    },
    rows: {
        type: Array,
        required: true,
    },
    pagination: {
        type: Object,
        default: null,
    },
    emptyText: {
        type: String,
        default: 'No records found.',
    },
});
</script>

<template>
    <div class="crv-card">
        <div v-if="$slots.toolbar" class="crv-toolbar">
            <slot name="toolbar" />
        </div>

        <div class="crv-table-wrap">
            <table class="crv-table">
                <thead>
                    <tr>
                        <th v-for="col in columns" :key="col.key">
                            {{ col.label }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-if="rows.length === 0">
                        <td :colspan="columns.length" class="crv-empty">
                            {{ emptyText }}
                        </td>
                    </tr>
                    <tr v-for="(row, idx) in rows" :key="row.id ?? idx">
                        <td v-for="col in columns" :key="col.key">
                            <slot :name="`cell-${col.key}`" :row="row">
                                {{ row[col.key] ?? '-' }}
                            </slot>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="pagination && pagination.links?.length > 3" class="crv-pagination">
            <span class="crv-page-info">
                Showing {{ pagination.from ?? 0 }}–{{ pagination.to ?? 0 }} of {{ pagination.total ?? 0 }}
            </span>
            <div class="crv-page-links">
                <template v-for="(link, idx) in pagination.links" :key="idx">
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        class="crv-page-link"
                        :class="{ 'is-active': link.active }"
                        preserve-scroll
                    >
                        <span v-html="link.label" />
                    </Link>
                    <span v-else class="crv-page-link is-disabled" v-html="link.label" />
                </template>
            </div>
        </div>
    </div>
</template>

<style scoped>
.crv-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    overflow: hidden;
}
.crv-toolbar {
    padding: 14px 16px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
}
.crv-table-wrap {
    overflow-x: auto;
}
.crv-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}
.crv-table th {
    text-align: left;
    padding: 11px 16px;
    background: #f8fafc;
    color: #475569;
    font-weight: 600;
    border-bottom: 1px solid #e2e8f0;
    white-space: nowrap;
}
.crv-table td {
    padding: 12px 16px;
    border-bottom: 1px solid #f1f5f9;
    color: #1e293b;
}
.crv-table tbody tr:hover {
    background: #f8fafc;
}
.crv-empty {
    text-align: center;
    color: #64748b;
    padding: 28px 16px;
}
.crv-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    border-top: 1px solid #e2e8f0;
    gap: 12px;
    flex-wrap: wrap;
}
.crv-page-info {
    font-size: 13px;
    color: #64748b;
}
.crv-page-links {
    display: flex;
    gap: 4px;
    flex-wrap: wrap;
}
.crv-page-link {
    padding: 5px 10px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 13px;
    color: #334155;
    text-decoration: none;
}
.crv-page-link.is-active {
    background: #0f172a;
    color: #ffffff;
    border-color: #0f172a;
}
.crv-page-link.is-disabled {
    color: #94a3b8;
    background: #f8fafc;
}
</style>
