<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AddPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_visit_the_add_page(): void
    {
        $this->get(route('add'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Add'));
    }

    public function test_home_renders_the_add_page(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Add'));
    }

    public function test_authenticated_users_can_visit_the_add_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('add'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Add'));
    }

    public function test_guests_can_visit_reports_and_goals(): void
    {
        $this->get(route('reports'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Reports'));

        $this->get(route('goals'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Goals'));
    }

    public function test_users_receive_default_categories_on_registration(): void
    {
        $user = User::factory()->create();

        $this->assertSame(11, $user->categories()->count());
        $this->assertTrue($user->categories()->where('name', 'Food')->exists());
        $this->assertTrue($user->categories()->where('name', 'Shopping')->exists());
    }
}
