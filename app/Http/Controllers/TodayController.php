<?php

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Models\Transaction;
use App\Support\Money;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TodayController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $today = now()->toDateString();
        $user = $request->user();

        if ($user === null) {
            return Inertia::render('Today', [
                'date' => [
                    'iso' => $today,
                    'weekday' => now()->isoFormat('dddd'),
                    'label' => now()->isoFormat('MMMM D, YYYY'),
                ],
                'spending_total' => '0.00',
                'spending_total_formatted' => Money::formatPeso('0.00'),
                'expenses' => [],
            ]);
        }

        $expenses = $user->transactions()
            ->with('category')
            ->where('type', TransactionType::Expense)
            ->whereDate('occurred_on', $today)
            ->orderByDesc('id')
            ->get();

        $total = Money::sum(array_values(
            $expenses->map(fn (Transaction $transaction): string => $transaction->amount)->all(),
        ));

        return Inertia::render('Today', [
            'date' => [
                'iso' => $today,
                'weekday' => now()->isoFormat('dddd'),
                'label' => now()->isoFormat('MMMM D, YYYY'),
            ],
            'spending_total' => $total,
            'spending_total_formatted' => Money::formatPeso($total),
            'expenses' => $expenses->map(fn (Transaction $transaction): array => [
                'id' => $transaction->id,
                'amount' => $transaction->amount,
                'amount_formatted' => Money::formatPeso($transaction->amount),
                'note' => $transaction->note,
                'category' => [
                    'id' => $transaction->category->id,
                    'key' => $transaction->category->name,
                    'name' => $transaction->category->name,
                    'bucket' => $transaction->category->bucket->value,
                    'bucket_label' => $transaction->category->bucket->label(),
                ],
            ])->values()->all(),
        ]);
    }
}
