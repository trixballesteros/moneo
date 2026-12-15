<?php

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Models\DebtAccount;
use App\Models\SavingsAccount;
use App\Models\User;
use App\Support\FinanceDate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PhaseOneFinanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_record_income(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('income.store'), [
                'income_type' => 'Salary',
                'amount' => '40000.00',
                'note' => 'October salary',
            ])
            ->assertRedirect(route('today'));

        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'type' => TransactionType::Income->value,
            'income_type' => 'Salary',
            'amount' => '40000.00',
        ]);
    }

    public function test_income_can_be_saved_without_an_expense_category(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('income.store'), [
                'income_type' => 'Salary',
                'amount' => '1250.00',
            ])
            ->assertRedirect(route('today'));

        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'type' => TransactionType::Income->value,
            'category_id' => null,
            'amount' => '1250.00',
        ]);
    }

    public function test_savings_balance_is_derived_from_account_and_entries(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('savings.accounts.store'), [
                'name' => 'BPI',
                'starting_balance' => '10000.00',
            ])
            ->assertRedirect(route('savings.index'));

        $account = SavingsAccount::query()->where('user_id', $user->id)->firstOrFail();

        $this->actingAs($user)
            ->post(route('savings.entries.store'), [
                'savings_account_id' => $account->id,
                'amount' => '2000.00',
            ])
            ->assertRedirect(route('today'));

        $this->actingAs($user)
            ->get(route('savings.index'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('savings/Index')
                ->where('accounts.0.balance', '12000.00'));
    }

    public function test_withdrawals_reduce_savings_and_archived_accounts_reject_new_entries(): void
    {
        $user = User::factory()->create();
        $account = $user->savingsAccounts()->create(['name' => 'Savings', 'starting_balance' => '100.00']);
        $entry = ['savings_account_id' => $account->id, 'amount' => '25.00', 'direction' => 'withdrawal'];

        $this->actingAs($user)->post(route('savings.entries.store'), $entry)->assertRedirect(route('today'));
        $this->get(route('savings.index'))->assertInertia(fn (Assert $page) => $page
            ->component('savings/Index')->where('accounts.0.balance', '75.00'));

        $this->delete(route('savings.accounts.archive', $account))->assertRedirect(route('settings.savings'));
        $this->post(route('savings.entries.store'), $entry)->assertSessionHasErrors('savings_account_id');
        $this->assertDatabaseCount('savings_entries', 1);
    }

    public function test_debt_payment_cannot_exceed_remaining_balance(): void
    {
        $user = User::factory()->create();
        $account = $user->debtAccounts()->create([
            'name' => 'Credit card', 'original_amount' => '100.00', 'occurred_on' => FinanceDate::now()->toDateString(),
        ]);

        $this->actingAs($user)->post(route('debt.payments.store'), [
            'debt_account_id' => $account->id, 'amount' => '101.00',
        ])->assertSessionHasErrors('amount');
        $this->assertDatabaseCount('debt_payments', 0);
    }

    public function test_debt_remaining_balance_is_derived_from_payments(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('debt.accounts.store'), [
                'name' => 'Credit Card',
                'original_amount' => '30000.00',
            ])
            ->assertRedirect(route('debt.index'));

        $account = DebtAccount::query()->where('user_id', $user->id)->firstOrFail();

        $this->actingAs($user)
            ->post(route('debt.payments.store'), [
                'debt_account_id' => $account->id,
                'amount' => '3000.00',
            ])
            ->assertRedirect(route('today'));

        $this->actingAs($user)
            ->get(route('debt.index'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('debt/Index')
                ->where('accounts.0.remaining', '27000.00'));
    }

    public function test_today_combines_daily_financial_activity_and_calculates_net(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->where('name', 'Food')->firstOrFail();
        $savings = $user->savingsAccounts()->create([
            'starting_balance' => '0.00',
            'name' => 'BPI',
        ]);
        $debt = $user->debtAccounts()->create([
            'name' => 'Credit Card',
            'original_amount' => '1000.00',
            'occurred_on' => FinanceDate::now()->toDateString(),
        ]);

        $user->transactions()->create([
            'category_id' => $category->id,
            'type' => TransactionType::Expense,
            'amount' => '100.00',
            'occurred_on' => FinanceDate::now()->toDateString(),
        ]);
        $user->transactions()->create([
            'type' => TransactionType::Income,
            'income_type' => 'Sideline',
            'amount' => '1000.00',
            'occurred_on' => FinanceDate::now()->toDateString(),
        ]);
        $savings->entries()->create(['amount' => '200.00', 'occurred_on' => FinanceDate::now()->toDateString()]);
        $debt->payments()->create(['amount' => '300.00', 'occurred_on' => FinanceDate::now()->toDateString()]);

        $this->actingAs($user)
            ->get(route('today'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('spending_total', '100.00')
                ->where('income_total', '1000.00')
                ->where('savings_total', '200.00')
                ->where('debt_total', '300.00')
                ->where('net_total', '400.00'));
    }

    public function test_users_cannot_add_entries_to_another_users_account(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $savings = $owner->savingsAccounts()->create(['name' => 'BPI']);
        $debt = $owner->debtAccounts()->create([
            'name' => 'Credit Card',
            'original_amount' => '1000.00',
            'occurred_on' => FinanceDate::now()->toDateString(),
        ]);

        $this->actingAs($intruder)
            ->post(route('savings.entries.store'), [
                'savings_account_id' => $savings->id,
                'amount' => '100.00',
            ])
            ->assertForbidden();

        $this->actingAs($intruder)
            ->post(route('debt.payments.store'), [
                'debt_account_id' => $debt->id,
                'amount' => '100.00',
            ])
            ->assertForbidden();
    }

    public function test_savings_index_includes_dated_entry_history(): void
    {
        $user = User::factory()->create();
        $account = $user->savingsAccounts()->create([
            'name' => 'BPI',
            'starting_balance' => '1000.00',
        ]);
        $account->entries()->create([
            'amount' => '250.00',
            'occurred_on' => FinanceDate::now()->toDateString(),
            'note' => 'Payday stash',
        ]);

        $this->actingAs($user)
            ->get(route('savings.index'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('savings/Index')
                ->where('accounts.0.balance', '1250.00')
                ->where('accounts.0.entries.0.amount', '250.00')
                ->where('accounts.0.entries.0.note', 'Payday stash'));
    }

    public function test_users_can_edit_and_void_savings_entries(): void
    {
        $user = User::factory()->create();
        $account = $user->savingsAccounts()->create([
            'name' => 'BPI',
            'starting_balance' => '1000.00',
        ]);
        $entry = $account->entries()->create([
            'amount' => '250.00',
            'occurred_on' => FinanceDate::now()->toDateString(),
        ]);

        $this->actingAs($user)
            ->put(route('savings.entries.update', $entry), [
                'amount' => '300.00',
                'occurred_on' => FinanceDate::now()->toDateString(),
                'note' => 'Adjusted',
            ])
            ->assertRedirect(route('savings.index'));

        $this->assertSame('300.00', $entry->fresh()?->amount);

        $this->actingAs($user)
            ->delete(route('savings.entries.destroy', $entry))
            ->assertRedirect(route('savings.index'));

        $this->assertNotNull($entry->fresh()?->voided_at);

        $this->actingAs($user)
            ->get(route('savings.index'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('accounts.0.balance', '1000.00')
                ->has('accounts.0.entries', 0));
    }

    public function test_users_can_edit_and_void_debt_payments(): void
    {
        $user = User::factory()->create();
        $account = $user->debtAccounts()->create([
            'name' => 'Credit Card',
            'original_amount' => '10000.00',
            'occurred_on' => FinanceDate::now()->toDateString(),
        ]);
        $payment = $account->payments()->create([
            'amount' => '1000.00',
            'occurred_on' => FinanceDate::now()->toDateString(),
        ]);

        $this->actingAs($user)
            ->put(route('debt.payments.update', $payment), [
                'amount' => '1500.00',
                'occurred_on' => FinanceDate::now()->toDateString(),
            ])
            ->assertRedirect(route('debt.index'));

        $this->actingAs($user)
            ->get(route('debt.index'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('accounts.0.remaining', '8500.00')
                ->where('accounts.0.payments.0.amount', '1500.00'));

        $this->actingAs($user)
            ->delete(route('debt.payments.destroy', $payment))
            ->assertRedirect(route('debt.index'));

        $this->actingAs($user)
            ->get(route('debt.index'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('accounts.0.remaining', '10000.00')
                ->has('accounts.0.payments', 0));
    }

    public function test_users_can_edit_income(): void
    {
        $user = User::factory()->create();
        $transaction = $user->transactions()->create([
            'type' => TransactionType::Income,
            'income_type' => 'Salary',
            'amount' => '1000.00',
            'occurred_on' => FinanceDate::now()->toDateString(),
        ]);

        $this->actingAs($user)
            ->put(route('income.update', $transaction), [
                'income_type' => 'Salary',
                'amount' => '1200.00',
                'occurred_on' => FinanceDate::now()->toDateString(),
                'note' => 'Bonus',
            ])
            ->assertRedirect(route('today'));

        $this->assertSame('1200.00', $transaction->fresh()?->amount);
        $this->assertSame('Bonus', $transaction->fresh()?->note);
    }
}
