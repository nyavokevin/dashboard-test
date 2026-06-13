<script setup lang="ts">
import BaseCard from '../atoms/BaseCard.vue';

defineProps<{
    label: string;
    value: string;
    hint: string;
}>();
</script>

<template>
    <BaseCard>
        <p class="text-sm font-medium text-slate-500">{{ label }}</p>
        <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">
            {{ value }}
        </p>
        <p class="mt-2 text-sm text-slate-500">{{ hint }}</p>
    </BaseCard>
</template>
