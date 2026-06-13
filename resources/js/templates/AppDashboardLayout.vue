<script setup lang="ts">
import Sidebar from '../layouts/Sidebar.vue';

defineProps<{
    title: string;
}>();
</script>

<template>
    <div class="min-h-screen bg-[radial-gradient(circle_at_top,_#f8fafc,_#eef2ff_45%,_#e2e8f0)]">
        <Sidebar />

        <main class="p-4 sm:ml-64 sm:p-8">
            <div class="mx-auto max-w-6xl">
                <div
                    class="rounded-[2rem] border border-white/70 bg-white/80 p-6 shadow-xl shadow-slate-200/70 backdrop-blur sm:p-8"
                >
                    <slot name="hero" />

                    <div class="mt-8 space-y-8">
                        <slot />
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>
