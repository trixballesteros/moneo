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

    public function test_guests_can_view_the_expense_form(): void
    {
        $this->get(route('expenses.create'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('expenses/Create')
                ->has('categories', 11)
                ->where('categories.0.id', null)
                ->where('categories.0.key', 'Food'));
    }

    public function test_guest_save_stashes_a_draft_and_redirects_to_login(): void
    {
        $this->post(route('expenses.store'), [
            'category_key' => 'Food',
            'amount' => '450.50',
            'note' => 'Lunch',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('pending_expense', function (array $pending): bool {
                return $pending['category_key'] === 'Food'
                    && $pending['amount'] === '450.50'
                    && $pending['note'] === 'Lunch';
            });

        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_login_screen_shows_the_pending_expense(): void
    {
        $this->post(route('expenses.store'), [
            'category_key' => 'Food',
            'amount' => '450.50',
        ])->assertRedirect(route('login'));

        $this->get(route('login'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('auth/Login')
                ->where('pendingExpense.category', 'Food')
                ->where('pendingExpense.amount_formatted', '₱450.50'));
    }

    public function test_guest_draft_is_saved_after_login(): void
    {
        $user = User::factory()->create();

        $this->post(route('expenses.store'), [
            'category_key' => 'Food',
            'amount' => '450.50',
            'note' => 'Lunch',
        ])->assertRedirect(route('login'));

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('today', absolute: false));

        $this->assertAuthenticated();
        $this->assertDatabaseCount('transactions', 1);

        $transaction = $user->transactions()->first();

        $this->assertNotNull($transaction);
        $this->assertSame('450.50', $transaction->amount);
        $this->assertSame('Lunch', $transaction->note);
        $this->assertSame('Food', $transaction->category->name);
        $this->assertNull(session('pending_expense'));
    }

    public function test_guest_draft_is_saved_after_registration(): void
    {
        $this->post(route('expenses.store'), [
            'category_key' => 'Food',
            'amount' => '100.00',
        ])->assertRedirect(route('login'));

        $this->post(route('register.store'), [
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('today', absolute: false));

        $this->assertAuthenticated();

        $user = auth()->user();

        $this->assertNotNull($user);
        $this->assertSame(1, $user->transactions()->count());
        $this->assertSame('100.00', $user->transactions()->first()?->amount);
        $this->assertNull(session('pending_expense'));
    }

    public function test_guests_cannot_stash_an_unknown_category(): void
    {
        $this->post(route('expenses.store'), [
            'category_key' => 'Not A Category',
            'amount' => '100.00',
        ])->assertSessionHasErrors('category_key');

        $this->assertDatabaseCount('transactions', 0);
        $this->assertNull(session('pending_expense'));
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
        $this->assertSame('$1,250.50', Money::format('1250.50', 'USD'));
    }

    public function test_users_can_edit_an_expense(): void
    {
        $user = User::factory()->create();
        $food = $user->categories()->where('name', 'Food')->firstOrFail();
        $shopping = $user->categories()->where('name', 'Shopping')->firstOrFail();
        $transaction = $user->transactions()->create([
            'category_id' => $food->id,
            'type' => TransactionType::Expense,
            'amount' => '100.00',
            'occurred_on' => now()->toDateString(),
            'note' => 'Lunch',
        ]);

        $this->actingAs($user)
            ->put(route('expenses.update', $transaction), [
                'category_id' => $shopping->id,
                'amount' => '125.50',
                'note' => 'Shirt',
                'occurred_on' => now()->toDateString(),
            ])
            ->assertRedirect(route('today'));

        $transaction->refresh();
        $this->assertSame($shopping->id, $transaction->category_id);
        $this->assertSame('125.50', $transaction->amount);
        $this->assertSame('Shirt', $transaction->note);
        $this->assertNull($transaction->voided_at);
    }

    public function test_users_can_void_an_expense_and_it_leaves_today(): void
    {
        $user = User::factory()->create();
        $food = $user->categories()->where('name', 'Food')->firstOrFail();
        $transaction = $user->transactions()->create([
            'category_id' => $food->id,
            'type' => TransactionType::Expense,
            'amount' => '100.00',
            'occurred_on' => now()->toDateString(),
        ]);

        $this->actingAs($user)
            ->delete(route('expenses.destroy', $transaction))
            ->assertRedirect(route('today'));

        $this->assertNotNull($transaction->fresh()?->voided_at);
        $this->assertDatabaseCount('transactions', 1);

        $this->actingAs($user)
            ->get(route('today'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('spending_total', '0.00')
                ->has('expenses', 0));
    }

    public function test_users_cannot_edit_another_users_expense(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $food = $owner->categories()->where('name', 'Food')->firstOrFail();
        $transaction = $owner->transactions()->create([
            'category_id' => $food->id,
            'type' => TransactionType::Expense,
            'amount' => '100.00',
            'occurred_on' => now()->toDateString(),
        ]);

        $this->actingAs($intruder)
            ->put(route('expenses.update', $transaction), [
                'category_id' => $food->id,
                'amount' => '200.00',
                'occurred_on' => now()->toDateString(),
            ])
            ->assertForbidden();

        $this->actingAs($intruder)
            ->delete(route('expenses.destroy', $transaction))
            ->assertForbidden();
    }
}
