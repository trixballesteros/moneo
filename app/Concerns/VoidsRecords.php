<?php

namespace App\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

/**
 * @property Carbon|null $voided_at
 *
 * @method static Builder<static> active()
 */
trait VoidsRecords
{
    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('voided_at');
    }

    public function void(): void
    {
        $this->forceFill(['voided_at' => now()])->save();
    }
}
