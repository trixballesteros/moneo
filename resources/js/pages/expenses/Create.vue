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
import type { CategoryBucket, CategoryOption } from '@/types';

const props = defineProps<{
    categories: CategoryOption[];
}>();

const page = usePage();
const isGuest = computed(() => page.props.auth.user === null);
const selectedCategory = ref<string | number | null>(null);

const groupedCategories = computed(() => {
    const groups: {
        bucket: CategoryBucket;
        label: string;
        items: CategoryOption[];
    }[] = [
        { bucket: 'needs', label: 'Needs', items: [] },
        { bucket: 'wants', label: 'Wants', items: [] },
    ];

    for (const category of props.categories) {
        const group = groups.find((item) => item.bucket === category.bucket);
        group?.items.push(category);
    }

    return groups.filter((group) => group.items.length > 0);
});
</script>

<template>
    <Head title="Add expense" />

    <div class="flex flex-col gap-6">
        <header class="space-y-1">
            <Link
                :href="add()"
                class="text-sm text-muted-foreground underline-offset-4 hover:underline"
            >
                Back
            </Link>
            <h1
                class="font-hand text-3xl leading-tight text-moneo-deep-teal dark:text-moneo-warm-cream"
            >
                Expense
            </h1>
            <p class="text-sm text-muted-foreground">
                Category, amount, optional note. That's it.
            </p>
        </header>

        <Form
            v-bind="ExpenseController.store.form()"
            class="flex flex-col gap-6"
            v-slot="{ errors, processing }"
        >
            <fieldset class="space-y-3">
                <legend class="text-sm font-medium">What was it?</legend>
                <div
                    v-for="group in groupedCategories"
                    :key="group.bucket"
                    class="space-y-2"
                >
                    <p
                        class="font-hand text-lg text-moneo-olive-gray dark:text-moneo-muted-sage"
                    >
                        {{ group.label }}
                    </p>
                    <div class="flex flex-wrap gap-2">
                        <label
                            v-for="category in group.items"
                            :key="category.key"
                            :class="[
                                'rounded-organic min-h-11 cursor-pointer border px-3 py-2 text-sm',
                                selectedCategory ===
                                (isGuest ? category.key : category.id)
                                    ? 'border-moneo-muted-teal bg-moneo-muted-teal text-moneo-warm-cream'
                                    : 'border-moneo-deep-teal/15 bg-card',
                            ]"
                        >
                            <input
                                v-model="selectedCategory"
                                class="sr-only"
                                type="radio"
                                :name="isGuest ? 'category_key' : 'category_id'"
                                :value="isGuest ? category.key : category.id"
                                required
                            />
                            {{ category.name }}
                        </label>
                    </div>
                </div>
                <InputError
                    :message="errors.category_id || errors.category_key"
                />
            </fieldset>

            <div class="space-y-2">
                <Label for="amount">How much?</Label>
                <div
                    class="rounded-organic shadow-paper flex items-baseline gap-2 border border-moneo-deep-teal/10 bg-card px-4 py-3 dark:border-moneo-warm-cream/10"
                >
                    <span
                        class="font-money text-3xl text-moneo-terracotta"
                        aria-hidden="true"
                    >
                        ₱
                    </span>
                    <Input
                        id="amount"
                        name="amount"
                        inputmode="decimal"
                        autocomplete="off"
                        required
                        placeholder="0.00"
                        class="h-auto border-0 bg-transparent px-0 font-money text-3xl shadow-none focus-visible:ring-0 md:text-3xl"
                    />
                </div>
                <InputError :message="errors.amount" />
            </div>

            <div class="space-y-2">
                <Label for="note">Note (optional)</Label>
                <Input
                    id="note"
                    name="note"
                    maxlength="255"
                    autocomplete="off"
                    placeholder="Coffee, jeep, leftover rice..."
                />
                <InputError :message="errors.note" />
            </div>

            <Button
                type="submit"
                class="rounded-organic shadow-paper min-h-12"
                :disabled="processing"
            >
                <Spinner v-if="processing" />
                Save
            </Button>
        </Form>
    </div>
</template>
