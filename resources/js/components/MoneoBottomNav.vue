<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import MoneoIcon from '@/components/MoneoIcon.vue';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { add, goals, reports, settings, today } from '@/routes';
import { cn } from '@/lib/utils';

const { isCurrentUrl, isCurrentOrParentUrl } = useCurrentUrl();
const isAddActive = computed(() => isCurrentUrl(add()) || isCurrentUrl('/'));

const activeNavItemClass =
    '-mt-7 flex size-16 flex-col items-center justify-center gap-0.5 rounded-organic-plus bg-moneo-muted-teal px-1 text-moneo-warm-cream shadow-paper dark:text-moneo-warm-cream';
const inactiveNavItemClass =
    'flex min-h-11 flex-col items-center justify-center gap-0.5 px-1 text-[11px] text-moneo-olive-gray';
</script>

<template>
    <nav
        class="fixed inset-x-0 bottom-0 z-40 border-t border-moneo-deep-teal/15 bg-card/95 px-2 pt-2 shadow-[0_-2px_0_rgb(42_67_67_/_0.08)] backdrop-blur-sm dark:border-moneo-warm-cream/15"
        style="padding-bottom: max(0.65rem, env(safe-area-inset-bottom))"
        aria-label="Primary"
    >
        <div class="mx-auto grid max-w-lg grid-cols-5 items-end">
            <Link
                :href="reports()"
                :class="
                    cn(
                        'flex min-h-11 flex-col items-center gap-0.5 px-1 text-[11px]',
                        isCurrentOrParentUrl(reports())
                            ? activeNavItemClass
                            : inactiveNavItemClass,
                    )
                "
            >
                <MoneoIcon
                    name="reports"
                    :class="isCurrentOrParentUrl(reports()) ? 'size-7' : ''"
                />
                <span v-if="!isCurrentOrParentUrl(reports())">Reports</span>
            </Link>

            <Link
                :href="today()"
                :class="
                    cn(
                        'flex min-h-11 flex-col items-center gap-0.5 px-1 text-[11px]',
                        isCurrentOrParentUrl(today())
                            ? activeNavItemClass
                            : inactiveNavItemClass,
                    )
                "
            >
                <MoneoIcon
                    name="today"
                    :class="isCurrentOrParentUrl(today()) ? 'size-7' : ''"
                />
                <span v-if="!isCurrentOrParentUrl(today())">Today</span>
            </Link>

            <div class="flex justify-center">
                <Link
                    :href="add()"
                    :class="
                        cn(
                            'transition-colors',
                            isAddActive
                                ? `${activeNavItemClass} ring-2 ring-moneo-deep-teal/30 dark:ring-moneo-warm-cream/30`
                                : inactiveNavItemClass,
                        )
                    "
                    aria-label="Add"
                >
                    <span
                        class="font-hand leading-none"
                        :class="isAddActive ? 'text-4xl' : 'text-2xl'"
                        >+</span
                    >
                    <span v-if="!isAddActive">Add</span>
                </Link>
            </div>

            <Link
                :href="goals()"
                :class="
                    cn(
                        'flex min-h-11 flex-col items-center gap-0.5 px-1 text-[11px]',
                        isCurrentOrParentUrl(goals())
                            ? activeNavItemClass
                            : inactiveNavItemClass,
                    )
                "
            >
                <MoneoIcon
                    name="goals"
                    :class="isCurrentOrParentUrl(goals()) ? 'size-7' : ''"
                />
                <span v-if="!isCurrentOrParentUrl(goals())">Goals</span>
            </Link>

            <Link
                :href="settings()"
                :class="
                    cn(
                        'flex min-h-11 flex-col items-center gap-0.5 px-1 text-[11px]',
                        isCurrentOrParentUrl('/settings')
                            ? activeNavItemClass
                            : inactiveNavItemClass,
                    )
                "
            >
                <MoneoIcon
                    name="settings"
                    class="size-5"
                    :class="isCurrentOrParentUrl('/settings') ? 'size-7' : ''"
                />
                <span v-if="!isCurrentOrParentUrl('/settings')">Settings</span>
            </Link>
        </div>
    </nav>
</template>
