<script setup lang="ts">
import { ref } from 'vue';

type SidebarItem = {
    label: string;
    href: string;
    icon: 'clients' | 'products' | 'stock-produits';
};

const mobileOpen = ref(false);

const items: SidebarItem[] = [
    {
        label: 'Client',
        href: '/clients',
        icon: 'clients',
    },
    {
        label: 'Product',
        href: '/products',
        icon: 'products',
    },
    {
        label: 'StockProduit',
        href: '/stock-produits',
        icon: 'stock-produits',
    },
];

const iconMap: Record<SidebarItem['icon'], string> = {
    clients:
        'M16 19h4a1 1 0 0 0 1-1v-1a3 3 0 0 0-3-3h-2m-2.236-4a3 3 0 1 0 0-4M3 18v-1a3 3 0 0 1 3-3h4a3 3 0 0 1 3 3v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1Zm8-10a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z',
    products:
        'M9 10V6a3 3 0 0 1 3-3 3 3 0 0 1 3 3v4m3-2 .917 11.923A1 1 0 0 1 17.92 21H6.08a1 1 0 0 1-.997-1.077L6 8h12Z',
    'stock-produits':
        'M4 13h3.439a.991.991 0 0 1 .908.6 3.978 3.978 0 0 0 7.306 0 .99.99 0 0 1 .908-.6H20M4 13v6a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-6M4 13l2-9h12l2 9M9 7h6m-7 3h8',
};
</script>

<template>
    <button
        type="button"
        class="m-3 inline-flex rounded-lg border border-slate-200 bg-white p-2 text-slate-700 shadow-sm sm:hidden"
        aria-controls="app-sidebar"
        :aria-expanded="mobileOpen"
        @click="mobileOpen = !mobileOpen"
    >
        <span class="sr-only">Open sidebar</span>
        <svg
            class="h-6 w-6"
            aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            fill="none"
        >
            <path
                d="M5 7h14M5 12h14M5 17h10"
                stroke="currentColor"
                stroke-linecap="round"
                stroke-width="2"
            />
        </svg>
    </button>

    <aside
        id="app-sidebar"
        :class="[
            'fixed left-0 top-0 z-40 h-screen w-64 border-r border-slate-200 bg-white transition-transform sm:translate-x-0',
            mobileOpen ? 'translate-x-0' : '-translate-x-full',
        ]"
        aria-label="Sidebar"
    >
        <div class="h-full overflow-y-auto px-3 py-4">
            <ul class="space-y-2 font-medium">
                <li v-for="item in items" :key="item.label">
                    <a
                        :href="item.href"
                        class="group flex items-center rounded-lg px-2 py-2 text-slate-700 transition hover:bg-slate-100 hover:text-emerald-600"
                    >
                        <svg
                            class="h-5 w-5 shrink-0 transition duration-75 group-hover:text-emerald-600"
                            aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                        >
                            <path
                                :d="iconMap[item.icon]"
                                stroke="currentColor"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                            />
                        </svg>
                        <span class="ms-3 whitespace-nowrap">
                            {{ item.label }}
                        </span>
                    </a>
                </li>
            </ul>
        </div>
    </aside>
</template>
