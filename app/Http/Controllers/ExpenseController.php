<?php

namespace App\Http\Controllers;

use App\Actions\Finance\PersistPendingExpense;
use App\Actions\Finance\SeedDefaultCategories;
use App\Enums\TransactionType;
use App\Http\Requests\StoreExpenseRequest;
use App\Models\Category;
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
                'occurred_on' => $data['occurred_on'] ?? null,
            ]]);

            return redirect()->route('login');
        }

        /** @var array{category_id: int, amount: string, note?: string|null, occurred_on?: string|null} $data */
        $data = $request->validated();

        $user->transactions()->create([
            'category_id' => $data['category_id'],
            'type' => TransactionType::Expense,
            'amount' => Money::normalize((string) $data['amount']),
            'occurred_on' => $data['occurred_on'] ?? now()->toDateString(),
            'note' => $data['note'] ?? null,
        ]);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __("Nice. That's recorded."),
        ]);

        return to_route('today');
    }
}
