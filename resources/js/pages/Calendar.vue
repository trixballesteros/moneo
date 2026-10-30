<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

type CalendarDay = {
    date: string;
    day: number;
    spending: string;
    expense_level: 'none' | 'low' | 'average' | 'high';
    income: string;
    savings: string;
    debt: string;
};

type Activity = {
    label: string;
    weekday: string;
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
    totals: Record<string, string>;
};

const props = defineProps<{
    calendar: {
        month: string;
        label: string;
        first_weekday: number;
        days: CalendarDay[];
        expense_scale: {
            minimum: string;
            average: string;
            maximum: string;
        };
    };
    activity: Activity | null;
}>();

const leading = Array.from({ length: props.calendar.first_weekday });
const monthUrl = (offset: number) => {
    const date = new Date(`${props.calendar.month}-01T00:00:00Z`);
    date.setUTCMonth(date.getUTCMonth() + offset);

    return `/calendar?month=${date.toISOString().slice(0, 7)}`;
};
</script>

<template>
    <Head title="Calendar" />
    <div class="space-y-6">
        <header class="flex items-center justify-between gap-4">
            <div>
                <p class="text-sm text-muted-foreground">Financial activity</p>
                <h1
                    class="font-hand text-3xl text-moneo-deep-teal dark:text-moneo-warm-cream"
                >
                    {{ calendar.label }}
                </h1>
            </div>
            <div class="flex gap-2">
                <Link
                    :href="monthUrl(-1)"
                    class="rounded-organic border bg-card px-3 py-2"
                    aria-label="Previous month"
                    >←</Link
                >
                <Link
                    :href="monthUrl(1)"
                    class="rounded-organic border bg-card px-3 py-2"
                    aria-label="Next month"
                    >→</Link
                >
            </div>
        </header>

        <section
            class="grid grid-cols-7 gap-1 text-center text-xs text-muted-foreground"
        >
            <span
                v-for="day in ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']"
                :key="day"
                >{{ day }}</span
            >
        </section>
        <section class="grid grid-cols-7 gap-1">
            <span v-for="(_, index) in leading" :key="`empty-${index}`" />
            <Link
                v-for="day in calendar.days"
                :key="day.date"
                :href="`/calendar?month=${calendar.month}&date=${day.date}`"
                class="rounded-organic min-h-16 border p-2 text-left"
                :class="{
                    'border-moneo-deep-teal/10 bg-card':
                        day.expense_level === 'none',
                    'border-moneo-muted-sage bg-moneo-muted-sage/45':
                        day.expense_level === 'low',
                    'border-moneo-warm-cream bg-moneo-warm-cream/75':
                        day.expense_level === 'average',
                    'border-moneo-terracotta/50 bg-moneo-terracotta/35':
                        day.expense_level === 'high',
                }"
            >
                <span class="text-sm">{{ day.day }}</span>
            </Link>
        </section>
        <section class="flex flex-wrap gap-3 text-xs text-muted-foreground">
            <span
                ><i
                    class="mr-1 inline-block size-3 rounded-full bg-moneo-muted-sage/70"
                />Low</span
            >
            <span
                ><i
                    class="mr-1 inline-block size-3 rounded-full bg-moneo-warm-cream"
                />Average</span
            >
            <span
                ><i
                    class="mr-1 inline-block size-3 rounded-full bg-moneo-terracotta/60"
                />High</span
            >
        </section>

        <section
            v-if="activity"
            class="rounded-organic space-y-4 border border-moneo-deep-teal/10 bg-card p-4"
        >
            <header>
                <p class="text-sm text-muted-foreground">
                    {{ activity.weekday }}
                </p>
                <h2
                    class="font-hand text-2xl text-moneo-deep-teal dark:text-moneo-warm-cream"
                >
                    {{ activity.label }}
                </h2>
            </header>
            <div
                v-for="item in activity.expenses"
                :key="`expense-${item.id}`"
                class="flex justify-between gap-4"
            >
                <span
                    >{{ item.category
                    }}<small
                        v-if="item.note"
                        class="block text-muted-foreground"
                        >{{ item.note }}</small
                    ></span
                ><span class="font-money text-moneo-terracotta">{{
                    item.amount_formatted
                }}</span>
            </div>
            <div
                v-for="item in activity.income"
                :key="`income-${item.id}`"
                class="flex justify-between gap-4"
            >
                <span
                    >{{ item.type
                    }}<small
                        v-if="item.note"
                        class="block text-muted-foreground"
                        >{{ item.note }}</small
                    ></span
                ><span class="font-money text-moneo-muted-teal">{{
                    item.amount_formatted
                }}</span>
            </div>
            <div
                v-for="item in activity.savings"
                :key="`savings-${item.id}`"
                class="flex justify-between gap-4"
            >
                <span>{{ item.account }}</span
                ><span class="font-money">{{ item.amount_formatted }}</span>
            </div>
            <div
                v-for="item in activity.debt"
                :key="`debt-${item.id}`"
                class="flex justify-between gap-4"
            >
                <span>{{ item.account }}</span
                ><span class="font-money text-moneo-terracotta">{{
                    item.amount_formatted
                }}</span>
            </div>
            <div class="border-t pt-3 font-money">
                {{ activity.totals.net_formatted }} net
            </div>
        </section>
    </div>
</template>
