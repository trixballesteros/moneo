<?php

namespace App\Http\Requests;

use App\Models\Goal;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGoalContributionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $goal = Goal::query()->whereKey($this->input('goal_id'))->first();

        return $goal !== null && $goal->user_id === $this->user()?->id;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'goal_id' => [
                'required',
                'integer',
                Rule::exists('goals', 'id')->where(fn ($query) => $query->where('user_id', $this->user()?->id)->whereNull('archived_at')),
            ],
            'amount' => ['required', 'numeric', 'gt:0', 'decimal:0,2', 'max:9999999999.99'],
            'occurred_on' => ['nullable', 'date'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }
}
