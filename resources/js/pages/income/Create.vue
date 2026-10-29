<script setup lang="ts">
import { Form, Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { add } from '@/routes';

const props = defineProps<{
    types: string[];
    record?: {
        id: number;
        income_type: string | null;
        amount: string;
        note: string | null;
        occurred_on: string;
    } | null;
}>();

const page = usePage();
const isEdit = computed(() => props.record != null);
const currencySymbol = computed(() => page.props.currency_symbol ?? '₱');

const confirmVoid = (event: Event) => {
    if (
        !confirm(
            'Void this income? It will leave your history but disappear from totals.',
        )
    ) {
        event.preventDefault();
    }
};
</script>

<template>
    <Head :title="isEdit ? 'Edit income' : 'Add income'" />
    <div class="flex flex-col gap-6">
        <header class="space-y-1">
            <Link
                :href="isEdit ? '/today' : add()"
                class="text-sm text-muted-foreground hover:underline"
                >Back</Link
            >
            <h1
                class="font-hand text-3xl text-moneo-deep-teal dark:text-moneo-warm-cream"
            >
                {{ isEdit ? 'Edit income' : 'Gain / Income' }}
            </h1>
            <p class="text-sm text-muted-foreground">
                Record money that came in.
            </p>
        </header>
        <Form
            :action="isEdit && record ? `/income/${record.id}` : '/income'"
            :method="isEdit ? 'put' : 'post'"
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
                    <option
                        v-for="type in types"
                        :key="type"
                        :value="type"
                        :selected="record?.income_type === type"
                    >
                        {{ type }}
                    </option>
                </select>
                <InputError :message="errors.income_type" />
            </div>
            <div class="space-y-2">
                <Label for="amount">How much?</Label>
                <div class="flex items-baseline gap-2">
                    <span class="font-money text-xl" aria-hidden="true">{{
                        currencySymbol
                    }}</span>
                    <Input
                        id="amount"
                        name="amount"
                        inputmode="decimal"
                        required
                        placeholder="0.00"
                        :default-value="record?.amount"
                        class="font-money text-2xl"
                    />
                </div>
                <InputError :message="errors.amount" />
            </div>
            <div v-if="isEdit" class="space-y-2">
                <Label for="occurred_on">When?</Label>
                <Input
                    id="occurred_on"
                    name="occurred_on"
                    type="date"
                    required
                    :default-value="record?.occurred_on"
                />
                <InputError :message="errors.occurred_on" />
            </div>
            <div class="space-y-2">
                <Label for="note">Note (optional)</Label>
                <Input
                    id="note"
                    name="note"
                    maxlength="255"
                    placeholder="October salary..."
                    :default-value="record?.note ?? undefined"
                />
                <InputError :message="errors.note" />
            </div>
            <Button
                type="submit"
                class="rounded-organic min-h-12"
                :disabled="processing"
                ><Spinner v-if="processing" />{{
                    isEdit ? 'Save changes' : 'Save'
                }}</Button
            >
        </Form>
        <Form
            v-if="record"
            :action="`/income/${record.id}`"
            method="delete"
            class="border-t border-moneo-deep-teal/10 pt-4"
            @submit="confirmVoid"
        >
            <Button type="submit" variant="ghost" class="text-moneo-terracotta">
                Void income
            </Button>
        </Form>
    </div>
</template>
