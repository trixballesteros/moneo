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
        starting_balance: string;
        balance_formatted: string;
        entries?: {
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
    <Head :title="props.manageOnly ? 'Savings accounts' : 'Savings'" />
    <div class="flex flex-col gap-8">
        <header>
            <Link
                :href="manageOnly ? '/settings' : add()"
                class="text-sm text-muted-foreground hover:underline"
                >Back</Link
            >
            <h1 class="mt-1 font-hand text-3xl text-foreground">
                {{ props.manageOnly ? 'Savings accounts' : 'Savings' }}
            </h1>
        </header>
        <section class="space-y-3">
            <h2 class="font-hand text-xl text-muted-foreground">Accounts</h2>
            <p v-if="!accounts.length" class="text-sm text-muted-foreground">
                Create your first savings account.
            </p>
            <div
                v-for="account in accounts"
                :key="account.id"
                class="rounded-organic space-y-3 border border-border bg-card px-4 py-3"
            >
                <div class="flex justify-between gap-4">
                    <span>{{ account.name }}</span
                    ><span class="font-money text-primary">{{
                        account.balance_formatted
                    }}</span>
                </div>
                <div v-if="manageOnly" class="flex gap-2 border-t pt-3">
                    <Form
                        :action="`/savings/accounts/${account.id}`"
                        method="put"
                        class="flex flex-1 gap-2"
                    >
                        <Input
                            name="name"
                            :default-value="account.name"
                            required
                            aria-label="Account name"
                        />
                        <Input
                            name="starting_balance"
                            :default-value="account.starting_balance"
                            required
                            inputmode="decimal"
                            aria-label="Starting balance"
                        />
                        <Button type="submit" variant="outline">Save</Button>
                    </Form>
                    <Form
                        :action="`/savings/accounts/${account.id}`"
                        method="delete"
                    >
                        <Button
                            type="submit"
                            variant="ghost"
                            class="text-destructive"
                            >Archive</Button
                        >
                    </Form>
                </div>
                <ul
                    v-if="!manageOnly && account.entries?.length"
                    class="space-y-2 border-t border-border pt-3"
                >
                    <li v-for="entry in account.entries" :key="entry.id">
                        <Link
                            :href="`/savings/entries/${entry.id}/edit`"
                            class="flex justify-between gap-4 text-sm"
                        >
                            <span>
                                {{ entry.occurred_on_label }}
                                <span
                                    v-if="entry.note"
                                    class="block text-muted-foreground"
                                    >{{ entry.note }}</span
                                >
                            </span>
                            <span class="font-money">{{
                                entry.amount_formatted
                            }}</span>
                        </Link>
                    </li>
                </ul>
            </div>
        </section>
        <Form
            v-if="!manageOnly"
            action="/savings/accounts"
            method="post"
            class="space-y-4"
            v-slot="{ errors, processing }"
        >
            <h2 class="font-hand text-xl text-muted-foreground">Add account</h2>
            <Label for="name">Bank / account name</Label
            ><Input
                id="name"
                name="name"
                required
                placeholder="BPI"
            /><InputError :message="errors.name" />
            <Label for="starting_balance">Starting balance</Label
            ><Input
                id="starting_balance"
                name="starting_balance"
                inputmode="decimal"
                required
                placeholder="0.00"
            /><InputError :message="errors.starting_balance" />
            <Button type="submit" class="rounded-organic" :disabled="processing"
                ><Spinner v-if="processing" />Save account</Button
            >
        </Form>
        <Form
            v-if="accounts.length && !manageOnly"
            action="/savings/entries"
            method="post"
            class="space-y-4"
            v-slot="{ errors, processing }"
        >
            <h2 class="font-hand text-xl text-muted-foreground">
                Record savings activity
            </h2>
            <Label for="savings_account_id">Account</Label
            ><select
                id="savings_account_id"
                name="savings_account_id"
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
            ><InputError :message="errors.savings_account_id" />
            <Label for="direction">Entry type</Label>
            <select
                id="direction"
                name="direction"
                class="rounded-organic h-10 w-full border bg-card px-3"
            >
                <option value="deposit">Deposit</option>
                <option value="withdrawal">Withdrawal</option>
            </select>
            <InputError :message="errors.direction" />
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
