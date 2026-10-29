<?php

namespace App\Models;

use App\Concerns\VoidsRecords;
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
 * @property Carbon|null $voided_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read SavingsAccount $account
 */
#[Fillable(['savings_account_id', 'amount', 'occurred_on', 'note'])]
class SavingsEntry extends Model
{
    use VoidsRecords;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'occurred_on' => 'date',
            'voided_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<SavingsAccount, $this> */
    public function account(): BelongsTo
    {
        return $this->belongsTo(SavingsAccount::class, 'savings_account_id');
    }
}
