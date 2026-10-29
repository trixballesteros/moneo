<script setup lang="ts">
import NaiveIcon, {
    type NaiveIconName,
} from '@/components/icons/NaiveIcon.vue';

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

const icons: Record<IconName, NaiveIconName> = {
    reports: 'grid',
    today: 'calendar',
    add: 'plus',
    goals: 'trophy',
    settings: 'settings',
    expense: 'shopping-bag',
    income: 'arrow-up',
    savings: 'credit-card',
    debt: 'credit-card',
};
</script>

<template>
    <NaiveIcon :name="icons[name]" :class="className" />
</template>
