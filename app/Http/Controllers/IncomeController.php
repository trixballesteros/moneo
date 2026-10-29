<?php

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Http\Requests\StoreIncomeRequest;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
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
            'occurred_on' => $data['occurred_on'] ?? now()->toDateString(),
            'note' => $data['note'] ?? null,
        ]);

        return to_route('today');
    }
}
