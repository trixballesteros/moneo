<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import MoneoBottomNav from '@/components/MoneoBottomNav.vue';
import { Toaster } from '@/components/ui/sonner';
import type { BreadcrumbItem } from '@/types';

const page = usePage();
const compactPages = new Set([
    'expenses/Create',
    'income/Create',
    'savings/EditEntry',
    'debt/EditPayment',
    'settings/Profile',
    'settings/Security',
    'settings/Appearance',
]);
const compactPage = computed(() => compactPages.has(page.component));

withDefaults(
    defineProps<{
        breadcrumbs?: BreadcrumbItem[];
    }>(),
    {
        breadcrumbs: () => [],
    },
);
</script>

<template>
    <div
        class="moneo-app min-h-dvh bg-background text-foreground md:grid md:grid-cols-[11rem_minmax(0,1fr)] lg:grid-cols-[14rem_minmax(0,1fr)]"
    >
        <MoneoBottomNav />
        <main
            class="min-w-0 px-4 pt-8 pb-[calc(5rem+env(safe-area-inset-bottom))] sm:px-6 md:px-8 md:pb-10 lg:px-10 lg:pt-12"
        >
            <div
                class="mx-auto w-full min-w-0"
                :class="
                    compactPage ? 'max-w-xl md:mx-0' : 'max-w-lg md:max-w-6xl'
                "
            >
                <slot />
            </div>
        </main>
        <Toaster />
    </div>
</template>

<style>
.moneo-app {
    --font-sans: -apple-system, BlinkMacSystemFont, system-ui, sans-serif;
    font-family: var(--font-sans);
}

.moneo-app .font-hand,
.moneo-app .font-money {
    font-family: var(--font-sans);
    font-weight: 600;
}

.moneo-app .font-money {
    font-variant-numeric: tabular-nums;
}
</style>
