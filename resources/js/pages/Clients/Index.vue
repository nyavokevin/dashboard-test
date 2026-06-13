<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';

import PageHero from '../../components/molecules/PageHero.vue';
import ResourceTable from '../../components/organisms/ResourceTable.vue';
import StatsGrid from '../../components/organisms/StatsGrid.vue';
import AppDashboardLayout from '../../templates/AppDashboardLayout.vue';

defineProps<{
    clients: {
        data: {
            id: number;
            fullname: string;
            email: string;
            phone: string | null;
            city: string | null;
            created_at: string;
        }[];
        links?: {
            first: string | null;
            last: string | null;
            prev: string | null;
            next: string | null;
        };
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
    { key: 'fullname', label: 'Full Name' },
    { key: 'email', label: 'Email' },
    { key: 'phone', label: 'Phone' },
    { key: 'city', label: 'City' },
    { key: 'created_at', label: 'Created' },
];

const deleteClient = (id: number, name: string) => {
    const confirmed = window.confirm(
        `Delete client "${name}"? This action cannot be undone.`,
    );

    if (!confirmed) {
        return;
    }

    router.delete(`/clients/${id}`);
};
</script>

<template>
    <Head title="Clients" />

    <AppDashboardLayout title="Clients">
        <template #hero>
            <PageHero
                eyebrow="Resource"
                title="Clients"
                description="A clean customer overview page built with reusable atomic components and real data from the clients table."
            />
        </template>

       <div class="flex flex-col gap-4 md:flex-row">

        <Link href="/clients/create">
            <button
                type="button"
                class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
            >
                Add Client
            </button>
        </Link>
       </div>

        <ResourceTable
            title="Client Directory"
            description="Browse recent client records and key contact details."
            :columns="columns"
            :rows="clients.data"
            actions-label="Actions"
        >
            <template #actions="{ row }">
                <div class="flex items-center gap-2">
                    <Link
                        :href="`/clients/${row.id}`"
                        class="rounded-md border border-slate-300 px-3 py-1.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                    >
                        Details
                    </Link>
                    <button
                        type="button"
                        class="rounded-md border border-red-300 px-3 py-1.5 text-sm font-medium text-red-700 transition hover:bg-red-50"
                        @click="deleteClient(Number(row.id), String(row.fullname))"
                    >
                        Delete
                    </button>
                </div>
            </template>
        </ResourceTable>

        <div class="flex flex-wrap items-center gap-2">
            <Link
                v-for="link in clients.meta.links"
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
