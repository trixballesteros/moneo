<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import MoneoIcon from '@/components/MoneoIcon.vue';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { add, goals, reports, settings, today } from '@/routes';

const { isCurrentUrl } = useCurrentUrl();
const tabs = [
    {
        href: reports(),
        icon: 'reports',
        label: 'Reports',
        paths: ['/reports', '/calendar'],
    },
    {
        href: today(),
        icon: 'today',
        label: 'Today',
        paths: ['/today', '/expenses', '/income'],
    },
    {
        href: add(),
        icon: 'add',
        label: 'Add',
        paths: ['/', '/add', '/savings', '/debt'],
    },
    { href: goals(), icon: 'goals', label: 'Goals', paths: ['/goals'] },
    {
        href: settings(),
        icon: 'settings',
        label: 'Settings',
        paths: ['/settings'],
    },
] as const;

const activeTab = computed(() =>
    tabs.find((tab) =>
        tab.paths.some(
            (path) =>
                isCurrentUrl(path) ||
                (path !== '/' && isCurrentUrl(path + '/', undefined, true)),
        ),
    ),
);
</script>

<template>
    <nav
        aria-label="Primary"
        class="fixed inset-x-0 bottom-0 z-40 border-t bg-background/90 px-2 pt-1.5 pb-[max(0.375rem,env(safe-area-inset-bottom))] backdrop-blur-xl md:sticky md:top-0 md:h-dvh md:self-start md:overflow-y-auto md:border-t-0 md:border-r md:bg-card md:p-4 md:backdrop-blur-none lg:p-5"
    >
        <Link
            :href="add()"
            class="mb-8 hidden w-fit items-center gap-2 rounded-lg px-2 pt-2 text-lg font-bold tracking-tight focus-visible:ring-2 focus-visible:ring-ring md:flex"
        >
            <AppLogoIcon class="size-7" />
            Moneo
        </Link>
        <div class="mx-auto grid max-w-lg grid-cols-5 md:grid-cols-1 md:gap-1">
            <Link
                v-for="tab in tabs"
                :key="tab.label"
                :href="tab.href"
                :aria-current="
                    activeTab === tab
                        ? isCurrentUrl(tab.href) || isCurrentUrl('/')
                            ? 'page'
                            : 'location'
                        : undefined
                "
                class="flex min-h-12 flex-col items-center justify-center gap-1 rounded-xl px-1 text-[11px] leading-tight font-medium focus-visible:ring-2 focus-visible:ring-ring md:flex-row md:justify-start md:gap-2 md:px-2 md:text-sm"
                :class="
                    activeTab === tab
                        ? 'text-primary md:bg-primary/10'
                        : 'text-muted-foreground hover:text-foreground md:hover:bg-muted'
                "
            >
                <span
                    class="flex h-7 w-10 shrink-0 items-center justify-center rounded-full md:w-8"
                    :class="
                        activeTab === tab
                            ? 'bg-primary/10 md:bg-transparent'
                            : ''
                    "
                >
                    <MoneoIcon
                        :name="tab.icon"
                        class="size-5"
                        aria-hidden="true"
                    />
                </span>
                <span>{{ tab.label }}</span>
            </Link>
        </div>
    </nav>
</template>
