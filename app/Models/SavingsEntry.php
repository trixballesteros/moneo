<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $savings_account_id
 * @property string $amount
 * @property Carbon $occurred_on
 * @property string|null $note
 */
#[Fillable(['savings_account_id', 'amount', 'occurred_on', 'note'])]
class SavingsEntry extends Model
{
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'occurred_on' => 'date',
        ];
    }

    /** @return BelongsTo<SavingsAccount, $this> */
    public function account(): BelongsTo
    {
        return $this->belongsTo(SavingsAccount::class, 'savings_account_id');
    }
}
