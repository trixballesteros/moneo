<script setup lang="ts">
import MoneoLayout from '@/layouts/app/MoneoLayout.vue';
import type { BreadcrumbItem } from '@/types';

const { breadcrumbs = [] } = defineProps<{
    breadcrumbs?: BreadcrumbItem[];
}>();
</script>

<template>
    <MoneoLayout :breadcrumbs="breadcrumbs">
        <slot />
    </MoneoLayout>
</template>
