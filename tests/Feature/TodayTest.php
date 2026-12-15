<?php

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Models\User;
use App\Support\FinanceDate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class TodayTest extends TestCase
{
    use RefreshDatabase;

    public function test_today_and_new_entries_use_the_configured_finance_timezone(): void
    {
        config(['app.finance_timezone' => 'Asia/Manila']);
        $this->travelTo(\Illuminate\Support\Carbon::parse('2026-12-12 17:00:00', 'UTC'));
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('income.store'), ['income_type' => 'Salary', 'amount' => '100.00'])
            ->assertRedirect(route('today'));

        $this->get(route('today'))->assertInertia(fn (Assert $page) => $page
            ->component('Today')->where('date.iso', '2026-12-13')->where('income_total', '100.00'));
    }

    public function test_guests_see_an_empty_today_page(): void
    {
        $this->get(route('today'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Today')
                ->where('spending_total', '0.00')
                ->where('spending_total_formatted', '₱0.00')
                ->has('expenses', 0));
    }

    public function test_today_shows_an_empty_state_without_expenses(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('today'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Today')
                ->where('spending_total', '0.00')
                ->where('spending_total_formatted', '₱0.00')
                ->has('expenses', 0));
    }

    public function test_today_totals_are_derived_from_stored_expenses(): void
    {
        $user = User::factory()->create();
        $food = $user->categories()->where('name', 'Food')->firstOrFail();
        $transport = $user->categories()->where('name', 'Transportation')->firstOrFail();

        $user->transactions()->create([
            'category_id' => $food->id,
            'type' => TransactionType::Expense,
            'amount' => '450.00',
            'occurred_on' => FinanceDate::now()->toDateString(),
            'note' => 'Lunch',
        ]);

        $user->transactions()->create([
            'category_id' => $transport->id,
            'type' => TransactionType::Expense,
            'amount' => '80.00',
            'occurred_on' => FinanceDate::now()->toDateString(),
            'note' => null,
        ]);

        $this->actingAs($user)
            ->get(route('today'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Today')
                ->where('spending_total', '530.00')
                ->where('spending_total_formatted', '₱530.00')
                ->has('expenses', 2)
                ->where('expenses.0.category.name', 'Transportation')
                ->where('expenses.1.category.name', 'Food'));
    }

    public function test_today_does_not_include_another_users_expenses(): void
    {
        $owner = User::factory()->create();
        $viewer = User::factory()->create();
        $category = $owner->categories()->where('name', 'Food')->firstOrFail();

        $owner->transactions()->create([
            'category_id' => $category->id,
            'type' => TransactionType::Expense,
            'amount' => '900.00',
            'occurred_on' => FinanceDate::now()->toDateString(),
        ]);

        $this->actingAs($viewer)
            ->get(route('today'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Today')
                ->where('spending_total', '0.00')
                ->has('expenses', 0));
    }

    public function test_today_does_not_include_expenses_from_other_days(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->where('name', 'Food')->firstOrFail();

        $user->transactions()->create([
            'category_id' => $category->id,
            'type' => TransactionType::Expense,
            'amount' => '200.00',
            'occurred_on' => FinanceDate::now()->subDay()->toDateString(),
        ]);

        $this->actingAs($user)
            ->get(route('today'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Today')
                ->where('spending_total', '0.00')
                ->has('expenses', 0));
    }
}
