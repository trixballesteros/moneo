<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import MoneoIcon from '@/components/MoneoIcon.vue';
import NaiveIcon from '@/components/icons/NaiveIcon.vue';

type DailyReport = {
    expenses: {
        id: number;
        category: string | null;
        amount_formatted: string;
        note: string | null;
    }[];
    income: {
        id: number;
        type: string;
        amount_formatted: string;
        note: string | null;
    }[];
    savings: {
        id: number;
        account: string;
        amount_formatted: string;
        note: string | null;
    }[];
    debt: {
        id: number;
        account: string;
        amount_formatted: string;
        note: string | null;
    }[];
};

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
        spending_height_pct?: number;
        needs?: string;
        needs_formatted?: string;
        needs_height_pct?: number;
        wants?: string;
        wants_formatted?: string;
        wants_height_pct?: number;
        savings?: string;
        savings_formatted?: string;
        savings_height_pct?: number;
        debt?: string;
        debt_formatted?: string;
        debt_height_pct?: number;
        income?: string;
        income_formatted?: string;
        income_height_pct?: number;
    }[];
    categories: { name: string; amount: string; amount_formatted: string }[];
    daily: DailyReport | null;
};

const props = defineProps<{
    report: Report;
    selected_period: string;
    selected_metric: string;
    anchor_date: string;
}>();

const periods = ['daily', 'weekly', 'monthly', 'annual'];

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
    } else if (period === 'daily') {
        shifted.setUTCDate(shifted.getUTCDate() + amount);
    } else {
        shifted.setUTCDate(shifted.getUTCDate() + amount * 7);
    }

    return [
        shifted.getUTCFullYear(),
        String(shifted.getUTCMonth() + 1).padStart(2, '0'),
        String(shifted.getUTCDate()).padStart(2, '0'),
    ].join('-');
};

const reportUrl = (
    period: string,
    date: string,
    metric = props.selected_metric,
) => `/reports?period=${period}&date=${date}&metric=${metric}`;

const drillPeriod = computed(() => {
    if (props.selected_period === 'annual') {
        return 'monthly';
    }

    if (props.selected_period === 'monthly') {
        return 'weekly';
    }

    return 'daily';
});

const annualMetric = computed(() => {
    const metrics = {
        spending: {
            label: 'Spending',
            color: 'bg-moneo-terracotta',
            height: 'spending_height_pct',
            formatted: 'spending_formatted',
        },
        income: {
            label: 'Income',
            color: 'bg-moneo-muted-teal',
            height: 'income_height_pct',
            formatted: 'income_formatted',
        },
        savings: {
            label: 'Savings',
            color: 'bg-moneo-muted-sage',
            height: 'savings_height_pct',
            formatted: 'savings_formatted',
        },
        debt: {
            label: 'Debt',
            color: 'bg-moneo-deep-teal',
            height: 'debt_height_pct',
            formatted: 'debt_formatted',
        },
    } as const;
    return (
        metrics[props.selected_metric as keyof typeof metrics] ??
        metrics.spending
    );
});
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

        <section v-if="selected_period === 'annual'" class="space-y-3">
            <h2 class="font-hand text-xl text-moneo-olive-gray">
                {{ annualMetric.label }} by month
            </h2>
            <div class="flex flex-wrap gap-2">
                <Link
                    v-for="metric in ['spending', 'income', 'savings', 'debt']"
                    :key="metric"
                    :href="reportUrl('annual', anchor_date, metric)"
                    :class="[
                        'rounded-organic border px-3 py-1 text-xs capitalize',
                        selected_metric === metric
                            ? 'bg-moneo-muted-teal text-moneo-warm-cream'
                            : 'bg-card',
                    ]"
                    >{{ metric }}</Link
                >
            </div>
            <div
                class="flex items-end justify-between gap-1 overflow-x-auto pb-1"
            >
                <Link
                    v-for="item in report.breakdown"
                    :key="item.date"
                    :href="reportUrl('monthly', item.date)"
                    class="flex min-w-10 flex-1 flex-col items-center gap-1"
                >
                    <div class="flex h-28 items-end gap-0.5">
                        <span
                            class="w-3 rounded-t-sm"
                            :class="annualMetric.color"
                            :style="{
                                height: `${item[annualMetric.height] ?? 0}%`,
                            }"
                            :title="`${annualMetric.label} ${item[annualMetric.formatted] ?? ''}`"
                        />
                    </div>
                    <span class="text-[10px] text-muted-foreground">{{
                        item.label
                    }}</span>
                </Link>
            </div>
        </section>

        <section v-else-if="report.breakdown.length > 1" class="space-y-3">
            <h2 class="font-hand text-xl text-moneo-olive-gray">
                {{
                    selected_period === 'monthly'
                        ? 'Spending by week'
                        : 'Spending by day'
                }}
            </h2>
            <div class="space-y-2">
                <Link
                    v-for="item in report.breakdown"
                    :key="item.date"
                    :href="reportUrl(drillPeriod, item.date)"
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
                                width: `${item.spending_height_pct ?? 0}%`,
                            }"
                        />
                    </div>
                    <span class="w-24 text-right font-money text-sm">{{
                        item.spending_formatted
                    }}</span>
                </Link>
            </div>
        </section>

        <section v-if="report.daily" class="space-y-5">
            <h2 class="font-hand text-xl text-moneo-olive-gray">Activity</h2>
            <div
                v-for="item in report.daily.expenses"
                :key="`expense-${item.id}`"
            >
                <Link
                    :href="`/expenses/${item.id}/edit`"
                    class="flex justify-between gap-4"
                >
                    <span
                        >{{ item.category
                        }}<small
                            v-if="item.note"
                            class="block text-muted-foreground"
                            >{{ item.note }}</small
                        ></span
                    >
                    <span class="font-money text-moneo-terracotta">{{
                        item.amount_formatted
                    }}</span>
                </Link>
            </div>
            <div v-for="item in report.daily.income" :key="`income-${item.id}`">
                <Link
                    :href="`/income/${item.id}/edit`"
                    class="flex justify-between gap-4"
                >
                    <span
                        >{{ item.type
                        }}<small
                            v-if="item.note"
                            class="block text-muted-foreground"
                            >{{ item.note }}</small
                        ></span
                    >
                    <span class="font-money text-moneo-muted-teal">{{
                        item.amount_formatted
                    }}</span>
                </Link>
            </div>
            <div
                v-for="item in report.daily.savings"
                :key="`savings-${item.id}`"
            >
                <Link
                    :href="`/savings/entries/${item.id}/edit`"
                    class="flex justify-between gap-4"
                >
                    <span>{{ item.account }}</span>
                    <span class="font-money">{{ item.amount_formatted }}</span>
                </Link>
            </div>
            <div v-for="item in report.daily.debt" :key="`debt-${item.id}`">
                <Link
                    :href="`/debt/payments/${item.id}/edit`"
                    class="flex justify-between gap-4"
                >
                    <span>{{ item.account }}</span>
                    <span class="font-money text-moneo-terracotta">{{
                        item.amount_formatted
                    }}</span>
                </Link>
            </div>
            <p
                v-if="
                    !report.daily.expenses.length &&
                    !report.daily.income.length &&
                    !report.daily.savings.length &&
                    !report.daily.debt.length
                "
                class="text-sm text-muted-foreground"
            >
                Nothing recorded this day.
            </p>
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
