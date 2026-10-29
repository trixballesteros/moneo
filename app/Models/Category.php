<?php

namespace App\Models;

use App\Enums\CategoryBucket;
use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property CategoryBucket $bucket
 * @property Carbon|null $archived_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['user_id', 'name', 'bucket', 'archived_at'])]
class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'bucket' => CategoryBucket::class,
            'archived_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<Transaction, $this>
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('archived_at');
    }

    /**
     * @return list<array{id: int, key: string, name: string, bucket: string, bucket_label: string}>
     */
    public static function optionsFor(User $user): array
    {
        return array_values($user->categories()
            ->active()
            ->orderBy('bucket')
            ->orderBy('name')
            ->get()
            ->map(fn (self $category): array => [
                'id' => $category->id,
                'key' => $category->name,
                'name' => $category->name,
                'bucket' => $category->bucket->value,
                'bucket_label' => $category->bucket->label(),
            ])
            ->all());
    }
}
