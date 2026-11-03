<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import { useKeenSlider } from 'keen-slider/vue';
import 'keen-slider/keen-slider.min.css';
import { create } from '@/routes/expenses';

const actions = [
    {
        href: create(),
        image: '/images/expense.png',
        live: true,
        name: 'expense' as const,
        title: 'Expense',
        hint: 'Money out',
        tone: 'text-moneo-terracotta',
    },
    {
        href: '/add/income',
        image: '/images/income.png',
        live: true,
        name: 'income' as const,
        title: 'Gain / Income',
        hint: 'Money in',
        tone: 'text-moneo-muted-teal',
    },
    {
        href: '/savings',
        image: '/images/savings.png',
        live: true,
        name: 'savings' as const,
        title: 'Savings',
        hint: 'Build a balance',
        tone: 'text-moneo-olive-gray',
    },
    {
        href: '/debt',
        image: '/images/debt.png',
        live: true,
        name: 'debt' as const,
        title: 'Debt Payment',
        hint: 'Pay it down',
        tone: 'text-moneo-olive-gray',
    },
];

const activeIndex = ref(0);
const [sliderRef, slider] = useKeenSlider<HTMLDivElement>({
    loop: true,
    slides: { perView: 1, spacing: 12 },
    breakpoints: {
        '(min-width: 768px)': { slides: { perView: 4, spacing: 12 } },
    },
    slideChanged(instance) {
        activeIndex.value = instance.track.details.rel;
    },
});
</script>

<template>
    <Head title="Add" />

    <div
        class="-mx-4 flex min-h-[calc(100dvh-7rem)] flex-col gap-6 px-4 pb-4 md:min-h-[calc(100dvh-6.5rem)]"
    >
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

        <div
            ref="sliderRef"
            class="keen-slider min-h-[min(70vh,42rem)] flex-1 overflow-visible"
        >
            <component
                :is="action.live ? Link : 'div'"
                v-for="action in actions"
                :key="action.title"
                v-bind="action.live && action.href ? { href: action.href } : {}"
                :class="[
                    'keen-slider__slide relative flex min-h-[min(70vh,42rem)] flex-col items-center justify-end gap-3 overflow-visible rounded-3xl border border-white/60 bg-white/35 px-6 pb-12 pt-32 shadow-[0_8px_32px_rgb(26_105_62_/_0.08)] backdrop-blur-xl',
                    action.live
                        ? 'transition-transform active:translate-y-px'
                        : 'cursor-not-allowed opacity-55',
                ]"
                :aria-disabled="action.live ? undefined : true"
            >
                <img
                    :src="action.image"
                    :alt="`${action.title} illustration`"
                    class="absolute inset-x-6 top-[-12%] z-10 h-[72%] w-[calc(100%-3rem)] object-contain"
                />
                <span class="relative z-20 flex flex-col items-center text-center font-sans">
                    <span class="font-hand text-3xl text-moneo-muted-teal">{{
                        action.title
                    }}</span>
                    <span class="mt-1 text-sm text-muted-foreground">{{
                        action.hint
                    }}</span>
                </span>
            </component>
        </div>
        <div
            class="flex justify-center gap-2 md:hidden"
            aria-label="Add categories"
        >
            <button
                v-for="(action, index) in actions"
                :key="action.title"
                type="button"
                class="size-2 rounded-full"
                :class="
                    index === activeIndex
                        ? 'bg-moneo-muted-teal'
                        : 'bg-moneo-deep-teal/20'
                "
                :aria-label="`Show ${action.title}`"
                @click="slider?.moveToIdx(index)"
            />
        </div>
    </div>
</template>
