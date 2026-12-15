<?php

namespace Tests\Feature;

use App\Models\Goal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class GoalsTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_create_goals_and_view_derived_progress(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('goals.store'), [
            'name' => 'Emergency fund',
            'target_amount' => '10000.00',
        ])->assertRedirect(route('goals'));

        $goal = Goal::query()->where('user_id', $user->id)->firstOrFail();

        $this->actingAs($user)->post(route('goals.contributions.store'), [
            'goal_id' => $goal->id,
            'amount' => '2500.00',
        ])->assertRedirect(route('goals'));

        $this->actingAs($user)->get(route('goals'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('goals.ongoing.0.contributed', '2500.00')
                ->where('goals.ongoing.0.progress', 25)
                ->where('goals.ongoing.0.contributions.0.occurred_on', \App\Support\FinanceDate::now()->isoFormat('MMMM D, YYYY'))
                ->where('goals.not_started', []));
    }

    public function test_an_active_goal_can_be_edited_archived_and_restored(): void
    {
        $user = User::factory()->create();
        $goal = $user->goals()->create(['name' => 'Phone', 'target_amount' => '500.00', 'status' => 'not_started']);

        $this->actingAs($user)->put(route('goals.update', $goal), ['name' => 'New phone', 'target_amount' => '600.00'])
            ->assertRedirect(route('goals'));

        $this->delete(route('goals.archive', $goal))->assertRedirect(route('goals'));
        $this->get(route('goals'))->assertInertia(fn (Assert $page) => $page
            ->where('goals.not_started', [])->where('goals.archived.0.name', 'New phone'));

        $this->post(route('goals.restore', $goal))->assertRedirect(route('goals'));
        $this->get(route('goals'))->assertInertia(fn (Assert $page) => $page
            ->where('goals.not_started.0.target_amount', '600.00')->where('goals.archived', []));
    }

    public function test_goal_contributions_do_not_change_savings(): void
    {
        $user = User::factory()->create();
        $savings = $user->savingsAccounts()->create(['name' => 'BPI', 'starting_balance' => '50000.00']);
        $goal = $user->goals()->create(['name' => 'Phone', 'target_amount' => '60000.00', 'status' => 'not_started']);

        $this->actingAs($user)->post(route('goals.contributions.store'), [
            'goal_id' => $goal->id,
            'amount' => '20000.00',
        ])->assertRedirect(route('goals'));

        $this->assertSame('50000.00', $savings->fresh()->starting_balance);
        $this->assertDatabaseHas('goal_contributions', ['goal_id' => $goal->id, 'amount' => '20000.00']);
    }

    public function test_goal_can_be_completed_with_a_private_image_after_reaching_target(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $goal = $user->goals()->create(['name' => 'Trip', 'target_amount' => '1000.00', 'status' => 'ongoing']);
        $goal->contributions()->create(['amount' => '1000.00', 'occurred_on' => now()->toDateString()]);

        $this->actingAs($user)->post(route('goals.complete', $goal), [
            'completion_image' => UploadedFile::fake()->image('trip.jpg'),
        ])->assertRedirect(route('goals'));

        $goal = $goal->fresh();
        $this->assertSame('completed', $goal->status);
        $this->assertNotNull($goal->completion_image_path);
        Storage::disk('local')->assertExists($goal->completion_image_path);

        $response = $this->actingAs($user)->get(route('goals.image', $goal))
            ->assertOk()->assertHeader('Content-Type', 'image/jpeg');
        $this->assertSame(Storage::disk('local')->get($goal->completion_image_path), $response->streamedContent());
        $this->actingAs(User::factory()->create())->get(route('goals.image', $goal))->assertNotFound();
    }

    public function test_goal_cannot_be_completed_before_reaching_target(): void
    {
        $user = User::factory()->create();
        $goal = $user->goals()->create(['name' => 'Trip', 'target_amount' => '1000.00', 'status' => 'ongoing']);
        $goal->contributions()->create(['amount' => '100.00', 'occurred_on' => now()->toDateString()]);

        $this->actingAs($user)->post(route('goals.complete', $goal))
            ->assertRedirect(route('goals'))
            ->assertSessionHasErrors('completion');

        $this->assertSame('ongoing', $goal->fresh()->status);
    }

    public function test_users_cannot_use_another_users_goal(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $goal = $owner->goals()->create(['name' => 'Private', 'target_amount' => '100.00', 'status' => 'not_started']);

        $this->actingAs($intruder)->post(route('goals.contributions.store'), [
            'goal_id' => $goal->id,
            'amount' => '10.00',
        ])->assertForbidden();
    }
}
