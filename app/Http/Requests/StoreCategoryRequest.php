<?php

namespace App\Http\Requests;

use App\Enums\CategoryBucket;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80', Rule::unique('categories', 'name')->where(fn ($query) => $query->where('user_id', $this->user()?->id)->whereNull('archived_at'))],
            'bucket' => ['required', Rule::enum(CategoryBucket::class)],
        ];
    }
}
