<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Relations\Relation;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportController extends Controller
{
    public function __invoke(Request $request): BinaryFileResponse
    {
        $user = $request->user();
        $dates = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);
        $startDate = $dates['start_date'] ?? null;
        $endDate = $dates['end_date'] ?? null;
        $workbook = new Spreadsheet();
        $transactions = $user->transactions()->with('category')->orderBy('occurred_on');
        $this->dateRange($transactions, $startDate, $endDate);
        $this->sheet($workbook, 'Transactions', ['Date', 'Type', 'Income type', 'Category', 'Amount', 'Note'], array_values($transactions->get()->map(fn (Transaction $item): array => [
            $item->occurred_on->toDateString(), $item->type->value, $item->income_type, $item->category?->name, (string) $item->amount, $item->note,
        ])->all()));
        $savingsRows = [];
        foreach ($user->savingsAccounts()->with('entries')->get() as $account) {
            foreach ($account->entries as $entry) {
                if (! $this->withinDateRange($entry->occurred_on->toDateString(), $startDate, $endDate)) {
                    continue;
                }
                $savingsRows[] = [$account->name, $entry->occurred_on->toDateString(), (string) $entry->amount, $entry->note];
            }
        }
        $this->sheet($workbook, 'Savings', ['Account', 'Date', 'Amount', 'Note'], $savingsRows);
        $debtRows = [];
        foreach ($user->debtAccounts()->with('payments')->get() as $account) {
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

    /** @param array<int, array<int, mixed>> $rows */
    /** @param array<int, string> $headings
     *  @param array<int, array<int, mixed>> $rows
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
