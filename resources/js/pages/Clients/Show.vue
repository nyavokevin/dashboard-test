<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

import BaseCard from '../../components/atoms/BaseCard.vue';
import PageHero from '../../components/molecules/PageHero.vue';
import AppDashboardLayout from '../../templates/AppDashboardLayout.vue';

defineProps<{
    client: {
        id: number;
        fullname: string;
        email: string;
        phone: string | null;
        address: string | null;
        city: string | null;
        created_at: string;
        updated_at: string;
    };
}>();

const fields = [
    { key: 'fullname', label: 'Full Name' },
    { key: 'email', label: 'Email' },
    { key: 'phone', label: 'Phone' },
    { key: 'address', label: 'Address' },
    { key: 'city', label: 'City' },
    { key: 'created_at', label: 'Created At' },
    { key: 'updated_at', label: 'Updated At' },
] as const;
</script>

<template>
    <Head :title="`Client ${client.fullname}`" />

    <AppDashboardLayout title="Client Details">
        <template #hero>
            <PageHero
                eyebrow="Clients"
                :title="client.fullname"
                description="Detailed client information presented with the same dashboard structure used across the application."
            />
        </template>

        <BaseCard>
            <div
                class="mb-8 flex flex-col gap-4 border-b border-slate-200 pb-6 sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">
                        Client Profile
                    </h2>
                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Review all saved details for this client record.
                    </p>
                </div>

                <Link
                    :href="`/clients/${client.id}/edit`"
                    class="inline-flex items-center justify-center rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                >
                    Edit Client
                </Link>

                <Link
                    href="/clients"
                    class="inline-flex items-center justify-center rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                >
                    Back to Clients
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
                        {{ client[field.key] || '-' }}
                    </p>
                </div>
            </div>
        </BaseCard>
    </AppDashboardLayout>
</template>
