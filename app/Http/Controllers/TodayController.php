<?php

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Models\DebtPayment;
use App\Models\SavingsEntry;
use App\Models\Transaction;
use App\Support\FinanceDate;
use App\Support\Money;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TodayController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $date = FinanceDate::now();
        $today = $date->toDateString();
        $user = $request->user();

        if ($user === null) {
            return Inertia::render('Today', [
                'date' => [
                    'iso' => $today,
                    'weekday' => $date->isoFormat('dddd'),
                    'label' => $date->isoFormat('MMMM D, YYYY'),
                ],
                'spending_total' => '0.00',
                'spending_total_formatted' => Money::formatPeso('0.00'),
                'income_total' => '0.00',
                'income_total_formatted' => Money::formatPeso('0.00'),
                'savings_total' => '0.00',
                'savings_total_formatted' => Money::formatPeso('0.00'),
                'debt_total' => '0.00',
                'debt_total_formatted' => Money::formatPeso('0.00'),
                'net_total' => '0.00',
                'net_total_formatted' => Money::formatPeso('0.00'),
                'expenses' => [],
                'income' => [],
                'savings' => [],
                'debt' => [],
            ]);
        }

        $expenses = $user->transactions()
            ->active()
            ->with('category')
            ->where('type', TransactionType::Expense)
            ->whereDate('occurred_on', $today)
            ->orderByDesc('id')
            ->get();

        $total = Money::sum(array_values(
            $expenses->map(fn (Transaction $transaction): string => $transaction->amount)->all(),
        ));

        $income = $user->transactions()
            ->active()
            ->where('type', TransactionType::Income)
            ->whereDate('occurred_on', $today)
            ->orderByDesc('id')
            ->get();
        $savings = $user->savingsAccounts()
            ->with(['entries' => fn (HasMany $query) => $query->whereNull('voided_at')->whereDate('occurred_on', $today)])
            ->get()
            ->flatMap(fn ($account) => $account->entries->map(fn (SavingsEntry $entry): array => [
                'id' => $entry->id,
                'kind' => 'savings',
                'account' => $account->name,
                'amount' => (string) $entry->amount,
                'amount_formatted' => $user->money((string) $entry->amount),
                'note' => $entry->note,
            ]))->values();
        $debt = $user->debtAccounts()
            ->with(['payments' => fn (HasMany $query) => $query->whereNull('voided_at')->whereDate('occurred_on', $today)])
            ->get()
            ->flatMap(fn ($account) => $account->payments->map(fn (DebtPayment $payment): array => [
                'id' => $payment->id,
                'kind' => 'debt',
                'account' => $account->name,
                'amount' => (string) $payment->amount,
                'amount_formatted' => $user->money((string) $payment->amount),
                'note' => $payment->note,
            ]))->values();
        $incomeTotal = Money::sum(array_values($income->map(fn (Transaction $transaction): string => $transaction->amount)->all()));
        $savingsTotal = Money::sum(array_values($savings->map(fn (array $entry): string => $entry['amount'])->all()));
        $debtTotal = Money::sum(array_values($debt->map(fn (array $entry): string => $entry['amount'])->all()));
        $net = Money::fromCents(
            Money::toCents($incomeTotal)
            - Money::toCents($total)
            - Money::toCents($savingsTotal)
            - Money::toCents($debtTotal),
        );

        return Inertia::render('Today', [
            'date' => [
                'iso' => $today,
                'weekday' => $date->isoFormat('dddd'),
                'label' => $date->isoFormat('MMMM D, YYYY'),
            ],
            'spending_total' => $total,
            'spending_total_formatted' => $user->money($total),
            'income_total' => $incomeTotal,
            'income_total_formatted' => $user->money($incomeTotal),
            'savings_total' => $savingsTotal,
            'savings_total_formatted' => $user->money($savingsTotal),
            'debt_total' => $debtTotal,
            'debt_total_formatted' => $user->money($debtTotal),
            'net_total' => $net,
            'net_total_formatted' => $user->money($net),
            'expenses' => $expenses->map(fn (Transaction $transaction): array => [
                'id' => $transaction->id,
                'kind' => 'expense',
                'amount' => $transaction->amount,
                'amount_formatted' => $user->money($transaction->amount),
                'note' => $transaction->note,
                'category' => [
                    'id' => $transaction->category->id,
                    'key' => $transaction->category->name,
                    'name' => $transaction->category->name,
                    'bucket' => $transaction->category->bucket->value,
                    'bucket_label' => $transaction->category->bucket->label(),
                ],
            ])->values()->all(),
            'income' => $income->map(fn (Transaction $transaction): array => [
                'id' => $transaction->id,
                'kind' => 'income',
                'type' => $transaction->income_type,
                'amount' => $transaction->amount,
                'amount_formatted' => $user->money($transaction->amount),
                'note' => $transaction->note,
            ])->values()->all(),
            'savings' => $savings->all(),
            'debt' => $debt->all(),
        ]);
    }
}
