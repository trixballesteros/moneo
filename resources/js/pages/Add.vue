<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import MoneoIcon from '@/components/MoneoIcon.vue';
import { create } from '@/routes/expenses';

const actions = [
    {
        href: create(),
        live: true,
        name: 'expense' as const,
        title: 'Expense',
        hint: 'Money out',
        tone: 'text-moneo-terracotta',
    },
    {
        href: '/add/income',
        live: true,
        name: 'income' as const,
        title: 'Gain / Income',
        hint: 'Money in',
        tone: 'text-moneo-muted-teal',
    },
    {
        href: '/savings',
        live: true,
        name: 'savings' as const,
        title: 'Savings',
        hint: 'Build a balance',
        tone: 'text-moneo-olive-gray',
    },
    {
        href: '/debt',
        live: true,
        name: 'debt' as const,
        title: 'Debt Payment',
        hint: 'Pay it down',
        tone: 'text-moneo-olive-gray',
    },
];
</script>

<template>
    <Head title="Add" />

    <div class="flex flex-col gap-8">
        <header class="space-y-2">
            <p
                class="font-hand text-3xl leading-tight text-moneo-deep-teal dark:text-moneo-warm-cream"
            >
                What do you want to add?
            </p>
            <p class="text-sm text-muted-foreground">
                Record the money move. Review the day after.
            </p>
        </header>

        <div class="grid gap-3">
            <component
                :is="action.live ? Link : 'div'"
                v-for="action in actions"
                :key="action.title"
                v-bind="action.live && action.href ? { href: action.href } : {}"
                :class="[
                    'rounded-organic shadow-paper flex items-center gap-4 border border-moneo-deep-teal/10 bg-card px-4 py-4 dark:border-moneo-warm-cream/10',
                    action.live
                        ? 'transition-transform active:translate-y-px'
                        : 'cursor-not-allowed opacity-55',
                ]"
                :aria-disabled="action.live ? undefined : true"
            >
                <span
                    :class="[
                        'rounded-organic flex size-12 items-center justify-center bg-moneo-warm-cream/70 dark:bg-moneo-deep-teal/80',
                        action.tone,
                    ]"
                >
                    <MoneoIcon :name="action.name" />
                </span>
                <span class="flex flex-1 flex-col">
                    <span class="text-base font-medium">{{
                        action.title
                    }}</span>
                    <span class="font-hand text-sm text-muted-foreground">{{
                        action.hint
                    }}</span>
                </span>
            </component>
        </div>
    </div>
</template>
