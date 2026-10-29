<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { add } from '@/routes';

const props = defineProps<{
    accounts: { id: number; name: string; balance_formatted: string }[];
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
            <h1
                class="mt-1 font-hand text-3xl text-moneo-deep-teal dark:text-moneo-warm-cream"
            >
                {{ props.manageOnly ? 'Savings accounts' : 'Savings' }}
            </h1>
        </header>
        <section class="space-y-3">
            <h2 class="font-hand text-xl text-moneo-olive-gray">Accounts</h2>
            <p v-if="!accounts.length" class="text-sm text-muted-foreground">
                Create your first savings account.
            </p>
            <div
                v-for="account in accounts"
                :key="account.id"
                class="rounded-organic flex justify-between border border-moneo-deep-teal/10 bg-card px-4 py-3"
            >
                <span>{{ account.name }}</span
                ><span class="font-money text-moneo-muted-teal">{{
                    account.balance_formatted
                }}</span>
            </div>
        </section>
        <Form
            v-if="!manageOnly"
            action="/savings/accounts"
            method="post"
            class="space-y-4"
            v-slot="{ errors, processing }"
        >
            <h2 class="font-hand text-xl text-moneo-olive-gray">Add account</h2>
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
            <h2 class="font-hand text-xl text-moneo-olive-gray">Add savings</h2>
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
