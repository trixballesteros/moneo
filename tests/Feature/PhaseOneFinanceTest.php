<?php

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Models\DebtAccount;
use App\Models\SavingsAccount;
use App\Models\User;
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
            'occurred_on' => now()->toDateString(),
        ]);

        $user->transactions()->create([
            'category_id' => $category->id,
            'type' => TransactionType::Expense,
            'amount' => '100.00',
            'occurred_on' => now()->toDateString(),
        ]);
        $user->transactions()->create([
            'type' => TransactionType::Income,
            'income_type' => 'Sideline',
            'amount' => '1000.00',
            'occurred_on' => now()->toDateString(),
        ]);
        $savings->entries()->create(['amount' => '200.00', 'occurred_on' => now()->toDateString()]);
        $debt->payments()->create(['amount' => '300.00', 'occurred_on' => now()->toDateString()]);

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
            'occurred_on' => now()->toDateString(),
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
}
