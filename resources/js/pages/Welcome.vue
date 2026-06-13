<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

import BaseCard from '../components/atoms/BaseCard.vue';
import PageHero from '../components/molecules/PageHero.vue';
import AppDashboardLayout from '../templates/AppDashboardLayout.vue';
</script>

<template>
    <Head title="Welcome" />

    <AppDashboardLayout title="Welcome">
        <template #hero>
            <PageHero
                eyebrow="Inventory App"
                title="Atomic dashboard for clients, products, and stock"
                description="Use the sidebar to move between the three resource pages. Each page is built from reusable atoms, molecules, organisms, and a shared dashboard template."
            />
        </template>

        <div class="grid gap-4 md:grid-cols-3">
            <BaseCard>
                <h2 class="text-lg font-semibold text-slate-900">Clients</h2>
                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Track contact information, cities, and account coverage.
                </p>
            </BaseCard>

            <BaseCard>
                <h2 class="text-lg font-semibold text-slate-900">Products</h2>
                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Manage your catalog with pricing and descriptions.
                </p>
            </BaseCard>

            <BaseCard>
                <h2 class="text-lg font-semibold text-slate-900">
                    StockProduit
                </h2>
                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Monitor quantities and identify low-stock items quickly.
                </p>
            </BaseCard>
        </div>
    </AppDashboardLayout>
</template>
