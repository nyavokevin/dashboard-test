<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

import BaseCard from '../../components/atoms/BaseCard.vue';
import PageHero from '../../components/molecules/PageHero.vue';
import AppDashboardLayout from '../../templates/AppDashboardLayout.vue';

defineProps<{
    product: {
        id: number;
        name: string;
        description: string | null;
        price: string | number;
        created_at: string;
        updated_at: string;
    };
}>();

const fields = [
    { key: 'name', label: 'Name' },
    { key: 'description', label: 'Description' },
    { key: 'price', label: 'Price' },
    { key: 'created_at', label: 'Created At' },
    { key: 'updated_at', label: 'Updated At' },
] as const;
</script>

<template>
    <Head :title="`Product ${product.name}`" />

    <AppDashboardLayout title="Product Details">
        <template #hero>
            <PageHero
                eyebrow="Products"
                :title="product.name"
                description="Detailed product information presented with the same dashboard structure used across the application."
            />
        </template>

        <BaseCard>
            <div
                class="mb-8 flex flex-col gap-4 border-b border-slate-200 pb-6 sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">
                        Product Profile
                    </h2>
                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Review all saved details for this product record.
                    </p>
                </div>

                <Link
                    :href="`/products/${product.id}/edit`"
                    class="inline-flex items-center justify-center rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                >
                    Edit Product
                </Link>

                <Link
                    href="/products"
                    class="inline-flex items-center justify-center rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                >
                    Back to Products
                </Link>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div
                    v-for="field in fields"
                    :key="field.key"
                    class="rounded-2xl border border-slate-200 bg-slate-50 p-5"
                >
                    <p
                        class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400"
                    >
                        {{ field.label }}
                    </p>
                    <p class="mt-3 text-base font-medium text-slate-900">
                        {{ product[field.key] || '-' }}
                    </p>
                </div>
            </div>
        </BaseCard>
    </AppDashboardLayout>
</template>
