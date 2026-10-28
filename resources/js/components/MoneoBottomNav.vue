<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import MoneoIcon from '@/components/MoneoIcon.vue';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { add, goals, reports, today } from '@/routes';
import { edit as editProfile } from '@/routes/profile';
import { cn } from '@/lib/utils';

const { isCurrentUrl, isCurrentOrParentUrl } = useCurrentUrl();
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
                        isCurrentUrl(reports())
                            ? 'text-moneo-muted-teal dark:text-moneo-muted-sage'
                            : 'text-moneo-olive-gray',
                    )
                "
            >
                <MoneoIcon name="reports" />
                <span>Reports</span>
            </Link>

            <Link
                :href="today()"
                :class="
                    cn(
                        'flex min-h-11 flex-col items-center gap-0.5 px-1 text-[11px]',
                        isCurrentUrl(today())
                            ? 'text-moneo-muted-teal dark:text-moneo-muted-sage'
                            : 'text-moneo-olive-gray',
                    )
                "
            >
                <MoneoIcon name="today" />
                <span>Today</span>
            </Link>

            <div class="flex justify-center">
                <Link
                    :href="add()"
                    :class="
                        cn(
                            'rounded-organic-plus shadow-paper -mt-7 flex size-16 items-center justify-center bg-moneo-muted-teal text-moneo-warm-cream',
                            isCurrentOrParentUrl(add()) &&
                                'ring-2 ring-moneo-deep-teal/30 dark:ring-moneo-warm-cream/30',
                        )
                    "
                    aria-label="Add"
                >
                    <span class="font-hand text-4xl leading-none">+</span>
                </Link>
            </div>

            <Link
                :href="goals()"
                :class="
                    cn(
                        'flex min-h-11 flex-col items-center gap-0.5 px-1 text-[11px]',
                        isCurrentUrl(goals())
                            ? 'text-moneo-muted-teal dark:text-moneo-muted-sage'
                            : 'text-moneo-olive-gray',
                    )
                "
            >
                <MoneoIcon name="goals" />
                <span>Goals</span>
            </Link>

            <Link
                :href="editProfile()"
                :class="
                    cn(
                        'flex min-h-11 flex-col items-center gap-0.5 px-1 text-[11px]',
                        isCurrentOrParentUrl('/settings')
                            ? 'text-moneo-muted-teal dark:text-moneo-muted-sage'
                            : 'text-moneo-olive-gray',
                    )
                "
            >
                <MoneoIcon name="settings" class="size-5" />
                <span>Settings</span>
            </Link>
        </div>
    </nav>
</template>
