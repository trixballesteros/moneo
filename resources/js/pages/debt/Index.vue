<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { add } from '@/routes';

const props = defineProps<{
    accounts: {
        id: number;
        name: string;
        original_amount: string;
        remaining_formatted: string;
        payments?: {
            id: number;
            amount_formatted: string;
            note: string | null;
            occurred_on_label: string;
        }[];
    }[];
    manageOnly?: boolean;
}>();
</script>

<template>
    <Head :title="props.manageOnly ? 'Debt accounts' : 'Debt'" />
    <div class="flex flex-col gap-8">
        <header>
            <Link
                :href="manageOnly ? '/settings' : add()"
                class="text-sm text-muted-foreground hover:underline"
                >Back</Link
            >
            <h1
                class="mt-1 font-hand text-3xl text-moneo-deep-teal dark:text-moneo-warm-cream"
            >
                {{ props.manageOnly ? 'Debt accounts' : 'Debt' }}
            </h1>
        </header>
        <section class="space-y-3">
            <h2 class="font-hand text-xl text-moneo-olive-gray">Accounts</h2>
            <p v-if="!accounts.length" class="text-sm text-muted-foreground">
                Create your first debt account.
            </p>
            <div
                v-for="account in accounts"
                :key="account.id"
                class="rounded-organic space-y-3 border border-moneo-deep-teal/10 bg-card px-4 py-3"
            >
                <div class="flex justify-between gap-4">
                    <span>{{ account.name }}</span
                    ><span class="font-money text-moneo-terracotta">{{
                        account.remaining_formatted
                    }}</span>
                </div>
                <div v-if="manageOnly" class="flex gap-2 border-t pt-3">
                    <Form
                        :action="`/debt/accounts/${account.id}`"
                        method="put"
                        class="flex flex-1 gap-2"
                    >
                        <Input
                            name="name"
                            :default-value="account.name"
                            required
                            aria-label="Debt name"
                        />
                        <Input
                            name="original_amount"
                            :default-value="account.original_amount"
                            required
                            inputmode="decimal"
                            aria-label="Original amount"
                        />
                        <Button type="submit" variant="outline">Save</Button>
                    </Form>
                    <Form
                        :action="`/debt/accounts/${account.id}`"
                        method="delete"
                    >
                        <Button
                            type="submit"
                            variant="ghost"
                            class="text-moneo-terracotta"
                            >Archive</Button
                        >
                    </Form>
                </div>
                <ul
                    v-if="!manageOnly && account.payments?.length"
                    class="space-y-2 border-t border-moneo-deep-teal/10 pt-3"
                >
                    <li v-for="payment in account.payments" :key="payment.id">
                        <Link
                            :href="`/debt/payments/${payment.id}/edit`"
                            class="flex justify-between gap-4 text-sm"
                        >
                            <span>
                                {{ payment.occurred_on_label }}
                                <span
                                    v-if="payment.note"
                                    class="block text-muted-foreground"
                                    >{{ payment.note }}</span
                                >
                            </span>
                            <span class="font-money">{{
                                payment.amount_formatted
                            }}</span>
                        </Link>
                    </li>
                </ul>
            </div>
        </section>
        <Form
            v-if="!manageOnly"
            action="/debt/accounts"
            method="post"
            class="space-y-4"
            v-slot="{ errors, processing }"
        >
            <h2 class="font-hand text-xl text-moneo-olive-gray">Add debt</h2>
            <Label for="name">Name</Label
            ><Input
                id="name"
                name="name"
                required
                placeholder="Credit card"
            /><InputError :message="errors.name" />
            <Label for="original_amount">Original amount</Label
            ><Input
                id="original_amount"
                name="original_amount"
                inputmode="decimal"
                required
                placeholder="0.00"
            /><InputError :message="errors.original_amount" />
            <Button type="submit" class="rounded-organic" :disabled="processing"
                ><Spinner v-if="processing" />Save debt</Button
            >
        </Form>
        <Form
            v-if="accounts.length && !manageOnly"
            action="/debt/payments"
            method="post"
            class="space-y-4"
            v-slot="{ errors, processing }"
        >
            <h2 class="font-hand text-xl text-moneo-olive-gray">Add payment</h2>
            <Label for="debt_account_id">Account</Label
            ><select
                id="debt_account_id"
                name="debt_account_id"
                required
                class="rounded-organic h-10 w-full border bg-card px-3"
            >
                <option
                    v-for="account in accounts"
                    :key="account.id"
                    :value="account.id"
                >
                    {{ account.name }}
                </option></select
            ><InputError :message="errors.debt_account_id" />
            <Label for="amount">Amount</Label
            ><Input
                id="amount"
                name="amount"
                inputmode="decimal"
                required
                placeholder="0.00"
            /><InputError :message="errors.amount" />
            <Label for="note">Note (optional)</Label
            ><Input id="note" name="note" maxlength="255" /><Button
                type="submit"
                class="rounded-organic"
                :disabled="processing"
                ><Spinner v-if="processing" />Save</Button
            >
        </Form>
    </div>
</template>
