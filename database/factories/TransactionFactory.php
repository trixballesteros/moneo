<?php

namespace Database\Factories;

use App\Enums\TransactionType;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => function (array $attributes): int {
                return Category::factory()->create([
                    'user_id' => $attributes['user_id'],
                ])->id;
            },
            'type' => TransactionType::Expense,
            'amount' => '100.00',
            'occurred_on' => now()->toDateString(),
            'note' => null,
        ];
    }
}
