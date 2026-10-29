<?php

namespace App\Http\Requests;

use App\Actions\Finance\SeedDefaultCategories;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if ($user === null) {
            return true;
        }

        return $user instanceof User
            && $user->can('create', Transaction::class);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $shared = [
            'amount' => ['required', 'numeric', 'gt:0', 'decimal:0,2', 'max:9999999999.99'],
            'note' => ['nullable', 'string', 'max:255'],
            'occurred_on' => ['nullable', 'date'],
        ];

        if ($this->user() === null) {
            return [
                ...$shared,
                'category_key' => ['required', 'string', Rule::in(SeedDefaultCategories::names())],
            ];
        }

        return [
            ...$shared,
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where(function ($query): void {
                    $query->where('user_id', $this->user()?->id)
                        ->whereNull('archived_at');
                }),
            ],
        ];
    }
}
