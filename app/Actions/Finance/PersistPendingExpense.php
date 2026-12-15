<?php

namespace App\Actions\Finance;

use App\Enums\TransactionType;
use App\Models\User;
use App\Support\FinanceDate;
use App\Support\Money;
use Inertia\Inertia;

class PersistPendingExpense
{
    public const SESSION_KEY = 'pending_expense';

    /**
     * @return array{category: string, amount_formatted: string}|null
     */
    public static function summary(mixed $pending): ?array
    {
        if (! is_array($pending) || ! isset($pending['category_key'], $pending['amount'])) {
            return null;
        }

        return [
            'category' => (string) $pending['category_key'],
            'amount_formatted' => Money::formatPeso(Money::normalize((string) $pending['amount'])),
        ];
    }

    public function handle(User $user): bool
    {
        $pending = session(self::SESSION_KEY);

        if (! is_array($pending) || ! isset($pending['category_key'], $pending['amount'])) {
            return false;
        }

        $category = $user->categories()
            ->where('name', $pending['category_key'])
            ->whereNull('archived_at')
            ->first();

        if ($category === null) {
            return false;
        }

        $user->transactions()->create([
            'category_id' => $category->id,
            'type' => TransactionType::Expense,
            'amount' => Money::normalize((string) $pending['amount']),
            'occurred_on' => $pending['occurred_on'] ?? FinanceDate::now()->toDateString(),
            'note' => $pending['note'] ?? null,
        ]);

        session()->forget(self::SESSION_KEY);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __("Nice. That's recorded."),
        ]);

        return true;
    }
}
