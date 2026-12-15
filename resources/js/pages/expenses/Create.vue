<script setup lang="ts">
import { Form, Head, Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import ExpenseController from '@/actions/App/Http/Controllers/ExpenseController';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { add } from '@/routes';
import type { CategoryOption } from '@/types';

const props = defineProps<{
    categories: CategoryOption[];
    record?: {
        id: number;
        category_id: number | null;
        amount: string;
        note: string | null;
        occurred_on: string;
    } | null;
}>();

const page = usePage();
const isGuest = computed(() => page.props.auth.user === null);
const isEdit = computed(() => props.record != null);
const selectedCategory = ref<string | number | null>(
    props.record?.category_id ?? null,
);
const currencySymbol = computed(() => page.props.currency_symbol ?? '₱');

const categoriesByName = computed(() =>
    [...props.categories].sort((a, b) => a.name.localeCompare(b.name)),
);

const confirmVoid = (event: Event) => {
    if (
        !confirm(
            'Void this expense? It will leave your history but disappear from totals.',
        )
    ) {
        event.preventDefault();
    }
};
</script>

<template>
    <Head :title="isEdit ? 'Edit expense' : 'Add expense'" />

    <div class="flex flex-col gap-6">
        <header class="space-y-1">
            <Link
                :href="isEdit ? '/today' : add()"
                class="text-sm text-muted-foreground underline-offset-4 hover:underline"
            >
                Back
            </Link>
            <h1 class="font-hand text-3xl leading-tight text-foreground">
                {{ isEdit ? 'Edit expense' : 'Expense' }}
            </h1>
            <p class="text-sm text-muted-foreground">
                Category, amount, optional note. That's it.
            </p>
        </header>

        <Form
            v-bind="
                isEdit && record
                    ? { action: `/expenses/${record.id}`, method: 'put' }
                    : ExpenseController.store.form()
            "
            class="flex flex-col gap-6"
            v-slot="{ errors, processing }"
        >
            <fieldset class="space-y-3">
                <legend class="mb-3 text-sm font-medium">Expense category</legend>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                    <label
                        v-for="category in categoriesByName"
                        :key="category.key"
                        class="relative cursor-pointer"
                    >
                        <input
                            v-model="selectedCategory"
                            class="peer sr-only"
                            type="radio"
                            :name="isGuest ? 'category_key' : 'category_id'"
                            :value="isGuest ? category.key : category.id"
                            required
                        />
                        <span
                            class="rounded-organic flex min-h-14 items-center justify-center border bg-card px-3 py-2 text-center text-sm font-medium break-words transition-colors peer-checked:border-primary peer-checked:bg-primary peer-checked:text-primary-foreground peer-focus-visible:ring-2 peer-focus-visible:ring-ring peer-focus-visible:ring-offset-2 peer-focus-visible:ring-offset-background"
                        >
                            {{ category.name }}
                        </span>
                    </label>
                </div>
                <InputError
                    :message="errors.category_id || errors.category_key"
                />
            </fieldset>

            <div class="space-y-2">
                <Label for="amount">How much?</Label>
                <div
                    class="rounded-organic shadow-paper flex items-baseline gap-2 border border-border bg-card px-4 py-3"
                >
                    <span
                        class="font-money text-3xl text-destructive"
                        aria-hidden="true"
                    >
                        {{ currencySymbol }}
                    </span>
                    <Input
                        id="amount"
                        name="amount"
                        inputmode="decimal"
                        autocomplete="off"
                        required
                        placeholder="0.00"
                        :default-value="record?.amount"
                        class="h-auto border-0 bg-transparent px-0 font-money text-3xl shadow-none focus-visible:ring-0 md:text-3xl"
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
                    autocomplete="off"
                    placeholder="Coffee, jeep, leftover rice..."
                    :default-value="record?.note ?? undefined"
                />
                <InputError :message="errors.note" />
            </div>

            <Button
                type="submit"
                class="rounded-organic shadow-paper min-h-12"
                :disabled="processing"
            >
                <Spinner v-if="processing" />
                {{ isEdit ? 'Save changes' : 'Save' }}
            </Button>
        </Form>

        <Form
            v-if="record"
            :action="`/expenses/${record.id}`"
            method="delete"
            class="border-t border-border pt-4"
            @submit="confirmVoid"
        >
            <Button type="submit" variant="ghost" class="text-destructive">
                Void expense
            </Button>
        </Form>
    </div>
</template>
