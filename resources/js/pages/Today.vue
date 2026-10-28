<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { add } from '@/routes';
import type { CategoryBucket, TodayDate, TodayExpense } from '@/types';

const props = defineProps<{
    date: TodayDate;
    spending_total: string;
    spending_total_formatted: string;
    expenses: TodayExpense[];
}>();

const grouped = computed(() => {
    const groups: {
        bucket: CategoryBucket;
        label: string;
        items: TodayExpense[];
    }[] = [
        { bucket: 'needs', label: 'Needs', items: [] },
        { bucket: 'wants', label: 'Wants', items: [] },
    ];

    for (const expense of props.expenses) {
        const group = groups.find(
            (item) => item.bucket === expense.category.bucket,
        );
        group?.items.push(expense);
    }

    return groups.filter((group) => group.items.length > 0);
});
</script>

<template>
    <Head title="Today" />

    <div class="flex flex-col gap-6">
        <header class="space-y-1">
            <p
                class="font-hand text-3xl leading-tight text-moneo-deep-teal dark:text-moneo-warm-cream"
            >
                {{ date.weekday }}
            </p>
            <p class="text-sm text-muted-foreground">{{ date.label }}</p>
        </header>

        <section
            class="rounded-organic shadow-paper border border-moneo-deep-teal/10 bg-card px-5 py-4 dark:border-moneo-warm-cream/10"
        >
            <p class="text-sm text-muted-foreground">Today's spending</p>
            <p class="mt-1 font-money text-3xl text-moneo-terracotta">
                {{ spending_total_formatted }}
            </p>
        </section>

        <div v-if="expenses.length === 0" class="space-y-3 pt-4">
            <p
                class="font-hand text-2xl text-moneo-deep-teal dark:text-moneo-warm-cream"
            >
                Nothing here yet.
            </p>
            <p class="text-sm text-muted-foreground">
                Your first money move is waiting.
            </p>
            <Link
                :href="add()"
                class="text-sm text-moneo-muted-teal underline-offset-4 hover:underline"
            >
                Add something
            </Link>
        </div>

        <section v-else class="space-y-6">
            <div v-for="group in grouped" :key="group.bucket" class="space-y-2">
                <h2
                    class="font-hand text-xl text-moneo-olive-gray dark:text-moneo-muted-sage"
                >
                    {{ group.label }}
                </h2>
                <ul class="space-y-2">
                    <li
                        v-for="expense in group.items"
                        :key="expense.id"
                        class="flex items-baseline justify-between gap-4"
                    >
                        <div class="min-w-0">
                            <p class="truncate font-medium">
                                {{ expense.category.name }}
                            </p>
                            <p
                                v-if="expense.note"
                                class="truncate text-sm text-muted-foreground"
                            >
                                {{ expense.note }}
                            </p>
                        </div>
                        <p class="shrink-0 font-money text-moneo-terracotta">
                            {{ expense.amount_formatted }}
                        </p>
                    </li>
                </ul>
            </div>
        </section>
    </div>
</template>
