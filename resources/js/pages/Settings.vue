<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AppearanceTabs from '@/components/AppearanceTabs.vue';
import { login } from '@/routes';
/* @chisel-registration */
import { register } from '@/routes';
/* @end-chisel-registration */
</script>

<template>
    <Head title="Settings" />

    <div class="flex flex-col gap-8">
        <header class="space-y-2">
            <h1
                class="font-hand text-3xl leading-tight text-moneo-deep-teal dark:text-moneo-warm-cream"
            >
                Settings
            </h1>
            <p class="text-sm text-muted-foreground">
                Log in to save your records. Appearance stays on this device.
            </p>
        </header>

        <section class="space-y-3">
            <p class="text-sm font-medium">Appearance</p>
            <AppearanceTabs />
        </section>

        <section class="space-y-3">
            <p class="text-sm text-muted-foreground">
                Create an account when you are ready to keep what you record.
            </p>
            <div class="flex flex-wrap gap-3">
                <Link
                    :href="login()"
                    class="rounded-organic shadow-paper inline-flex min-h-11 items-center bg-moneo-muted-teal px-4 text-sm text-moneo-warm-cream"
                >
                    Log in
                </Link>
                <!-- @chisel-registration -->
                <Link
                    :href="register()"
                    class="rounded-organic inline-flex min-h-11 items-center border border-moneo-deep-teal/15 px-4 text-sm"
                >
                    Register
                </Link>
                <!-- @end-chisel-registration -->
            </div>
        </section>
    </div>
</template>
