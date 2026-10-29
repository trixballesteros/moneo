<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';

const props = defineProps<{
    entry: {
        id: number;
        account: string;
        amount: string;
        note: string | null;
        occurred_on: string;
    };
}>();

const confirmVoid = (event: Event) => {
    if (
        !confirm(
            'Void this savings entry? It will disappear from totals and the account balance.',
        )
    ) {
        event.preventDefault();
    }
};
</script>

<template>
    <Head title="Edit savings" />
    <div class="flex flex-col gap-6">
        <header class="space-y-1">
            <Link
                href="/savings"
                class="text-sm text-muted-foreground hover:underline"
                >Back</Link
            >
            <h1
                class="font-hand text-3xl text-moneo-deep-teal dark:text-moneo-warm-cream"
            >
                Edit savings
            </h1>
            <p class="text-sm text-muted-foreground">{{ entry.account }}</p>
        </header>
        <Form
            :action="`/savings/entries/${entry.id}`"
            method="put"
            class="flex flex-col gap-4"
            v-slot="{ errors, processing }"
        >
            <div class="space-y-2">
                <Label for="amount">Amount</Label>
                <Input
                    id="amount"
                    name="amount"
                    inputmode="decimal"
                    required
                    :default-value="entry.amount"
                    class="font-money text-2xl"
                />
                <InputError :message="errors.amount" />
            </div>
            <div class="space-y-2">
                <Label for="occurred_on">When?</Label>
                <Input
                    id="occurred_on"
                    name="occurred_on"
                    type="date"
                    required
                    :default-value="entry.occurred_on"
                />
                <InputError :message="errors.occurred_on" />
            </div>
            <div class="space-y-2">
                <Label for="note">Note (optional)</Label>
                <Input
                    id="note"
                    name="note"
                    maxlength="255"
                    :default-value="entry.note ?? undefined"
                />
                <InputError :message="errors.note" />
            </div>
            <Button
                type="submit"
                class="rounded-organic min-h-12"
                :disabled="processing"
            >
                <Spinner v-if="processing" />Save changes
            </Button>
        </Form>
        <Form
            :action="`/savings/entries/${entry.id}`"
            method="delete"
            class="border-t border-moneo-deep-teal/10 pt-4"
            @submit="confirmVoid"
        >
            <Button type="submit" variant="ghost" class="text-moneo-terracotta">
                Void entry
            </Button>
        </Form>
    </div>
</template>
