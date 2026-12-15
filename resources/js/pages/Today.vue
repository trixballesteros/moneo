<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { add } from '@/routes';
import type {
    CategoryBucket,
    TodayDate,
    TodayExpense,
    TodayIncome,
    TodayMoneyEntry,
} from '@/types';

const props = defineProps<{
    date: TodayDate;
    spending_total: string;
    spending_total_formatted: string;
    expenses: TodayExpense[];
    income: TodayIncome[];
    savings: TodayMoneyEntry[];
    debt: TodayMoneyEntry[];
    income_total_formatted: string;
    savings_total_formatted: string;
    debt_total_formatted: string;
    net_total_formatted: string;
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
            <h1 class="text-4xl font-bold tracking-tight">Today</h1>
            <p class="text-sm text-muted-foreground">{{ date.label }}</p>
        </header>

        <section
            aria-label="Daily totals"
            class="grid grid-cols-2 gap-3 lg:grid-cols-3 lg:gap-4"
        >
            <div
                class="rounded-organic shadow-paper col-span-2 border border-border bg-card px-5 py-4 lg:col-span-1"
            >
                <p class="text-sm text-muted-foreground">Today's spending</p>
                <p
                    class="mt-1 text-4xl font-semibold tracking-tight break-words text-foreground tabular-nums"
                >
                    {{ spending_total_formatted }}
                </p>
            </div>
            <div class="rounded-organic border border-border bg-card px-4 py-3">
                <p class="text-xs text-muted-foreground">Money in</p>
                <p class="mt-1 font-money text-lg break-words text-foreground">
                    {{ income_total_formatted }}
                </p>
            </div>
            <div class="rounded-organic border border-border bg-card px-4 py-3">
                <p class="text-xs text-muted-foreground">Cash left today</p>
                <p class="mt-1 font-money text-lg break-words text-foreground">
                    {{ net_total_formatted }}
                </p>
            </div>
        </section>

        <div
            v-if="
                expenses.length === 0 &&
                income.length === 0 &&
                savings.length === 0 &&
                debt.length === 0
            "
            class="space-y-3 pt-4"
        >
            <p class="font-hand text-2xl text-foreground">Nothing here yet.</p>
            <p class="text-sm text-muted-foreground">
                Your first money move is waiting.
            </p>
            <Link
                :href="add()"
                class="text-sm text-primary underline-offset-4 hover:underline"
            >
                Add something
            </Link>
        </div>

        <div
            v-if="
                expenses.length ||
                income.length ||
                savings.length ||
                debt.length
            "
            class="grid gap-6 lg:grid-cols-2"
        >
            <section
                v-if="expenses.length"
                class="min-w-0 space-y-6 rounded-2xl lg:border lg:bg-card lg:p-5"
            >
                <div
                    v-for="group in grouped"
                    :key="group.bucket"
                    class="space-y-2"
                >
                    <h2 class="font-hand text-xl text-muted-foreground">
                        {{ group.label }}
                    </h2>
                    <ul class="space-y-2">
                        <li v-for="expense in group.items" :key="expense.id">
                            <Link
                                :href="`/expenses/${expense.id}/edit`"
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
                                <p class="shrink-0 font-money text-destructive">
                                    {{ expense.amount_formatted }}
                                </p>
                            </Link>
                        </li>
                    </ul>
                </div>
            </section>

            <section
                v-if="income.length || savings.length || debt.length"
                class="min-w-0 space-y-5 rounded-2xl lg:border lg:bg-card lg:p-5"
                :class="{ 'lg:col-span-2': !expenses.length }"
            >
                <div v-if="income.length" class="space-y-2">
                    <h2 class="font-hand text-xl text-positive">Gains</h2>
                    <Link
                        v-for="item in income"
                        :key="item.id"
                        :href="`/income/${item.id}/edit`"
                        class="flex justify-between gap-4"
                    >
                        <span
                            >{{ item.type
                            }}<span
                                v-if="item.note"
                                class="block text-sm text-muted-foreground"
                                >{{ item.note }}</span
                            ></span
                        >
                        <span class="font-money text-positive">{{
                            item.amount_formatted
                        }}</span>
                    </Link>
                </div>
                <div v-if="savings.length" class="space-y-2">
                    <h2 class="font-hand text-xl text-muted-foreground">
                        Net savings
                        <span class="font-sans text-sm text-muted-foreground">{{
                            savings_total_formatted
                        }}</span>
                    </h2>
                    <Link
                        v-for="item in savings"
                        :key="item.id"
                        :href="`/savings/entries/${item.id}/edit`"
                        class="flex justify-between gap-4"
                    >
                        <span
                            >{{ item.account
                            }}<span
                                v-if="item.note"
                                class="block text-sm text-muted-foreground"
                                >{{ item.note }}</span
                            ></span
                        >
                        <span class="font-money">{{
                            item.amount_formatted
                        }}</span>
                    </Link>
                </div>
                <div v-if="debt.length" class="space-y-2">
                    <h2 class="font-hand text-xl text-muted-foreground">
                        Debt
                        <span class="font-sans text-sm text-muted-foreground">{{
                            debt_total_formatted
                        }}</span>
                    </h2>
                    <Link
                        v-for="item in debt"
                        :key="item.id"
                        :href="`/debt/payments/${item.id}/edit`"
                        class="flex justify-between gap-4"
                    >
                        <span
                            >{{ item.account
                            }}<span
                                v-if="item.note"
                                class="block text-sm text-muted-foreground"
                                >{{ item.note }}</span
                            ></span
                        >
                        <span class="font-money text-destructive">{{
                            item.amount_formatted
                        }}</span>
                    </Link>
                </div>
            </section>
        </div>
    </div>
</template>
