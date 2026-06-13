<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

import PageHero from '../components/molecules/PageHero.vue';
import ResourceTable from '../components/organisms/ResourceTable.vue';
import StatsGrid from '../components/organisms/StatsGrid.vue';
import AppDashboardLayout from '../templates/AppDashboardLayout.vue';

defineProps<{
    stats: {
        label: string;
        value: string;
        hint: string;
    }[];
    stockProduits: {
        id: number;
        product: string;
        price: string;
        quantity: number;
        status: string;
        created_at: string;
    }[];
}>();

const columns = [
    { key: 'product', label: 'Product' },
    { key: 'price', label: 'Price' },
    { key: 'quantity', label: 'Quantity' },
    { key: 'status', label: 'Status' },
    { key: 'created_at', label: 'Created' },
];
</script>

<template>
    <Head title="Stock Produits" />

    <AppDashboardLayout title="Stock Produits">
        <template #hero>
            <PageHero
                eyebrow="Resource"
                title="StockProduit"
                description="Inventory visibility with reusable dashboard sections and a status-aware stock table."
            />
        </template>

        <StatsGrid :stats="stats" />

        <ResourceTable
            title="Inventory Snapshot"
            description="Monitor each linked product, its price, current quantity, and stock health."
            :columns="columns"
            :rows="
                stockProduits.map((item) => ({
                    ...item,
                    status: {
                        label: item.status,
                        tone: item.status === 'Low' ? 'warning' : 'success',
                    },
                }))
            "
        />
    </AppDashboardLayout>
</template>
