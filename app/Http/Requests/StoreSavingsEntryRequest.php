<?php

namespace App\Http\Requests;

use App\Models\SavingsAccount;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSavingsEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $account = SavingsAccount::query()->whereKey($this->input('savings_account_id'))->first();

        return $account !== null && $this->user()?->id === $account->user_id;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'savings_account_id' => [
                'required',
                'integer',
                Rule::exists('savings_accounts', 'id')->where(fn ($query) => $query->where('user_id', $this->user()?->id)->whereNull('archived_at')),
            ],
            'amount' => ['required', 'numeric', 'gt:0', 'decimal:0,2', 'max:9999999999.99'],
            'direction' => ['sometimes', 'in:deposit,withdrawal'],
            'note' => ['nullable', 'string', 'max:255'],
            'occurred_on' => ['nullable', 'date'],
        ];
    }
}
