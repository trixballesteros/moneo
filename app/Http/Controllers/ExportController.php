<?php

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Models\Transaction;
use App\Models\User;
use App\Services\FinanceReportService;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportController extends Controller
{
    public function __invoke(Request $request, FinanceReportService $reports): BinaryFileResponse
    {
        $user = $request->user();
        $dates = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);
        $startDate = $dates['start_date'] ?? null;
        $endDate = $dates['end_date'] ?? null;
        $workbook = new Spreadsheet;
        $summary = $reports->summary($user, $startDate, $endDate);
        $rangeLabel = ($startDate || $endDate)
            ? ($startDate ?? '…').' to '.($endDate ?? '…')
            : 'All dates';
        $this->sheet($workbook, 'Summary', ['Metric', 'Amount'], [
            ['Date range', $rangeLabel],
            ['Income', $summary['income']],
            ['Expenses', $summary['expenses']],
            ['Needs', $summary['needs']],
            ['Wants', $summary['wants']],
            ['Savings', $summary['savings']],
            ['Debt', $summary['debt']],
            ['Outgoing', $summary['outgoing']],
            ['Net', $summary['net']],
        ]);

        $expenses = $user->transactions()->active()->with('category')->where('type', TransactionType::Expense)->orderBy('occurred_on');
        $this->dateRange($expenses, $startDate, $endDate);
        $this->sheet($workbook, 'Expenses', ['Date', 'Category', 'Bucket', 'Amount', 'Note'], array_values($expenses->get()->map(fn (Transaction $item): array => [
            $item->occurred_on->toDateString(), $item->category?->name, $item->category?->bucket?->value, (string) $item->amount, $item->note,
        ])->all()));

        $income = $user->transactions()->active()->where('type', TransactionType::Income)->orderBy('occurred_on');
        $this->dateRange($income, $startDate, $endDate);
        $this->sheet($workbook, 'Income', ['Date', 'Income type', 'Amount', 'Note'], array_values($income->get()->map(fn (Transaction $item): array => [
            $item->occurred_on->toDateString(), $item->income_type, (string) $item->amount, $item->note,
        ])->all()));

        $savingsRows = [];
        foreach ($user->savingsAccounts()->with(['entries' => fn ($query) => $query->whereNull('voided_at')])->get() as $account) {
            foreach ($account->entries as $entry) {
                if (! $this->withinDateRange($entry->occurred_on->toDateString(), $startDate, $endDate)) {
                    continue;
                }
                $savingsRows[] = [$account->name, $entry->occurred_on->toDateString(), (string) $entry->amount, $entry->note];
            }
        }
        $this->sheet($workbook, 'Savings', ['Account', 'Date', 'Amount', 'Note'], $savingsRows);
        $debtRows = [];
        foreach ($user->debtAccounts()->with(['payments' => fn ($query) => $query->whereNull('voided_at')])->get() as $account) {
            foreach ($account->payments as $payment) {
                if (! $this->withinDateRange($payment->occurred_on->toDateString(), $startDate, $endDate)) {
                    continue;
                }
                $debtRows[] = [$account->name, $payment->occurred_on->toDateString(), (string) $payment->amount, $payment->note];
            }
        }
        $this->sheet($workbook, 'Debt', ['Account', 'Date', 'Amount', 'Note'], $debtRows);
        $goalRows = [];
        foreach ($user->goals()->with('contributions')->get() as $goal) {
            foreach ($goal->contributions as $contribution) {
                if (! $this->withinDateRange($contribution->occurred_on->toDateString(), $startDate, $endDate)) {
                    continue;
                }
                $goalRows[] = [$goal->name, $goal->status, (string) $goal->target_amount, (string) $contribution->amount, $contribution->occurred_on->toDateString(), $contribution->note];
            }
        }
        $this->sheet($workbook, 'Goals', ['Goal', 'Status', 'Target', 'Contribution', 'Date', 'Note'], $goalRows);

        $path = tempnam(sys_get_temp_dir(), 'moneo-export-');
        (new Xlsx($workbook))->save($path);

        return response()->download($path, 'moneo-export.xlsx')->deleteFileAfterSend(true);
    }

    /** @param Relation<Transaction, User, mixed> $query */
    private function dateRange(Relation $query, ?string $startDate, ?string $endDate): void
    {
        $query
            ->when($startDate, fn ($builder) => $builder->whereDate('occurred_on', '>=', $startDate))
            ->when($endDate, fn ($builder) => $builder->whereDate('occurred_on', '<=', $endDate));
    }

    private function withinDateRange(string $date, ?string $startDate, ?string $endDate): bool
    {
        return (! $startDate || $date >= $startDate) && (! $endDate || $date <= $endDate);
    }

    /** @param array<int, string> $headings
     * @param  array<int, array<int, mixed>>  $rows
     */
    private function sheet(Spreadsheet $workbook, string $title, array $headings, array $rows): void
    {
        $sheet = $workbook->getActiveSheet();
        if ($sheet->getTitle() !== 'Worksheet') {
            $sheet = $workbook->createSheet();
        }
        $sheet->setTitle($title);
        $sheet->fromArray([$headings, ...$rows]);
        $sheet->freezePane('A2');
        $sheet->getStyle('A1:'.$sheet->getHighestColumn().'1')->getFont()->setBold(true);
    }
}
