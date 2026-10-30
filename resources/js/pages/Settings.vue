<script setup lang="ts">
import { computed, ref } from 'vue';
import { Form, Head, Link } from '@inertiajs/vue3';
import AppearanceTabs from '@/components/AppearanceTabs.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

defineProps<{
    categories?: { id: number; name: string; bucket: string }[];
    incomeTypes?: { id: number; name: string }[];
    buckets?: { value: string; label: string }[];
    currency?: string;
    currencies?: { value: string; label: string; symbol: string }[];
}>();

const exportOpen = ref(false);
const localDate = (date: Date): string => {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');

    return `${year}-${month}-${day}`;
};
const exportStartDate = ref(`${new Date().getFullYear()}-01-01`);
const exportEndDate = ref(localDate(new Date()));
const exportUrl = computed(() => {
    const params = new URLSearchParams({
        start_date: exportStartDate.value,
        end_date: exportEndDate.value,
    });

    return `/export?${params.toString()}`;
});
</script>

<template>
    <Head title="Settings" />
    <div class="flex flex-col gap-8">
        <header class="space-y-2">
            <h1
                class="font-hand text-3xl text-moneo-deep-teal dark:text-moneo-warm-cream"
            >
                Settings
            </h1>
            <p class="text-sm text-muted-foreground">
                Shape Moneo around the way you think about money.
            </p>
        </header>

        <section class="grid items-stretch gap-x-3 gap-y-3 sm:grid-cols-2">
            <Link
                href="/settings/profile"
                class="rounded-organic h-full border bg-card p-4"
            >
                <p class="font-hand text-xl text-moneo-deep-teal">Profile</p>
                <p class="mt-1 text-sm text-muted-foreground">
                    Name, email, and account security.
                </p>
            </Link>
            <Dialog v-model:open="exportOpen">
                <DialogTrigger as-child>
                    <button
                        type="button"
                        class="rounded-organic h-full border bg-card p-4 text-left"
                    >
                        <p class="font-hand text-xl text-moneo-deep-teal">
                            Export workbook
                        </p>
                        <p class="mt-1 text-sm text-muted-foreground">
                            Download your records as an Excel workbook.
                        </p>
                    </button>
                </DialogTrigger>
                <DialogContent>
                    <DialogHeader>
                        <DialogTitle>Export workbook</DialogTitle>
                        <DialogDescription>
                            Choose the date range for the records you want to
                            download.
                        </DialogDescription>
                    </DialogHeader>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-2">
                            <Label for="export-start-date">From</Label>
                            <Input
                                id="export-start-date"
                                v-model="exportStartDate"
                                type="date"
                            />
                        </div>
                        <div class="space-y-2">
                            <Label for="export-end-date">To</Label>
                            <Input
                                id="export-end-date"
                                v-model="exportEndDate"
                                type="date"
                            />
                        </div>
                    </div>
                    <DialogFooter>
                        <a
                            :href="exportUrl"
                            class="rounded-organic inline-flex h-10 items-center justify-center bg-moneo-deep-teal px-4 text-sm text-moneo-warm-cream"
                            @click="exportOpen = false"
                        >
                            Download workbook
                        </a>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
            <Link
                href="/settings/savings"
                class="rounded-organic h-full border bg-card p-4"
            >
                <p class="font-hand text-xl text-moneo-deep-teal">
                    Savings accounts
                </p>
                <p class="mt-1 text-sm text-muted-foreground">
                    Manage actual savings account balances.
                </p>
            </Link>
            <Link
                href="/settings/debt"
                class="rounded-organic h-full border bg-card p-4"
            >
                <p class="font-hand text-xl text-moneo-deep-teal">
                    Debt accounts
                </p>
                <p class="mt-1 text-sm text-muted-foreground">
                    Manage debt account balances.
                </p>
            </Link>
            <section class="rounded-organic space-y-4 border bg-card p-4">
                <div class="space-y-2">
                    <h2 class="font-hand text-2xl text-moneo-olive-gray">
                        Expense categories
                    </h2>
                    <p class="text-sm text-muted-foreground">
                        Archived categories remain in historical records.
                    </p>
                </div>
                <div class="space-y-3">
                    <div
                        v-for="category in categories"
                        :key="category.id"
                        class="rounded-organic flex flex-wrap items-end gap-2 bg-moneo-muted-sage/20 p-3"
                    >
                        <Form
                            :action="`/settings/categories/${category.id}`"
                            method="put"
                            class="flex min-w-0 flex-1 flex-wrap items-end gap-2"
                            v-slot="{ errors, processing }"
                        >
                            <div class="min-w-32 flex-1 space-y-1">
                                <Label :for="`category-name-${category.id}`"
                                    >Name</Label
                                >
                                <Input
                                    :id="`category-name-${category.id}`"
                                    name="name"
                                    required
                                    :default-value="category.name"
                                />
                                <InputError :message="errors.name" />
                            </div>
                            <div class="w-32 space-y-1">
                                <Label :for="`category-bucket-${category.id}`"
                                    >Bucket</Label
                                >
                                <select
                                    :id="`category-bucket-${category.id}`"
                                    name="bucket"
                                    class="rounded-organic h-9 w-full border bg-background px-2 text-sm"
                                >
                                    <option
                                        v-for="bucket in buckets"
                                        :key="bucket.value"
                                        :value="bucket.value"
                                        :selected="
                                            category.bucket === bucket.value
                                        "
                                    >
                                        {{ bucket.label }}
                                    </option>
                                </select>
                                <InputError :message="errors.bucket" />
                            </div>
                            <Button
                                type="submit"
                                class="rounded-organic"
                                :disabled="processing"
                                >Save</Button
                            >
                        </Form>
                        <Form
                            :action="`/settings/categories/${category.id}`"
                            method="delete"
                        >
                            <button
                                type="submit"
                                class="text-sm text-muted-foreground hover:text-moneo-terracotta"
                                :aria-label="`Archive ${category.name}`"
                            >
                                Archive
                            </button>
                        </Form>
                    </div>
                </div>
                <Form
                    action="/settings/categories"
                    method="post"
                    class="grid gap-4 sm:grid-cols-[1fr_auto_auto]"
                    v-slot="{ errors, processing }"
                >
                    <div class="space-y-2">
                        <Label for="category-name">New category</Label
                        ><Input
                            id="category-name"
                            name="name"
                            required
                            placeholder="Subscriptions"
                        /><InputError :message="errors.name" />
                    </div>
                    <div class="space-y-2">
                        <Label for="category-bucket">Bucket</Label
                        ><select
                            id="category-bucket"
                            name="bucket"
                            class="rounded-organic h-10 w-full border bg-background px-3"
                        >
                            <option
                                v-for="bucket in buckets"
                                :key="bucket.value"
                                :value="bucket.value"
                            >
                                {{ bucket.label }}
                            </option></select
                        ><InputError :message="errors.bucket" />
                    </div>
                    <Button
                        type="submit"
                        class="rounded-organic self-end"
                        :disabled="processing"
                        >Add</Button
                    >
                </Form>
            </section>

            <section class="rounded-organic space-y-4 border bg-card p-4">
                <div>
                    <h2 class="font-hand text-2xl text-moneo-olive-gray">
                        Income types
                    </h2>
                    <p class="text-sm text-muted-foreground">
                        Use the names that make sense for your income.
                    </p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <span
                        v-for="type in incomeTypes"
                        :key="type.id"
                        class="rounded-organic flex items-center gap-1 bg-moneo-muted-teal/15 px-3 py-1 text-sm"
                    >
                        <Form
                            :action="`/settings/income-types/${type.id}`"
                            method="put"
                            class="flex items-center gap-1"
                        >
                            <Input
                                name="name"
                                :default-value="type.name"
                                class="h-7 w-32"
                                required
                                aria-label="Income type name"
                            />
                            <button
                                type="submit"
                                class="text-moneo-muted-teal"
                                :aria-label="`Save ${type.name}`"
                            >
                                ✓
                            </button>
                        </Form>
                        <Form
                            :action="`/settings/income-types/${type.id}`"
                            method="delete"
                            class="ml-1 inline"
                        >
                            <button
                                type="submit"
                                class="text-muted-foreground hover:text-moneo-terracotta"
                                :aria-label="`Archive ${type.name}`"
                            >
                                ×
                            </button>
                        </Form>
                    </span>
                </div>
                <Form
                    action="/settings/income-types"
                    method="post"
                    class="flex gap-3"
                    v-slot="{ errors, processing }"
                >
                    <div class="min-w-0 flex-1 space-y-2">
                        <Label for="income-type-name">New income type</Label
                        ><Input
                            id="income-type-name"
                            name="name"
                            required
                            placeholder="Freelance"
                        /><InputError :message="errors.name" />
                    </div>
                    <Button
                        type="submit"
                        class="rounded-organic self-end"
                        :disabled="processing"
                        >Add</Button
                    >
                </Form>
            </section>

            <Link
                href="/settings/security"
                class="rounded-organic block h-full border bg-card p-4"
            >
                <h2 class="font-hand text-2xl text-moneo-olive-gray">
                    Security
                </h2>
                <p class="mt-1 text-sm text-muted-foreground">
                    Keep your password and sign-in options secure.
                </p>
            </Link>

            <section
                v-if="currencies?.length"
                class="rounded-organic space-y-4 border bg-card p-4"
            >
                <h2 class="font-hand text-2xl text-moneo-olive-gray">
                    Currency
                </h2>
                <p class="text-sm text-muted-foreground">
                    Display symbol only. Amounts stay as you entered them.
                </p>
                <Form
                    action="/settings/currency"
                    method="put"
                    class="flex flex-wrap items-end gap-3"
                    v-slot="{ errors, processing }"
                >
                    <div class="min-w-48 flex-1 space-y-2">
                        <Label for="currency">Currency</Label>
                        <select
                            id="currency"
                            name="currency"
                            class="rounded-organic h-10 w-full border bg-background px-3"
                        >
                            <option
                                v-for="option in currencies"
                                :key="option.value"
                                :value="option.value"
                                :selected="currency === option.value"
                            >
                                {{ option.label }}
                            </option>
                        </select>
                        <InputError :message="errors.currency" />
                    </div>
                    <Button
                        type="submit"
                        class="rounded-organic"
                        :disabled="processing"
                        >Save</Button
                    >
                </Form>
            </section>
            <section class="rounded-organic space-y-4 border bg-card p-4">
                <h2 class="font-hand text-2xl text-moneo-olive-gray">
                    Appearance
                </h2>
                <AppearanceTabs />
            </section>
        </section>
    </div>
</template>
