<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $goal_id
 * @property string $amount
 * @property Carbon $occurred_on
 * @property string|null $note
 */
#[Fillable(['goal_id', 'amount', 'occurred_on', 'note', 'voided_at'])]
class GoalContribution extends Model
{
    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'occurred_on' => 'date', 'voided_at' => 'datetime'];
    }

    /** @return BelongsTo<Goal, $this> */
    public function goal(): BelongsTo
    {
        return $this->belongsTo(Goal::class);
    }
}
