<script setup lang="ts">
defineProps<{
    label: string;
    tone?: 'neutral' | 'success' | 'warning';
}>();

const toneClasses = {
    neutral: 'border-slate-200 bg-slate-100 text-slate-700',
    success: 'border-emerald-200 bg-emerald-100 text-emerald-700',
    warning: 'border-amber-200 bg-amber-100 text-amber-700',
};
</script>

<template>
    <span
        :class="[
            'inline-flex rounded-full border px-2.5 py-1 text-xs font-semibold',
            toneClasses[tone ?? 'neutral'],
        ]"
    >
        {{ label }}
    </span>
</template>
