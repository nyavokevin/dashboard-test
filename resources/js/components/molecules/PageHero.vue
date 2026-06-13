<script setup lang="ts">
defineProps<{
    eyebrow: string;
    title: string;
    description: string;
}>();
</script>

<template>
    <div class="max-w-3xl">
        <p
            class="text-sm font-semibold uppercase tracking-[0.35em] text-emerald-600"
        >
            {{ eyebrow }}
        </p>
        <h1 class="mt-3 text-4xl font-semibold tracking-tight text-slate-900">
            {{ title }}
        </h1>
        <p class="mt-4 text-base leading-7 text-slate-600">
            {{ description }}
        </p>
    </div>
</template>
