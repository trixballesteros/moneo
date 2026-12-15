<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\FinanceDate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DeploymentFlowsTest extends TestCase
{
    use RefreshDatabase;

    public function test_income_form_and_void_flow(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('income.create'))
            ->assertInertia(fn (Assert $page) => $page->component('income/Create'));

        $this->post(route('income.store'), ['income_type' => 'Salary', 'amount' => '100'])
            ->assertRedirect(route('today'));

        $income = $user->transactions()->sole();
        $this->get(route('income.edit', $income))
            ->assertInertia(fn (Assert $page) => $page->component('income/Create')->where('record.id', $income->id));
        $this->delete(route('income.destroy', $income))->assertRedirect(route('today'));
        $this->get(route('today'))->assertInertia(fn (Assert $page) => $page->has('income', 0));
        $this->assertNotNull($income->fresh()->voided_at);
    }

    public function test_account_updates_and_archives_are_reflected_in_account_pages(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        foreach (['savings' => 'starting_balance', 'debt' => 'original_amount'] as $kind => $amountField) {
            $this->post(route("$kind.accounts.store"), ['name' => 'Original', $amountField => '500'])
                ->assertRedirect(route("$kind.index"));
            $account = $kind === 'savings' ? $user->savingsAccounts()->sole() : $user->debtAccounts()->sole();

            $this->put(route("$kind.accounts.update", $account), ['name' => 'Updated', $amountField => '600'])
                ->assertRedirect(route("settings.$kind"));
            $this->get(route("settings.$kind"))
                ->assertInertia(fn (Assert $page) => $page->component("$kind/Index")
                    ->where('accounts.0.name', 'Updated')->where("accounts.0.$amountField", '600.00'));
            $this->delete(route("$kind.accounts.archive", $account))->assertRedirect(route("settings.$kind"));
            $this->get(route("$kind.index"))->assertInertia(fn (Assert $page) => $page->has('accounts', 0));
            $this->assertNotNull($account->fresh()->archived_at);
        }
    }

    public function test_goal_contributions_can_be_corrected_and_voided(): void
    {
        $user = User::factory()->create();
        $goal = $user->goals()->create(['name' => 'Trip', 'target_amount' => '1000', 'status' => 'not_started']);
        $this->actingAs($user)->post(route('goals.contributions.store'), ['goal_id' => $goal->id, 'amount' => '250'])
            ->assertRedirect(route('goals'));

        $contribution = $goal->contributions()->sole();
        $this->put(route('goals.contributions.update', $contribution), [
            'amount' => '300', 'occurred_on' => FinanceDate::now()->toDateString(),
        ])->assertRedirect(route('goals'));
        $this->get(route('goals'))->assertInertia(fn (Assert $page) => $page->where('goals.ongoing.0.contributed', '300.00'));
        $this->delete(route('goals.contributions.destroy', $contribution))->assertRedirect(route('goals'));
        $this->get(route('goals'))->assertInertia(fn (Assert $page) => $page->has('goals.ongoing.0.contributions', 0));
        $this->assertNotNull($contribution->fresh()->voided_at);
    }

    public function test_category_and_income_type_management_and_appearance(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->where('name', 'Food')->firstOrFail();
        $incomeType = $user->incomeTypes()->where('name', 'Salary')->firstOrFail();
        $this->actingAs($user)->delete(route('settings.categories.archive', $category))->assertRedirect(route('settings'));
        $this->put(route('settings.income-types.update', $incomeType), ['name' => 'Payroll'])->assertRedirect(route('settings'));
        $this->assertSame('Payroll', $incomeType->fresh()->name);
        $this->delete(route('settings.income-types.archive', $incomeType))->assertRedirect(route('settings'));
        $this->assertNotNull($category->fresh()->archived_at);
        $this->assertNotNull($incomeType->fresh()->archived_at);
        $this->get(route('appearance.edit'))->assertInertia(fn (Assert $page) => $page->component('settings/Appearance'));
    }
}
