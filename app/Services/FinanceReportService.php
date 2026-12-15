<?php

namespace App\Services;

use App\Enums\CategoryBucket;
use App\Enums\TransactionType;
use App\Models\DebtAccount;
use App\Models\DebtPayment;
use App\Models\SavingsAccount;
use App\Models\SavingsEntry;
use App\Models\Transaction;
use App\Models\User;
use App\Support\Money;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Relations\HasMany;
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

        $expenses = $user->transactions()->active()->with('category')
            ->where('type', TransactionType::Expense)
            ->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())
            ->orderByDesc('id')->get();
        $income = $user->transactions()->active()
            ->where('type', TransactionType::Income)
            ->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())
            ->orderByDesc('id')->get();
        $savings = $user->savingsAccounts()->with(['entries' => fn (HasMany $query) => $query->whereNull('voided_at')->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())])->get()
            ->flatMap(fn (SavingsAccount $account) => $account->entries->map(fn (SavingsEntry $entry): array => [
                'id' => $entry->id, 'kind' => 'savings', 'account' => $account->name, 'amount' => (string) $entry->amount,
                'amount_formatted' => $user->money((string) $entry->amount), 'note' => $entry->note,
            ]))->values();
        $debt = $user->debtAccounts()->with(['payments' => fn (HasMany $query) => $query->whereNull('voided_at')->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())])->get()
            ->flatMap(fn (DebtAccount $account) => $account->payments->map(fn (DebtPayment $payment): array => [
                'id' => $payment->id, 'kind' => 'debt', 'account' => $account->name, 'amount' => (string) $payment->amount,
                'amount_formatted' => $user->money((string) $payment->amount), 'note' => $payment->note,
            ]))->values();

        $expenseTotal = $this->sum($expenses->pluck('amount'));
        $incomeTotal = $this->sum($income->pluck('amount'));
        $savingsTotal = $this->sum($savings->pluck('amount'));
        $debtTotal = $this->sum($debt->pluck('amount'));

        return [
            'date' => $date->toDateString(),
            'label' => $date->isoFormat('MMMM D, YYYY'),
            'weekday' => $date->isoFormat('dddd'),
            'expenses' => $expenses->map(fn (Transaction $item): array => [
                'id' => $item->id, 'kind' => 'expense', 'amount' => (string) $item->amount,
                'amount_formatted' => $user->money((string) $item->amount),
                'note' => $item->note, 'category' => $item->category->name,
                'bucket' => $item->category->bucket->value,
            ])->values()->all(),
            'income' => $income->map(fn (Transaction $item): array => [
                'id' => $item->id, 'kind' => 'income', 'amount' => (string) $item->amount,
                'amount_formatted' => $user->money((string) $item->amount),
                'note' => $item->note, 'type' => $item->income_type,
            ])->values()->all(),
            'savings' => $savings->all(),
            'debt' => $debt->all(),
            'totals' => $this->totals($user, $expenseTotal, $incomeTotal, $savingsTotal, $debtTotal),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function period(User $user, string $period, CarbonImmutable $date, string $metric = 'spending'): array
    {
        [$start, $end] = match ($period) {
            'weekly' => [$date->startOfWeek(), $date->endOfWeek()],
            'monthly' => [$date->startOfMonth(), $date->endOfMonth()],
            'annual' => [$date->startOfYear(), $date->endOfYear()],
            default => [$date->startOfDay(), $date->endOfDay()],
        };

        $expenses = $user->transactions()->active()->with('category')
            ->where('type', TransactionType::Expense)->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())->get();
        $income = $user->transactions()->active()->where('type', TransactionType::Income)
            ->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())->get();
        $savings = $user->savingsAccounts()->with(['entries' => fn (HasMany $query) => $query->whereNull('voided_at')->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())])->get()->flatMap->entries;
        $debt = $user->debtAccounts()->with(['payments' => fn (HasMany $query) => $query->whereNull('voided_at')->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())])->get()->flatMap->payments;

        $expenseTotal = $this->sum($expenses->pluck('amount'));
        $incomeTotal = $this->sum($income->pluck('amount'));
        $savingsTotal = $this->sum($savings->pluck('amount'));
        $debtTotal = $this->sum($debt->pluck('amount'));
        $breakdown = [];
        for ($day = $start; $day->lte($end); $day = $day->addDay()) {
            $key = $day->toDateString();
            $dayExpenses = $expenses->filter(fn (Transaction $item): bool => $item->occurred_on->toDateString() === $key);
            $amount = $this->sum($dayExpenses->pluck('amount'));
            $breakdown[] = [
                'date' => $key, 'label' => $day->isoFormat('MMM D'),
                'spending' => $amount,
                'spending_formatted' => $user->money($amount),
            ];
        }
        if ($period === 'monthly') {
            $breakdown = $this->monthlyBreakdown($user, $start, $expenses);
        } elseif ($period === 'annual') {
            $breakdown = $this->annualBreakdown($user, $start, $expenses, $income, $savings, $debt);
        } else {
            $breakdown = $this->withSpendingHeights($breakdown);
        }

        return [
            'period' => $period, 'label' => $this->periodLabel($period, $date),
            'start' => $start->toDateString(), 'end' => $end->toDateString(),
            'totals' => $this->totals($user, $expenseTotal, $incomeTotal, $savingsTotal, $debtTotal),
            'breakdown' => $breakdown,
            'categories' => $expenses->groupBy(fn (Transaction $item): string => $item->category->name)->map(fn (Collection $items, string $name): array => [
                'name' => $name, 'amount' => $this->sum($items->pluck('amount')),
                'amount_formatted' => $user->money($this->sum($items->pluck('amount'))),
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
        $expenses = $user->transactions()->active()->where('type', TransactionType::Expense)->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())->get();
        $income = $user->transactions()->active()->where('type', TransactionType::Income)->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())->get();
        $savings = $user->savingsAccounts()->with(['entries' => fn (HasMany $query) => $query->whereNull('voided_at')->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())])->get()->flatMap->entries;
        $debt = $user->debtAccounts()->with(['payments' => fn (HasMany $query) => $query->whereNull('voided_at')->whereDate('occurred_on', '>=', $start->toDateString())->whereDate('occurred_on', '<=', $end->toDateString())])->get()->flatMap->payments;
        $days = [];
        for ($day = $start; $day->lte($end); $day = $day->addDay()) {
            $key = $day->toDateString();
            $spending = $this->sum($expenses->filter(fn (Transaction $item): bool => $item->occurred_on->toDateString() === $key)->pluck('amount'));
            $days[$key] = [
                'date' => $key, 'day' => $day->day, 'spending' => $spending,
                'expense_level' => 'none',
                'income' => $this->sum($income->filter(fn (Transaction $item): bool => $item->occurred_on->toDateString() === $key)->pluck('amount')),
                'savings' => $this->sum($savings->filter(fn ($item): bool => $item->occurred_on->toDateString() === $key)->pluck('amount')),
                'debt' => $this->sum($debt->filter(fn ($item): bool => $item->occurred_on->toDateString() === $key)->pluck('amount')),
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

    /**
     * @return array<string, string|null>
     */
    public function summary(User $user, ?string $startDate, ?string $endDate): array
    {
        $expenses = $user->transactions()->active()->with('category')->where('type', TransactionType::Expense)
            ->when($startDate, fn ($query) => $query->whereDate('occurred_on', '>=', $startDate))
            ->when($endDate, fn ($query) => $query->whereDate('occurred_on', '<=', $endDate))
            ->get();
        $income = $user->transactions()->active()->where('type', TransactionType::Income)
            ->when($startDate, fn ($query) => $query->whereDate('occurred_on', '>=', $startDate))
            ->when($endDate, fn ($query) => $query->whereDate('occurred_on', '<=', $endDate))
            ->get();
        $savings = $user->savingsAccounts()->with(['entries' => fn (HasMany $query) => $query->whereNull('voided_at')])->get()->flatMap->entries
            ->filter(fn (SavingsEntry $entry): bool => $this->withinDateRange($entry->occurred_on->toDateString(), $startDate, $endDate));
        $debt = $user->debtAccounts()->with(['payments' => fn (HasMany $query) => $query->whereNull('voided_at')])->get()->flatMap->payments
            ->filter(fn (DebtPayment $payment): bool => $this->withinDateRange($payment->occurred_on->toDateString(), $startDate, $endDate));

        $expenseTotal = $this->sum($expenses->pluck('amount'));
        $incomeTotal = $this->sum($income->pluck('amount'));
        $savingsTotal = $this->sum($savings->pluck('amount'));
        $debtTotal = $this->sum($debt->pluck('amount'));
        $needs = $this->sum($expenses->filter(fn (Transaction $item): bool => $item->category?->bucket === CategoryBucket::Needs)->pluck('amount'));
        $wants = $this->sum($expenses->filter(fn (Transaction $item): bool => $item->category?->bucket === CategoryBucket::Wants)->pluck('amount'));
        $totals = $this->totals($user, $expenseTotal, $incomeTotal, $savingsTotal, $debtTotal);

        return [
            'start' => $startDate,
            'end' => $endDate,
            'needs' => $needs,
            'wants' => $wants,
            ...$totals,
        ];
    }

    /** @param Collection<int, Transaction> $expenses
     * @return list<array<string, mixed>>
     */
    private function monthlyBreakdown(User $user, CarbonImmutable $start, Collection $expenses): array
    {
        $breakdown = collect(range(1, 5))->map(function (int $week) use ($user, $start, $expenses): array {
            $weekStart = $start->addDays(($week - 1) * 7);
            $weekEnd = ($week === 5 ? $start->endOfMonth() : $weekStart->addDays(6))->endOfDay();
            $amount = $this->sum($expenses->filter(fn (Transaction $item): bool => $item->occurred_on->betweenIncluded($weekStart, $weekEnd))->pluck('amount'));

            return [
                'date' => $weekStart->toDateString(),
                'label' => 'Week '.$week,
                'spending' => $amount,
                'spending_formatted' => $user->money($amount),
            ];
        })->filter(fn (array $item): bool => CarbonImmutable::parse($item['date'])->month === $start->month)->values()->all();

        return $this->withSpendingHeights(array_values($breakdown));
    }

    /**
     * @param  Collection<int, Transaction>  $expenses
     * @param  Collection<int, Transaction> $income
     * @param  Collection<int, SavingsEntry> $savings
     * @param  Collection<int, DebtPayment>  $debt
     * @return list<array<string, mixed>>
     */
    private function annualBreakdown(User $user, CarbonImmutable $start, Collection $expenses, Collection $income, Collection $savings, Collection $debt): array
    {
        $months = collect(range(1, 12))->map(function (int $month) use ($user, $start, $expenses, $income, $savings, $debt): array {
            $monthStart = $start->setMonth($month);
            $monthExpenses = $expenses->filter(fn (Transaction $item): bool => $item->occurred_on->month === $month);
            $needs = $this->sum($monthExpenses->filter(fn (Transaction $item): bool => $item->category?->bucket === CategoryBucket::Needs)->pluck('amount'));
            $wants = $this->sum($monthExpenses->filter(fn (Transaction $item): bool => $item->category?->bucket === CategoryBucket::Wants)->pluck('amount'));
            $savingsAmount = $this->sum($savings->filter(fn (SavingsEntry $item): bool => $item->occurred_on->month === $month)->pluck('amount'));
            $debtAmount = $this->sum($debt->filter(fn (DebtPayment $item): bool => $item->occurred_on->month === $month)->pluck('amount'));
            $incomeAmount = $this->sum($income->filter(fn (Transaction $item): bool => $item->occurred_on->month === $month)->pluck('amount'));
            $spending = Money::sum([$needs, $wants]);

            return [
                'date' => $monthStart->toDateString(),
                'label' => $monthStart->isoFormat('MMM'),
                'spending' => $spending,
                'spending_formatted' => $user->money($spending),
                'needs' => $needs,
                'needs_formatted' => $user->money($needs),
                'wants' => $wants,
                'wants_formatted' => $user->money($wants),
                'savings' => $savingsAmount,
                'savings_formatted' => $user->money($savingsAmount),
                'debt' => $debtAmount,
                'debt_formatted' => $user->money($debtAmount),
                'income' => $incomeAmount,
                'income_formatted' => $user->money($incomeAmount),
            ];
        })->all();

        $maxCents = 1;
        foreach ($months as $month) {
            $maxCents = max(
                $maxCents,
                Money::toCents($month['needs']),
                Money::toCents($month['wants']),
                abs(Money::toCents($month['savings'])),
                Money::toCents($month['debt']),
                Money::toCents($month['income']),
            );
        }

        return array_values(array_map(function (array $month) use ($maxCents): array {
            $month['needs_height_pct'] = Money::heightPercent($month['needs'], $maxCents);
            $month['wants_height_pct'] = Money::heightPercent($month['wants'], $maxCents);
            $month['savings_height_pct'] = Money::heightPercent(Money::fromCents(abs(Money::toCents($month['savings']))), $maxCents);
            $month['debt_height_pct'] = Money::heightPercent($month['debt'], $maxCents);
            $month['income_height_pct'] = Money::heightPercent($month['income'], $maxCents);

            return $month;
        }, $months));
    }

    /**
     * @param  list<array<string, mixed>>  $breakdown
     * @return list<array<string, mixed>>
     */
    private function withSpendingHeights(array $breakdown): array
    {
        $maxCents = 1;
        foreach ($breakdown as $item) {
            $maxCents = max($maxCents, Money::toCents((string) $item['spending']));
        }

        return array_map(function (array $item) use ($maxCents): array {
            $item['spending_height_pct'] = Money::heightPercent((string) $item['spending'], $maxCents);

            return $item;
        }, $breakdown);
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
    private function totals(User $user, string $expenses, string $income, string $savings, string $debt): array
    {
        $outgoing = Money::sum([$expenses, $savings, $debt]);
        $net = Money::fromCents(Money::toCents($income) - Money::toCents($outgoing));

        return [
            'expenses' => $expenses, 'expenses_formatted' => $user->money($expenses),
            'income' => $income, 'income_formatted' => $user->money($income),
            'savings' => $savings, 'savings_formatted' => $user->money($savings),
            'debt' => $debt, 'debt_formatted' => $user->money($debt),
            'outgoing' => $outgoing, 'outgoing_formatted' => $user->money($outgoing),
            'net' => $net, 'net_formatted' => $user->money($net),
        ];
    }

    private function periodLabel(string $period, CarbonImmutable $date): string
    {
        return match ($period) {
            'daily' => $date->isoFormat('MMMM D, YYYY'),
            'weekly' => $date->startOfWeek()->isoFormat('MMM D').' - '.$date->endOfWeek()->isoFormat('MMM D, YYYY'),
            'annual' => 'Year '.$date->format('Y'),
            default => $date->isoFormat('MMMM YYYY'),
        };
    }

    private function withinDateRange(string $date, ?string $startDate, ?string $endDate): bool
    {
        return (! $startDate || $date >= $startDate) && (! $endDate || $date <= $endDate);
    }
}
