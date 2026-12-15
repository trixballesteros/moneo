<script setup lang="ts">
import { computed } from 'vue';
import { cn } from '@/lib/utils';

export type NaiveIconName =
    | 'alert-circle'
    | 'alert-triangle'
    | 'arrow-down'
    | 'arrow-left'
    | 'arrow-right'
    | 'arrow-up'
    | 'book'
    | 'calendar'
    | 'check'
    | 'check-circle'
    | 'chevron-down'
    | 'chevron-left'
    | 'chevron-right'
    | 'chevron-up'
    | 'chevrons-up-down'
    | 'circle'
    | 'close'
    | 'copy'
    | 'credit-card'
    | 'edit'
    | 'ellipsis'
    | 'eye'
    | 'eye-off'
    | 'folder'
    | 'grid'
    | 'home'
    | 'info'
    | 'key'
    | 'lock'
    | 'log-out'
    | 'menu'
    | 'minus'
    | 'monitor'
    | 'moon'
    | 'more-vertical'
    | 'panel-left-close'
    | 'panel-left-open'
    | 'plus'
    | 'refresh'
    | 'reports'
    | 'scan'
    | 'search'
    | 'settings'
    | 'shield'
    | 'shield-check'
    | 'shopping-bag'
    | 'spinner'
    | 'sun'
    | 'target'
    | 'trash'
    | 'trophy'
    | 'wallet'
    | 'x-circle';

const icons = import.meta.glob('../../assets/icons/naive/*.svg', {
    eager: true,
    import: 'default',
    query: '?raw',
}) as Record<string, string>;

const props = defineProps<{
    name: NaiveIconName;
    class?: string;
}>();

const svg = computed(
    () => icons[`../../assets/icons/naive/${props.name}.svg`],
);
</script>

<template>
    <span
        :class="cn('inline-flex size-6 shrink-0', props.class)"
        aria-hidden="true"
        v-html="svg"
    />
</template>

<style scoped>
span :deep(svg) {
    display: block;
    width: 100%;
    height: 100%;
}
</style>
