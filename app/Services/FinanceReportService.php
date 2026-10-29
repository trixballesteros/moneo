<?php

namespace App\Services;

use App\Enums\TransactionType;
use App\Models\DebtAccount;
use App\Models\SavingsAccount;
use App\Models\Transaction;
use App\Models\User;
use App\Support\Money;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class FinanceReportService
{
    /**
     * @return array<string, mixed>
     */
    public function daily(User $user, CarbonImmutable $date): array
    {
        $start = $date->startOfDay();
        $end = $date->endOfDay();

        $expenses = $user->transactions()->with('category')
            ->where('type', TransactionType::Expense)
            ->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())
            ->orderByDesc('id')->get();
        $income = $user->transactions()
            ->where('type', TransactionType::Income)
            ->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())
            ->orderByDesc('id')->get();
        $savings = $user->savingsAccounts()->with(['entries' => fn ($query) => $query->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())])->get()
            ->flatMap(fn (SavingsAccount $account) => $account->entries->map(fn ($entry): array => [
                'id' => $entry->id, 'account' => $account->name, 'amount' => (string) $entry->amount,
                'amount_formatted' => Money::formatPeso((string) $entry->amount), 'note' => $entry->note,
            ]))->values();
        $debt = $user->debtAccounts()->with(['payments' => fn ($query) => $query->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())])->get()
            ->flatMap(fn (DebtAccount $account) => $account->payments->map(fn ($payment): array => [
                'id' => $payment->id, 'account' => $account->name, 'amount' => (string) $payment->amount,
                'amount_formatted' => Money::formatPeso((string) $payment->amount), 'note' => $payment->note,
            ]))->values();

        $expenseTotal = $this->sum($expenses->pluck('amount'));
        $incomeTotal = $this->sum($income->pluck('amount'));
        $savingsTotal = $this->sum($savings->pluck('amount'));
        $debtTotal = $this->sum($debt->pluck('amount'));

        return [
            'date' => $date->toDateString(),
            'label' => $date->isoFormat('MMMM D, YYYY'),
            'weekday' => $date->isoFormat('dddd'),
            'expenses' => $expenses->map(fn ($item): array => [
                'id' => $item->id, 'amount' => (string) $item->amount,
                'amount_formatted' => Money::formatPeso((string) $item->amount),
                'note' => $item->note, 'category' => $item->category->name,
                'bucket' => $item->category->bucket->value,
            ])->values()->all(),
            'income' => $income->map(fn ($item): array => [
                'id' => $item->id, 'amount' => (string) $item->amount,
                'amount_formatted' => Money::formatPeso((string) $item->amount),
                'note' => $item->note, 'type' => $item->income_type,
            ])->values()->all(),
            'savings' => $savings->all(),
            'debt' => $debt->all(),
            'totals' => $this->totals($expenseTotal, $incomeTotal, $savingsTotal, $debtTotal),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function period(User $user, string $period, CarbonImmutable $date): array
    {
        [$start, $end] = match ($period) {
            'weekly' => [$date->startOfWeek(), $date->endOfWeek()],
            'monthly' => [$date->startOfMonth(), $date->endOfMonth()],
            'annual' => [$date->startOfYear(), $date->endOfYear()],
            default => [$date->startOfDay(), $date->endOfDay()],
        };

        $expenses = $user->transactions()->with('category')
            ->where('type', TransactionType::Expense)->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())->get();
        $income = $user->transactions()->where('type', TransactionType::Income)
            ->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())->get();
        $savings = $user->savingsAccounts()->with(['entries' => fn ($query) => $query->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())])->get()->flatMap->entries;
        $debt = $user->debtAccounts()->with(['payments' => fn ($query) => $query->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())])->get()->flatMap->payments;

        $expenseTotal = $this->sum($expenses->pluck('amount'));
        $incomeTotal = $this->sum($income->pluck('amount'));
        $savingsTotal = $this->sum($savings->pluck('amount'));
        $debtTotal = $this->sum($debt->pluck('amount'));
        $breakdown = [];
        for ($day = $start; $day->lte($end); $day = $day->addDay()) {
            $key = $day->toDateString();
            $dayExpenses = $expenses->filter(fn ($item) => $item->occurred_on->toDateString() === $key);
            $breakdown[] = [
                'date' => $key, 'label' => $day->isoFormat('MMM D'),
                'spending' => $this->sum($dayExpenses->pluck('amount')),
                'spending_formatted' => Money::formatPeso($this->sum($dayExpenses->pluck('amount'))),
            ];
        }
        if ($period === 'monthly') {
            $breakdown = $this->monthlyBreakdown($start, $expenses);
        } elseif ($period === 'annual') {
            $breakdown = $this->annualBreakdown($start, $expenses);
        }

        return [
            'period' => $period, 'label' => $this->periodLabel($period, $date),
            'start' => $start->toDateString(), 'end' => $end->toDateString(),
            'totals' => $this->totals($expenseTotal, $incomeTotal, $savingsTotal, $debtTotal),
            'breakdown' => $breakdown,
            'categories' => $expenses->groupBy(fn ($item) => $item->category->name)->map(fn (Collection $items, string $name): array => [
                'name' => $name, 'amount' => $this->sum($items->pluck('amount')),
                'amount_formatted' => Money::formatPeso($this->sum($items->pluck('amount'))),
            ])->values()->all(),
            'daily' => $period === 'daily' ? $this->daily($user, $date) : null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function calendar(User $user, CarbonImmutable $month): array
    {
        $start = $month->startOfMonth();
        $end = $month->endOfMonth();
        $expenses = $user->transactions()->where('type', TransactionType::Expense)->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())->get();
        $income = $user->transactions()->where('type', TransactionType::Income)->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())->get();
        $savings = $user->savingsAccounts()->with(['entries' => fn ($query) => $query->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())])->get()->flatMap->entries;
        $debt = $user->debtAccounts()->with(['payments' => fn ($query) => $query->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())])->get()->flatMap->payments;
        $days = [];
        for ($day = $start; $day->lte($end); $day = $day->addDay()) {
            $key = $day->toDateString();
            $spending = $this->sum($expenses->filter(fn ($item) => $item->occurred_on->toDateString() === $key)->pluck('amount'));
            $days[$key] = [
                'date' => $key, 'day' => $day->day, 'spending' => $spending,
                'expense_level' => 'none',
                'income' => $this->sum($income->filter(fn ($item) => $item->occurred_on->toDateString() === $key)->pluck('amount')),
                'savings' => $this->sum($savings->filter(fn ($item) => $item->occurred_on->toDateString() === $key)->pluck('amount')),
                'debt' => $this->sum($debt->filter(fn ($item) => $item->occurred_on->toDateString() === $key)->pluck('amount')),
            ];
        }
        $spendingDays = collect($days)->filter(fn (array $day): bool => $day['spending'] !== '0.00');
        $spendingValues = $spendingDays->pluck('spending');
        $minimum = $spendingValues->min();
        $maximum = $spendingValues->max();
        $average = $spendingValues->isEmpty() ? null : Money::fromCents((int) round($spendingValues->map(fn (string $amount): int => Money::toCents($amount))->average()));
        foreach ($days as $key => $day) {
            $days[$key]['expense_level'] = $this->expenseLevel($day['spending'], $minimum, $average, $maximum);
        }

        return [
            'month' => $month->format('Y-m'), 'label' => $month->isoFormat('MMMM YYYY'),
            'first_weekday' => $start->dayOfWeek, 'days' => array_values($days),
            'expense_scale' => [
                'minimum' => $minimum ?? '0.00',
                'average' => $average ?? '0.00',
                'maximum' => $maximum ?? '0.00',
            ],
        ];
    }

    /** @param Collection<int, Transaction> $expenses
     * @return array<int, array<string, string>>
     */
    private function monthlyBreakdown(CarbonImmutable $start, Collection $expenses): array
    {
        return collect(range(1, 5))->map(function (int $week) use ($start, $expenses): array {
            $weekStart = $start->addDays(($week - 1) * 7);
            $weekEnd = ($week === 5 ? $start->endOfMonth() : $weekStart->addDays(6))->endOfDay();
            $amount = $this->sum($expenses->filter(fn ($item) => $item->occurred_on->betweenIncluded($weekStart, $weekEnd))->pluck('amount'));

            return [
                'date' => $weekStart->toDateString(),
                'label' => 'Week '.$week,
                'spending' => $amount,
                'spending_formatted' => Money::formatPeso($amount),
            ];
        })->filter(fn (array $item): bool => CarbonImmutable::parse($item['date'])->month === $start->month)->values()->all();
    }

    /** @param Collection<int, Transaction> $expenses
     * @return array<int, array<string, string>>
     */
    private function annualBreakdown(CarbonImmutable $start, Collection $expenses): array
    {
        return collect(range(1, 12))->map(function (int $month) use ($start, $expenses): array {
            $monthStart = $start->setMonth($month);
            $amount = $this->sum($expenses->filter(fn ($item) => $item->occurred_on->month === $month)->pluck('amount'));

            return [
                'date' => $monthStart->toDateString(),
                'label' => $monthStart->isoFormat('MMM'),
                'spending' => $amount,
                'spending_formatted' => Money::formatPeso($amount),
            ];
        })->all();
    }

    private function expenseLevel(string $amount, ?string $minimum, ?string $average, ?string $maximum): string
    {
        if ($amount === '0.00' || $minimum === null || $average === null || $maximum === null) {
            return 'none';
        }
        if ($minimum === $maximum) {
            return 'average';
        }
        if (Money::toCents($amount) <= (Money::toCents($minimum) + Money::toCents($average)) / 2) {
            return 'low';
        }
        if (Money::toCents($amount) >= (Money::toCents($average) + Money::toCents($maximum)) / 2) {
            return 'high';
        }

        return 'average';
    }

    /** @param Collection<int, mixed> $amounts */
    private function sum(Collection $amounts): string
    {
        return Money::sum(array_values($amounts->map(fn ($amount): string => (string) $amount)->all()));
    }

    /** @return array<string, string> */
    private function totals(string $expenses, string $income, string $savings, string $debt): array
    {
        $outgoing = Money::sum([$expenses, $savings, $debt]);
        $net = Money::fromCents(Money::toCents($income) - Money::toCents($outgoing));

        return [
            'expenses' => $expenses, 'expenses_formatted' => Money::formatPeso($expenses),
            'income' => $income, 'income_formatted' => Money::formatPeso($income),
            'savings' => $savings, 'savings_formatted' => Money::formatPeso($savings),
            'debt' => $debt, 'debt_formatted' => Money::formatPeso($debt),
            'outgoing' => $outgoing, 'outgoing_formatted' => Money::formatPeso($outgoing),
            'net' => $net, 'net_formatted' => Money::formatPeso($net),
        ];
    }

    private function periodLabel(string $period, CarbonImmutable $date): string
    {
        return match ($period) {
            'weekly' => $date->startOfWeek()->isoFormat('MMM D').' - '.$date->endOfWeek()->isoFormat('MMM D, YYYY'),
            'annual' => 'Year '.$date->format('Y'),
            default => $date->isoFormat('MMMM YYYY'),
        };
    }
}
