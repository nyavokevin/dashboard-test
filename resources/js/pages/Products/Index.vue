<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';

import PageHero from '../../components/molecules/PageHero.vue';
import ResourceTable from '../../components/organisms/ResourceTable.vue';
import AppDashboardLayout from '../../templates/AppDashboardLayout.vue';

defineProps<{
    products: {
        data: {
            id: number;
            name: string;
            description: string | null;
            price: string | number;
            created_at: string;
        }[];
        meta: {
            current_page: number;
            last_page: number;
            links: {
                url: string | null;
                label: string;
                active: boolean;
            }[];
        };
    };
}>();

const columns = [
    { key: 'name', label: 'Name' },
    { key: 'description', label: 'Description' },
    { key: 'price', label: 'Price' },
    { key: 'created_at', label: 'Created' },
];

const deleteProduct = (id: number, name: string) => {
    const confirmed = window.confirm(
        `Delete product "${name}"? This action cannot be undone.`,
    );

    if (!confirmed) {
        return;
    }

    router.delete(`/products/${id}`);
};
</script>

<template>
    <Head title="Products" />

    <AppDashboardLayout title="Products">
        <template #hero>
            <PageHero
                eyebrow="Resource"
                title="Products"
                description="A clean product overview page built with the same atomic dashboard structure as clients."
            />
        </template>

        <div class="flex flex-col gap-4 md:flex-row">
            <Link href="/products/create">
                <button
                    type="button"
                    class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                >
                    Add Product
                </button>
            </Link>
        </div>

        <ResourceTable
            title="Product Catalog"
            description="Browse product records, descriptions, and pricing."
            :columns="columns"
            :rows="products.data"
            actions-label="Actions"
        >
            <template #actions="{ row }">
                <div class="flex items-center gap-2">
                    <Link
                        :href="`/products/${row.id}`"
                        class="rounded-md border border-slate-300 px-3 py-1.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                    >
                        Details
                    </Link>
                    <button
                        type="button"
                        class="rounded-md border border-red-300 px-3 py-1.5 text-sm font-medium text-red-700 transition hover:bg-red-50"
                        @click="deleteProduct(Number(row.id), String(row.name))"
                    >
                        Delete
                    </button>
                </div>
            </template>
        </ResourceTable>

        <div class="flex flex-wrap items-center gap-2">
            <Link
                v-for="link in products.meta.links"
                :key="link.label"
                :href="link.url ?? ''"
                :disabled="!link.url"
                class="rounded-md border px-3 py-2 text-sm transition"
                :class="
                    link.active
                        ? 'border-emerald-600 bg-emerald-600 text-white'
                        : link.url
                          ? 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50'
                          : 'cursor-not-allowed border-slate-200 bg-slate-100 text-slate-400'
                "
                v-html="link.label"
            />
        </div>
    </AppDashboardLayout>
</template>
