<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AppearanceTabs from '@/components/AppearanceTabs.vue';
import Heading from '@/components/Heading.vue';
</script>

<template>
    <Head title="Appearance settings" />

    <div class="space-y-6">
        <Link
            href="/settings"
            class="text-sm text-muted-foreground hover:underline"
        >
            Back to Settings
        </Link>
        <Heading
            variant="small"
            title="Appearance settings"
            description="Update the appearance settings for your account"
        />
        <AppearanceTabs />
    </div>
</template>
