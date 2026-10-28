<?php

namespace Database\Factories;

use App\Enums\CategoryBucket;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->unique()->words(2, true),
            'bucket' => fake()->randomElement(CategoryBucket::cases()),
            'archived_at' => null,
        ];
    }

    public function needs(): static
    {
        return $this->state(fn (array $attributes): array => [
            'bucket' => CategoryBucket::Needs,
        ]);
    }

    public function wants(): static
    {
        return $this->state(fn (array $attributes): array => [
            'bucket' => CategoryBucket::Wants,
        ]);
    }

    public function archived(): static
    {
        return $this->state(fn (array $attributes): array => [
            'archived_at' => now(),
        ]);
    }
}
