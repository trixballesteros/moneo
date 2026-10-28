<script setup lang="ts">
import MoneoBottomNav from '@/components/MoneoBottomNav.vue';
import { Toaster } from '@/components/ui/sonner';
import type { BreadcrumbItem } from '@/types';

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
    <div class="bg-moneo-paper min-h-dvh text-foreground">
        <main
            class="mx-auto min-h-dvh w-full max-w-lg px-4 pt-6"
            style="padding-bottom: calc(6.5rem + env(safe-area-inset-bottom))"
        >
            <slot />
        </main>
        <MoneoBottomNav />
        <Toaster />
    </div>
</template>
