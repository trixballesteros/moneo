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
    | 'close'
    | 'copy'
    | 'credit-card'
    | 'edit'
    | 'ellipsis'
    | 'eye-off'
    | 'eye'
    | 'folder'
    | 'grid'
    | 'home'
    | 'key'
    | 'lock'
    | 'menu'
    | 'minus'
    | 'moon'
    | 'more-vertical'
    | 'plus'
    | 'refresh'
    | 'search'
    | 'settings'
    | 'shield'
    | 'shopping-bag'
    | 'spinner'
    | 'sun'
    | 'trash'
    | 'trophy'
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

const svg = computed(() => {
    const path = Object.keys(icons).find((key) =>
        key.endsWith(`/${props.name}.svg`),
    );

    return path ? icons[path] : '';
});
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
