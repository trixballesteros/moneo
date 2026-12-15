<?php

namespace App\Http\Controllers;

use App\Actions\Finance\PersistPendingExpense;
use App\Actions\Finance\SeedDefaultCategories;
use App\Enums\TransactionType;
use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\UpdateExpenseRequest;
use App\Models\Category;
use App\Models\Transaction;
use App\Support\FinanceDate;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ExpenseController extends Controller
{
    public function create(Request $request, SeedDefaultCategories $seedDefaultCategories): Response
    {
        $user = $request->user();

        if ($user !== null) {
            $seedDefaultCategories->handle($user);
        }

        return Inertia::render('expenses/Create', [
            'categories' => $user === null
                ? SeedDefaultCategories::options()
                : Category::optionsFor($user),
        ]);
    }

    public function store(StoreExpenseRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($user === null) {
            /** @var array{category_key: string, amount: string, note?: string|null, occurred_on?: string|null} $data */
            $data = $request->validated();

            session([PersistPendingExpense::SESSION_KEY => [
                'category_key' => $data['category_key'],
                'amount' => Money::normalize((string) $data['amount']),
                'note' => $data['note'] ?? null,
                'occurred_on' => $data['occurred_on'] ?? FinanceDate::now()->toDateString(),
            ]]);

            return redirect()->route('login');
        }

        /** @var array{category_id: int, amount: string, note?: string|null, occurred_on?: string|null} $data */
        $data = $request->validated();

        $user->transactions()->create([
            'category_id' => $data['category_id'],
            'type' => TransactionType::Expense,
            'amount' => Money::normalize((string) $data['amount']),
            'occurred_on' => $data['occurred_on'] ?? FinanceDate::now()->toDateString(),
            'note' => $data['note'] ?? null,
        ]);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __("Nice. That's recorded."),
        ]);

        return to_route('today');
    }

    public function edit(Request $request, Transaction $transaction, SeedDefaultCategories $seedDefaultCategories): Response
    {
        $user = $request->user();
        abort_unless($user !== null && $user->can('update', $transaction), 403);
        abort_unless($transaction->type === TransactionType::Expense, 404);
        abort_if($transaction->voided_at !== null, 404);

        $seedDefaultCategories->handle($user);

        return Inertia::render('expenses/Create', [
            'categories' => Category::optionsFor($user),
            'record' => [
                'id' => $transaction->id,
                'category_id' => $transaction->category_id,
                'amount' => (string) $transaction->amount,
                'note' => $transaction->note,
                'occurred_on' => $transaction->occurred_on->toDateString(),
            ],
        ]);
    }

    public function update(UpdateExpenseRequest $request, Transaction $transaction): RedirectResponse
    {
        abort_unless($transaction->type === TransactionType::Expense, 404);
        abort_if($transaction->voided_at !== null, 404);

        /** @var array{category_id: int, amount: string, note?: string|null, occurred_on: string} $data */
        $data = $request->validated();

        $transaction->update([
            'category_id' => $data['category_id'],
            'amount' => Money::normalize((string) $data['amount']),
            'occurred_on' => $data['occurred_on'],
            'note' => $data['note'] ?? null,
        ]);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __('Updated.'),
        ]);

        return to_route('today');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        abort_unless(auth()->user()?->can('delete', $transaction) ?? false, 403);
        abort_unless($transaction->type === TransactionType::Expense, 404);
        abort_if($transaction->voided_at !== null, 404);

        $transaction->void();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __('Voided.'),
        ]);

        return to_route('today');
    }
}
