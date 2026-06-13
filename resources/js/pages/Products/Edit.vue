<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';

import BaseCard from '../../components/atoms/BaseCard.vue';
import PageHero from '../../components/molecules/PageHero.vue';
import AppDashboardLayout from '../../templates/AppDashboardLayout.vue';

const props = defineProps<{
    product: {
        id: number;
        name: string;
        description: string | null;
        price: string | number;
    };
}>();

const form = useForm({
    name: props.product.name ?? '',
    description: props.product.description ?? '',
    price: String(props.product.price ?? ''),
});

const submit = () => {
    form.patch(`/products/${props.product.id}`);
};
</script>

<template>
    <Head :title="`Edit ${product.name}`" />

    <AppDashboardLayout title="Edit Product">
        <template #hero>
            <PageHero
                eyebrow="Products"
                :title="`Edit ${product.name}`"
                description="Update the product information and save the changes to your database."
            />
        </template>

        <BaseCard>
            <div
                class="mb-8 flex flex-col gap-4 border-b border-slate-200 pb-6 sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">
                        Edit Product Information
                    </h2>
                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Modify the existing product attributes, then save your changes.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <Link
                        :href="`/products/${product.id}`"
                        class="inline-flex items-center justify-center rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                    >
                        Back to Details
                    </Link>

                    <Link
                        href="/products"
                        class="inline-flex items-center justify-center rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                    >
                        Back to Products
                    </Link>
                </div>
            </div>

            <form class="mx-auto max-w-3xl" @submit.prevent="submit">
                <div class="relative z-0 mb-6 w-full group">
                    <input
                        id="name"
                        v-model="form.name"
                        type="text"
                        name="name"
                        class="peer block w-full appearance-none border-0 border-b-2 border-slate-300 bg-transparent px-0 py-2.5 text-sm text-slate-900 focus:border-emerald-600 focus:outline-none focus:ring-0"
                        placeholder=" "
                        required
                    />
                    <label
                        for="name"
                        class="absolute top-3 -z-10 origin-[0] -translate-y-6 scale-75 transform text-sm text-slate-500 duration-300 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 peer-focus:start-0 peer-focus:-translate-y-6 peer-focus:scale-75 peer-focus:text-emerald-600"
                    >
                        Product name
                    </label>
                    <p v-if="form.errors.name" class="mt-2 text-sm text-red-600">
                        {{ form.errors.name }}
                    </p>
                </div>

                <div class="relative z-0 mb-6 w-full group">
                    <textarea
                        id="description"
                        v-model="form.description"
                        name="description"
                        rows="4"
                        class="peer block w-full appearance-none border-0 border-b-2 border-slate-300 bg-transparent px-0 py-2.5 text-sm text-slate-900 focus:border-emerald-600 focus:outline-none focus:ring-0"
                        placeholder=" "
                    />
                    <label
                        for="description"
                        class="absolute top-3 -z-10 origin-[0] -translate-y-6 scale-75 transform text-sm text-slate-500 duration-300 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 peer-focus:start-0 peer-focus:-translate-y-6 peer-focus:scale-75 peer-focus:text-emerald-600"
                    >
                        Description
                    </label>
                    <p
                        v-if="form.errors.description"
                        class="mt-2 text-sm text-red-600"
                    >
                        {{ form.errors.description }}
                    </p>
                </div>

                <div class="relative z-0 mb-8 w-full group">
                    <input
                        id="price"
                        v-model="form.price"
                        type="number"
                        step="0.01"
                        min="0"
                        name="price"
                        class="peer block w-full appearance-none border-0 border-b-2 border-slate-300 bg-transparent px-0 py-2.5 text-sm text-slate-900 focus:border-emerald-600 focus:outline-none focus:ring-0"
                        placeholder=" "
                        required
                    />
                    <label
                        for="price"
                        class="absolute top-3 -z-10 origin-[0] -translate-y-6 scale-75 transform text-sm text-slate-500 duration-300 peer-placeholder-shown:translate-y-0 peer-placeholder-shown:scale-100 peer-focus:start-0 peer-focus:-translate-y-6 peer-focus:scale-75 peer-focus:text-emerald-600"
                    >
                        Price
                    </label>
                    <p v-if="form.errors.price" class="mt-2 text-sm text-red-600">
                        {{ form.errors.price }}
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
                        Product updated successfully.
                    </span>
                </div>
            </form>
        </BaseCard>
    </AppDashboardLayout>
</template>
