<?php

namespace App\Http\Requests;

use App\Models\GoalContribution;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateGoalContributionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $routeContribution = $this->route('contribution');
        $contribution = $routeContribution instanceof GoalContribution
            ? $routeContribution->loadMissing('goal')
            : GoalContribution::with('goal')->find($routeContribution);

        return $contribution?->goal?->user_id === $this->user()?->id;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'amount' => ['required', 'numeric', 'gt:0', 'decimal:0,2', 'max:9999999999.99'],
            'occurred_on' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }
}
