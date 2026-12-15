<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompleteGoalRequest;
use App\Http\Requests\StoreGoalContributionRequest;
use App\Http\Requests\StoreGoalRequest;
use App\Http\Requests\UpdateGoalContributionRequest;
use App\Models\Goal;
use App\Models\GoalContribution;
use App\Services\GoalService;
use App\Support\FinanceDate;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GoalController extends Controller
{
    public function index(Request $request, GoalService $goals): Response
    {
        return Inertia::render('Goals', [
            'goals' => $request->user()
                ? $goals->grouped($request->user())
                : ['not_started' => [], 'ongoing' => [], 'completed' => [], 'archived' => []],
        ]);
    }

    public function store(StoreGoalRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $request->user()->goals()->create([
            'name' => $data['name'],
            'target_amount' => Money::normalize((string) $data['target_amount']),
            'target_date' => $data['target_date'] ?? null,
            'description' => $data['description'] ?? null,
            'status' => 'not_started',
        ]);

        return to_route('goals');
    }

    public function update(StoreGoalRequest $request, Goal $goal): RedirectResponse
    {
        abort_unless($goal->user_id === $request->user()->id, 403);
        abort_if($goal->archived_at !== null || $goal->status === 'completed', 404);

        $data = $request->validated();
        $goal->update([
            'name' => $data['name'],
            'target_amount' => Money::normalize((string) $data['target_amount']),
            'target_date' => $data['target_date'] ?? null,
            'description' => $data['description'] ?? null,
        ]);

        return to_route('goals');
    }

    public function archive(Request $request, Goal $goal): RedirectResponse
    {
        abort_unless($goal->user_id === $request->user()->id, 403);
        abort_if($goal->archived_at !== null || $goal->status === 'completed', 404);
        $goal->update(['archived_at' => now()]);

        return to_route('goals');
    }

    public function restore(Request $request, Goal $goal): RedirectResponse
    {
        abort_unless($goal->user_id === $request->user()->id, 403);
        $goal->update(['archived_at' => null]);

        return to_route('goals');
    }

    public function storeContribution(StoreGoalContributionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $goal = $request->user()->goals()->whereNull('archived_at')->whereKey($data['goal_id'])->firstOrFail();
        $goal->contributions()->create([
            'amount' => Money::normalize((string) $data['amount']),
            'occurred_on' => $data['occurred_on'] ?? FinanceDate::now()->toDateString(),
            'note' => $data['note'] ?? null,
        ]);

        if ($goal->status === 'not_started') {
            $goal->update(['status' => 'ongoing']);
        }

        return to_route('goals');
    }

    public function complete(CompleteGoalRequest $request, Goal $goal): RedirectResponse
    {
        abort_if($goal->archived_at !== null, 404);
        $contributed = Money::sum(array_values($goal->contributions()->whereNull('voided_at')->pluck('amount')->map(fn ($amount): string => (string) $amount)->all()));
        if (Money::toCents($contributed) < Money::toCents((string) $goal->target_amount)) {
            return to_route('goals')->withErrors(['completion' => 'Add enough contributions before completing this goal.']);
        }

        $path = $goal->completion_image_path;
        if ($request->hasFile('completion_image')) {
            if ($path !== null) {
                Storage::disk('local')->delete($path);
            }
            $path = $request->file('completion_image')->store('goal-images/'.$request->user()->id, 'local');
        }

        $goal->update([
            'status' => 'completed',
            'completed_at' => now(),
            'completion_image_path' => $path,
        ]);

        return to_route('goals')->with('success', 'Goal completed. Keep this win close.');
    }

    public function updateContribution(UpdateGoalContributionRequest $request, GoalContribution $contribution): RedirectResponse
    {
        abort_if($contribution->voided_at !== null || $contribution->goal->archived_at !== null, 404);
        $data = $request->validated();
        $contribution->update([
            'amount' => Money::normalize((string) $data['amount']),
            'occurred_on' => $data['occurred_on'],
            'note' => $data['note'] ?? null,
        ]);

        return to_route('goals');
    }

    public function destroyContribution(Request $request, GoalContribution $contribution): RedirectResponse
    {
        $contribution->load('goal');
        abort_unless($contribution->goal->user_id === $request->user()->id, 403);
        abort_if($contribution->voided_at !== null || $contribution->goal->archived_at !== null, 404);
        $contribution->update(['voided_at' => now()]);

        return to_route('goals');
    }

    public function image(Request $request, Goal $goal): StreamedResponse
    {
        abort_unless($goal->user_id === $request->user()->id && $goal->completion_image_path !== null, 404);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($goal->completion_image_path), 404);

        return $disk->response($goal->completion_image_path, headers: ['Cache-Control' => 'private, no-store']);
    }
}
