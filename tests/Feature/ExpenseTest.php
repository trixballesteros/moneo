<?php

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Models\User;
use App\Support\Money;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ExpenseTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_create_expenses(): void
    {
        $this->post(route('expenses.store'), [
            'category_id' => 1,
            'amount' => '100.00',
        ])->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_view_the_expense_form(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('expenses.create'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('expenses/Create')
                ->has('categories', 11));
    }

    public function test_users_can_create_an_expense(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->where('name', 'Food')->firstOrFail();

        $this->actingAs($user)
            ->post(route('expenses.store'), [
                'category_id' => $category->id,
                'amount' => '450.50',
                'note' => 'Lunch',
            ])
            ->assertRedirect(route('today'));

        $transaction = $user->transactions()->first();

        $this->assertNotNull($transaction);
        $this->assertSame($user->id, $transaction->user_id);
        $this->assertSame($category->id, $transaction->category_id);
        $this->assertSame(TransactionType::Expense, $transaction->type);
        $this->assertSame('450.50', $transaction->amount);
        $this->assertSame('Lunch', $transaction->note);
        $this->assertTrue($transaction->occurred_on->isSameDay(now()));
    }

    public function test_users_cannot_create_an_expense_with_another_users_category(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $category = $owner->categories()->where('name', 'Food')->firstOrFail();

        $this->actingAs($intruder)
            ->post(route('expenses.store'), [
                'category_id' => $category->id,
                'amount' => '100.00',
            ])
            ->assertSessionHasErrors('category_id');

        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_users_cannot_create_an_expense_with_a_negative_amount(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->where('name', 'Food')->firstOrFail();

        $this->actingAs($user)
            ->post(route('expenses.store'), [
                'category_id' => $category->id,
                'amount' => '-20.00',
            ])
            ->assertSessionHasErrors('amount');

        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_users_cannot_create_an_expense_with_a_zero_amount(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->where('name', 'Food')->firstOrFail();

        $this->actingAs($user)
            ->post(route('expenses.store'), [
                'category_id' => $category->id,
                'amount' => '0',
            ])
            ->assertSessionHasErrors('amount');

        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_peso_formatting_keeps_two_decimal_places(): void
    {
        $this->assertSame('₱1,250.50', Money::formatPeso('1250.50'));
        $this->assertSame('530.00', Money::sum(['450.00', '80.00']));
    }
}
