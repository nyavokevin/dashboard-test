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
    products: {
        id: number;
        name: string;
        description: string;
        price: string;
        created_at: string;
    }[];
}>();

const columns = [
    { key: 'name', label: 'Name' },
    { key: 'description', label: 'Description' },
    { key: 'price', label: 'Price' },
    { key: 'created_at', label: 'Created' },
];
</script>

<template>
    <Head title="Products" />

    <AppDashboardLayout title="Products">
        <template #hero>
            <PageHero
                eyebrow="Resource"
                title="Products"
                description="A product catalog screen that uses the same atomic structure while focusing on pricing and item descriptions."
            />
        </template>

        <StatsGrid :stats="stats" />

        <ResourceTable
            title="Product Catalog"
            description="Review your product list, descriptions, and pricing in one place."
            :columns="columns"
            :rows="products"
        />
    </AppDashboardLayout>
</template>
