<script setup lang="ts">
import { reactive } from 'vue';
import { Head, router } from '@inertiajs/vue3';

import BaseCard from '../../components/atoms/BaseCard.vue';
import PageHero from '../../components/molecules/PageHero.vue';
import AppDashboardLayout from '../../templates/AppDashboardLayout.vue';

const props = defineProps<{
    stockProduits: {
        id: number;
        product: string;
        quantity: number;
    }[];
}>();

const quantities = reactive<Record<number, number>>(
    Object.fromEntries(
        props.stockProduits.map((item) => [item.id, item.quantity]),
    ),
);

const saveQuantity = (id: number, product: string) => {
    const quantity = Number(quantities[id]);

    if (!Number.isInteger(quantity) || quantity < 0) {
        window.alert('Quantity must be a whole number greater than or equal to 0.');
        return;
    }

    const confirmed = window.confirm(
        `Update stock quantity for "${product}" to ${quantity}?`,
    );

    if (!confirmed) {
        return;
    }

    router.patch(`/stock-produits/${id}`, {
        quantity,
    });
};
</script>

<template>
    <Head title="Stock Management" />

    <AppDashboardLayout title="Stock Management">
        <template #hero>
            <PageHero
                eyebrow="Stock"
                title="Stock Management"
                description="Update stock quantities directly in the table. Each row loads the product name and current quantity from your stock records."
            />
        </template>

        <BaseCard>
            <div class="mb-6 border-b border-slate-200 pb-4">
                <h2 class="text-xl font-semibold text-slate-900">
                    Editable Stock Table
                </h2>
                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Edit the quantity in any row, then confirm the update before it is sent to the controller.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead>
                        <tr>
                            <th
                                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-[0.2em] text-slate-400"
                            >
                                Product
                            </th>
                            <th
                                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-[0.2em] text-slate-400"
                            >
                                Quantity
                            </th>
                            <th
                                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-[0.2em] text-slate-400"
                            >
                                Action
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="item in stockProduits" :key="item.id">
                            <td class="px-4 py-4 text-sm font-medium text-slate-900">
                                {{ item.product }}
                            </td>
                            <td class="px-4 py-4">
                                <input
                                    v-model.number="quantities[item.id]"
                                    type="number"
                                    min="0"
                                    class="w-28 rounded-md border border-slate-300 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-emerald-600 focus:outline-none"
                                />
                            </td>
                            <td class="px-4 py-4">
                                <button
                                    type="button"
                                    class="rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-500"
                                    @click="saveQuantity(item.id, item.product)"
                                >
                                    Update
                                </button>
                            </td>
                        </tr>
                        <tr v-if="stockProduits.length === 0">
                            <td
                                colspan="3"
                                class="px-4 py-10 text-center text-sm text-slate-500"
                            >
                                No stock records found.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </BaseCard>
    </AppDashboardLayout>
</template>
