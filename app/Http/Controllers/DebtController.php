<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDebtAccountRequest;
use App\Http\Requests\StoreDebtPaymentRequest;
use App\Models\DebtAccount;
use App\Models\DebtPayment;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DebtController extends Controller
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
        $accounts = $request->user()->debtAccounts()->with('payments')->get()->map(function (DebtAccount $account): array {
            $paid = Money::sum(array_values($account->payments->map(fn (DebtPayment $payment): string => (string) $payment->amount)->all()));
            $remaining = Money::fromCents(Money::toCents($account->original_amount) - Money::toCents($paid));

            return [
                'id' => $account->id,
                'name' => $account->name,
                'remaining' => $remaining,
                'remaining_formatted' => Money::formatPeso($remaining),
            ];
        })->values()->all();

        return Inertia::render('debt/Index', [
            'accounts' => $accounts,
            'manageOnly' => $manageOnly,
        ]);
    }

    public function storeAccount(StoreDebtAccountRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $request->user()->debtAccounts()->create([
            'name' => $data['name'],
            'original_amount' => Money::normalize((string) $data['original_amount']),
            'occurred_on' => $data['occurred_on'] ?? now()->toDateString(),
        ]);

        return to_route('debt.index');
    }

    public function storePayment(StoreDebtPaymentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $account = DebtAccount::query()->whereKey($data['debt_account_id'])->firstOrFail();
        $account->payments()->create([
            'amount' => Money::normalize((string) $data['amount']),
            'occurred_on' => $data['occurred_on'] ?? now()->toDateString(),
            'note' => $data['note'] ?? null,
        ]);

        return to_route('today');
    }
}
