<script setup lang="ts">
import BaseBadge from '../atoms/BaseBadge.vue';
import BaseCard from '../atoms/BaseCard.vue';

type TableColumn = {
    key: string;
    label: string;
};

type TableRow = Record<
    string,
    string | number | null | { label: string; tone?: 'neutral' | 'success' | 'warning' }
>;

defineProps<{
    title: string;
    description: string;
    columns: TableColumn[];
    rows: TableRow[];
    actionsLabel?: string;
}>();
</script>

<template>
    <BaseCard>
        <div class="flex flex-col gap-2 border-b border-slate-200 pb-4">
            <h2 class="text-xl font-semibold text-slate-900">{{ title }}</h2>
            <p class="text-sm leading-6 text-slate-500">{{ description }}</p>
        </div>

        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead>
                    <tr>
                        <th
                            v-for="column in columns"
                            :key="column.key"
                            class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-[0.2em] text-slate-400"
                        >
                            {{ column.label }}
                        </th>
                        <th
                            v-if="$slots.actions"
                            class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-[0.2em] text-slate-400"
                        >
                            {{ actionsLabel ?? 'Actions' }}
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr v-for="(row, index) in rows" :key="index">
                        <td
                            v-for="column in columns"
                            :key="column.key"
                            class="px-4 py-4 text-sm text-slate-700"
                        >
                            <BaseBadge
                                v-if="
                                    typeof row[column.key] === 'object' &&
                                    row[column.key] !== null &&
                                    'label' in row[column.key]
                                "
                                :label="row[column.key].label"
                                :tone="row[column.key].tone"
                            />
                            <span v-else>{{ row[column.key] }}</span>
                        </td>
                        <td
                            v-if="$slots.actions"
                            class="px-4 py-4 text-sm text-slate-700"
                        >
                            <slot name="actions" :row="row" />
                        </td>
                    </tr>
                    <tr v-if="rows.length === 0">
                        <td
                            :colspan="columns.length + ($slots.actions ? 1 : 0)"
                            class="px-4 py-10 text-center text-sm text-slate-500"
                        >
                            No records found.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </BaseCard>
</template>
