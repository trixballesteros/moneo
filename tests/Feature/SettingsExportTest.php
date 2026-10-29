<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
