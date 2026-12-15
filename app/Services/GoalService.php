<?php

namespace App\Services;

use App\Models\Goal;
use App\Models\User;
use App\Support\Money;
use Illuminate\Support\Collection;

class GoalService
{
    /** @return array<string, array<int, array<string, mixed>>> */
    public function grouped(User $user): array
    {
        $goals = $user->goals()->with(['contributions' => fn ($query) => $query->whereNull('voided_at')])->latest()->get();

        $active = $goals->whereNull('archived_at');

        return [
            'archived' => $this->serializeGoals($user, $goals->whereNotNull('archived_at')),
            'not_started' => $this->serializeGoals($user, $active->where('status', 'not_started')),
            'ongoing' => $this->serializeGoals($user, $active->where('status', 'ongoing')),
            'completed' => $this->serializeGoals($user, $active->where('status', 'completed')),
        ];
    }

    /**
     * @param  Collection<int, Goal>  $goals
     * @return array<int, array<string, mixed>>
     */
    private function serializeGoals(User $user, Collection $goals): array
    {
        return $goals->map(function (Goal $goal) use ($user): array {
            $contributed = Money::sum(array_values($goal->contributions->pluck('amount')->map(fn ($amount): string => (string) $amount)->all()));
            $target = (string) $goal->target_amount;
            $progress = min(100, (Money::toCents($target) > 0
                ? (Money::toCents($contributed) / Money::toCents($target)) * 100
                : 0));

            return [
                'id' => $goal->id,
                'name' => $goal->name,
                'target_amount' => $target,
                'target_amount_formatted' => $user->money($target),
                'target_date_iso' => $goal->target_date?->toDateString(),
                'target_date' => $goal->target_date?->isoFormat('MMMM D, YYYY'),
                'description' => $goal->description,
                'status' => $goal->status,
                'completed_at' => $goal->completed_at?->toDateString(),
                'contributed' => $contributed,
                'contributed_formatted' => $user->money($contributed),
                'progress' => round($progress, 1),
                'completion_image_url' => $goal->completion_image_path ? route('goals.image', $goal) : null,
                'contributions' => $goal->contributions->sortByDesc('occurred_on')->values()->map(fn ($contribution): array => [
                    'id' => $contribution->id,
                    'amount_formatted' => $user->money((string) $contribution->amount),
                    'occurred_on' => $contribution->occurred_on->isoFormat('MMMM D, YYYY'),
                    'note' => $contribution->note,
                ])->all(),
            ];
        })->values()->all();
    }
}
