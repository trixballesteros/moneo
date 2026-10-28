<script setup lang="ts">
import { cn } from '@/lib/utils';

type IconName =
    | 'reports'
    | 'today'
    | 'add'
    | 'goals'
    | 'settings'
    | 'expense'
    | 'income'
    | 'savings'
    | 'debt';

const { name, class: className } = defineProps<{
    name: IconName;
    class?: string;
}>();
</script>

<template>
    <svg
        :class="cn('size-6', className)"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="1.7"
        stroke-linecap="round"
        stroke-linejoin="round"
        aria-hidden="true"
    >
        <path
            v-if="name === 'reports'"
            d="M5 19.2 V7.4 M10.2 19 V11.2 M15.5 19 V8.6 M20 19 V5.8 M3.5 19.5 H21"
        />
        <path
            v-else-if="name === 'today'"
            d="M4.6 7.2 h14.6 c.8 0 1.3.6 1.3 1.3 v11.1 c0 .8-.6 1.3-1.3 1.3 H4.7 c-.8 0-1.3-.6-1.3-1.3 V8.5 c0-.8.6-1.3 1.2-1.3z M7.2 4.8 v3.4 M16.7 4.8 v3.4 M4.2 10.6 H20"
        />
        <path v-else-if="name === 'add'" d="M12 5.2 v13.4 M5.3 12 h13.5" />
        <path
            v-else-if="name === 'goals'"
            d="M12 4.6 l2.1 5.1 5.5.4-4.2 3.6 1.3 5.4L12 16.4 7.3 19.1l1.3-5.4-4.2-3.6 5.5-.4z"
        />
        <path
            v-else-if="name === 'settings'"
            d="M10.2 4.8 h3.6 l.7 2.4 2.3.9 2.2-1.4 2.5 2.5-1.4 2.2.9 2.3 2.4.7 v3.6 l-2.4.7-.9 2.3 1.4 2.2-2.5 2.5-2.2-1.4-2.3.9-.7 2.4 h-3.6 l-.7-2.4-2.3-.9-2.2 1.4-2.5-2.5 1.4-2.2-.9-2.3L3 14.2 v-3.6 l2.4-.7.9-2.3-1.4-2.2 2.5-2.5 2.2 1.4 2.3-.9z"
        />
        <circle v-if="name === 'settings'" cx="12" cy="12" r="2.4" />
        <path
            v-else-if="name === 'expense'"
            d="M7.2 8.2 h9.8 M7.2 12 h6.4 M7.4 16.4 h4.2 M16.8 14.6 v4.8 M14.5 16.8 l2.3 2.8 2.3-2.8"
        />
        <path
            v-else-if="name === 'income'"
            d="M7.2 8.2 h9.8 M7.2 12 h6.4 M7.4 16.4 h4.2 M16.8 19.2 v-4.8 M14.5 16.8 l2.3-2.8 2.3 2.8"
        />
        <path
            v-else-if="name === 'savings'"
            d="M6.4 15.6 c0-4.4 2.4-8.8 5.6-8.8 s5.6 4.4 5.6 8.8 c0 1.8-2.5 3.2-5.6 3.2 s-5.6-1.4-5.6-3.2z M10.4 9.4 c.8-1 1.6-1.6 2.4-1.6 M8.2 13.2 h1.4 M14.4 13.2 h1.4"
        />
        <path
            v-else-if="name === 'debt'"
            d="M5.2 8.4 h13.6 v9.2 H5.2z M5.2 11.2 h13.6 M8.4 14.6 h3.2"
        />
    </svg>
</template>
