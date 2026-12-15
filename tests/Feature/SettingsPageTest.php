<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SettingsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_visit_settings(): void
    {
        $this->get(route('settings'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Settings'));
    }

    public function test_authenticated_users_can_visit_the_moneo_settings_hub(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('settings'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Settings'));
    }
}
