<?php

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ReportsCalendarTest extends TestCase
{
    use RefreshDatabase;

    public function test_monthly_report_aggregates_server_side_financial_activity(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->where('name', 'Food')->firstOrFail();
        $user->transactions()->create([
            'category_id' => $category->id, 'type' => TransactionType::Expense,
            'amount' => '450.00', 'occurred_on' => '2026-10-10',
        ]);
        $user->transactions()->create([
            'type' => TransactionType::Income, 'income_type' => 'Salary',
            'amount' => '5000.00', 'occurred_on' => '2026-10-10',
        ]);

        $this->actingAs($user)->get(route('reports', ['period' => 'monthly', 'date' => '2026-10']))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Reports')
                ->where('report.totals.expenses', '450.00')
                ->where('report.totals.income', '5000.00')
                ->where('report.totals.net', '4550.00')
                ->where('report.breakdown.1.label', 'Week 2')
                ->where('report.categories.0.name', 'Food'));
    }

    public function test_calendar_can_show_a_selected_day_activity_breakdown(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->where('name', 'Food')->firstOrFail();
        $user->transactions()->create([
            'category_id' => $category->id, 'type' => TransactionType::Expense,
            'amount' => '120.00', 'occurred_on' => '2026-10-23',
        ]);

        $response = $this->actingAs($user)->get(route('calendar', [
            'month' => '2026-10', 'date' => '2026-10-23',
        ]));
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Calendar')
            ->where('calendar.label', 'October 2026')
            ->where('calendar.days.22.expense_level', 'average')
            ->where('activity.totals.expenses', '120.00')
            ->where('activity.expenses.0.category', 'Food'));
    }

    public function test_annual_report_uses_four_series_per_month(): void
    {
        $user = User::factory()->create();
        $food = $user->categories()->where('name', 'Food')->firstOrFail();
        $shopping = $user->categories()->where('name', 'Shopping')->firstOrFail();
        $user->transactions()->create([
            'category_id' => $food->id, 'type' => TransactionType::Expense,
            'amount' => '450.00', 'occurred_on' => '2026-10-10',
        ]);
        $user->transactions()->create([
            'category_id' => $shopping->id, 'type' => TransactionType::Expense,
            'amount' => '200.00', 'occurred_on' => '2026-10-12',
        ]);
        $savings = $user->savingsAccounts()->create(['name' => 'BPI', 'starting_balance' => '0.00']);
        $savings->entries()->create(['amount' => '300.00', 'occurred_on' => '2026-10-15']);
        $debt = $user->debtAccounts()->create([
            'name' => 'Card', 'original_amount' => '5000.00', 'occurred_on' => '2026-01-01',
        ]);
        $debt->payments()->create(['amount' => '100.00', 'occurred_on' => '2026-10-20']);

        $this->actingAs($user)->get(route('reports', ['period' => 'annual', 'date' => '2026-10-29']))
            ->assertInertia(fn (Assert $page) => $page
                ->where('report.label', 'Year 2026')
                ->where('report.breakdown.9.label', 'Oct')
                ->where('report.breakdown.9.spending', '650.00')
                ->where('report.breakdown.9.needs', '450.00')
                ->where('report.breakdown.9.wants', '200.00')
                ->where('report.breakdown.9.savings', '300.00')
                ->where('report.breakdown.9.debt', '100.00')
                ->where('report.breakdown.9.needs_height_pct', 100));
    }

    public function test_daily_report_lists_the_days_activity(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->where('name', 'Food')->firstOrFail();
        $user->transactions()->create([
            'category_id' => $category->id, 'type' => TransactionType::Expense,
            'amount' => '120.00', 'occurred_on' => '2026-10-23',
        ]);

        $this->actingAs($user)->get(route('reports', ['period' => 'daily', 'date' => '2026-10-23']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Reports')
                ->where('selected_period', 'daily')
                ->where('report.daily.totals.expenses', '120.00')
                ->where('report.daily.expenses.0.category', 'Food'));
    }

    public function test_guests_see_an_empty_report(): void
    {
        $this->get(route('reports'))->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Reports')
                ->where('report.breakdown', [])->where('report.categories', []));
    }

    public function test_calendar_requires_authentication(): void
    {
        $this->get(route('calendar'))->assertRedirect(route('login'));
    }

    public function test_reports_default_to_weekly_period(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('reports'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Reports')
                ->where('selected_period', 'weekly'));
    }
}
