<?php

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Http\Requests\StoreIncomeRequest;
use App\Http\Requests\UpdateIncomeRequest;
use App\Models\Transaction;
use App\Support\FinanceDate;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class IncomeController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('income/Create', [
            'types' => auth()->user()->incomeTypes()->whereNull('archived_at')->orderBy('name')->pluck('name')->values(),
        ]);
    }

    public function store(StoreIncomeRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $request->user()->transactions()->create([
            'type' => TransactionType::Income,
            'income_type' => $data['income_type'],
            'amount' => Money::normalize((string) $data['amount']),
            'occurred_on' => $data['occurred_on'] ?? FinanceDate::now()->toDateString(),
            'note' => $data['note'] ?? null,
        ]);

        return to_route('today');
    }

    public function edit(Request $request, Transaction $transaction): Response
    {
        abort_unless($request->user()?->can('update', $transaction) ?? false, 403);
        abort_unless($transaction->type === TransactionType::Income, 404);
        abort_if($transaction->voided_at !== null, 404);

        return Inertia::render('income/Create', [
            'types' => $request->user()->incomeTypes()->whereNull('archived_at')->orderBy('name')->pluck('name')->values(),
            'record' => [
                'id' => $transaction->id,
                'income_type' => $transaction->income_type,
                'amount' => (string) $transaction->amount,
                'note' => $transaction->note,
                'occurred_on' => $transaction->occurred_on->toDateString(),
            ],
        ]);
    }

    public function update(UpdateIncomeRequest $request, Transaction $transaction): RedirectResponse
    {
        abort_unless($transaction->type === TransactionType::Income, 404);
        abort_if($transaction->voided_at !== null, 404);

        $data = $request->validated();

        $transaction->update([
            'income_type' => $data['income_type'],
            'amount' => Money::normalize((string) $data['amount']),
            'occurred_on' => $data['occurred_on'],
            'note' => $data['note'] ?? null,
        ]);

        return to_route('today');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        abort_unless(auth()->user()?->can('delete', $transaction) ?? false, 403);
        abort_unless($transaction->type === TransactionType::Income, 404);
        abort_if($transaction->voided_at !== null, 404);

        $transaction->void();

        return to_route('today');
    }
}
