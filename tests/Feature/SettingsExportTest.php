<?php

namespace Tests\Feature;

use App\Enums\Currency;
use App\Enums\TransactionType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Tests\TestCase;

class SettingsExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_settings_are_moneo_owned_and_guests_can_still_see_landing_settings(): void
    {
        $this->get(route('settings'))->assertOk();

        $this->actingAs(User::factory()->create())
            ->get(route('settings'))
            ->assertInertia(fn ($page) => $page->component('Settings'));
    }

    public function test_users_can_manage_categories_and_income_types(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('settings.categories.store'), [
            'name' => 'Travel Plans',
            'bucket' => 'wants',
        ])->assertRedirect(route('settings'));

        $this->actingAs($user)->post(route('settings.income-types.store'), [
            'name' => 'Freelance',
        ])->assertRedirect(route('settings'));

        $this->assertDatabaseHas('categories', ['user_id' => $user->id, 'name' => 'Travel Plans']);
        $this->assertDatabaseHas('income_types', ['user_id' => $user->id, 'name' => 'Freelance']);
    }

    public function test_export_requires_authentication_and_returns_an_excel_workbook(): void
    {
        $this->get(route('export'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->get(route('export'))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_export_accepts_a_date_range(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('export', [
                'start_date' => '2026-01-01',
                'end_date' => '2026-12-31',
            ]))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_users_can_rename_a_category_and_change_its_bucket(): void
    {
        $user = User::factory()->create();
        $category = $user->categories()->where('name', 'Food')->firstOrFail();

        $this->actingAs($user)->put(route('settings.categories.update', $category), [
            'name' => 'Meals',
            'bucket' => 'wants',
        ])->assertRedirect(route('settings'));

        $category->refresh();
        $this->assertSame('Meals', $category->name);
        $this->assertSame('wants', $category->bucket->value);
    }

    public function test_currency_can_be_selected_before_recording_activity(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('settings.currency.update'), ['currency' => 'USD'])
            ->assertRedirect(route('settings'));

        $this->assertSame(Currency::Usd, $user->fresh()?->currency);
    }

    public function test_existing_activity_cannot_be_relabelled_in_another_currency(): void
    {
        $user = User::factory()->create();
        $user->savingsAccounts()->create(['name' => 'Savings', 'starting_balance' => '100.00']);

        $this->actingAs($user)->from(route('settings'))
            ->put(route('settings.currency.update'), ['currency' => 'USD'])
            ->assertRedirect(route('settings'))
            ->assertSessionHasErrors('currency');

        $this->assertSame(Currency::Php, $user->fresh()?->currency);
    }

    public function test_export_includes_summary_and_income_sheets_and_skips_voided_rows(): void
    {
        $user = User::factory()->create();
        $food = $user->categories()->where('name', 'Food')->firstOrFail();
        $user->transactions()->create([
            'category_id' => $food->id,
            'type' => TransactionType::Expense,
            'amount' => '80.00',
            'occurred_on' => now()->toDateString(),
        ]);
        $voided = $user->transactions()->create([
            'category_id' => $food->id,
            'type' => TransactionType::Expense,
            'amount' => '20.00',
            'occurred_on' => now()->toDateString(),
        ]);
        $voided->void();
        $user->transactions()->create([
            'type' => TransactionType::Income,
            'income_type' => 'Salary',
            'amount' => '500.00',
            'occurred_on' => now()->toDateString(),
        ]);

        $response = $this->actingAs($user)->get(route('export'));
        $response->assertOk();
        $file = $response->baseResponse;
        $this->assertInstanceOf(BinaryFileResponse::class, $file);

        $spreadsheet = IOFactory::load($file->getFile()->getPathname());
        $this->assertSame(
            ['Summary', 'Expenses', 'Income', 'Savings', 'Debt', 'Goals'],
            $spreadsheet->getSheetNames(),
        );
        $this->assertEquals(500, $spreadsheet->getSheetByName('Summary')?->getCell('B3')->getValue());
        $this->assertEquals(80, $spreadsheet->getSheetByName('Summary')?->getCell('B4')->getValue());
        $this->assertEquals(80, $spreadsheet->getSheetByName('Expenses')?->getCell('D2')->getValue());
        $this->assertSame('Salary', (string) $spreadsheet->getSheetByName('Income')?->getCell('B2')->getValue());
    }

    public function test_settings_account_pages_are_separate_from_add_activity_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('settings.savings'))
            ->assertInertia(fn ($page) => $page
                ->component('savings/Index')
                ->where('manageOnly', true));

        $this->actingAs($user)->get(route('settings.debt'))
            ->assertInertia(fn ($page) => $page
                ->component('debt/Index')
                ->where('manageOnly', true));
    }
}
