<?php

namespace App\Http\Requests;

use App\Models\SavingsEntry;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSavingsEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $entry = $this->route('entry');

        if (! $entry instanceof SavingsEntry || $entry->voided_at !== null) {
            return false;
        }

        $entry->loadMissing('account');

        return $this->user()?->id === $entry->account->user_id;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'amount' => ['required', 'numeric', 'gt:0', 'decimal:0,2', 'max:9999999999.99'],
            'direction' => ['sometimes', 'in:deposit,withdrawal'],
            'note' => ['nullable', 'string', 'max:255'],
            'occurred_on' => ['required', 'date'],
        ];
    }
}
