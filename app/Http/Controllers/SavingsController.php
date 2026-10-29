<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSavingsAccountRequest;
use App\Http\Requests\StoreSavingsEntryRequest;
use App\Models\SavingsAccount;
use App\Models\SavingsEntry;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SavingsController extends Controller
{
    public function index(Request $request): Response
    {
        return $this->renderIndex($request, false);
    }

    public function settings(Request $request): Response
    {
        return $this->renderIndex($request, true);
    }

    private function renderIndex(Request $request, bool $manageOnly): Response
    {
        $accounts = $request->user()->savingsAccounts()->with('entries')->get()->map(fn (SavingsAccount $account): array => [
            'id' => $account->id,
            'name' => $account->name,
            'balance' => Money::sum([
                $account->starting_balance,
                ...$account->entries->map(fn (SavingsEntry $entry): string => (string) $entry->amount)->all(),
            ]),
            'balance_formatted' => Money::formatPeso(Money::sum([
                $account->starting_balance,
                ...$account->entries->map(fn (SavingsEntry $entry): string => (string) $entry->amount)->all(),
            ])),
        ])->values()->all();

        return Inertia::render('savings/Index', [
            'accounts' => $accounts,
            'manageOnly' => $manageOnly,
        ]);
    }

    public function storeAccount(StoreSavingsAccountRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $request->user()->savingsAccounts()->create([
            'name' => $data['name'],
            'starting_balance' => Money::normalize((string) $data['starting_balance']),
        ]);

        return to_route('savings.index');
    }

    public function storeEntry(StoreSavingsEntryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $account = SavingsAccount::query()->whereKey($data['savings_account_id'])->firstOrFail();
        $account->entries()->create([
            'amount' => Money::normalize((string) $data['amount']),
            'occurred_on' => $data['occurred_on'] ?? now()->toDateString(),
            'note' => $data['note'] ?? null,
        ]);

        return to_route('today');
    }
}
