<script setup lang="ts">
import StatCard from '../molecules/StatCard.vue';

defineProps<{
    stats: {
        label: string;
        value: string;
        hint: string;
    }[];
}>();
</script>

<template>
    <div class="grid gap-4 md:grid-cols-3">
        <StatCard
            v-for="stat in stats"
            :key="stat.label"
            :label="stat.label"
            :value="stat.value"
            :hint="stat.hint"
        />
    </div>
</template>
