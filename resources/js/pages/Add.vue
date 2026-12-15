<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import MoneoIcon from '@/components/MoneoIcon.vue';
import { create } from '@/routes/expenses';

const actions = [
    {
        href: create(),
        icon: 'expense' as const,
        title: 'Expense',
        hint: 'Money out',
    },
    {
        href: '/add/income',
        icon: 'income' as const,
        title: 'Income',
        hint: 'Money in',
    },
    {
        href: '/savings',
        icon: 'savings' as const,
        title: 'Savings',
        hint: 'Deposit or withdraw',
    },
    {
        href: '/debt',
        icon: 'debt' as const,
        title: 'Debt Payment',
        hint: 'Record a payment',
    },
];
</script>

<template>
    <Head title="Add" />

    <section class="space-y-6">
        <header>
            <h1 class="text-4xl font-bold tracking-tight">Add</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Choose what to record.
            </p>
        </header>

        <div class="grid grid-cols-2 gap-3 md:gap-4 lg:grid-cols-4">
            <Link
                v-for="action in actions"
                :key="action.title"
                :href="action.href"
                class="flex min-h-36 min-w-0 flex-col justify-between rounded-2xl border bg-card p-4 text-card-foreground shadow-sm transition-colors hover:border-primary/50 focus-visible:ring-2 focus-visible:ring-ring active:bg-accent md:min-h-44"
            >
                <span
                    class="mb-4 inline-flex size-11 items-center justify-center rounded-xl bg-accent text-accent-foreground"
                >
                    <MoneoIcon
                        :name="action.icon"
                        class="size-5"
                        aria-hidden="true"
                    />
                </span>
                <span>
                    <span
                        class="block text-sm leading-tight font-semibold sm:text-base"
                    >
                        {{ action.title }}
                    </span>
                    <span class="mt-1 block text-xs text-muted-foreground">
                        {{ action.hint }}
                    </span>
                </span>
            </Link>
        </div>
    </section>
</template>
