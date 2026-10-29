<?php

namespace App\Actions\Finance;

use App\Enums\CategoryBucket;
use App\Models\User;

class SeedDefaultCategories
{
    /**
     * @return list<array{name: string, bucket: CategoryBucket}>
     */
    public static function defaults(): array
    {
        return [
            ['name' => 'Food', 'bucket' => CategoryBucket::Needs],
            ['name' => 'Groceries', 'bucket' => CategoryBucket::Needs],
            ['name' => 'Transportation', 'bucket' => CategoryBucket::Needs],
            ['name' => 'Bills', 'bucket' => CategoryBucket::Needs],
            ['name' => 'Rent', 'bucket' => CategoryBucket::Needs],
            ['name' => 'Healthcare', 'bucket' => CategoryBucket::Needs],
            ['name' => 'Shopping', 'bucket' => CategoryBucket::Wants],
            ['name' => 'Entertainment', 'bucket' => CategoryBucket::Wants],
            ['name' => 'Hobbies', 'bucket' => CategoryBucket::Wants],
            ['name' => 'Eating Out', 'bucket' => CategoryBucket::Wants],
            ['name' => 'Subscriptions', 'bucket' => CategoryBucket::Wants],
        ];
    }

    /**
     * @return list<string>
     */
    public static function names(): array
    {
        return array_map(
            fn (array $item): string => $item['name'],
            self::defaults(),
        );
    }

    /**
     * @return list<array{id: null, key: string, name: string, bucket: string, bucket_label: string}>
     */
    public static function options(): array
    {
        return array_map(
            fn (array $item): array => [
                'id' => null,
                'key' => $item['name'],
                'name' => $item['name'],
                'bucket' => $item['bucket']->value,
                'bucket_label' => $item['bucket']->label(),
            ],
            self::defaults(),
        );
    }

    public function handle(User $user): void
    {
        if ($user->categories()->exists()) {
            return;
        }

        $user->categories()->createMany(self::defaults());
    }
}
