<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { add } from '@/routes';

defineProps<{ types: string[] }>();
</script>

<template>
    <Head title="Add income" />
    <div class="flex flex-col gap-6">
        <header class="space-y-1">
            <Link
                :href="add()"
                class="text-sm text-muted-foreground hover:underline"
                >Back</Link
            >
            <h1
                class="font-hand text-3xl text-moneo-deep-teal dark:text-moneo-warm-cream"
            >
                Gain / Income
            </h1>
            <p class="text-sm text-muted-foreground">
                Record money that came in.
            </p>
        </header>
        <Form
            action="/income"
            method="post"
            class="flex flex-col gap-5"
            v-slot="{ errors, processing }"
        >
            <div class="space-y-2">
                <Label for="income_type">Type</Label>
                <select
                    id="income_type"
                    name="income_type"
                    required
                    class="rounded-organic h-10 w-full border border-moneo-deep-teal/15 bg-card px-3"
                >
                    <option v-for="type in types" :key="type" :value="type">
                        {{ type }}
                    </option>
                </select>
                <InputError :message="errors.income_type" />
            </div>
            <div class="space-y-2">
                <Label for="amount">How much?</Label>
                <Input
                    id="amount"
                    name="amount"
                    inputmode="decimal"
                    required
                    placeholder="0.00"
                    class="font-money text-2xl"
                />
                <InputError :message="errors.amount" />
            </div>
            <div class="space-y-2">
                <Label for="note">Note (optional)</Label>
                <Input
                    id="note"
                    name="note"
                    maxlength="255"
                    placeholder="October salary..."
                />
                <InputError :message="errors.note" />
            </div>
            <Button
                type="submit"
                class="rounded-organic min-h-12"
                :disabled="processing"
                ><Spinner v-if="processing" />Save</Button
            >
        </Form>
    </div>
</template>
