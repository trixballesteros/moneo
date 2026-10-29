<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import MoneoIcon from '@/components/MoneoIcon.vue';
import NaiveIcon from '@/components/icons/NaiveIcon.vue';

type Report = {
    period: string;
    label: string;
    start: string;
    end: string;
    totals: Record<string, string>;
    breakdown: {
        date: string;
        label: string;
        spending: string;
        spending_formatted: string;
    }[];
    categories: { name: string; amount: string; amount_formatted: string }[];
};

const props = defineProps<{
    report: Report;
    selected_period: string;
    anchor_date: string;
}>();

const periods = ['weekly', 'monthly', 'annual'];

const shiftDate = (date: string, amount: number, period: string): string => {
    const [year, month, day] = date.split('-').map(Number);
    const shifted = new Date(Date.UTC(year, month - 1, day));

    if (period === 'annual') {
        shifted.setUTCFullYear(shifted.getUTCFullYear() + amount);
    } else if (period === 'monthly') {
        shifted.setUTCDate(1);
        shifted.setUTCMonth(shifted.getUTCMonth() + amount);
        shifted.setUTCDate(
            Math.min(
                day,
                new Date(
                    Date.UTC(
                        shifted.getUTCFullYear(),
                        shifted.getUTCMonth() + 1,
                        0,
                    ),
                ).getDate(),
            ),
        );
    } else {
        shifted.setUTCDate(shifted.getUTCDate() + amount * 7);
    }

    return [
        shifted.getUTCFullYear(),
        String(shifted.getUTCMonth() + 1).padStart(2, '0'),
        String(shifted.getUTCDate()).padStart(2, '0'),
    ].join('-');
};

const reportUrl = (period: string, date: string) =>
    `/reports?period=${period}&date=${date}`;
</script>

<template>
    <Head title="Reports" />

    <div class="space-y-6">
        <header class="flex items-start justify-between gap-4">
            <h1
                class="font-hand text-3xl leading-tight text-moneo-deep-teal dark:text-moneo-warm-cream"
            >
                Reports
            </h1>
            <Link
                href="/calendar"
                class="rounded-organic border border-moneo-deep-teal/10 bg-card p-3 text-moneo-muted-teal shadow-sm"
                aria-label="Open calendar"
                title="Open calendar"
            >
                <MoneoIcon name="today" class="size-5" />
            </Link>
        </header>
        <div class="flex flex-wrap gap-2">
            <Link
                v-for="period in periods"
                :key="period"
                :href="reportUrl(period, anchor_date)"
                :class="[
                    'rounded-organic border px-3 py-2 text-sm capitalize',
                    selected_period === period
                        ? 'border-moneo-muted-teal bg-moneo-muted-teal text-moneo-warm-cream'
                        : 'border-moneo-deep-teal/15 bg-card',
                ]"
            >
                {{ period }}
            </Link>
        </div>

        <header class="space-y-1">
            <div class="flex items-center justify-between gap-3">
                <Link
                    :href="
                        reportUrl(
                            selected_period,
                            shiftDate(anchor_date, -1, selected_period),
                        )
                    "
                    class="rounded-organic p-1 text-muted-foreground hover:bg-moneo-muted-sage/30"
                    aria-label="Previous period"
                >
                    <NaiveIcon name="chevron-left" class="size-4" />
                </Link>
                <p class="text-center font-hand text-lg text-muted-foreground">
                    {{ report.label }}
                </p>
                <Link
                    :href="
                        reportUrl(
                            selected_period,
                            shiftDate(anchor_date, 1, selected_period),
                        )
                    "
                    class="rounded-organic p-1 text-muted-foreground hover:bg-moneo-muted-sage/30"
                    aria-label="Next period"
                >
                    <NaiveIcon name="chevron-right" class="size-4" />
                </Link>
            </div>
        </header>

        <section class="grid grid-cols-2 gap-3">
            <div
                v-for="item in [
                    [
                        'Money in',
                        report.totals.income_formatted,
                        'text-moneo-muted-teal',
                    ],
                    [
                        'Expenses',
                        report.totals.expenses_formatted,
                        'text-moneo-terracotta',
                    ],
                    [
                        'Savings',
                        report.totals.savings_formatted,
                        'text-moneo-olive-gray',
                    ],
                    [
                        'Net',
                        report.totals.net_formatted,
                        'text-moneo-deep-teal',
                    ],
                ]"
                :key="item[0]"
                class="rounded-organic border border-moneo-deep-teal/10 bg-card px-4 py-3"
            >
                <p class="text-xs text-muted-foreground">{{ item[0] }}</p>
                <p :class="['mt-1 font-money text-lg', item[2]]">
                    {{ item[1] }}
                </p>
            </div>
        </section>

        <section v-if="report.breakdown.length > 1" class="space-y-3">
            <h2 class="font-hand text-xl text-moneo-olive-gray">
                {{
                    selected_period === 'monthly'
                        ? 'Spending by week'
                        : selected_period === 'annual'
                          ? 'Spending by month'
                          : 'Spending by day'
                }}
            </h2>
            <div class="space-y-2">
                <div
                    v-for="item in report.breakdown"
                    :key="item.date"
                    class="flex items-center gap-3"
                >
                    <span class="w-14 text-xs text-muted-foreground">{{
                        item.label
                    }}</span>
                    <div
                        class="rounded-organic h-5 flex-1 bg-moneo-warm-cream/50"
                    >
                        <div
                            class="rounded-organic h-5 bg-moneo-terracotta/80"
                            :style="{
                                width: `${Math.min(100, (Number(item.spending) / Math.max(1, Number(report.totals.expenses))) * 100)}%`,
                            }"
                        />
                    </div>
                    <span class="w-24 text-right font-money text-sm">{{
                        item.spending_formatted
                    }}</span>
                </div>
            </div>
        </section>

        <section v-if="report.categories.length" class="space-y-3">
            <h2 class="font-hand text-xl text-moneo-olive-gray">Categories</h2>
            <div
                v-for="category in report.categories"
                :key="category.name"
                class="flex justify-between gap-4"
            >
                <span>{{ category.name }}</span>
                <span class="font-money text-moneo-terracotta">{{
                    category.amount_formatted
                }}</span>
            </div>
        </section>
    </div>
</template>
