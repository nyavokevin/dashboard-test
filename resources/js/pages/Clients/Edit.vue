<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';

import BaseCard from '../../components/atoms/BaseCard.vue';
import PageHero from '../../components/molecules/PageHero.vue';
import AppDashboardLayout from '../../templates/AppDashboardLayout.vue';

const props = defineProps<{
    client: {
        id: number;
        fullname: string;
        email: string;
        phone: string | null;
        address: string | null;
        city: string | null;
    };
}>();

const form = useForm({
    fullname: props.client.fullname ?? '',
    email: props.client.email ?? '',
    phone: props.client.phone ?? '',
    address: props.client.address ?? '',
    city: props.client.city ?? '',
});

const submit = () => {
    form.patch(`/clients/${props.client.id}`);
};
</script>

<template>
    <Head :title="`Edit ${client.fullname}`" />

    <AppDashboardLayout title="Edit Client">
        <template #hero>
            <PageHero
                eyebrow="Clients"
                :title="`Edit ${client.fullname}`"
                description="Update the client information and save the changes to your database."
            />
        </template>

        <BaseCard>
            <div
                class="mb-8 flex flex-col gap-4 border-b border-slate-200 pb-6 sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">
                        Edit Client Information
                    </h2>
                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Modify the existing client attributes, then save your changes.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <Link
                        :href="`/clients/${client.id}`"
                        class="inline-flex items-center justify-center rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                    >
                        Back to Details
                    </Link>

                    <Link
                        href="/clients"
                        class="inline-flex items-center justify-center rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                    >
                        Back to Clients
                    </Link>
                </div>
            </div>

            <form class="mx-auto max-w-3xl" @submit.prevent="submit">
                <div class="relative z-0 mb-6 w-full group">
                    <input
                        id="fullname"
                        v-model="form.fullname"
                        type="text"
                        name="fullname"
                        class="peer block w-full appearance-none border-0 border-b-2 border-slate-300 bg-transparent px-0 py-2.5 text-sm text-slate-900 focus:border-emerald-600 focus:outline-none focus:ring-0"
                        placeholder=" "
                        required
                    />
                    <label
                        for="fullname"
                        class="absolute top-3 -z-10 origin-[0] -translate-y-6 scale-75 transform text-sm text-slate-500 duration-300 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 peer-focus:start-0 peer-focus:-translate-y-6 peer-focus:scale-75 peer-focus:text-emerald-600"
                    >
                        Full name
                    </label>
                    <p v-if="form.errors.fullname" class="mt-2 text-sm text-red-600">
                        {{ form.errors.fullname }}
                    </p>
                </div>

                <div class="relative z-0 mb-6 w-full group">
                    <input
                        id="email"
                        v-model="form.email"
                        type="email"
                        name="email"
                        class="peer block w-full appearance-none border-0 border-b-2 border-slate-300 bg-transparent px-0 py-2.5 text-sm text-slate-900 focus:border-emerald-600 focus:outline-none focus:ring-0"
                        placeholder=" "
                        required
                    />
                    <label
                        for="email"
                        class="absolute top-3 -z-10 origin-[0] -translate-y-6 scale-75 transform text-sm text-slate-500 duration-300 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 peer-focus:start-0 peer-focus:-translate-y-6 peer-focus:scale-75 peer-focus:text-emerald-600"
                    >
                        Email address
                    </label>
                    <p v-if="form.errors.email" class="mt-2 text-sm text-red-600">
                        {{ form.errors.email }}
                    </p>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <div class="relative z-0 mb-6 w-full group">
                        <input
                            id="phone"
                            v-model="form.phone"
                            type="tel"
                            name="phone"
                            class="peer block w-full appearance-none border-0 border-b-2 border-slate-300 bg-transparent px-0 py-2.5 text-sm text-slate-900 focus:border-emerald-600 focus:outline-none focus:ring-0"
                            placeholder=" "
                        />
                        <label
                            for="phone"
                            class="absolute top-3 -z-10 origin-[0] -translate-y-6 scale-75 transform text-sm text-slate-500 duration-300 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 peer-focus:start-0 peer-focus:-translate-y-6 peer-focus:scale-75 peer-focus:text-emerald-600"
                        >
                            Phone number
                        </label>
                        <p v-if="form.errors.phone" class="mt-2 text-sm text-red-600">
                            {{ form.errors.phone }}
                        </p>
                    </div>

                    <div class="relative z-0 mb-6 w-full group">
                        <input
                            id="city"
                            v-model="form.city"
                            type="text"
                            name="city"
                            class="peer block w-full appearance-none border-0 border-b-2 border-slate-300 bg-transparent px-0 py-2.5 text-sm text-slate-900 focus:border-emerald-600 focus:outline-none focus:ring-0"
                            placeholder=" "
                        />
                        <label
                            for="city"
                            class="absolute top-3 -z-10 origin-[0] -translate-y-6 scale-75 transform text-sm text-slate-500 duration-300 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 peer-focus:start-0 peer-focus:-translate-y-6 peer-focus:scale-75 peer-focus:text-emerald-600"
                        >
                            City
                        </label>
                        <p v-if="form.errors.city" class="mt-2 text-sm text-red-600">
                            {{ form.errors.city }}
                        </p>
                    </div>
                </div>

                <div class="relative z-0 mb-8 w-full group">
                    <input
                        id="address"
                        v-model="form.address"
                        type="text"
                        name="address"
                        class="peer block w-full appearance-none border-0 border-b-2 border-slate-300 bg-transparent px-0 py-2.5 text-sm text-slate-900 focus:border-emerald-600 focus:outline-none focus:ring-0"
                        placeholder=" "
                    />
                    <label
                        for="address"
                        class="absolute top-3 -z-10 origin-[0] -translate-y-6 scale-75 transform text-sm text-slate-500 duration-300 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 peer-focus:start-0 peer-focus:-translate-y-6 peer-focus:scale-75 peer-focus:text-emerald-600"
                    >
                        Address
                    </label>
                    <p v-if="form.errors.address" class="mt-2 text-sm text-red-600">
                        {{ form.errors.address }}
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center justify-center rounded-md bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-500 disabled:cursor-not-allowed disabled:opacity-70"
                    >
                        {{ form.processing ? 'Saving...' : 'Save Changes' }}
                    </button>

                    <span
                        v-if="form.recentlySuccessful"
                        class="text-sm text-emerald-600"
                    >
                        Client updated successfully.
                    </span>
                </div>
            </form>
        </BaseCard>
    </AppDashboardLayout>
</template>
